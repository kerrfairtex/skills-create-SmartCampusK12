<?php

/**
 * SmartCampus K-12 – CSRF Middleware
 * Validates CSRF token on state-changing requests.
 */

namespace App\Middleware;

use App\Helpers\SessionManager;

class CsrfMiddleware
{
    public static function handle(): void
    {
        if (!in_array($_SERVER['REQUEST_METHOD'], ['POST', 'PUT', 'PATCH', 'DELETE'], true)) {
            return;
        }

        $token = $_POST['_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';

        if (!SessionManager::verifyCsrf($token)) {
            http_response_code(419);
            die(json_encode(['error' => 'CSRF token mismatch. Please refresh and try again.']));
        }
    }
}
