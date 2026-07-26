<?php

/**
 * SmartCampus K-12 – Authentication Controller
 * Handles login, logout, and initial setup of the admin account.
 */

namespace App\Controllers;

use App\Helpers\SessionManager;
use App\Helpers\AuditLogger;
use App\Models\User;

class AuthController
{
    /** GET /login */
    public static function showLogin(): void
    {
        if (SessionManager::isAuthenticated()) {
            self::redirectToDashboard();
        }
        $reason = $_GET['reason'] ?? null;
        include __DIR__ . '/../../resources/views/auth/login.php';
    }

    /** POST /login */
    public static function login(): void
    {
        $token = $_POST['_token'] ?? '';
        if (!SessionManager::verifyCsrf($token)) {
            http_response_code(419);
            die('CSRF token mismatch.');
        }

        $schoolId = trim($_POST['school_id'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($schoolId === '' || $password === '') {
            $_SESSION['flash_error'] = 'School ID and password are required.';
            header('Location: /login');
            exit;
        }

        $user = User::authenticate($schoolId, $password);

        if ($user === null) {
            $_SESSION['flash_error'] = 'Invalid school ID or password.';
            header('Location: /login');
            exit;
        }

        self::redirectToDashboard();
    }

    /** POST /logout */
    public static function logout(): void
    {
        AuditLogger::log('logout', 'users', (int) SessionManager::get('user_id'));
        SessionManager::destroy();
        header('Location: /login');
        exit;
    }

    private static function redirectToDashboard(): void
    {
        $role = SessionManager::get('role');
        header(match ($role) {
            User::ROLE_ADMIN   => 'Location: /admin/dashboard',
            User::ROLE_TEACHER => 'Location: /teacher/dashboard',
            default            => 'Location: /student/dashboard',
        });
        exit;
    }
}
