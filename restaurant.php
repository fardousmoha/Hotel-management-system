<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

use Controllers\RestaurantController;

$controller = new RestaurantController();
$action = $_GET['action'] ?? 'index';
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

match ($action) {
    'menu'              => $controller->menu(),
    'store-menu-item'   => $controller->storeMenuItem(),
    'update-menu-item'  => $controller->updateMenuItem($id),
    'delete-menu-item'  => $controller->deleteMenuItem($id),
    'create-order'      => $_SERVER['REQUEST_METHOD'] === 'POST'
        ? $controller->storeOrder()
        : $controller->createOrder(),
    'update-kitchen'    => $controller->updateKitchenStatus($id),
    default             => $controller->index(),
};
