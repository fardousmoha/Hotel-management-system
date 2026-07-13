<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

use Controllers\SettingsController;

$controller = new SettingsController();
$action = $_GET['action'] ?? $_POST['action'] ?? 'index';

match ($action) {
    'update'      => $controller->update(),
    'upload-logo' => $controller->uploadLogo(),
    'backup'      => $controller->backup(),
    default       => $controller->index(),
};
