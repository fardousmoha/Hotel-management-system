<?php

declare(strict_types=1);

namespace Models;

class User extends Model
{
    protected string $table = 'users';

    public function findByEmail(string $email): ?array
    {
        return $this->findBy('email', $email);
    }

    public function findWithRole(int $id): ?array
    {
        $sql = "SELECT u.*, r.name as role_name, r.slug as role_slug
                FROM users u
                JOIN roles r ON u.role_id = r.id
                WHERE u.id = :id";
        return $this->queryOne($sql, ['id' => $id]);
    }

    public function getPermissions(int $roleId): array
    {
        $sql = "SELECT p.slug FROM permissions p
                JOIN role_permissions rp ON p.id = rp.permission_id
                WHERE rp.role_id = :role_id";
        $results = $this->query($sql, ['role_id' => $roleId]);
        return array_column($results, 'slug');
    }

    public function updateLastLogin(int $id): void
    {
        $this->update($id, ['last_login' => date('Y-m-d H:i:s')]);
    }

    public function setResetToken(int $id, string $token): void
    {
        $this->update($id, [
            'reset_token'         => $token,
            'reset_token_expires' => date('Y-m-d H:i:s', strtotime('+1 hour')),
        ]);
    }

    public function findByResetToken(string $token): ?array
    {
        $sql = "SELECT * FROM users WHERE reset_token = :token AND reset_token_expires > NOW()";
        return $this->queryOne($sql, ['token' => $token]);
    }

    public function clearResetToken(int $id): void
    {
        $this->update($id, [
            'reset_token'         => null,
            'reset_token_expires' => null,
        ]);
    }

    public function getAllWithRoles(): array
    {
        $sql = "SELECT u.*, r.name as role_name FROM users u
                JOIN roles r ON u.role_id = r.id
                ORDER BY u.created_at DESC";
        return $this->query($sql);
    }
}
