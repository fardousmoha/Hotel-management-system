<?php
$roomCharges = (float) $booking['room_rate'] * $actualNights;
$estimatedSubtotal = $roomCharges;
$estimatedTax = round($estimatedSubtotal * ($taxRate / 100), 2);
$estimatedTotal = $estimatedSubtotal + $estimatedTax;
$balanceDue = $estimatedTotal - (float) $booking['paid_amount'];
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="bi bi-box-arrow-right me-2"></i>Process Check-Out</h4>
    <a href="<?= base_url('checkout.php') ?>" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Back
    </a>
</div>

<div class="row g-4">
    <div class="col-lg-5">
        <div class="card">
            <div class="card-header">Guest & Stay Details</div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-5">Booking Code</dt>
                    <dd class="col-sm-7"><strong><?= e($booking['booking_code']) ?></strong></dd>
                    <dt class="col-sm-5">Guest</dt>
                    <dd class="col-sm-7"><?= e($booking['first_name'] . ' ' . $booking['last_name']) ?></dd>
                    <dt class="col-sm-5">Room</dt>
                    <dd class="col-sm-7"><?= e($booking['room_number'] ?? '-') ?> (<?= e($booking['room_type'] ?? '-') ?>)</dd>
                    <dt class="col-sm-5">Check-In</dt>
                    <dd class="col-sm-7"><?= format_date($booking['check_in_date']) ?></dd>
                    <dt class="col-sm-5">Scheduled Out</dt>
                    <dd class="col-sm-7"><?= format_date($booking['check_out_date']) ?></dd>
                    <dt class="col-sm-5">Actual Nights</dt>
                    <dd class="col-sm-7"><?= $actualNights ?></dd>
                    <dt class="col-sm-5">Room Rate</dt>
                    <dd class="col-sm-7"><?= format_currency((float) $booking['room_rate']) ?>/night</dd>
                    <dt class="col-sm-5">Already Paid</dt>
                    <dd class="col-sm-7"><?= format_currency((float) $booking['paid_amount']) ?></dd>
                </dl>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card">
            <div class="card-header">Billing & Check-Out</div>
            <div class="card-body">
                <form method="POST" action="<?= base_url('checkout.php?action=process&id=' . $booking['id']) ?>" id="checkoutForm">
                    <?= csrf_field() ?>
                    <input type="hidden" name="booking_id" value="<?= (int) $booking['id'] ?>">

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Additional Charges</label>
                            <div class="input-group">
                                <span class="input-group-text"><?= e(app_config('currency_symbol')) ?></span>
                                <input type="number" name="additional_charges" class="form-control calc-field"
                                       step="0.01" min="0" value="0">
                            </div>
                            <div class="form-text">Minibar, room service, etc.</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Damage Charges</label>
                            <div class="input-group">
                                <span class="input-group-text"><?= e(app_config('currency_symbol')) ?></span>
                                <input type="number" name="damage_charges" class="form-control calc-field"
                                       step="0.01" min="0" value="0">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Discount</label>
                            <div class="input-group">
                                <span class="input-group-text"><?= e(app_config('currency_symbol')) ?></span>
                                <input type="number" name="discount_amount" class="form-control calc-field"
                                       step="0.01" min="0" value="0">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Tax Rate</label>
                            <input type="text" class="form-control" value="<?= $taxRate ?>%" readonly>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Notes</label>
                            <textarea name="notes" class="form-control" rows="2"></textarea>
                        </div>
                    </div>

                    <hr>

                    <div class="bg-light p-3 rounded mb-3" id="summaryBox">
                        <div class="d-flex justify-content-between mb-1">
                            <span>Room Charges (<?= $actualNights ?> nights)</span>
                            <span id="roomCharges"><?= format_currency($roomCharges) ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-1">
                            <span>Additional + Damage</span>
                            <span id="extraCharges"><?= format_currency(0) ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-1">
                            <span>Tax (<?= $taxRate ?>%)</span>
                            <span id="taxAmount"><?= format_currency($estimatedTax) ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-1">
                            <span>Discount</span>
                            <span id="discountDisplay">-<?= format_currency(0) ?></span>
                        </div>
                        <hr class="my-2">
                        <div class="d-flex justify-content-between fw-bold">
                            <span>Total Due</span>
                            <span id="totalDue"><?= format_currency($balanceDue) ?></span>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Payment Amount</label>
                            <div class="input-group">
                                <span class="input-group-text"><?= e(app_config('currency_symbol')) ?></span>
                                <input type="number" name="payment_amount" id="paymentAmount" class="form-control"
                                       step="0.01" min="0" value="<?= number_format(max(0, $balanceDue), 2, '.', '') ?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Payment Method</label>
                            <select name="payment_method" class="form-select">
                                <option value="cash">Cash</option>
                                <option value="credit_card">Credit Card</option>
                                <option value="debit_card">Debit Card</option>
                                <option value="mobile_money">Mobile Money</option>
                                <option value="bank_transfer">Bank Transfer</option>
                            </select>
                        </div>
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-warning">
                            <i class="bi bi-receipt me-1"></i> Complete Check-Out & Generate Invoice
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php
$symbol = app_config('currency_symbol');
$paid = (float) $booking['paid_amount'];
$scripts = <<<HTML
<script>
(function() {
    const roomRate = {$booking['room_rate']};
    const nights = {$actualNights};
    const taxRate = {$taxRate};
    const alreadyPaid = {$paid};
    const symbol = '{$symbol}';

    function format(n) { return symbol + parseFloat(n).toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ','); }

    function recalc() {
        const additional = parseFloat(document.querySelector('[name="additional_charges"]').value) || 0;
        const damage = parseFloat(document.querySelector('[name="damage_charges"]').value) || 0;
        const discount = parseFloat(document.querySelector('[name="discount_amount"]').value) || 0;
        const roomCharges = roomRate * nights;
        const subtotal = roomCharges + additional + damage;
        const tax = Math.round(subtotal * (taxRate / 100) * 100) / 100;
        const total = subtotal + tax - discount;
        const balance = Math.max(0, total - alreadyPaid);

        document.getElementById('extraCharges').textContent = format(additional + damage);
        document.getElementById('taxAmount').textContent = format(tax);
        document.getElementById('discountDisplay').textContent = '-' + format(discount);
        document.getElementById('totalDue').textContent = format(balance);
        document.getElementById('paymentAmount').value = balance.toFixed(2);
    }

    document.querySelectorAll('.calc-field').forEach(el => el.addEventListener('input', recalc));
})();
</script>
HTML;
?>
