<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="bi bi-receipt me-2"></i>Invoice <?= e($invoice['invoice_number']) ?></h4>
    <div class="d-flex gap-2">
        <?php if ((float) $invoice['balance'] > 0): ?>
        <a href="<?= base_url('billing.php?action=payment&id=' . $invoice['id']) ?>" class="btn btn-success">
            <i class="bi bi-cash-coin me-1"></i>Record Payment
        </a>
        <?php endif; ?>
        <a href="<?= base_url('billing.php') ?>" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Back
        </a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Invoice Details</span>
                <?= status_badge($invoice['status']) ?>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <h6 class="text-muted mb-2">Bill To</h6>
                        <p class="mb-1"><strong><?= e($invoice['first_name'] . ' ' . $invoice['last_name']) ?></strong></p>
                        <p class="mb-1"><?= e($invoice['email'] ?? '') ?></p>
                        <p class="mb-0"><?= e($invoice['phone'] ?? '') ?></p>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <p class="mb-1"><strong>Issued:</strong> <?= format_datetime($invoice['issued_at']) ?></p>
                        <p class="mb-1"><strong>Due:</strong> <?= format_date($invoice['due_date']) ?></p>
                        <?php if (!empty($invoice['booking_code'])): ?>
                        <p class="mb-0"><strong>Booking:</strong> <?= e($invoice['booking_code']) ?></p>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th>Description</th>
                                <th class="text-center">Qty</th>
                                <th class="text-end">Unit Price</th>
                                <th class="text-end">Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($invoice['items'] as $item): ?>
                            <tr>
                                <td><?= e($item['description']) ?></td>
                                <td class="text-center"><?= (int) $item['quantity'] ?></td>
                                <td class="text-end"><?= format_currency((float) $item['unit_price']) ?></td>
                                <td class="text-end"><?= format_currency((float) $item['amount']) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="3" class="text-end"><strong>Subtotal</strong></td>
                                <td class="text-end"><?= format_currency((float) $invoice['subtotal']) ?></td>
                            </tr>
                            <?php if ((float) $invoice['tax_amount'] > 0): ?>
                            <tr>
                                <td colspan="3" class="text-end">Tax</td>
                                <td class="text-end"><?= format_currency((float) $invoice['tax_amount']) ?></td>
                            </tr>
                            <?php endif; ?>
                            <?php if ((float) $invoice['discount_amount'] > 0): ?>
                            <tr>
                                <td colspan="3" class="text-end">Discount</td>
                                <td class="text-end text-danger">-<?= format_currency((float) $invoice['discount_amount']) ?></td>
                            </tr>
                            <?php endif; ?>
                            <tr class="table-light">
                                <td colspan="3" class="text-end"><strong>Total</strong></td>
                                <td class="text-end"><strong><?= format_currency((float) $invoice['total_amount']) ?></strong></td>
                            </tr>
                            <tr>
                                <td colspan="3" class="text-end">Paid</td>
                                <td class="text-end text-success"><?= format_currency((float) $invoice['paid_amount']) ?></td>
                            </tr>
                            <tr>
                                <td colspan="3" class="text-end"><strong>Balance Due</strong></td>
                                <td class="text-end"><strong class="text-danger"><?= format_currency((float) $invoice['balance']) ?></strong></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">Payment History</div>
            <div class="card-body p-0">
                <?php if (!empty($payments)): ?>
                <div class="list-group list-group-flush">
                    <?php foreach ($payments as $payment): ?>
                    <div class="list-group-item">
                        <div class="d-flex justify-content-between">
                            <strong><?= format_currency((float) $payment['amount']) ?></strong>
                            <small class="text-muted"><?= format_datetime($payment['paid_at'], 'M d, H:i') ?></small>
                        </div>
                        <small class="text-muted d-block">
                            <?= e(ucfirst(str_replace('_', ' ', $payment['payment_method']))) ?>
                            <?php if (!empty($payment['transaction_ref'])): ?>
                            · Ref: <?= e($payment['transaction_ref']) ?>
                            <?php endif; ?>
                        </small>
                        <?php if (!empty($payment['received_first_name'])): ?>
                        <small class="text-muted">By: <?= e($payment['received_first_name'] . ' ' . $payment['received_last_name']) ?></small>
                        <?php endif; ?>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php else: ?>
                <div class="text-center text-muted py-4">No payments recorded yet</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
