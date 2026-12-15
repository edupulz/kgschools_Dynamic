<?php

declare(strict_types=1);

namespace App\Repositories;

use PDO;

final class PasswordResetRepository extends BaseRepository
{
    public function __construct(?PDO $db = null)
    {
        parent::__construct(1, $db);
    }

    public function createToken(int $userId, string $tokenHash, string $expiresAt): int
    {
        $this->execute(
            'UPDATE password_resets SET used_at = CURRENT_TIMESTAMP WHERE user_id = :user_id AND used_at IS NULL',
            ['user_id' => $userId]
        );

        $this->execute(
            'INSERT INTO password_resets (user_id, token_hash, expires_at) VALUES (:user_id, :token_hash, :expires_at)',
            [
                'user_id' => $userId,
                'token_hash' => $tokenHash,
                'expires_at' => $expiresAt,
            ]
        );

        return $this->lastInsertId();
    }

    public function findValidByTokenHash(string $tokenHash): ?array
    {
        return $this->fetchOne(
            'SELECT pr.*, u.email, u.name, u.school_id
             FROM password_resets pr
             INNER JOIN users u ON u.id = pr.user_id
             WHERE pr.token_hash = :token_hash
               AND pr.used_at IS NULL
               AND pr.expires_at > CURRENT_TIMESTAMP
               AND u.is_active = 1
             LIMIT 1',
            ['token_hash' => $tokenHash]
        );
    }

    public function markUsed(int $id): bool
    {
        return $this->execute(
            'UPDATE password_resets SET used_at = CURRENT_TIMESTAMP WHERE id = :id AND used_at IS NULL',
            ['id' => $id]
        );
    }
}
