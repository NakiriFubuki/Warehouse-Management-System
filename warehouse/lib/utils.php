<?php
// Utility helpers

function app_config(): array {
    static $config = null;
    if ($config === null) {
        $config = require dirname(__DIR__) . '/config.php';
    }
    return $config;
}

function public_base_path(): string {
    static $base = null;
    if ($base !== null) {
        return $base;
    }

    $cfg = app_config();
    if (!empty($cfg['base_url'])) {
        $base = rtrim($cfg['base_url'], '/');
        return $base;
    }

    if (php_sapi_name() !== 'cli' && !empty($_SERVER['SCRIPT_NAME'])) {
        $script = str_replace('\\', '/', $_SERVER['SCRIPT_NAME']);
        if (preg_match('#^(.*?)/public/[^/]+\.php$#', $script, $m)) {
            $base = $m[1] . '/public';
            return $base;
        }
    }

    $base = '/warehouse/warehouse/public';
    return $base;
}

function base_url(string $path = ''): string {
    $base = public_base_path();
    $path = '/' . ltrim($path, '/');
    return $base . $path;
}

function install_url(): string {
    if (php_sapi_name() !== 'cli' && !empty($_SERVER['SCRIPT_NAME'])) {
        $script = str_replace('\\', '/', $_SERVER['SCRIPT_NAME']);
        if (preg_match('#^(.*?)/(?:db|public)/#', $script, $m)) {
            return $m[1] . '/db/install.php';
        }
    }

    return preg_replace('#/public$#', '', public_base_path()) . '/db/install.php';
}

function setup_url(): string {
    return base_url('/setup.php');
}

function redirect(string $path): void {
    $url = $path;
    if (strpos($path, 'http') !== 0 && strpos($path, '/') === 0) {
        $url = base_url($path);
    }
    header('Location: ' . $url);
    exit;
}

function e(?string $str): string {
    return htmlspecialchars((string)$str, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function get_param(string $key, $default = null) {
    return $_GET[$key] ?? $_POST[$key] ?? $default;
}

function int_param(string $key, int $default = 0): int {
    return isset($_GET[$key]) ? (int)$_GET[$key] : (isset($_POST[$key]) ? (int)$_POST[$key] : $default);
}


