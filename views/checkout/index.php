<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="bi bi-box-arrow-right me-2"></i>Check-Out</h4>
    <span class="badge bg-primary fs-6"><?= count($bookings) ?> guest(s)</span>
</div>

<div class="card">
    <div class="card-header">Checked-In Guests Ready for Check-Out</div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0" id="checkoutTable">
                <thead>
                    <tr>
                        <th>Booking Code</th>
                        <th>Guest</th>
                        <th>Phone</th>
                        <th>Room</th>
                        <th>Check-In</th>
                        <th>Check-Out</th>
                        <th>Checked In At</th>
                        <th>Amount</th>
                        <th width="120">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($bookings as $booking): ?>
                    <tr>
                        <td><strong><?= e($booking['booking_code']) ?></strong></td>
                        <td><?= e($booking['first_name'] . ' ' . $booking['last_name']) ?></td>
                        <td><?= e($booking['phone']) ?></td>
                        <td><?= e($booking['room_number'] ?? '-') ?></td>
                        <td><?= format_date($booking['check_in_date']) ?></td>
                        <td><?= format_date($booking['check_out_date']) ?></td>
                        <td><?= format_datetime($booking['checked_in_at']) ?></td>
                        <td><?= format_currency((float) $booking['total_amount']) ?></td>
                        <td>
                            <a href="<?= base_url('checkout.php?action=process&id=' . $booking['id']) ?>"
                               class="btn btn-sm btn-warning">
                                <i class="bi bi-box-arrow-right me-1"></i> Process
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($bookings)): ?>
                    <tr>
                        <td colspan="9" class="text-center text-muted py-4">No guests pending check-out</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php $scripts = '<script>$("#checkoutTable").DataTable({ order: [[5, "asc"]] });</script>'; ?>
