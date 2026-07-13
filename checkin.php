<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

use Controllers\CheckInController;

$controller = new CheckInController();
$action = $_GET['action'] ?? $_POST['action'] ?? 'index';

match ($action) {
    'process' => $controller->process(),
    'receipt' => $controller->receipt(),
    default   => $controller->index(),
};
