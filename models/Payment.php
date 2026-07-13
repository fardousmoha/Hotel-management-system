<?php

declare(strict_types=1);

namespace Models;

class Payment extends Model
{
    protected string $table = 'payments';

    private const METHODS = ['cash', 'credit_card', 'debit_card', 'mobile_money', 'bank_transfer'];

    public function record(array $data): int
    {
        $paymentId = $this->create([
            'payment_code'    => generate_code('PAY'),
            'invoice_id'      => $data['invoice_id'] ?? null,
            'booking_id'      => $data['booking_id'] ?? null,
            'customer_id'     => $data['customer_id'],
            'amount'          => $data['amount'],
            'payment_method'  => $data['payment_method'],
            'transaction_ref' => $data['transaction_ref'] ?? null,
            'notes'           => $data['notes'] ?? null,
            'received_by'     => $data['received_by'] ?? null,
            'paid_at'         => $data['paid_at'] ?? date('Y-m-d H:i:s'),
        ]);

        if (!empty($data['invoice_id'])) {
            $invoiceModel = new Invoice();
            $invoiceModel->updatePaymentTotals((int) $data['invoice_id']);
        }

        if (!empty($data['booking_id'])) {
            $this->syncBookingPayment((int) $data['booking_id']);
        }

        return $paymentId;
    }

    public function getHistory(?int $invoiceId = null, ?int $bookingId = null): array
    {
        $where = '1=1';
        $params = [];

        if ($invoiceId) {
            $where .= ' AND p.invoice_id = :invoice_id';
            $params['invoice_id'] = $invoiceId;
        }
        if ($bookingId) {
            $where .= ' AND p.booking_id = :booking_id';
            $params['booking_id'] = $bookingId;
        }

        $sql = "SELECT p.*, u.first_name as received_first_name, u.last_name as received_last_name
                FROM payments p
                LEFT JOIN users u ON p.received_by = u.id
                WHERE {$where}
                ORDER BY p.paid_at DESC";

        return $this->query($sql, $params);
    }

    public function isValidMethod(string $method): bool
    {
        return in_array($method, self::METHODS, true);
    }

    public static function methods(): array
    {
        return self::METHODS;
    }

    private function syncBookingPayment(int $bookingId): void
    {
        $total = (float) $this->queryOne(
            "SELECT COALESCE(SUM(amount), 0) as total FROM payments WHERE booking_id = :id",
            ['id' => $bookingId]
        )['total'];

        $bookingModel = new Booking();
        $booking = $bookingModel->find($bookingId);
        if (!$booking) {
            return;
        }

        $paymentStatus = 'unpaid';
        if ($total >= (float) $booking['total_amount']) {
            $paymentStatus = 'paid';
        } elseif ($total > 0) {
            $paymentStatus = 'partial';
        }

        $bookingModel->update($bookingId, [
            'paid_amount'    => $total,
            'payment_status' => $paymentStatus,
        ]);
    }
}
