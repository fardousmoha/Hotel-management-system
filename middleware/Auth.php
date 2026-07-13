<?php

declare(strict_types=1);

namespace Middleware;

use Helpers\Session;

class Auth
{
    public static function check(): void
    {
        if (!Session::has('user_id')) {
            flash('error', 'Please login to continue.');
            redirect(base_url('login.php'));
        }
    }

    public static function guest(): void
    {
        if (Session::has('user_id')) {
            redirect(base_url('dashboard.php'));
        }
    }

    public static function role(array $allowedRoles): void
    {
        self::check();
        $userRole = Session::get('user_role', '');
        if (!in_array($userRole, $allowedRoles, true)) {
            flash('error', 'You do not have permission to access this page.');
            redirect(base_url('dashboard.php'));
        }
    }

    public static function permission(string $permission): void
    {
        self::check();
        $permissions = Session::get('permissions', []);
        if (!in_array($permission, $permissions, true) && Session::get('user_role') !== 'super_admin') {
            flash('error', 'Access denied.');
            redirect(base_url('dashboard.php'));
        }
    }

    public static function user(): ?array
    {
        if (!Session::has('user_id')) {
            return null;
        }
        return [
            'id'         => Session::get('user_id'),
            'name'       => Session::get('user_name'),
            'email'      => Session::get('user_email'),
            'role'       => Session::get('user_role'),
            'role_id'    => Session::get('role_id'),
            'avatar'     => Session::get('user_avatar'),
        ];
    }
}
