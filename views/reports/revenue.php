<?php
$exportParams = $_GET;
$exportParams['export'] = 'csv';
$exportUrl = base_url('reports.php?' . http_build_query($exportParams));
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">
        <i class="bi bi-<?= !empty($expenseMode) ? 'receipt' : 'currency-dollar' ?> me-2"></i>
        <?= e($pageTitle) ?>
    </h4>
    <div>
        <?php if (empty($expenseMode)): ?>
        <a href="<?= e($exportUrl) ?>" class="btn btn-outline-success me-2">
            <i class="bi bi-download me-1"></i> Export CSV
        </a>
        <?php else: ?>
        <?php
        $expExport = ['action' => 'expenses', 'from' => $from, 'to' => $to, 'export' => 'csv'];
        ?>
        <a href="<?= base_url('reports.php?' . http_build_query($expExport)) ?>" class="btn btn-outline-success me-2">
            <i class="bi bi-download me-1"></i> Export CSV
        </a>
        <?php endif; ?>
        <a href="<?= base_url('reports.php') ?>" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back
        </a>
    </div>
</div>

<?php if (!empty($expenseMode)): ?>
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="<?= base_url('reports.php') ?>" class="row g-2 align-items-end">
            <input type="hidden" name="action" value="expenses">
            <div class="col-md-3">
                <label class="form-label">From</label>
                <input type="date" name="from" class="form-control" value="<?= e($from) ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">To</label>
                <input type="date" name="to" class="form-control" value="<?= e($to) ?>">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">Filter</button>
            </div>
        </form>
    </div>
</div>

<div class="alert alert-info">
    Total Expenses: <strong><?= format_currency((float) $expenseTotal) ?></strong>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Category</th>
                        <th>Description</th>
                        <th>Amount</th>
                        <th>Payment Method</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($expenses as $expense): ?>
                    <tr>
                        <td><?= format_date($expense['expense_date']) ?></td>
                        <td><?= e($expense['category']) ?></td>
                        <td><?= e($expense['description']) ?></td>
                        <td><?= format_currency((float) $expense['amount']) ?></td>
                        <td><?= e($expense['payment_method'] ?? '-') ?></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($expenses)): ?>
                    <tr><td colspan="5" class="text-center text-muted py-4">No expenses found</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php else: ?>
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="<?= base_url('reports.php') ?>" class="row g-2 align-items-end">
            <input type="hidden" name="action" value="revenue">
            <div class="col-md-2">
                <label class="form-label">Type</label>
                <select name="type" class="form-select" id="revenueType">
                    <option value="daily" <?= $type === 'daily' ? 'selected' : '' ?>>Daily</option>
                    <option value="monthly" <?= $type === 'monthly' ? 'selected' : '' ?>>Monthly</option>
                    <option value="annual" <?= $type === 'annual' ? 'selected' : '' ?>>Annual</option>
                </select>
            </div>
            <div class="col-md-2 revenue-filter" data-type="daily">
                <label class="form-label">Date</label>
                <input type="date" name="date" class="form-control" value="<?= e($date) ?>">
            </div>
            <div class="col-md-2 revenue-filter" data-type="monthly">
                <label class="form-label">Month</label>
                <input type="month" name="month" class="form-control" value="<?= e($month) ?>">
            </div>
            <div class="col-md-2 revenue-filter" data-type="annual">
                <label class="form-label">Year</label>
                <input type="number" name="year" class="form-control" value="<?= e($year) ?>" min="2020" max="2099">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">Filter</button>
            </div>
        </form>
    </div>
</div>

<div class="alert alert-success">
    Total Revenue: <strong><?= format_currency((float) ($report['total'] ?? 0)) ?></strong>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <?php foreach ($report['headers'] as $header): ?>
                        <th><?= e($header) ?></th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($type === 'daily'): ?>
                        <?php foreach ($report['details'] as $row): ?>
                        <tr>
                            <td><?= e($row['payment_code']) ?></td>
                            <td><?= e($row['first_name'] . ' ' . $row['last_name']) ?></td>
                            <td><?= e(ucfirst(str_replace('_', ' ', $row['payment_method']))) ?></td>
                            <td><?= format_currency((float) $row['amount']) ?></td>
                            <td><?= format_datetime($row['paid_at']) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <?php foreach ($report['details'] as $row): ?>
                        <tr>
                            <td><?= e($type === 'monthly' ? format_date($row['day']) : $row['month']) ?></td>
                            <td><?= (int) $row['transactions'] ?></td>
                            <td><?= format_currency((float) $row['total']) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    <?php if (empty($report['details'])): ?>
                    <tr>
                        <td colspan="<?= count($report['headers']) ?>" class="text-center text-muted py-4">No data found</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php
$scripts = <<<'JS'
<script>
function toggleRevenueFilters() {
    var type = $("#revenueType").val();
    $(".revenue-filter").hide();
    $('.revenue-filter[data-type="' + type + '"]').show();
}
$("#revenueType").on("change", toggleRevenueFilters);
toggleRevenueFilters();
</script>
JS;
?>
<?php endif; ?>
