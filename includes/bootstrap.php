<?php

declare(strict_types=1);

/**
 * Application Bootstrap
 */

$basePath = dirname(__DIR__);

require_once $basePath . '/helpers/functions.php';

spl_autoload_register(function (string $class) use ($basePath): void {
    $prefixes = [
        'Config\\'      => $basePath . '/config/',
        'Models\\'      => $basePath . '/models/',
        'Controllers\\' => $basePath . '/controllers/',
        'Helpers\\'     => $basePath . '/helpers/',
        'Middleware\\'  => $basePath . '/middleware/',
    ];

    foreach ($prefixes as $prefix => $baseDir) {
        $len = strlen($prefix);
        if (strncmp($prefix, $class, $len) !== 0) {
            continue;
        }
        $relativeClass = substr($class, $len);
        $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';
        if (file_exists($file)) {
            require $file;
            return;
        }
    }
});

use Helpers\Session;

$config = require $basePath . '/config/app.php';
date_default_timezone_set($config['timezone']);

Session::start();

if (app_config('debug')) {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    error_reporting(0);
    ini_set('display_errors', '0');
}
