<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

use Controllers\ReportController;

$controller = new ReportController();
$action = $_GET['action'] ?? 'index';

match ($action) {
    'revenue'   => $controller->revenue(),
    'bookings'  => $controller->bookings(),
    'customers' => $controller->customers(),
    'occupancy' => $controller->occupancy(),
    'employees' => $controller->employees(),
    'expenses'  => $controller->expenses(),
    default     => $controller->index(),
};
