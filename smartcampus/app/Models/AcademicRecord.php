<?php

/**
 * SmartCampus K-12 – Academic Record Model
 * Handles grade entry, attendance tracking, and academic record queries.
 */

namespace App\Models;

use App\Helpers\Database;
use App\Helpers\AuditLogger;

class AcademicRecord
{
    /** Teacher saves or updates a grade + attendance record. */
    public static function upsert(array $data): void
    {
        $old = self::find(
            (int) $data['student_id'],
            (int) $data['subject_id'],
            (int) $data['school_year_id'],
            (int) $data['quarter']
        );

        Database::query(
            'INSERT INTO academic_records
                (student_id, subject_id, school_year_id, quarter, grade, remarks,
                 attendance_present, attendance_absent, attendance_late, recorded_by)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
             ON DUPLICATE KEY UPDATE
                grade               = VALUES(grade),
                remarks             = VALUES(remarks),
                attendance_present  = VALUES(attendance_present),
                attendance_absent   = VALUES(attendance_absent),
                attendance_late     = VALUES(attendance_late),
                recorded_by         = VALUES(recorded_by),
                updated_at          = NOW()',
            [
                $data['student_id'],
                $data['subject_id'],
                $data['school_year_id'],
                $data['quarter'],
                $data['grade']              ?? null,
                $data['remarks']            ?? null,
                $data['attendance_present'] ?? 0,
                $data['attendance_absent']  ?? 0,
                $data['attendance_late']    ?? 0,
                $data['recorded_by']        ?? null,
            ]
        );

        $action = $old ? 'grade.updated' : 'grade.created';
        AuditLogger::log($action, 'academic_records', null, $old ?: null, $data);
    }

    public static function find(int $studentId, int $subjectId, int $schoolYearId, int $quarter): ?array
    {
        return Database::query(
            'SELECT * FROM academic_records
             WHERE student_id=? AND subject_id=? AND school_year_id=? AND quarter=? LIMIT 1',
            [$studentId, $subjectId, $schoolYearId, $quarter]
        )->fetch() ?: null;
    }

    /** Full academic report for one student in one school year. */
    public static function studentReport(int $studentId, int $schoolYearId): array
    {
        return Database::query(
            'SELECT ar.*, s.code AS subject_code, s.name AS subject_name, s.units
             FROM academic_records ar
             JOIN subjects s ON s.id = ar.subject_id
             WHERE ar.student_id = ? AND ar.school_year_id = ?
             ORDER BY s.name, ar.quarter',
            [$studentId, $schoolYearId]
        )->fetchAll();
    }

    /** Class summary: all students' grades for a subject in a given school year. */
    public static function classSummary(int $subjectId, int $schoolYearId, int $quarter): array
    {
        return Database::query(
            'SELECT ar.*, u.first_name, u.last_name, u.school_id
             FROM academic_records ar
             JOIN users u ON u.id = ar.student_id
             WHERE ar.subject_id=? AND ar.school_year_id=? AND ar.quarter=?
             ORDER BY u.last_name, u.first_name',
            [$subjectId, $schoolYearId, $quarter]
        )->fetchAll();
    }

    /** Compute the general weighted average for a student in a school year. */
    public static function generalAverage(int $studentId, int $schoolYearId): ?float
    {
        $row = Database::query(
            'SELECT AVG(ar.grade) AS gwa
             FROM academic_records ar
             WHERE ar.student_id = ? AND ar.school_year_id = ?
               AND ar.grade IS NOT NULL',
            [$studentId, $schoolYearId]
        )->fetch();

        return $row['gwa'] !== null ? round((float) $row['gwa'], 2) : null;
    }

    /** Attendance summary per student per subject in a school year. */
    public static function attendanceSummary(int $studentId, int $schoolYearId): array
    {
        return Database::query(
            'SELECT s.name AS subject_name,
                    SUM(ar.attendance_present) AS total_present,
                    SUM(ar.attendance_absent)  AS total_absent,
                    SUM(ar.attendance_late)    AS total_late
             FROM academic_records ar
             JOIN subjects s ON s.id = ar.subject_id
             WHERE ar.student_id = ? AND ar.school_year_id = ?
             GROUP BY ar.subject_id
             ORDER BY s.name',
            [$studentId, $schoolYearId]
        )->fetchAll();
    }
}
