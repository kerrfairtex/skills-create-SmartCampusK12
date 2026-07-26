<?php
use App\Helpers\SessionManager;
?>
<?php $pageTitle = 'My Academic Records'; ob_start(); ?>

<h4 class="mb-4">
    <i class="bi bi-award me-2 text-primary"></i>My Academic Records
</h4>

<!-- School year selector -->
<form method="GET" action="/student/records" class="sc-card mb-4">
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
                <i class="bi bi-search me-1"></i>View Records
            </button>
        </div>
        <?php if ($gwa !== null): ?>
        <div class="col-md-5 text-end">
            <div class="sc-stat d-inline-block px-4 py-2"
                 style="background:<?= $gwa >= 75 ? 'var(--sc-success)' : 'var(--sc-danger)' ?>">
                <div class="sc-stat-number"><?= $gwa ?></div>
                <div class="sc-stat-label">General Weighted Average</div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</form>

<?php if (empty($records)): ?>
    <div class="alert alert-info">No academic records found for the selected school year.</div>
<?php else: ?>

<!-- Grades table -->
<div class="sc-card mb-4">
    <div class="sc-card-title">
        <i class="bi bi-table me-1"></i>Grades by Subject &amp; Quarter
    </div>
    <div class="table-responsive">
        <table class="table sc-table align-middle mb-0">
            <thead>
                <tr>
                    <th>Subject</th>
                    <th>Units</th>
                    <th>Q1</th><th>Q2</th><th>Q3</th><th>Q4</th>
                    <th>Final</th>
                    <th>Remarks</th>
                </tr>
            </thead>
            <tbody>
            <?php
            // Group by subject
            $bySubject = [];
            foreach ($records as $r) {
                $bySubject[$r['subject_name']][$r['quarter']] = $r;
            }
            foreach ($bySubject as $subjectName => $quarters):
                $row = array_values($quarters)[0];
            ?>
                <tr>
                    <td><?= htmlspecialchars($subjectName) ?></td>
                    <td><?= $row['units'] ?></td>
                    <?php for ($q = 1; $q <= 4; $q++):
                        $g = $quarters[$q]['grade'] ?? null;
                    ?>
                        <td class="<?= $g !== null ? ($g >= 75 ? 'text-success fw-semibold' : 'text-danger fw-semibold') : '' ?>">
                            <?= $g !== null ? number_format((float)$g, 1) : '–' ?>
                        </td>
                    <?php endfor; ?>
                    <?php
                    $grades = array_filter(array_column($quarters, 'grade'), fn($v) => $v !== null);
                    $final  = count($grades) ? round(array_sum($grades) / count($grades), 2) : null;
                    $lastRemark = end($quarters)['remarks'] ?? null;
                    ?>
                    <td class="fw-bold <?= $final !== null ? ($final >= 75 ? 'text-success' : 'text-danger') : '' ?>">
                        <?= $final !== null ? number_format($final, 2) : '–' ?>
                    </td>
                    <td>
                        <?php if ($lastRemark): ?>
                            <span class="badge <?= $lastRemark === 'Passed' ? 'bg-success' : 'bg-danger' ?>">
                                <?= htmlspecialchars($lastRemark) ?>
                            </span>
                        <?php else: ?>–<?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Attendance summary -->
<?php if (!empty($attendance)): ?>
<div class="sc-card">
    <div class="sc-card-title">
        <i class="bi bi-calendar-check me-1"></i>Attendance Summary
    </div>
    <div class="table-responsive">
        <table class="table sc-table align-middle mb-0">
            <thead>
                <tr>
                    <th>Subject</th>
                    <th>Present</th>
                    <th>Absent</th>
                    <th>Late</th>
                    <th>Attendance Rate</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($attendance as $a):
                $total = $a['total_present'] + $a['total_absent'] + $a['total_late'];
                $rate  = $total > 0 ? round(($a['total_present'] / $total) * 100, 1) : 0;
            ?>
                <tr>
                    <td><?= htmlspecialchars($a['subject_name']) ?></td>
                    <td class="text-success"><?= $a['total_present'] ?></td>
                    <td class="text-danger"><?= $a['total_absent'] ?></td>
                    <td class="text-warning"><?= $a['total_late'] ?></td>
                    <td>
                        <div class="progress" style="height:18px;">
                            <div class="progress-bar <?= $rate >= 80 ? 'bg-success' : 'bg-warning' ?>"
                                 style="width:<?= $rate ?>%">
                                <?= $rate ?>%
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

<?php endif; ?>

<?php $content = ob_get_clean(); include __DIR__ . '/../layouts/app.php'; ?>
