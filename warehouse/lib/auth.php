<?php
// Authentication and authorization helpers

require_once dirname(__DIR__) . '/db/connection.php';
require_once __DIR__ . '/utils.php';
require_once __DIR__ . '/bootstrap.php';

function auth_login(string $username, string $password): bool {
    try {
        $pdo = get_db();
        ensure_schema($pdo);

        $stmt = $pdo->prepare('SELECT id, username, password_hash, role FROM users WHERE username = ? LIMIT 1');
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        $default = find_default_account($username);
        $usingDefaultPassword = $default && hash_equals($default['password'], $password);

        // Fresh cPanel databases often have no users, or imported hashes that do not match.
        // Recreate the documented default account when the matching default password is used.
        if ($usingDefaultPassword && (!$user || !password_verify($password, (string)$user['password_hash']))) {
            ensure_default_users($pdo, true);
            $stmt->execute([$username]);
            $user = $stmt->fetch();
        } elseif (!$user) {
            ensure_default_users($pdo, false);
            $stmt->execute([$username]);
            $user = $stmt->fetch();
        }

        if (!$user) {
            return false;
        }

        $hash = (string)$user['password_hash'];
        $valid = password_verify($password, $hash);

        // Support older/plain-text passwords imported from another database.
        if (!$valid && $hash !== '' && hash_equals($hash, $password)) {
            $valid = true;
            $upgrade = $pdo->prepare('UPDATE users SET password_hash = ? WHERE id = ?');
            $upgrade->execute([password_hash($password, PASSWORD_DEFAULT), (int)$user['id']]);
        }

        if (!$valid) {
            return false;
        }

        $_SESSION['user'] = [
            'id' => (int)$user['id'],
            'username' => $user['username'],
            'role' => $user['role'],
        ];
        return true;
    } catch (PDOException $e) {
        if ($e->getCode() == '42S02') {
            render_db_setup_error(
                'Database Tables Not Initialized',
                'Database tables have not been created yet. Please run Setup to create tables and default accounts.'
            );
        }
        throw $e;
    }
}

function render_db_setup_error(string $title, string $message): void {
    $setupUrl = setup_url();
    $installUrl = install_url();
    if (php_sapi_name() !== 'cli') {
        http_response_code(500);
        header('Content-Type: text/html; charset=utf-8');
        $safeTitle = htmlspecialchars($title, ENT_QUOTES, 'UTF-8');
        $safeMessage = htmlspecialchars($message, ENT_QUOTES, 'UTF-8');
        $safeSetup = htmlspecialchars($setupUrl, ENT_QUOTES, 'UTF-8');
        $safeInstall = htmlspecialchars($installUrl, ENT_QUOTES, 'UTF-8');
        die("
        <!DOCTYPE html>
        <html lang='en'>
        <head>
            <meta charset='UTF-8'>
            <title>{$safeTitle}</title>
            <style>
                body { font-family: Arial, sans-serif; max-width: 600px; margin: 50px auto; padding: 20px; }
                .error { background: #fee; border: 2px solid #f00; padding: 20px; border-radius: 5px; }
                .link { display: inline-block; margin-top: 15px; margin-right: 8px; padding: 10px 20px; background: #007bff; color: white; text-decoration: none; border-radius: 3px; }
                .link:hover { background: #0056b3; }
            </style>
        </head>
        <body>
            <div class='error'>
                <h2>{$safeTitle}</h2>
                <p>{$safeMessage}</p>
                <a href='{$safeSetup}' class='link'>Open Setup</a>
                <a href='{$safeInstall}' class='link'>Run install script</a>
            </div>
        </body>
        </html>
        ");
    }

    die("Error: {$title}. Open Setup: {$setupUrl}\n");
}

function auth_logout(): void {
    $_SESSION = [];
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    session_destroy();
}

function auth_user(): ?array {
    return $_SESSION['user'] ?? null;
}

function auth_is_admin(): bool {
    $u = auth_user();
    return $u && $u['role'] === 'admin';
}

function require_login(): void {
    if (!auth_user()) {
        redirect('/login.php');
    }
}

function require_admin(): void {
    require_login();
    if (!auth_is_admin()) {
        http_response_code(403);
        echo 'Forbidden';
        exit;
    }
}
