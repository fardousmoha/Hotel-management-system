<?php

declare(strict_types=1);

/**
 * Global helper functions
 */

function app_config(?string $key = null, mixed $default = null): mixed
{
    static $config = null;
    if ($config === null) {
        $config = require __DIR__ . '/../config/app.php';
    }
    if ($key === null) {
        return $config;
    }
    return $config[$key] ?? $default;
}

function base_url(string $path = ''): string
{
    $base = rtrim(app_config('url'), '/');
    $path = ltrim($path, '/');
    return $path ? $base . '/' . $path : $base;
}

function asset_url(string $path): string
{
    return base_url('assets/' . ltrim($path, '/'));
}

function upload_url(string $path): string
{
    if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
        return $path;
    }
    return base_url('uploads/' . ltrim($path, '/'));
}

function is_external_url(string $path): bool
{
    return str_starts_with($path, 'http://') || str_starts_with($path, 'https://');
}

function redirect(string $url): never
{
    header('Location: ' . $url);
    exit;
}

function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf(?string $token): bool
{
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token ?? '');
}

function flash(string $key, ?string $message = null): ?string
{
    if ($message !== null) {
        $_SESSION['flash'][$key] = $message;
        return null;
    }
    $msg = $_SESSION['flash'][$key] ?? null;
    unset($_SESSION['flash'][$key]);
    return $msg;
}

function old(string $key, string $default = ''): string
{
    return e($_SESSION['old_input'][$key] ?? $default);
}

function set_old_input(array $data): void
{
    $_SESSION['old_input'] = $data;
}

function clear_old_input(): void
{
    unset($_SESSION['old_input']);
}

function format_currency(float $amount): string
{
    return app_config('currency_symbol') . number_format($amount, 2);
}

function format_date(?string $date, string $format = 'M d, Y'): string
{
    if (!$date) {
        return '-';
    }
    return date($format, strtotime($date));
}

function format_datetime(?string $datetime, string $format = 'M d, Y H:i'): string
{
    if (!$datetime) {
        return '-';
    }
    return date($format, strtotime($datetime));
}

function generate_code(string $prefix = 'BK'): string
{
    return $prefix . date('Ymd') . strtoupper(substr(uniqid(), -6));
}

function generate_uuid(): string
{
    return sprintf(
        '%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
        mt_rand(0, 0xffff),
        mt_rand(0, 0xffff),
        mt_rand(0, 0xffff),
        mt_rand(0, 0x0fff) | 0x4000,
        mt_rand(0, 0x3fff) | 0x8000,
        mt_rand(0, 0xffff),
        mt_rand(0, 0xffff),
        mt_rand(0, 0xffff)
    );
}

function is_ajax(): bool
{
    return !empty($_SERVER['HTTP_X_REQUESTED_WITH'])
        && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
}

function json_response(array $data, int $status = 200): never
{
    http_response_code($status);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

function sanitize_string(string $value): string
{
    return trim(strip_tags($value));
}

function validate_email(string $email): bool
{
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

function get_client_ip(): string
{
    return $_SERVER['HTTP_X_FORWARDED_FOR']
        ?? $_SERVER['HTTP_CLIENT_IP']
        ?? $_SERVER['REMOTE_ADDR']
        ?? '0.0.0.0';
}

function status_badge(string $status): string
{
    $classes = [
        'available'   => 'success',
        'booked'      => 'info',
        'occupied'    => 'primary',
        'maintenance' => 'warning',
        'cleaning'    => 'secondary',
        'pending'     => 'warning',
        'confirmed'   => 'info',
        'checked_in'  => 'primary',
        'checked_out' => 'success',
        'cancelled'   => 'danger',
        'active'      => 'success',
        'inactive'    => 'secondary',
        'paid'        => 'success',
        'unpaid'      => 'danger',
        'partial'     => 'warning',
    ];
    $class = $classes[strtolower($status)] ?? 'secondary';
    return '<span class="badge bg-' . $class . '">' . e(ucfirst(str_replace('_', ' ', $status))) . '</span>';
}
