<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

use Controllers\AuthController;

$controller = new AuthController();
$action = $_GET['action'] ?? 'show';

match ($action) {
    'send' => $controller->forgotPassword(),
    default => $_SERVER['REQUEST_METHOD'] === 'POST'
        ? $controller->forgotPassword()
        : $controller->showForgotPassword(),
};
