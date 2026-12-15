<?php

declare(strict_types=1);

namespace App\Repositories;

final class ActivityRepository extends BaseRepository
{
    public function active(): array
    {
        return $this->fetchAll(
            'SELECT a.*, m.file_path AS image_path, m.alt_text AS image_alt, m.width AS image_width, m.height AS image_height
             FROM activities a
             LEFT JOIN media m ON m.id = a.image_id AND m.school_id = a.school_id
             WHERE a.school_id = :school_id AND a.is_active = 1
             ORDER BY a.sort_order ASC, a.id ASC',
            ['school_id' => $this->schoolId]
        );
    }

    public function all(): array
    {
        return $this->fetchAll(
            'SELECT a.*, m.file_path AS image_path
             FROM activities a
             LEFT JOIN media m ON m.id = a.image_id AND m.school_id = a.school_id
             WHERE a.school_id = :school_id
             ORDER BY a.sort_order ASC, a.id ASC',
            ['school_id' => $this->schoolId]
        );
    }

    public function findById(int $id): ?array
    {
        return $this->fetchOne(
            'SELECT * FROM activities WHERE id = :id AND school_id = :school_id LIMIT 1',
            ['id' => $id, 'school_id' => $this->schoolId]
        );
    }

    public function update(int $id, array $data): bool
    {
        return $this->execute(
            'UPDATE activities
             SET eyebrow = :eyebrow,
                 title = :title,
                 body_html = :body_html,
                 image_id = :image_id,
                 aspect_ratio = :aspect_ratio,
                 sort_order = :sort_order,
                 is_active = :is_active
             WHERE id = :id AND school_id = :school_id',
            [
                'eyebrow' => $data['eyebrow'] ?? null,
                'title' => $data['title'],
                'body_html' => $data['body_html'] ?? null,
                'image_id' => $data['image_id'] ?? null,
                'aspect_ratio' => $data['aspect_ratio'] ?? '3x2',
                'sort_order' => (int) ($data['sort_order'] ?? 0),
                'is_active' => (int) ($data['is_active'] ?? 1),
                'id' => $id,
                'school_id' => $this->schoolId,
            ]
        );
    }

    public function delete(int $id): bool
    {
        return $this->execute(
            'DELETE FROM activities WHERE id = :id AND school_id = :school_id',
            ['id' => $id, 'school_id' => $this->schoolId]
        );
    }

    public function create(array $data): int
    {
        $this->execute(
            'INSERT INTO activities (school_id, slug, eyebrow, title, summary, body_html, image_id, aspect_ratio, sort_order, is_active)
             VALUES (:school_id, :slug, :eyebrow, :title, :summary, :body_html, :image_id, :aspect_ratio, :sort_order, :is_active)',
            [
                'school_id' => $this->schoolId,
                'slug' => $data['slug'],
                'eyebrow' => $data['eyebrow'] ?? null,
                'title' => $data['title'],
                'summary' => $data['summary'] ?? null,
                'body_html' => $data['body_html'] ?? null,
                'image_id' => $data['image_id'] ?? null,
                'aspect_ratio' => $data['aspect_ratio'] ?? '3x2',
                'sort_order' => (int) ($data['sort_order'] ?? 0),
                'is_active' => (int) ($data['is_active'] ?? 1),
            ]
        );

        return $this->lastInsertId();
    }
}
