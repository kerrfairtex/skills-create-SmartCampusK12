<?php

/**
 * SmartCampus K-12 – Application Router
 * Maps URL patterns to controllers using a simple pattern-matching approach.
 */

use App\Controllers\AuthController;
use App\Controllers\EnrollmentController;
use App\Controllers\RecordController;
use App\Controllers\ReportController;
use App\Helpers\SessionManager;
use App\Models\User;

SessionManager::start();

$method = $_SERVER['REQUEST_METHOD'];
$uri    = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$uri    = rtrim($uri, '/') ?: '/';

// Helper: extract named integer segment from a path like /admin/enrollments/42/approve
function segmentInt(string $uri, int $position): int
{
    $parts = explode('/', trim($uri, '/'));
    return isset($parts[$position]) ? (int) $parts[$position] : 0;
}

// ─── Public routes ────────────────────────────────────────────────────────────
if ($uri === '/' || $uri === '/login') {
    if ($method === 'POST') {
        AuthController::login();
    } else {
        AuthController::showLogin();
    }
    exit;
}

if ($uri === '/logout' && $method === 'POST') {
    AuthController::logout();
    exit;
}

// ─── Student routes ───────────────────────────────────────────────────────────
if ($uri === '/student/dashboard') {
    $user        = SessionManager::user();
    $role        = $user['role'] ?? null;
    include __DIR__ . '/../resources/views/dashboard/student.php';
    exit;
}

if ($uri === '/student/enrollment') {
    $method === 'POST'
        ? EnrollmentController::studentSubmit()
        : EnrollmentController::studentIndex();
    exit;
}

if ($uri === '/student/records') {
    RecordController::studentView();
    exit;
}

// ─── Teacher routes ───────────────────────────────────────────────────────────
if ($uri === '/teacher/dashboard') {
    $user = SessionManager::user();
    include __DIR__ . '/../resources/views/dashboard/teacher.php';
    exit;
}

if ($uri === '/teacher/records') {
    RecordController::teacherIndex();
    exit;
}

if ($uri === '/teacher/records/class') {
    RecordController::classView();
    exit;
}

if ($uri === '/teacher/records/save' && $method === 'POST') {
    RecordController::save();
    exit;
}

if ($uri === '/teacher/reports') {
    ReportController::teacherIndex();
    exit;
}

// ─── Admin routes ─────────────────────────────────────────────────────────────
if ($uri === '/admin/dashboard') {
    $user = SessionManager::user();
    include __DIR__ . '/../resources/views/dashboard/admin.php';
    exit;
}

if ($uri === '/admin/enrollments') {
    EnrollmentController::adminIndex();
    exit;
}

if (preg_match('#^/admin/enrollments/(\d+)/approve$#', $uri, $m) && $method === 'POST') {
    EnrollmentController::approve((int) $m[1]);
    exit;
}

if (preg_match('#^/admin/enrollments/(\d+)/reject$#', $uri, $m) && $method === 'POST') {
    EnrollmentController::reject((int) $m[1]);
    exit;
}

if ($uri === '/admin/reports') {
    ReportController::adminIndex();
    exit;
}

if ($uri === '/admin/reports/audit') {
    ReportController::auditTrail();
    exit;
}

// ─── 404 fallback ─────────────────────────────────────────────────────────────
http_response_code(404);
include __DIR__ . '/../resources/views/errors/404.php';
