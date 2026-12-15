<?php

declare(strict_types=1);

namespace App\Repositories;

use PDO;

final class ActivityLogRepository extends BaseRepository
{
    public function recent(int $limit = 50, bool $allSchools = false): array
    {
        $sql = 'SELECT al.*, u.name AS user_name, s.short_name AS school_name
                FROM activity_logs al
                LEFT JOIN users u ON u.id = al.user_id
                LEFT JOIN schools s ON s.id = al.school_id';
        if (!$allSchools) {
            $sql .= ' WHERE al.school_id = :school_id';
        }
        $sql .= ' ORDER BY al.created_at DESC, al.id DESC LIMIT :limit';

        $stmt = $this->db->prepare($sql);
        if (!$allSchools) {
            $stmt->bindValue(':school_id', $this->schoolId, PDO::PARAM_INT);
        }
        $stmt->bindValue(':limit', max(1, $limit), PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function log(string $action, ?string $entityType = null, ?int $entityId = null, ?string $description = null, ?int $userId = null): int
    {
        $this->execute(
            'INSERT INTO activity_logs (school_id, user_id, action, entity_type, entity_id, description, ip_address)
             VALUES (:school_id, :user_id, :action, :entity_type, :entity_id, :description, :ip_address)',
            [
                'school_id' => $this->schoolId,
                'user_id' => $userId,
                'action' => $action,
                'entity_type' => $entityType,
                'entity_id' => $entityId,
                'description' => $description,
                'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
            ]
        );

        return $this->lastInsertId();
    }
}
