<?php

declare(strict_types=1);

/**
 * Seed Unsplash images for all rooms.
 * Run once: http://localhost/Hotel%20management/seed-images.php
 */

require_once __DIR__ . '/includes/bootstrap.php';

use Config\Database;

$unsplashImages = [
  // Standard Single
  1 => [
    'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?w=800&q=80',
    'https://images.unsplash.com/photo-1598928506311-c55ded91a2c2?w=800&q=80',
  ],
  // Standard Double
  2 => [
    'https://images.unsplash.com/photo-1611892440504-42a792e24d32?w=800&q=80',
    'https://images.unsplash.com/photo-1595576579197-0e5ec6c5c0e5?w=800&q=80',
  ],
  // Deluxe King
  3 => [
    'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=800&q=80',
    'https://images.unsplash.com/photo-1596394516093-501ba68a0ba6?w=800&q=80',
  ],
  // Deluxe Twin
  4 => [
    'https://images.unsplash.com/photo-1590490360182-c33d57733427?w=800&q=80',
    'https://images.unsplash.com/photo-1618773928121-c66342e2d8f8?w=800&q=80',
  ],
  // Junior Suite
  5 => [
    'https://images.unsplash.com/photo-1566665797739-1674de7a421a?w=800&q=80',
    'https://images.unsplash.com/photo-1522771739844-6a9f6d5f14af?w=800&q=80',
  ],
  // Presidential Suite
  6 => [
    'https://images.unsplash.com/photo-1578683010236-d716f9a3f461?w=800&q=80',
    'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?w=800&q=80',
  ],
];

$done = false;
$count = 0;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $db = Database::getConnection();

        $rooms = $db->query(
            'SELECT r.id, r.room_type_id, r.room_number FROM rooms r WHERE r.is_active = 1 ORDER BY r.id'
        )->fetchAll();

        foreach ($rooms as $room) {
            $check = $db->prepare('SELECT COUNT(*) FROM room_images WHERE room_id = :id');
            $check->execute(['id' => $room['id']]);
            if ((int) $check->fetchColumn() > 0) {
                continue;
            }

            $typeId = (int) $room['room_type_id'];
            $images = $unsplashImages[$typeId] ?? $unsplashImages[1];

            foreach ($images as $i => $url) {
                $stmt = $db->prepare(
                    'INSERT INTO room_images (room_id, image_path, is_primary, sort_order) VALUES (:room_id, :path, :primary, :sort)'
                );
                $stmt->execute([
                    'room_id' => $room['id'],
                    'path'    => $url,
                    'primary' => $i === 0 ? 1 : 0,
                    'sort'    => $i,
                ]);
                $count++;
            }
        }

        $done = true;
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Seed Room Images</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center justify-content-center min-vh-100">
    <div class="card shadow" style="max-width: 480px; width: 100%;">
        <div class="card-body p-4">
            <h4 class="mb-3">Seed Unsplash Room Images</h4>
            <?php if ($done): ?>
                <div class="alert alert-success">
                    Added <strong><?= $count ?></strong> Unsplash images to rooms without photos.
                </div>
                <a href="<?= base_url('rooms.php') ?>" class="btn btn-primary">View Rooms</a>
                <a href="<?= base_url() ?>" class="btn btn-outline-secondary ms-2">Landing Page</a>
            <?php else: ?>
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>
                <p class="text-muted">Adds high-quality Unsplash hotel room photos to all rooms that don't have images yet.</p>
                <form method="POST">
                    <button type="submit" class="btn btn-primary w-100">Import Unsplash Images</button>
                </form>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
