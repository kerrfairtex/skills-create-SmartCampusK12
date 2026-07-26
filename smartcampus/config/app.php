<?php

/**
 * SmartCampus K-12 – Application Configuration
 * Batu-Batu National Integrated High School
 */

// Load environment variables from .env file
function env(string $key, $default = null)
{
    $value = $_ENV[$key] ?? getenv($key);
    if ($value === false) {
        return $default;
    }
    return match (strtolower($value)) {
        'true', '(true)'   => true,
        'false', '(false)' => false,
        'null', '(null)'   => null,
        default            => $value,
    };
}

function loadEnv(string $path): void
{
    if (!file_exists($path)) {
        return;
    }
    foreach (file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        if (str_starts_with(trim($line), '#') || !str_contains($line, '=')) {
            continue;
        }
        [$key, $value] = explode('=', $line, 2);
        $key   = trim($key);
        $value = trim($value, " \t\n\r\0\x0B\"'");
        if (!isset($_ENV[$key])) {
            $_ENV[$key] = $value;
            putenv("$key=$value");
        }
    }
}

loadEnv(__DIR__ . '/../.env');

return [
    'name'    => env('APP_NAME', 'SmartCampusK12'),
    'env'     => env('APP_ENV', 'production'),
    'debug'   => env('APP_DEBUG', false),
    'url'     => env('APP_URL', 'http://localhost'),
    'timezone' => 'Asia/Manila',
];
