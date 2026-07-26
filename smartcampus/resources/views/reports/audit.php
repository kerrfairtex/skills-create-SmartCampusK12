<?php $pageTitle = 'Audit Trail'; ob_start(); ?>

<h4 class="mb-4">
    <i class="bi bi-journal-text me-2 text-primary"></i>Audit Trail
</h4>

<!-- Filter form -->
<form method="GET" action="/admin/reports/audit" class="sc-card mb-4">
    <div class="row g-3 align-items-end">
        <div class="col-md-3">
            <label class="form-label fw-semibold mb-1">From</label>
            <input type="date" name="from" class="form-control"
                   value="<?= htmlspecialchars($from) ?>">
        </div>
        <div class="col-md-3">
            <label class="form-label fw-semibold mb-1">To</label>
            <input type="date" name="to" class="form-control"
                   value="<?= htmlspecialchars($to) ?>">
        </div>
        <div class="col-md-3">
            <button type="submit" class="btn btn-primary w-100">
                <i class="bi bi-search me-1"></i>Search
            </button>
        </div>
    </div>
</form>

<div class="sc-card">
    <div class="sc-card-title">
        <i class="bi bi-shield-check me-1"></i>
        Transaction Log
        <span class="badge bg-secondary ms-2"><?= count($logs) ?> records</span>
    </div>
    <?php if (empty($logs)): ?>
        <p class="text-muted mb-0">No audit records found for the selected period.</p>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-sm sc-table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Timestamp</th>
                        <th>User</th>
                        <th>Action</th>
                        <th>Model</th>
                        <th>Record ID</th>
                        <th>IP Address</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($logs as $log): ?>
                    <tr>
                        <td class="small text-muted">
                            <?= date('M d, Y H:i:s', strtotime($log['created_at'])) ?>
                        </td>
                        <td>
                            <?php if ($log['school_id']): ?>
                                <span class="fw-semibold"><?= htmlspecialchars($log['school_id']) ?></span>
                                <br><small class="text-muted">
                                    <?= htmlspecialchars($log['first_name'] . ' ' . $log['last_name']) ?>
                                </small>
                            <?php else: ?>
                                <span class="text-muted">–</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <code class="small"><?= htmlspecialchars($log['action']) ?></code>
                        </td>
                        <td class="small"><?= htmlspecialchars($log['model_type'] ?? '–') ?></td>
                        <td class="small"><?= $log['model_id'] ?? '–' ?></td>
                        <td class="small text-muted"><?= htmlspecialchars($log['ip_address'] ?? '–') ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php $content = ob_get_clean(); include __DIR__ . '/../layouts/app.php'; ?>
