<?php

/**
 * SmartCampus K-12 – User Model
 * Handles authentication and user management with RBAC.
 */

namespace App\Models;

use App\Helpers\Database;
use App\Helpers\AuditLogger;
use App\Helpers\SessionManager;

class User
{
    public const ROLE_ADMIN   = 'admin';
    public const ROLE_TEACHER = 'teacher';
    public const ROLE_STUDENT = 'student';

    /** Attempt login using school ID + password. Returns user array or null. */
    public static function authenticate(string $schoolId, string $password): ?array
    {
        $user = Database::query(
            'SELECT * FROM users WHERE school_id = ? AND is_active = 1 LIMIT 1',
            [$schoolId]
        )->fetch();

        if (!$user || !password_verify($password, $user['password_hash'])) {
            AuditLogger::log('login.failed', 'users', null, null, ['school_id' => $schoolId]);
            return null;
        }

        // Start authenticated session
        SessionManager::set('user_id',   $user['id']);
        SessionManager::set('role',      $user['role']);
        SessionManager::set('user_name', $user['first_name'] . ' ' . $user['last_name']);
        SessionManager::set('school_id', $user['school_id']);
        session_regenerate_id(true);

        AuditLogger::log('login.success', 'users', (int) $user['id']);
        return $user;
    }

    /** Create a new user with a hashed school ID and password. */
    public static function create(array $data): int
    {
        $schoolIdHash  = password_hash($data['school_id'], PASSWORD_BCRYPT, ['cost' => 12]);
        $passwordHash  = password_hash($data['password'],  PASSWORD_BCRYPT, ['cost' => 12]);

        Database::query(
            'INSERT INTO users
                (school_id, school_id_hash, password_hash, role, first_name, last_name,
                 email, contact_number, address, grade_level, section)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
            [
                $data['school_id'],
                $schoolIdHash,
                $passwordHash,
                $data['role']            ?? self::ROLE_STUDENT,
                $data['first_name'],
                $data['last_name'],
                $data['email']           ?? null,
                $data['contact_number']  ?? null,
                $data['address']         ?? null,
                $data['grade_level']     ?? null,
                $data['section']         ?? null,
            ]
        );

        $newId = (int) Database::connection()->lastInsertId();
        AuditLogger::log('user.created', 'users', $newId, null, [
            'school_id' => $data['school_id'],
            'role'      => $data['role'] ?? self::ROLE_STUDENT,
        ]);

        return $newId;
    }

    public static function findById(int $id): ?array
    {
        return Database::query('SELECT * FROM users WHERE id = ? LIMIT 1', [$id])->fetch() ?: null;
    }

    public static function findBySchoolId(string $schoolId): ?array
    {
        return Database::query(
            'SELECT * FROM users WHERE school_id = ? LIMIT 1',
            [$schoolId]
        )->fetch() ?: null;
    }

    public static function allByRole(string $role): array
    {
        return Database::query(
            'SELECT id, school_id, first_name, last_name, email, grade_level, section, is_active
             FROM users WHERE role = ? ORDER BY last_name, first_name',
            [$role]
        )->fetchAll();
    }

    public static function update(int $id, array $data): void
    {
        $old = self::findById($id);
        Database::query(
            'UPDATE users SET first_name=?, last_name=?, email=?, contact_number=?,
                    grade_level=?, section=?, is_active=?, updated_at=NOW()
             WHERE id=?',
            [
                $data['first_name'],
                $data['last_name'],
                $data['email']           ?? null,
                $data['contact_number']  ?? null,
                $data['grade_level']     ?? null,
                $data['section']         ?? null,
                $data['is_active']       ?? 1,
                $id,
            ]
        );
        AuditLogger::log('user.updated', 'users', $id, $old, $data);
    }
}
