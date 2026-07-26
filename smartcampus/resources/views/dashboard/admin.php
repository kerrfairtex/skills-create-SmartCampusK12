<?php
use App\Helpers\SessionManager;
use App\Models\Enrollment;
use App\Helpers\Database;
use App\Middleware\AuthMiddleware;

AuthMiddleware::handle('admin');
$user = SessionManager::user();

$currentYear   = Database::query('SELECT * FROM school_years WHERE is_current=1 LIMIT 1')->fetch();
$pendingCount  = count(Enrollment::pendingList());
$studentCount  = count(\App\Models\User::allByRole('student'));
$teacherCount  = count(\App\Models\User::allByRole('teacher'));
$recentPending = array_slice(Enrollment::pendingList(), 0, 5);
?>
<?php $pageTitle = 'Admin Dashboard'; ob_start(); ?>

<h4 class="mb-4">
    <i class="bi bi-speedometer2 me-2 text-primary"></i>
    Admin Dashboard
    <?php if ($currentYear): ?>
        <small class="text-muted fs-6 ms-2">
            S.Y. <?= htmlspecialchars($currentYear['label']) ?>
        </small>
    <?php endif; ?>
</h4>

<!-- Stat tiles -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-lg-3">
        <div class="sc-stat">
            <div class="sc-stat-number"><?= $studentCount ?></div>
            <div class="sc-stat-label"><i class="bi bi-people me-1"></i>Registered Students</div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="sc-stat accent">
            <div class="sc-stat-number"><?= $teacherCount ?></div>
            <div class="sc-stat-label"><i class="bi bi-person-workspace me-1"></i>Teachers</div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="sc-stat" style="background:#17a2b8;">
            <div class="sc-stat-number"><?= $pendingCount ?></div>
            <div class="sc-stat-label"><i class="bi bi-hourglass-split me-1"></i>Pending Enrollments</div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="sc-stat" style="background:#6f42c1;">
            <div class="sc-stat-number">4</div>
            <div class="sc-stat-label"><i class="bi bi-puzzle me-1"></i>Active Modules</div>
        </div>
    </div>
</div>

<!-- Pending enrollments snapshot -->
<div class="sc-card">
    <div class="sc-card-title">
        <i class="bi bi-person-check me-1"></i>Pending Enrollment Requests
        <a href="/admin/enrollments" class="btn btn-sm btn-outline-primary float-end">View All</a>
    </div>
    <?php if (empty($recentPending)): ?>
        <p class="text-muted mb-0">No pending enrollment requests.</p>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-sm sc-table align-middle mb-0">
                <thead>
                    <tr>
                        <th>#</th><th>School ID</th><th>Name</th>
                        <th>Grade</th><th>Submitted</th><th>Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($recentPending as $e): ?>
                    <tr>
                        <td><?= $e['id'] ?></td>
                        <td><?= htmlspecialchars($e['school_id']) ?></td>
                        <td><?= htmlspecialchars($e['first_name'] . ' ' . $e['last_name']) ?></td>
                        <td>Grade <?= $e['grade_level'] ?></td>
                        <td><?= date('M d, Y', strtotime($e['submitted_at'])) ?></td>
                        <td>
                            <a href="/admin/enrollments" class="btn btn-sm btn-primary">Review</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<!-- Quick-access cards -->
<div class="row g-3">
    <div class="col-md-4">
        <div class="sc-card text-center">
            <i class="bi bi-person-check fs-2 text-success mb-2"></i>
            <h6 class="fw-semibold">Enrollment Management</h6>
            <p class="small text-muted">Review, approve, or reject student enrollment requests.</p>
            <a href="/admin/enrollments" class="btn btn-sm btn-success w-100">
                Open Enrollments
            </a>
        </div>
    </div>
    <div class="col-md-4">
        <div class="sc-card text-center">
            <i class="bi bi-bar-chart-line fs-2 text-primary mb-2"></i>
            <h6 class="fw-semibold">Academic Reports</h6>
            <p class="small text-muted">View enrollment stats, top students, and attendance rates.</p>
            <a href="/admin/reports" class="btn btn-sm btn-primary w-100">
                Open Reports
            </a>
        </div>
    </div>
    <div class="col-md-4">
        <div class="sc-card text-center">
            <i class="bi bi-journal-text fs-2 text-warning mb-2"></i>
            <h6 class="fw-semibold">Audit Trail</h6>
            <p class="small text-muted">Review all system transactions for accountability.</p>
            <a href="/admin/reports/audit" class="btn btn-sm btn-warning w-100">
                View Audit Log
            </a>
        </div>
    </div>
</div>

<?php $content = ob_get_clean(); include __DIR__ . '/../layouts/app.php'; ?>
