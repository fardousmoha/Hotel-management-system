<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

use Controllers\EmployeeController;

$controller = new EmployeeController();
$action = $_GET['action'] ?? $_POST['action'] ?? 'index';

match ($action) {
    'create'     => $controller->create(),
    'store'      => $controller->store(),
    'edit'       => $controller->edit(),
    'update'     => $controller->update(),
    'delete'     => $controller->delete(),
    'view'       => $controller->show(),
    'attendance' => $controller->attendance(),
    default      => $controller->index(),
};
