<?php

declare(strict_types=1);

namespace Models;

class Customer extends Model
{
    protected string $table = 'customers';

    public function search(string $term): array
    {
        $sql = "SELECT * FROM customers
                WHERE first_name LIKE :term OR last_name LIKE :term
                OR email LIKE :term OR phone LIKE :term
                ORDER BY first_name LIMIT 20";
        return $this->query($sql, ['term' => "%{$term}%"]);
    }

    public function getBookingHistory(int $customerId): array
    {
        $sql = "SELECT b.*, r.room_number FROM bookings b
                LEFT JOIN rooms r ON b.room_id = r.id
                WHERE b.customer_id = :id
                ORDER BY b.created_at DESC";
        return $this->query($sql, ['id' => $customerId]);
    }

    public function getFullName(array $customer): string
    {
        return $customer['first_name'] . ' ' . $customer['last_name'];
    }
}
