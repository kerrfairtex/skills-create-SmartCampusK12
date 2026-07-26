<?php

/**
 * SmartCampus K-12 – Authentication Middleware
 * Enforces login before accessing protected routes.
 */

namespace App\Middleware;

use App\Helpers\SessionManager;

class AuthMiddleware
{
    public static function handle(string ...$allowedRoles): void
    {
        SessionManager::start();

        if (!SessionManager::isAuthenticated()) {
            header('Location: /login?reason=unauthenticated');
            exit;
        }

        if (!empty($allowedRoles)) {
            $userRole = SessionManager::get('role');
            if (!in_array($userRole, $allowedRoles, true)) {
                http_response_code(403);
                include __DIR__ . '/../../resources/views/errors/403.php';
                exit;
            }
        }
    }
}
