<?php

declare(strict_types=1);

namespace App\Repositories;

final class UserRepository extends BaseRepository
{
    public function findByEmailForAuth(string $email): ?array
    {
        $row = $this->fetchOne(
            'SELECT u.*, r.name AS role_name, r.slug AS role_slug, r.permissions, s.short_name AS school_name
             FROM users u
             INNER JOIN roles r ON r.id = u.role_id
             INNER JOIN schools s ON s.id = u.school_id
             WHERE u.email = :email AND u.is_active = 1 AND s.is_active = 1
             LIMIT 1',
            ['email' => $email]
        );

        if ($row !== null && is_string($row['permissions'] ?? null)) {
            $row['permissions'] = json_decode($row['permissions'], true) ?? [];
        }

        return $row;
    }

    public function findByEmail(string $email): ?array
    {
        $row = $this->fetchOne(
            'SELECT u.*, r.name AS role_name, r.slug AS role_slug, r.permissions
             FROM users u
             INNER JOIN roles r ON r.id = u.role_id
             WHERE u.email = :email AND u.school_id = :school_id AND u.is_active = 1
             LIMIT 1',
            ['email' => $email, 'school_id' => $this->schoolId]
        );

        if ($row !== null && is_string($row['permissions'] ?? null)) {
            $row['permissions'] = json_decode($row['permissions'], true) ?? [];
        }

        return $row;
    }

    public function emailExists(string $email, ?int $exceptUserId = null): bool
    {
        $sql = 'SELECT id FROM users WHERE email = :email';
        $params = ['email' => $email];

        if ($exceptUserId !== null) {
            $sql .= ' AND id != :except_id';
            $params['except_id'] = $exceptUserId;
        }

        $sql .= ' LIMIT 1';
        return $this->fetchOne($sql, $params) !== null;
    }

    public function findById(int $id, bool $anySchool = false): ?array
    {
        $sql = 'SELECT u.*, r.name AS role_name, r.slug AS role_slug, r.permissions, s.short_name AS school_name
                FROM users u
                INNER JOIN roles r ON r.id = u.role_id
                INNER JOIN schools s ON s.id = u.school_id
                WHERE u.id = :id';
        $params = ['id' => $id];

        if (!$anySchool) {
            $sql .= ' AND u.school_id = :school_id';
            $params['school_id'] = $this->schoolId;
        }

        $sql .= ' LIMIT 1';
        $row = $this->fetchOne($sql, $params);
        if ($row !== null && is_string($row['permissions'] ?? null)) {
            $row['permissions'] = json_decode($row['permissions'], true) ?? [];
        }

        return $row;
    }

    public function all(bool $allSchools = false): array
    {
        $sql = 'SELECT u.id, u.school_id, u.role_id, u.name, u.email, u.avatar_path, u.is_active, u.last_login_at, u.created_at,
                       r.name AS role_name, r.slug AS role_slug, s.short_name AS school_name
                FROM users u
                INNER JOIN roles r ON r.id = u.role_id
                INNER JOIN schools s ON s.id = u.school_id';
        $params = [];

        if (!$allSchools) {
            $sql .= ' WHERE u.school_id = :school_id';
            $params['school_id'] = $this->schoolId;
        }

        $sql .= ' ORDER BY u.id ASC';
        return $this->fetchAll($sql, $params);
    }

    public function create(array $data): int
    {
        $this->execute(
            'INSERT INTO users (school_id, role_id, name, email, password_hash, avatar_path, is_active)
             VALUES (:school_id, :role_id, :name, :email, :password_hash, :avatar_path, :is_active)',
            [
                'school_id' => (int) ($data['school_id'] ?? $this->schoolId),
                'role_id' => (int) $data['role_id'],
                'name' => $data['name'],
                'email' => $data['email'],
                'password_hash' => $data['password_hash'],
                'avatar_path' => $data['avatar_path'] ?? null,
                'is_active' => (int) ($data['is_active'] ?? 1),
            ]
        );

        return $this->lastInsertId();
    }

    public function update(int $id, array $data, bool $anySchool = false): bool
    {
        $sql = 'UPDATE users
                SET school_id = :new_school_id,
                    role_id = :role_id,
                    name = :name,
                    email = :email,
                    is_active = :is_active
                WHERE id = :id';
        $params = [
            'new_school_id' => (int) ($data['school_id'] ?? $this->schoolId),
            'role_id' => (int) $data['role_id'],
            'name' => $data['name'],
            'email' => $data['email'],
            'is_active' => (int) ($data['is_active'] ?? 1),
            'id' => $id,
        ];

        if (!$anySchool) {
            $sql .= ' AND school_id = :scope_school_id';
            $params['scope_school_id'] = $this->schoolId;
        }

        return $this->execute($sql, $params);
    }

    public function updateProfile(int $id, string $name, string $email, ?string $avatarPath = null): bool
    {
        return $this->execute(
            'UPDATE users SET name = :name, email = :email, avatar_path = :avatar_path WHERE id = :id AND school_id = :school_id',
            [
                'name' => $name,
                'email' => $email,
                'avatar_path' => $avatarPath,
                'id' => $id,
                'school_id' => $this->schoolId,
            ]
        );
    }

    public function updatePassword(int $id, string $passwordHash): bool
    {
        return $this->execute(
            'UPDATE users SET password_hash = :password_hash WHERE id = :id',
            [
                'password_hash' => $passwordHash,
                'id' => $id,
            ]
        );
    }

    public function delete(int $id, bool $anySchool = false): bool
    {
        $sql = 'DELETE FROM users WHERE id = :id';
        $params = ['id' => $id];

        if (!$anySchool) {
            $sql .= ' AND school_id = :school_id';
            $params['school_id'] = $this->schoolId;
        }

        return $this->execute($sql, $params);
    }

    public function countSuperAdmins(): int
    {
        $row = $this->fetchOne(
            "SELECT COUNT(*) AS cnt FROM users u INNER JOIN roles r ON r.id = u.role_id WHERE r.slug = 'super_admin' AND u.is_active = 1"
        );
        return (int) ($row['cnt'] ?? 0);
    }

    public function touchLastLogin(int $userId): void
    {
        $this->execute(
            'UPDATE users SET last_login_at = CURRENT_TIMESTAMP WHERE id = :id',
            ['id' => $userId]
        );
    }
}
