<?php
// One-click installer: create tables and seed default accounts/items.
// On cPanel, create the MySQL database in cPanel first, then run this page.

header('Content-Type: text/html; charset=utf-8');
require_once __DIR__ . '/../lib/utils.php';
require_once __DIR__ . '/../lib/bootstrap.php';

$config = app_config();
$db = $config['db'];
$dbHost = $db['host'];
$dbName = $db['name'];
$dbUser = $db['user'];
$dbPass = $db['pass'];
$charset = $db['charset'] ?? 'utf8mb4';

$lines = [];

try {
    $pdo = null;

    // Try to create the database. cPanel users usually cannot do this; ignore that error.
    try {
        $dsnNoDb = "mysql:host={$dbHost};charset={$charset}";
        $pdoRoot = new PDO($dsnNoDb, $dbUser, $dbPass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
        $safeName = str_replace('`', '``', $dbName);
        $pdoRoot->exec("CREATE DATABASE IF NOT EXISTS `{$safeName}` CHARACTER SET {$charset} COLLATE {$charset}_unicode_ci");
        $lines[] = "Database ensured: {$dbName}";
    } catch (Throwable $createError) {
        $lines[] = "Could not create database automatically (normal on cPanel): " . $createError->getMessage();
        $lines[] = "Using the existing database from config instead.";
    }

    $dsnDb = "mysql:host={$dbHost};dbname={$dbName};charset={$charset}";
    $pdo = new PDO($dsnDb, $dbUser, $dbPass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);

    ensure_schema($pdo);
    $lines[] = 'Tables ensured: users, items, stock_movements';

    $userResult = ensure_default_users($pdo, true);
    foreach ($userResult['created'] as $name) {
        $lines[] = "User created: {$name}";
    }
    foreach ($userResult['reset'] as $name) {
        $lines[] = "User password reset: {$name}";
    }
    if (!$userResult['created'] && !$userResult['reset']) {
        $lines[] = 'Default users already exist';
    }

    $addedItems = ensure_sample_items($pdo);
    $lines[] = $addedItems > 0 ? "Sample items created: {$addedItems}" : 'Items already exist';

    $loginUrl = base_url('/login.php');
    $lines[] = '';
    $lines[] = 'Install finished. You can now log in with admin / admin123 or user / user123.';

    echo '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><title>Install</title>';
    echo '<style>body{font-family:Arial,sans-serif;max-width:720px;margin:40px auto;padding:20px;line-height:1.5}pre{background:#f6f6f6;padding:16px;border-radius:8px}a.btn{display:inline-block;margin-top:16px;padding:10px 18px;background:#667eea;color:#fff;text-decoration:none;border-radius:8px}</style></head><body>';
    echo '<h1>Install finished</h1><pre>' . e(implode("\n", $lines)) . '</pre>';
    echo '<a class="btn" href="' . e($loginUrl) . '">Go to Login</a>';
    echo '</body></html>';
} catch (Throwable $e) {
    http_response_code(500);
    echo '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><title>Install failed</title></head><body>';
    echo '<h1>Install failed</h1>';
    echo '<p>' . e($e->getMessage()) . '</p>';
    echo '<p>On cPanel: create a MySQL database and user, then copy <code>config.local.php.example</code> to <code>config.local.php</code> and fill in those details.</p>';
    echo '</body></html>';
}
