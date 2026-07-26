<?php

/**
 * SmartCampus K-12 – Enrollment Model
 * Manages the enrollment submission and approval workflow.
 */

namespace App\Models;

use App\Helpers\Database;
use App\Helpers\AuditLogger;

class Enrollment
{
    public const STATUS_PENDING   = 'pending';
    public const STATUS_APPROVED  = 'approved';
    public const STATUS_REJECTED  = 'rejected';
    public const STATUS_WITHDRAWN = 'withdrawn';

    /** Student submits an enrollment request. */
    public static function submit(int $studentId, int $schoolYearId, int $gradeLevel, ?string $section = null): int
    {
        $sy = Database::query(
            'SELECT label FROM school_years WHERE id = ? LIMIT 1',
            [$schoolYearId]
        )->fetchColumn();

        Database::query(
            'INSERT INTO enrollments (student_id, school_year_id, academic_year, grade_level, section)
             VALUES (?, ?, ?, ?, ?)',
            [$studentId, $schoolYearId, $sy, $gradeLevel, $section]
        );

        $id = (int) Database::connection()->lastInsertId();
        AuditLogger::log('enrollment.submitted', 'enrollments', $id, null, [
            'student_id'   => $studentId,
            'academic_year'=> $sy,
            'grade_level'  => $gradeLevel,
        ]);
        return $id;
    }

    /** Administrator approves or rejects an enrollment. */
    public static function updateStatus(int $id, string $status, ?string $remarks = null): void
    {
        $old = self::findById($id);
        Database::query(
            'UPDATE enrollments SET status=?, remarks=?, processed_at=NOW(), updated_at=NOW()
             WHERE id=?',
            [$status, $remarks, $id]
        );
        AuditLogger::log("enrollment.{$status}", 'enrollments', $id, $old, [
            'status'  => $status,
            'remarks' => $remarks,
        ]);
    }

    public static function findById(int $id): ?array
    {
        return Database::query(
            'SELECT e.*, u.first_name, u.last_name, u.school_id
             FROM enrollments e
             JOIN users u ON u.id = e.student_id
             WHERE e.id = ? LIMIT 1',
            [$id]
        )->fetch() ?: null;
    }

    public static function pendingList(): array
    {
        return Database::query(
            'SELECT e.*, u.first_name, u.last_name, u.school_id, u.grade_level, u.section
             FROM enrollments e
             JOIN users u ON u.id = e.student_id
             WHERE e.status = ?
             ORDER BY e.submitted_at ASC',
            [self::STATUS_PENDING]
        )->fetchAll();
    }

    public static function allWithStudent(): array
    {
        return Database::query(
            'SELECT e.*, u.first_name, u.last_name, u.school_id
             FROM enrollments e
             JOIN users u ON u.id = e.student_id
             ORDER BY e.submitted_at DESC'
        )->fetchAll();
    }

    public static function forStudent(int $studentId): array
    {
        return Database::query(
            'SELECT e.*, sy.label AS year_label
             FROM enrollments e
             JOIN school_years sy ON sy.id = e.school_year_id
             WHERE e.student_id = ?
             ORDER BY e.submitted_at DESC',
            [$studentId]
        )->fetchAll();
    }
}
