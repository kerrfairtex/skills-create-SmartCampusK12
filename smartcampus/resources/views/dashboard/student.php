<?php
use App\Helpers\SessionManager;
use App\Middleware\AuthMiddleware;
use App\Models\Enrollment;
use App\Models\AcademicRecord;
use App\Helpers\Database;

AuthMiddleware::handle('student');
$user        = SessionManager::user();
$studentId   = (int) $user['id'];
$currentYear = Database::query('SELECT * FROM school_years WHERE is_current=1 LIMIT 1')->fetch();
$enrollments = Enrollment::forStudent($studentId);
$currentEnrollment = array_filter($enrollments, fn($e) => $currentYear && $e['school_year_id'] == $currentYear['id']);
$currentEnrollment = array_values($currentEnrollment)[0] ?? null;
?>
<?php $pageTitle = 'My Dashboard'; ob_start(); ?>

<h4 class="mb-4">
    <i class="bi bi-speedometer2 me-2 text-primary"></i>
    My Dashboard
    <small class="text-muted fs-6 ms-2">
        Welcome, <?= htmlspecialchars($user['name']) ?>
    </small>
</h4>

<!-- Enrollment status -->
<div class="sc-card mb-3">
    <div class="sc-card-title">
        <i class="bi bi-clipboard-check me-1"></i>Enrollment Status
        <?php if ($currentYear): ?>
            – S.Y. <?= htmlspecialchars($currentYear['label']) ?>
        <?php endif; ?>
    </div>
    <?php if ($currentEnrollment): ?>
        <p class="mb-1">
            Status:
            <span class="badge badge-<?= htmlspecialchars($currentEnrollment['status']) ?>">
                <?= ucfirst(htmlspecialchars($currentEnrollment['status'])) ?>
            </span>
        </p>
        <?php if ($currentEnrollment['remarks']): ?>
            <p class="small text-muted mb-0">
                Remarks: <?= htmlspecialchars($currentEnrollment['remarks']) ?>
            </p>
        <?php endif; ?>
    <?php else: ?>
        <p class="mb-2 text-muted">You have not yet enrolled for the current school year.</p>
        <a href="/student/enrollment" class="btn btn-sm btn-primary">
            <i class="bi bi-send me-1"></i>Submit Enrollment Request
        </a>
    <?php endif; ?>
</div>

<div class="row g-3">
    <div class="col-md-6">
        <div class="sc-card text-center">
            <i class="bi bi-clipboard-check fs-2 text-primary mb-2"></i>
            <h6 class="fw-semibold">Enrollment</h6>
            <p class="small text-muted">Submit or track your enrollment request.</p>
            <a href="/student/enrollment" class="btn btn-primary w-100">
                <i class="bi bi-arrow-right me-1"></i>Go to Enrollment
            </a>
        </div>
    </div>
    <div class="col-md-6">
        <div class="sc-card text-center">
            <i class="bi bi-award fs-2 text-success mb-2"></i>
            <h6 class="fw-semibold">My Grades &amp; Attendance</h6>
            <p class="small text-muted">View your academic records for any school year.</p>
            <a href="/student/records" class="btn btn-success w-100">
                <i class="bi bi-arrow-right me-1"></i>View Grades
            </a>
        </div>
    </div>
</div>

<?php $content = ob_get_clean(); include __DIR__ . '/../layouts/app.php'; ?>
