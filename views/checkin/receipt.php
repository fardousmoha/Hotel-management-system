<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Check-In Receipt - <?= e($booking['booking_code']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @media print {
            .no-print { display: none !important; }
            body { padding: 0; }
        }
        .receipt { max-width: 700px; margin: 0 auto; }
        .receipt-header { border-bottom: 2px solid #333; padding-bottom: 1rem; margin-bottom: 1.5rem; }
    </style>
</head>
<body class="bg-light py-4">
    <div class="receipt bg-white p-4 shadow-sm rounded">
        <div class="no-print text-end mb-3">
            <button onclick="window.print()" class="btn btn-primary btn-sm">
                <i class="bi bi-printer"></i> Print
            </button>
            <a href="<?= base_url('checkin.php') ?>" class="btn btn-outline-secondary btn-sm">Back to Check-In</a>
        </div>

        <div class="receipt-header text-center">
            <h3 class="mb-1"><?= e($hotelName) ?></h3>
            <?php if ($hotelAddress): ?><p class="text-muted mb-0 small"><?= e($hotelAddress) ?></p><?php endif; ?>
            <?php if ($hotelPhone): ?><p class="text-muted mb-0 small">Tel: <?= e($hotelPhone) ?></p><?php endif; ?>
            <h5 class="mt-3 text-uppercase">Check-In Receipt</h5>
        </div>

        <div class="row mb-4">
            <div class="col-6">
                <p class="mb-1"><strong>Booking Code:</strong> <?= e($booking['booking_code']) ?></p>
                <p class="mb-1"><strong>Guest:</strong> <?= e($booking['first_name'] . ' ' . $booking['last_name']) ?></p>
                <p class="mb-1"><strong>Phone:</strong> <?= e($booking['phone']) ?></p>
                <p class="mb-0"><strong>Email:</strong> <?= e($booking['email'] ?? '-') ?></p>
            </div>
            <div class="col-6 text-end">
                <p class="mb-1"><strong>Check-In Date:</strong> <?= format_date($booking['check_in_date']) ?></p>
                <p class="mb-1"><strong>Check-Out Date:</strong> <?= format_date($booking['check_out_date']) ?></p>
                <p class="mb-1"><strong>Checked In At:</strong> <?= format_datetime($booking['checked_in_at']) ?></p>
                <p class="mb-0"><strong>Standard Check-In:</strong> <?= e($checkInTime) ?></p>
            </div>
        </div>

        <table class="table table-bordered">
            <thead class="table-light">
                <tr>
                    <th>Room</th>
                    <th>Room Type</th>
                    <th>Nights</th>
                    <th>Rate/Night</th>
                    <th class="text-end">Amount</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><?= e($booking['room_number'] ?? '-') ?></td>
                    <td><?= e($booking['room_type'] ?? '-') ?></td>
                    <td><?= (int) $booking['total_nights'] ?></td>
                    <td><?= format_currency((float) $booking['room_rate']) ?></td>
                    <td class="text-end"><?= format_currency((float) $booking['subtotal']) ?></td>
                </tr>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="4" class="text-end"><strong>Subtotal</strong></td>
                    <td class="text-end"><?= format_currency((float) $booking['subtotal']) ?></td>
                </tr>
                <?php if ((float) $booking['tax_amount'] > 0): ?>
                <tr>
                    <td colspan="4" class="text-end">Tax</td>
                    <td class="text-end"><?= format_currency((float) $booking['tax_amount']) ?></td>
                </tr>
                <?php endif; ?>
                <?php if ((float) $booking['discount_amount'] > 0): ?>
                <tr>
                    <td colspan="4" class="text-end">Discount</td>
                    <td class="text-end">-<?= format_currency((float) $booking['discount_amount']) ?></td>
                </tr>
                <?php endif; ?>
                <tr>
                    <td colspan="4" class="text-end"><strong>Total</strong></td>
                    <td class="text-end"><strong><?= format_currency((float) $booking['total_amount']) ?></strong></td>
                </tr>
                <tr>
                    <td colspan="4" class="text-end">Paid</td>
                    <td class="text-end"><?= format_currency((float) $booking['paid_amount']) ?></td>
                </tr>
                <tr>
                    <td colspan="4" class="text-end"><strong>Balance Due</strong></td>
                    <td class="text-end"><strong><?= format_currency((float) $booking['total_amount'] - (float) $booking['paid_amount']) ?></strong></td>
                </tr>
            </tfoot>
        </table>

        <div class="mt-4 pt-3 border-top text-center text-muted small">
            <p class="mb-0">Thank you for choosing <?= e($hotelName) ?>. Enjoy your stay!</p>
            <p class="mb-0">Printed on <?= format_datetime(date('Y-m-d H:i:s')) ?></p>
        </div>
    </div>
</body>
</html>
