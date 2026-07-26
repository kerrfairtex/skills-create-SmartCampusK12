<?php

/**
 * SmartCampus K-12 – Report Controller
 * Generates dynamic academic summaries, statistics, and audit trails.
 */

namespace App\Controllers;

use App\Middleware\AuthMiddleware;
use App\Models\Report;
use App\Helpers\Database;

class ReportController
{
    /** GET /admin/reports – Enrollment & grade summary dashboard */
    public static function adminIndex(): void
    {
        AuthMiddleware::handle('admin');
        $schoolYears    = Database::query('SELECT * FROM school_years ORDER BY start_date DESC')->fetchAll();
        $currentYear    = Database::query('SELECT * FROM school_years WHERE is_current=1 LIMIT 1')->fetch();
        $schoolYearId   = (int) ($_GET['school_year_id'] ?? ($currentYear['id'] ?? 0));

        $enrollmentStats = $schoolYearId ? Report::enrollmentStats($schoolYearId) : [];
        $topStudents     = $schoolYearId ? Report::topStudents($schoolYearId)     : [];
        $attendanceRates = $schoolYearId ? Report::attendanceByGradeLevel($schoolYearId) : [];

        include __DIR__ . '/../../resources/views/reports/admin.php';
    }

    /** GET /admin/reports/audit – Audit trail viewer */
    public static function auditTrail(): void
    {
        AuthMiddleware::handle('admin');
        $from   = $_GET['from']    ?? date('Y-m-d', strtotime('-7 days'));
        $to     = $_GET['to']      ?? date('Y-m-d');
        $userId = isset($_GET['user_id']) && $_GET['user_id'] !== '' ? (int) $_GET['user_id'] : null;
        $logs   = Report::auditTrail($from, $to, $userId);
        include __DIR__ . '/../../resources/views/reports/audit.php';
    }

    /** GET /teacher/reports – Grade distribution per subject */
    public static function teacherIndex(): void
    {
        AuthMiddleware::handle('teacher');
        $subjects      = Database::query('SELECT * FROM subjects ORDER BY grade_level, name')->fetchAll();
        $schoolYears   = Database::query('SELECT * FROM school_years ORDER BY start_date DESC')->fetchAll();
        $subjectId     = (int) ($_GET['subject_id']     ?? 0);
        $schoolYearId  = (int) ($_GET['school_year_id'] ?? 0);
        $distribution  = ($subjectId && $schoolYearId)
            ? Report::gradeDistribution($subjectId, $schoolYearId)
            : [];
        include __DIR__ . '/../../resources/views/reports/teacher.php';
    }
}
