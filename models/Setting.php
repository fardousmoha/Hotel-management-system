<?php

declare(strict_types=1);

namespace Models;

class Setting extends Model
{
    protected string $table = 'settings';

    public function get(string $key, ?string $default = null): ?string
    {
        $row = $this->findBy('setting_key', $key);
        return $row['setting_value'] ?? $default;
    }

    public function set(string $key, string $value, string $group = 'general'): void
    {
        $existing = $this->findBy('setting_key', $key);
        if ($existing) {
            $this->update($existing['id'], ['setting_value' => $value]);
        } else {
            $this->create(['setting_key' => $key, 'setting_value' => $value, 'setting_group' => $group]);
        }
    }

    public function getByGroup(string $group): array
    {
        return $this->query("SELECT * FROM settings WHERE setting_group = :group", ['group' => $group]);
    }

    public function getAllGrouped(): array
    {
        $rows = $this->all('setting_group', 'ASC');
        $grouped = [];
        foreach ($rows as $row) {
            $grouped[$row['setting_group']][] = $row;
        }
        return $grouped;
    }
}
