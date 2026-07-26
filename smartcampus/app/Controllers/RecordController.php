<?php

/**
 * SmartCampus K-12 – Academic Records Controller
 * Manages grade entry and attendance tracking by teachers.
 */

namespace App\Controllers;

use App\Middleware\AuthMiddleware;
use App\Middleware\CsrfMiddleware;
use App\Helpers\SessionManager;
use App\Models\AcademicRecord;
use App\Helpers\Database;

class RecordController
{
    /** GET /teacher/records – Teacher selects subject to manage */
    public static function teacherIndex(): void
    {
        AuthMiddleware::handle('teacher');
        $subjects    = Database::query('SELECT * FROM subjects ORDER BY grade_level, name')->fetchAll();
        $schoolYears = Database::query('SELECT * FROM school_years ORDER BY start_date DESC')->fetchAll();
        include __DIR__ . '/../../resources/views/records/teacher-index.php';
    }

    /** GET /teacher/records/class?subject_id=&school_year_id=&quarter= */
    public static function classView(): void
    {
        AuthMiddleware::handle('teacher');

        $subjectId    = (int) ($_GET['subject_id']    ?? 0);
        $schoolYearId = (int) ($_GET['school_year_id'] ?? 0);
        $quarter      = (int) ($_GET['quarter']        ?? 1);

        $records = $subjectId && $schoolYearId
            ? AcademicRecord::classSummary($subjectId, $schoolYearId, $quarter)
            : [];

        $subjects    = Database::query('SELECT * FROM subjects ORDER BY grade_level, name')->fetchAll();
        $schoolYears = Database::query('SELECT * FROM school_years ORDER BY start_date DESC')->fetchAll();

        include __DIR__ . '/../../resources/views/records/class-view.php';
    }

    /** POST /teacher/records/save – Teacher saves grade + attendance */
    public static function save(): void
    {
        AuthMiddleware::handle('teacher');
        CsrfMiddleware::handle();

        $teacherId    = (int) SessionManager::get('user_id');
        $studentId    = (int) ($_POST['student_id']    ?? 0);
        $subjectId    = (int) ($_POST['subject_id']    ?? 0);
        $schoolYearId = (int) ($_POST['school_year_id'] ?? 0);
        $quarter      = (int) ($_POST['quarter']        ?? 1);
        $grade        = $_POST['grade'] !== '' ? (float) $_POST['grade'] : null;

        if (!$studentId || !$subjectId || !$schoolYearId || $quarter < 1 || $quarter > 4) {
            $_SESSION['flash_error'] = 'Invalid record data.';
            header('Location: /teacher/records');
            exit;
        }

        if ($grade !== null && ($grade < 0 || $grade > 100)) {
            $_SESSION['flash_error'] = 'Grade must be between 0 and 100.';
            header('Location: /teacher/records');
            exit;
        }

        AcademicRecord::upsert([
            'student_id'         => $studentId,
            'subject_id'         => $subjectId,
            'school_year_id'     => $schoolYearId,
            'quarter'            => $quarter,
            'grade'              => $grade,
            'remarks'            => $_POST['remarks']            ?? null,
            'attendance_present' => (int) ($_POST['attendance_present'] ?? 0),
            'attendance_absent'  => (int) ($_POST['attendance_absent']  ?? 0),
            'attendance_late'    => (int) ($_POST['attendance_late']    ?? 0),
            'recorded_by'        => $teacherId,
        ]);

        $_SESSION['flash_success'] = 'Record saved successfully.';
        $qs = http_build_query([
            'subject_id'    => $subjectId,
            'school_year_id'=> $schoolYearId,
            'quarter'       => $quarter,
        ]);
        header("Location: /teacher/records/class?$qs");
        exit;
    }

    /** GET /student/records – Student views own academic report */
    public static function studentView(): void
    {
        AuthMiddleware::handle('student');
        $studentId   = (int) SessionManager::get('user_id');
        $schoolYears = Database::query('SELECT * FROM school_years ORDER BY start_date DESC')->fetchAll();
        $currentYear = Database::query('SELECT * FROM school_years WHERE is_current=1 LIMIT 1')->fetch();
        $schoolYearId = (int) ($_GET['school_year_id'] ?? ($currentYear['id'] ?? 0));

        $records     = $schoolYearId ? AcademicRecord::studentReport($studentId, $schoolYearId) : [];
        $gwa         = $schoolYearId ? AcademicRecord::generalAverage($studentId, $schoolYearId) : null;
        $attendance  = $schoolYearId ? AcademicRecord::attendanceSummary($studentId, $schoolYearId) : [];

        include __DIR__ . '/../../resources/views/records/student-view.php';
    }
}
