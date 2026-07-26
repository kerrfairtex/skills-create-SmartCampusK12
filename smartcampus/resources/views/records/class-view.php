<?php
use App\Helpers\SessionManager;
?>
<?php $pageTitle = 'Class Grades'; ob_start(); ?>

<h4 class="mb-3">
    <i class="bi bi-table me-2 text-primary"></i>Class Grade Sheet
</h4>

<!-- Filter row -->
<form method="GET" action="/teacher/records/class" class="sc-card mb-4">
    <div class="row g-2 align-items-end">
        <div class="col-md-4">
            <label class="form-label fw-semibold mb-1">Subject</label>
            <select name="subject_id" class="form-select form-select-sm">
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
            <select name="school_year_id" class="form-select form-select-sm">
                <?php foreach ($schoolYears as $sy): ?>
                    <option value="<?= $sy['id'] ?>"
                        <?= ($sy['id'] == ($schoolYearId ?? 0)) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($sy['label']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label fw-semibold mb-1">Quarter</label>
            <select name="quarter" class="form-select form-select-sm">
                <?php for ($q = 1; $q <= 4; $q++): ?>
                    <option value="<?= $q ?>" <?= ($q == ($quarter ?? 1)) ? 'selected' : '' ?>>
                        Q<?= $q ?>
                    </option>
                <?php endfor; ?>
            </select>
        </div>
        <div class="col-md-3">
            <button type="submit" class="btn btn-sm btn-primary w-100">
                <i class="bi bi-search me-1"></i>Reload
            </button>
        </div>
    </div>
</form>

<?php if (empty($records)): ?>
    <div class="alert alert-info">Select a subject, school year, and quarter above to view the grade sheet.</div>
<?php else: ?>
<div class="sc-card">
    <div class="sc-card-title">
        Grade Sheet – Quarter <?= $quarter ?>
        <span class="badge bg-primary ms-2"><?= count($records) ?> students</span>
    </div>
    <div class="table-responsive">
        <table class="table sc-table align-middle">
            <thead>
                <tr>
                    <th>School ID</th>
                    <th>Name</th>
                    <th style="width:100px;">Grade (0–100)</th>
                    <th style="width:80px;">Present</th>
                    <th style="width:80px;">Absent</th>
                    <th style="width:80px;">Late</th>
                    <th style="width:110px;">Remarks</th>
                    <th>Save</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($records as $r): ?>
                <tr>
                    <form method="POST" action="/teacher/records/save">
                        <input type="hidden" name="_token"
                               value="<?= htmlspecialchars(SessionManager::csrfToken()) ?>">
                        <input type="hidden" name="student_id"     value="<?= $r['id'] ?>">
                        <input type="hidden" name="subject_id"     value="<?= $subjectId ?>">
                        <input type="hidden" name="school_year_id" value="<?= $schoolYearId ?>">
                        <input type="hidden" name="quarter"        value="<?= $quarter ?>">
                        <td><?= htmlspecialchars($r['school_id']) ?></td>
                        <td><?= htmlspecialchars($r['first_name'] . ' ' . $r['last_name']) ?></td>
                        <td>
                            <input type="number" name="grade" min="0" max="100" step="0.01"
                                   class="form-control form-control-sm grade-input"
                                   value="<?= htmlspecialchars($r['grade'] ?? '') ?>">
                        </td>
                        <td>
                            <input type="number" name="attendance_present" min="0"
                                   class="form-control form-control-sm"
                                   value="<?= (int) ($r['attendance_present'] ?? 0) ?>">
                        </td>
                        <td>
                            <input type="number" name="attendance_absent" min="0"
                                   class="form-control form-control-sm"
                                   value="<?= (int) ($r['attendance_absent'] ?? 0) ?>">
                        </td>
                        <td>
                            <input type="number" name="attendance_late" min="0"
                                   class="form-control form-control-sm"
                                   value="<?= (int) ($r['attendance_late'] ?? 0) ?>">
                        </td>
                        <td>
                            <select name="remarks" class="form-select form-select-sm">
                                <option value="">–</option>
                                <?php foreach (['Passed','Failed','Incomplete','Dropped'] as $rem): ?>
                                    <option value="<?= $rem ?>"
                                        <?= ($r['remarks'] ?? '') === $rem ? 'selected' : '' ?>>
                                        <?= $rem ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </td>
                        <td>
                            <button type="submit" class="btn btn-sm btn-primary">
                                <i class="bi bi-floppy"></i>
                            </button>
                        </td>
                    </form>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>

<?php $content = ob_get_clean(); include __DIR__ . '/../layouts/app.php'; ?>
