<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Upload;
use App\Core\View;
use App\Repositories\ActivityLogRepository;
use App\Repositories\FacilityRepository;
use App\Repositories\MediaRepository;
use App\Repositories\PageRepository;

final class InfrastructureController
{
    public function index(): void
    {
        $schoolId = Auth::schoolId();
        $repo = new FacilityRepository($schoolId);
        $items = $repo->allInfrastructure();
        $editId = isset($_GET['edit']) ? (int) $_GET['edit'] : 0;
        $editItem = null;
        foreach ($items as $it) {
            if ((int) $it['id'] === $editId) {
                $editItem = $it;
                break;
            }
        }

        echo View::render('admin/screens/content/facilities', [
            'pageTitle' => 'Infrastructure – KG Schools Admin',
            'items' => $items,
            'editItem' => $editItem,
            'infraPage' => (new PageRepository($schoolId))->findBySlugForAdmin('infrastructure'),
            'mediaList' => (new MediaRepository($schoolId))->all(),
        ], 'admin/layouts/main');
    }

    public function save(): void
    {
        if (!Csrf::verify($_POST['_csrf_token'] ?? null)) {
            flash('error', 'Invalid CSRF token.');
            redirect('/admin/content/facilities');
        }

        $schoolId = Auth::schoolId();
        $repo = new FacilityRepository($schoolId);
        $id = (int) ($_POST['id'] ?? 0);
        $title = trim((string) ($_POST['title'] ?? ''));

        if ($title === '') {
            flash('error', 'Facility title is required.');
            redirect('/admin/content/facilities');
        }

        $existing = $id > 0 ? $repo->findById($id) : null;
        $imageId = !empty($_POST['image_id']) ? (int) $_POST['image_id'] : ($existing !== null && $existing['image_id'] !== null ? (int) $existing['image_id'] : null);

        if (!empty($_FILES['image_file']['name']) && ($_FILES['image_file']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            try {
                $uploaded = Upload::storeImage($_FILES['image_file'], 'facilities');
                $imageId = (new MediaRepository($schoolId))->create([
                    'filename' => $uploaded['filename'],
                    'original_name' => $uploaded['original_name'],
                    'file_path' => $uploaded['file_path'],
                    'mime_type' => $uploaded['mime_type'],
                    'file_size' => $uploaded['file_size'],
                    'width' => $uploaded['width'],
                    'height' => $uploaded['height'],
                    'alt_text' => $title,
                    'folder' => 'facilities',
                    'uploaded_by' => Auth::id(),
                ]);
            } catch (\Throwable $e) {
                flash('error', 'Image upload failed: ' . $e->getMessage());
                redirect('/admin/content/facilities');
            }
        }

        $paragraphs = array_values(array_filter(
            array_map('trim', (array) ($_POST['paragraphs'] ?? [])),
            static fn (string $p): bool => $p !== ''
        ));
        $bodyHtml = implode('', array_map(static fn (string $p): string => '<p>' . e($p) . '</p>', $paragraphs));

        $labels = (array) ($_POST['feature_labels'] ?? []);
        $details = (array) ($_POST['feature_details'] ?? []);
        $features = [];
        foreach ($labels as $i => $lbl) {
            $lbl = trim((string) $lbl);
            $det = trim((string) ($details[$i] ?? ''));
            if ($lbl === '' && $det === '') {
                continue;
            }
            $features[] = ['label' => $lbl, 'detail' => $det];
        }

        $data = [
            'eyebrow' => ($eb = trim((string) ($_POST['eyebrow'] ?? ''))) !== '' ? $eb : null,
            'title' => $title,
            'body_html' => $bodyHtml,
            'features' => $features,
            'closing_note' => ($cn = trim((string) ($_POST['closing_note'] ?? ''))) !== '' ? $cn : null,
            'image_id' => $imageId,
            'show_on_home' => $existing !== null ? (int) $existing['show_on_home'] : 0,
            'show_on_infrastructure' => 1,
            'infra_sort_order' => (int) ($_POST['infra_sort_order'] ?? 0),
            'is_active' => isset($_POST['is_active']) ? 1 : 0,
        ];

        if ($existing !== null) {
            $repo->updateInfrastructure($id, $data);
            $entityId = $id;
        } else {
            $data['slug'] = trim(preg_replace('/[^a-z0-9]+/', '-', strtolower($title)) ?? 'infra', '-') . '-' . time();
            $entityId = $repo->create($data);
        }

        (new ActivityLogRepository($schoolId))->log('infrastructure.saved', 'facility', $entityId, "Saved infrastructure item '{$title}'.", Auth::id());
        flash('success', 'Infrastructure section saved.');
        redirect('/admin/content/facilities');
    }

    public function delete(string $id): void
    {
        if (!Csrf::verify($_POST['_csrf_token'] ?? null)) {
            flash('error', 'Invalid CSRF token.');
            redirect('/admin/content/facilities');
        }

        $schoolId = Auth::schoolId();
        $repo = new FacilityRepository($schoolId);
        $item = $repo->findById((int) $id);
        if ($item !== null) {
            $repo->delete((int) $id);
            (new ActivityLogRepository($schoolId))->log('infrastructure.deleted', 'facility', (int) $id, "Deleted infrastructure '{$item['title']}'.", Auth::id());
            flash('success', 'Infrastructure section deleted.');
        }

        redirect('/admin/content/facilities');
    }
}
