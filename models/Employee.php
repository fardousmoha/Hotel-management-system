<?php

declare(strict_types=1);

namespace Models;

class Employee extends Model
{
    protected string $table = 'employees';

    public function getAllWithDepartment(): array
    {
        $sql = "SELECT e.*, d.name AS department_name
                FROM employees e
                LEFT JOIN departments d ON e.department_id = d.id
                ORDER BY e.first_name ASC, e.last_name ASC";
        return $this->query($sql);
    }

    public function getDepartments(): array
    {
        return $this->query("SELECT * FROM departments WHERE status = 'active' ORDER BY name ASC");
    }

    public function search(string $term): array
    {
        $sql = "SELECT e.*, d.name AS department_name
                FROM employees e
                LEFT JOIN departments d ON e.department_id = d.id
                WHERE e.first_name LIKE :term OR e.last_name LIKE :term
                OR e.employee_code LIKE :term OR e.email LIKE :term OR e.phone LIKE :term
                ORDER BY e.first_name LIMIT 20";
        return $this->query($sql, ['term' => "%{$term}%"]);
    }

    public function getFullName(array $employee): string
    {
        return $employee['first_name'] . ' ' . $employee['last_name'];
    }

    public function generateEmployeeCode(): string
    {
        $last = $this->queryOne("SELECT employee_code FROM employees ORDER BY id DESC LIMIT 1");
        if ($last && preg_match('/EMP(\d+)/', $last['employee_code'], $m)) {
            return 'EMP' . str_pad((string) ((int) $m[1] + 1), 4, '0', STR_PAD_LEFT);
        }
        return 'EMP0001';
    }

    public function getAttendance(int $employeeId, ?string $month = null): array
    {
        $month = $month ?? date('Y-m');
        $sql = "SELECT * FROM attendance
                WHERE employee_id = :employee_id AND DATE_FORMAT(date, '%Y-%m') = :month
                ORDER BY date DESC";
        return $this->query($sql, ['employee_id' => $employeeId, 'month' => $month]);
    }

    public function getAttendanceByDate(string $date): array
    {
        $sql = "SELECT a.*, e.first_name, e.last_name, e.employee_code
                FROM attendance a
                JOIN employees e ON a.employee_id = e.id
                WHERE a.date = :date
                ORDER BY e.first_name ASC";
        return $this->query($sql, ['date' => $date]);
    }

    public function getAttendanceRecord(int $employeeId, string $date): ?array
    {
        return $this->queryOne(
            "SELECT * FROM attendance WHERE employee_id = :employee_id AND date = :date LIMIT 1",
            ['employee_id' => $employeeId, 'date' => $date]
        );
    }

    public function recordAttendance(array $data): int
    {
        $existing = $this->getAttendanceRecord((int) $data['employee_id'], $data['date']);
        if ($existing) {
            $this->execute(
                "UPDATE attendance SET check_in = :check_in, check_out = :check_out,
                 status = :status, notes = :notes WHERE id = :id",
                [
                    'check_in'  => $data['check_in'] ?? null,
                    'check_out' => $data['check_out'] ?? null,
                    'status'    => $data['status'] ?? 'present',
                    'notes'     => $data['notes'] ?? null,
                    'id'        => $existing['id'],
                ]
            );
            return (int) $existing['id'];
        }

        $this->execute(
            "INSERT INTO attendance (employee_id, date, check_in, check_out, status, notes)
             VALUES (:employee_id, :date, :check_in, :check_out, :status, :notes)",
            [
                'employee_id' => $data['employee_id'],
                'date'        => $data['date'],
                'check_in'    => $data['check_in'] ?? null,
                'check_out'   => $data['check_out'] ?? null,
                'status'      => $data['status'] ?? 'present',
                'notes'       => $data['notes'] ?? null,
            ]
        );

        return (int) $this->db->lastInsertId();
    }

    public function getAttendanceSummary(int $employeeId, string $month): array
    {
        $sql = "SELECT status, COUNT(*) AS count FROM attendance
                WHERE employee_id = :employee_id AND DATE_FORMAT(date, '%Y-%m') = :month
                GROUP BY status";
        $rows = $this->query($sql, ['employee_id' => $employeeId, 'month' => $month]);
        $summary = ['present' => 0, 'absent' => 0, 'late' => 0, 'half_day' => 0, 'leave' => 0];
        foreach ($rows as $row) {
            $summary[$row['status']] = (int) $row['count'];
        }
        return $summary;
    }
}
