<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Upload;
use App\Core\View;
use App\Repositories\ActivityLogRepository;
use App\Repositories\GalleryRepository;
use App\Repositories\MediaRepository;

final class GalleryController
{
    public function index(): void
    {
        $schoolId = Auth::schoolId();
        $galleryRepo = new GalleryRepository($schoolId);
        $mediaRepo = new MediaRepository($schoolId);

        $galleries = $galleryRepo->allGalleries();
        $activeAlbumId = isset($_GET['album']) ? (int) $_GET['album'] : (int) ($galleries[0]['id'] ?? 0);
        $activeAlbum = $activeAlbumId > 0 ? $galleryRepo->findById($activeAlbumId) : null;
        if ($activeAlbum === null && !empty($galleries)) {
            $activeAlbum = $galleries[0];
            $activeAlbumId = (int) $activeAlbum['id'];
        }

        $items = $activeAlbum !== null ? $galleryRepo->allItemsByGalleryId($activeAlbumId) : [];
        $editItemId = isset($_GET['edit_item']) ? (int) $_GET['edit_item'] : 0;
        $editItem = $editItemId > 0 ? $galleryRepo->findItemById($editItemId) : null;

        $editAlbumId = isset($_GET['edit_album']) ? (int) $_GET['edit_album'] : 0;
        $editAlbum = $editAlbumId > 0 ? $galleryRepo->findById($editAlbumId) : null;

        echo View::render('admin/screens/media/gallery', [
            'pageTitle' => 'Gallery Albums – KG Schools Admin',
            'galleries' => $galleries,
            'activeAlbum' => $activeAlbum,
            'items' => $items,
            'editItem' => $editItem,
            'editAlbum' => $editAlbum,
            'mediaList' => $mediaRepo->images(),
        ], 'admin/layouts/main');
    }

    public function saveAlbum(): void
    {
        if (!Csrf::verify($_POST['_csrf_token'] ?? null)) {
            flash('error', 'Invalid CSRF token.');
            redirect('/admin/media/gallery');
        }

        $schoolId = Auth::schoolId();
        $repo = new GalleryRepository($schoolId);
        $id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
        $title = trim((string) ($_POST['title'] ?? ''));
        $slug = trim((string) ($_POST['slug'] ?? ''));
        $slug = strtolower(trim((string) preg_replace('/[^a-z0-9-]+/', '-', $slug !== '' ? $slug : $title), '-'));

        if ($title === '' || $slug === '') {
            flash('error', 'Album title and slug are required.');
            redirect('/admin/media/gallery');
        }

        $data = [
            'slug' => $slug,
            'title' => $title,
            'eyebrow' => trim((string) ($_POST['eyebrow'] ?? '')) ?: null,
            'description' => trim((string) ($_POST['description'] ?? '')) ?: null,
            'is_active' => isset($_POST['is_active']) ? 1 : 0,
        ];

        if ($id > 0) {
            $repo->updateGallery($id, $data);
            (new ActivityLogRepository($schoolId))->log('gallery.album_updated', 'gallery', $id, "Updated gallery album '{$title}'.", Auth::id());
            flash('success', 'Gallery album updated.');
            redirect('/admin/media/gallery?album=' . $id);
        } else {
            $newId = $repo->createGallery($data);
            (new ActivityLogRepository($schoolId))->log('gallery.album_created', 'gallery', $newId, "Created gallery album '{$title}'.", Auth::id());
            flash('success', 'Gallery album created.');
            redirect('/admin/media/gallery?album=' . $newId);
        }
    }

    public function deleteAlbum(string $id): void
    {
        if (!Csrf::verify($_POST['_csrf_token'] ?? null)) {
            flash('error', 'Invalid CSRF token.');
            redirect('/admin/media/gallery');
        }

        $schoolId = Auth::schoolId();
        $repo = new GalleryRepository($schoolId);
        $albumId = (int) $id;
        $album = $repo->findById($albumId);

        if ($album === null) {
            flash('error', 'Album not found.');
            redirect('/admin/media/gallery');
        }

        if ($album['slug'] === 'home-student-life') {
            flash('error', 'The default Home Student Life album cannot be deleted.');
            redirect('/admin/media/gallery?album=' . $albumId);
        }

        $repo->deleteGallery($albumId);
        (new ActivityLogRepository($schoolId))->log('gallery.album_deleted', 'gallery', $albumId, "Deleted gallery album '{$album['title']}'.", Auth::id());
        flash('success', 'Gallery album deleted.');
        redirect('/admin/media/gallery');
    }

    public function saveItem(): void
    {
        if (!Csrf::verify($_POST['_csrf_token'] ?? null)) {
            flash('error', 'Invalid CSRF token.');
            redirect('/admin/media/gallery');
        }

        $schoolId = Auth::schoolId();
        $galleryRepo = new GalleryRepository($schoolId);
        $albumId = (int) ($_POST['gallery_id'] ?? 0);
        $album = $galleryRepo->findById($albumId);

        if ($album === null) {
            flash('error', 'Gallery album not found.');
            redirect('/admin/media/gallery');
        }

        $itemId = isset($_POST['id']) ? (int) $_POST['id'] : 0;
        $caption = trim((string) ($_POST['caption'] ?? ''));
        $mediaId = (int) ($_POST['media_id'] ?? 0);

        if ($caption === '') {
            flash('error', 'Caption is required.');
            redirect('/admin/media/gallery?album=' . $albumId);
        }

        if (!empty($_FILES['image_file']['name']) && ($_FILES['image_file']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            try {
                $uploaded = Upload::storeImage($_FILES['image_file'], 'gallery');
                $mediaId = (new MediaRepository($schoolId))->create([
                    'filename' => $uploaded['filename'],
                    'original_name' => $uploaded['original_name'],
                    'file_path' => $uploaded['file_path'],
                    'mime_type' => $uploaded['mime_type'],
                    'file_size' => $uploaded['file_size'],
                    'width' => $uploaded['width'],
                    'height' => $uploaded['height'],
                    'alt_text' => trim((string) ($_POST['lightbox_alt'] ?? '')) ?: $caption,
                    'folder' => 'gallery',
                    'uploaded_by' => Auth::id(),
                ]);
            } catch (\Throwable $e) {
                flash('error', 'Image upload failed: ' . $e->getMessage());
                redirect('/admin/media/gallery?album=' . $albumId);
            }
        }

        if ($mediaId <= 0) {
            flash('error', 'Please select or upload an image.');
            redirect('/admin/media/gallery?album=' . $albumId);
        }

        $data = [
            'gallery_id' => $albumId,
            'media_id' => $mediaId,
            'caption' => $caption,
            'lightbox_alt' => trim((string) ($_POST['lightbox_alt'] ?? '')) ?: $caption,
            'sort_order' => (int) ($_POST['sort_order'] ?? 0),
            'is_active' => isset($_POST['is_active']) ? 1 : 0,
        ];

        if ($itemId > 0) {
            $galleryRepo->updateItem($itemId, $data);
            (new ActivityLogRepository($schoolId))->log('gallery.item_updated', 'gallery_item', $itemId, "Updated gallery item '{$caption}'.", Auth::id());
            flash('success', 'Gallery photo updated.');
        } else {
            $newId = $galleryRepo->addItem($data);
            (new ActivityLogRepository($schoolId))->log('gallery.item_added', 'gallery_item', $newId, "Added gallery item '{$caption}'.", Auth::id());
            flash('success', 'Gallery photo added.');
        }

        redirect('/admin/media/gallery?album=' . $albumId);
    }

    public function deleteItem(string $id): void
    {
        if (!Csrf::verify($_POST['_csrf_token'] ?? null)) {
            flash('error', 'Invalid CSRF token.');
            redirect('/admin/media/gallery');
        }

        $schoolId = Auth::schoolId();
        $repo = new GalleryRepository($schoolId);
        $itemId = (int) $id;
        $item = $repo->findItemById($itemId);
        $albumId = (int) ($item['gallery_id'] ?? 0);

        $repo->deleteItem($itemId);
        (new ActivityLogRepository($schoolId))->log('gallery.item_deleted', 'gallery_item', $itemId, "Deleted gallery item #{$itemId}.", Auth::id());
        flash('success', 'Gallery photo removed.');
        redirect('/admin/media/gallery' . ($albumId > 0 ? '?album=' . $albumId : ''));
    }
}
