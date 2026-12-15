<?php

declare(strict_types=1);

namespace App\Repositories;

final class DownloadRepository extends BaseRepository
{
    public function findBySlug(string $slug): ?array
    {
        return $this->fetchOne(
            'SELECT d.*,
                    fm.file_path AS media_file_path,
                    pm.file_path AS preview_image_path,
                    pm.alt_text AS preview_image_alt,
                    pm.width AS preview_image_width,
                    pm.height AS preview_image_height
             FROM downloads d
             LEFT JOIN media fm ON fm.id = d.media_id AND fm.school_id = d.school_id
             LEFT JOIN media pm ON pm.id = d.preview_image_id AND pm.school_id = d.school_id
             WHERE d.school_id = :school_id AND d.slug = :slug AND d.is_active = 1
             LIMIT 1',
            ['school_id' => $this->schoolId, 'slug' => $slug]
        );
    }

    public function all(): array
    {
        return $this->fetchAll(
            'SELECT d.*, fm.original_name AS media_name, fm.file_path AS media_file_path
             FROM downloads d
             LEFT JOIN media fm ON fm.id = d.media_id AND fm.school_id = d.school_id
             WHERE d.school_id = :school_id
             ORDER BY d.sort_order ASC, d.id DESC',
            ['school_id' => $this->schoolId]
        );
    }

    public function activeList(): array
    {
        return $this->fetchAll(
            'SELECT d.*, fm.file_path AS media_file_path, pm.file_path AS preview_image_path, pm.alt_text AS preview_image_alt
             FROM downloads d
             LEFT JOIN media fm ON fm.id = d.media_id AND fm.school_id = d.school_id
             LEFT JOIN media pm ON pm.id = d.preview_image_id AND pm.school_id = d.school_id
             WHERE d.school_id = :school_id AND d.is_active = 1
             ORDER BY d.sort_order ASC, d.id DESC',
            ['school_id' => $this->schoolId]
        );
    }

    public function findById(int $id): ?array
    {
        return $this->fetchOne(
            'SELECT * FROM downloads WHERE id = :id AND school_id = :school_id LIMIT 1',
            ['id' => $id, 'school_id' => $this->schoolId]
        );
    }

    public function create(array $data): int
    {
        $this->execute(
            'INSERT INTO downloads (school_id, slug, eyebrow, title, category, description, file_url, media_id, preview_image_id, cta_label, is_active, sort_order)
             VALUES (:school_id, :slug, :eyebrow, :title, :category, :description, :file_url, :media_id, :preview_image_id, :cta_label, :is_active, :sort_order)',
            [
                'school_id' => $this->schoolId,
                'slug' => $data['slug'],
                'eyebrow' => $data['eyebrow'] ?? null,
                'title' => $data['title'],
                'category' => $data['category'] ?? 'General',
                'description' => $data['description'] ?? null,
                'file_url' => $data['file_url'] ?? null,
                'media_id' => $data['media_id'] ?? null,
                'preview_image_id' => $data['preview_image_id'] ?? null,
                'cta_label' => $data['cta_label'] ?? null,
                'is_active' => (int) ($data['is_active'] ?? 1),
                'sort_order' => (int) ($data['sort_order'] ?? 0),
            ]
        );

        return $this->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        return $this->execute(
            'UPDATE downloads
             SET slug = :slug,
                 eyebrow = :eyebrow,
                 title = :title,
                 category = :category,
                 description = :description,
                 file_url = :file_url,
                 media_id = :media_id,
                 preview_image_id = :preview_image_id,
                 cta_label = :cta_label,
                 is_active = :is_active,
                 sort_order = :sort_order
             WHERE id = :id AND school_id = :school_id',
            [
                'slug' => $data['slug'],
                'eyebrow' => $data['eyebrow'] ?? null,
                'title' => $data['title'],
                'category' => $data['category'] ?? 'General',
                'description' => $data['description'] ?? null,
                'file_url' => $data['file_url'] ?? null,
                'media_id' => $data['media_id'] ?? null,
                'preview_image_id' => $data['preview_image_id'] ?? null,
                'cta_label' => $data['cta_label'] ?? null,
                'is_active' => (int) ($data['is_active'] ?? 1),
                'sort_order' => (int) ($data['sort_order'] ?? 0),
                'id' => $id,
                'school_id' => $this->schoolId,
            ]
        );
    }

    public function toggleActive(int $id): bool
    {
        return $this->execute(
            'UPDATE downloads SET is_active = 1 - is_active WHERE id = :id AND school_id = :school_id',
            ['id' => $id, 'school_id' => $this->schoolId]
        );
    }

    public function delete(int $id): bool
    {
        return $this->execute(
            'DELETE FROM downloads WHERE id = :id AND school_id = :school_id',
            ['id' => $id, 'school_id' => $this->schoolId]
        );
    }

    public function updateUrlBySlug(string $slug, string $fileUrl): bool
    {
        return $this->execute(
            'UPDATE downloads SET file_url = :file_url WHERE school_id = :school_id AND slug = :slug',
            [
                'file_url' => $fileUrl,
                'school_id' => $this->schoolId,
                'slug' => $slug,
            ]
        );
    }
}
