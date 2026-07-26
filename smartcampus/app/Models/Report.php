<?php

/**
 * SmartCampus K-12 – Report Model
 * Generates dynamic academic summaries, enrollment statistics,
 * and student records for the reporting engine.
 */

namespace App\Models;

use App\Helpers\Database;

class Report
{
    /** Enrollment statistics for the current or specified school year. */
    public static function enrollmentStats(?int $schoolYearId = null): array
    {
        $condition = $schoolYearId
            ? 'WHERE e.school_year_id = ' . (int) $schoolYearId
            : 'WHERE sy.is_current = 1';

        return Database::query(
            "SELECT
                e.status,
                COUNT(*) AS count
             FROM enrollments e
             JOIN school_years sy ON sy.id = e.school_year_id
             $condition
             GROUP BY e.status"
        )->fetchAll();
    }

    /** Grade distribution (count per grade band) for a subject in a school year. */
    public static function gradeDistribution(int $subjectId, int $schoolYearId): array
    {
        return Database::query(
            "SELECT
                CASE
                    WHEN grade >= 90 THEN 'Outstanding (90-100)'
                    WHEN grade >= 85 THEN 'Very Satisfactory (85-89)'
                    WHEN grade >= 80 THEN 'Satisfactory (80-84)'
                    WHEN grade >= 75 THEN 'Fairly Satisfactory (75-79)'
                    ELSE 'Did Not Meet Expectations (<75)'
                END AS band,
                COUNT(*) AS count
             FROM academic_records
             WHERE subject_id = ? AND school_year_id = ? AND grade IS NOT NULL
             GROUP BY band
             ORDER BY MIN(grade) DESC",
            [$subjectId, $schoolYearId]
        )->fetchAll();
    }

    /** Top students by GWA for a school year. */
    public static function topStudents(int $schoolYearId, int $limit = 10): array
    {
        return Database::query(
            'SELECT
                u.school_id, u.first_name, u.last_name, u.grade_level, u.section,
                ROUND(AVG(ar.grade), 2) AS gwa
             FROM academic_records ar
             JOIN users u ON u.id = ar.student_id
             WHERE ar.school_year_id = ? AND ar.grade IS NOT NULL
             GROUP BY ar.student_id
             HAVING COUNT(ar.id) > 0
             ORDER BY gwa DESC
             LIMIT ?',
            [$schoolYearId, $limit]
        )->fetchAll();
    }

    /** Attendance rate per grade level. */
    public static function attendanceByGradeLevel(int $schoolYearId): array
    {
        return Database::query(
            'SELECT
                u.grade_level,
                SUM(ar.attendance_present) AS total_present,
                SUM(ar.attendance_absent)  AS total_absent,
                SUM(ar.attendance_late)    AS total_late,
                ROUND(
                    SUM(ar.attendance_present) /
                    NULLIF(SUM(ar.attendance_present + ar.attendance_absent + ar.attendance_late), 0)
                    * 100, 2
                ) AS attendance_rate
             FROM academic_records ar
             JOIN users u ON u.id = ar.student_id
             WHERE ar.school_year_id = ?
             GROUP BY u.grade_level
             ORDER BY u.grade_level',
            [$schoolYearId]
        )->fetchAll();
    }

    /** Audit trail for a specified date range (admin only). */
    public static function auditTrail(string $from, string $to, ?int $userId = null): array
    {
        $params = [$from . ' 00:00:00', $to . ' 23:59:59'];
        $extra  = '';
        if ($userId !== null) {
            $extra   = ' AND al.user_id = ?';
            $params[] = $userId;
        }
        return Database::query(
            "SELECT al.*, u.school_id, u.first_name, u.last_name
             FROM audit_logs al
             LEFT JOIN users u ON u.id = al.user_id
             WHERE al.created_at BETWEEN ? AND ?
             $extra
             ORDER BY al.created_at DESC
             LIMIT 500",
            $params
        )->fetchAll();
    }
}
