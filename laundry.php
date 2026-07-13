<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

use Controllers\LaundryController;

$controller = new LaundryController();
$action = $_GET['action'] ?? 'index';
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

match ($action) {
    'create'        => $_SERVER['REQUEST_METHOD'] === 'POST'
        ? $controller->store()
        : $controller->create(),
    'update-status' => $controller->updateStatus($id),
    default         => $controller->index(),
};
