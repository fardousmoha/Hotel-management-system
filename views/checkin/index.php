<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="bi bi-box-arrow-in-right me-2"></i>Check-In</h4>
    <span class="badge bg-info fs-6"><?= count($bookings) ?> pending</span>
</div>

<div class="card">
    <div class="card-header">Confirmed Bookings Ready for Check-In</div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0" id="checkinTable">
                <thead>
                    <tr>
                        <th>Booking Code</th>
                        <th>Guest</th>
                        <th>Phone</th>
                        <th>Room</th>
                        <th>Check-In Date</th>
                        <th>Check-Out Date</th>
                        <th>Nights</th>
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
                        <td><?= e($booking['room_number'] ?? 'Unassigned') ?></td>
                        <td><?= format_date($booking['check_in_date']) ?></td>
                        <td><?= format_date($booking['check_out_date']) ?></td>
                        <td><?= (int) $booking['total_nights'] ?></td>
                        <td><?= format_currency((float) $booking['total_amount']) ?></td>
                        <td>
                            <a href="<?= base_url('checkin.php?action=process&id=' . $booking['id']) ?>"
                               class="btn btn-sm btn-success">
                                <i class="bi bi-box-arrow-in-right me-1"></i> Process
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($bookings)): ?>
                    <tr>
                        <td colspan="9" class="text-center text-muted py-4">No bookings pending check-in</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php $scripts = '<script>$("#checkinTable").DataTable({ order: [[4, "asc"]] });</script>'; ?>
