<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

use Controllers\RoomController;

$controller = new RoomController();
$action = $_GET['action'] ?? 'index';
$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'POST') {
    match ($action) {
        'store'         => $controller->store(),
        'update'        => $controller->update(),
        'delete'        => $controller->delete(),
        'delete-image'  => $controller->deleteImage(),
        'set-primary'   => $controller->setPrimaryImage(),
        default         => redirect(base_url('rooms.php')),
    };
} else {
    match ($action) {
        'create' => $controller->create(),
        'edit'   => $controller->edit(),
        default  => $controller->index(),
    };
}
