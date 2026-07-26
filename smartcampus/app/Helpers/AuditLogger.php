<?php

/**
 * SmartCampus K-12 – Audit Logger
 * Records every significant action for accountability and transparency.
 */

namespace App\Helpers;

class AuditLogger
{
    /**
     * @param string      $action     e.g. 'login', 'enrollment.approve', 'grade.update'
     * @param string|null $modelType  Affected table/model name
     * @param int|null    $modelId    Affected record primary key
     * @param array|null  $oldValues  Previous state (for updates)
     * @param array|null  $newValues  New state
     */
    public static function log(
        string  $action,
        ?string $modelType = null,
        ?int    $modelId   = null,
        ?array  $oldValues = null,
        ?array  $newValues = null
    ): void {
        $userId    = $_SESSION['user_id'] ?? null;
        $ipAddress = $_SERVER['REMOTE_ADDR'] ?? null;
        $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? null;

        Database::query(
            'INSERT INTO audit_logs
                (user_id, action, model_type, model_id, old_values, new_values, ip_address, user_agent)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
            [
                $userId,
                $action,
                $modelType,
                $modelId,
                $oldValues !== null ? json_encode($oldValues) : null,
                $newValues !== null ? json_encode($newValues) : null,
                $ipAddress,
                $userAgent,
            ]
        );
    }
}
