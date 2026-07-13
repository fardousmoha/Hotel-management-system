<?php

declare(strict_types=1);

namespace Helpers;

use Config\Database;

class AuditLog
{
    public static function log(string $action, string $module, ?string $description = null, ?int $recordId = null): void
    {
        try {
            $db = Database::getConnection();
            $stmt = $db->prepare(
                'INSERT INTO audit_logs (user_id, action, module, description, record_id, ip_address, user_agent, created_at)
                 VALUES (:user_id, :action, :module, :description, :record_id, :ip_address, :user_agent, NOW())'
            );
            $stmt->execute([
                'user_id'     => Session::get('user_id'),
                'action'      => $action,
                'module'      => $module,
                'description' => $description,
                'record_id'   => $recordId,
                'ip_address'  => get_client_ip(),
                'user_agent'  => substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 255),
            ]);
        } catch (\Exception $e) {
            // Silently fail audit logging
        }
    }
}
