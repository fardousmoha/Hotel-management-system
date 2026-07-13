<?php
$exportParams = $_GET;
$exportParams['export'] = 'csv';
$exportUrl = base_url('reports.php?' . http_build_query($exportParams));
$actionName = !empty($employeeMode) ? 'employees' : (!empty($customerMode) ? 'customers' : 'bookings');
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="bi bi-file-earmark-text me-2"></i><?= e($pageTitle) ?></h4>
    <div>
        <a href="<?= e($exportUrl) ?>" class="btn btn-outline-success me-2">
            <i class="bi bi-download me-1"></i> Export CSV
        </a>
        <a href="<?= base_url('reports.php') ?>" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back
        </a>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="<?= base_url('reports.php') ?>" class="row g-2 align-items-end">
            <input type="hidden" name="action" value="<?= e($actionName) ?>">
            <?php if (!empty($employeeMode)): ?>
            <div class="col-md-3">
                <label class="form-label">Month</label>
                <input type="month" name="month" class="form-control" value="<?= e($month) ?>">
            </div>
            <?php else: ?>
            <div class="col-md-3">
                <label class="form-label">From</label>
                <input type="date" name="from" class="form-control" value="<?= e($from) ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">To</label>
                <input type="date" name="to" class="form-control" value="<?= e($to) ?>">
            </div>
            <?php if (empty($customerMode)): ?>
            <div class="col-md-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="">All</option>
                    <?php foreach (['pending', 'confirmed', 'checked_in', 'checked_out', 'cancelled'] as $s): ?>
                    <option value="<?= $s ?>" <?= $status === $s ? 'selected' : '' ?>><?= ucfirst(str_replace('_', ' ', $s)) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <?php endif; ?>
            <?php endif; ?>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">Filter</button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <?php if (!empty($employeeMode)): ?>
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Name</th>
                        <th>Department</th>
                        <th>Position</th>
                        <th>Present</th>
                        <th>Absent</th>
                        <th>Late</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($employees as $emp): ?>
                    <tr>
                        <td><?= e($emp['employee_code']) ?></td>
                        <td><?= e($emp['first_name'] . ' ' . $emp['last_name']) ?></td>
                        <td><?= e($emp['department_name'] ?? '-') ?></td>
                        <td><?= e($emp['position'] ?? '-') ?></td>
                        <td><?= (int) $emp['attendance']['present'] ?></td>
                        <td><?= (int) $emp['attendance']['absent'] ?></td>
                        <td><?= (int) $emp['attendance']['late'] ?></td>
                        <td><?= status_badge($emp['status']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php elseif (!empty($customerMode)): ?>
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Bookings</th>
                        <th>Total Spent</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($customers as $cust): ?>
                    <tr>
                        <td><?= e($cust['first_name'] . ' ' . $cust['last_name']) ?></td>
                        <td><?= e($cust['email'] ?? '-') ?></td>
                        <td><?= e($cust['phone']) ?></td>
                        <td><?= (int) $cust['booking_count'] ?></td>
                        <td><?= format_currency((float) $cust['total_spent']) ?></td>
                        <td><?= status_badge($cust['status']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($customers)): ?>
                    <tr><td colspan="6" class="text-center text-muted py-4">No customers found</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
            <?php else: ?>
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Customer</th>
                        <th>Room</th>
                        <th>Check-In</th>
                        <th>Check-Out</th>
                        <th>Nights</th>
                        <th>Amount</th>
                        <th>Payment</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($bookings as $booking): ?>
                    <tr>
                        <td><?= e($booking['booking_code']) ?></td>
                        <td><?= e($booking['first_name'] . ' ' . $booking['last_name']) ?></td>
                        <td><?= e($booking['room_number'] ?? 'TBD') ?></td>
                        <td><?= format_date($booking['check_in_date']) ?></td>
                        <td><?= format_date($booking['check_out_date']) ?></td>
                        <td><?= (int) $booking['total_nights'] ?></td>
                        <td><?= format_currency((float) $booking['total_amount']) ?></td>
                        <td><?= status_badge($booking['payment_status']) ?></td>
                        <td><?= status_badge($booking['status']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($bookings)): ?>
                    <tr><td colspan="9" class="text-center text-muted py-4">No bookings found</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
            <?php endif; ?>
        </div>
    </div>
</div>
