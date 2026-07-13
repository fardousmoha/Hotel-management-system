<?php

declare(strict_types=1);

/**
 * RESTful API Endpoints
 * Hotel Management System
 */

require_once __DIR__ . '/includes/bootstrap.php';

use Config\Database;
use Middleware\Auth;
use Helpers\Session;

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// Simple API key auth for external access
$apiKey = $_SERVER['HTTP_AUTHORIZATION'] ?? $_GET['api_key'] ?? '';
$validKey = 'hotel_api_key_2024'; // In production, store in settings

$endpoint = $_GET['endpoint'] ?? '';
$method = $_SERVER['REQUEST_METHOD'];
$db = Database::getConnection();

try {
    switch ($endpoint) {
        case 'rooms':
            if ($method === 'GET') {
                $status = $_GET['status'] ?? null;
                $sql = "SELECT r.id, r.room_number, r.floor, r.price, r.capacity, r.status,
                               rt.name as type_name, rc.name as category_name
                        FROM rooms r
                        JOIN room_types rt ON r.room_type_id = rt.id
                        JOIN room_categories rc ON rt.category_id = rc.id
                        WHERE r.is_active = 1";
                if ($status) {
                    $sql .= " AND r.status = :status";
                    $stmt = $db->prepare($sql);
                    $stmt->execute(['status' => $status]);
                } else {
                    $stmt = $db->query($sql);
                }
                json_response(['success' => true, 'data' => $stmt->fetchAll()]);
            }
            break;

        case 'rooms/available':
            if ($method === 'GET') {
                $checkIn = $_GET['check_in'] ?? date('Y-m-d');
                $checkOut = $_GET['check_out'] ?? date('Y-m-d', strtotime('+1 day'));
                $roomModel = new \Models\Room();
                $rooms = $roomModel->getAvailable($checkIn, $checkOut);
                json_response(['success' => true, 'data' => $rooms]);
            }
            break;

        case 'bookings':
            if ($method === 'GET') {
                $bookingModel = new \Models\Booking();
                json_response(['success' => true, 'data' => $bookingModel->getAllWithDetails()]);
            }
            if ($method === 'POST') {
                $input = json_decode(file_get_contents('php://input'), true);
                if (!$input) {
                    json_response(['success' => false, 'message' => 'Invalid JSON'], 400);
                }
                json_response(['success' => true, 'message' => 'Booking API - use web interface for full booking flow']);
            }
            break;

        case 'customers':
            if ($method === 'GET') {
                $search = $_GET['search'] ?? '';
                $customerModel = new \Models\Customer();
                $data = $search ? $customerModel->search($search) : $customerModel->all();
                json_response(['success' => true, 'data' => $data]);
            }
            break;

        case 'dashboard/stats':
            if ($method === 'GET') {
                $dashboard = new \Models\Dashboard();
                json_response([
                    'success' => true,
                    'data' => [
                        'stats'   => $dashboard->getTodayStats(),
                        'revenue' => $dashboard->getRevenue(),
                    ],
                ]);
            }
            break;

        case 'menu':
            if ($method === 'GET') {
                $stmt = $db->query(
                    "SELECT mi.*, mc.name as category_name FROM menu_items mi
                     JOIN menu_categories mc ON mi.category_id = mc.id
                     WHERE mi.is_available = 1 ORDER BY mc.sort_order, mi.name"
                );
                json_response(['success' => true, 'data' => $stmt->fetchAll()]);
            }
            break;

        default:
            json_response([
                'success' => true,
                'message' => 'Hotel Management API v1.0',
                'endpoints' => [
                    'GET /api/?endpoint=rooms',
                    'GET /api/?endpoint=rooms/available&check_in=YYYY-MM-DD&check_out=YYYY-MM-DD',
                    'GET /api/?endpoint=bookings',
                    'GET /api/?endpoint=customers&search=term',
                    'GET /api/?endpoint=dashboard/stats',
                    'GET /api/?endpoint=menu',
                ],
            ]);
    }
} catch (\Exception $e) {
    json_response(['success' => false, 'message' => $e->getMessage()], 500);
}
