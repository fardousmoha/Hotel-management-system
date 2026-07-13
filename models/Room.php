<?php

declare(strict_types=1);

namespace Models;

class Room extends Model
{
    protected string $table = 'rooms';

    public function getAllWithDetails(): array
    {
        $sql = "SELECT r.*, rt.name as type_name, rc.name as category_name
                FROM rooms r
                JOIN room_types rt ON r.room_type_id = rt.id
                JOIN room_categories rc ON rt.category_id = rc.id
                WHERE r.is_active = 1
                ORDER BY r.room_number ASC";
        return $this->query($sql);
    }

    public function findWithDetails(int $id): ?array
    {
        $sql = "SELECT r.*, rt.name as type_name, rc.name as category_name
                FROM rooms r
                JOIN room_types rt ON r.room_type_id = rt.id
                JOIN room_categories rc ON rt.category_id = rc.id
                WHERE r.id = :id";
        return $this->queryOne($sql, ['id' => $id]);
    }

    public function getAvailable(string $checkIn, string $checkOut, ?int $excludeRoomId = null): array
    {
        $sql = "SELECT r.*, rt.name as type_name
                FROM rooms r
                JOIN room_types rt ON r.room_type_id = rt.id
                WHERE r.status = 'available' AND r.is_active = 1
                AND r.id NOT IN (
                    SELECT DISTINCT room_id FROM bookings
                    WHERE room_id IS NOT NULL
                    AND status NOT IN ('cancelled', 'checked_out')
                    AND check_in_date < :check_out AND check_out_date > :check_in
                )";
        $params = ['check_in' => $checkOut, 'check_out' => $checkIn];
        if ($excludeRoomId) {
            $sql .= " AND r.id != :exclude_id";
            $params['exclude_id'] = $excludeRoomId;
        }
        $sql .= " ORDER BY r.room_number";
        return $this->query($sql, $params);
    }

    public function getAmenities(int $roomId): array
    {
        $sql = "SELECT a.* FROM amenities a
                JOIN room_amenities ra ON a.id = ra.amenity_id
                WHERE ra.room_id = :room_id";
        return $this->query($sql, ['room_id' => $roomId]);
    }

    public function getImages(int $roomId): array
    {
        return $this->query(
            "SELECT * FROM room_images WHERE room_id = :id ORDER BY is_primary DESC, sort_order ASC, id ASC",
            ['id' => $roomId]
        );
    }

    public function addImage(int $roomId, string $imagePath, bool $isPrimary = false, int $sortOrder = 0): int
    {
        if ($isPrimary) {
            $this->execute('UPDATE room_images SET is_primary = 0 WHERE room_id = :room_id', ['room_id' => $roomId]);
        }

        $stmt = $this->db->prepare(
            'INSERT INTO room_images (room_id, image_path, is_primary, sort_order) VALUES (:room_id, :image_path, :is_primary, :sort_order)'
        );
        $stmt->execute([
            'room_id'     => $roomId,
            'image_path'  => $imagePath,
            'is_primary'  => $isPrimary ? 1 : 0,
            'sort_order'  => $sortOrder,
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function findImage(int $imageId): ?array
    {
        return $this->queryOne('SELECT * FROM room_images WHERE id = :id', ['id' => $imageId]);
    }

    public function deleteImage(int $imageId): bool
    {
        $image = $this->findImage($imageId);
        if (!$image) {
            return false;
        }

        if (!is_external_url($image['image_path'])) {
            \Helpers\FileUpload::delete($image['image_path']);
        }
        $this->execute('DELETE FROM room_images WHERE id = :id', ['id' => $imageId]);

        if ($image['is_primary']) {
            $next = $this->queryOne(
                'SELECT id FROM room_images WHERE room_id = :room_id ORDER BY sort_order ASC, id ASC LIMIT 1',
                ['room_id' => $image['room_id']]
            );
            if ($next) {
                $this->execute('UPDATE room_images SET is_primary = 1 WHERE id = :id', ['id' => $next['id']]);
            }
        }

        return true;
    }

    public function setPrimaryImage(int $imageId, int $roomId): bool
    {
        $this->execute('UPDATE room_images SET is_primary = 0 WHERE room_id = :room_id', ['room_id' => $roomId]);
        return $this->execute(
            'UPDATE room_images SET is_primary = 1 WHERE id = :id AND room_id = :room_id',
            ['id' => $imageId, 'room_id' => $roomId]
        );
    }

    public function getPrimaryImagePath(int $roomId): ?string
    {
        $image = $this->queryOne(
            'SELECT image_path FROM room_images WHERE room_id = :id ORDER BY is_primary DESC, sort_order ASC, id ASC LIMIT 1',
            ['id' => $roomId]
        );
        return $image['image_path'] ?? null;
    }

    public function deleteAllImages(int $roomId): void
    {
        foreach ($this->getImages($roomId) as $image) {
            if (!is_external_url($image['image_path'])) {
                \Helpers\FileUpload::delete($image['image_path']);
            }
        }
        $this->execute('DELETE FROM room_images WHERE room_id = :id', ['id' => $roomId]);
    }

    public function updateStatus(int $id, string $status): bool
    {
        return $this->update($id, ['status' => $status]);
    }
}
