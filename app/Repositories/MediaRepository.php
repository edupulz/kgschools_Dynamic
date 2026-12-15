<?php

declare(strict_types=1);

namespace App\Repositories;

final class MediaRepository extends BaseRepository
{
    public function all(?string $folder = null): array
    {
        $sql = 'SELECT * FROM media WHERE school_id = :school_id';
        $params = ['school_id' => $this->schoolId];

        if ($folder !== null && $folder !== '') {
            $sql .= ' AND folder = :folder';
            $params['folder'] = $folder;
        }

        $sql .= ' ORDER BY id DESC';
        return $this->fetchAll($sql, $params);
    }

    public function images(): array
    {
        return $this->fetchAll(
            "SELECT * FROM media WHERE school_id = :school_id AND mime_type LIKE 'image/%' ORDER BY id DESC",
            ['school_id' => $this->schoolId]
        );
    }

    public function documents(): array
    {
        return $this->fetchAll(
            "SELECT * FROM media WHERE school_id = :school_id AND mime_type = 'application/pdf' ORDER BY id DESC",
            ['school_id' => $this->schoolId]
        );
    }

    public function search(string $query = '', string $type = 'all', string $folder = ''): array
    {
        $sql = 'SELECT * FROM media WHERE school_id = :school_id';
        $params = ['school_id' => $this->schoolId];

        if ($type === 'images') {
            $sql .= " AND mime_type LIKE 'image/%'";
        } elseif ($type === 'pdfs') {
            $sql .= " AND mime_type = 'application/pdf'";
        }

        if ($folder !== '') {
            $sql .= ' AND folder = :folder';
            $params['folder'] = $folder;
        }

        if ($query !== '') {
            $sql .= ' AND (filename LIKE :q1 OR original_name LIKE :q2 OR alt_text LIKE :q3)';
            $like = '%' . $query . '%';
            $params['q1'] = $like;
            $params['q2'] = $like;
            $params['q3'] = $like;
        }

        $sql .= ' ORDER BY id DESC';
        return $this->fetchAll($sql, $params);
    }

    public function folders(): array
    {
        $rows = $this->fetchAll(
            'SELECT DISTINCT folder FROM media WHERE school_id = :school_id AND folder IS NOT NULL AND folder != "" ORDER BY folder ASC',
            ['school_id' => $this->schoolId]
        );
        return array_column($rows, 'folder');
    }

    public function updateItem(int $id, array $data): bool
    {
        return $this->execute(
            'UPDATE media
             SET filename = :filename,
                 original_name = :original_name,
                 file_path = :file_path,
                 mime_type = :mime_type,
                 file_size = :file_size,
                 width = :width,
                 height = :height,
                 alt_text = :alt_text,
                 folder = :folder
             WHERE id = :id AND school_id = :school_id',
            [
                'filename' => $data['filename'],
                'original_name' => $data['original_name'],
                'file_path' => $data['file_path'],
                'mime_type' => $data['mime_type'],
                'file_size' => (int) ($data['file_size'] ?? 0),
                'width' => $data['width'] ?? null,
                'height' => $data['height'] ?? null,
                'alt_text' => $data['alt_text'] ?? null,
                'folder' => $data['folder'] ?? 'images',
                'id' => $id,
                'school_id' => $this->schoolId,
            ]
        );
    }

    /**
     * Find human-readable references to a media item across content tables.
     *
     * @return list<string>
     */
    public function findUsages(int $id): array
    {
        $media = $this->findById($id);
        if ($media === null) {
            return [];
        }

        $usages = [];

        $secRows = $this->fetchAll(
            'SELECT p.title, ps.section_key FROM page_sections ps INNER JOIN pages p ON p.id = ps.page_id WHERE ps.school_id = :school_id AND ps.image_id = :mid',
            ['school_id' => $this->schoolId, 'mid' => $id]
        );
        foreach ($secRows as $r) {
            $usages[] = 'Page Section: ' . $r['title'] . ' (' . $r['section_key'] . ')';
        }

        $lvlRows = $this->fetchAll(
            'SELECT name FROM academic_levels WHERE school_id = :school_id AND image_id = :mid',
            ['school_id' => $this->schoolId, 'mid' => $id]
        );
        foreach ($lvlRows as $r) {
            $usages[] = 'Academic Level: ' . $r['name'];
        }

        $facRows = $this->fetchAll(
            'SELECT title FROM facilities WHERE school_id = :school_id AND image_id = :mid',
            ['school_id' => $this->schoolId, 'mid' => $id]
        );
        foreach ($facRows as $r) {
            $usages[] = 'Facility: ' . $r['title'];
        }

        $actRows = $this->fetchAll(
            'SELECT title FROM activities WHERE school_id = :school_id AND image_id = :mid',
            ['school_id' => $this->schoolId, 'mid' => $id]
        );
        foreach ($actRows as $r) {
            $usages[] = 'Activity: ' . $r['title'];
        }

        $ldrRows = $this->fetchAll(
            'SELECT name FROM leaders WHERE school_id = :school_id AND photo_id = :mid',
            ['school_id' => $this->schoolId, 'mid' => $id]
        );
        foreach ($ldrRows as $r) {
            $usages[] = 'Leadership: ' . $r['name'];
        }

        $galRows = $this->fetchAll(
            'SELECT g.title, gi.caption FROM gallery_items gi INNER JOIN galleries g ON g.id = gi.gallery_id WHERE gi.school_id = :school_id AND gi.media_id = :mid',
            ['school_id' => $this->schoolId, 'mid' => $id]
        );
        foreach ($galRows as $r) {
            $usages[] = 'Gallery "' . $r['title'] . '": ' . $r['caption'];
        }

        $dlRows = $this->fetchAll(
            'SELECT title FROM downloads WHERE school_id = :school_id AND (media_id = :mid1 OR preview_image_id = :mid2)',
            ['school_id' => $this->schoolId, 'mid1' => $id, 'mid2' => $id]
        );
        foreach ($dlRows as $r) {
            $usages[] = 'Download: ' . $r['title'];
        }

        $filePath = (string) ($media['file_path'] ?? '');
        if ($filePath !== '') {
            $pagePaths = $this->fetchAll(
                'SELECT title FROM pages WHERE school_id = :school_id AND (banner_image_path = :p1 OR og_image_path = :p2)',
                ['school_id' => $this->schoolId, 'p1' => $filePath, 'p2' => $filePath]
            );
            foreach ($pagePaths as $r) {
                $usages[] = 'Page Banner/SEO Image: ' . $r['title'];
            }

            $setRows = $this->fetchAll(
                'SELECT setting_key FROM settings WHERE school_id = :school_id AND setting_value = :p',
                ['school_id' => $this->schoolId, 'p' => $filePath]
            );
            foreach ($setRows as $r) {
                $usages[] = 'School Setting: ' . $r['setting_key'];
            }
        }

        return $usages;
    }

    public function delete(int $id): bool
    {
        return $this->execute(
            'DELETE FROM media WHERE id = :id AND school_id = :school_id',
            ['id' => $id, 'school_id' => $this->schoolId]
        );
    }

    public function findById(int $id): ?array
    {
        return $this->fetchOne(
            'SELECT * FROM media WHERE id = :id AND school_id = :school_id LIMIT 1',
            ['id' => $id, 'school_id' => $this->schoolId]
        );
    }

    public function findByFilename(string $filename): ?array
    {
        return $this->fetchOne(
            'SELECT * FROM media WHERE filename = :filename AND school_id = :school_id LIMIT 1',
            ['filename' => $filename, 'school_id' => $this->schoolId]
        );
    }

    public function create(array $data): int
    {
        $this->execute(
            'INSERT INTO media (school_id, filename, original_name, file_path, mime_type, file_size, width, height, alt_text, folder, uploaded_by)
             VALUES (:school_id, :filename, :original_name, :file_path, :mime_type, :file_size, :width, :height, :alt_text, :folder, :uploaded_by)',
            [
                'school_id' => $this->schoolId,
                'filename' => $data['filename'],
                'original_name' => $data['original_name'],
                'file_path' => $data['file_path'],
                'mime_type' => $data['mime_type'],
                'file_size' => (int) ($data['file_size'] ?? 0),
                'width' => $data['width'] ?? null,
                'height' => $data['height'] ?? null,
                'alt_text' => $data['alt_text'] ?? null,
                'folder' => $data['folder'] ?? 'images',
                'uploaded_by' => $data['uploaded_by'] ?? null,
            ]
        );

        return $this->lastInsertId();
    }
}
