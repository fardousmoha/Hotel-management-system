<?php

declare(strict_types=1);

/**
 * One-time setup script
 * Run via: http://localhost/Hotel%20management/install.php
 * Delete this file after successful installation.
 */

require_once __DIR__ . '/helpers/functions.php';

$config = require __DIR__ . '/config/db.php';
$installed = false;
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $dsn = sprintf('mysql:host=%s;charset=%s', $config['host'], $config['charset']);
        $pdo = new PDO($dsn, $config['username'], $config['password'], $config['options']);

        $sql = file_get_contents(__DIR__ . '/database/hotel_managemet.sql');
        $pdo->exec($sql);

        $hash = password_hash('admin123', PASSWORD_DEFAULT);
        $pdo->exec("USE `hotel_managemet`");
        $stmt = $pdo->prepare("UPDATE users SET password = :hash WHERE email = 'admin@hotel.com'");
        $stmt->execute(['hash' => $hash]);

        $installed = true;
        $message = 'Installation completed successfully!';
    } catch (Exception $e) {
        $error = 'Installation failed: ' . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Install - Hotel Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">Hotel Management System - Setup</h4>
                    </div>
                    <div class="card-body">
                        <?php if ($installed): ?>
                            <div class="alert alert-success">
                                <h5>Installation Complete!</h5>
                                <p>Database <code>hotel_managemet</code> has been created with sample data.</p>
                                <hr>
                                <p><strong>Login Credentials:</strong></p>
                                <ul>
                                    <li>Email: <code>admin@hotel.com</code></li>
                                    <li>Password: <code>admin123</code></li>
                                </ul>
                                <a href="login.php" class="btn btn-primary">Go to Login</a>
                            </div>
                            <div class="alert alert-warning">
                                <strong>Security:</strong> Delete <code>install.php</code> after installation.
                            </div>
                        <?php else: ?>
                            <?php if ($error): ?>
                                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                            <?php endif; ?>
                            <p>This will create the database <code>hotel_managemet</code> with all tables and seed data.</p>
                            <p><strong>Requirements:</strong></p>
                            <ul>
                                <li>XAMPP Apache & MySQL running</li>
                                <li>MySQL user: root (no password)</li>
                            </ul>
                            <form method="POST">
                                <button type="submit" class="btn btn-primary btn-lg w-100">Install Database</button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
