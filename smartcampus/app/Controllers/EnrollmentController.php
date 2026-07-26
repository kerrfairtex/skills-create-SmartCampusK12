<?php

/**
 * SmartCampus K-12 – Enrollment Controller
 * Handles student enrollment submissions and admin approval workflow.
 */

namespace App\Controllers;

use App\Helpers\SessionManager;
use App\Middleware\AuthMiddleware;
use App\Middleware\CsrfMiddleware;
use App\Models\Enrollment;
use App\Helpers\Database;

class EnrollmentController
{
    /** GET /student/enrollment – Student sees enrollment form and history */
    public static function studentIndex(): void
    {
        AuthMiddleware::handle('student');
        $studentId   = (int) SessionManager::get('user_id');
        $enrollments = Enrollment::forStudent($studentId);
        $schoolYears = Database::query('SELECT * FROM school_years ORDER BY start_date DESC')->fetchAll();
        include __DIR__ . '/../../resources/views/enrollment/student.php';
    }

    /** POST /student/enrollment – Student submits enrollment */
    public static function studentSubmit(): void
    {
        AuthMiddleware::handle('student');
        CsrfMiddleware::handle();

        $studentId    = (int) SessionManager::get('user_id');
        $schoolYearId = (int) ($_POST['school_year_id'] ?? 0);
        $gradeLevel   = (int) ($_POST['grade_level']   ?? 0);
        $section      = trim($_POST['section'] ?? '');

        if (!$schoolYearId || !$gradeLevel) {
            $_SESSION['flash_error'] = 'Please select a valid school year and grade level.';
            header('Location: /student/enrollment');
            exit;
        }

        try {
            Enrollment::submit($studentId, $schoolYearId, $gradeLevel, $section ?: null);
            $_SESSION['flash_success'] = 'Enrollment request submitted successfully.';
        } catch (\Exception $e) {
            $_SESSION['flash_error'] = 'You are already enrolled for this school year.';
        }

        header('Location: /student/enrollment');
        exit;
    }

    /** GET /admin/enrollments – Admin views pending and all enrollments */
    public static function adminIndex(): void
    {
        AuthMiddleware::handle('admin');
        $pending = Enrollment::pendingList();
        $all     = Enrollment::allWithStudent();
        include __DIR__ . '/../../resources/views/enrollment/admin.php';
    }

    /** POST /admin/enrollments/{id}/approve */
    public static function approve(int $id): void
    {
        AuthMiddleware::handle('admin');
        CsrfMiddleware::handle();
        Enrollment::updateStatus($id, Enrollment::STATUS_APPROVED, $_POST['remarks'] ?? null);
        $_SESSION['flash_success'] = 'Enrollment #' . $id . ' approved.';
        header('Location: /admin/enrollments');
        exit;
    }

    /** POST /admin/enrollments/{id}/reject */
    public static function reject(int $id): void
    {
        AuthMiddleware::handle('admin');
        CsrfMiddleware::handle();
        Enrollment::updateStatus($id, Enrollment::STATUS_REJECTED, $_POST['remarks'] ?? null);
        $_SESSION['flash_success'] = 'Enrollment #' . $id . ' rejected.';
        header('Location: /admin/enrollments');
        exit;
    }
}
