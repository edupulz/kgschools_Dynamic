<?php

declare(strict_types=1);

namespace App\Repositories;

final class FacilityRepository extends BaseRepository
{
    public function forHome(): array
    {
        return $this->fetchAll(
            'SELECT f.*, m.file_path AS image_path, m.alt_text AS image_alt, m.width AS image_width, m.height AS image_height
             FROM facilities f
             LEFT JOIN media m ON m.id = f.image_id AND m.school_id = f.school_id
             WHERE f.school_id = :school_id AND f.show_on_home = 1 AND f.is_active = 1
             ORDER BY f.sort_order ASC, f.id ASC',
            ['school_id' => $this->schoolId]
        );
    }

    public function forInfrastructure(): array
    {
        $rows = $this->fetchAll(
            'SELECT f.*, m.file_path AS image_path, m.alt_text AS image_alt, m.width AS image_width, m.height AS image_height
             FROM facilities f
             LEFT JOIN media m ON m.id = f.image_id AND m.school_id = f.school_id
             WHERE f.school_id = :school_id AND f.show_on_infrastructure = 1 AND f.is_active = 1
             ORDER BY f.infra_sort_order ASC, f.id ASC',
            ['school_id' => $this->schoolId]
        );

        foreach ($rows as &$row) {
            $row['features'] = is_string($row['features_json'] ?? null)
                ? (json_decode($row['features_json'], true) ?? [])
                : [];
        }
        unset($row);

        return $rows;
    }

    public function all(): array
    {
        return $this->fetchAll(
            'SELECT f.*, m.file_path AS image_path
             FROM facilities f
             LEFT JOIN media m ON m.id = f.image_id AND m.school_id = f.school_id
             WHERE f.school_id = :school_id
             ORDER BY f.sort_order ASC, f.id ASC',
            ['school_id' => $this->schoolId]
        );
    }

    public function findById(int $id): ?array
    {
        return $this->fetchOne(
            'SELECT * FROM facilities WHERE id = :id AND school_id = :school_id LIMIT 1',
            ['id' => $id, 'school_id' => $this->schoolId]
        );
    }

    public function updateHomeCard(int $id, array $data): bool
    {
        return $this->execute(
            'UPDATE facilities
             SET title = :title,
                 summary = :summary,
                 image_id = :image_id,
                 image_contain = :image_contain,
                 show_on_home = :show_on_home,
                 sort_order = :sort_order,
                 is_active = :is_active
             WHERE id = :id AND school_id = :school_id',
            [
                'title' => $data['title'],
                'summary' => $data['summary'] ?? null,
                'image_id' => $data['image_id'] ?? null,
                'image_contain' => (int) ($data['image_contain'] ?? 0),
                'show_on_home' => (int) ($data['show_on_home'] ?? 1),
                'sort_order' => (int) ($data['sort_order'] ?? 0),
                'is_active' => (int) ($data['is_active'] ?? 1),
                'id' => $id,
                'school_id' => $this->schoolId,
            ]
        );
    }

    public function allInfrastructure(): array
    {
        $rows = $this->fetchAll(
            'SELECT f.*, m.file_path AS image_path
             FROM facilities f
             LEFT JOIN media m ON m.id = f.image_id AND m.school_id = f.school_id
             WHERE f.school_id = :school_id AND f.show_on_infrastructure = 1
             ORDER BY f.infra_sort_order ASC, f.id ASC',
            ['school_id' => $this->schoolId]
        );
        foreach ($rows as &$row) {
            $row['features'] = is_string($row['features_json'] ?? null)
                ? (json_decode($row['features_json'], true) ?? [])
                : [];
        }
        unset($row);
        return $rows;
    }

    public function updateInfrastructure(int $id, array $data): bool
    {
        return $this->execute(
            'UPDATE facilities
             SET eyebrow = :eyebrow,
                 title = :title,
                 body_html = :body_html,
                 features_json = :features_json,
                 closing_note = :closing_note,
                 image_id = :image_id,
                 show_on_infrastructure = 1,
                 infra_sort_order = :infra_sort_order,
                 is_active = :is_active
             WHERE id = :id AND school_id = :school_id',
            [
                'eyebrow' => $data['eyebrow'] ?? null,
                'title' => $data['title'],
                'body_html' => $data['body_html'] ?? null,
                'features_json' => isset($data['features']) ? json_encode($data['features'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : null,
                'closing_note' => $data['closing_note'] ?? null,
                'image_id' => $data['image_id'] ?? null,
                'infra_sort_order' => (int) ($data['infra_sort_order'] ?? 0),
                'is_active' => (int) ($data['is_active'] ?? 1),
                'id' => $id,
                'school_id' => $this->schoolId,
            ]
        );
    }

    public function delete(int $id): bool
    {
        return $this->execute(
            'DELETE FROM facilities WHERE id = :id AND school_id = :school_id',
            ['id' => $id, 'school_id' => $this->schoolId]
        );
    }

    public function create(array $data): int
    {
        $this->execute(
            'INSERT INTO facilities (school_id, slug, eyebrow, title, summary, body_html, features_json, closing_note, image_id, image_contain, show_on_home, show_on_infrastructure, sort_order, infra_sort_order, is_active)
             VALUES (:school_id, :slug, :eyebrow, :title, :summary, :body_html, :features_json, :closing_note, :image_id, :image_contain, :show_on_home, :show_on_infrastructure, :sort_order, :infra_sort_order, :is_active)',
            [
                'school_id' => $this->schoolId,
                'slug' => $data['slug'],
                'eyebrow' => $data['eyebrow'] ?? null,
                'title' => $data['title'],
                'summary' => $data['summary'] ?? null,
                'body_html' => $data['body_html'] ?? null,
                'features_json' => isset($data['features']) ? json_encode($data['features'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : null,
                'closing_note' => $data['closing_note'] ?? null,
                'image_id' => $data['image_id'] ?? null,
                'image_contain' => (int) ($data['image_contain'] ?? 0),
                'show_on_home' => (int) ($data['show_on_home'] ?? 1),
                'show_on_infrastructure' => (int) ($data['show_on_infrastructure'] ?? 0),
                'sort_order' => (int) ($data['sort_order'] ?? 0),
                'infra_sort_order' => (int) ($data['infra_sort_order'] ?? 0),
                'is_active' => (int) ($data['is_active'] ?? 1),
            ]
        );

        return $this->lastInsertId();
    }
}
