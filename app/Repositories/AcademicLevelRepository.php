<?php

declare(strict_types=1);

namespace App\Repositories;

final class AcademicLevelRepository extends BaseRepository
{
    public function active(bool $includeDrafts = false): array
    {
        $sql = 'SELECT al.*, m.file_path AS image_path, m.alt_text AS image_alt
                FROM academic_levels al
                LEFT JOIN media m ON m.id = al.image_id AND m.school_id = al.school_id
                WHERE al.school_id = :school_id AND al.is_active = 1';
        if (!$includeDrafts) {
            $sql .= " AND al.status = 'published'";
        }
        $sql .= ' ORDER BY al.sort_order ASC, al.id ASC';

        return $this->fetchAll($sql, ['school_id' => $this->schoolId]);
    }

    public function allForAdmin(): array
    {
        return $this->fetchAll(
            'SELECT al.*, m.file_path AS image_path
             FROM academic_levels al
             LEFT JOIN media m ON m.id = al.image_id AND m.school_id = al.school_id
             WHERE al.school_id = :school_id
             ORDER BY al.sort_order ASC, al.id ASC',
            ['school_id' => $this->schoolId]
        );
    }

    public function findBySlug(string $slug, bool $includeDrafts = false): ?array
    {
        $sql = 'SELECT al.*, m.file_path AS image_path, m.alt_text AS image_alt
                FROM academic_levels al
                LEFT JOIN media m ON m.id = al.image_id AND m.school_id = al.school_id
                WHERE al.school_id = :school_id AND al.slug = :slug AND al.is_active = 1';
        if (!$includeDrafts) {
            $sql .= " AND al.status = 'published'";
        }
        $sql .= ' LIMIT 1';

        $row = $this->fetchOne($sql, ['school_id' => $this->schoolId, 'slug' => $slug]);

        if ($row !== null) {
            $row['sections'] = is_string($row['sections_json'] ?? null)
                ? (json_decode($row['sections_json'], true) ?? [])
                : [];
        }

        return $row;
    }

    public function findById(int $id): ?array
    {
        $row = $this->fetchOne(
            'SELECT al.*, m.file_path AS image_path
             FROM academic_levels al
             LEFT JOIN media m ON m.id = al.image_id AND m.school_id = al.school_id
             WHERE al.id = :id AND al.school_id = :school_id LIMIT 1',
            ['id' => $id, 'school_id' => $this->schoolId]
        );

        if ($row !== null) {
            $row['sections'] = is_string($row['sections_json'] ?? null)
                ? (json_decode($row['sections_json'], true) ?? [])
                : [];
        }

        return $row;
    }

    public function update(int $id, array $data): bool
    {
        return $this->execute(
            'UPDATE academic_levels
             SET stage_label = :stage_label,
                 short_name = :short_name,
                 classes_label = :classes_label,
                 card_title = :card_title,
                 card_summary = :card_summary,
                 journey_status = :journey_status,
                 banner_eyebrow = :banner_eyebrow,
                 banner_title = :banner_title,
                 banner_description = :banner_description,
                 intro_eyebrow = :intro_eyebrow,
                 intro_title = :intro_title,
                 intro_html = :intro_html,
                 image_id = :image_id,
                 meta_title = :meta_title,
                 meta_description = :meta_description,
                 og_image_path = :og_image_path,
                 status = :status,
                 sections_json = :sections_json,
                 sort_order = :sort_order,
                 is_active = :is_active
             WHERE id = :id AND school_id = :school_id',
            [
                'stage_label' => $data['stage_label'],
                'short_name' => $data['short_name'],
                'classes_label' => $data['classes_label'],
                'card_title' => $data['card_title'],
                'card_summary' => $data['card_summary'],
                'journey_status' => $data['journey_status'] ?? null,
                'banner_eyebrow' => $data['banner_eyebrow'],
                'banner_title' => $data['banner_title'],
                'banner_description' => $data['banner_description'],
                'intro_eyebrow' => $data['intro_eyebrow'],
                'intro_title' => $data['intro_title'],
                'intro_html' => $data['intro_html'],
                'image_id' => $data['image_id'] ?? null,
                'meta_title' => $data['meta_title'] ?? null,
                'meta_description' => $data['meta_description'] ?? null,
                'og_image_path' => $data['og_image_path'] ?? null,
                'status' => $data['status'] ?? 'published',
                'sections_json' => isset($data['sections']) ? json_encode($data['sections'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : null,
                'sort_order' => (int) ($data['sort_order'] ?? 0),
                'is_active' => (int) ($data['is_active'] ?? 1),
                'id' => $id,
                'school_id' => $this->schoolId,
            ]
        );
    }

    public function create(array $data): int
    {
        $this->execute(
            'INSERT INTO academic_levels (school_id, slug, stage_label, name, short_name, classes_label, card_title, card_summary, journey_status, banner_eyebrow, banner_title, banner_description, intro_eyebrow, intro_title, intro_html, image_id, meta_title, meta_description, sections_json, sort_order, is_active)
             VALUES (:school_id, :slug, :stage_label, :name, :short_name, :classes_label, :card_title, :card_summary, :journey_status, :banner_eyebrow, :banner_title, :banner_description, :intro_eyebrow, :intro_title, :intro_html, :image_id, :meta_title, :meta_description, :sections_json, :sort_order, :is_active)',
            [
                'school_id' => $this->schoolId,
                'slug' => $data['slug'],
                'stage_label' => $data['stage_label'],
                'name' => $data['name'],
                'short_name' => $data['short_name'],
                'classes_label' => $data['classes_label'],
                'card_title' => $data['card_title'],
                'card_summary' => $data['card_summary'],
                'journey_status' => $data['journey_status'] ?? null,
                'banner_eyebrow' => $data['banner_eyebrow'],
                'banner_title' => $data['banner_title'],
                'banner_description' => $data['banner_description'],
                'intro_eyebrow' => $data['intro_eyebrow'],
                'intro_title' => $data['intro_title'],
                'intro_html' => $data['intro_html'],
                'image_id' => $data['image_id'] ?? null,
                'meta_title' => $data['meta_title'] ?? null,
                'meta_description' => $data['meta_description'] ?? null,
                'sections_json' => isset($data['sections']) ? json_encode($data['sections'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : null,
                'sort_order' => (int) ($data['sort_order'] ?? 0),
                'is_active' => (int) ($data['is_active'] ?? 1),
            ]
        );

        return $this->lastInsertId();
    }
}
