<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Upload;
use App\Core\View;
use App\Repositories\ActivityLogRepository;
use App\Repositories\MediaRepository;
use App\Repositories\PageRepository;

final class PageContentController
{
    private const MANAGED_SLUGS = [
        'about',
        'academics',
        'infrastructure',
        'extracurricular',
        'privacy-policy',
        'terms-of-service',
    ];

    public function index(): void
    {
        $schoolId = Auth::schoolId();
        $pageRepo = new PageRepository($schoolId);

        $allPages = array_values(array_filter(
            $pageRepo->all(),
            static fn (array $p): bool => in_array($p['slug'], self::MANAGED_SLUGS, true)
        ));

        $activeSlug = (string) ($_GET['slug'] ?? 'about');
        if (!in_array($activeSlug, self::MANAGED_SLUGS, true)) {
            $activeSlug = 'about';
        }

        $page = $pageRepo->findBySlugForAdmin($activeSlug);
        $mediaList = (new MediaRepository($schoolId))->all();

        $editSectionId = isset($_GET['edit_card']) ? (int) $_GET['edit_card'] : 0;
        $editCard = $editSectionId > 0 ? $pageRepo->findSectionById($editSectionId) : null;

        echo View::render('admin/screens/content/pages', [
            'pageTitle' => 'Pages & Legal Content – KG Schools Admin',
            'pages' => $allPages,
            'activeSlug' => $activeSlug,
            'page' => $page,
            'mediaList' => $mediaList,
            'editCard' => $editCard,
        ], 'admin/layouts/main');
    }

    public function savePage(): void
    {
        if (!Csrf::verify($_POST['_csrf_token'] ?? null)) {
            flash('error', 'Invalid CSRF token.');
            redirect('/admin/content/pages');
        }

        $schoolId = Auth::schoolId();
        $pageRepo = new PageRepository($schoolId);
        $slug = (string) ($_POST['slug'] ?? 'about');
        $page = $pageRepo->findBySlugForAdmin($slug);

        if ($page === null) {
            flash('error', 'Page not found.');
            redirect('/admin/content/pages');
        }

        $ogImagePath = trim((string) ($_POST['og_image_path'] ?? ($page['og_image_path'] ?? '')));
        if (!empty($_FILES['og_image_file']['name']) && ($_FILES['og_image_file']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            try {
                $uploaded = Upload::storeImage($_FILES['og_image_file'], 'seo');
                (new MediaRepository($schoolId))->create([
                    'filename' => $uploaded['filename'],
                    'original_name' => $uploaded['original_name'],
                    'file_path' => $uploaded['file_path'],
                    'mime_type' => $uploaded['mime_type'],
                    'file_size' => $uploaded['file_size'],
                    'width' => $uploaded['width'],
                    'height' => $uploaded['height'],
                    'alt_text' => ($page['title'] ?? $slug) . ' social image',
                    'folder' => 'seo',
                    'uploaded_by' => Auth::id(),
                ]);
                $ogImagePath = $uploaded['file_path'];
            } catch (\Throwable $e) {
                flash('error', 'Social image upload failed: ' . $e->getMessage());
                redirect('/admin/content/pages?slug=' . urlencode($slug));
            }
        }

        $status = ($_POST['submit_action'] ?? '') === 'draft' ? 'draft' : (($_POST['status'] ?? 'published') === 'draft' ? 'draft' : 'published');
        if (($_POST['submit_action'] ?? '') === 'publish') {
            $status = 'published';
        }

        $pageRepo->updatePage((int) $page['id'], [
            'eyebrow' => trim((string) ($_POST['eyebrow'] ?? '')),
            'title' => trim((string) ($_POST['title'] ?? $page['title'])),
            'banner_description' => ($bd = trim((string) ($_POST['banner_description'] ?? ''))) !== '' ? $bd : null,
            'meta_title' => trim((string) ($_POST['meta_title'] ?? '')),
            'meta_description' => trim((string) ($_POST['meta_description'] ?? '')),
            'og_image_path' => $ogImagePath !== '' ? $ogImagePath : null,
            'status' => $status,
        ]);

        (new ActivityLogRepository($schoolId))->log(
            'page.updated',
            'page',
            (int) $page['id'],
            "Updated page '{$slug}' (status: {$status}).",
            Auth::id()
        );

        flash('success', $status === 'draft' ? 'Page saved as draft. Use Preview to inspect.' : 'Page published.');
        redirect('/admin/content/pages?slug=' . urlencode($slug));
    }

    public function saveSection(): void
    {
        if (!Csrf::verify($_POST['_csrf_token'] ?? null)) {
            flash('error', 'Invalid CSRF token.');
            redirect('/admin/content/pages');
        }

        $schoolId = Auth::schoolId();
        $pageRepo = new PageRepository($schoolId);
        $slug = (string) ($_POST['slug'] ?? 'about');
        $page = $pageRepo->findBySlugForAdmin($slug);
        if ($page === null) {
            flash('error', 'Page not found.');
            redirect('/admin/content/pages');
        }

        $sectionId = (int) ($_POST['section_id'] ?? 0);
        $existing = $sectionId > 0 ? $pageRepo->findSectionById($sectionId) : null;

        $imageId = !empty($_POST['image_id']) ? (int) $_POST['image_id'] : ($existing !== null && $existing['image_id'] !== null ? (int) $existing['image_id'] : null);
        if (!empty($_FILES['image_file']['name']) && ($_FILES['image_file']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            try {
                $uploaded = Upload::storeImage($_FILES['image_file'], 'pages');
                $imageId = (new MediaRepository($schoolId))->create([
                    'filename' => $uploaded['filename'],
                    'original_name' => $uploaded['original_name'],
                    'file_path' => $uploaded['file_path'],
                    'mime_type' => $uploaded['mime_type'],
                    'file_size' => $uploaded['file_size'],
                    'width' => $uploaded['width'],
                    'height' => $uploaded['height'],
                    'alt_text' => trim((string) ($_POST['title'] ?? 'Page image')),
                    'folder' => 'pages',
                    'uploaded_by' => Auth::id(),
                ]);
            } catch (\Throwable $e) {
                flash('error', 'Image upload failed: ' . $e->getMessage());
                redirect('/admin/content/pages?slug=' . urlencode($slug));
            }
        }

        // Build clean structured HTML from repeatable paragraphs[] and bullets[]
        $paragraphs = array_values(array_filter(
            array_map('trim', (array) ($_POST['paragraphs'] ?? [])),
            static fn (string $p): bool => $p !== ''
        ));
        $bodyParts = [];
        foreach ($paragraphs as $p) {
            $bodyParts[] = '<p>' . e($p) . '</p>';
        }

        $bulletLabels = (array) ($_POST['bullet_labels'] ?? []);
        $bulletDetails = (array) ($_POST['bullet_details'] ?? []);
        $bulletItems = [];
        foreach ($bulletLabels as $i => $lbl) {
            $lbl = trim((string) $lbl);
            $det = trim((string) ($bulletDetails[$i] ?? ''));
            if ($lbl === '' && $det === '') {
                continue;
            }
            $bulletItems[] = $lbl !== ''
                ? '<li><strong>' . e($lbl) . ':</strong> ' . e($det) . '</li>'
                : '<li>' . e($det) . '</li>';
        }
        if ($bulletItems !== []) {
            $bodyParts[] = '<ul class="feature-list">' . implode('', $bulletItems) . '</ul>';
        }

        $extra = $existing['extra'] ?? [];
        if (isset($_POST['vision_title']) || isset($_POST['vision_text'])) {
            $extra['vision_title'] = trim((string) ($_POST['vision_title'] ?? ''));
            $extra['vision_text'] = trim((string) ($_POST['vision_text'] ?? ''));
        }

        $data = [
            'page_id' => (int) $page['id'],
            'section_key' => $existing !== null ? $existing['section_key'] : ('card_' . time()),
            'section_type' => $existing !== null ? $existing['section_type'] : 'legal_card',
            'eyebrow' => ($eb = trim((string) ($_POST['eyebrow'] ?? ''))) !== '' ? $eb : null,
            'title' => ($t = trim((string) ($_POST['title'] ?? ''))) !== '' ? $t : null,
            'subtitle' => ($sub = trim((string) ($_POST['subtitle'] ?? ''))) !== '' ? $sub : null,
            'body_html' => $bodyParts !== [] ? implode('', $bodyParts) : ($existing['body_html'] ?? null),
            'image_id' => $imageId,
            'extra' => $extra !== [] ? $extra : null,
            'sort_order' => (int) ($_POST['sort_order'] ?? ($existing['sort_order'] ?? 1)),
            'is_active' => isset($_POST['is_active']) ? 1 : 0,
        ];

        if ($existing !== null) {
            $pageRepo->updateSection($sectionId, $data);
            $entityId = $sectionId;
        } else {
            $entityId = $pageRepo->addSection($data);
        }

        (new ActivityLogRepository($schoolId))->log('page.section_saved', 'page_section', $entityId, "Saved section on '{$slug}'.", Auth::id());
        flash('success', 'Section saved.');
        redirect('/admin/content/pages?slug=' . urlencode($slug));
    }

    public function deleteSection(string $id): void
    {
        if (!Csrf::verify($_POST['_csrf_token'] ?? null)) {
            flash('error', 'Invalid CSRF token.');
            redirect('/admin/content/pages');
        }

        $schoolId = Auth::schoolId();
        $slug = (string) ($_POST['slug'] ?? 'privacy-policy');
        (new PageRepository($schoolId))->deleteSection((int) $id);
        (new ActivityLogRepository($schoolId))->log('page.section_deleted', 'page_section', (int) $id, "Deleted section #{$id} on '{$slug}'.", Auth::id());
        flash('success', 'Section deleted.');
        redirect('/admin/content/pages?slug=' . urlencode($slug));
    }

    public static function extractParagraphs(?string $html): array
    {
        if (empty($html)) {
            return [''];
        }
        if (preg_match_all('/<p[^>]*>(.*?)<\/p>/is', $html, $m) && !empty($m[1])) {
            return array_map(static fn (string $s): string => html_entity_decode(strip_tags($s), ENT_QUOTES | ENT_HTML5, 'UTF-8'), $m[1]);
        }
        return [trim(html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8'))];
    }

    public static function extractBullets(?string $html): array
    {
        if (empty($html) || !preg_match_all('/<li[^>]*>(.*?)<\/li>/is', $html, $m)) {
            return [];
        }
        $out = [];
        foreach ($m[1] as $li) {
            if (preg_match('/^\s*<strong[^>]*>(.*?)<\/strong>\s*(.*)$/is', $li, $parts)) {
                $lbl = rtrim(html_entity_decode(strip_tags($parts[1]), ENT_QUOTES | ENT_HTML5, 'UTF-8'), ': ');
                $det = trim(html_entity_decode(strip_tags($parts[2]), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
                $out[] = ['label' => $lbl, 'detail' => $det];
            } else {
                $out[] = ['label' => '', 'detail' => trim(html_entity_decode(strip_tags($li), ENT_QUOTES | ENT_HTML5, 'UTF-8'))];
            }
        }
        return $out;
    }
}
