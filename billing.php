<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

use Controllers\BillingController;

$controller = new BillingController();
$action = $_GET['action'] ?? 'index';

match ($action) {
    'view'                => $controller->show(),
    'payment'             => $_SERVER['REQUEST_METHOD'] === 'POST'
        ? $controller->storePayment()
        : $controller->payment(),
    'create-from-booking' => $controller->createFromBooking(),
    default               => $controller->index(),
};
