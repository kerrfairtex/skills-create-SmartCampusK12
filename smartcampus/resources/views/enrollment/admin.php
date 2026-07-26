<?php
use App\Helpers\SessionManager;
use App\Models\Enrollment;
?>
<?php $pageTitle = 'Manage Enrollments'; ob_start(); ?>

<h4 class="mb-4">
    <i class="bi bi-person-check me-2 text-primary"></i>Manage Enrollments
</h4>

<!-- Pending enrollments -->
<div class="sc-card mb-4">
    <div class="sc-card-title">
        <i class="bi bi-hourglass-split me-1"></i>
        Pending Requests
        <span class="badge bg-warning text-dark ms-2"><?= count($pending) ?></span>
    </div>
    <?php if (empty($pending)): ?>
        <p class="text-muted mb-0">No pending enrollment requests.</p>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table sc-table align-middle mb-0">
                <thead>
                    <tr>
                        <th>#</th><th>School ID</th><th>Name</th>
                        <th>Grade</th><th>Section</th><th>Submitted</th><th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($pending as $e): ?>
                    <tr>
                        <td><?= $e['id'] ?></td>
                        <td><?= htmlspecialchars($e['school_id']) ?></td>
                        <td><?= htmlspecialchars($e['first_name'] . ' ' . $e['last_name']) ?></td>
                        <td>Grade <?= $e['grade_level'] ?></td>
                        <td><?= htmlspecialchars($e['section'] ?? '–') ?></td>
                        <td><?= date('M d, Y', strtotime($e['submitted_at'])) ?></td>
                        <td class="d-flex gap-2">
                            <!-- Approve -->
                            <form method="POST"
                                  action="/admin/enrollments/<?= $e['id'] ?>/approve">
                                <input type="hidden" name="_token"
                                       value="<?= htmlspecialchars(SessionManager::csrfToken()) ?>">
                                <input type="hidden" name="remarks" value="Approved by admin.">
                                <button type="submit" class="btn btn-sm btn-success"
                                        data-confirm="Approve enrollment #<?= $e['id'] ?>?">
                                    <i class="bi bi-check-lg"></i> Approve
                                </button>
                            </form>
                            <!-- Reject -->
                            <form method="POST"
                                  action="/admin/enrollments/<?= $e['id'] ?>/reject">
                                <input type="hidden" name="_token"
                                       value="<?= htmlspecialchars(SessionManager::csrfToken()) ?>">
                                <input type="hidden" name="remarks" value="Rejected by admin.">
                                <button type="submit" class="btn btn-sm btn-danger"
                                        data-confirm="Reject enrollment #<?= $e['id'] ?>?">
                                    <i class="bi bi-x-lg"></i> Reject
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<!-- All enrollments -->
<div class="sc-card">
    <div class="sc-card-title">
        <i class="bi bi-list-ul me-1"></i>All Enrollments
    </div>
    <div class="table-responsive">
        <table class="table table-sm sc-table align-middle mb-0">
            <thead>
                <tr>
                    <th>#</th><th>School ID</th><th>Name</th>
                    <th>Academic Year</th><th>Grade</th><th>Status</th><th>Submitted</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($all as $e): ?>
                <tr>
                    <td><?= $e['id'] ?></td>
                    <td><?= htmlspecialchars($e['school_id']) ?></td>
                    <td><?= htmlspecialchars($e['first_name'] . ' ' . $e['last_name']) ?></td>
                    <td><?= htmlspecialchars($e['academic_year']) ?></td>
                    <td>Grade <?= $e['grade_level'] ?></td>
                    <td>
                        <span class="badge badge-<?= htmlspecialchars($e['status']) ?>">
                            <?= ucfirst(htmlspecialchars($e['status'])) ?>
                        </span>
                    </td>
                    <td><?= date('M d, Y', strtotime($e['submitted_at'])) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php $content = ob_get_clean(); include __DIR__ . '/../layouts/app.php'; ?>
