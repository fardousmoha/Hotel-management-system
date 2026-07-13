<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

use Controllers\HousekeepingController;

$controller = new HousekeepingController();
$action = $_GET['action'] ?? 'index';
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

match ($action) {
    'create'               => $_SERVER['REQUEST_METHOD'] === 'POST'
        ? $controller->store()
        : $controller->create(),
    'assign'               => $controller->assign($id),
    'complete'             => $controller->complete($id),
    'maintenance'          => $_SERVER['REQUEST_METHOD'] === 'POST'
        ? $controller->storeMaintenance()
        : $controller->maintenance(),
    'complete-maintenance' => $controller->completeMaintenance($id),
    default                => $controller->index(),
};
