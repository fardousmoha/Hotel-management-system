<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="bi bi-receipt me-2"></i>Billing & Invoices</h4>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 data-table">
                <thead>
                    <tr>
                        <th>Invoice #</th>
                        <th>Guest</th>
                        <th>Booking</th>
                        <th>Type</th>
                        <th>Total</th>
                        <th>Paid</th>
                        <th>Balance</th>
                        <th>Status</th>
                        <th>Issued</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($invoices as $invoice): ?>
                    <tr>
                        <td>
                            <a href="<?= base_url('billing.php?action=view&id=' . $invoice['id']) ?>">
                                <?= e($invoice['invoice_number']) ?>
                            </a>
                        </td>
                        <td><?= e($invoice['first_name'] . ' ' . $invoice['last_name']) ?></td>
                        <td><?= e($invoice['booking_code'] ?? '-') ?></td>
                        <td><?= e(ucfirst($invoice['invoice_type'])) ?></td>
                        <td><?= format_currency((float) $invoice['total_amount']) ?></td>
                        <td><?= format_currency((float) $invoice['paid_amount']) ?></td>
                        <td><?= format_currency((float) $invoice['balance']) ?></td>
                        <td><?= status_badge($invoice['status']) ?></td>
                        <td><?= format_datetime($invoice['issued_at']) ?></td>
                        <td>
                            <a href="<?= base_url('billing.php?action=view&id=' . $invoice['id']) ?>" class="btn btn-sm btn-outline-primary" title="View">
                                <i class="bi bi-eye"></i>
                            </a>
                            <?php if ((float) $invoice['balance'] > 0): ?>
                            <a href="<?= base_url('billing.php?action=payment&id=' . $invoice['id']) ?>" class="btn btn-sm btn-outline-success" title="Record Payment">
                                <i class="bi bi-cash-coin"></i>
                            </a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($invoices)): ?>
                    <tr>
                        <td colspan="10" class="text-center text-muted py-4">No invoices found</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
