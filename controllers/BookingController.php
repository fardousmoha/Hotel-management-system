<?php

declare(strict_types=1);

namespace Controllers;

use Models\Booking;
use Models\Customer;
use Models\Room;
use Helpers\Validator;
use Helpers\AuditLog;
use Helpers\Session;
use Middleware\Auth;

class BookingController extends Controller
{
    private Booking $bookingModel;
    private Customer $customerModel;
    private Room $roomModel;

    public function __construct()
    {
        $this->bookingModel = new Booking();
        $this->customerModel = new Customer();
        $this->roomModel = new Room();
    }

    public function index(): void
    {
        Auth::permission('manage_bookings');

        $bookings = $this->bookingModel->getAllWithDetails();

        $this->view('bookings/index', [
            'pageTitle' => 'Bookings',
            'bookings'  => $bookings,
        ]);
    }

    public function create(): void
    {
        Auth::permission('manage_bookings');

        $checkIn = date('Y-m-d');
        $checkOut = date('Y-m-d', strtotime('+1 day'));

        $this->view('bookings/form', [
            'pageTitle'  => 'New Booking',
            'booking'    => null,
            'customers'  => $this->customerModel->all('first_name', 'ASC'),
            'rooms'      => $this->roomModel->getAvailable($checkIn, $checkOut),
            'formAction' => base_url('bookings.php?action=store'),
            'formMethod' => 'POST',
        ]);
    }

    public function store(): void
    {
        Auth::permission('manage_bookings');

        if (!$this->validateCsrf()) {
            redirect(base_url('bookings.php?action=create'));
        }

        $data = $this->collectBookingInput();
        $customerId = $this->resolveCustomerId($data);

        if ($customerId === null) {
            redirect(base_url('bookings.php?action=create'));
        }

        $validator = new Validator(array_merge($data, ['customer_id' => (string) $customerId]));
        $validator
            ->required('customer_id')
            ->required('check_in_date')
            ->required('check_out_date')
            ->date('check_in_date')
            ->date('check_out_date')
            ->required('adults')
            ->numeric('adults');

        if ($validator->fails()) {
            set_old_input($data);
            flash('error', $validator->firstError());
            redirect(base_url('bookings.php?action=create'));
        }

        if ($data['check_out_date'] <= $data['check_in_date']) {
            set_old_input($data);
            flash('error', 'Check-out date must be after check-in date.');
            redirect(base_url('bookings.php?action=create'));
        }

        $roomId = $this->getInt('room_id') ?: null;
        $roomRate = 0.0;

        if ($roomId) {
            $room = $this->roomModel->find($roomId);
            if (!$room) {
                set_old_input($data);
                flash('error', 'Selected room not found.');
                redirect(base_url('bookings.php?action=create'));
            }

            $available = $this->roomModel->getAvailable($data['check_in_date'], $data['check_out_date']);
            $availableIds = array_column($available, 'id');
            if (!in_array($roomId, $availableIds, true)) {
                set_old_input($data);
                flash('error', 'Selected room is not available for the chosen dates.');
                redirect(base_url('bookings.php?action=create'));
            }

            $roomRate = (float) $room['price'];
        }

        $totals = $this->calculateTotals(
            $data['check_in_date'],
            $data['check_out_date'],
            $roomRate
        );

        $bookingType = in_array($data['booking_type'], ['online', 'walk_in'], true)
            ? $data['booking_type']
            : 'walk_in';

        $status = $bookingType === 'online' ? 'pending' : 'confirmed';

        $bookingId = $this->bookingModel->create([
            'booking_code'     => generate_code('BK'),
            'customer_id'      => $customerId,
            'room_id'          => $roomId,
            'booking_type'     => $bookingType,
            'check_in_date'    => $data['check_in_date'],
            'check_out_date'   => $data['check_out_date'],
            'adults'           => max(1, (int) $data['adults']),
            'children'         => max(0, (int) $data['children']),
            'total_nights'     => $totals['total_nights'],
            'room_rate'        => $totals['room_rate'],
            'subtotal'         => $totals['subtotal'],
            'tax_amount'       => $totals['tax_amount'],
            'discount_amount'  => 0,
            'total_amount'     => $totals['total_amount'],
            'status'           => $status,
            'special_requests' => $data['special_requests'] ?: null,
            'created_by'       => Session::get('user_id'),
        ]);

        if ($roomId) {
            $this->roomModel->updateStatus($roomId, 'booked');
        }

        AuditLog::log('create', 'bookings', 'Booking created: ' . $this->bookingModel->find($bookingId)['booking_code'], $bookingId);
        clear_old_input();
        flash('success', 'Booking created successfully.');
        redirect(base_url('bookings.php?action=view&id=' . $bookingId));
    }

    public function show(): void
    {
        Auth::permission('manage_bookings');

        $id = (int) ($_GET['id'] ?? 0);
        $booking = $this->bookingModel->findWithDetails($id);

        if (!$booking) {
            flash('error', 'Booking not found.');
            redirect(base_url('bookings.php'));
        }

        $this->view('bookings/view', [
            'pageTitle' => 'Booking ' . $booking['booking_code'],
            'booking'   => $booking,
        ]);
    }

    public function edit(): void
    {
        Auth::permission('manage_bookings');

        $id = (int) ($_GET['id'] ?? 0);
        $booking = $this->bookingModel->findWithDetails($id);

        if (!$booking) {
            flash('error', 'Booking not found.');
            redirect(base_url('bookings.php'));
        }

        if (in_array($booking['status'], ['cancelled', 'checked_out'], true)) {
            flash('error', 'This booking cannot be edited.');
            redirect(base_url('bookings.php?action=view&id=' . $id));
        }

        $rooms = $this->roomModel->getAvailable(
            $booking['check_in_date'],
            $booking['check_out_date']
        );

        if ($booking['room_id']) {
            $roomIds = array_column($rooms, 'id');
            if (!in_array((int) $booking['room_id'], $roomIds, true)) {
                $currentRoom = $this->roomModel->findWithDetails((int) $booking['room_id']);
                if ($currentRoom) {
                    array_unshift($rooms, $currentRoom);
                }
            }
        }

        $this->view('bookings/form', [
            'pageTitle'  => 'Edit Booking',
            'booking'    => $booking,
            'customers'  => $this->customerModel->all('first_name', 'ASC'),
            'rooms'      => $rooms,
            'formAction' => base_url('bookings.php?action=update&id=' . $id),
            'formMethod' => 'POST',
        ]);
    }

    public function update(): void
    {
        Auth::permission('manage_bookings');

        if (!$this->validateCsrf()) {
            redirect(base_url('bookings.php'));
        }

        $id = (int) ($_GET['id'] ?? 0);
        $booking = $this->bookingModel->find($id);

        if (!$booking) {
            flash('error', 'Booking not found.');
            redirect(base_url('bookings.php'));
        }

        if (in_array($booking['status'], ['cancelled', 'checked_out'], true)) {
            flash('error', 'This booking cannot be edited.');
            redirect(base_url('bookings.php?action=view&id=' . $id));
        }

        $data = $this->collectBookingInput();
        $customerId = $this->getInt('customer_id');

        $validator = new Validator(array_merge($data, ['customer_id' => (string) $customerId]));
        $validator
            ->required('customer_id')
            ->required('check_in_date')
            ->required('check_out_date')
            ->date('check_in_date')
            ->date('check_out_date')
            ->required('adults')
            ->numeric('adults');

        if ($validator->fails()) {
            set_old_input($data);
            flash('error', $validator->firstError());
            redirect(base_url('bookings.php?action=edit&id=' . $id));
        }

        if ($data['check_out_date'] <= $data['check_in_date']) {
            set_old_input($data);
            flash('error', 'Check-out date must be after check-in date.');
            redirect(base_url('bookings.php?action=edit&id=' . $id));
        }

        $roomId = $this->getInt('room_id') ?: null;
        $oldRoomId = $booking['room_id'] ? (int) $booking['room_id'] : null;
        $roomRate = 0.0;

        if ($roomId) {
            $room = $this->roomModel->find($roomId);
            if (!$room) {
                set_old_input($data);
                flash('error', 'Selected room not found.');
                redirect(base_url('bookings.php?action=edit&id=' . $id));
            }

            $available = $this->roomModel->getAvailable(
                $data['check_in_date'],
                $data['check_out_date']
            );
            $availableIds = array_column($available, 'id');
            if (!in_array($roomId, $availableIds, true) && $roomId !== $oldRoomId) {
                set_old_input($data);
                flash('error', 'Selected room is not available for the chosen dates.');
                redirect(base_url('bookings.php?action=edit&id=' . $id));
            }

            $roomRate = (float) $room['price'];
        }

        $totals = $this->calculateTotals(
            $data['check_in_date'],
            $data['check_out_date'],
            $roomRate,
            (float) $booking['discount_amount']
        );

        $bookingType = in_array($data['booking_type'], ['online', 'walk_in'], true)
            ? $data['booking_type']
            : $booking['booking_type'];

        $this->bookingModel->update($id, [
            'customer_id'      => $customerId,
            'room_id'          => $roomId,
            'booking_type'     => $bookingType,
            'check_in_date'    => $data['check_in_date'],
            'check_out_date'   => $data['check_out_date'],
            'adults'           => max(1, (int) $data['adults']),
            'children'         => max(0, (int) $data['children']),
            'total_nights'     => $totals['total_nights'],
            'room_rate'        => $totals['room_rate'],
            'subtotal'         => $totals['subtotal'],
            'tax_amount'       => $totals['tax_amount'],
            'total_amount'     => $totals['total_amount'],
            'special_requests' => $data['special_requests'] ?: null,
        ]);

        if ($oldRoomId && $oldRoomId !== $roomId) {
            $this->roomModel->updateStatus($oldRoomId, 'available');
        }
        if ($roomId && $roomId !== $oldRoomId) {
            $this->roomModel->updateStatus($roomId, 'booked');
        }

        AuditLog::log('update', 'bookings', 'Booking updated: ' . $booking['booking_code'], $id);
        clear_old_input();
        flash('success', 'Booking updated successfully.');
        redirect(base_url('bookings.php?action=view&id=' . $id));
    }

    public function cancel(): void
    {
        Auth::permission('manage_bookings');

        if (!$this->validateCsrf()) {
            redirect(base_url('bookings.php'));
        }

        $id = (int) ($_GET['id'] ?? 0);
        $booking = $this->bookingModel->find($id);

        if (!$booking) {
            flash('error', 'Booking not found.');
            redirect(base_url('bookings.php'));
        }

        if ($booking['status'] === 'cancelled') {
            flash('error', 'Booking is already cancelled.');
            redirect(base_url('bookings.php?action=view&id=' . $id));
        }

        if (in_array($booking['status'], ['checked_in', 'checked_out'], true)) {
            flash('error', 'Cannot cancel a booking that has been checked in or out.');
            redirect(base_url('bookings.php?action=view&id=' . $id));
        }

        $reason = $this->getPost('cancelled_reason', 'Cancelled by staff');

        $this->bookingModel->update($id, [
            'status'           => 'cancelled',
            'cancelled_reason' => $reason,
            'cancelled_at'     => date('Y-m-d H:i:s'),
        ]);

        if ($booking['room_id']) {
            $this->roomModel->updateStatus((int) $booking['room_id'], 'available');
        }

        AuditLog::log('cancel', 'bookings', 'Booking cancelled: ' . $booking['booking_code'], $id);
        flash('success', 'Booking cancelled successfully.');
        redirect(base_url('bookings.php?action=view&id=' . $id));
    }

    private function collectBookingInput(): array
    {
        return [
            'customer_id'      => $this->getPost('customer_id'),
            'customer_mode'    => $this->getPost('customer_mode', 'existing'),
            'new_first_name'   => $this->getPost('new_first_name'),
            'new_last_name'    => $this->getPost('new_last_name'),
            'new_phone'        => $this->getPost('new_phone'),
            'new_email'        => $this->getPost('new_email'),
            'room_id'          => $this->getPost('room_id'),
            'check_in_date'    => $this->getPost('check_in_date'),
            'check_out_date'   => $this->getPost('check_out_date'),
            'adults'           => $this->getPost('adults', '1'),
            'children'         => $this->getPost('children', '0'),
            'booking_type'     => $this->getPost('booking_type', 'walk_in'),
            'special_requests' => $this->getPost('special_requests'),
        ];
    }

    private function resolveCustomerId(array $data): ?int
    {
        if ($data['customer_mode'] === 'new') {
            $validator = new Validator([
                'new_first_name' => $data['new_first_name'],
                'new_last_name'  => $data['new_last_name'],
                'new_phone'      => $data['new_phone'],
                'new_email'      => $data['new_email'],
            ]);
            $validator
                ->required('new_first_name')
                ->required('new_last_name')
                ->required('new_phone');

            if (!empty($data['new_email'])) {
                $validator->email('new_email');
            }

            if ($validator->fails()) {
                set_old_input($data);
                flash('error', $validator->firstError());
                return null;
            }

            return $this->customerModel->create([
                'first_name' => $data['new_first_name'],
                'last_name'  => $data['new_last_name'],
                'phone'      => $data['new_phone'],
                'email'      => $data['new_email'] ?: null,
                'status'     => 'active',
            ]);
        }

        $customerId = (int) $data['customer_id'];
        if ($customerId <= 0 || !$this->customerModel->find($customerId)) {
            set_old_input($data);
            flash('error', 'Please select a valid customer.');
            return null;
        }

        return $customerId;
    }

    private function calculateTotals(string $checkIn, string $checkOut, float $roomRate, float $discount = 0): array
    {
        $nights = $this->bookingModel->calculateNights($checkIn, $checkOut);
        $subtotal = round($roomRate * $nights, 2);
        $taxRate = (float) app_config('tax_rate', 15);
        $taxAmount = round($subtotal * ($taxRate / 100), 2);
        $totalAmount = round($subtotal + $taxAmount - $discount, 2);

        return [
            'total_nights' => $nights,
            'room_rate'    => $roomRate,
            'subtotal'     => $subtotal,
            'tax_amount'   => $taxAmount,
            'total_amount' => max(0, $totalAmount),
        ];
    }
}
