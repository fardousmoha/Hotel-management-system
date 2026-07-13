<?php
$isEdit = $booking !== null;
$customerMode = old('customer_mode') ?: ($isEdit ? 'existing' : 'existing');
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><?= $isEdit ? 'Edit Booking' : 'New Booking' ?></h4>
    <a href="<?= base_url('bookings.php') ?>" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Back
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form method="<?= e($formMethod) ?>" action="<?= e($formAction) ?>">
            <?= csrf_field() ?>

            <?php if ($isEdit): ?>
            <input type="hidden" name="customer_mode" value="existing">
            <div class="mb-3">
                <label class="form-label">Customer</label>
                <select name="customer_id" class="form-select" required>
                    <?php foreach ($customers as $customer): ?>
                    <option value="<?= $customer['id'] ?>"
                        <?= ($isEdit && (int) $booking['customer_id'] === (int) $customer['id']) ? 'selected' : '' ?>>
                        <?= e($customer['first_name'] . ' ' . $customer['last_name'] . ' — ' . $customer['phone']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <?php else: ?>
            <div class="mb-4">
                <label class="form-label d-block">Customer</label>
                <div class="btn-group mb-3" role="group">
                    <input type="radio" class="btn-check" name="customer_mode" id="modeExisting" value="existing"
                        <?= $customerMode === 'existing' ? 'checked' : '' ?>>
                    <label class="btn btn-outline-primary" for="modeExisting">Existing Customer</label>
                    <input type="radio" class="btn-check" name="customer_mode" id="modeNew" value="new"
                        <?= $customerMode === 'new' ? 'checked' : '' ?>>
                    <label class="btn btn-outline-primary" for="modeNew">New Customer</label>
                </div>

                <div id="existingCustomerFields" class="<?= $customerMode === 'new' ? 'd-none' : '' ?>">
                    <select name="customer_id" class="form-select">
                        <option value="">Select customer...</option>
                        <?php foreach ($customers as $customer): ?>
                        <option value="<?= $customer['id'] ?>"
                            <?= old('customer_id') == $customer['id'] ? 'selected' : '' ?>>
                            <?= e($customer['first_name'] . ' ' . $customer['last_name'] . ' — ' . $customer['phone']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div id="newCustomerFields" class="<?= $customerMode === 'new' ? '' : 'd-none' ?>">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">First Name</label>
                            <input type="text" name="new_first_name" class="form-control" value="<?= old('new_first_name') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Last Name</label>
                            <input type="text" name="new_last_name" class="form-control" value="<?= old('new_last_name') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Phone</label>
                            <input type="text" name="new_phone" class="form-control" value="<?= old('new_phone') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" name="new_email" class="form-control" value="<?= old('new_email') ?>">
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Check-In Date</label>
                    <input type="date" name="check_in_date" class="form-control" required
                        value="<?= old('check_in_date', $booking['check_in_date'] ?? date('Y-m-d')) ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Check-Out Date</label>
                    <input type="date" name="check_out_date" class="form-control" required
                        value="<?= old('check_out_date', $booking['check_out_date'] ?? date('Y-m-d', strtotime('+1 day'))) ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Room</label>
                    <select name="room_id" class="form-select">
                        <option value="">Select room (optional)...</option>
                        <?php foreach ($rooms as $room): ?>
                        <option value="<?= $room['id'] ?>"
                            data-price="<?= e((string) $room['price']) ?>"
                            <?= ($isEdit && (int) ($booking['room_id'] ?? 0) === (int) $room['id']) || old('room_id') == $room['id'] ? 'selected' : '' ?>>
                            <?= e($room['room_number'] . ' — ' . ($room['type_name'] ?? '') . ' (' . format_currency((float) $room['price']) . '/night)') ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Adults</label>
                    <input type="number" name="adults" class="form-control" min="1" required
                        value="<?= old('adults', (string) ($booking['adults'] ?? 1)) ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Children</label>
                    <input type="number" name="children" class="form-control" min="0"
                        value="<?= old('children', (string) ($booking['children'] ?? 0)) ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Booking Type</label>
                    <select name="booking_type" class="form-select" required>
                        <?php
                        $types = ['walk_in' => 'Walk-In', 'online' => 'Online'];
                        $selectedType = old('booking_type', $booking['booking_type'] ?? 'walk_in');
                        foreach ($types as $value => $label):
                        ?>
                        <option value="<?= $value ?>" <?= $selectedType === $value ? 'selected' : '' ?>>
                            <?= e($label) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-12">
                    <label class="form-label">Special Requests</label>
                    <textarea name="special_requests" class="form-control" rows="3"
                        placeholder="Any special requests or notes..."><?= old('special_requests', $booking['special_requests'] ?? '') ?></textarea>
                </div>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-lg me-1"></i> <?= $isEdit ? 'Update Booking' : 'Create Booking' ?>
                </button>
                <a href="<?= base_url('bookings.php') ?>" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php if (!$isEdit): ?>
<script>
document.querySelectorAll('input[name="customer_mode"]').forEach(function (radio) {
    radio.addEventListener('change', function () {
        document.getElementById('existingCustomerFields').classList.toggle('d-none', this.value !== 'existing');
        document.getElementById('newCustomerFields').classList.toggle('d-none', this.value !== 'new');
    });
});
</script>
<?php endif; ?>
