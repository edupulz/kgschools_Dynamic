<?php

declare(strict_types=1);

namespace App\Repositories;

final class SettingRepository extends BaseRepository
{
    public function allAsMap(): array
    {
        $rows = $this->fetchAll(
            'SELECT setting_key, setting_value FROM settings WHERE school_id = :school_id',
            ['school_id' => $this->schoolId]
        );

        $map = [];
        foreach ($rows as $row) {
            $map[$row['setting_key']] = $row['setting_value'];
        }
        return $map;
    }

    public function byGroup(string $group): array
    {
        return $this->fetchAll(
            'SELECT * FROM settings WHERE school_id = :school_id AND setting_group = :setting_group ORDER BY id ASC',
            ['school_id' => $this->schoolId, 'setting_group' => $group]
        );
    }

    public function get(string $key, ?string $default = null): ?string
    {
        $row = $this->fetchOne(
            'SELECT setting_value FROM settings WHERE school_id = :school_id AND setting_key = :setting_key LIMIT 1',
            ['school_id' => $this->schoolId, 'setting_key' => $key]
        );

        return $row['setting_value'] ?? $default;
    }

    public function set(string $key, ?string $value, string $group = 'general'): void
    {
        $this->execute(
            'INSERT INTO settings (school_id, setting_group, setting_key, setting_value)
             VALUES (:school_id, :setting_group, :setting_key, :setting_value)
             ON DUPLICATE KEY UPDATE setting_group = VALUES(setting_group), setting_value = VALUES(setting_value)',
            [
                'school_id' => $this->schoolId,
                'setting_group' => $group,
                'setting_key' => $key,
                'setting_value' => $value,
            ]
        );
    }
}
