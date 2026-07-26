<?php
use App\Helpers\SessionManager;
use App\Middleware\AuthMiddleware;

AuthMiddleware::handle('student');
$user = SessionManager::user();
$studentId = (int) $user['id'];
?>
<?php $pageTitle = 'My Enrollment'; ob_start(); ?>

<h4 class="mb-4">
    <i class="bi bi-clipboard-check me-2 text-primary"></i>Enrollment
</h4>

<!-- Enrollment request form -->
<?php
$pendingOrApproved = array_filter($enrollments, fn($e) => in_array($e['status'], ['pending', 'approved']));
if (empty($pendingOrApproved)):
?>
<div class="sc-card mb-4">
    <div class="sc-card-title">
        <i class="bi bi-send me-1"></i>Submit Enrollment Request
    </div>
    <form method="POST" action="/student/enrollment">
        <input type="hidden" name="_token"
               value="<?= htmlspecialchars(SessionManager::csrfToken()) ?>">

        <div class="row g-3">
            <div class="col-md-5">
                <label class="form-label fw-semibold">School Year</label>
                <select name="school_year_id" class="form-select" required>
                    <option value="">Select School Year</option>
                    <?php foreach ($schoolYears as $sy): ?>
                        <option value="<?= $sy['id'] ?>"
                            <?= $sy['is_current'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($sy['label']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Grade Level</label>
                <select name="grade_level" class="form-select" required>
                    <option value="">Select</option>
                    <?php for ($g = 7; $g <= 12; $g++): ?>
                        <option value="<?= $g ?>">Grade <?= $g ?></option>
                    <?php endfor; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Section <span class="text-muted">(optional)</span></label>
                <input type="text" name="section" class="form-control" placeholder="e.g. Rizal">
            </div>
        </div>

        <button type="submit" class="btn btn-primary mt-3">
            <i class="bi bi-send me-1"></i>Submit Enrollment Request
        </button>
    </form>
</div>
<?php else: ?>
<div class="alert alert-info mb-4">
    <i class="bi bi-info-circle-fill me-2"></i>
    You already have an active or pending enrollment for this school year.
</div>
<?php endif; ?>

<!-- Enrollment history -->
<div class="sc-card">
    <div class="sc-card-title">
        <i class="bi bi-clock-history me-1"></i>Enrollment History
    </div>
    <?php if (empty($enrollments)): ?>
        <p class="text-muted mb-0">No enrollment records found.</p>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table sc-table align-middle mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>School Year</th>
                        <th>Grade Level</th>
                        <th>Section</th>
                        <th>Status</th>
                        <th>Submitted</th>
                        <th>Remarks</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($enrollments as $e): ?>
                    <tr>
                        <td><?= $e['id'] ?></td>
                        <td><?= htmlspecialchars($e['year_label']) ?></td>
                        <td>Grade <?= $e['grade_level'] ?></td>
                        <td><?= htmlspecialchars($e['section'] ?? '–') ?></td>
                        <td>
                            <span class="badge badge-<?= htmlspecialchars($e['status']) ?>">
                                <?= ucfirst(htmlspecialchars($e['status'])) ?>
                            </span>
                        </td>
                        <td><?= date('M d, Y', strtotime($e['submitted_at'])) ?></td>
                        <td><?= htmlspecialchars($e['remarks'] ?? '–') ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php $content = ob_get_clean(); include __DIR__ . '/../layouts/app.php'; ?>
