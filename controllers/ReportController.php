<?php

declare(strict_types=1);

namespace Controllers;

use Models\Booking;
use Models\Customer;
use Models\Employee;
use Models\Payment;
use Models\Room;
use Middleware\Auth;

class ReportController extends Controller
{
    private Payment $payment;
    private Booking $booking;
    private Customer $customer;
    private Room $room;
    private Employee $employee;

    public function __construct()
    {
        $this->payment = new Payment();
        $this->booking = new Booking();
        $this->customer = new Customer();
        $this->room = new Room();
        $this->employee = new Employee();
    }

    public function index(): void
    {
        Auth::permission('view_reports');

        $this->view('reports/index', [
            'pageTitle' => 'Reports',
        ]);
    }

    public function revenue(): void
    {
        Auth::permission('view_reports');

        $type = sanitize_string($_GET['type'] ?? 'daily');
        $date = sanitize_string($_GET['date'] ?? date('Y-m-d'));
        $month = sanitize_string($_GET['month'] ?? date('Y-m'));
        $year = sanitize_string($_GET['year'] ?? date('Y'));

        $data = match ($type) {
            'monthly' => $this->getMonthlyRevenue($month),
            'annual'  => $this->getAnnualRevenue($year),
            default   => $this->getDailyRevenue($date),
        };

        if (isset($_GET['export']) && $_GET['export'] === 'csv') {
            $this->exportCsv('revenue_' . $type . '_' . date('Ymd'), $data['rows'], $data['headers']);
        }

        $this->view('reports/revenue', [
            'pageTitle' => 'Revenue Report',
            'type'      => $type,
            'date'      => $date,
            'month'     => $month,
            'year'      => $year,
            'report'    => $data,
        ]);
    }

    public function bookings(): void
    {
        Auth::permission('view_reports');

        $from = sanitize_string($_GET['from'] ?? date('Y-m-01'));
        $to = sanitize_string($_GET['to'] ?? date('Y-m-d'));
        $status = sanitize_string($_GET['status'] ?? '');

        $sql = "SELECT b.*, c.first_name, c.last_name, r.room_number
                FROM bookings b
                JOIN customers c ON b.customer_id = c.id
                LEFT JOIN rooms r ON b.room_id = r.id
                WHERE b.check_in_date >= :from AND b.check_in_date <= :to";
        $params = ['from' => $from, 'to' => $to];

        if ($status !== '') {
            $sql .= " AND b.status = :status";
            $params['status'] = $status;
        }

        $sql .= " ORDER BY b.check_in_date DESC";
        $rows = $this->booking->query($sql, $params);

        if (isset($_GET['export']) && $_GET['export'] === 'csv') {
            $this->exportCsv('bookings_' . date('Ymd'), array_map(fn ($r) => [
                $r['booking_code'],
                $r['first_name'] . ' ' . $r['last_name'],
                $r['room_number'] ?? '',
                $r['check_in_date'],
                $r['check_out_date'],
                $r['total_nights'],
                $r['total_amount'],
                $r['payment_status'],
                $r['status'],
            ], $rows), ['Code', 'Customer', 'Room', 'Check-In', 'Check-Out', 'Nights', 'Amount', 'Payment', 'Status']);
        }

        $this->view('reports/bookings', [
            'pageTitle' => 'Booking Report',
            'from'      => $from,
            'to'        => $to,
            'status'    => $status,
            'bookings'  => $rows,
        ]);
    }

    public function customers(): void
    {
        Auth::permission('view_reports');

        $from = sanitize_string($_GET['from'] ?? date('Y-m-01'));
        $to = sanitize_string($_GET['to'] ?? date('Y-m-d'));

        $sql = "SELECT c.*, COUNT(b.id) AS booking_count, COALESCE(SUM(b.total_amount), 0) AS total_spent
                FROM customers c
                LEFT JOIN bookings b ON c.id = b.customer_id
                    AND b.created_at >= :from AND b.created_at <= :to_end
                GROUP BY c.id
                ORDER BY total_spent DESC";
        $rows = $this->customer->query($sql, [
            'from'    => $from . ' 00:00:00',
            'to_end'  => $to . ' 23:59:59',
        ]);

        if (isset($_GET['export']) && $_GET['export'] === 'csv') {
            $this->exportCsv('customers_' . date('Ymd'), array_map(fn ($r) => [
                $r['first_name'] . ' ' . $r['last_name'],
                $r['email'] ?? '',
                $r['phone'],
                $r['booking_count'],
                $r['total_spent'],
                $r['status'],
            ], $rows), ['Name', 'Email', 'Phone', 'Bookings', 'Total Spent', 'Status']);
        }

        $this->view('reports/bookings', [
            'pageTitle'  => 'Customer Report',
            'from'       => $from,
            'to'         => $to,
            'status'     => '',
            'bookings'   => [],
            'customers'  => $rows,
            'customerMode' => true,
        ]);
    }

    public function occupancy(): void
    {
        Auth::permission('view_reports');

        $from = sanitize_string($_GET['from'] ?? date('Y-m-01'));
        $to = sanitize_string($_GET['to'] ?? date('Y-m-d'));

        $totalRooms = $this->room->count('is_active = 1');
        $days = max(1, (int) ((strtotime($to) - strtotime($from)) / 86400) + 1);
        $availableRoomNights = $totalRooms * $days;

        $sql = "SELECT r.room_number, rt.name AS room_type,
                       COUNT(b.id) AS bookings,
                       SUM(b.total_nights) AS nights_booked,
                       COALESCE(SUM(b.total_amount), 0) AS revenue
                FROM rooms r
                JOIN room_types rt ON r.room_type_id = rt.id
                LEFT JOIN bookings b ON b.room_id = r.id
                    AND b.status NOT IN ('cancelled')
                    AND b.check_in_date <= :to AND b.check_out_date >= :from
                WHERE r.is_active = 1
                GROUP BY r.id
                ORDER BY r.room_number";
        $rows = $this->room->query($sql, ['from' => $from, 'to' => $to]);

        $occupiedNights = array_sum(array_column($rows, 'nights_booked'));
        $occupancyRate = $availableRoomNights > 0
            ? round(($occupiedNights / $availableRoomNights) * 100, 2)
            : 0;

        if (isset($_GET['export']) && $_GET['export'] === 'csv') {
            $this->exportCsv('occupancy_' . date('Ymd'), array_map(fn ($r) => [
                $r['room_number'],
                $r['room_type'],
                $r['bookings'],
                $r['nights_booked'],
                $r['revenue'],
            ], $rows), ['Room', 'Type', 'Bookings', 'Nights', 'Revenue']);
        }

        $this->view('reports/occupancy', [
            'pageTitle'         => 'Room Occupancy Report',
            'from'              => $from,
            'to'                => $to,
            'rooms'             => $rows,
            'totalRooms'        => $totalRooms,
            'occupancyRate'     => $occupancyRate,
            'availableRoomNights' => $availableRoomNights,
            'occupiedNights'    => (int) $occupiedNights,
        ]);
    }

    public function employees(): void
    {
        Auth::permission('view_reports');

        $month = sanitize_string($_GET['month'] ?? date('Y-m'));
        $allEmployees = $this->employee->getAllWithDepartment();
        $rows = [];

        foreach ($allEmployees as $emp) {
            $summary = $this->employee->getAttendanceSummary((int) $emp['id'], $month);
            $rows[] = array_merge($emp, ['attendance' => $summary]);
        }

        if (isset($_GET['export']) && $_GET['export'] === 'csv') {
            $this->exportCsv('employees_' . date('Ymd'), array_map(fn ($r) => [
                $r['employee_code'],
                $r['first_name'] . ' ' . $r['last_name'],
                $r['department_name'] ?? '',
                $r['position'] ?? '',
                $r['attendance']['present'],
                $r['attendance']['absent'],
                $r['attendance']['late'],
                $r['status'],
            ], $rows), ['Code', 'Name', 'Department', 'Position', 'Present', 'Absent', 'Late', 'Status']);
        }

        $this->view('reports/bookings', [
            'pageTitle'    => 'Employee Report',
            'month'        => $month,
            'employees'    => $rows,
            'employeeMode' => true,
            'from'         => '',
            'to'           => '',
            'status'       => '',
            'bookings'     => [],
        ]);
    }

    public function expenses(): void
    {
        Auth::permission('view_reports');

        $from = sanitize_string($_GET['from'] ?? date('Y-m-01'));
        $to = sanitize_string($_GET['to'] ?? date('Y-m-d'));

        $sql = "SELECT e.*, u.first_name, u.last_name
                FROM expenses e
                LEFT JOIN users u ON e.created_by = u.id
                WHERE e.expense_date >= :from AND e.expense_date <= :to
                ORDER BY e.expense_date DESC";
        $rows = $this->payment->query($sql, ['from' => $from, 'to' => $to]);

        $total = array_sum(array_column($rows, 'amount'));

        if (isset($_GET['export']) && $_GET['export'] === 'csv') {
            $this->exportCsv('expenses_' . date('Ymd'), array_map(fn ($r) => [
                $r['expense_date'],
                $r['category'],
                $r['description'],
                $r['amount'],
                $r['payment_method'] ?? '',
            ], $rows), ['Date', 'Category', 'Description', 'Amount', 'Payment Method']);
        }

        $this->view('reports/revenue', [
            'pageTitle'   => 'Expense Report',
            'from'        => $from,
            'to'          => $to,
            'expenses'    => $rows,
            'expenseTotal' => $total,
            'expenseMode' => true,
            'type'        => 'daily',
            'date'        => $from,
            'month'       => date('Y-m'),
            'year'        => date('Y'),
            'report'      => ['rows' => [], 'headers' => [], 'total' => $total],
        ]);
    }

    private function getDailyRevenue(string $date): array
    {
        $rows = $this->payment->query(
            "SELECT p.payment_code, p.amount, p.payment_method, p.paid_at,
                    c.first_name, c.last_name
             FROM payments p
             JOIN customers c ON p.customer_id = c.id
             WHERE DATE(p.paid_at) = :date
             ORDER BY p.paid_at DESC",
            ['date' => $date]
        );

        $total = array_sum(array_column($rows, 'amount'));

        return [
            'headers' => ['Code', 'Customer', 'Method', 'Amount', 'Paid At'],
            'rows'    => array_map(fn ($r) => [
                $r['payment_code'],
                $r['first_name'] . ' ' . $r['last_name'],
                $r['payment_method'],
                $r['amount'],
                $r['paid_at'],
            ], $rows),
            'total'   => $total,
            'details' => $rows,
        ];
    }

    private function getMonthlyRevenue(string $month): array
    {
        $rows = $this->payment->query(
            "SELECT DATE(paid_at) AS day, SUM(amount) AS total, COUNT(*) AS transactions
             FROM payments
             WHERE DATE_FORMAT(paid_at, '%Y-%m') = :month
             GROUP BY day ORDER BY day ASC",
            ['month' => $month]
        );

        $total = array_sum(array_column($rows, 'total'));

        return [
            'headers' => ['Date', 'Transactions', 'Total'],
            'rows'    => array_map(fn ($r) => [$r['day'], $r['transactions'], $r['total']], $rows),
            'total'   => $total,
            'details' => $rows,
        ];
    }

    private function getAnnualRevenue(string $year): array
    {
        $rows = $this->payment->query(
            "SELECT DATE_FORMAT(paid_at, '%Y-%m') AS month, SUM(amount) AS total, COUNT(*) AS transactions
             FROM payments
             WHERE YEAR(paid_at) = :year
             GROUP BY month ORDER BY month ASC",
            ['year' => $year]
        );

        $total = array_sum(array_column($rows, 'total'));

        return [
            'headers' => ['Month', 'Transactions', 'Total'],
            'rows'    => array_map(fn ($r) => [$r['month'], $r['transactions'], $r['total']], $rows),
            'total'   => $total,
            'details' => $rows,
        ];
    }

    private function exportCsv(string $filename, array $rows, array $headers): never
    {
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '.csv"');

        $output = fopen('php://output', 'w');
        fputcsv($output, $headers);
        foreach ($rows as $row) {
            fputcsv($output, $row);
        }
        fclose($output);
        exit;
    }
}
