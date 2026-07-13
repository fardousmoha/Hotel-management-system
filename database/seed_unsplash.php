<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';

use Config\Database;

$unsplashImages = [
    1 => [
        'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?w=800&q=80',
        'https://images.unsplash.com/photo-1598928506311-c55ded91a2c2?w=800&q=80',
    ],
    2 => [
        'https://images.unsplash.com/photo-1611892440504-42a792e24d32?w=800&q=80',
        'https://images.unsplash.com/photo-1595576579197-0e5ec6c5c0e5?w=800&q=80',
    ],
    3 => [
        'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=800&q=80',
        'https://images.unsplash.com/photo-1596394516093-501ba68a0ba6?w=800&q=80',
    ],
    4 => [
        'https://images.unsplash.com/photo-1590490360182-c33d57733427?w=800&q=80',
        'https://images.unsplash.com/photo-1618773928121-c66342e2d8f8?w=800&q=80',
    ],
    5 => [
        'https://images.unsplash.com/photo-1566665797739-1674de7a421a?w=800&q=80',
        'https://images.unsplash.com/photo-1522771739844-6a9f6d5f14af?w=800&q=80',
    ],
    6 => [
        'https://images.unsplash.com/photo-1578683010236-d716f9a3f461?w=800&q=80',
        'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?w=800&q=80',
    ],
];

$db = Database::getConnection();
$rooms = $db->query('SELECT id, room_type_id FROM rooms WHERE is_active = 1')->fetchAll();
$count = 0;

foreach ($rooms as $room) {
    $check = $db->prepare('SELECT COUNT(*) FROM room_images WHERE room_id = ?');
    $check->execute([$room['id']]);
    if ((int) $check->fetchColumn() > 0) {
        continue;
    }

    $images = $unsplashImages[(int) $room['room_type_id']] ?? $unsplashImages[1];
    foreach ($images as $i => $url) {
        $stmt = $db->prepare(
            'INSERT INTO room_images (room_id, image_path, is_primary, sort_order) VALUES (?, ?, ?, ?)'
        );
        $stmt->execute([$room['id'], $url, $i === 0 ? 1 : 0, $i]);
        $count++;
    }
}

echo "Seeded {$count} Unsplash images.\n";
