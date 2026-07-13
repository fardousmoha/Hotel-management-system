<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="bi bi-plus-circle me-2"></i>New Restaurant Order</h4>
    <a href="<?= base_url('restaurant.php') ?>" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Back
    </a>
</div>

<form method="POST" action="<?= base_url('restaurant.php?action=create-order') ?>" id="orderForm">
    <?= csrf_field() ?>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card mb-4">
                <div class="card-header">Order Info</div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Customer</label>
                        <select name="customer_id" class="form-select">
                            <option value="">Walk-in guest</option>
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
                        <label class="form-label">Table Number</label>
                        <input type="text" name="table_number" class="form-control" placeholder="e.g. T-12">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Notes</label>
                        <textarea name="notes" class="form-control" rows="2" placeholder="Special instructions"></textarea>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Order Items</span>
                    <button type="button" class="btn btn-sm btn-outline-primary" id="addItemBtn">
                        <i class="bi bi-plus-lg me-1"></i>Add Item
                    </button>
                </div>
                <div class="card-body">
                    <div id="orderItems">
                        <div class="row g-2 mb-2 order-item-row">
                            <div class="col-md-7">
                                <select name="menu_item_id[]" class="form-select" required>
                                    <option value="">Select menu item</option>
                                    <?php foreach ($menuItems as $item): ?>
                                    <option value="<?= $item['id'] ?>" data-price="<?= $item['price'] ?>">
                                        <?= e($item['name']) ?> - <?= format_currency((float) $item['price']) ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <input type="number" name="quantity[]" class="form-control" value="1" min="1" required>
                            </div>
                            <div class="col-md-2">
                                <button type="button" class="btn btn-outline-danger w-100 remove-item" disabled>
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
document.getElementById('addItemBtn').addEventListener('click', function () {
    const container = document.getElementById('orderItems');
    const firstRow = container.querySelector('.order-item-row');
    const newRow = firstRow.cloneNode(true);
    newRow.querySelector('select').value = '';
    newRow.querySelector('input').value = '1';
    newRow.querySelector('.remove-item').disabled = false;
    container.appendChild(newRow);
});

document.getElementById('orderItems').addEventListener('click', function (e) {
    const btn = e.target.closest('.remove-item');
    if (!btn || btn.disabled) return;
    const rows = document.querySelectorAll('.order-item-row');
    if (rows.length > 1) {
        btn.closest('.order-item-row').remove();
    }
});
</script>
HTML;
?>
