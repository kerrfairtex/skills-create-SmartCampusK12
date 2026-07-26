<?php

/**
 * SmartCampus K-12 – Public Entry Point
 * All HTTP requests are routed through this file via .htaccess / Nginx.
 */

define('BASE_PATH', dirname(__DIR__));

// Simple PSR-4–style autoloader for App\ namespace
spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }
    $relative = str_replace('\\', DIRECTORY_SEPARATOR, substr($class, strlen($prefix)));
    $file     = BASE_PATH . '/app/' . $relative . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});

// Boot configuration (loads .env)
require_once BASE_PATH . '/config/app.php';

// Route the request
require_once BASE_PATH . '/routes/web.php';
