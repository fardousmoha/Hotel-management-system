<?php

declare(strict_types=1);

namespace Models;

class Inventory extends Model
{
    protected string $table = 'inventory';

    public function getAllWithCategory(): array
    {
        $sql = "SELECT i.*, c.name AS category_name, c.type AS category_type
                FROM inventory i
                JOIN inventory_categories c ON i.category_id = c.id
                ORDER BY i.name ASC";
        return $this->query($sql);
    }

    public function getCategories(): array
    {
        return $this->query("SELECT * FROM inventory_categories ORDER BY name ASC");
    }

    public function search(string $term): array
    {
        $sql = "SELECT i.*, c.name AS category_name
                FROM inventory i
                JOIN inventory_categories c ON i.category_id = c.id
                WHERE i.name LIKE :term OR i.sku LIKE :term
                ORDER BY i.name LIMIT 20";
        return $this->query($sql, ['term' => "%{$term}%"]);
    }

    public function getLowStockItems(): array
    {
        $sql = "SELECT i.*, c.name AS category_name
                FROM inventory i
                JOIN inventory_categories c ON i.category_id = c.id
                WHERE i.status = 'active' AND i.quantity <= i.reorder_level
                ORDER BY i.quantity ASC";
        return $this->query($sql);
    }

    public function adjustQuantity(int $id, int $quantity): bool
    {
        return $this->execute(
            "UPDATE inventory SET quantity = quantity + :quantity WHERE id = :id",
            ['quantity' => $quantity, 'id' => $id]
        );
    }

    public function getAllSuppliers(): array
    {
        return $this->query("SELECT * FROM suppliers ORDER BY name ASC");
    }

    public function getSupplier(int $id): ?array
    {
        return $this->queryOne("SELECT * FROM suppliers WHERE id = :id", ['id' => $id]);
    }

    public function createSupplier(array $data): int
    {
        $this->execute(
            "INSERT INTO suppliers (name, contact_person, email, phone, address, status)
             VALUES (:name, :contact_person, :email, :phone, :address, :status)",
            $data
        );

        return (int) $this->db->lastInsertId();
    }

    public function updateSupplier(int $id, array $data): bool
    {
        return $this->execute(
            "UPDATE suppliers SET name = :name, contact_person = :contact_person,
             email = :email, phone = :phone, address = :address, status = :status
             WHERE id = :id",
            array_merge($data, ['id' => $id])
        );
    }

    public function getAllPurchases(): array
    {
        $sql = "SELECT p.*, s.name AS supplier_name
                FROM purchases p
                JOIN suppliers s ON p.supplier_id = s.id
                ORDER BY p.order_date DESC";
        return $this->query($sql);
    }

    public function getPurchase(int $id): ?array
    {
        return $this->queryOne(
            "SELECT p.*, s.name AS supplier_name FROM purchases p
             JOIN suppliers s ON p.supplier_id = s.id WHERE p.id = :id",
            ['id' => $id]
        );
    }

    public function getPurchaseItems(int $purchaseId): array
    {
        $sql = "SELECT pi.*, i.name AS item_name, i.sku
                FROM purchase_items pi
                JOIN inventory i ON pi.inventory_id = i.id
                WHERE pi.purchase_id = :purchase_id";
        return $this->query($sql, ['purchase_id' => $purchaseId]);
    }

    public function createPurchase(array $data, array $items): int
    {
        $this->db->beginTransaction();
        try {
            $this->execute(
                "INSERT INTO purchases (purchase_code, supplier_id, total_amount, status, order_date, notes, created_by)
                 VALUES (:purchase_code, :supplier_id, :total_amount, :status, :order_date, :notes, :created_by)",
                $data
            );
            $purchaseId = (int) $this->db->lastInsertId();

            foreach ($items as $item) {
                $this->execute(
                    "INSERT INTO purchase_items (purchase_id, inventory_id, quantity, unit_cost, amount)
                     VALUES (:purchase_id, :inventory_id, :quantity, :unit_cost, :amount)",
                    [
                        'purchase_id'  => $purchaseId,
                        'inventory_id' => $item['inventory_id'],
                        'quantity'     => $item['quantity'],
                        'unit_cost'    => $item['unit_cost'],
                        'amount'       => $item['amount'],
                    ]
                );
            }

            $this->db->commit();
            return $purchaseId;
        } catch (\Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function receivePurchase(int $purchaseId): bool
    {
        $purchase = $this->getPurchase($purchaseId);
        if (!$purchase || $purchase['status'] === 'received') {
            return false;
        }

        $items = $this->getPurchaseItems($purchaseId);
        $this->db->beginTransaction();
        try {
            foreach ($items as $item) {
                $this->adjustQuantity((int) $item['inventory_id'], (int) $item['quantity']);
            }
            $this->execute(
                "UPDATE purchases SET status = 'received', received_date = :date WHERE id = :id",
                ['date' => date('Y-m-d'), 'id' => $purchaseId]
            );
            $this->db->commit();
            return true;
        } catch (\Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }
}
