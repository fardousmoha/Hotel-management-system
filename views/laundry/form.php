<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="bi bi-plus-circle me-2"></i>New Laundry Order</h4>
    <a href="<?= base_url('laundry.php') ?>" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Back
    </a>
</div>

<form method="POST" action="<?= base_url('laundry.php?action=create') ?>">
    <?= csrf_field() ?>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">Order Details</div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Customer <span class="text-danger">*</span></label>
                        <select name="customer_id" class="form-select" required>
                            <option value="">Select customer</option>
                            <?php foreach ($customers as $customer): ?>
                            <option value="<?= $customer['id'] ?>">
                                <?= e($customer['first_name'] . ' ' . $customer['last_name']) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Room</label>
                        <select name="room_id" class="form-select">
                            <option value="">No room</option>
                            <?php foreach ($rooms as $room): ?>
                            <option value="<?= $room['id'] ?>">Room <?= e($room['room_number']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Booking</label>
                        <select name="booking_id" class="form-select">
                            <option value="">No booking</option>
                            <?php foreach ($bookings as $booking): ?>
                            <option value="<?= $booking['id'] ?>">
                                <?= e($booking['booking_code']) ?> - <?= e($booking['first_name'] . ' ' . $booking['last_name']) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Pickup Date/Time</label>
                        <input type="datetime-local" name="pickup_date" class="form-control"
                               value="<?= date('Y-m-d\TH:i') ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Notes</label>
                        <textarea name="notes" class="form-control" rows="2"></textarea>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Laundry Items</span>
                    <button type="button" class="btn btn-sm btn-outline-primary" id="addServiceBtn">
                        <i class="bi bi-plus-lg me-1"></i>Add Service
                    </button>
                </div>
                <div class="card-body">
                    <div id="serviceItems">
                        <div class="row g-2 mb-2 service-row">
                            <div class="col-md-7">
                                <select name="service_id[]" class="form-select" required>
                                    <option value="">Select service</option>
                                    <?php foreach ($services as $service): ?>
                                    <option value="<?= $service['id'] ?>">
                                        <?= e($service['name']) ?> - <?= format_currency((float) $service['price']) ?>/<?= e($service['unit']) ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <input type="number" name="quantity[]" class="form-control" value="1" min="1" required>
                            </div>
                            <div class="col-md-2">
                                <button type="button" class="btn btn-outline-danger w-100 remove-service" disabled>
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle me-1"></i>Create Order
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>

<?php
$scripts = <<<'HTML'
<script>
document.getElementById('addServiceBtn').addEventListener('click', function () {
    const container = document.getElementById('serviceItems');
    const firstRow = container.querySelector('.service-row');
    const newRow = firstRow.cloneNode(true);
    newRow.querySelector('select').value = '';
    newRow.querySelector('input').value = '1';
    newRow.querySelector('.remove-service').disabled = false;
    container.appendChild(newRow);
});

document.getElementById('serviceItems').addEventListener('click', function (e) {
    const btn = e.target.closest('.remove-service');
    if (!btn || btn.disabled) return;
    const rows = document.querySelectorAll('.service-row');
    if (rows.length > 1) {
        btn.closest('.service-row').remove();
    }
});
</script>
HTML;
?>
