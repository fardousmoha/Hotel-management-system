<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice <?= e($invoice['invoice_number']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @media print {
            .no-print { display: none !important; }
            body { padding: 0; }
        }
        .invoice { max-width: 800px; margin: 0 auto; }
        .invoice-header { border-bottom: 2px solid #333; padding-bottom: 1rem; margin-bottom: 1.5rem; }
    </style>
</head>
<body class="bg-light py-4">
    <div class="invoice bg-white p-4 shadow-sm rounded">
        <div class="no-print text-end mb-3">
            <button onclick="window.print()" class="btn btn-primary btn-sm">Print Invoice</button>
            <a href="<?= base_url('checkout.php') ?>" class="btn btn-outline-secondary btn-sm">Back to Check-Out</a>
        </div>

        <div class="invoice-header">
            <div class="row">
                <div class="col-6">
                    <h3 class="mb-1"><?= e($hotelName) ?></h3>
                    <?php if ($hotelAddress): ?><p class="text-muted mb-0 small"><?= e($hotelAddress) ?></p><?php endif; ?>
                    <?php if ($hotelPhone): ?><p class="text-muted mb-0 small">Tel: <?= e($hotelPhone) ?></p><?php endif; ?>
                    <?php if ($hotelEmail): ?><p class="text-muted mb-0 small"><?= e($hotelEmail) ?></p><?php endif; ?>
                </div>
                <div class="col-6 text-end">
                    <h4 class="text-uppercase mb-1">Invoice</h4>
                    <p class="mb-0"><strong>#<?= e($invoice['invoice_number']) ?></strong></p>
                    <p class="mb-0 text-muted small">Issued: <?= format_datetime($invoice['issued_at']) ?></p>
                    <p class="mb-0"><?= status_badge($invoice['status']) ?></p>
                </div>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-6">
                <h6 class="text-muted">Bill To</h6>
                <p class="mb-1"><strong><?= e($invoice['first_name'] . ' ' . $invoice['last_name']) ?></strong></p>
                <p class="mb-0"><?= e($invoice['email'] ?? '') ?></p>
                <p class="mb-0"><?= e($invoice['phone'] ?? '') ?></p>
            </div>
            <div class="col-6 text-end">
                <h6 class="text-muted">Booking Details</h6>
                <p class="mb-1">Booking: <strong><?= e($invoice['booking_code'] ?? '-') ?></strong></p>
                <p class="mb-0">Room: <strong><?= e($invoice['room_number'] ?? '-') ?></strong></p>
            </div>
        </div>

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
                <?php foreach ($items as $item): ?>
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
                    <td colspan="3" class="text-end">Subtotal</td>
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
                    <td class="text-end">-<?= format_currency((float) $invoice['discount_amount']) ?></td>
                </tr>
                <?php endif; ?>
                <tr>
                    <td colspan="3" class="text-end"><strong>Total</strong></td>
                    <td class="text-end"><strong><?= format_currency((float) $invoice['total_amount']) ?></strong></td>
                </tr>
                <tr>
                    <td colspan="3" class="text-end">Paid</td>
                    <td class="text-end"><?= format_currency((float) $invoice['paid_amount']) ?></td>
                </tr>
                <tr>
                    <td colspan="3" class="text-end"><strong>Balance Due</strong></td>
                    <td class="text-end"><strong><?= format_currency((float) $invoice['balance']) ?></strong></td>
                </tr>
            </tfoot>
        </table>

        <?php if (!empty($payments)): ?>
        <h6 class="mt-4">Payments</h6>
        <table class="table table-sm">
            <thead>
                <tr>
                    <th>Code</th>
                    <th>Method</th>
                    <th>Date</th>
                    <th class="text-end">Amount</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($payments as $payment): ?>
                <tr>
                    <td><?= e($payment['payment_code']) ?></td>
                    <td><?= e(ucfirst(str_replace('_', ' ', $payment['payment_method']))) ?></td>
                    <td><?= format_datetime($payment['paid_at']) ?></td>
                    <td class="text-end"><?= format_currency((float) $payment['amount']) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>

        <?php if (!empty($invoice['notes'])): ?>
        <p class="mt-3 small text-muted"><strong>Notes:</strong> <?= e($invoice['notes']) ?></p>
        <?php endif; ?>

        <div class="mt-4 pt-3 border-top text-center text-muted small">
            <p class="mb-0">Thank you for staying with us!</p>
        </div>
    </div>
</body>
</html>
