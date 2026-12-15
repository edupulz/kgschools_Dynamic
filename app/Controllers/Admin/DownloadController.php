<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Upload;
use App\Core\View;
use App\Repositories\ActivityLogRepository;
use App\Repositories\DownloadRepository;
use App\Repositories\MediaRepository;

final class DownloadController
{
    public function index(): void
    {
        $schoolId = Auth::schoolId();
        $repo = new DownloadRepository($schoolId);
        $mediaRepo = new MediaRepository($schoolId);

        $downloads = $repo->all();
        $editId = isset($_GET['edit']) ? (int) $_GET['edit'] : 0;
        $editItem = $editId > 0 ? $repo->findById($editId) : null;

        echo View::render('admin/screens/media/downloads', [
            'pageTitle' => 'Downloads – KG Schools Admin',
            'downloads' => $downloads,
            'editItem' => $editItem,
            'pdfList' => $mediaRepo->documents(),
            'imageList' => $mediaRepo->images(),
        ], 'admin/layouts/main');
    }

    public function save(): void
    {
        if (!Csrf::verify($_POST['_csrf_token'] ?? null)) {
            flash('error', 'Invalid CSRF token.');
            redirect('/admin/media/downloads');
        }

        $schoolId = Auth::schoolId();
        $repo = new DownloadRepository($schoolId);
        $id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
        $existing = $id > 0 ? $repo->findById($id) : null;

        $title = trim((string) ($_POST['title'] ?? ''));
        if ($title === '') {
            flash('error', 'Download title is required.');
            redirect('/admin/media/downloads');
        }

        $slug = trim((string) ($_POST['slug'] ?? ''));
        $slug = strtolower(trim((string) preg_replace('/[^a-z0-9-]+/', '-', $slug !== '' ? $slug : $title), '-'));
        if ($slug === '') {
            $slug = 'download-' . time();
        }

        $mediaId = !empty($_POST['media_id']) ? (int) $_POST['media_id'] : null;
        $fileUrl = trim((string) ($_POST['file_url'] ?? ''));

        if (!empty($_FILES['pdf_file']['name']) && ($_FILES['pdf_file']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            try {
                $uploaded = Upload::storeDocument($_FILES['pdf_file'], 'documents');
                $mediaId = (new MediaRepository($schoolId))->create([
                    'filename' => $uploaded['filename'],
                    'original_name' => $uploaded['original_name'],
                    'file_path' => $uploaded['file_path'],
                    'mime_type' => $uploaded['mime_type'],
                    'file_size' => $uploaded['file_size'],
                    'width' => null,
                    'height' => null,
                    'alt_text' => $title . ' PDF',
                    'folder' => 'documents',
                    'uploaded_by' => Auth::id(),
                ]);
                $fileUrl = $uploaded['file_path'];
            } catch (\Throwable $e) {
                flash('error', 'PDF upload failed: ' . $e->getMessage());
                redirect('/admin/media/downloads');
            }
        } elseif ($mediaId !== null) {
            $m = (new MediaRepository($schoolId))->findById($mediaId);
            if ($m !== null) {
                $fileUrl = (string) $m['file_path'];
            }
        } elseif ($existing !== null && $fileUrl === '') {
            $fileUrl = (string) ($existing['file_url'] ?? '');
        }

        $data = [
            'slug' => $slug,
            'eyebrow' => trim((string) ($_POST['eyebrow'] ?? '')) ?: null,
            'title' => $title,
            'category' => trim((string) ($_POST['category'] ?? '')) ?: 'General',
            'description' => trim((string) ($_POST['description'] ?? '')) ?: null,
            'file_url' => $fileUrl !== '' ? $fileUrl : null,
            'media_id' => $mediaId,
            'preview_image_id' => !empty($_POST['preview_image_id']) ? (int) $_POST['preview_image_id'] : null,
            'cta_label' => trim((string) ($_POST['cta_label'] ?? '')) ?: 'Download PDF',
            'sort_order' => (int) ($_POST['sort_order'] ?? 0),
            'is_active' => isset($_POST['is_active']) ? 1 : 0,
        ];

        if ($existing !== null) {
            $repo->update($id, $data);
            (new ActivityLogRepository($schoolId))->log('download.updated', 'download', $id, "Updated download '{$title}'.", Auth::id());
            flash('success', 'Download updated.');
        } else {
            $newId = $repo->create($data);
            (new ActivityLogRepository($schoolId))->log('download.created', 'download', $newId, "Created download '{$title}'.", Auth::id());
            flash('success', 'Download added.');
        }

        redirect('/admin/media/downloads');
    }

    public function toggle(string $id): void
    {
        if (!Csrf::verify($_POST['_csrf_token'] ?? null)) {
            flash('error', 'Invalid CSRF token.');
            redirect('/admin/media/downloads');
        }

        $schoolId = Auth::schoolId();
        $dlId = (int) $id;
        (new DownloadRepository($schoolId))->toggleActive($dlId);
        (new ActivityLogRepository($schoolId))->log('download.toggled', 'download', $dlId, "Toggled visibility for download #{$dlId}.", Auth::id());
        flash('success', 'Download visibility updated.');
        redirect('/admin/media/downloads');
    }

    public function delete(string $id): void
    {
        if (!Csrf::verify($_POST['_csrf_token'] ?? null)) {
            flash('error', 'Invalid CSRF token.');
            redirect('/admin/media/downloads');
        }

        $schoolId = Auth::schoolId();
        $dlId = (int) $id;
        (new DownloadRepository($schoolId))->delete($dlId);
        (new ActivityLogRepository($schoolId))->log('download.deleted', 'download', $dlId, "Deleted download #{$dlId}.", Auth::id());
        flash('success', 'Download deleted.');
        redirect('/admin/media/downloads');
    }
}
