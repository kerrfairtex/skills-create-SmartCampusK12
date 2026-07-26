<?php
use App\Helpers\SessionManager;
?>
<?php $pageTitle = 'Grade Entry'; ob_start(); ?>

<h4 class="mb-4">
    <i class="bi bi-journal-bookmark me-2 text-primary"></i>Grade &amp; Attendance Entry
</h4>

<div class="sc-card mb-4">
    <div class="sc-card-title">
        <i class="bi bi-funnel me-1"></i>Select Class
    </div>
    <form method="GET" action="/teacher/records/class" class="row g-3">
        <div class="col-md-4">
            <label class="form-label fw-semibold">Subject</label>
            <select name="subject_id" class="form-select" required>
                <option value="">Choose Subject</option>
                <?php foreach ($subjects as $s): ?>
                    <option value="<?= $s['id'] ?>">
                        <?= htmlspecialchars($s['code'] . ' – ' . $s['name']) ?>
                        (Gr.<?= $s['grade_level'] ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label fw-semibold">School Year</label>
            <select name="school_year_id" class="form-select" required>
                <option value="">Select Year</option>
                <?php foreach ($schoolYears as $sy): ?>
                    <option value="<?= $sy['id'] ?>" <?= $sy['is_current'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($sy['label']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label fw-semibold">Quarter</label>
            <select name="quarter" class="form-select">
                <?php for ($q = 1; $q <= 4; $q++): ?>
                    <option value="<?= $q ?>">Q<?= $q ?></option>
                <?php endfor; ?>
            </select>
        </div>
        <div class="col-md-3 d-flex align-items-end">
            <button type="submit" class="btn btn-primary w-100">
                <i class="bi bi-search me-1"></i>Load Class
            </button>
        </div>
    </form>
</div>

<?php $content = ob_get_clean(); include __DIR__ . '/../layouts/app.php'; ?>
