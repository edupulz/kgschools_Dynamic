<?php

declare(strict_types=1);

namespace App\Repositories;

final class PageRepository extends BaseRepository
{
    public function findBySlug(string $slug, bool $publishedOnly = true): ?array
    {
        $sql = 'SELECT * FROM pages WHERE school_id = :school_id AND slug = :slug';
        if ($publishedOnly) {
            $sql .= " AND status = 'published'";
        }
        $sql .= ' LIMIT 1';

        $page = $this->fetchOne($sql, [
            'school_id' => $this->schoolId,
            'slug' => $slug,
        ]);

        if ($page === null) {
            return null;
        }

        $sections = $this->fetchAll(
            'SELECT ps.*, m.file_path AS image_path, m.alt_text AS image_alt, m.width AS image_width, m.height AS image_height
             FROM page_sections ps
             LEFT JOIN media m ON m.id = ps.image_id AND m.school_id = ps.school_id
             WHERE ps.school_id = :school_id AND ps.page_id = :page_id AND ps.is_active = 1
             ORDER BY ps.sort_order ASC, ps.id ASC',
            ['school_id' => $this->schoolId, 'page_id' => (int) $page['id']]
        );

        $sectionMap = [];
        foreach ($sections as &$section) {
            if (is_string($section['extra_json'] ?? null)) {
                $section['extra'] = json_decode($section['extra_json'], true) ?? [];
            } else {
                $section['extra'] = [];
            }
            $sectionMap[$section['section_key']] = $section;
        }
        unset($section);

        $page['sections'] = $sections;
        $page['sections_by_key'] = $sectionMap;

        return $page;
    }

    public function findBySlugForAdmin(string $slug): ?array
    {
        $page = $this->fetchOne(
            'SELECT * FROM pages WHERE school_id = :school_id AND slug = :slug LIMIT 1',
            ['school_id' => $this->schoolId, 'slug' => $slug]
        );
        if ($page === null) {
            return null;
        }

        $sections = $this->fetchAll(
            'SELECT ps.*, m.file_path AS image_path, m.alt_text AS image_alt
             FROM page_sections ps
             LEFT JOIN media m ON m.id = ps.image_id AND m.school_id = ps.school_id
             WHERE ps.school_id = :school_id AND ps.page_id = :page_id
             ORDER BY ps.sort_order ASC, ps.id ASC',
            ['school_id' => $this->schoolId, 'page_id' => (int) $page['id']]
        );
        foreach ($sections as &$section) {
            $section['extra'] = is_string($section['extra_json'] ?? null)
                ? (json_decode($section['extra_json'], true) ?? [])
                : [];
        }
        unset($section);

        $page['sections'] = $sections;
        return $page;
    }

    public function findSectionById(int $id): ?array
    {
        $row = $this->fetchOne(
            'SELECT * FROM page_sections WHERE id = :id AND school_id = :school_id LIMIT 1',
            ['id' => $id, 'school_id' => $this->schoolId]
        );
        if ($row !== null) {
            $row['extra'] = is_string($row['extra_json'] ?? null)
                ? (json_decode($row['extra_json'], true) ?? [])
                : [];
        }
        return $row;
    }

    public function updateSection(int $id, array $data): bool
    {
        return $this->execute(
            'UPDATE page_sections
             SET background = :background,
                 eyebrow = :eyebrow,
                 title = :title,
                 subtitle = :subtitle,
                 body_html = :body_html,
                 image_id = :image_id,
                 cta_label = :cta_label,
                 cta_url = :cta_url,
                 extra_json = :extra_json,
                 sort_order = :sort_order,
                 is_active = :is_active
             WHERE id = :id AND school_id = :school_id',
            [
                'background' => ($data['background'] ?? 'white') === 'ivory' ? 'ivory' : 'white',
                'eyebrow' => $data['eyebrow'] ?? null,
                'title' => $data['title'] ?? null,
                'subtitle' => $data['subtitle'] ?? null,
                'body_html' => $data['body_html'] ?? null,
                'image_id' => $data['image_id'] ?? null,
                'cta_label' => $data['cta_label'] ?? null,
                'cta_url' => $data['cta_url'] ?? null,
                'extra_json' => isset($data['extra']) ? json_encode($data['extra'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : null,
                'sort_order' => (int) ($data['sort_order'] ?? 0),
                'is_active' => (int) ($data['is_active'] ?? 1),
                'id' => $id,
                'school_id' => $this->schoolId,
            ]
        );
    }

    public function all(): array
    {
        return $this->fetchAll(
            'SELECT * FROM pages WHERE school_id = :school_id ORDER BY sort_order ASC, id ASC',
            ['school_id' => $this->schoolId]
        );
    }

    public function createPage(array $data): int
    {
        $this->execute(
            'INSERT INTO pages (school_id, slug, title, eyebrow, banner_description, meta_title, meta_description, og_image_path, canonical_url, template, status, sort_order)
             VALUES (:school_id, :slug, :title, :eyebrow, :banner_description, :meta_title, :meta_description, :og_image_path, :canonical_url, :template, :status, :sort_order)',
            [
                'school_id' => $this->schoolId,
                'slug' => $data['slug'],
                'title' => $data['title'],
                'eyebrow' => $data['eyebrow'] ?? null,
                'banner_description' => $data['banner_description'] ?? null,
                'meta_title' => $data['meta_title'] ?? null,
                'meta_description' => $data['meta_description'] ?? null,
                'og_image_path' => $data['og_image_path'] ?? null,
                'canonical_url' => $data['canonical_url'] ?? null,
                'template' => $data['template'] ?? 'default',
                'status' => $data['status'] ?? 'published',
                'sort_order' => (int) ($data['sort_order'] ?? 0),
            ]
        );

        return $this->lastInsertId();
    }

    public function addSection(array $data): int
    {
        $this->execute(
            'INSERT INTO page_sections (school_id, page_id, section_key, section_type, background, eyebrow, title, subtitle, body_html, image_id, cta_label, cta_url, extra_json, sort_order, is_active)
             VALUES (:school_id, :page_id, :section_key, :section_type, :background, :eyebrow, :title, :subtitle, :body_html, :image_id, :cta_label, :cta_url, :extra_json, :sort_order, :is_active)',
            [
                'school_id' => $this->schoolId,
                'page_id' => (int) $data['page_id'],
                'section_key' => $data['section_key'],
                'section_type' => $data['section_type'] ?? 'content',
                'background' => ($data['background'] ?? 'white') === 'ivory' ? 'ivory' : 'white',
                'eyebrow' => $data['eyebrow'] ?? null,
                'title' => $data['title'] ?? null,
                'subtitle' => $data['subtitle'] ?? null,
                'body_html' => $data['body_html'] ?? null,
                'image_id' => $data['image_id'] ?? null,
                'cta_label' => $data['cta_label'] ?? null,
                'cta_url' => $data['cta_url'] ?? null,
                'extra_json' => isset($data['extra']) ? json_encode($data['extra'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : null,
                'sort_order' => (int) ($data['sort_order'] ?? 0),
                'is_active' => (int) ($data['is_active'] ?? 1),
            ]
        );

        return $this->lastInsertId();
    }

    public function updatePage(int $id, array $data): bool
    {
        return $this->execute(
            'UPDATE pages
             SET eyebrow = :eyebrow,
                 title = :title,
                 banner_description = :banner_description,
                 meta_title = :meta_title,
                 meta_description = :meta_description,
                 og_image_path = :og_image_path,
                 status = :status
             WHERE id = :id AND school_id = :school_id',
            [
                'eyebrow' => $data['eyebrow'] ?? null,
                'title' => $data['title'],
                'banner_description' => $data['banner_description'] ?? null,
                'meta_title' => $data['meta_title'] ?? null,
                'meta_description' => $data['meta_description'] ?? null,
                'og_image_path' => $data['og_image_path'] ?? null,
                'status' => $data['status'] ?? 'published',
                'id' => $id,
                'school_id' => $this->schoolId,
            ]
        );
    }

    public function deleteSection(int $id): bool
    {
        return $this->execute(
            'DELETE FROM page_sections WHERE id = :id AND school_id = :school_id',
            ['id' => $id, 'school_id' => $this->schoolId]
        );
    }

    public function builderPages(): array
    {
        return $this->fetchAll(
            "SELECT p.*, (SELECT COUNT(*) FROM page_sections ps WHERE ps.page_id = p.id) AS section_count
             FROM pages p
             WHERE p.school_id = :school_id AND p.is_system = 0
             ORDER BY p.created_at DESC, p.id DESC",
            ['school_id' => $this->schoolId]
        );
    }

    public function findById(int $id): ?array
    {
        $page = $this->fetchOne(
            'SELECT * FROM pages WHERE id = :id AND school_id = :school_id LIMIT 1',
            ['id' => $id, 'school_id' => $this->schoolId]
        );
        if ($page === null) {
            return null;
        }
        $sections = $this->fetchAll(
            'SELECT ps.*, m.file_path AS image_path, m.alt_text AS image_alt
             FROM page_sections ps
             LEFT JOIN media m ON m.id = ps.image_id AND m.school_id = ps.school_id
             WHERE ps.school_id = :school_id AND ps.page_id = :page_id
             ORDER BY ps.sort_order ASC, ps.id ASC',
            ['school_id' => $this->schoolId, 'page_id' => $id]
        );
        foreach ($sections as &$s) {
            $s['extra'] = is_string($s['extra_json'] ?? null) ? (json_decode($s['extra_json'], true) ?? []) : [];
        }
        unset($s);
        $page['sections'] = $sections;
        return $page;
    }

    public function slugExists(string $slug, ?int $exceptId = null): bool
    {
        $sql = 'SELECT id FROM pages WHERE school_id = :school_id AND slug = :slug';
        $params = ['school_id' => $this->schoolId, 'slug' => $slug];
        if ($exceptId !== null) {
            $sql .= ' AND id != :except_id';
            $params['except_id'] = $exceptId;
        }
        return $this->fetchOne($sql . ' LIMIT 1', $params) !== null;
    }

    public function updateBuilderPage(int $id, array $data): bool
    {
        return $this->execute(
            'UPDATE pages
             SET slug = :slug,
                 title = :title,
                 eyebrow = :eyebrow,
                 banner_description = :banner_description,
                 banner_image_path = :banner_image_path,
                 meta_title = :meta_title,
                 meta_description = :meta_description,
                 og_image_path = :og_image_path,
                 status = :status
             WHERE id = :id AND school_id = :school_id AND is_system = 0',
            [
                'slug' => $data['slug'],
                'title' => $data['title'],
                'eyebrow' => $data['eyebrow'] ?? null,
                'banner_description' => $data['banner_description'] ?? null,
                'banner_image_path' => $data['banner_image_path'] ?? null,
                'meta_title' => $data['meta_title'] ?? null,
                'meta_description' => $data['meta_description'] ?? null,
                'og_image_path' => $data['og_image_path'] ?? null,
                'status' => $data['status'] ?? 'draft',
                'id' => $id,
                'school_id' => $this->schoolId,
            ]
        );
    }

    public function deleteBuilderPage(int $id): bool
    {
        return $this->execute(
            'DELETE FROM pages WHERE id = :id AND school_id = :school_id AND is_system = 0',
            ['id' => $id, 'school_id' => $this->schoolId]
        );
    }

    public function duplicatePage(int $id, string $newTitle, string $newSlug): int
    {
        $orig = $this->findById($id);
        if ($orig === null) {
            throw new \RuntimeException('Source page not found.');
        }

        $newPageId = $this->createPage([
            'slug' => $newSlug,
            'title' => $newTitle,
            'eyebrow' => $orig['eyebrow'],
            'banner_description' => $orig['banner_description'],
            'meta_title' => $newTitle,
            'meta_description' => $orig['meta_description'],
            'og_image_path' => $orig['og_image_path'],
            'template' => 'builder',
            'status' => 'draft',
            'sort_order' => (int) $orig['sort_order'] + 1,
        ]);

        if (!empty($orig['banner_image_path'])) {
            $this->execute(
                'UPDATE pages SET banner_image_path = :bp WHERE id = :id AND school_id = :sid',
                ['bp' => $orig['banner_image_path'], 'id' => $newPageId, 'sid' => $this->schoolId]
            );
        }

        foreach ($orig['sections'] as $sec) {
            $this->addSection([
                'page_id' => $newPageId,
                'section_key' => $sec['section_key'] . '_' . time(),
                'section_type' => $sec['section_type'],
                'background' => $sec['background'] ?? 'white',
                'eyebrow' => $sec['eyebrow'],
                'title' => $sec['title'],
                'subtitle' => $sec['subtitle'],
                'body_html' => $sec['body_html'],
                'image_id' => $sec['image_id'],
                'cta_label' => $sec['cta_label'],
                'cta_url' => $sec['cta_url'],
                'extra' => $sec['extra'] ?? [],
                'sort_order' => $sec['sort_order'],
                'is_active' => $sec['is_active'],
            ]);
        }

        return $newPageId;
    }

    public function duplicateSection(int $sectionId): int
    {
        $sec = $this->findSectionById($sectionId);
        if ($sec === null) {
            throw new \RuntimeException('Section not found.');
        }

        return $this->addSection([
            'page_id' => (int) $sec['page_id'],
            'section_key' => $sec['section_type'] . '_' . time() . '_' . random_int(10, 99),
            'section_type' => $sec['section_type'],
            'background' => $sec['background'] ?? 'white',
            'eyebrow' => $sec['eyebrow'],
            'title' => ($sec['title'] ? $sec['title'] . ' (Copy)' : null),
            'subtitle' => $sec['subtitle'],
            'body_html' => $sec['body_html'],
            'image_id' => $sec['image_id'],
            'cta_label' => $sec['cta_label'],
            'cta_url' => $sec['cta_url'],
            'extra' => $sec['extra'] ?? [],
            'sort_order' => (int) $sec['sort_order'] + 1,
            'is_active' => $sec['is_active'],
        ]);
    }

    public function toggleSectionActive(int $sectionId): bool
    {
        return $this->execute(
            'UPDATE page_sections SET is_active = 1 - is_active WHERE id = :id AND school_id = :school_id',
            ['id' => $sectionId, 'school_id' => $this->schoolId]
        );
    }

    public function updateSeoFields(int $id, string $metaTitle, string $metaDescription, ?string $ogImagePath): bool
    {
        return $this->execute(
            'UPDATE pages
             SET meta_title = :meta_title,
                 meta_description = :meta_description,
                 og_image_path = :og_image_path
             WHERE id = :id AND school_id = :school_id',
            [
                'meta_title' => $metaTitle !== '' ? $metaTitle : null,
                'meta_description' => $metaDescription !== '' ? $metaDescription : null,
                'og_image_path' => ($ogImagePath !== null && $ogImagePath !== '') ? $ogImagePath : null,
                'id' => $id,
                'school_id' => $this->schoolId,
            ]
        );
    }

    public function countPublished(): int
    {
        $row = $this->fetchOne(
            "SELECT COUNT(*) AS cnt FROM pages WHERE school_id = :school_id AND status = 'published'",
            ['school_id' => $this->schoolId]
        );
        return (int) ($row['cnt'] ?? 0);
    }
}
