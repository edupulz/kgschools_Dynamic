<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\View;
use App\Repositories\ActivityLogRepository;
use App\Repositories\AnnouncementRepository;

final class AnnouncementController
{
    public function index(): void
    {
        $repo = new AnnouncementRepository(Auth::schoolId());
        $editId = isset($_GET['edit']) ? (int) $_GET['edit'] : 0;
        $editItem = $editId > 0 ? $repo->findById($editId) : null;

        echo View::render('admin/screens/announcements/index', [
            'pageTitle' => 'Announcements – KG Schools Admin',
            'items' => $repo->all(),
            'editItem' => $editItem,
        ], 'admin/layouts/main');
    }

    public function save(): void
    {
        if (!Csrf::verify($_POST['_csrf_token'] ?? null)) {
            flash('error', 'Invalid CSRF token.');
            redirect('/admin/announcements');
        }

        $schoolId = Auth::schoolId();
        $repo = new AnnouncementRepository($schoolId);

        $id = (int) ($_POST['id'] ?? 0);
        $text = trim((string) ($_POST['text'] ?? ''));
        if ($text === '') {
            flash('error', 'Announcement text is required.');
            redirect('/admin/announcements');
        }

        $startsRaw = trim((string) ($_POST['starts_at'] ?? ''));
        $endsRaw = trim((string) ($_POST['ends_at'] ?? ''));

        $data = [
            'text' => $text,
            'link_text' => ($lt = trim((string) ($_POST['link_text'] ?? ''))) !== '' ? $lt : null,
            'url' => ($u = trim((string) ($_POST['url'] ?? ''))) !== '' ? $u : null,
            'is_new' => isset($_POST['is_new']) ? 1 : 0,
            'is_active' => isset($_POST['is_active']) ? 1 : 0,
            'sort_order' => (int) ($_POST['sort_order'] ?? 0),
            'starts_at' => $startsRaw !== '' ? date('Y-m-d H:i:s', strtotime($startsRaw)) : null,
            'ends_at' => $endsRaw !== '' ? date('Y-m-d H:i:s', strtotime($endsRaw)) : null,
        ];

        if ($id > 0) {
            $repo->update($id, $data);
            $entityId = $id;
            $desc = "Updated announcement #{$id}.";
        } else {
            $entityId = $repo->create($data);
            $desc = "Created announcement #{$entityId}.";
        }

        (new ActivityLogRepository($schoolId))->log('announcement.saved', 'announcement', $entityId, $desc, Auth::id());
        flash('success', 'Announcement saved.');
        redirect('/admin/announcements');
    }

    public function delete(string $id): void
    {
        if (!Csrf::verify($_POST['_csrf_token'] ?? null)) {
            flash('error', 'Invalid CSRF token.');
            redirect('/admin/announcements');
        }

        $schoolId = Auth::schoolId();
        $repo = new AnnouncementRepository($schoolId);
        $item = $repo->findById((int) $id);
        if ($item !== null) {
            $repo->delete((int) $id);
            (new ActivityLogRepository($schoolId))->log(
                'announcement.deleted',
                'announcement',
                (int) $id,
                'Deleted announcement: ' . mb_substr((string) $item['text'], 0, 80),
                Auth::id()
            );
            flash('success', 'Announcement deleted.');
        }

        redirect('/admin/announcements');
    }
}
