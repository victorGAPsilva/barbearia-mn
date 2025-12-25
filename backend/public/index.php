<?php

// Router para PHP Built-in Server
if (php_sapi_name() === 'cli-server') {
    $url  = parse_url($_SERVER['REQUEST_URI']);
    $file = __DIR__ . $url['path'];
    if (is_file($file)) {
        return false;
    }
    // Simular o comportamento do .htaccess
    $_GET['url'] = ltrim($url['path'], '/');
}

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../app/Core/App.php';
require_once __DIR__ . '/../app/Core/Controller.php';
require_once __DIR__ . '/../app/Core/Database.php';

$app = new App();
