<?php

declare(strict_types=1);

namespace Controllers;

use Models\Setting;
use Helpers\FileUpload;
use Helpers\AuditLog;
use Helpers\Validator;
use Middleware\Auth;

class SettingsController extends Controller
{
    private Setting $setting;

    public function __construct()
    {
        $this->setting = new Setting();
    }

    public function index(): void
    {
        Auth::permission('manage_settings');

        $tab = sanitize_string($_GET['tab'] ?? 'general');
        $settings = $this->setting->getAllGrouped();

        $this->view('settings/index', [
            'pageTitle' => 'Settings',
            'tab'       => $tab,
            'settings'  => $settings,
            'general'   => $this->getSettingsMap($settings['general'] ?? []),
            'billing'   => $this->getSettingsMap($settings['billing'] ?? []),
            'email'     => $this->getSettingsMap($settings['email'] ?? []),
        ]);
    }

    public function update(): void
    {
        Auth::permission('manage_settings');

        if (!$this->validateCsrf()) {
            redirect(base_url('settings.php'));
        }

        $group = sanitize_string($_POST['group'] ?? 'general');
        $allowedKeys = match ($group) {
            'billing' => ['tax_rate', 'currency', 'currency_symbol', 'invoice_prefix', 'payment_terms'],
            'email'   => ['smtp_host', 'smtp_port', 'smtp_user', 'smtp_password', 'smtp_encryption', 'mail_from', 'mail_from_name'],
            default   => ['hotel_name', 'hotel_address', 'hotel_phone', 'hotel_email', 'timezone', 'check_in_time', 'check_out_time'],
        };

        foreach ($allowedKeys as $key) {
            if (isset($_POST[$key])) {
                $this->setting->set($key, sanitize_string($_POST[$key]), $group);
            }
        }

        AuditLog::log('update', 'settings', "Settings updated: {$group}");
        flash('success', ucfirst($group) . ' settings saved successfully.');
        redirect(base_url('settings.php?tab=' . $group));
    }

    public function uploadLogo(): void
    {
        Auth::permission('manage_settings');

        if (!$this->validateCsrf()) {
            redirect(base_url('settings.php?tab=general'));
        }

        if (empty($_FILES['logo']['name'])) {
            flash('error', 'Please select a logo file.');
            redirect(base_url('settings.php?tab=general'));
        }

        try {
            $path = FileUpload::image($_FILES['logo'], 'settings', 'hotel-logo');
            $oldLogo = $this->setting->get('hotel_logo');
            if ($oldLogo) {
                FileUpload::delete($oldLogo);
            }
            $this->setting->set('hotel_logo', $path, 'general');
            AuditLog::log('update', 'settings', 'Hotel logo updated');
            flash('success', 'Logo uploaded successfully.');
        } catch (\RuntimeException $e) {
            flash('error', $e->getMessage());
        }

        redirect(base_url('settings.php?tab=general'));
    }

    public function backup(): void
    {
        Auth::permission('manage_settings');

        $config = require __DIR__ . '/../config/db.php';
        $dbName = $config['database'];
        $backupDir = __DIR__ . '/../backups';

        if (!is_dir($backupDir)) {
            mkdir($backupDir, 0755, true);
        }

        $filename = 'backup_' . date('Y-m-d_His') . '.sql';
        $filepath = $backupDir . '/' . $filename;

        $command = sprintf(
            'mysqldump --user=%s --password=%s --host=%s %s > %s',
            escapeshellarg($config['username']),
            escapeshellarg($config['password']),
            escapeshellarg($config['host']),
            escapeshellarg($dbName),
            escapeshellarg($filepath)
        );

        exec($command, $output, $returnCode);

        if ($returnCode !== 0 || !file_exists($filepath)) {
            flash('error', 'Database backup failed. Ensure mysqldump is available.');
            redirect(base_url('settings.php?tab=backup'));
        }

        AuditLog::log('create', 'settings', 'Database backup created: ' . $filename);

        if (isset($_GET['download'])) {
            header('Content-Type: application/sql');
            header('Content-Disposition: attachment; filename="' . $filename . '"');
            header('Content-Length: ' . filesize($filepath));
            readfile($filepath);
            exit;
        }

        flash('success', 'Database backup created: ' . $filename);
        redirect(base_url('settings.php?tab=backup'));
    }

    private function getSettingsMap(array $rows): array
    {
        $map = [];
        foreach ($rows as $row) {
            $map[$row['setting_key']] = $row['setting_value'];
        }
        return $map;
    }
}
