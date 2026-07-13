<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="bi bi-box-arrow-in-right me-2"></i>Process Check-In</h4>
    <a href="<?= base_url('checkin.php') ?>" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Back
    </a>
</div>

<div class="row g-4">
    <div class="col-lg-5">
        <div class="card">
            <div class="card-header">Booking Details</div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-5">Booking Code</dt>
                    <dd class="col-sm-7"><strong><?= e($booking['booking_code']) ?></strong></dd>
                    <dt class="col-sm-5">Guest</dt>
                    <dd class="col-sm-7"><?= e($booking['first_name'] . ' ' . $booking['last_name']) ?></dd>
                    <dt class="col-sm-5">Phone</dt>
                    <dd class="col-sm-7"><?= e($booking['phone']) ?></dd>
                    <dt class="col-sm-5">Email</dt>
                    <dd class="col-sm-7"><?= e($booking['email'] ?? '-') ?></dd>
                    <dt class="col-sm-5">Check-In</dt>
                    <dd class="col-sm-7"><?= format_date($booking['check_in_date']) ?></dd>
                    <dt class="col-sm-5">Check-Out</dt>
                    <dd class="col-sm-7"><?= format_date($booking['check_out_date']) ?></dd>
                    <dt class="col-sm-5">Room Type</dt>
                    <dd class="col-sm-7"><?= e($booking['room_type'] ?? '-') ?></dd>
                    <dt class="col-sm-5">Total Amount</dt>
                    <dd class="col-sm-7"><?= format_currency((float) $booking['total_amount']) ?></dd>
                    <dt class="col-sm-5">Status</dt>
                    <dd class="col-sm-7"><?= status_badge($booking['status']) ?></dd>
                </dl>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card">
            <div class="card-header">Assign Room & Check In</div>
            <div class="card-body">
                <form method="POST" action="<?= base_url('checkin.php?action=process&id=' . $booking['id']) ?>">
                    <?= csrf_field() ?>
                    <input type="hidden" name="booking_id" value="<?= (int) $booking['id'] ?>">

                    <?php if ($booking['room_id']): ?>
                    <div class="alert alert-info">
                        <i class="bi bi-door-open me-2"></i>
                        Assigned Room: <strong><?= e($booking['room_number']) ?></strong>
                    </div>
                    <input type="hidden" name="room_id" value="<?= (int) $booking['room_id'] ?>">
                    <?php else: ?>
                    <div class="mb-3">
                        <label class="form-label">Select Room <span class="text-danger">*</span></label>
                        <select name="room_id" class="form-select" required>
                            <option value="">-- Select Room --</option>
                            <?php foreach ($availableRooms as $room): ?>
                            <option value="<?= (int) $room['id'] ?>">
                                <?= e($room['room_number']) ?> - <?= e($room['type_name']) ?>
                                (<?= format_currency((float) $room['price']) ?>/night)
                            </option>
                            <?php endforeach; ?>
                        </select>
                        <?php if (empty($availableRooms)): ?>
                        <div class="form-text text-danger">No available rooms for these dates.</div>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>

                    <div class="mb-3">
                        <label class="form-label">Notes</label>
                        <textarea class="form-control" rows="2" readonly><?= e($booking['special_requests'] ?? 'None') ?></textarea>
                    </div>

                    <button type="submit" class="btn btn-success" <?= empty($booking['room_id']) && empty($availableRooms) ? 'disabled' : '' ?>>
                        <i class="bi bi-check-lg me-1"></i> Complete Check-In
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
