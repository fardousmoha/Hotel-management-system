<?php

declare(strict_types=1);

namespace Models;

class Dashboard extends Model
{
    protected string $table = 'bookings';

    public function getTodayStats(): array
    {
        $today = date('Y-m-d');

        return [
            'today_bookings'  => $this->count("DATE(created_at) = :today", ['today' => $today]),
            'check_ins'         => $this->count("check_in_date = :today AND status IN ('confirmed','checked_in')", ['today' => $today]),
            'check_outs'        => $this->count("check_out_date = :today AND status IN ('checked_in','checked_out')", ['today' => $today]),
            'available_rooms'   => (new Room())->count("status = 'available' AND is_active = 1"),
            'occupied_rooms'    => (new Room())->count("status = 'occupied'"),
            'pending_payments'  => $this->count("payment_status IN ('unpaid','partial') AND status NOT IN ('cancelled')"),
        ];
    }

    public function getRevenue(): array
    {
        $today = date('Y-m-d');
        $monthStart = date('Y-m-01');

        $todayRevenue = $this->queryOne(
            "SELECT COALESCE(SUM(amount), 0) as total FROM payments WHERE DATE(paid_at) = :today",
            ['today' => $today]
        );

        $monthRevenue = $this->queryOne(
            "SELECT COALESCE(SUM(amount), 0) as total FROM payments WHERE DATE(paid_at) >= :month",
            ['month' => $monthStart]
        );

        return [
            'today'   => (float) ($todayRevenue['total'] ?? 0),
            'monthly' => (float) ($monthRevenue['total'] ?? 0),
        ];
    }

    public function getMonthlyRevenue(int $months = 6): array
    {
        $sql = "SELECT DATE_FORMAT(paid_at, '%Y-%m') as month,
                       SUM(amount) as revenue
                FROM payments
                WHERE paid_at >= DATE_SUB(NOW(), INTERVAL :months MONTH)
                GROUP BY month
                ORDER BY month ASC";
        return $this->query($sql, ['months' => $months]);
    }

    public function getRecentBookings(int $limit = 5): array
    {
        $sql = "SELECT b.*, c.first_name, c.last_name, r.room_number
                FROM bookings b
                JOIN customers c ON b.customer_id = c.id
                LEFT JOIN rooms r ON b.room_id = r.id
                ORDER BY b.created_at DESC
                LIMIT :limit";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':limit', $limit, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getRecentActivities(int $limit = 10): array
    {
        $sql = "SELECT al.*, u.first_name, u.last_name
                FROM audit_logs al
                LEFT JOIN users u ON al.user_id = u.id
                ORDER BY al.created_at DESC
                LIMIT :limit";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':limit', $limit, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getRoomStatusCounts(): array
    {
        $sql = "SELECT status, COUNT(*) as count FROM rooms WHERE is_active = 1 GROUP BY status";
        $results = $this->query($sql);
        $counts = [];
        foreach ($results as $row) {
            $counts[$row['status']] = (int) $row['count'];
        }
        return $counts;
    }
}
