<?php

declare(strict_types=1);

namespace Controllers;

use Models\Restaurant;
use Models\Customer;
use Models\Room;
use Models\Booking;
use Helpers\Session;
use Helpers\Validator;
use Helpers\AuditLog;
use Middleware\Auth;

class RestaurantController extends Controller
{
    private Restaurant $restaurant;
    private Customer $customer;
    private Room $room;
    private Booking $booking;

    public function __construct()
    {
        $this->restaurant = new Restaurant();
        $this->customer = new Customer();
        $this->room = new Room();
        $this->booking = new Booking();
    }

    public function index(): void
    {
        Auth::check();
        Auth::permission('manage_restaurant');

        $orders = $this->restaurant->getAllOrders();

        $this->view('restaurant/index', [
            'pageTitle' => 'Restaurant Orders',
            'orders'    => $orders,
        ]);
    }

    public function menu(): void
    {
        Auth::check();
        Auth::permission('manage_restaurant');

        $menuItems = $this->restaurant->getMenuItems();
        $categories = $this->restaurant->getCategories();

        $this->view('restaurant/menu', [
            'pageTitle'  => 'Menu Management',
            'menuItems'  => $menuItems,
            'categories' => $categories,
        ]);
    }

    public function storeMenuItem(): void
    {
        Auth::check();
        Auth::permission('manage_restaurant');

        if (!$this->validateCsrf()) {
            redirect(base_url('restaurant.php?action=menu'));
        }

        $data = [
            'category_id'       => $this->getInt('category_id'),
            'name'              => $this->getPost('name'),
            'description'       => $this->getPost('description'),
            'price'             => $this->getFloat('price'),
            'is_available'      => isset($_POST['is_available']) ? 1 : 0,
            'preparation_time'  => $this->getInt('preparation_time', 15),
        ];

        $validator = new Validator(array_map('strval', $data));
        $validator->required('category_id')->required('name')->required('price')->numeric('price');

        if ($validator->fails()) {
            flash('error', $validator->firstError());
            redirect(base_url('restaurant.php?action=menu'));
        }

        $id = $this->restaurant->createMenuItem($data);
        AuditLog::log('create', 'restaurant', "Menu item created: {$data['name']}", $id);
        flash('success', 'Menu item added successfully.');
        redirect(base_url('restaurant.php?action=menu'));
    }

    public function updateMenuItem(int $id): void
    {
        Auth::check();
        Auth::permission('manage_restaurant');

        if (!$this->validateCsrf()) {
            redirect(base_url('restaurant.php?action=menu'));
        }

        $item = $this->restaurant->findMenuItem($id);
        if (!$item) {
            flash('error', 'Menu item not found.');
            redirect(base_url('restaurant.php?action=menu'));
        }

        $data = [
            'category_id'       => $this->getInt('category_id'),
            'name'              => $this->getPost('name'),
            'description'       => $this->getPost('description'),
            'price'             => $this->getFloat('price'),
            'is_available'      => isset($_POST['is_available']) ? 1 : 0,
            'preparation_time'  => $this->getInt('preparation_time', 15),
        ];

        $this->restaurant->updateMenuItem($id, $data);
        AuditLog::log('update', 'restaurant', "Menu item updated: {$data['name']}", $id);
        flash('success', 'Menu item updated successfully.');
        redirect(base_url('restaurant.php?action=menu'));
    }

    public function deleteMenuItem(int $id): void
    {
        Auth::check();
        Auth::permission('manage_restaurant');

        if (!$this->validateCsrf()) {
            redirect(base_url('restaurant.php?action=menu'));
        }

        $this->restaurant->deleteMenuItem($id);
        AuditLog::log('delete', 'restaurant', 'Menu item deleted', $id);
        flash('success', 'Menu item deleted.');
        redirect(base_url('restaurant.php?action=menu'));
    }

    public function createOrder(): void
    {
        Auth::check();
        Auth::permission('manage_restaurant');

        $menuItems = $this->restaurant->getAvailableMenuItems();
        $customers = $this->customer->all('first_name', 'ASC');
        $rooms = $this->room->getAllWithDetails();
        $bookings = $this->booking->getPendingCheckOuts();

        $this->view('restaurant/order-form', [
            'pageTitle' => 'New Restaurant Order',
            'menuItems' => $menuItems,
            'customers' => $customers,
            'rooms'     => $rooms,
            'bookings'  => $bookings,
        ]);
    }

    public function storeOrder(): void
    {
        Auth::check();
        Auth::permission('manage_restaurant');

        if (!$this->validateCsrf()) {
            redirect(base_url('restaurant.php?action=create-order'));
        }

        $menuItemIds = $_POST['menu_item_id'] ?? [];
        $quantities = $_POST['quantity'] ?? [];

        if (empty($menuItemIds)) {
            flash('error', 'Please add at least one menu item.');
            redirect(base_url('restaurant.php?action=create-order'));
        }

        $taxRate = (float) app_config('tax_rate', 15);
        $subtotal = 0.0;
        $items = [];

        foreach ($menuItemIds as $index => $menuItemId) {
            $menuItemId = (int) $menuItemId;
            $qty = max(1, (int) ($quantities[$index] ?? 1));
            if ($menuItemId <= 0) {
                continue;
            }

            $menuItem = $this->restaurant->findMenuItem($menuItemId);
            if (!$menuItem || !$menuItem['is_available']) {
                continue;
            }

            $amount = (float) $menuItem['price'] * $qty;
            $subtotal += $amount;
            $items[] = [
                'menu_item_id' => $menuItemId,
                'quantity'     => $qty,
                'unit_price'   => (float) $menuItem['price'],
                'amount'       => $amount,
            ];
        }

        if (empty($items)) {
            flash('error', 'No valid menu items selected.');
            redirect(base_url('restaurant.php?action=create-order'));
        }

        $taxAmount = round($subtotal * ($taxRate / 100), 2);
        $totalAmount = $subtotal + $taxAmount;

        $customerId = $this->getInt('customer_id') ?: null;
        $roomId = $this->getInt('room_id') ?: null;
        $bookingId = $this->getInt('booking_id') ?: null;

        $orderId = $this->restaurant->createOrder([
            'order_code'    => generate_code('ORD'),
            'booking_id'    => $bookingId,
            'customer_id'   => $customerId,
            'room_id'       => $roomId,
            'table_number'  => $this->getPost('table_number') ?: null,
            'subtotal'      => $subtotal,
            'tax_amount'    => $taxAmount,
            'total_amount'  => $totalAmount,
            'status'        => 'pending',
            'kitchen_status'=> 'queued',
            'notes'         => $this->getPost('notes') ?: null,
            'served_by'     => Session::get('user_id'),
        ], $items);

        AuditLog::log('create', 'restaurant', 'Restaurant order created', $orderId);
        flash('success', 'Order created successfully.');
        redirect(base_url('restaurant.php'));
    }

    public function updateKitchenStatus(int $id): void
    {
        Auth::check();
        Auth::permission('manage_restaurant');

        if (!$this->validateCsrf()) {
            redirect(base_url('restaurant.php'));
        }

        $status = $this->getPost('kitchen_status');
        if (!$this->restaurant->updateKitchenStatus($id, $status)) {
            flash('error', 'Invalid kitchen status.');
            redirect(base_url('restaurant.php'));
        }

        AuditLog::log('update', 'restaurant', "Kitchen status updated to {$status}", $id);
        flash('success', 'Kitchen status updated.');
        redirect(base_url('restaurant.php'));
    }
}
