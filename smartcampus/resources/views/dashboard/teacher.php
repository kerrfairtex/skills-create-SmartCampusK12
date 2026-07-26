<?php
use App\Helpers\SessionManager;
use App\Middleware\AuthMiddleware;
use App\Helpers\Database;

AuthMiddleware::handle('teacher');
$user = SessionManager::user();
$currentYear = Database::query('SELECT * FROM school_years WHERE is_current=1 LIMIT 1')->fetch();
?>
<?php $pageTitle = 'Teacher Dashboard'; ob_start(); ?>

<h4 class="mb-4">
    <i class="bi bi-speedometer2 me-2 text-primary"></i>
    Teacher Dashboard
    <small class="text-muted fs-6 ms-2">
        Welcome, <?= htmlspecialchars($user['name']) ?>
    </small>
</h4>

<?php if ($currentYear): ?>
<div class="alert alert-info">
    <i class="bi bi-calendar2-week me-2"></i>
    Current School Year: <strong><?= htmlspecialchars($currentYear['label']) ?></strong>
    (<?= date('M d, Y', strtotime($currentYear['start_date'])) ?>
    – <?= date('M d, Y', strtotime($currentYear['end_date'])) ?>)
</div>
<?php endif; ?>

<div class="row g-3">
    <div class="col-md-6">
        <div class="sc-card text-center">
            <i class="bi bi-journal-bookmark fs-2 text-primary mb-2"></i>
            <h6 class="fw-semibold">Grade Entry</h6>
            <p class="small text-muted">Record or update student grades and attendance per subject.</p>
            <a href="/teacher/records" class="btn btn-primary w-100">
                <i class="bi bi-pencil-square me-1"></i>Enter Grades
            </a>
        </div>
    </div>
    <div class="col-md-6">
        <div class="sc-card text-center">
            <i class="bi bi-bar-chart fs-2 text-success mb-2"></i>
            <h6 class="fw-semibold">Grade Reports</h6>
            <p class="small text-muted">View grade distribution and performance summary per subject.</p>
            <a href="/teacher/reports" class="btn btn-success w-100">
                <i class="bi bi-graph-up me-1"></i>View Reports
            </a>
        </div>
    </div>
</div>

<?php $content = ob_get_clean(); include __DIR__ . '/../layouts/app.php'; ?>
