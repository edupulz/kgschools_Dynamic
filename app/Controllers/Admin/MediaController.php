<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Upload;
use App\Core\View;
use App\Repositories\ActivityLogRepository;
use App\Repositories\MediaRepository;

final class MediaController
{
    public function index(): void
    {
        $schoolId = Auth::schoolId();
        $repo = new MediaRepository($schoolId);

        $q = trim((string) ($_GET['q'] ?? ''));
        $type = (string) ($_GET['type'] ?? 'all');
        if (!in_array($type, ['all', 'images', 'pdfs'], true)) {
            $type = 'all';
        }
        $folder = trim((string) ($_GET['folder'] ?? ''));

        $items = $repo->search($q, $type, $folder);
        $folders = $repo->folders();

        $editId = isset($_GET['edit']) ? (int) $_GET['edit'] : 0;
        $editItem = $editId > 0 ? $repo->findById($editId) : null;

        $confirmDeleteId = isset($_GET['confirm_delete']) ? (int) $_GET['confirm_delete'] : 0;
        $confirmDeleteItem = $confirmDeleteId > 0 ? $repo->findById($confirmDeleteId) : null;
        $confirmDeleteUsages = $confirmDeleteItem !== null ? $repo->findUsages($confirmDeleteId) : [];

        echo View::render('admin/screens/media/index', [
            'pageTitle' => 'Media Library – KG Schools Admin',
            'items' => $items,
            'folders' => $folders,
            'q' => $q,
            'type' => $type,
            'folder' => $folder,
            'editItem' => $editItem,
            'confirmDeleteItem' => $confirmDeleteItem,
            'confirmDeleteUsages' => $confirmDeleteUsages,
        ], 'admin/layouts/main');
    }

    public function upload(): void
    {
        if (!Csrf::verify($_POST['_csrf_token'] ?? null)) {
            flash('error', 'Invalid CSRF token.');
            redirect('/admin/media');
        }

        $altText = trim((string) ($_POST['alt_text'] ?? ''));
        if ($altText === '') {
            flash('error', 'Alt text (or document description) is required for accessibility.');
            redirect('/admin/media');
        }

        if (empty($_FILES['media_file']['name']) || ($_FILES['media_file']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            flash('error', 'Please choose an image or PDF file to upload.');
            redirect('/admin/media');
        }

        $folder = preg_replace('/[^a-z0-9_-]/', '', strtolower(trim((string) ($_POST['folder'] ?? 'general')))) ?: 'general';
        $schoolId = Auth::schoolId();

        try {
            $tmpName = (string) ($_FILES['media_file']['tmp_name'] ?? '');
            $finfo = new \finfo(FILEINFO_MIME_TYPE);
            $mime = $tmpName !== '' && is_uploaded_file($tmpName) ? (string) $finfo->file($tmpName) : '';

            if ($mime === 'application/pdf') {
                $uploaded = Upload::storeDocument($_FILES['media_file'], $folder === 'general' ? 'documents' : $folder);
                $width = null;
                $height = null;
            } else {
                $uploaded = Upload::storeImage($_FILES['media_file'], $folder);
                $width = $uploaded['width'];
                $height = $uploaded['height'];
            }

            $id = (new MediaRepository($schoolId))->create([
                'filename' => $uploaded['filename'],
                'original_name' => $uploaded['original_name'],
                'file_path' => $uploaded['file_path'],
                'mime_type' => $uploaded['mime_type'],
                'file_size' => $uploaded['file_size'],
                'width' => $width,
                'height' => $height,
                'alt_text' => $altText,
                'folder' => $folder,
                'uploaded_by' => Auth::id(),
            ]);

            (new ActivityLogRepository($schoolId))->log('media.uploaded', 'media', $id, "Uploaded media '{$uploaded['original_name']}'.", Auth::id());
            flash('success', 'File uploaded to Media Library.');
        } catch (\Throwable $e) {
            flash('error', 'Upload failed: ' . $e->getMessage());
        }

        redirect('/admin/media');
    }

    public function update(string $id): void
    {
        if (!Csrf::verify($_POST['_csrf_token'] ?? null)) {
            flash('error', 'Invalid CSRF token.');
            redirect('/admin/media');
        }

        $schoolId = Auth::schoolId();
        $repo = new MediaRepository($schoolId);
        $mediaId = (int) $id;
        $item = $repo->findById($mediaId);

        if ($item === null) {
            flash('error', 'Media item not found.');
            redirect('/admin/media');
        }

        $altText = trim((string) ($_POST['alt_text'] ?? ''));
        if ($altText === '') {
            flash('error', 'Alt text is required.');
            redirect('/admin/media?edit=' . $mediaId);
        }

        $folder = preg_replace('/[^a-z0-9_-]/', '', strtolower(trim((string) ($_POST['folder'] ?? $item['folder'])))) ?: 'general';

        $data = [
            'filename' => $item['filename'],
            'original_name' => $item['original_name'],
            'file_path' => $item['file_path'],
            'mime_type' => $item['mime_type'],
            'file_size' => (int) $item['file_size'],
            'width' => $item['width'],
            'height' => $item['height'],
            'alt_text' => $altText,
            'folder' => $folder,
        ];

        if (!empty($_FILES['replace_file']['name']) && ($_FILES['replace_file']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            try {
                $tmpName = (string) ($_FILES['replace_file']['tmp_name'] ?? '');
                $finfo = new \finfo(FILEINFO_MIME_TYPE);
                $mime = $tmpName !== '' && is_uploaded_file($tmpName) ? (string) $finfo->file($tmpName) : '';

                if ($mime === 'application/pdf') {
                    $uploaded = Upload::storeDocument($_FILES['replace_file'], $folder === 'general' ? 'documents' : $folder);
                    $data['width'] = null;
                    $data['height'] = null;
                } else {
                    $uploaded = Upload::storeImage($_FILES['replace_file'], $folder);
                    $data['width'] = $uploaded['width'];
                    $data['height'] = $uploaded['height'];
                }

                Upload::deletePublicFile((string) $item['file_path']);
                $data['filename'] = $uploaded['filename'];
                $data['original_name'] = $uploaded['original_name'];
                $data['file_path'] = $uploaded['file_path'];
                $data['mime_type'] = $uploaded['mime_type'];
                $data['file_size'] = $uploaded['file_size'];
            } catch (\Throwable $e) {
                flash('error', 'File replacement failed: ' . $e->getMessage());
                redirect('/admin/media?edit=' . $mediaId);
            }
        }

        $repo->updateItem($mediaId, $data);
        (new ActivityLogRepository($schoolId))->log('media.updated', 'media', $mediaId, "Updated media #{$mediaId}.", Auth::id());
        flash('success', 'Media item updated.');
        redirect('/admin/media');
    }

    public function delete(string $id): void
    {
        if (!Csrf::verify($_POST['_csrf_token'] ?? null)) {
            flash('error', 'Invalid CSRF token.');
            redirect('/admin/media');
        }

        $schoolId = Auth::schoolId();
        $repo = new MediaRepository($schoolId);
        $mediaId = (int) $id;
        $item = $repo->findById($mediaId);

        if ($item === null) {
            flash('error', 'Media item not found.');
            redirect('/admin/media');
        }

        $usages = $repo->findUsages($mediaId);
        $confirmed = ($_POST['confirm_in_use'] ?? '') === '1';

        if ($usages !== [] && !$confirmed) {
            redirect('/admin/media?confirm_delete=' . $mediaId);
        }

        Upload::deletePublicFile((string) $item['file_path']);
        $repo->delete($mediaId);
        (new ActivityLogRepository($schoolId))->log('media.deleted', 'media', $mediaId, "Deleted media '{$item['original_name']}'.", Auth::id());
        flash('success', 'Media item deleted.');
        redirect('/admin/media');
    }

    public function pickerJson(): void
    {
        header('Content-Type: application/json; charset=UTF-8');
        $repo = new MediaRepository(Auth::schoolId());
        $type = (string) ($_GET['type'] ?? 'images');
        $items = $type === 'pdfs' ? $repo->documents() : ($type === 'all' ? $repo->all() : $repo->images());

        $payload = array_map(static fn (array $m): array => [
            'id' => (int) $m['id'],
            'filename' => (string) $m['filename'],
            'original_name' => (string) $m['original_name'],
            'alt_text' => (string) ($m['alt_text'] ?? ''),
            'file_path' => (string) $m['file_path'],
            'url' => asset((string) $m['file_path']),
            'mime_type' => (string) $m['mime_type'],
            'width' => $m['width'] !== null ? (int) $m['width'] : null,
            'height' => $m['height'] !== null ? (int) $m['height'] : null,
            'folder' => (string) ($m['folder'] ?? ''),
        ], $items);

        echo json_encode(['items' => $payload], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    }
}
