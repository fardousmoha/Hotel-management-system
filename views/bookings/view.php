<?php
$canEdit = !in_array($booking['status'], ['cancelled', 'checked_out'], true);
$canCancel = !in_array($booking['status'], ['cancelled', 'checked_in', 'checked_out'], true);
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-1">Booking <?= e($booking['booking_code']) ?></h4>
        <div><?= status_badge($booking['status']) ?> <?= status_badge($booking['payment_status']) ?></div>
    </div>
    <div class="d-flex gap-2">
        <?php if ($canEdit): ?>
        <a href="<?= base_url('bookings.php?action=edit&id=' . $booking['id']) ?>" class="btn btn-outline-primary">
            <i class="bi bi-pencil me-1"></i> Edit
        </a>
        <?php endif; ?>
        <a href="<?= base_url('bookings.php') ?>" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Back
        </a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header">Guest Information</div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <small class="text-muted d-block">Guest Name</small>
                        <strong><?= e($booking['first_name'] . ' ' . $booking['last_name']) ?></strong>
                    </div>
                    <div class="col-md-6">
                        <small class="text-muted d-block">Phone</small>
                        <strong><?= e($booking['phone']) ?></strong>
                    </div>
                    <?php if (!empty($booking['email'])): ?>
                    <div class="col-md-6">
                        <small class="text-muted d-block">Email</small>
                        <strong><?= e($booking['email']) ?></strong>
                    </div>
                    <?php endif; ?>
                    <div class="col-md-6">
                        <small class="text-muted d-block">Booking Type</small>
                        <strong><?= e(ucfirst(str_replace('_', ' ', $booking['booking_type']))) ?></strong>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">Stay Details</div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-4">
                        <small class="text-muted d-block">Room</small>
                        <strong><?= e($booking['room_number'] ?? 'Not assigned') ?></strong>
                        <?php if (!empty($booking['room_type'])): ?>
                        <small class="text-muted d-block"><?= e($booking['room_type']) ?></small>
                        <?php endif; ?>
                    </div>
                    <div class="col-md-4">
                        <small class="text-muted d-block">Check-In</small>
                        <strong><?= format_date($booking['check_in_date']) ?></strong>
                    </div>
                    <div class="col-md-4">
                        <small class="text-muted d-block">Check-Out</small>
                        <strong><?= format_date($booking['check_out_date']) ?></strong>
                    </div>
                    <div class="col-md-4">
                        <small class="text-muted d-block">Nights</small>
                        <strong><?= (int) $booking['total_nights'] ?></strong>
                    </div>
                    <div class="col-md-4">
                        <small class="text-muted d-block">Adults</small>
                        <strong><?= (int) $booking['adults'] ?></strong>
                    </div>
                    <div class="col-md-4">
                        <small class="text-muted d-block">Children</small>
                        <strong><?= (int) $booking['children'] ?></strong>
                    </div>
                    <?php if (!empty($booking['special_requests'])): ?>
                    <div class="col-12">
                        <small class="text-muted d-block">Special Requests</small>
                        <p class="mb-0"><?= e($booking['special_requests']) ?></p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <?php if ($booking['status'] === 'cancelled'): ?>
        <div class="card border-danger mb-4">
            <div class="card-header bg-danger text-white">Cancellation</div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <small class="text-muted d-block">Cancelled At</small>
                        <strong><?= format_datetime($booking['cancelled_at']) ?></strong>
                    </div>
                    <div class="col-12">
                        <small class="text-muted d-block">Reason</small>
                        <p class="mb-0"><?= e($booking['cancelled_reason'] ?? 'No reason provided') ?></p>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <div class="col-lg-4">
        <div class="card mb-4">
            <div class="card-header">Payment Summary</div>
            <div class="card-body">
                <table class="table table-sm mb-0">
                    <tr>
                        <td>Room Rate</td>
                        <td class="text-end"><?= format_currency((float) $booking['room_rate']) ?>/night</td>
                    </tr>
                    <tr>
                        <td>Subtotal</td>
                        <td class="text-end"><?= format_currency((float) $booking['subtotal']) ?></td>
                    </tr>
                    <tr>
                        <td>Tax (<?= e((string) app_config('tax_rate', 15)) ?>%)</td>
                        <td class="text-end"><?= format_currency((float) $booking['tax_amount']) ?></td>
                    </tr>
                    <?php if ((float) $booking['discount_amount'] > 0): ?>
                    <tr>
                        <td>Discount</td>
                        <td class="text-end text-danger">-<?= format_currency((float) $booking['discount_amount']) ?></td>
                    </tr>
                    <?php endif; ?>
                    <tr class="fw-bold">
                        <td>Total</td>
                        <td class="text-end"><?= format_currency((float) $booking['total_amount']) ?></td>
                    </tr>
                    <tr>
                        <td>Paid</td>
                        <td class="text-end"><?= format_currency((float) $booking['paid_amount']) ?></td>
                    </tr>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-header">Timeline</div>
            <div class="card-body">
                <small class="text-muted d-block">Created</small>
                <p class="mb-2"><?= format_datetime($booking['created_at']) ?></p>
                <?php if (!empty($booking['checked_in_at'])): ?>
                <small class="text-muted d-block">Checked In</small>
                <p class="mb-2"><?= format_datetime($booking['checked_in_at']) ?></p>
                <?php endif; ?>
                <?php if (!empty($booking['checked_out_at'])): ?>
                <small class="text-muted d-block">Checked Out</small>
                <p class="mb-0"><?= format_datetime($booking['checked_out_at']) ?></p>
                <?php endif; ?>
            </div>
        </div>

        <?php if ($canCancel): ?>
        <div class="card mt-4 border-danger">
            <div class="card-header bg-danger text-white">Cancel Booking</div>
            <div class="card-body">
                <form method="POST" action="<?= base_url('bookings.php?action=cancel&id=' . $booking['id']) ?>"
                      onsubmit="return confirm('Are you sure you want to cancel this booking?');">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label">Cancellation Reason</label>
                        <textarea name="cancelled_reason" class="form-control" rows="2"
                            placeholder="Reason for cancellation..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-danger w-100">
                        <i class="bi bi-x-circle me-1"></i> Cancel Booking
                    </button>
                </form>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>
