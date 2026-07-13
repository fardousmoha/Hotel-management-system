<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

use Helpers\Session;
use Controllers\LandingController;

if (Session::has('user_id')) {
    redirect(base_url('dashboard.php'));
}

$controller = new LandingController();
$controller->index();
