<?php

define('DB_HOST', 'localhost');
define('DB_NAME', 'barbearia_mn');
define('DB_USER', 'root');
define('DB_PASS', '');

// Detectar URL base automaticamente
$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
$host = $_SERVER['HTTP_HOST'];
$script = $_SERVER['SCRIPT_NAME'];
$path = dirname($script);

// Se estiver rodando direto na public (ex: php -S) ou via Apache
if (basename($path) == 'public') {
    $base_url = $protocol . "://" . $host . $path;
} else {
    $base_url = $protocol . "://" . $host . $path . '/public';
}

// Remover barra final se existir
$base_url = rtrim($base_url, '/');

define('BASE_URL', $base_url);

