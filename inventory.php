<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

use Controllers\InventoryController;

$controller = new InventoryController();
$action = $_GET['action'] ?? $_POST['action'] ?? 'index';

match ($action) {
    'create'    => $controller->create(),
    'store'     => $controller->store(),
    'edit'      => $controller->edit(),
    'update'    => $controller->update(),
    'suppliers' => $controller->suppliers(),
    'purchases' => $controller->purchases(),
    default     => $controller->index(),
};
