<?php

declare(strict_types=1);

namespace Controllers;

use Models\Laundry;
use Models\Customer;
use Models\Room;
use Models\Booking;
use Helpers\Session;
use Helpers\Validator;
use Helpers\AuditLog;
use Middleware\Auth;

class LaundryController extends Controller
{
    private Laundry $laundry;
    private Customer $customer;
    private Room $room;
    private Booking $booking;

    public function __construct()
    {
        $this->laundry = new Laundry();
        $this->customer = new Customer();
        $this->room = new Room();
        $this->booking = new Booking();
    }

    public function index(): void
    {
        Auth::check();
        Auth::permission('manage_laundry');

        $orders = $this->laundry->getAllOrders();

        $this->view('laundry/index', [
            'pageTitle' => 'Laundry Orders',
            'orders'    => $orders,
        ]);
    }

    public function create(): void
    {
        Auth::check();
        Auth::permission('manage_laundry');

        $services = $this->laundry->getServices();
        $customers = $this->customer->all('first_name', 'ASC');
        $rooms = $this->room->getAllWithDetails();
        $bookings = $this->booking->getPendingCheckOuts();

        $this->view('laundry/form', [
            'pageTitle' => 'New Laundry Order',
            'services'  => $services,
            'customers' => $customers,
            'rooms'     => $rooms,
            'bookings'  => $bookings,
        ]);
    }

    public function store(): void
    {
        Auth::check();
        Auth::permission('manage_laundry');

        if (!$this->validateCsrf()) {
            redirect(base_url('laundry.php?action=create'));
        }

        $customerId = $this->getInt('customer_id');
        $serviceIds = $_POST['service_id'] ?? [];
        $quantities = $_POST['quantity'] ?? [];

        $validator = new Validator(['customer_id' => (string) $customerId]);
        $validator->required('customer_id');

        if ($validator->fails()) {
            flash('error', $validator->firstError());
            redirect(base_url('laundry.php?action=create'));
        }

        if (empty($serviceIds)) {
            flash('error', 'Please add at least one laundry service.');
            redirect(base_url('laundry.php?action=create'));
        }

        $totalAmount = 0.0;
        $items = [];

        foreach ($serviceIds as $index => $serviceId) {
            $serviceId = (int) $serviceId;
            $qty = max(1, (int) ($quantities[$index] ?? 1));
            if ($serviceId <= 0) {
                continue;
            }

            $service = $this->laundry->findService($serviceId);
            if (!$service || $service['status'] !== 'active') {
                continue;
            }

            $amount = (float) $service['price'] * $qty;
            $totalAmount += $amount;
            $items[] = [
                'service_id' => $serviceId,
                'quantity'   => $qty,
                'unit_price' => (float) $service['price'],
                'amount'     => $amount,
            ];
        }

        if (empty($items)) {
            flash('error', 'No valid services selected.');
            redirect(base_url('laundry.php?action=create'));
        }

        $orderId = $this->laundry->createOrder([
            'order_code'    => generate_code('LND'),
            'booking_id'    => $this->getInt('booking_id') ?: null,
            'customer_id'   => $customerId,
            'room_id'       => $this->getInt('room_id') ?: null,
            'total_amount'  => $totalAmount,
            'status'        => 'pending',
            'pickup_date'   => $this->getPost('pickup_date') ?: date('Y-m-d H:i:s'),
            'notes'         => $this->getPost('notes') ?: null,
            'created_by'    => Session::get('user_id'),
        ], $items);

        AuditLog::log('create', 'laundry', 'Laundry order created', $orderId);
        flash('success', 'Laundry order created successfully.');
        redirect(base_url('laundry.php'));
    }

    public function updateStatus(int $id): void
    {
        Auth::check();
        Auth::permission('manage_laundry');

        if (!$this->validateCsrf()) {
            redirect(base_url('laundry.php'));
        }

        $status = $this->getPost('status');
        if (!$this->laundry->updateStatus($id, $status)) {
            flash('error', 'Invalid status.');
            redirect(base_url('laundry.php'));
        }

        AuditLog::log('update', 'laundry', "Laundry status updated to {$status}", $id);
        flash('success', 'Order status updated.');
        redirect(base_url('laundry.php'));
    }
}
