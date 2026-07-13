<?php

declare(strict_types=1);

namespace Models;

class Laundry extends Model
{
    protected string $table = 'laundry';

    // --- Services ---

    public function getServices(): array
    {
        return $this->query("SELECT * FROM laundry_services WHERE status = 'active' ORDER BY name");
    }

    public function getAllServices(): array
    {
        return $this->query("SELECT * FROM laundry_services ORDER BY name");
    }

    public function findService(int $id): ?array
    {
        return $this->queryOne("SELECT * FROM laundry_services WHERE id = :id", ['id' => $id]);
    }

    public function createService(array $data): int
    {
        $stmt = $this->db->prepare(
            "INSERT INTO laundry_services (name, description, price, unit, status)
             VALUES (:name, :description, :price, :unit, :status)"
        );
        $stmt->execute($data);
        return (int) $this->db->lastInsertId();
    }

    public function updateService(int $id, array $data): bool
    {
        return $this->execute(
            "UPDATE laundry_services SET name = :name, description = :description,
             price = :price, unit = :unit, status = :status WHERE id = :id",
            array_merge($data, ['id' => $id])
        );
    }

    // --- Orders ---

    public function getAllOrders(): array
    {
        $sql = "SELECT l.*, c.first_name, c.last_name, r.room_number
                FROM laundry l
                JOIN customers c ON l.customer_id = c.id
                LEFT JOIN rooms r ON l.room_id = r.id
                ORDER BY l.created_at DESC";
        return $this->query($sql);
    }

    public function findOrderWithDetails(int $id): ?array
    {
        $sql = "SELECT l.*, c.first_name, c.last_name, c.phone, r.room_number
                FROM laundry l
                JOIN customers c ON l.customer_id = c.id
                LEFT JOIN rooms r ON l.room_id = r.id
                WHERE l.id = :id";
        $order = $this->queryOne($sql, ['id' => $id]);
        if (!$order) {
            return null;
        }
        $order['items'] = $this->getOrderItems($id);
        return $order;
    }

    public function getOrderItems(int $laundryId): array
    {
        $sql = "SELECT li.*, ls.name as service_name, ls.unit
                FROM laundry_items li
                JOIN laundry_services ls ON li.service_id = ls.id
                WHERE li.laundry_id = :id";
        return $this->query($sql, ['id' => $laundryId]);
    }

    public function createOrder(array $orderData, array $items): int
    {
        $this->db->beginTransaction();
        try {
            $orderId = $this->create($orderData);

            foreach ($items as $item) {
                $this->execute(
                    "INSERT INTO laundry_items (laundry_id, service_id, quantity, unit_price, amount)
                     VALUES (:laundry_id, :service_id, :quantity, :unit_price, :amount)",
                    [
                        'laundry_id'  => $orderId,
                        'service_id'  => $item['service_id'],
                        'quantity'    => $item['quantity'],
                        'unit_price'  => $item['unit_price'],
                        'amount'      => $item['amount'],
                    ]
                );
            }

            $this->db->commit();
            return $orderId;
        } catch (\Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function updateStatus(int $id, string $status): bool
    {
        $valid = ['pending', 'in_progress', 'ready', 'delivered', 'cancelled'];
        if (!in_array($status, $valid, true)) {
            return false;
        }

        $data = ['status' => $status];
        if ($status === 'delivered') {
            $data['delivery_date'] = date('Y-m-d H:i:s');
        }

        return $this->update($id, $data);
    }
}
