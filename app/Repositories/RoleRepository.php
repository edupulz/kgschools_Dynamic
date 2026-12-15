<?php

declare(strict_types=1);

namespace App\Repositories;

use PDO;

final class RoleRepository extends BaseRepository
{
    public function __construct(?PDO $db = null)
    {
        parent::__construct(1, $db);
    }

    public function allWithUserCounts(): array
    {
        $rows = $this->fetchAll(
            'SELECT r.*, COUNT(u.id) AS user_count
             FROM roles r
             LEFT JOIN users u ON u.role_id = r.id
             GROUP BY r.id
             ORDER BY r.id ASC'
        );

        foreach ($rows as &$row) {
            $row['permissions_list'] = is_string($row['permissions'] ?? null)
                ? (json_decode($row['permissions'], true) ?? [])
                : [];
        }
        unset($row);

        return $rows;
    }

    public function all(): array
    {
        return $this->fetchAll('SELECT * FROM roles ORDER BY id ASC');
    }

    public function findBySlug(string $slug): ?array
    {
        return $this->fetchOne('SELECT * FROM roles WHERE slug = :slug LIMIT 1', ['slug' => $slug]);
    }

    public function findById(int $id): ?array
    {
        $row = $this->fetchOne('SELECT * FROM roles WHERE id = :id LIMIT 1', ['id' => $id]);
        if ($row !== null) {
            $row['permissions_list'] = is_string($row['permissions'] ?? null)
                ? (json_decode($row['permissions'], true) ?? [])
                : [];
        }
        return $row;
    }

    public function create(string $name, string $slug, array $permissions = []): int
    {
        $this->execute(
            'INSERT INTO roles (name, slug, permissions) VALUES (:name, :slug, :permissions)',
            [
                'name' => $name,
                'slug' => $slug,
                'permissions' => json_encode($permissions, JSON_UNESCAPED_SLASHES),
            ]
        );

        return $this->lastInsertId();
    }

    public function updatePermissions(int $id, string $name, array $permissions): bool
    {
        return $this->execute(
            'UPDATE roles SET name = :name, permissions = :permissions WHERE id = :id',
            [
                'name' => $name,
                'permissions' => json_encode(array_values($permissions), JSON_UNESCAPED_SLASHES),
                'id' => $id,
            ]
        );
    }
}
