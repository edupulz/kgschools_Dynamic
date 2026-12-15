<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Upload;
use App\Core\View;
use App\Repositories\ActivityLogRepository;
use App\Repositories\LeaderRepository;
use App\Repositories\MediaRepository;

final class LeadershipController
{
    public function index(): void
    {
        $schoolId = Auth::schoolId();
        $repo = new LeaderRepository($schoolId);
        $editId = isset($_GET['edit']) ? (int) $_GET['edit'] : 0;

        echo View::render('admin/screens/content/leadership', [
            'pageTitle' => 'Leadership & Founder – KG Schools Admin',
            'leaders' => $repo->all(),
            'editItem' => $editId > 0 ? $repo->findById($editId) : null,
            'mediaList' => (new MediaRepository($schoolId))->all(),
        ], 'admin/layouts/main');
    }

    public function save(): void
    {
        if (!Csrf::verify($_POST['_csrf_token'] ?? null)) {
            flash('error', 'Invalid CSRF token.');
            redirect('/admin/content/leadership');
        }

        $schoolId = Auth::schoolId();
        $repo = new LeaderRepository($schoolId);
        $id = (int) ($_POST['id'] ?? 0);
        $name = trim((string) ($_POST['name'] ?? ''));
        $roleTitle = trim((string) ($_POST['role_title'] ?? ''));

        if ($name === '' || $roleTitle === '') {
            flash('error', 'Name and Role Title are required.');
            redirect('/admin/content/leadership');
        }

        $existing = $id > 0 ? $repo->findById($id) : null;
        $photoId = !empty($_POST['photo_id']) ? (int) $_POST['photo_id'] : ($existing !== null && $existing['photo_id'] !== null ? (int) $existing['photo_id'] : null);

        if (!empty($_FILES['photo_file']['name']) && ($_FILES['photo_file']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            try {
                $uploaded = Upload::storeImage($_FILES['photo_file'], 'leaders');
                $photoId = (new MediaRepository($schoolId))->create([
                    'filename' => $uploaded['filename'],
                    'original_name' => $uploaded['original_name'],
                    'file_path' => $uploaded['file_path'],
                    'mime_type' => $uploaded['mime_type'],
                    'file_size' => $uploaded['file_size'],
                    'width' => $uploaded['width'],
                    'height' => $uploaded['height'],
                    'alt_text' => $name . ' – ' . $roleTitle,
                    'folder' => 'leaders',
                    'uploaded_by' => Auth::id(),
                ]);
            } catch (\Throwable $e) {
                flash('error', 'Photo upload failed: ' . $e->getMessage());
                redirect('/admin/content/leadership');
            }
        }

        $quoteParagraphs = array_values(array_filter(
            array_map('trim', (array) ($_POST['quote_paragraphs'] ?? [])),
            static fn (string $p): bool => $p !== ''
        ));
        $quoteHtml = $quoteParagraphs !== []
            ? implode('', array_map(static fn (string $p): string => '<p>' . e($p) . '</p>', $quoteParagraphs))
            : null;

        $data = [
            'name' => $name,
            'role_title' => $roleTitle,
            'quote_eyebrow' => ($qe = trim((string) ($_POST['quote_eyebrow'] ?? ''))) !== '' ? $qe : null,
            'quote_title' => ($qt = trim((string) ($_POST['quote_title'] ?? ''))) !== '' ? $qt : null,
            'quote_html' => $quoteHtml,
            'photo_id' => $photoId,
            'is_founder' => isset($_POST['is_founder']) ? 1 : 0,
            'show_in_board' => isset($_POST['show_in_board']) ? 1 : 0,
            'sort_order' => (int) ($_POST['sort_order'] ?? 0),
            'is_active' => isset($_POST['is_active']) ? 1 : 0,
        ];

        if ($existing !== null) {
            $repo->update($id, $data);
            $entityId = $id;
        } else {
            $entityId = $repo->create($data);
        }

        (new ActivityLogRepository($schoolId))->log('leader.saved', 'leader', $entityId, "Saved leader '{$name}'.", Auth::id());
        flash('success', 'Leader saved.');
        redirect('/admin/content/leadership');
    }

    public function delete(string $id): void
    {
        if (!Csrf::verify($_POST['_csrf_token'] ?? null)) {
            flash('error', 'Invalid CSRF token.');
            redirect('/admin/content/leadership');
        }

        $schoolId = Auth::schoolId();
        $repo = new LeaderRepository($schoolId);
        $item = $repo->findById((int) $id);
        if ($item !== null) {
            $repo->delete((int) $id);
            (new ActivityLogRepository($schoolId))->log('leader.deleted', 'leader', (int) $id, "Deleted leader '{$item['name']}'.", Auth::id());
            flash('success', 'Leader deleted.');
        }

        redirect('/admin/content/leadership');
    }
}
