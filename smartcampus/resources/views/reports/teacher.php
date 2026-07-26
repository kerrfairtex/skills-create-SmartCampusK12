<?php $pageTitle = 'Grade Distribution Report'; ob_start(); ?>

<h4 class="mb-4">
    <i class="bi bi-bar-chart me-2 text-primary"></i>Grade Distribution Report
</h4>

<form method="GET" action="/teacher/reports" class="sc-card mb-4">
    <div class="row g-3 align-items-end">
        <div class="col-md-4">
            <label class="form-label fw-semibold mb-1">Subject</label>
            <select name="subject_id" class="form-select">
                <option value="">Choose Subject</option>
                <?php foreach ($subjects as $s): ?>
                    <option value="<?= $s['id'] ?>"
                        <?= ($s['id'] == ($subjectId ?? 0)) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($s['code'] . ' – ' . $s['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label fw-semibold mb-1">School Year</label>
            <select name="school_year_id" class="form-select">
                <option value="">Select Year</option>
                <?php foreach ($schoolYears as $sy): ?>
                    <option value="<?= $sy['id'] ?>"
                        <?= ($sy['id'] == ($schoolYearId ?? 0)) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($sy['label']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3">
            <button type="submit" class="btn btn-primary w-100">
                <i class="bi bi-search me-1"></i>Generate
            </button>
        </div>
    </div>
</form>

<?php if (!empty($distribution)): ?>
<div class="sc-card">
    <div class="sc-card-title">
        <i class="bi bi-pie-chart me-1"></i>Performance Distribution
    </div>
    <?php
    $total = array_sum(array_column($distribution, 'count'));
    $bandColors = [
        'Outstanding (90-100)'                    => 'success',
        'Very Satisfactory (85-89)'               => 'info',
        'Satisfactory (80-84)'                    => 'primary',
        'Fairly Satisfactory (75-79)'             => 'warning',
        'Did Not Meet Expectations (<75)'         => 'danger',
    ];
    foreach ($distribution as $d):
        $pct   = $total > 0 ? round(($d['count'] / $total) * 100, 1) : 0;
        $color = $bandColors[$d['band']] ?? 'secondary';
    ?>
    <div class="mb-3">
        <div class="d-flex justify-content-between small fw-semibold mb-1">
            <span><?= htmlspecialchars($d['band']) ?></span>
            <span><?= $d['count'] ?> students (<?= $pct ?>%)</span>
        </div>
        <div class="progress" style="height:24px;">
            <div class="progress-bar bg-<?= $color ?>"
                 role="progressbar"
                 style="width:<?= $pct ?>%"
                 aria-valuenow="<?= $pct ?>" aria-valuemin="0" aria-valuemax="100">
                <?= $pct > 10 ? $pct . '%' : '' ?>
            </div>
        </div>
    </div>
    <?php endforeach; ?>

    <div class="text-muted small mt-2">Total students with grades: <?= $total ?></div>
</div>
<?php elseif ($subjectId && $schoolYearId): ?>
    <div class="alert alert-info">No grade data found for the selected subject and school year.</div>
<?php else: ?>
    <div class="alert alert-secondary">Select a subject and school year to view the grade distribution.</div>
<?php endif; ?>

<?php $content = ob_get_clean(); include __DIR__ . '/../layouts/app.php'; ?>
