<?php

/**
 * SmartCampus K-12 – Database Configuration
 */

require_once __DIR__ . '/app.php';

return [
    'default' => env('DB_CONNECTION', 'mysql'),
    'mysql' => [
        'driver'    => 'mysql',
        'host'      => env('DB_HOST', '127.0.0.1'),
        'port'      => env('DB_PORT', '3306'),
        'database'  => env('DB_DATABASE', 'smartcampus_k12'),
        'username'  => env('DB_USERNAME', 'root'),
        'password'  => env('DB_PASSWORD', ''),
        'charset'   => 'utf8mb4',
        'collation' => 'utf8mb4_unicode_ci',
    ],
];
