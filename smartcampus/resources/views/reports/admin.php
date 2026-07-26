<?php
use App\Helpers\Database;
?>
<?php $pageTitle = 'Academic Reports'; ob_start(); ?>

<h4 class="mb-4">
    <i class="bi bi-bar-chart-line me-2 text-primary"></i>Academic Reports
</h4>

<!-- School year selector -->
<form method="GET" action="/admin/reports" class="sc-card mb-4">
    <div class="row g-2 align-items-end">
        <div class="col-md-4">
            <label class="form-label fw-semibold mb-1">School Year</label>
            <select name="school_year_id" class="form-select">
                <?php foreach ($schoolYears as $sy): ?>
                    <option value="<?= $sy['id'] ?>"
                        <?= ($sy['id'] == $schoolYearId) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($sy['label']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3">
            <button type="submit" class="btn btn-primary w-100">
                <i class="bi bi-search me-1"></i>Load Report
            </button>
        </div>
    </div>
</form>

<!-- Enrollment stats -->
<?php if (!empty($enrollmentStats)): ?>
<div class="sc-card mb-4">
    <div class="sc-card-title">
        <i class="bi bi-pie-chart me-1"></i>Enrollment Summary
    </div>
    <div class="row g-3">
        <?php
        $colors = [
            'pending'   => 'warning',
            'approved'  => 'success',
            'rejected'  => 'danger',
            'withdrawn' => 'secondary',
        ];
        foreach ($enrollmentStats as $stat):
            $color = $colors[$stat['status']] ?? 'primary';
        ?>
        <div class="col-sm-6 col-lg-3">
            <div class="sc-stat" style="background:var(--bs-<?= $color ?>);">
                <div class="sc-stat-number"><?= $stat['count'] ?></div>
                <div class="sc-stat-label"><?= ucfirst($stat['status']) ?></div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>

<!-- Top students -->
<?php if (!empty($topStudents)): ?>
<div class="sc-card mb-4">
    <div class="sc-card-title">
        <i class="bi bi-trophy me-1"></i>Top Students by GWA
    </div>
    <div class="table-responsive">
        <table class="table sc-table align-middle mb-0">
            <thead>
                <tr>
                    <th>Rank</th>
                    <th>School ID</th>
                    <th>Name</th>
                    <th>Grade Level</th>
                    <th>Section</th>
                    <th>GWA</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($topStudents as $i => $s): ?>
                <tr>
                    <td>
                        <?php if ($i === 0): ?>
                            <i class="bi bi-trophy-fill text-warning fs-5"></i>
                        <?php elseif ($i === 1): ?>
                            <i class="bi bi-trophy text-secondary fs-5"></i>
                        <?php elseif ($i === 2): ?>
                            <i class="bi bi-award text-danger fs-5"></i>
                        <?php else: ?>
                            <?= $i + 1 ?>
                        <?php endif; ?>
                    </td>
                    <td><?= htmlspecialchars($s['school_id']) ?></td>
                    <td><?= htmlspecialchars($s['first_name'] . ' ' . $s['last_name']) ?></td>
                    <td>Grade <?= $s['grade_level'] ?></td>
                    <td><?= htmlspecialchars($s['section'] ?? '–') ?></td>
                    <td class="fw-bold <?= $s['gwa'] >= 90 ? 'text-success' : '' ?>">
                        <?= number_format((float)$s['gwa'], 2) ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>

<!-- Attendance by grade level -->
<?php if (!empty($attendanceRates)): ?>
<div class="sc-card">
    <div class="sc-card-title">
        <i class="bi bi-calendar-check me-1"></i>Attendance Rate by Grade Level
    </div>
    <div class="table-responsive">
        <table class="table sc-table align-middle mb-0">
            <thead>
                <tr>
                    <th>Grade Level</th>
                    <th>Present</th>
                    <th>Absent</th>
                    <th>Late</th>
                    <th>Attendance Rate</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($attendanceRates as $a): ?>
                <tr>
                    <td>Grade <?= $a['grade_level'] ?></td>
                    <td class="text-success"><?= $a['total_present'] ?></td>
                    <td class="text-danger"><?= $a['total_absent'] ?></td>
                    <td class="text-warning"><?= $a['total_late'] ?></td>
                    <td>
                        <div class="progress" style="height:20px;min-width:150px;">
                            <div class="progress-bar <?= ($a['attendance_rate'] ?? 0) >= 80 ? 'bg-success' : 'bg-danger' ?>"
                                 style="width:<?= min($a['attendance_rate'] ?? 0, 100) ?>%">
                                <?= $a['attendance_rate'] ?? 0 ?>%
                            </div>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>

<?php if (empty($enrollmentStats) && empty($topStudents)): ?>
    <div class="alert alert-info">Select a school year to view report data.</div>
<?php endif; ?>

<?php $content = ob_get_clean(); include __DIR__ . '/../layouts/app.php'; ?>
