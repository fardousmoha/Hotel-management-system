<?php

declare(strict_types=1);

namespace Controllers;

use Models\User;
use Helpers\Session;
use Helpers\Validator;
use Helpers\AuditLog;
use Middleware\Auth;

class AuthController extends Controller
{
    private User $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    public function showLogin(): void
    {
        Auth::guest();
        $this->viewPartial('auth/login', ['pageTitle' => 'Login']);
    }

    public function login(): void
    {
        Auth::guest();

        if (!$this->validateCsrf()) {
            redirect(base_url('login.php'));
        }

        $email = $this->getPost('email');
        $password = $_POST['password'] ?? '';
        $remember = isset($_POST['remember']);

        $validator = new Validator(['email' => $email, 'password' => $password]);
        $validator->required('email')->required('password')->email('email');

        if ($validator->fails()) {
            set_old_input(['email' => $email]);
            flash('error', $validator->firstError());
            redirect(base_url('login.php'));
        }

        $user = $this->userModel->findByEmail($email);

        if (!$user || !password_verify($password, $user['password'])) {
            flash('error', 'Invalid email or password.');
            set_old_input(['email' => $email]);
            redirect(base_url('login.php'));
        }

        if ($user['status'] !== 'active') {
            flash('error', 'Your account has been deactivated.');
            redirect(base_url('login.php'));
        }

        $roleData = $this->userModel->queryOne(
            "SELECT slug FROM roles WHERE id = :id",
            ['id' => $user['role_id']]
        );

        Session::regenerate();
        Session::set('user_id', $user['id']);
        Session::set('user_name', $user['first_name'] . ' ' . $user['last_name']);
        Session::set('user_email', $user['email']);
        Session::set('user_role', $roleData['slug'] ?? '');
        Session::set('role_id', $user['role_id']);
        Session::set('user_avatar', $user['avatar']);
        Session::set('permissions', $this->userModel->getPermissions($user['role_id']));

        if ($remember) {
            $token = bin2hex(random_bytes(32));
            $this->userModel->update($user['id'], ['remember_token' => $token]);
            setcookie('remember_token', $token, time() + (86400 * app_config('remember_days')), '/', '', false, true);
        }

        $this->userModel->updateLastLogin($user['id']);
        AuditLog::log('login', 'auth', 'User logged in');

        flash('success', 'Welcome back, ' . $user['first_name'] . '!');
        redirect(base_url('dashboard.php'));
    }

    public function logout(): void
    {
        AuditLog::log('logout', 'auth', 'User logged out');
        setcookie('remember_token', '', time() - 3600, '/');
        Session::destroy();
        redirect(base_url('login.php'));
    }

    public function showForgotPassword(): void
    {
        Auth::guest();
        $this->viewPartial('auth/forgot-password', ['pageTitle' => 'Forgot Password']);
    }

    public function forgotPassword(): void
    {
        if (!$this->validateCsrf()) {
            redirect(base_url('forgot-password.php'));
        }

        $email = $this->getPost('email');
        $user = $this->userModel->findByEmail($email);

        if ($user) {
            $token = bin2hex(random_bytes(32));
            $this->userModel->setResetToken($user['id'], $token);
            // In production, send email with reset link
            flash('success', 'Password reset link has been sent to your email.');
        } else {
            flash('success', 'If the email exists, a reset link has been sent.');
        }

        redirect(base_url('login.php'));
    }

    public function showResetPassword(): void
    {
        Auth::guest();
        $token = $_GET['token'] ?? '';
        $user = $this->userModel->findByResetToken($token);
        if (!$user) {
            flash('error', 'Invalid or expired reset token.');
            redirect(base_url('login.php'));
        }
        $this->viewPartial('auth/reset-password', ['pageTitle' => 'Reset Password', 'token' => $token]);
    }

    public function resetPassword(): void
    {
        if (!$this->validateCsrf()) {
            redirect(base_url('login.php'));
        }

        $token = $this->getPost('token');
        $password = $_POST['password'] ?? '';
        $confirm = $_POST['password_confirm'] ?? '';

        $user = $this->userModel->findByResetToken($token);
        if (!$user) {
            flash('error', 'Invalid or expired reset token.');
            redirect(base_url('login.php'));
        }

        $validator = new Validator(['password' => $password, 'password_confirm' => $confirm]);
        $validator->required('password')->min('password', 6)->match('password', 'password_confirm');

        if ($validator->fails()) {
            flash('error', $validator->firstError());
            redirect(base_url('reset-password.php?token=' . $token));
        }

        $this->userModel->update($user['id'], [
            'password' => password_hash($password, PASSWORD_DEFAULT),
        ]);
        $this->userModel->clearResetToken($user['id']);

        flash('success', 'Password has been reset successfully.');
        redirect(base_url('login.php'));
    }

    public function showChangePassword(): void
    {
        Auth::check();
        $this->view('auth/change-password', ['pageTitle' => 'Change Password']);
    }

    public function changePassword(): void
    {
        Auth::check();

        if (!$this->validateCsrf()) {
            redirect(base_url('change-password.php'));
        }

        $currentPassword = $_POST['current_password'] ?? '';
        $newPassword = $_POST['new_password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';

        $user = $this->userModel->find(Session::get('user_id'));

        if (!password_verify($currentPassword, $user['password'])) {
            flash('error', 'Current password is incorrect.');
            redirect(base_url('change-password.php'));
        }

        $validator = new Validator(['new_password' => $newPassword, 'confirm_password' => $confirm]);
        $validator->required('new_password')->min('new_password', 6)->match('new_password', 'confirm_password');

        if ($validator->fails()) {
            flash('error', $validator->firstError());
            redirect(base_url('change-password.php'));
        }

        $this->userModel->update($user['id'], [
            'password' => password_hash($newPassword, PASSWORD_DEFAULT),
        ]);

        AuditLog::log('update', 'auth', 'Password changed');
        flash('success', 'Password changed successfully.');
        redirect(base_url('dashboard.php'));
    }
}
