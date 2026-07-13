<?php

declare(strict_types=1);

namespace Controllers;

use Models\Invoice;
use Models\Payment;
use Helpers\Session;
use Helpers\Validator;
use Helpers\AuditLog;
use Middleware\Auth;

class BillingController extends Controller
{
    private Invoice $invoiceModel;
    private Payment $paymentModel;

    public function __construct()
    {
        $this->invoiceModel = new Invoice();
        $this->paymentModel = new Payment();
    }

    public function index(): void
    {
        Auth::check();
        Auth::permission('manage_billing');

        $invoices = $this->invoiceModel->getAllWithDetails();

        $this->view('billing/index', [
            'pageTitle' => 'Billing & Invoices',
            'invoices'  => $invoices,
        ]);
    }

    public function show(): void
    {
        Auth::check();
        Auth::permission('manage_billing');

        $id = (int) ($_GET['id'] ?? 0);
        $invoice = $this->invoiceModel->findWithDetails($id);
        if (!$invoice) {
            flash('error', 'Invoice not found.');
            redirect(base_url('billing.php'));
        }

        $payments = $this->paymentModel->getHistory($id);

        $this->view('billing/view', [
            'pageTitle' => 'Invoice ' . $invoice['invoice_number'],
            'invoice'   => $invoice,
            'payments'  => $payments,
        ]);
    }

    public function payment(): void
    {
        Auth::check();
        Auth::permission('manage_billing');

        $id = (int) ($_GET['id'] ?? 0);
        $invoice = $this->invoiceModel->findWithDetails($id);
        if (!$invoice) {
            flash('error', 'Invoice not found.');
            redirect(base_url('billing.php'));
        }

        if ((float) $invoice['balance'] <= 0) {
            flash('error', 'This invoice is already fully paid.');
            redirect(base_url('billing.php?action=view&id=' . $id));
        }

        $this->view('billing/payment', [
            'pageTitle' => 'Record Payment',
            'invoice'   => $invoice,
            'methods'   => Payment::methods(),
        ]);
    }

    public function storePayment(): void
    {
        Auth::check();
        Auth::permission('manage_billing');

        if (!$this->validateCsrf()) {
            $id = (int) ($_GET['id'] ?? 0);
            redirect(base_url('billing.php?action=payment&id=' . $id));
        }

        $id = (int) ($_GET['id'] ?? 0);
        $invoice = $this->invoiceModel->find($id);
        if (!$invoice) {
            flash('error', 'Invoice not found.');
            redirect(base_url('billing.php'));
        }

        $amount = $this->getFloat('amount');
        $method = $this->getPost('payment_method');
        $transactionRef = $this->getPost('transaction_ref');
        $notes = $this->getPost('notes');

        $validator = new Validator([
            'amount'         => (string) $amount,
            'payment_method' => $method,
        ]);
        $validator->required('amount')->required('payment_method')->numeric('amount');

        if ($validator->fails()) {
            flash('error', $validator->firstError());
            redirect(base_url('billing.php?action=payment&id=' . $id));
        }

        if (!$this->paymentModel->isValidMethod($method)) {
            flash('error', 'Invalid payment method.');
            redirect(base_url('billing.php?action=payment&id=' . $id));
        }

        if ($amount <= 0) {
            flash('error', 'Payment amount must be greater than zero.');
            redirect(base_url('billing.php?action=payment&id=' . $id));
        }

        $balance = (float) $invoice['balance'];
        if ($amount > $balance) {
            flash('error', 'Payment amount cannot exceed the outstanding balance.');
            redirect(base_url('billing.php?action=payment&id=' . $id));
        }

        $paymentId = $this->paymentModel->record([
            'invoice_id'      => $id,
            'booking_id'      => $invoice['booking_id'],
            'customer_id'     => $invoice['customer_id'],
            'amount'          => $amount,
            'payment_method'  => $method,
            'transaction_ref' => $transactionRef ?: null,
            'notes'           => $notes ?: null,
            'received_by'     => Session::get('user_id'),
        ]);

        AuditLog::log('create', 'billing', "Payment recorded for invoice {$invoice['invoice_number']}", $paymentId);
        flash('success', 'Payment recorded successfully.');
        redirect(base_url('billing.php?action=view&id=' . $id));
    }

    public function createFromBooking(): void
    {
        Auth::check();
        Auth::permission('manage_billing');

        $bookingId = (int) ($_GET['id'] ?? 0);
        $invoiceId = $this->invoiceModel->createFromBooking($bookingId, (int) Session::get('user_id'));
        if (!$invoiceId) {
            flash('error', 'Unable to create invoice from booking.');
            redirect(base_url('bookings.php'));
        }

        AuditLog::log('create', 'billing', 'Invoice created from booking', $invoiceId);
        flash('success', 'Invoice created successfully.');
        redirect(base_url('billing.php?action=view&id=' . $invoiceId));
    }
}
