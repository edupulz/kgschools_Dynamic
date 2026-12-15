<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Upload;
use App\Core\View;
use App\Repositories\AcademicLevelRepository;
use App\Repositories\ActivityLogRepository;
use App\Repositories\MediaRepository;
use App\Repositories\PageRepository;

final class AcademicsController
{
    public function index(): void
    {
        $schoolId = Auth::schoolId();
        $levels = (new AcademicLevelRepository($schoolId))->allForAdmin();
        $overviewPage = (new PageRepository($schoolId))->findBySlugForAdmin('academics');

        echo View::render('admin/screens/content/academics_index', [
            'pageTitle' => 'Academics – KG Schools Admin',
            'levels' => $levels,
            'overviewPage' => $overviewPage,
        ], 'admin/layouts/main');
    }

    public function edit(string $id): void
    {
        $schoolId = Auth::schoolId();
        $level = (new AcademicLevelRepository($schoolId))->findById((int) $id);
        if ($level === null) {
            http_response_code(404);
            echo 'Academic level not found';
            return;
        }

        echo View::render('admin/screens/content/academics_edit', [
            'pageTitle' => 'Edit ' . $level['short_name'] . ' – KG Schools Admin',
            'level' => $level,
            'mediaList' => (new MediaRepository($schoolId))->all(),
        ], 'admin/layouts/main');
    }

    public function update(string $id): void
    {
        if (!Csrf::verify($_POST['_csrf_token'] ?? null)) {
            flash('error', 'Invalid CSRF token.');
            redirect('/admin/content/academics');
        }

        $schoolId = Auth::schoolId();
        $repo = new AcademicLevelRepository($schoolId);
        $levelId = (int) $id;
        $existing = $repo->findById($levelId);

        if ($existing === null) {
            flash('error', 'Academic level not found.');
            redirect('/admin/content/academics');
        }

        $imageId = !empty($_POST['image_id']) ? (int) $_POST['image_id'] : ($existing['image_id'] !== null ? (int) $existing['image_id'] : null);
        if (!empty($_FILES['image_file']['name']) && ($_FILES['image_file']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            try {
                $uploaded = Upload::storeImage($_FILES['image_file'], 'academics');
                $imageId = (new MediaRepository($schoolId))->create([
                    'filename' => $uploaded['filename'],
                    'original_name' => $uploaded['original_name'],
                    'file_path' => $uploaded['file_path'],
                    'mime_type' => $uploaded['mime_type'],
                    'file_size' => $uploaded['file_size'],
                    'width' => $uploaded['width'],
                    'height' => $uploaded['height'],
                    'alt_text' => trim((string) ($_POST['short_name'] ?? $existing['short_name'])),
                    'folder' => 'academics',
                    'uploaded_by' => Auth::id(),
                ]);
            } catch (\Throwable $e) {
                flash('error', 'Image upload failed: ' . $e->getMessage());
                redirect('/admin/content/academics/' . $levelId . '/edit');
            }
        }

        $ogImagePath = trim((string) ($_POST['og_image_path'] ?? ($existing['og_image_path'] ?? '')));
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
                    'alt_text' => $existing['short_name'] . ' social image',
                    'folder' => 'seo',
                    'uploaded_by' => Auth::id(),
                ]);
                $ogImagePath = $uploaded['file_path'];
            } catch (\Throwable $e) {
                flash('error', 'Social image upload failed: ' . $e->getMessage());
                redirect('/admin/content/academics/' . $levelId . '/edit');
            }
        }

        // Build structured intro_html from repeatable paragraphs[] and highlights[]
        $introParagraphs = array_values(array_filter(
            array_map('trim', (array) ($_POST['intro_paragraphs'] ?? [])),
            static fn (string $p): bool => $p !== ''
        ));
        $introParts = array_map(static fn (string $p): string => '<p>' . e($p) . '</p>', $introParagraphs);

        $hlLabels = (array) ($_POST['highlight_labels'] ?? []);
        $hlDetails = (array) ($_POST['highlight_details'] ?? []);
        $hlItems = [];
        foreach ($hlLabels as $i => $lbl) {
            $lbl = trim((string) $lbl);
            $det = trim((string) ($hlDetails[$i] ?? ''));
            if ($lbl === '' && $det === '') {
                continue;
            }
            $hlItems[] = $lbl !== ''
                ? '<li><strong>' . e($lbl) . ':</strong> ' . e($det) . '</li>'
                : '<li>' . e($det) . '</li>';
        }
        if ($hlItems !== []) {
            $introParts[] = '<ul class="feature-list">' . implode('', $hlItems) . '</ul>';
        }

        // Build structured sections_json for the 3 grids (Learning Areas, Methods, Skills / Daily Rhythm)
        $existingSections = $existing['sections'] ?? [];
        $submittedSections = $_POST['sec'] ?? [];
        $newSections = [];
        foreach ($existingSections as $sIdx => $origSec) {
            $in = $submittedSections[$sIdx] ?? [];
            $nums = (array) ($in['item_num'] ?? []);
            $titles = (array) ($in['item_title'] ?? []);
            $descs = (array) ($in['item_desc'] ?? []);
            $items = [];
            foreach ($titles as $i => $t) {
                $t = trim((string) $t);
                $d = trim((string) ($descs[$i] ?? ''));
                $n = trim((string) ($nums[$i] ?? ''));
                if ($t === '' && $d === '') {
                    continue;
                }
                $item = ['title' => $t, 'description' => $d];
                if ($origSec['layout'] === 'method_list') {
                    $item['num'] = $n !== '' ? $n : str_pad((string) (count($items) + 1), 2, '0', STR_PAD_LEFT);
                }
                $items[] = $item;
            }

            $newSections[] = [
                'layout' => $origSec['layout'],
                'eyebrow' => trim((string) ($in['eyebrow'] ?? $origSec['eyebrow'])),
                'title' => trim((string) ($in['title'] ?? $origSec['title'])),
                'description' => trim((string) ($in['description'] ?? $origSec['description'])),
                'items' => $items,
            ];
        }

        $status = ($_POST['submit_action'] ?? '') === 'draft' ? 'draft' : (($_POST['status'] ?? 'published') === 'draft' ? 'draft' : 'published');
        if (($_POST['submit_action'] ?? '') === 'publish') {
            $status = 'published';
        }

        $repo->update($levelId, [
            'stage_label' => trim((string) ($_POST['stage_label'] ?? $existing['stage_label'])),
            'short_name' => trim((string) ($_POST['short_name'] ?? $existing['short_name'])),
            'classes_label' => trim((string) ($_POST['classes_label'] ?? $existing['classes_label'])),
            'card_title' => trim((string) ($_POST['card_title'] ?? $existing['card_title'])),
            'card_summary' => trim((string) ($_POST['card_summary'] ?? $existing['card_summary'])),
            'journey_status' => trim((string) ($_POST['journey_status'] ?? $existing['journey_status'])),
            'banner_eyebrow' => trim((string) ($_POST['banner_eyebrow'] ?? $existing['banner_eyebrow'])),
            'banner_title' => trim((string) ($_POST['banner_title'] ?? $existing['banner_title'])),
            'banner_description' => trim((string) ($_POST['banner_description'] ?? $existing['banner_description'])),
            'intro_eyebrow' => trim((string) ($_POST['intro_eyebrow'] ?? $existing['intro_eyebrow'])),
            'intro_title' => trim((string) ($_POST['intro_title'] ?? $existing['intro_title'])),
            'intro_html' => implode('', $introParts),
            'image_id' => $imageId,
            'meta_title' => trim((string) ($_POST['meta_title'] ?? $existing['meta_title'])),
            'meta_description' => trim((string) ($_POST['meta_description'] ?? $existing['meta_description'])),
            'og_image_path' => $ogImagePath !== '' ? $ogImagePath : null,
            'status' => $status,
            'sections' => $newSections,
            'sort_order' => (int) ($_POST['sort_order'] ?? $existing['sort_order']),
            'is_active' => isset($_POST['is_active']) ? 1 : 0,
        ]);

        (new ActivityLogRepository($schoolId))->log(
            'academic_level.updated',
            'academic_level',
            $levelId,
            "Updated academic level '{$existing['slug']}' (status: {$status}).",
            Auth::id()
        );

        flash('success', $status === 'draft' ? 'Academic level saved as draft.' : 'Academic level published.');
        redirect('/admin/content/academics/' . $levelId . '/edit');
    }
}
