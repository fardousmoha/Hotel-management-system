<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="bi bi-gear me-2"></i>Settings</h4>
</div>

<ul class="nav nav-tabs mb-4">
    <li class="nav-item">
        <a class="nav-link <?= $tab === 'general' ? 'active' : '' ?>" href="<?= base_url('settings.php?tab=general') ?>">General</a>
    </li>
    <li class="nav-item">
        <a class="nav-link <?= $tab === 'billing' ? 'active' : '' ?>" href="<?= base_url('settings.php?tab=billing') ?>">Billing</a>
    </li>
    <li class="nav-item">
        <a class="nav-link <?= $tab === 'email' ? 'active' : '' ?>" href="<?= base_url('settings.php?tab=email') ?>">Email</a>
    </li>
    <li class="nav-item">
        <a class="nav-link <?= $tab === 'backup' ? 'active' : '' ?>" href="<?= base_url('settings.php?tab=backup') ?>">Backup</a>
    </li>
</ul>

<?php if ($tab === 'general'): ?>
<div class="row g-4">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">General Settings</div>
            <div class="card-body">
                <form method="POST" action="<?= base_url('settings.php?action=update') ?>">
                    <?= csrf_field() ?>
                    <input type="hidden" name="group" value="general">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Hotel Name</label>
                            <input type="text" name="hotel_name" class="form-control"
                                   value="<?= e($general['hotel_name'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Hotel Email</label>
                            <input type="email" name="hotel_email" class="form-control"
                                   value="<?= e($general['hotel_email'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Hotel Phone</label>
                            <input type="text" name="hotel_phone" class="form-control"
                                   value="<?= e($general['hotel_phone'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Timezone</label>
                            <input type="text" name="timezone" class="form-control"
                                   value="<?= e($general['timezone'] ?? 'Asia/Riyadh') ?>">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Address</label>
                            <textarea name="hotel_address" class="form-control" rows="2"><?= e($general['hotel_address'] ?? '') ?></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Check-In Time</label>
                            <input type="time" name="check_in_time" class="form-control"
                                   value="<?= e($general['check_in_time'] ?? '14:00') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Check-Out Time</label>
                            <input type="time" name="check_out_time" class="form-control"
                                   value="<?= e($general['check_out_time'] ?? '11:00') ?>">
                        </div>
                    </div>
                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i> Save Settings</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">Hotel Logo</div>
            <div class="card-body text-center">
                <?php if (!empty($general['hotel_logo'])): ?>
                <img src="<?= upload_url($general['hotel_logo']) ?>" alt="Hotel Logo" class="img-fluid mb-3" style="max-height:120px">
                <?php else: ?>
                <div class="text-muted mb-3 py-4 border rounded">No logo uploaded</div>
                <?php endif; ?>
                <form method="POST" action="<?= base_url('settings.php?action=upload-logo') ?>" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <input type="file" name="logo" class="form-control mb-2" accept="image/*" required>
                    <button type="submit" class="btn btn-outline-primary w-100">Upload Logo</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php elseif ($tab === 'billing'): ?>
<div class="card">
    <div class="card-header">Billing Settings</div>
    <div class="card-body">
        <form method="POST" action="<?= base_url('settings.php?action=update') ?>">
            <?= csrf_field() ?>
            <input type="hidden" name="group" value="billing">
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Tax Rate (%)</label>
                    <input type="number" step="0.01" name="tax_rate" class="form-control"
                           value="<?= e($billing['tax_rate'] ?? '15') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Currency</label>
                    <input type="text" name="currency" class="form-control"
                           value="<?= e($billing['currency'] ?? 'USD') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Currency Symbol</label>
                    <input type="text" name="currency_symbol" class="form-control"
                           value="<?= e($billing['currency_symbol'] ?? '$') ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Invoice Prefix</label>
                    <input type="text" name="invoice_prefix" class="form-control"
                           value="<?= e($billing['invoice_prefix'] ?? 'INV') ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Payment Terms (days)</label>
                    <input type="text" name="payment_terms" class="form-control"
                           value="<?= e($billing['payment_terms'] ?? '30') ?>">
                </div>
            </div>
            <div class="mt-4">
                <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i> Save Settings</button>
            </div>
        </form>
    </div>
</div>

<?php elseif ($tab === 'email'): ?>
<div class="card">
    <div class="card-header">Email / SMTP Settings</div>
    <div class="card-body">
        <form method="POST" action="<?= base_url('settings.php?action=update') ?>">
            <?= csrf_field() ?>
            <input type="hidden" name="group" value="email">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">SMTP Host</label>
                    <input type="text" name="smtp_host" class="form-control"
                           value="<?= e($email['smtp_host'] ?? '') ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">SMTP Port</label>
                    <input type="text" name="smtp_port" class="form-control"
                           value="<?= e($email['smtp_port'] ?? '587') ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">SMTP Username</label>
                    <input type="text" name="smtp_user" class="form-control"
                           value="<?= e($email['smtp_user'] ?? '') ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">SMTP Password</label>
                    <input type="password" name="smtp_password" class="form-control"
                           value="<?= e($email['smtp_password'] ?? '') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Encryption</label>
                    <select name="smtp_encryption" class="form-select">
                        <?php foreach (['tls', 'ssl', 'none'] as $enc): ?>
                        <option value="<?= $enc ?>" <?= ($email['smtp_encryption'] ?? 'tls') === $enc ? 'selected' : '' ?>>
                            <?= strtoupper($enc) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">From Email</label>
                    <input type="email" name="mail_from" class="form-control"
                           value="<?= e($email['mail_from'] ?? '') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">From Name</label>
                    <input type="text" name="mail_from_name" class="form-control"
                           value="<?= e($email['mail_from_name'] ?? app_config('name')) ?>">
                </div>
            </div>
            <div class="mt-4">
                <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i> Save Settings</button>
            </div>
        </form>
    </div>
</div>

<?php elseif ($tab === 'backup'): ?>
<div class="card">
    <div class="card-header">Database Backup</div>
    <div class="card-body">
        <p class="text-muted">Create a backup of the hotel management database. Backups are stored in the <code>backups/</code> folder.</p>
        <div class="d-flex gap-2">
            <a href="<?= base_url('settings.php?action=backup') ?>" class="btn btn-primary">
                <i class="bi bi-database me-1"></i> Create Backup
            </a>
            <a href="<?= base_url('settings.php?action=backup&download=1') ?>" class="btn btn-outline-success">
                <i class="bi bi-download me-1"></i> Create & Download
            </a>
        </div>
        <?php
        $backupDir = __DIR__ . '/../../backups';
        if (is_dir($backupDir)):
            $files = array_reverse(glob($backupDir . '/*.sql') ?: []);
        ?>
        <hr>
        <h6>Recent Backups</h6>
        <ul class="list-group">
            <?php foreach (array_slice($files, 0, 5) as $file): ?>
            <li class="list-group-item d-flex justify-content-between align-items-center">
                <?= e(basename($file)) ?>
                <small class="text-muted"><?= format_datetime(date('Y-m-d H:i:s', filemtime($file))) ?></small>
            </li>
            <?php endforeach; ?>
            <?php if (empty($files)): ?>
            <li class="list-group-item text-muted">No backups yet</li>
            <?php endif; ?>
        </ul>
        <?php endif; ?>
    </div>
</div>
<?php endif; ?>
