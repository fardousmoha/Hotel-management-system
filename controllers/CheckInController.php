<?php

declare(strict_types=1);

namespace Controllers;

use Models\Booking;
use Models\Room;
use Models\Setting;
use Helpers\AuditLog;
use Middleware\Auth;
use Config\Database;

class CheckInController extends Controller
{
    private Booking $booking;
    private Room $room;
    private Setting $setting;

    public function __construct()
    {
        $this->booking = new Booking();
        $this->room = new Room();
        $this->setting = new Setting();
    }

    public function index(): void
    {
        Auth::permission('check_in');

        $bookings = $this->booking->getPendingCheckIns();

        $this->view('checkin/index', [
            'pageTitle' => 'Check-In',
            'bookings'  => $bookings,
        ]);
    }

    public function process(): void
    {
        Auth::permission('check_in');

        $bookingId = (int) ($_GET['id'] ?? $_POST['booking_id'] ?? 0);
        $booking = $this->booking->findWithDetails($bookingId);

        if (!$booking) {
            flash('error', 'Booking not found.');
            redirect(base_url('checkin.php'));
        }

        if ($booking['status'] !== 'confirmed') {
            flash('error', 'Only confirmed bookings can be checked in.');
            redirect(base_url('checkin.php'));
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->handleCheckIn($booking);
            return;
        }

        $availableRooms = [];
        if (!$booking['room_id']) {
            $availableRooms = $this->room->getAvailable(
                $booking['check_in_date'],
                $booking['check_out_date']
            );
        }

        $this->view('checkin/process', [
            'pageTitle'       => 'Process Check-In',
            'booking'         => $booking,
            'availableRooms'  => $availableRooms,
            'hotelName'       => $this->setting->get('hotel_name', app_config('name')),
        ]);
    }

    public function receipt(): void
    {
        Auth::permission('check_in');

        $bookingId = (int) ($_GET['id'] ?? 0);
        $booking = $this->booking->findWithDetails($bookingId);

        if (!$booking || $booking['status'] !== 'checked_in') {
            flash('error', 'Check-in receipt not available.');
            redirect(base_url('checkin.php'));
        }

        $this->viewPartial('checkin/receipt', [
            'booking'   => $booking,
            'hotelName' => $this->setting->get('hotel_name', app_config('name')),
            'hotelAddress' => $this->setting->get('hotel_address', ''),
            'hotelPhone' => $this->setting->get('hotel_phone', ''),
            'checkInTime' => $this->setting->get('check_in_time', '14:00'),
        ]);
    }

    private function handleCheckIn(array $booking): void
    {
        if (!$this->validateCsrf()) {
            redirect(base_url('checkin.php?action=process&id=' . $booking['id']));
        }

        $roomId = $this->getInt('room_id', (int) ($booking['room_id'] ?? 0));

        if (!$roomId) {
            flash('error', 'Please select a room for check-in.');
            redirect(base_url('checkin.php?action=process&id=' . $booking['id']));
        }

        $room = $this->room->find($roomId);
        if (!$room || $room['status'] !== 'available') {
            flash('error', 'Selected room is not available.');
            redirect(base_url('checkin.php?action=process&id=' . $booking['id']));
        }

        $db = Database::getConnection();
        $db->beginTransaction();

        try {
            $now = date('Y-m-d H:i:s');

            $this->booking->update((int) $booking['id'], [
                'room_id'       => $roomId,
                'status'        => 'checked_in',
                'checked_in_at' => $now,
            ]);

            $this->room->updateStatus($roomId, 'occupied');

            $db->commit();

            AuditLog::log('check_in', 'checkin', 'Guest checked in: ' . $booking['booking_code'], (int) $booking['id']);
            flash('success', 'Guest checked in successfully.');
            redirect(base_url('checkin.php?action=receipt&id=' . $booking['id']));
        } catch (\Exception $e) {
            $db->rollBack();
            flash('error', 'Check-in failed. Please try again.');
            redirect(base_url('checkin.php?action=process&id=' . $booking['id']));
        }
    }
}
