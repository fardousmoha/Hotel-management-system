<?php

declare(strict_types=1);

namespace Controllers;

use Middleware\Auth;

abstract class Controller
{
    protected function view(string $view, array $data = []): void
    {
        extract($data);
        $user = Auth::user();
        $pageTitle = $data['pageTitle'] ?? app_config('name');

        ob_start();
        require __DIR__ . '/../views/' . $view . '.php';
        $content = ob_get_clean();

        require __DIR__ . '/../views/layouts/main.php';
    }

    protected function viewPartial(string $view, array $data = []): void
    {
        extract($data);
        require __DIR__ . '/../views/' . $view . '.php';
    }

    protected function validateCsrf(): bool
    {
        if (!verify_csrf($_POST['csrf_token'] ?? '')) {
            flash('error', 'Invalid security token. Please try again.');
            return false;
        }
        return true;
    }

    protected function getPost(string $key, string $default = ''): string
    {
        return sanitize_string($_POST[$key] ?? $default);
    }

    protected function getInt(string $key, int $default = 0): int
    {
        return (int) ($_POST[$key] ?? $default);
    }

    protected function getFloat(string $key, float $default = 0.0): float
    {
        return (float) ($_POST[$key] ?? $default);
    }
}
