<?php

declare(strict_types=1);

/**
 * One-time password reset for default admin account.
 * Open in browser, then DELETE this file immediately after use.
 */

require_once __DIR__ . '/config/db.php';

$config = require __DIR__ . '/config/db.php';
$done = false;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $pdo = new PDO(
            sprintf('mysql:host=%s;dbname=%s;charset=%s', $config['host'], $config['dbname'], $config['charset']),
            $config['username'],
            $config['password'],
            $config['options']
        );

        $hash = password_hash('admin123', PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("UPDATE users SET password = :hash WHERE email = 'admin@hotel.com'");
        $stmt->execute(['hash' => $hash]);
        $done = true;
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Fix Admin Password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center justify-content-center min-vh-100">
    <div class="card shadow" style="max-width: 420px; width: 100%;">
        <div class="card-body p-4">
            <h4 class="mb-3">Fix Admin Login</h4>
            <?php if ($done): ?>
                <div class="alert alert-success">
                    Password reset to <strong>admin123</strong>.<br>
                    <a href="login.php" class="alert-link">Go to Login</a>
                </div>
                <p class="text-danger small mb-0">Delete <code>fix-password.php</code> now for security.</p>
            <?php else: ?>
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>
                <p class="text-muted">Resets <code>admin@hotel.com</code> password to <code>admin123</code>.</p>
                <form method="POST">
                    <button type="submit" class="btn btn-primary w-100">Reset Password</button>
                </form>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
