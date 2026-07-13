<?php

declare(strict_types=1);

namespace Models;

class Booking extends Model
{
    protected string $table = 'bookings';

    public function getAllWithDetails(): array
    {
        $sql = "SELECT b.*, c.first_name, c.last_name, c.phone, r.room_number
                FROM bookings b
                JOIN customers c ON b.customer_id = c.id
                LEFT JOIN rooms r ON b.room_id = r.id
                ORDER BY b.created_at DESC";
        return $this->query($sql);
    }

    public function findWithDetails(int $id): ?array
    {
        $sql = "SELECT b.*, c.first_name, c.last_name, c.email, c.phone,
                       r.room_number, rt.name as room_type
                FROM bookings b
                JOIN customers c ON b.customer_id = c.id
                LEFT JOIN rooms r ON b.room_id = r.id
                LEFT JOIN room_types rt ON r.room_type_id = rt.id
                WHERE b.id = :id";
        return $this->queryOne($sql, ['id' => $id]);
    }

    public function findByCode(string $code): ?array
    {
        return $this->findBy('booking_code', $code);
    }

    public function getPendingCheckIns(): array
    {
        $sql = "SELECT b.*, c.first_name, c.last_name, c.phone, r.room_number
                FROM bookings b
                JOIN customers c ON b.customer_id = c.id
                LEFT JOIN rooms r ON b.room_id = r.id
                WHERE b.status = 'confirmed' AND b.check_in_date <= CURDATE()
                ORDER BY b.check_in_date ASC";
        return $this->query($sql);
    }

    public function getPendingCheckOuts(): array
    {
        $sql = "SELECT b.*, c.first_name, c.last_name, c.phone, r.room_number
                FROM bookings b
                JOIN customers c ON b.customer_id = c.id
                LEFT JOIN rooms r ON b.room_id = r.id
                WHERE b.status = 'checked_in'
                ORDER BY b.check_out_date ASC";
        return $this->query($sql);
    }

    public function calculateNights(string $checkIn, string $checkOut): int
    {
        $start = new \DateTime($checkIn);
        $end = new \DateTime($checkOut);
        return max(1, (int) $start->diff($end)->days);
    }
}
