<?php

declare(strict_types=1);

namespace Controllers;

use Models\Room;
use Models\Setting;

class LandingController extends Controller
{
    public function index(): void
    {
        $setting = new Setting();
        $roomModel = new Room();

        $hotelName = $setting->get('hotel_name', 'Grand Hotel');
        $hotelAddress = $setting->get('hotel_address', '123 Main Street, City');
        $hotelPhone = $setting->get('hotel_phone', '+1 234 567 8900');
        $hotelEmail = $setting->get('hotel_email', 'info@grandhotel.com');

        $rooms = $roomModel->query(
            "SELECT r.*, rt.name as type_name, rt.description as type_description
             FROM rooms r
             JOIN room_types rt ON r.room_type_id = rt.id
             WHERE r.is_active = 1 AND r.status = 'available'
             ORDER BY r.price ASC
             LIMIT 6"
        );

        $roomTypes = $roomModel->query(
            "SELECT rt.*, rc.name as category_name,
                    (SELECT COUNT(*) FROM rooms WHERE room_type_id = rt.id AND is_active = 1) as room_count,
                    (SELECT ri.image_path FROM rooms rm
                     JOIN room_images ri ON ri.room_id = rm.id
                     WHERE rm.room_type_id = rt.id AND rm.is_active = 1
                     ORDER BY ri.is_primary DESC, ri.sort_order ASC, ri.id ASC
                     LIMIT 1) as sample_image
             FROM room_types rt
             JOIN room_categories rc ON rt.category_id = rc.id
             WHERE rt.status = 'active'
             ORDER BY rt.base_price ASC
             LIMIT 4"
        );

        $featuredRooms = $roomModel->query(
            "SELECT r.*, rt.name as type_name, rc.name as category_name,
                    (SELECT ri.image_path FROM room_images ri
                     WHERE ri.room_id = r.id
                     ORDER BY ri.is_primary DESC, ri.sort_order ASC, ri.id ASC
                     LIMIT 1) as primary_image
             FROM rooms r
             JOIN room_types rt ON r.room_type_id = rt.id
             JOIN room_categories rc ON rt.category_id = rc.id
             WHERE r.is_active = 1
             ORDER BY r.room_number ASC
             LIMIT 6"
        );

        $stats = [
            'rooms'    => $roomModel->count('is_active = 1'),
            'available'=> $roomModel->count("status = 'available' AND is_active = 1"),
        ];

        require __DIR__ . '/../views/landing/index.php';
    }
}
