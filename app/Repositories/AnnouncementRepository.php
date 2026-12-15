<?php

declare(strict_types=1);

namespace App\Repositories;

final class AnnouncementRepository extends BaseRepository
{
    public function active(): array
    {
        return $this->fetchAll(
            'SELECT * FROM announcements
             WHERE school_id = :school_id
               AND is_active = 1
               AND (starts_at IS NULL OR starts_at <= CURRENT_TIMESTAMP)
               AND (ends_at IS NULL OR ends_at >= CURRENT_TIMESTAMP)
             ORDER BY sort_order ASC, id ASC',
            ['school_id' => $this->schoolId]
        );
    }

    public function all(): array
    {
        return $this->fetchAll(
            'SELECT * FROM announcements WHERE school_id = :school_id ORDER BY sort_order ASC, id DESC',
            ['school_id' => $this->schoolId]
        );
    }

    public function findById(int $id): ?array
    {
        return $this->fetchOne(
            'SELECT * FROM announcements WHERE id = :id AND school_id = :school_id LIMIT 1',
            ['id' => $id, 'school_id' => $this->schoolId]
        );
    }

    public function update(int $id, array $data): bool
    {
        return $this->execute(
            'UPDATE announcements
             SET text = :text,
                 link_text = :link_text,
                 url = :url,
                 is_new = :is_new,
                 is_active = :is_active,
                 sort_order = :sort_order,
                 starts_at = :starts_at,
                 ends_at = :ends_at
             WHERE id = :id AND school_id = :school_id',
            [
                'text' => $data['text'],
                'link_text' => $data['link_text'] ?? null,
                'url' => $data['url'] ?? null,
                'is_new' => (int) ($data['is_new'] ?? 0),
                'is_active' => (int) ($data['is_active'] ?? 1),
                'sort_order' => (int) ($data['sort_order'] ?? 0),
                'starts_at' => $data['starts_at'] ?? null,
                'ends_at' => $data['ends_at'] ?? null,
                'id' => $id,
                'school_id' => $this->schoolId,
            ]
        );
    }

    public function delete(int $id): bool
    {
        return $this->execute(
            'DELETE FROM announcements WHERE id = :id AND school_id = :school_id',
            ['id' => $id, 'school_id' => $this->schoolId]
        );
    }

    public function create(array $data): int
    {
        $this->execute(
            'INSERT INTO announcements (school_id, text, link_text, url, is_new, is_active, sort_order, starts_at, ends_at)
             VALUES (:school_id, :text, :link_text, :url, :is_new, :is_active, :sort_order, :starts_at, :ends_at)',
            [
                'school_id' => $this->schoolId,
                'text' => $data['text'],
                'link_text' => $data['link_text'] ?? null,
                'url' => $data['url'] ?? null,
                'is_new' => (int) ($data['is_new'] ?? 0),
                'is_active' => (int) ($data['is_active'] ?? 1),
                'sort_order' => (int) ($data['sort_order'] ?? 0),
                'starts_at' => $data['starts_at'] ?? null,
                'ends_at' => $data['ends_at'] ?? null,
            ]
        );

        return $this->lastInsertId();
    }

    public function countActive(): int
    {
        $row = $this->fetchOne(
            'SELECT COUNT(*) AS cnt FROM announcements WHERE school_id = :school_id AND is_active = 1',
            ['school_id' => $this->schoolId]
        );
        return (int) ($row['cnt'] ?? 0);
    }
}
