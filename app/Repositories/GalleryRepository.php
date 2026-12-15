<?php

declare(strict_types=1);

namespace App\Repositories;

final class GalleryRepository extends BaseRepository
{
    public function findWithItemsBySlug(string $slug): ?array
    {
        $gallery = $this->fetchOne(
            'SELECT * FROM galleries WHERE school_id = :school_id AND slug = :slug AND is_active = 1 LIMIT 1',
            ['school_id' => $this->schoolId, 'slug' => $slug]
        );

        if ($gallery === null) {
            return null;
        }

        $gallery['items'] = $this->fetchAll(
            'SELECT gi.*, m.file_path, m.alt_text, m.width, m.height
             FROM gallery_items gi
             INNER JOIN media m ON m.id = gi.media_id AND m.school_id = gi.school_id
             WHERE gi.school_id = :school_id AND gi.gallery_id = :gallery_id AND gi.is_active = 1
             ORDER BY gi.sort_order ASC, gi.id ASC',
            ['school_id' => $this->schoolId, 'gallery_id' => (int) $gallery['id']]
        );

        return $gallery;
    }

    public function createGallery(array $data): int
    {
        $this->execute(
            'INSERT INTO galleries (school_id, slug, title, eyebrow, description, is_active)
             VALUES (:school_id, :slug, :title, :eyebrow, :description, :is_active)',
            [
                'school_id' => $this->schoolId,
                'slug' => $data['slug'],
                'title' => $data['title'],
                'eyebrow' => $data['eyebrow'] ?? null,
                'description' => $data['description'] ?? null,
                'is_active' => (int) ($data['is_active'] ?? 1),
            ]
        );

        return $this->lastInsertId();
    }

    public function addItem(array $data): int
    {
        $this->execute(
            'INSERT INTO gallery_items (school_id, gallery_id, media_id, caption, lightbox_alt, sort_order, is_active)
             VALUES (:school_id, :gallery_id, :media_id, :caption, :lightbox_alt, :sort_order, :is_active)',
            [
                'school_id' => $this->schoolId,
                'gallery_id' => (int) $data['gallery_id'],
                'media_id' => (int) $data['media_id'],
                'caption' => $data['caption'],
                'lightbox_alt' => $data['lightbox_alt'] ?? null,
                'sort_order' => (int) ($data['sort_order'] ?? 0),
                'is_active' => (int) ($data['is_active'] ?? 1),
            ]
        );

        return $this->lastInsertId();
    }

    public function allItemsByGalleryId(int $galleryId): array
    {
        return $this->fetchAll(
            'SELECT gi.*, m.file_path, m.alt_text
             FROM gallery_items gi
             INNER JOIN media m ON m.id = gi.media_id AND m.school_id = gi.school_id
             WHERE gi.school_id = :school_id AND gi.gallery_id = :gallery_id
             ORDER BY gi.sort_order ASC, gi.id ASC',
            ['school_id' => $this->schoolId, 'gallery_id' => $galleryId]
        );
    }

    public function findItemById(int $id): ?array
    {
        return $this->fetchOne(
            'SELECT * FROM gallery_items WHERE id = :id AND school_id = :school_id LIMIT 1',
            ['id' => $id, 'school_id' => $this->schoolId]
        );
    }

    public function updateItem(int $id, array $data): bool
    {
        return $this->execute(
            'UPDATE gallery_items
             SET media_id = :media_id,
                 caption = :caption,
                 lightbox_alt = :lightbox_alt,
                 sort_order = :sort_order,
                 is_active = :is_active
             WHERE id = :id AND school_id = :school_id',
            [
                'media_id' => (int) $data['media_id'],
                'caption' => $data['caption'],
                'lightbox_alt' => $data['lightbox_alt'] ?? null,
                'sort_order' => (int) ($data['sort_order'] ?? 0),
                'is_active' => (int) ($data['is_active'] ?? 1),
                'id' => $id,
                'school_id' => $this->schoolId,
            ]
        );
    }

    public function deleteItem(int $id): bool
    {
        return $this->execute(
            'DELETE FROM gallery_items WHERE id = :id AND school_id = :school_id',
            ['id' => $id, 'school_id' => $this->schoolId]
        );
    }

    public function allGalleries(): array
    {
        return $this->fetchAll(
            'SELECT g.*, (SELECT COUNT(*) FROM gallery_items gi WHERE gi.gallery_id = g.id AND gi.school_id = g.school_id) AS item_count
             FROM galleries g
             WHERE g.school_id = :school_id
             ORDER BY g.id ASC',
            ['school_id' => $this->schoolId]
        );
    }

    public function findById(int $id): ?array
    {
        return $this->fetchOne(
            'SELECT * FROM galleries WHERE id = :id AND school_id = :school_id LIMIT 1',
            ['id' => $id, 'school_id' => $this->schoolId]
        );
    }

    public function updateGallery(int $id, array $data): bool
    {
        return $this->execute(
            'UPDATE galleries
             SET slug = :slug,
                 title = :title,
                 eyebrow = :eyebrow,
                 description = :description,
                 is_active = :is_active
             WHERE id = :id AND school_id = :school_id',
            [
                'slug' => $data['slug'],
                'title' => $data['title'],
                'eyebrow' => $data['eyebrow'] ?? null,
                'description' => $data['description'] ?? null,
                'is_active' => (int) ($data['is_active'] ?? 1),
                'id' => $id,
                'school_id' => $this->schoolId,
            ]
        );
    }

    public function deleteGallery(int $id): bool
    {
        return $this->execute(
            'DELETE FROM galleries WHERE id = :id AND school_id = :school_id',
            ['id' => $id, 'school_id' => $this->schoolId]
        );
    }

    public function countActiveItems(): int
    {
        $row = $this->fetchOne(
            'SELECT COUNT(*) AS cnt FROM gallery_items WHERE school_id = :school_id AND is_active = 1',
            ['school_id' => $this->schoolId]
        );
        return (int) ($row['cnt'] ?? 0);
    }
}
