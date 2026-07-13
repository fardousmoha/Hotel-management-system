<?php

declare(strict_types=1);

namespace Models;

class Invoice extends Model
{
    protected string $table = 'invoices';

    public function getAllWithDetails(): array
    {
        $sql = "SELECT i.*, c.first_name, c.last_name, c.phone, b.booking_code
                FROM invoices i
                JOIN customers c ON i.customer_id = c.id
                LEFT JOIN bookings b ON i.booking_id = b.id
                ORDER BY i.created_at DESC";
        return $this->query($sql);
    }

    public function findWithDetails(int $id): ?array
    {
        $sql = "SELECT i.*, c.first_name, c.last_name, c.email, c.phone,
                       b.booking_code, b.check_in_date, b.check_out_date
                FROM invoices i
                JOIN customers c ON i.customer_id = c.id
                LEFT JOIN bookings b ON i.booking_id = b.id
                WHERE i.id = :id";
        $invoice = $this->queryOne($sql, ['id' => $id]);
        if (!$invoice) {
            return null;
        }

        $invoice['items'] = $this->getItems($id);
        return $invoice;
    }

    public function getItems(int $invoiceId): array
    {
        return $this->query(
            "SELECT * FROM invoice_items WHERE invoice_id = :id ORDER BY id",
            ['id' => $invoiceId]
        );
    }

    public function createFromBooking(int $bookingId, int $createdBy): ?int
    {
        $bookingModel = new Booking();
        $booking = $bookingModel->findWithDetails($bookingId);
        if (!$booking) {
            return null;
        }

        $existing = $this->queryOne(
            "SELECT * FROM invoices WHERE booking_id = :booking_id AND status != 'cancelled' LIMIT 1",
            ['booking_id' => $bookingId]
        );
        if ($existing) {
            return (int) $existing['id'];
        }

        $taxRate = (float) app_config('tax_rate', 15);
        $subtotal = (float) $booking['subtotal'];
        $taxAmount = (float) $booking['tax_amount'];
        $discountAmount = (float) $booking['discount_amount'];
        $totalAmount = (float) $booking['total_amount'];
        $paidAmount = (float) $booking['paid_amount'];
        $balance = max(0, $totalAmount - $paidAmount);

        $status = 'draft';
        if ($paidAmount >= $totalAmount && $totalAmount > 0) {
            $status = 'paid';
        } elseif ($paidAmount > 0) {
            $status = 'partial';
        } else {
            $status = 'sent';
        }

        $invoiceId = $this->create([
            'invoice_number'   => generate_code('INV'),
            'booking_id'       => $bookingId,
            'customer_id'      => $booking['customer_id'],
            'invoice_type'     => 'booking',
            'subtotal'         => $subtotal,
            'tax_amount'       => $taxAmount,
            'discount_amount'  => $discountAmount,
            'total_amount'     => $totalAmount,
            'paid_amount'      => $paidAmount,
            'balance'          => $balance,
            'status'           => $status,
            'due_date'         => $booking['check_out_date'],
            'issued_at'        => date('Y-m-d H:i:s'),
            'created_by'       => $createdBy,
        ]);

        $description = 'Room stay';
        if (!empty($booking['room_number'])) {
            $description .= ' - Room ' . $booking['room_number'];
        }
        if (!empty($booking['room_type'])) {
            $description .= ' (' . $booking['room_type'] . ')';
        }
        $description .= ' - ' . $booking['total_nights'] . ' night(s)';

        $this->execute(
            "INSERT INTO invoice_items (invoice_id, description, quantity, unit_price, amount)
             VALUES (:invoice_id, :description, :quantity, :unit_price, :amount)",
            [
                'invoice_id'  => $invoiceId,
                'description' => $description,
                'quantity'    => (int) $booking['total_nights'],
                'unit_price'  => (float) $booking['room_rate'],
                'amount'      => $subtotal,
            ]
        );

        if ($taxAmount > 0) {
            $this->execute(
                "INSERT INTO invoice_items (invoice_id, description, quantity, unit_price, amount)
                 VALUES (:invoice_id, :description, 1, :unit_price, :amount)",
                [
                    'invoice_id'  => $invoiceId,
                    'description' => 'Tax (' . $taxRate . '%)',
                    'unit_price'  => $taxAmount,
                    'amount'      => $taxAmount,
                ]
            );
        }

        return $invoiceId;
    }

    public function updatePaymentTotals(int $invoiceId): void
    {
        $invoice = $this->find($invoiceId);
        if (!$invoice) {
            return;
        }

        $paidAmount = (float) $this->queryOne(
            "SELECT COALESCE(SUM(amount), 0) as total FROM payments WHERE invoice_id = :id",
            ['id' => $invoiceId]
        )['total'];

        $totalAmount = (float) $invoice['total_amount'];
        $balance = max(0, $totalAmount - $paidAmount);

        $status = $invoice['status'];
        if ($balance <= 0 && $totalAmount > 0) {
            $status = 'paid';
        } elseif ($paidAmount > 0) {
            $status = 'partial';
        } elseif (in_array($invoice['status'], ['paid', 'partial'], true)) {
            $status = 'sent';
        }

        $this->update($invoiceId, [
            'paid_amount' => $paidAmount,
            'balance'     => $balance,
            'status'      => $status,
        ]);
    }
}
