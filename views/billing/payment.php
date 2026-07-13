<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="bi bi-cash-coin me-2"></i>Record Payment</h4>
    <a href="<?= base_url('billing.php?action=view&id=' . $invoice['id']) ?>" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Back to Invoice
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card mb-4">
            <div class="card-body">
                <p class="mb-1"><strong>Invoice:</strong> <?= e($invoice['invoice_number']) ?></p>
                <p class="mb-1"><strong>Guest:</strong> <?= e($invoice['first_name'] . ' ' . $invoice['last_name']) ?></p>
                <p class="mb-0"><strong>Balance Due:</strong> <span class="text-danger"><?= format_currency((float) $invoice['balance']) ?></span></p>
            </div>
        </div>

        <div class="card">
            <div class="card-header">Payment Details</div>
            <div class="card-body">
                <form method="POST" action="<?= base_url('billing.php?action=payment&id=' . $invoice['id']) ?>">
                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label for="amount" class="form-label">Amount <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><?= e(app_config('currency_symbol')) ?></span>
                            <input type="number" step="0.01" min="0.01" max="<?= (float) $invoice['balance'] ?>"
                                   class="form-control" id="amount" name="amount" required
                                   value="<?= (float) $invoice['balance'] ?>">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="payment_method" class="form-label">Payment Method <span class="text-danger">*</span></label>
                        <select class="form-select" id="payment_method" name="payment_method" required>
                            <option value="">Select method</option>
                            <?php foreach ($methods as $method): ?>
                            <option value="<?= e($method) ?>"><?= e(ucfirst(str_replace('_', ' ', $method))) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="transaction_ref" class="form-label">Transaction Reference</label>
                        <input type="text" class="form-control" id="transaction_ref" name="transaction_ref"
                               placeholder="Optional reference number">
                    </div>

                    <div class="mb-3">
                        <label for="notes" class="form-label">Notes</label>
                        <textarea class="form-control" id="notes" name="notes" rows="2" placeholder="Optional notes"></textarea>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-check-circle me-1"></i>Record Payment
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
