<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Upload;
use App\Core\View;
use App\Repositories\ActivityLogRepository;
use App\Repositories\FacilityRepository;
use App\Repositories\GalleryRepository;
use App\Repositories\MediaRepository;
use App\Repositories\PageRepository;

final class HomeContentController
{
    public function index(): void
    {
        $schoolId = Auth::schoolId();
        $pageRepo = new PageRepository($schoolId);
        $homePage = $pageRepo->findBySlugForAdmin('home');
        $facilities = (new FacilityRepository($schoolId))->forHome();
        $allFacilities = (new FacilityRepository($schoolId))->all();
        $galleryRepo = new GalleryRepository($schoolId);
        $gallery = $galleryRepo->findWithItemsBySlug('home-student-life');
        $galleryItems = $gallery !== null ? $galleryRepo->allItemsByGalleryId((int) $gallery['id']) : [];
        $mediaList = (new MediaRepository($schoolId))->all();

        $editFacilityId = isset($_GET['edit_facility']) ? (int) $_GET['edit_facility'] : 0;
        $editGalleryId = isset($_GET['edit_gallery']) ? (int) $_GET['edit_gallery'] : 0;

        echo View::render('admin/screens/content/home', [
            'pageTitle' => 'Home Page – KG Schools Admin',
            'sections' => $homePage['sections'] ?? [],
            'facilities' => array_values(array_filter($allFacilities, static fn (array $f): bool => (int) $f['show_on_home'] === 1)),
            'editFacility' => $editFacilityId > 0 ? (new FacilityRepository($schoolId))->findById($editFacilityId) : null,
            'gallery' => $gallery,
            'galleryItems' => $galleryItems,
            'editGalleryItem' => $editGalleryId > 0 ? $galleryRepo->findItemById($editGalleryId) : null,
            'mediaList' => $mediaList,
            'homeFacilityCount' => count($facilities),
        ], 'admin/layouts/main');
    }

    public function saveSection(): void
    {
        if (!Csrf::verify($_POST['_csrf_token'] ?? null)) {
            flash('error', 'Invalid CSRF token.');
            redirect('/admin/content/home');
        }

        $schoolId = Auth::schoolId();
        $pageRepo = new PageRepository($schoolId);
        $sectionId = (int) ($_POST['id'] ?? 0);
        $section = $pageRepo->findSectionById($sectionId);

        if ($section === null) {
            flash('error', 'Home section not found.');
            redirect('/admin/content/home');
        }

        $imageId = !empty($_POST['image_id']) ? (int) $_POST['image_id'] : ($section['image_id'] !== null ? (int) $section['image_id'] : null);
        if (!empty($_FILES['image_file']['name']) && ($_FILES['image_file']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            try {
                $uploaded = Upload::storeImage($_FILES['image_file'], 'home');
                $imageId = (new MediaRepository($schoolId))->create([
                    'filename' => $uploaded['filename'],
                    'original_name' => $uploaded['original_name'],
                    'file_path' => $uploaded['file_path'],
                    'mime_type' => $uploaded['mime_type'],
                    'file_size' => $uploaded['file_size'],
                    'width' => $uploaded['width'],
                    'height' => $uploaded['height'],
                    'alt_text' => trim((string) ($_POST['title'] ?? 'Home section image')),
                    'folder' => 'home',
                    'uploaded_by' => Auth::id(),
                ]);
            } catch (\Throwable $e) {
                flash('error', 'Image upload failed: ' . $e->getMessage());
                redirect('/admin/content/home');
            }
        }

        $extra = $section['extra'] ?? [];
        if ($section['section_key'] === 'hero') {
            $extra['secondary_cta_label'] = trim((string) ($_POST['secondary_cta_label'] ?? ''));
            $extra['secondary_cta_url'] = trim((string) ($_POST['secondary_cta_url'] ?? ''));
        }

        $bodyHtml = isset($_POST['body_html']) ? purify_html((string) $_POST['body_html']) : ($section['body_html'] ?? null);

        $pageRepo->updateSection($sectionId, [
            'eyebrow' => ($eb = trim((string) ($_POST['eyebrow'] ?? ''))) !== '' ? $eb : null,
            'title' => ($t = trim((string) ($_POST['title'] ?? ''))) !== '' ? $t : null,
            'subtitle' => ($sub = trim((string) ($_POST['subtitle'] ?? ''))) !== '' ? $sub : null,
            'body_html' => $bodyHtml,
            'image_id' => $imageId,
            'cta_label' => ($cl = trim((string) ($_POST['cta_label'] ?? ''))) !== '' ? $cl : null,
            'cta_url' => ($cu = trim((string) ($_POST['cta_url'] ?? ''))) !== '' ? $cu : null,
            'extra' => $extra !== [] ? $extra : null,
            'sort_order' => (int) ($_POST['sort_order'] ?? $section['sort_order']),
            'is_active' => isset($_POST['is_active']) ? 1 : 0,
        ]);

        (new ActivityLogRepository($schoolId))->log(
            'home.section_updated',
            'page_section',
            $sectionId,
            "Updated home section '{$section['section_key']}'.",
            Auth::id()
        );

        flash('success', 'Home section updated.');
        redirect('/admin/content/home');
    }

    public function saveFacility(): void
    {
        if (!Csrf::verify($_POST['_csrf_token'] ?? null)) {
            flash('error', 'Invalid CSRF token.');
            redirect('/admin/content/home');
        }

        $schoolId = Auth::schoolId();
        $repo = new FacilityRepository($schoolId);
        $id = (int) ($_POST['id'] ?? 0);
        $title = trim((string) ($_POST['title'] ?? ''));

        if ($title === '') {
            flash('error', 'Facility card title is required.');
            redirect('/admin/content/home');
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
                flash('error', 'Facility image upload failed: ' . $e->getMessage());
                redirect('/admin/content/home');
            }
        }

        $data = [
            'title' => $title,
            'summary' => trim((string) ($_POST['summary'] ?? '')),
            'image_id' => $imageId,
            'image_contain' => isset($_POST['image_contain']) ? 1 : 0,
            'show_on_home' => 1,
            'sort_order' => (int) ($_POST['sort_order'] ?? 0),
            'is_active' => isset($_POST['is_active']) ? 1 : 0,
        ];

        if ($existing !== null) {
            $repo->updateHomeCard($id, $data);
            $entityId = $id;
        } else {
            $slug = trim(preg_replace('/[^a-z0-9]+/', '-', strtolower($title)) ?? 'facility', '-') . '-' . time();
            $data['slug'] = $slug;
            $entityId = $repo->create($data);
        }

        (new ActivityLogRepository($schoolId))->log('home.facility_saved', 'facility', $entityId, "Saved home facility card '{$title}'.", Auth::id());
        flash('success', 'Facility card saved.');
        redirect('/admin/content/home');
    }

    public function deleteFacility(string $id): void
    {
        if (!Csrf::verify($_POST['_csrf_token'] ?? null)) {
            flash('error', 'Invalid CSRF token.');
            redirect('/admin/content/home');
        }

        $schoolId = Auth::schoolId();
        $repo = new FacilityRepository($schoolId);
        $item = $repo->findById((int) $id);
        if ($item !== null) {
            $repo->delete((int) $id);
            (new ActivityLogRepository($schoolId))->log('home.facility_deleted', 'facility', (int) $id, "Deleted facility '{$item['title']}'.", Auth::id());
            flash('success', 'Facility card deleted.');
        }

        redirect('/admin/content/home');
    }

    public function saveGalleryItem(): void
    {
        if (!Csrf::verify($_POST['_csrf_token'] ?? null)) {
            flash('error', 'Invalid CSRF token.');
            redirect('/admin/content/home');
        }

        $schoolId = Auth::schoolId();
        $galleryRepo = new GalleryRepository($schoolId);
        $gallery = $galleryRepo->findWithItemsBySlug('home-student-life');
        if ($gallery === null) {
            flash('error', 'Student life gallery not found.');
            redirect('/admin/content/home');
        }

        $id = (int) ($_POST['id'] ?? 0);
        $caption = trim((string) ($_POST['caption'] ?? ''));
        if ($caption === '') {
            flash('error', 'Gallery caption is required.');
            redirect('/admin/content/home');
        }

        $existing = $id > 0 ? $galleryRepo->findItemById($id) : null;
        $mediaId = !empty($_POST['media_id']) ? (int) $_POST['media_id'] : ($existing !== null ? (int) $existing['media_id'] : 0);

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
                    'alt_text' => $caption,
                    'folder' => 'gallery',
                    'uploaded_by' => Auth::id(),
                ]);
            } catch (\Throwable $e) {
                flash('error', 'Gallery image upload failed: ' . $e->getMessage());
                redirect('/admin/content/home');
            }
        }

        if ($mediaId <= 0) {
            flash('error', 'Please select or upload an image.');
            redirect('/admin/content/home');
        }

        $data = [
            'gallery_id' => (int) $gallery['id'],
            'media_id' => $mediaId,
            'caption' => $caption,
            'lightbox_alt' => trim((string) ($_POST['lightbox_alt'] ?? $caption)),
            'sort_order' => (int) ($_POST['sort_order'] ?? 0),
            'is_active' => isset($_POST['is_active']) ? 1 : 0,
        ];

        if ($existing !== null) {
            $galleryRepo->updateItem($id, $data);
            $entityId = $id;
        } else {
            $entityId = $galleryRepo->addItem($data);
        }

        (new ActivityLogRepository($schoolId))->log('home.gallery_saved', 'gallery_item', $entityId, "Saved gallery item '{$caption}'.", Auth::id());
        flash('success', 'Gallery photo saved.');
        redirect('/admin/content/home');
    }

    public function deleteGalleryItem(string $id): void
    {
        if (!Csrf::verify($_POST['_csrf_token'] ?? null)) {
            flash('error', 'Invalid CSRF token.');
            redirect('/admin/content/home');
        }

        $schoolId = Auth::schoolId();
        $galleryRepo = new GalleryRepository($schoolId);
        $item = $galleryRepo->findItemById((int) $id);
        if ($item !== null) {
            $galleryRepo->deleteItem((int) $id);
            (new ActivityLogRepository($schoolId))->log('home.gallery_deleted', 'gallery_item', (int) $id, "Deleted gallery item '{$item['caption']}'.", Auth::id());
            flash('success', 'Gallery photo deleted.');
        }

        redirect('/admin/content/home');
    }
}
