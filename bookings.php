<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

use Controllers\BookingController;

$controller = new BookingController();
$action = $_GET['action'] ?? 'index';

match ($action) {
    'create' => $controller->create(),
    'store'  => $controller->store(),
    'view'   => $controller->show(),
    'edit'   => $controller->edit(),
    'update' => $controller->update(),
    'cancel' => $controller->cancel(),
    default  => $controller->index(),
};
