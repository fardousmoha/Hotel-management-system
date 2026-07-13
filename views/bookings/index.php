<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">Bookings</h4>
    <a href="<?= base_url('bookings.php?action=create') ?>" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> New Booking
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover data-table mb-0">
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Guest</th>
                        <th>Room</th>
                        <th>Check-In</th>
                        <th>Check-Out</th>
                        <th>Status</th>
                        <th>Amount</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($bookings as $booking): ?>
                    <tr>
                        <td>
                            <a href="<?= base_url('bookings.php?action=view&id=' . $booking['id']) ?>">
                                <?= e($booking['booking_code']) ?>
                            </a>
                        </td>
                        <td><?= e($booking['first_name'] . ' ' . $booking['last_name']) ?></td>
                        <td><?= e($booking['room_number'] ?? 'TBD') ?></td>
                        <td><?= format_date($booking['check_in_date']) ?></td>
                        <td><?= format_date($booking['check_out_date']) ?></td>
                        <td><?= status_badge($booking['status']) ?></td>
                        <td><?= format_currency((float) $booking['total_amount']) ?></td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="<?= base_url('bookings.php?action=view&id=' . $booking['id']) ?>"
                                   class="btn btn-outline-primary" title="View">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <?php if (!in_array($booking['status'], ['cancelled', 'checked_out'], true)): ?>
                                <a href="<?= base_url('bookings.php?action=edit&id=' . $booking['id']) ?>"
                                   class="btn btn-outline-secondary" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($bookings)): ?>
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">No bookings found</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
