<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">
        <i class="bi bi-person-circle me-2"></i>
        <?= e($customer['first_name'] . ' ' . $customer['last_name']) ?>
    </h4>
    <div>
        <a href="<?= base_url('customers.php?action=edit&id=' . $customer['id']) ?>" class="btn btn-primary">
            <i class="bi bi-pencil me-1"></i> Edit
        </a>
        <a href="<?= base_url('customers.php') ?>" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back
        </a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">Profile</div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-5">Status</dt>
                    <dd class="col-sm-7"><?= status_badge($customer['status']) ?></dd>
                    <dt class="col-sm-5">Gender</dt>
                    <dd class="col-sm-7"><?= e(ucfirst($customer['gender'])) ?></dd>
                    <dt class="col-sm-5">Email</dt>
                    <dd class="col-sm-7"><?= e($customer['email'] ?? '-') ?></dd>
                    <dt class="col-sm-5">Phone</dt>
                    <dd class="col-sm-7"><?= e($customer['phone']) ?></dd>
                    <dt class="col-sm-5">National ID</dt>
                    <dd class="col-sm-7"><?= e($customer['national_id'] ?? '-') ?></dd>
                    <dt class="col-sm-5">Passport</dt>
                    <dd class="col-sm-7"><?= e($customer['passport_number'] ?? '-') ?></dd>
                    <dt class="col-sm-5">Address</dt>
                    <dd class="col-sm-7"><?= e($customer['address'] ?? '-') ?></dd>
                    <dt class="col-sm-5">City</dt>
                    <dd class="col-sm-7"><?= e($customer['city'] ?? '-') ?></dd>
                    <dt class="col-sm-5">Country</dt>
                    <dd class="col-sm-7"><?= e($customer['country'] ?? '-') ?></dd>
                    <dt class="col-sm-5">Member Since</dt>
                    <dd class="col-sm-7"><?= format_date($customer['created_at']) ?></dd>
                </dl>
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-header">Emergency Contact</div>
            <div class="card-body">
                <p class="mb-1"><strong><?= e($customer['emergency_contact_name'] ?? 'Not provided') ?></strong></p>
                <p class="text-muted mb-0"><?= e($customer['emergency_contact_phone'] ?? '-') ?></p>
            </div>
        </div>

        <?php if (!empty($customer['notes'])): ?>
        <div class="card mt-4">
            <div class="card-header">Notes</div>
            <div class="card-body">
                <p class="mb-0"><?= nl2br(e($customer['notes'])) ?></p>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Booking History</span>
                <span class="badge bg-primary"><?= count($bookings) ?> booking(s)</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Code</th>
                                <th>Room</th>
                                <th>Check-In</th>
                                <th>Check-Out</th>
                                <th>Nights</th>
                                <th>Amount</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($bookings as $booking): ?>
                            <tr>
                                <td><?= e($booking['booking_code']) ?></td>
                                <td><?= e($booking['room_number'] ?? 'TBD') ?></td>
                                <td><?= format_date($booking['check_in_date']) ?></td>
                                <td><?= format_date($booking['check_out_date']) ?></td>
                                <td><?= (int) $booking['total_nights'] ?></td>
                                <td><?= format_currency((float) $booking['total_amount']) ?></td>
                                <td><?= status_badge($booking['status']) ?></td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if (empty($bookings)): ?>
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">No bookings yet</td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
