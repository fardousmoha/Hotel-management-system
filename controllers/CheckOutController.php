<?php

declare(strict_types=1);

namespace Controllers;

use Models\Booking;
use Models\Room;
use Models\Invoice;
use Models\Payment;
use Models\Setting;
use Helpers\AuditLog;
use Helpers\Session;
use Middleware\Auth;
use Config\Database;

class CheckOutController extends Controller
{
    private Booking $booking;
    private Room $room;
    private Invoice $invoice;
    private Payment $payment;
    private Setting $setting;

    public function __construct()
    {
        $this->booking = new Booking();
        $this->room = new Room();
        $this->invoice = new Invoice();
        $this->payment = new Payment();
        $this->setting = new Setting();
    }

    public function index(): void
    {
        Auth::permission('check_out');

        $bookings = $this->booking->getPendingCheckOuts();

        $this->view('checkout/index', [
            'pageTitle' => 'Check-Out',
            'bookings'  => $bookings,
        ]);
    }

    public function process(): void
    {
        Auth::permission('check_out');

        $bookingId = (int) ($_GET['id'] ?? $_POST['booking_id'] ?? 0);
        $booking = $this->booking->findWithDetails($bookingId);

        if (!$booking) {
            flash('error', 'Booking not found.');
            redirect(base_url('checkout.php'));
        }

        if ($booking['status'] !== 'checked_in') {
            flash('error', 'Only checked-in guests can be checked out.');
            redirect(base_url('checkout.php'));
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->handleCheckOut($booking);
            return;
        }

        $taxRate = (float) ($this->setting->get('tax_rate') ?? app_config('tax_rate', 15));
        $actualNights = $this->booking->calculateNights(
            $booking['check_in_date'],
            date('Y-m-d')
        );

        $this->view('checkout/process', [
            'pageTitle'    => 'Process Check-Out',
            'booking'      => $booking,
            'taxRate'      => $taxRate,
            'actualNights' => $actualNights,
        ]);
    }

    public function invoice(): void
    {
        Auth::permission('check_out');

        $invoiceId = (int) ($_GET['id'] ?? 0);
        $invoice = $this->invoice->findWithDetails($invoiceId);

        if (!$invoice) {
            flash('error', 'Invoice not found.');
            redirect(base_url('checkout.php'));
        }

        $items = $this->invoice->getItems($invoiceId);
        $payments = $this->payment->getByInvoice($invoiceId);

        $this->viewPartial('checkout/invoice', [
            'invoice'      => $invoice,
            'items'        => $items,
            'payments'     => $payments,
            'hotelName'    => $this->setting->get('hotel_name', app_config('name')),
            'hotelAddress' => $this->setting->get('hotel_address', ''),
            'hotelPhone'   => $this->setting->get('hotel_phone', ''),
            'hotelEmail'   => $this->setting->get('hotel_email', ''),
        ]);
    }

    private function handleCheckOut(array $booking): void
    {
        if (!$this->validateCsrf()) {
            redirect(base_url('checkout.php?action=process&id=' . $booking['id']));
        }

        $additionalCharges = $this->getFloat('additional_charges');
        $damageCharges = $this->getFloat('damage_charges');
        $discountAmount = $this->getFloat('discount_amount');
        $paymentAmount = $this->getFloat('payment_amount');
        $paymentMethod = $this->getPost('payment_method', 'cash');
        $notes = $this->getPost('notes');

        $taxRate = (float) ($this->setting->get('tax_rate') ?? app_config('tax_rate', 15));
        $actualNights = $this->booking->calculateNights(
            $booking['check_in_date'],
            date('Y-m-d')
        );

        $roomCharges = (float) $booking['room_rate'] * $actualNights;
        $subtotal = $roomCharges + $additionalCharges + $damageCharges;
        $taxAmount = round($subtotal * ($taxRate / 100), 2);
        $totalAmount = $subtotal + $taxAmount - $discountAmount;
        $previouslyPaid = (float) $booking['paid_amount'];
        $totalPaid = $previouslyPaid + $paymentAmount;
        $balance = max(0, $totalAmount - $totalPaid);

        $paymentStatus = 'unpaid';
        if ($totalPaid >= $totalAmount) {
            $paymentStatus = 'paid';
        } elseif ($totalPaid > 0) {
            $paymentStatus = 'partial';
        }

        $db = Database::getConnection();
        $db->beginTransaction();

        try {
            $now = date('Y-m-d H:i:s');
            $userId = Session::get('user_id');

            $invoiceNumber = $this->invoice->generateNumber();
            $invoiceId = $this->invoice->create([
                'invoice_number'     => $invoiceNumber,
                'booking_id'         => (int) $booking['id'],
                'customer_id'        => (int) $booking['customer_id'],
                'invoice_type'       => 'booking',
                'subtotal'           => $subtotal,
                'tax_amount'         => $taxAmount,
                'discount_amount'    => $discountAmount,
                'damage_charges'     => $damageCharges,
                'additional_charges' => $additionalCharges,
                'total_amount'       => $totalAmount,
                'paid_amount'        => $totalPaid,
                'balance'            => $balance,
                'status'             => $paymentStatus === 'paid' ? 'paid' : ($paymentStatus === 'partial' ? 'partial' : 'sent'),
                'notes'              => $notes ?: null,
                'due_date'           => date('Y-m-d'),
                'issued_at'          => $now,
                'created_by'         => $userId,
            ]);

            $this->invoice->createItem(
                $invoiceId,
                'Room ' . ($booking['room_number'] ?? '') . ' - ' . $actualNights . ' night(s)',
                $actualNights,
                (float) $booking['room_rate']
            );

            if ($additionalCharges > 0) {
                $this->invoice->createItem($invoiceId, 'Additional Charges', 1, $additionalCharges);
            }

            if ($damageCharges > 0) {
                $this->invoice->createItem($invoiceId, 'Damage Charges', 1, $damageCharges);
            }

            if ($paymentAmount > 0) {
                $this->payment->create([
                    'payment_code'   => $this->payment->generateCode(),
                    'invoice_id'     => $invoiceId,
                    'booking_id'     => (int) $booking['id'],
                    'customer_id'    => (int) $booking['customer_id'],
                    'amount'         => $paymentAmount,
                    'payment_method' => $paymentMethod,
                    'notes'          => 'Check-out payment',
                    'received_by'    => $userId,
                    'paid_at'        => $now,
                ]);
            }

            $this->booking->update((int) $booking['id'], [
                'status'          => 'checked_out',
                'checked_out_at'  => $now,
                'total_nights'    => $actualNights,
                'subtotal'        => $roomCharges,
                'tax_amount'      => $taxAmount,
                'discount_amount' => $discountAmount,
                'total_amount'    => $totalAmount,
                'paid_amount'     => $totalPaid,
                'payment_status'  => $paymentStatus,
            ]);

            if ($booking['room_id']) {
                $this->room->updateStatus((int) $booking['room_id'], 'cleaning');
            }

            $db->commit();

            AuditLog::log('check_out', 'checkout', 'Guest checked out: ' . $booking['booking_code'], (int) $booking['id']);
            flash('success', 'Check-out completed. Invoice ' . $invoiceNumber . ' generated.');
            redirect(base_url('checkout.php?action=invoice&id=' . $invoiceId));
        } catch (\Exception $e) {
            $db->rollBack();
            flash('error', 'Check-out failed. Please try again.');
            redirect(base_url('checkout.php?action=process&id=' . $booking['id']));
        }
    }
}
