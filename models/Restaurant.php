<?php

declare(strict_types=1);

namespace Models;

class Restaurant extends Model
{
    protected string $table = 'restaurant_orders';

    // --- Menu Categories ---

    public function getCategories(): array
    {
        return $this->query("SELECT * FROM menu_categories WHERE status = 'active' ORDER BY sort_order, name");
    }

    // --- Menu Items ---

    public function getMenuItems(): array
    {
        $sql = "SELECT mi.*, mc.name as category_name
                FROM menu_items mi
                JOIN menu_categories mc ON mi.category_id = mc.id
                ORDER BY mc.sort_order, mi.name";
        return $this->query($sql);
    }

    public function getAvailableMenuItems(): array
    {
        $sql = "SELECT mi.*, mc.name as category_name
                FROM menu_items mi
                JOIN menu_categories mc ON mi.category_id = mc.id
                WHERE mi.is_available = 1 AND mc.status = 'active'
                ORDER BY mc.sort_order, mi.name";
        return $this->query($sql);
    }

    public function findMenuItem(int $id): ?array
    {
        return $this->queryOne("SELECT * FROM menu_items WHERE id = :id", ['id' => $id]);
    }

    public function createMenuItem(array $data): int
    {
        $stmt = $this->db->prepare(
            "INSERT INTO menu_items (category_id, name, description, price, is_available, preparation_time)
             VALUES (:category_id, :name, :description, :price, :is_available, :preparation_time)"
        );
        $stmt->execute($data);
        return (int) $this->db->lastInsertId();
    }

    public function updateMenuItem(int $id, array $data): bool
    {
        return $this->execute(
            "UPDATE menu_items SET category_id = :category_id, name = :name, description = :description,
             price = :price, is_available = :is_available, preparation_time = :preparation_time
             WHERE id = :id",
            array_merge($data, ['id' => $id])
        );
    }

    public function deleteMenuItem(int $id): bool
    {
        return $this->execute("DELETE FROM menu_items WHERE id = :id", ['id' => $id]);
    }

    // --- Orders ---

    public function getAllOrders(): array
    {
        $sql = "SELECT ro.*, c.first_name, c.last_name, r.room_number
                FROM restaurant_orders ro
                LEFT JOIN customers c ON ro.customer_id = c.id
                LEFT JOIN rooms r ON ro.room_id = r.id
                ORDER BY ro.created_at DESC";
        return $this->query($sql);
    }

    public function findOrderWithDetails(int $id): ?array
    {
        $sql = "SELECT ro.*, c.first_name, c.last_name, r.room_number
                FROM restaurant_orders ro
                LEFT JOIN customers c ON ro.customer_id = c.id
                LEFT JOIN rooms r ON ro.room_id = r.id
                WHERE ro.id = :id";
        $order = $this->queryOne($sql, ['id' => $id]);
        if (!$order) {
            return null;
        }
        $order['items'] = $this->getOrderItems($id);
        return $order;
    }

    public function getOrderItems(int $orderId): array
    {
        $sql = "SELECT roi.*, mi.name as item_name
                FROM restaurant_order_items roi
                JOIN menu_items mi ON roi.menu_item_id = mi.id
                WHERE roi.order_id = :id";
        return $this->query($sql, ['id' => $orderId]);
    }

    public function createOrder(array $orderData, array $items): int
    {
        $this->db->beginTransaction();
        try {
            $orderId = $this->create($orderData);

            foreach ($items as $item) {
                $this->execute(
                    "INSERT INTO restaurant_order_items (order_id, menu_item_id, quantity, unit_price, amount, special_instructions)
                     VALUES (:order_id, :menu_item_id, :quantity, :unit_price, :amount, :special_instructions)",
                    [
                        'order_id'             => $orderId,
                        'menu_item_id'         => $item['menu_item_id'],
                        'quantity'             => $item['quantity'],
                        'unit_price'           => $item['unit_price'],
                        'amount'               => $item['amount'],
                        'special_instructions' => $item['special_instructions'] ?? null,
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

    public function updateKitchenStatus(int $orderId, string $status): bool
    {
        $valid = ['queued', 'cooking', 'ready', 'served'];
        if (!in_array($status, $valid, true)) {
            return false;
        }

        $orderStatus = match ($status) {
            'cooking'  => 'preparing',
            'ready'    => 'ready',
            'served'   => 'served',
            default    => 'pending',
        };

        return $this->update($orderId, [
            'kitchen_status' => $status,
            'status'         => $orderStatus,
        ]);
    }

    public function updateOrderStatus(int $orderId, string $status): bool
    {
        return $this->update($orderId, ['status' => $status]);
    }
}
