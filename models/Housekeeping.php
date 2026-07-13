<?php

declare(strict_types=1);

namespace Models;

class Housekeeping extends Model
{
    protected string $table = 'housekeeping';

    // --- Tasks ---

    public function getAllTasks(): array
    {
        $sql = "SELECT h.*, r.room_number, e.first_name as staff_first, e.last_name as staff_last
                FROM housekeeping h
                JOIN rooms r ON h.room_id = r.id
                LEFT JOIN employees e ON h.assigned_to = e.id
                ORDER BY h.scheduled_date DESC, h.priority DESC";
        return $this->query($sql);
    }

    public function findTaskWithDetails(int $id): ?array
    {
        $sql = "SELECT h.*, r.room_number, e.first_name as staff_first, e.last_name as staff_last
                FROM housekeeping h
                JOIN rooms r ON h.room_id = r.id
                LEFT JOIN employees e ON h.assigned_to = e.id
                WHERE h.id = :id";
        return $this->queryOne($sql, ['id' => $id]);
    }

    public function createTask(array $data): int
    {
        return $this->create($data);
    }

    public function updateTask(int $id, array $data): bool
    {
        return $this->update($id, $data);
    }

    public function assignStaff(int $taskId, int $employeeId): bool
    {
        return $this->update($taskId, [
            'assigned_to' => $employeeId,
            'status'      => 'in_progress',
        ]);
    }

    public function completeTask(int $taskId): bool
    {
        $updated = $this->update($taskId, [
            'status'       => 'completed',
            'completed_at' => date('Y-m-d H:i:s'),
        ]);

        if ($updated) {
            $task = $this->find($taskId);
            if ($task) {
                $roomModel = new Room();
                $roomModel->updateStatus((int) $task['room_id'], 'available');
            }
        }

        return $updated;
    }

    public function getHousekeepingStaff(): array
    {
        return $this->query(
            "SELECT e.* FROM employees e
             JOIN departments d ON e.department_id = d.id
             WHERE e.status = 'active' AND d.name LIKE '%Housekeeping%'
             ORDER BY e.first_name"
        );
    }

    // --- Maintenance ---

    public function getAllMaintenance(): array
    {
        $sql = "SELECT m.*, r.room_number, e.first_name as staff_first, e.last_name as staff_last
                FROM maintenance m
                LEFT JOIN rooms r ON m.room_id = r.id
                LEFT JOIN employees e ON m.assigned_to = e.id
                ORDER BY m.created_at DESC";
        return $this->query($sql);
    }

    public function findMaintenance(int $id): ?array
    {
        return $this->queryOne("SELECT * FROM maintenance WHERE id = :id", ['id' => $id]);
    }

    public function createMaintenance(array $data): int
    {
        $stmt = $this->db->prepare(
            "INSERT INTO maintenance (room_id, title, description, priority, status, assigned_to, reported_by, cost)
             VALUES (:room_id, :title, :description, :priority, :status, :assigned_to, :reported_by, :cost)"
        );
        $stmt->execute($data);
        $id = (int) $this->db->lastInsertId();

        if (!empty($data['room_id'])) {
            $roomModel = new Room();
            $roomModel->updateStatus((int) $data['room_id'], 'maintenance');
        }

        return $id;
    }

    public function updateMaintenance(int $id, array $data): bool
    {
        return $this->execute(
            "UPDATE maintenance SET room_id = :room_id, title = :title, description = :description,
             priority = :priority, status = :status, assigned_to = :assigned_to, cost = :cost
             WHERE id = :id",
            array_merge($data, ['id' => $id])
        );
    }

    public function completeMaintenance(int $id): bool
    {
        $request = $this->findMaintenance($id);
        if (!$request) {
            return false;
        }

        $updated = $this->execute(
            "UPDATE maintenance SET status = 'completed', completed_at = NOW() WHERE id = :id",
            ['id' => $id]
        );

        if ($updated && $request['room_id']) {
            $roomModel = new Room();
            $roomModel->updateStatus((int) $request['room_id'], 'available');
        }

        return $updated;
    }

    public function getMaintenanceStaff(): array
    {
        return $this->query(
            "SELECT e.* FROM employees e
             JOIN departments d ON e.department_id = d.id
             WHERE e.status = 'active' AND (d.name LIKE '%Maintenance%' OR d.name LIKE '%Housekeeping%')
             ORDER BY e.first_name"
        );
    }
}
