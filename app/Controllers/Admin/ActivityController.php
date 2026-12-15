<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Upload;
use App\Core\View;
use App\Repositories\ActivityLogRepository;
use App\Repositories\ActivityRepository;
use App\Repositories\MediaRepository;
use App\Repositories\PageRepository;

final class ActivityController
{
    public function index(): void
    {
        $schoolId = Auth::schoolId();
        $repo = new ActivityRepository($schoolId);
        $editId = isset($_GET['edit']) ? (int) $_GET['edit'] : 0;

        echo View::render('admin/screens/content/activities', [
            'pageTitle' => 'Extra Curricular – KG Schools Admin',
            'items' => $repo->all(),
            'editItem' => $editId > 0 ? $repo->findById($editId) : null,
            'extraPage' => (new PageRepository($schoolId))->findBySlugForAdmin('extracurricular'),
            'mediaList' => (new MediaRepository($schoolId))->all(),
        ], 'admin/layouts/main');
    }

    public function save(): void
    {
        if (!Csrf::verify($_POST['_csrf_token'] ?? null)) {
            flash('error', 'Invalid CSRF token.');
            redirect('/admin/content/activities');
        }

        $schoolId = Auth::schoolId();
        $repo = new ActivityRepository($schoolId);
        $id = (int) ($_POST['id'] ?? 0);
        $title = trim((string) ($_POST['title'] ?? ''));

        if ($title === '') {
            flash('error', 'Activity title is required.');
            redirect('/admin/content/activities');
        }

        $existing = $id > 0 ? $repo->findById($id) : null;
        $imageId = !empty($_POST['image_id']) ? (int) $_POST['image_id'] : ($existing !== null && $existing['image_id'] !== null ? (int) $existing['image_id'] : null);

        if (!empty($_FILES['image_file']['name']) && ($_FILES['image_file']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            try {
                $uploaded = Upload::storeImage($_FILES['image_file'], 'activities');
                $imageId = (new MediaRepository($schoolId))->create([
                    'filename' => $uploaded['filename'],
                    'original_name' => $uploaded['original_name'],
                    'file_path' => $uploaded['file_path'],
                    'mime_type' => $uploaded['mime_type'],
                    'file_size' => $uploaded['file_size'],
                    'width' => $uploaded['width'],
                    'height' => $uploaded['height'],
                    'alt_text' => $title,
                    'folder' => 'activities',
                    'uploaded_by' => Auth::id(),
                ]);
            } catch (\Throwable $e) {
                flash('error', 'Image upload failed: ' . $e->getMessage());
                redirect('/admin/content/activities');
            }
        }

        $paragraphs = array_values(array_filter(
            array_map('trim', (array) ($_POST['paragraphs'] ?? [])),
            static fn (string $p): bool => $p !== ''
        ));
        $bodyHtml = implode('', array_map(static fn (string $p): string => '<p>' . e($p) . '</p>', $paragraphs));

        $data = [
            'eyebrow' => ($eb = trim((string) ($_POST['eyebrow'] ?? ''))) !== '' ? $eb : null,
            'title' => $title,
            'body_html' => $bodyHtml,
            'image_id' => $imageId,
            'aspect_ratio' => ($_POST['aspect_ratio'] ?? '3x2') === '4x3' ? '4x3' : '3x2',
            'sort_order' => (int) ($_POST['sort_order'] ?? 0),
            'is_active' => isset($_POST['is_active']) ? 1 : 0,
        ];

        if ($existing !== null) {
            $repo->update($id, $data);
            $entityId = $id;
        } else {
            $data['slug'] = trim(preg_replace('/[^a-z0-9]+/', '-', strtolower($title)) ?? 'activity', '-') . '-' . time();
            $entityId = $repo->create($data);
        }

        (new ActivityLogRepository($schoolId))->log('activity.saved', 'activity', $entityId, "Saved activity '{$title}'.", Auth::id());
        flash('success', 'Activity saved.');
        redirect('/admin/content/activities');
    }

    public function delete(string $id): void
    {
        if (!Csrf::verify($_POST['_csrf_token'] ?? null)) {
            flash('error', 'Invalid CSRF token.');
            redirect('/admin/content/activities');
        }

        $schoolId = Auth::schoolId();
        $repo = new ActivityRepository($schoolId);
        $item = $repo->findById((int) $id);
        if ($item !== null) {
            $repo->delete((int) $id);
            (new ActivityLogRepository($schoolId))->log('activity.deleted', 'activity', (int) $id, "Deleted activity '{$item['title']}'.", Auth::id());
            flash('success', 'Activity deleted.');
        }

        redirect('/admin/content/activities');
    }
}
