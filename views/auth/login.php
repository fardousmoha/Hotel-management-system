<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - <?= e(app_config('name')) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= asset_url('css/style.css') ?>" rel="stylesheet">
</head>
<body class="auth-body">
    <a href="<?= base_url() ?>" class="auth-back"><i class="bi bi-arrow-left"></i> Back to Home</a>
    <div class="auth-split">
        <div class="auth-visual">
            <div class="auth-visual-overlay">
                <h2>Welcome Back</h2>
                <p>Access your hotel management dashboard to manage bookings, rooms, and operations seamlessly.</p>
            </div>
        </div>
        <div class="auth-panel">
            <div class="auth-card">
                <div class="auth-logo"><i class="bi bi-gem"></i></div>
                <h3>Sign In</h3>
                <p class="auth-subtitle">Enter your credentials to access the staff portal</p>

                <?php if ($success = flash('success')): ?>
                    <div class="alert alert-success py-2"><?= e($success) ?></div>
                <?php endif; ?>
                <?php if ($error = flash('error')): ?>
                    <div class="alert alert-danger py-2"><?= e($error) ?></div>
                <?php endif; ?>

                <form method="POST" action="<?= base_url('login.php') ?>">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Email Address</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                            <input type="email" name="email" class="form-control" value="<?= old('email') ?>" placeholder="admin@hotel.com" required autofocus>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Password</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-lock"></i></span>
                            <input type="password" name="password" class="form-control" placeholder="Enter your password" required>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="form-check">
                            <input type="checkbox" name="remember" class="form-check-input" id="remember">
                            <label class="form-check-label small" for="remember">Remember me</label>
                        </div>
                        <a href="<?= base_url('forgot-password.php') ?>" class="text-decoration-none small fw-semibold" style="color: var(--primary)">Forgot password?</a>
                    </div>
                    <button type="submit" class="btn btn-primary btn-login w-100 text-white">
                        Sign In <i class="bi bi-arrow-right ms-1"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
