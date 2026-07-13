<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

use Controllers\CheckOutController;

$controller = new CheckOutController();
$action = $_GET['action'] ?? $_POST['action'] ?? 'index';

match ($action) {
    'process' => $controller->process(),
    'invoice' => $controller->invoice(),
    default   => $controller->index(),
};
