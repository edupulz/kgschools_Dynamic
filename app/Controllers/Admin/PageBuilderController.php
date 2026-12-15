<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Upload;
use App\Core\View;
use App\Repositories\ActivityLogRepository;
use App\Repositories\MediaRepository;
use App\Repositories\MenuRepository;
use App\Repositories\PageRepository;

final class PageBuilderController
{
    public const RESERVED_SLUGS = [
        'admin',
        'login',
        'logout',
        'forgot-password',
        'reset-password',
        'home',
        'about',
        'academics',
        'infrastructure',
        'extracurricular',
        'admission',
        'join-the-team',
        'privacy-policy',
        'terms-of-service',
        'assets',
        'images',
        'css',
        'js',
        'uploads',
        'api',
        'sitemap.xml',
        'robots.txt',
        'index.php',
        '404',
    ];

    public const SECTION_TYPES = [
        'page_banner' => 'Page Banner',
        'text' => 'Text Block',
        'image_text' => 'Image with Text (Left / Right)',
        'card_grid' => 'Card Grid (3-Column)',
        'feature_list' => 'Feature List (Bullets)',
        'gallery' => 'Gallery (with Lightbox)',
        'leader_cards' => 'Leader Cards',
        'downloads' => 'Downloads / Prospectus Card',
        'cta_band' => 'Call-to-Action Band',
        'enquiry_button' => 'Enquiry Button',
    ];

    public function index(): void
    {
        $schoolId = Auth::schoolId();
        $pageRepo = new PageRepository($schoolId);
        $menuRepo = new MenuRepository($schoolId);

        echo View::render('admin/screens/builder/index', [
            'pageTitle' => 'Page Builder – KG Schools Admin',
            'pages' => $pageRepo->builderPages(),
            'headerParents' => $menuRepo->topLevelByLocation('header'),
        ], 'admin/layouts/main');
    }

    public function create(): void
    {
        if (!Csrf::verify($_POST['_csrf_token'] ?? null)) {
            flash('error', 'Invalid CSRF token.');
            redirect('/admin/content/builder');
        }

        $schoolId = Auth::schoolId();
        $pageRepo = new PageRepository($schoolId);

        $title = trim((string) ($_POST['title'] ?? ''));
        $rawSlug = trim((string) ($_POST['slug'] ?? ''));
        $slug = $this->normalizeSlug($rawSlug !== '' ? $rawSlug : $title);

        if ($title === '' || $slug === '') {
            flash('error', 'Page title and slug are required.');
            redirect('/admin/content/builder');
        }

        if ($this->isReservedSlug($slug)) {
            flash('error', "The slug '{$slug}' is reserved and cannot be used.");
            redirect('/admin/content/builder');
        }

        if ($pageRepo->slugExists($slug)) {
            flash('error', "A page with slug '{$slug}' already exists.");
            redirect('/admin/content/builder');
        }

        $pageId = $pageRepo->createPage([
            'slug' => $slug,
            'title' => $title,
            'eyebrow' => ($eb = trim((string) ($_POST['eyebrow'] ?? ''))) !== '' ? $eb : strtoupper($title),
            'banner_description' => ($bd = trim((string) ($_POST['banner_description'] ?? ''))) !== '' ? $bd : null,
            'meta_title' => $title . ' – KG Schools',
            'meta_description' => $bd !== '' ? $bd : $title,
            'template' => 'builder',
            'status' => ($_POST['status'] ?? 'draft') === 'published' ? 'published' : 'draft',
            'sort_order' => 10,
        ]);

        // Optional: add to header/dropdown or footer menu
        $menuTarget = (string) ($_POST['menu_placement'] ?? 'none');
        if ($menuTarget !== 'none') {
            $menuRepo = new MenuRepository($schoolId);
            if ($menuTarget === 'header') {
                $menuRepo->create([
                    'location' => 'header',
                    'label' => $title,
                    'url' => '/' . $slug,
                    'sort_order' => 10,
                    'is_active' => 1,
                ]);
            } elseif ($menuTarget === 'footer') {
                $menuRepo->create([
                    'location' => 'footer',
                    'label' => $title,
                    'url' => '/' . $slug,
                    'sort_order' => 10,
                    'is_active' => 1,
                ]);
            } elseif (str_starts_with($menuTarget, 'parent:')) {
                $parentId = (int) substr($menuTarget, 7);
                if ($parentId > 0) {
                    $menuRepo->create([
                        'location' => 'header',
                        'parent_id' => $parentId,
                        'label' => $title,
                        'url' => '/' . $slug,
                        'sort_order' => 10,
                        'is_active' => 1,
                    ]);
                }
            }
        }

        (new ActivityLogRepository($schoolId))->log('builder.page_created', 'page', $pageId, "Created custom page '/{$slug}'.", Auth::id());
        flash('success', "Page '{$title}' created. Add sections below.");
        redirect('/admin/content/builder/' . $pageId);
    }

    public function duplicate(string $id): void
    {
        if (!Csrf::verify($_POST['_csrf_token'] ?? null)) {
            flash('error', 'Invalid CSRF token.');
            redirect('/admin/content/builder');
        }

        $schoolId = Auth::schoolId();
        $pageRepo = new PageRepository($schoolId);
        $orig = $pageRepo->findById((int) $id);

        if ($orig === null || (int) $orig['is_system'] === 1) {
            flash('error', 'Page not found.');
            redirect('/admin/content/builder');
        }

        $baseSlug = $orig['slug'] . '-copy';
        $newSlug = $baseSlug;
        $n = 2;
        while ($pageRepo->slugExists($newSlug) || $this->isReservedSlug($newSlug)) {
            $newSlug = $baseSlug . '-' . $n;
            $n++;
        }

        $newId = $pageRepo->duplicatePage((int) $id, $orig['title'] . ' (Copy)', $newSlug);
        (new ActivityLogRepository($schoolId))->log('builder.page_duplicated', 'page', $newId, "Duplicated page '/{$orig['slug']}' to '/{$newSlug}'.", Auth::id());
        flash('success', 'Page duplicated as draft.');
        redirect('/admin/content/builder/' . $newId);
    }

    public function delete(string $id): void
    {
        if (!Csrf::verify($_POST['_csrf_token'] ?? null)) {
            flash('error', 'Invalid CSRF token.');
            redirect('/admin/content/builder');
        }

        $schoolId = Auth::schoolId();
        $pageRepo = new PageRepository($schoolId);
        $page = $pageRepo->findById((int) $id);
        if ($page !== null && (int) $page['is_system'] === 0) {
            $pageRepo->deleteBuilderPage((int) $id);
            (new ActivityLogRepository($schoolId))->log('builder.page_deleted', 'page', (int) $id, "Deleted custom page '/{$page['slug']}'.", Auth::id());
            flash('success', 'Page deleted.');
        }

        redirect('/admin/content/builder');
    }

    public function edit(string $id): void
    {
        $schoolId = Auth::schoolId();
        $pageRepo = new PageRepository($schoolId);
        $page = $pageRepo->findById((int) $id);

        if ($page === null || (int) $page['is_system'] === 1) {
            http_response_code(404);
            echo 'Custom page not found';
            return;
        }

        $editSecId = isset($_GET['section']) ? (int) $_GET['section'] : 0;
        $editSection = $editSecId > 0 ? $pageRepo->findSectionById($editSecId) : null;
        if ($editSection !== null && (int) $editSection['page_id'] !== (int) $page['id']) {
            $editSection = null;
        }

        echo View::render('admin/screens/builder/edit', [
            'pageTitle' => 'Edit Page: ' . $page['title'] . ' – KG Schools Admin',
            'page' => $page,
            'sectionTypes' => self::SECTION_TYPES,
            'editSection' => $editSection,
            'mediaList' => (new MediaRepository($schoolId))->all(),
            'headerParents' => (new MenuRepository($schoolId))->topLevelByLocation('header'),
        ], 'admin/layouts/main');
    }

    public function saveSettings(string $id): void
    {
        if (!Csrf::verify($_POST['_csrf_token'] ?? null)) {
            flash('error', 'Invalid CSRF token.');
            redirect('/admin/content/builder/' . (int) $id);
        }

        $schoolId = Auth::schoolId();
        $pageRepo = new PageRepository($schoolId);
        $pageId = (int) $id;
        $page = $pageRepo->findById($pageId);

        if ($page === null || (int) $page['is_system'] === 1) {
            flash('error', 'Page not found.');
            redirect('/admin/content/builder');
        }

        $title = trim((string) ($_POST['title'] ?? $page['title']));
        $slug = $this->normalizeSlug(trim((string) ($_POST['slug'] ?? $page['slug'])));

        if ($title === '' || $slug === '' || $this->isReservedSlug($slug)) {
            flash('error', 'Title and non-reserved slug are required.');
            redirect('/admin/content/builder/' . $pageId);
        }

        if ($pageRepo->slugExists($slug, $pageId)) {
            flash('error', "Another page already uses slug '{$slug}'.");
            redirect('/admin/content/builder/' . $pageId);
        }

        $bannerImagePath = trim((string) ($_POST['banner_image_path'] ?? ($page['banner_image_path'] ?? '')));
        if (!empty($_FILES['banner_image_file']['name']) && ($_FILES['banner_image_file']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            try {
                $uploaded = Upload::storeImage($_FILES['banner_image_file'], 'pages');
                (new MediaRepository($schoolId))->create([
                    'filename' => $uploaded['filename'],
                    'original_name' => $uploaded['original_name'],
                    'file_path' => $uploaded['file_path'],
                    'mime_type' => $uploaded['mime_type'],
                    'file_size' => $uploaded['file_size'],
                    'width' => $uploaded['width'],
                    'height' => $uploaded['height'],
                    'alt_text' => $title . ' banner',
                    'folder' => 'pages',
                    'uploaded_by' => Auth::id(),
                ]);
                $bannerImagePath = $uploaded['file_path'];
            } catch (\Throwable $e) {
                flash('error', 'Banner image upload failed: ' . $e->getMessage());
                redirect('/admin/content/builder/' . $pageId);
            }
        }

        $ogImagePath = trim((string) ($_POST['og_image_path'] ?? ($page['og_image_path'] ?? '')));
        if (!empty($_FILES['og_image_file']['name']) && ($_FILES['og_image_file']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            try {
                $uploaded = Upload::storeImage($_FILES['og_image_file'], 'seo');
                $ogImagePath = $uploaded['file_path'];
            } catch (\Throwable $e) {
                flash('error', 'Social image upload failed: ' . $e->getMessage());
                redirect('/admin/content/builder/' . $pageId);
            }
        }

        $status = ($_POST['submit_action'] ?? '') === 'publish' ? 'published' : (($_POST['submit_action'] ?? '') === 'draft' ? 'draft' : (($_POST['status'] ?? $page['status']) === 'published' ? 'published' : 'draft'));

        $pageRepo->updateBuilderPage($pageId, [
            'slug' => $slug,
            'title' => $title,
            'eyebrow' => trim((string) ($_POST['eyebrow'] ?? '')),
            'banner_description' => ($bd = trim((string) ($_POST['banner_description'] ?? ''))) !== '' ? $bd : null,
            'banner_image_path' => $bannerImagePath !== '' ? $bannerImagePath : null,
            'meta_title' => trim((string) ($_POST['meta_title'] ?? '')),
            'meta_description' => trim((string) ($_POST['meta_description'] ?? '')),
            'og_image_path' => $ogImagePath !== '' ? $ogImagePath : null,
            'status' => $status,
        ]);

        // Optional quick-add to menu
        $menuTarget = (string) ($_POST['menu_placement'] ?? 'none');
        if ($menuTarget !== 'none') {
            $menuRepo = new MenuRepository($schoolId);
            if ($menuTarget === 'header') {
                $menuRepo->create(['location' => 'header', 'label' => $title, 'url' => '/' . $slug, 'sort_order' => 10, 'is_active' => 1]);
            } elseif ($menuTarget === 'footer') {
                $menuRepo->create(['location' => 'footer', 'label' => $title, 'url' => '/' . $slug, 'sort_order' => 10, 'is_active' => 1]);
            } elseif (str_starts_with($menuTarget, 'parent:')) {
                $pid = (int) substr($menuTarget, 7);
                if ($pid > 0) {
                    $menuRepo->create(['location' => 'header', 'parent_id' => $pid, 'label' => $title, 'url' => '/' . $slug, 'sort_order' => 10, 'is_active' => 1]);
                }
            }
        }

        (new ActivityLogRepository($schoolId))->log('builder.page_updated', 'page', $pageId, "Updated custom page '/{$slug}' ({$status}).", Auth::id());
        flash('success', $status === 'published' ? 'Page published.' : 'Page saved as draft.');
        redirect('/admin/content/builder/' . $pageId);
    }

    public function addSection(string $id): void
    {
        if (!Csrf::verify($_POST['_csrf_token'] ?? null)) {
            flash('error', 'Invalid CSRF token.');
            redirect('/admin/content/builder/' . (int) $id);
        }

        $schoolId = Auth::schoolId();
        $pageRepo = new PageRepository($schoolId);
        $pageId = (int) $id;
        $page = $pageRepo->findById($pageId);
        $type = (string) ($_POST['section_type'] ?? 'text');

        if ($page === null || !array_key_exists($type, self::SECTION_TYPES)) {
            flash('error', 'Invalid section type.');
            redirect('/admin/content/builder/' . $pageId);
        }

        $nextOrder = count($page['sections']) + 1;
        $defaults = $this->defaultSectionData($type, $page['title']);
        $sectionId = $pageRepo->addSection(array_merge($defaults, [
            'page_id' => $pageId,
            'section_key' => $type . '_' . time() . '_' . random_int(10, 99),
            'section_type' => $type,
            'background' => ($_POST['background'] ?? 'white') === 'ivory' ? 'ivory' : 'white',
            'sort_order' => $nextOrder,
            'is_active' => 1,
        ]));

        (new ActivityLogRepository($schoolId))->log('builder.section_added', 'page_section', $sectionId, "Added '{$type}' section to '/{$page['slug']}'.", Auth::id());
        flash('success', 'Section added. Edit its fields below.');
        redirect('/admin/content/builder/' . $pageId . '?section=' . $sectionId);
    }

    public function saveSection(string $id, string $sectionId): void
    {
        if (!Csrf::verify($_POST['_csrf_token'] ?? null)) {
            flash('error', 'Invalid CSRF token.');
            redirect('/admin/content/builder/' . (int) $id);
        }

        $schoolId = Auth::schoolId();
        $pageRepo = new PageRepository($schoolId);
        $pageId = (int) $id;
        $secId = (int) $sectionId;
        $sec = $pageRepo->findSectionById($secId);

        if ($sec === null || (int) $sec['page_id'] !== $pageId) {
            flash('error', 'Section not found.');
            redirect('/admin/content/builder/' . $pageId);
        }

        $imageId = !empty($_POST['image_id']) ? (int) $_POST['image_id'] : ($sec['image_id'] !== null ? (int) $sec['image_id'] : null);
        if (!empty($_FILES['image_file']['name']) && ($_FILES['image_file']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            try {
                $uploaded = Upload::storeImage($_FILES['image_file'], 'builder');
                $imageId = (new MediaRepository($schoolId))->create([
                    'filename' => $uploaded['filename'],
                    'original_name' => $uploaded['original_name'],
                    'file_path' => $uploaded['file_path'],
                    'mime_type' => $uploaded['mime_type'],
                    'file_size' => $uploaded['file_size'],
                    'width' => $uploaded['width'],
                    'height' => $uploaded['height'],
                    'alt_text' => trim((string) ($_POST['title'] ?? 'Section image')),
                    'folder' => 'builder',
                    'uploaded_by' => Auth::id(),
                ]);
            } catch (\Throwable $e) {
                flash('error', 'Image upload failed: ' . $e->getMessage());
                redirect('/admin/content/builder/' . $pageId . '?section=' . $secId);
            }
        }

        $paragraphs = array_values(array_filter(
            array_map('trim', (array) ($_POST['paragraphs'] ?? [])),
            static fn (string $p): bool => $p !== ''
        ));
        $bodyHtml = $paragraphs !== []
            ? implode('', array_map(static fn (string $p): string => '<p>' . e($p) . '</p>', $paragraphs))
            : null;

        $extra = $sec['extra'] ?? [];
        if (isset($_POST['image_position'])) {
            $extra['image_position'] = $_POST['image_position'] === 'right' ? 'right' : 'left';
        }

        if (isset($_POST['item_titles'])) {
            $titles = (array) $_POST['item_titles'];
            $descs = (array) ($_POST['item_descs'] ?? []);
            $items = [];
            foreach ($titles as $i => $t) {
                $t = trim((string) $t);
                $d = trim((string) ($descs[$i] ?? ''));
                if ($t === '' && $d === '') {
                    continue;
                }
                $items[] = ['title' => $t, 'description' => $d];
            }
            $extra['items'] = $items;
        }

        $pageRepo->updateSection($secId, [
            'background' => ($_POST['background'] ?? 'white') === 'ivory' ? 'ivory' : 'white',
            'eyebrow' => ($eb = trim((string) ($_POST['eyebrow'] ?? ''))) !== '' ? $eb : null,
            'title' => ($t = trim((string) ($_POST['title'] ?? ''))) !== '' ? $t : null,
            'subtitle' => ($sub = trim((string) ($_POST['subtitle'] ?? ''))) !== '' ? $sub : null,
            'body_html' => $bodyHtml,
            'image_id' => $imageId,
            'cta_label' => ($cl = trim((string) ($_POST['cta_label'] ?? ''))) !== '' ? $cl : null,
            'cta_url' => ($cu = trim((string) ($_POST['cta_url'] ?? ''))) !== '' ? $cu : null,
            'extra' => $extra !== [] ? $extra : null,
            'sort_order' => (int) ($_POST['sort_order'] ?? $sec['sort_order']),
            'is_active' => isset($_POST['is_active']) ? 1 : 0,
        ]);

        (new ActivityLogRepository($schoolId))->log('builder.section_saved', 'page_section', $secId, "Updated section #{$secId} on page #{$pageId}.", Auth::id());
        flash('success', 'Section saved.');
        redirect('/admin/content/builder/' . $pageId);
    }

    public function toggleSection(string $id, string $sectionId): void
    {
        if (!Csrf::verify($_POST['_csrf_token'] ?? null)) {
            redirect('/admin/content/builder/' . (int) $id);
        }
        (new PageRepository(Auth::schoolId()))->toggleSectionActive((int) $sectionId);
        redirect('/admin/content/builder/' . (int) $id);
    }

    public function duplicateSection(string $id, string $sectionId): void
    {
        if (!Csrf::verify($_POST['_csrf_token'] ?? null)) {
            redirect('/admin/content/builder/' . (int) $id);
        }
        (new PageRepository(Auth::schoolId()))->duplicateSection((int) $sectionId);
        flash('success', 'Section duplicated.');
        redirect('/admin/content/builder/' . (int) $id);
    }

    public function deleteSection(string $id, string $sectionId): void
    {
        if (!Csrf::verify($_POST['_csrf_token'] ?? null)) {
            redirect('/admin/content/builder/' . (int) $id);
        }
        (new PageRepository(Auth::schoolId()))->deleteSection((int) $sectionId);
        flash('success', 'Section deleted.');
        redirect('/admin/content/builder/' . (int) $id);
    }

    private function normalizeSlug(string $input): string
    {
        $slug = strtolower(trim($input));
        $slug = preg_replace('/[^a-z0-9-]+/', '-', $slug) ?? '';
        return trim($slug, '-');
    }

    private function isReservedSlug(string $slug): bool
    {
        return in_array($slug, self::RESERVED_SLUGS, true);
    }

    private function defaultSectionData(string $type, string $pageTitle): array
    {
        return match ($type) {
            'page_banner' => ['eyebrow' => strtoupper($pageTitle), 'title' => $pageTitle, 'subtitle' => ''],
            'text' => ['eyebrow' => 'OVERVIEW', 'title' => 'Section Heading', 'body_html' => '<p>Add your paragraph text here.</p>'],
            'image_text' => ['eyebrow' => 'HIGHLIGHT', 'title' => 'Image & Text Section', 'body_html' => '<p>Describe this topic here.</p>', 'extra' => ['image_position' => 'left']],
            'card_grid' => ['eyebrow' => 'KEY HIGHLIGHTS', 'title' => 'Featured Cards', 'extra' => ['items' => [['title' => 'Card One', 'description' => 'Short summary.'], ['title' => 'Card Two', 'description' => 'Short summary.'], ['title' => 'Card Three', 'description' => 'Short summary.']]]],
            'feature_list' => ['eyebrow' => 'DETAILS', 'title' => 'Key Features', 'extra' => ['items' => [['title' => 'Feature One', 'description' => 'Description here.']]]],
            'gallery' => ['eyebrow' => 'GALLERY', 'title' => 'Campus Gallery'],
            'leader_cards' => ['eyebrow' => 'LEADERSHIP', 'title' => 'Leadership Team'],
            'downloads' => ['eyebrow' => 'DOWNLOAD', 'title' => 'School Prospectus', 'subtitle' => 'Download our official school brochure.', 'cta_label' => 'Download PDF', 'cta_url' => '#'],
            'cta_band' => ['title' => 'Parent Connect App', 'subtitle' => 'Attendance, progress and announcements — in real time.', 'cta_label' => 'Apply Now', 'cta_url' => '/admission'],
            'enquiry_button' => ['eyebrow' => 'ADMISSIONS', 'title' => 'Ready to Join KG Schools?', 'subtitle' => 'Submit an online admission enquiry today.', 'cta_label' => 'Apply for Admission', 'cta_url' => '/admission'],
            default => ['title' => 'Section'],
        };
    }
}
