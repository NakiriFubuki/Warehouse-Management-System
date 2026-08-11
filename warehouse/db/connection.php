<?php
// PDO connection singleton

function get_db(): PDO {
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }
    $config = require dirname(__DIR__) . '/config.php';
    $db = $config['db'];
    $dsn = "mysql:host={$db['host']};dbname={$db['name']};charset={$db['charset']}";
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];
    try {
        $pdo = new PDO($dsn, $db['user'], $db['pass'], $options);
    } catch (PDOException $e) {
        require_once dirname(__DIR__) . '/lib/utils.php';
        $code = (int)($e->errorInfo[1] ?? $e->getCode());
        $setupUrl = function_exists('setup_url') ? setup_url() : '/setup.php';
        $dbName = htmlspecialchars((string)$db['name'], ENT_QUOTES, 'UTF-8');
        $safeSetup = htmlspecialchars($setupUrl, ENT_QUOTES, 'UTF-8');

        $title = 'Database Connection Failed';
        $message = 'Could not connect to MySQL. Check config.php or config.local.php on the server.';
        if ($code === 1049) {
            $title = 'Database Not Found';
            $message = "Database <strong>{$dbName}</strong> does not exist. In cPanel, create the database first, put its name in config.local.php, then open Setup.";
        } elseif ($code === 1044 || $code === 1045) {
            $title = 'Database Access Denied';
            $message = "MySQL rejected user <strong>" . htmlspecialchars((string)$db['user'], ENT_QUOTES, 'UTF-8') . "</strong>. On cPanel, copy config.local.php.example to config.local.php and fill in the cPanel database name, username, and password.";
        }

        if (php_sapi_name() !== 'cli') {
            http_response_code(500);
            header('Content-Type: text/html; charset=utf-8');
            die("
            <!DOCTYPE html>
            <html lang='en'>
            <head>
                <meta charset='UTF-8'>
                <title>{$title}</title>
                <style>
                    body { font-family: Arial, sans-serif; max-width: 600px; margin: 50px auto; padding: 20px; }
                    .error { background: #fee; border: 2px solid #f00; padding: 20px; border-radius: 5px; }
                    .link { display: inline-block; margin-top: 15px; padding: 10px 20px; background: #007bff; color: white; text-decoration: none; border-radius: 3px; }
                </style>
            </head>
            <body>
                <div class='error'>
                    <h2>{$title}</h2>
                    <p>{$message}</p>
                    <p>Error: " . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . "</p>
                    <a href='{$safeSetup}' class='link'>Open Setup</a>
                </div>
            </body>
            </html>
            ");
        }
        die("Error: {$title}. {$e->getMessage()}\n");
    }
    return $pdo;
}


