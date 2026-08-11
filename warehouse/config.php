<?php
// Basic configuration for database and app (override via config.local.php on cPanel)

$config = [
    'db' => [
        'host' => 'localhost',
        'name' => 'warehouse_db',
        'user' => 'root',
        'pass' => '',
        'charset' => 'utf8mb4',
    ],
    'base_url' => '',
];

$localConfig = __DIR__ . '/config.local.php';
if (is_file($localConfig)) {
    $local = require $localConfig;
    if (is_array($local)) {
        if (isset($local['db']) && is_array($local['db'])) {
            $config['db'] = array_merge($config['db'], $local['db']);
        }
        foreach ($local as $key => $value) {
            if ($key !== 'db') {
                $config[$key] = $value;
            }
        }
    }
}

return $config;


