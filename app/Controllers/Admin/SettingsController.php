<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Upload;
use App\Core\Validator;
use App\Core\View;
use App\Repositories\ActivityLogRepository;
use App\Repositories\DownloadRepository;
use App\Repositories\MediaRepository;
use App\Repositories\MenuRepository;
use App\Repositories\PageRepository;
use App\Repositories\SchoolRepository;
use App\Repositories\SettingRepository;

final class SettingsController
{
    public function school(): void
    {
        $schoolId = Auth::schoolId();
        $school = (new SchoolRepository())->findById($schoolId);
        $settings = (new SettingRepository($schoolId))->allAsMap();

        echo View::render('admin/screens/settings/school', [
            'pageTitle' => 'School Profile – KG Schools Admin',
            'school' => $school ?? [],
            'settings' => $settings,
        ], 'admin/layouts/main');
    }

    public function updateSchool(): void
    {
        if (!Csrf::verify($_POST['_csrf_token'] ?? null)) {
            flash('error', 'Invalid CSRF token.');
            redirect('/admin/settings/school');
        }

        $schoolId = Auth::schoolId();
        $schoolRepo = new SchoolRepository();
        $settingRepo = new SettingRepository($schoolId);
        $mediaRepo = new MediaRepository($schoolId);
        $school = $schoolRepo->findById($schoolId);
        if ($school === null) {
            flash('error', 'School record not found.');
            redirect('/admin/settings/school');
        }

        $shortName = trim((string) ($_POST['short_name'] ?? ''));
        $name = trim((string) ($_POST['name'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));

        $validator = new Validator();
        if (!$validator->validate([
            'short_name' => $shortName,
            'name' => $name,
            'email' => $email,
        ], [
            'short_name' => 'required|max:100',
            'name' => 'required|max:200',
            'email' => 'required|email|max:150',
        ])) {
            flash('error', 'Please provide valid school short name, full name, and email.');
            redirect('/admin/settings/school');
        }

        $logoPath = (string) ($school['logo_path'] ?? 'images/logo.png');
        if (!empty($_FILES['logo_file']['name']) && ($_FILES['logo_file']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            try {
                $uploaded = Upload::storeImage($_FILES['logo_file'], 'branding');
                $mediaRepo->create([
                    'filename' => $uploaded['filename'],
                    'original_name' => $uploaded['original_name'],
                    'file_path' => $uploaded['file_path'],
                    'mime_type' => $uploaded['mime_type'],
                    'file_size' => $uploaded['file_size'],
                    'width' => $uploaded['width'],
                    'height' => $uploaded['height'],
                    'alt_text' => $shortName . ' Logo',
                    'folder' => 'branding',
                    'uploaded_by' => Auth::id(),
                ]);
                $logoPath = $uploaded['file_path'];
            } catch (\Throwable $e) {
                flash('error', 'Logo upload failed: ' . $e->getMessage());
                redirect('/admin/settings/school');
            }
        }

        $faviconPath = (string) ($settingRepo->get('favicon_path') ?? $logoPath);
        if (!empty($_FILES['favicon_file']['name']) && ($_FILES['favicon_file']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            try {
                $uploaded = Upload::storeImage($_FILES['favicon_file'], 'branding');
                $mediaRepo->create([
                    'filename' => $uploaded['filename'],
                    'original_name' => $uploaded['original_name'],
                    'file_path' => $uploaded['file_path'],
                    'mime_type' => $uploaded['mime_type'],
                    'file_size' => $uploaded['file_size'],
                    'width' => $uploaded['width'],
                    'height' => $uploaded['height'],
                    'alt_text' => $shortName . ' Favicon',
                    'folder' => 'branding',
                    'uploaded_by' => Auth::id(),
                ]);
                $faviconPath = $uploaded['file_path'];
            } catch (\Throwable $e) {
                flash('error', 'Favicon upload failed: ' . $e->getMessage());
                redirect('/admin/settings/school');
            }
        }

        $brochureUrl = trim((string) ($_POST['brochure_url'] ?? ''));
        if (!empty($_FILES['brochure_file']['name']) && ($_FILES['brochure_file']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            try {
                $uploaded = Upload::storeDocument($_FILES['brochure_file'], 'documents');
                $mediaRepo->create([
                    'filename' => $uploaded['filename'],
                    'original_name' => $uploaded['original_name'],
                    'file_path' => $uploaded['file_path'],
                    'mime_type' => $uploaded['mime_type'],
                    'file_size' => $uploaded['file_size'],
                    'alt_text' => $shortName . ' Brochure PDF',
                    'folder' => 'documents',
                    'uploaded_by' => Auth::id(),
                ]);
                $brochureUrl = '/' . $uploaded['file_path'];
            } catch (\Throwable $e) {
                flash('error', 'Brochure PDF upload failed: ' . $e->getMessage());
                redirect('/admin/settings/school');
            }
        }

        $schoolRepo->update($schoolId, [
            'short_name' => $shortName,
            'name' => $name,
            'address' => trim((string) ($_POST['address'] ?? '')),
            'phone_primary' => trim((string) ($_POST['phone_primary'] ?? '')),
            'phone_secondary' => trim((string) ($_POST['phone_secondary'] ?? '')),
            'email' => $email,
            'whatsapp_number' => trim((string) ($_POST['whatsapp_number'] ?? '')),
            'map_embed_url' => trim((string) ($_POST['map_embed_url'] ?? '')),
            'logo_path' => $logoPath,
            'brochure_url' => $brochureUrl,
            'parent_app_url' => trim((string) ($_POST['parent_app_url'] ?? '')),
        ]);

        if ($brochureUrl !== '') {
            (new DownloadRepository($schoolId))->updateUrlBySlug('school-brochure', $brochureUrl);
        }

        $settingRepo->set('brand_subtitle', trim((string) ($_POST['brand_subtitle'] ?? '')), 'general');
        $settingRepo->set('favicon_path', $faviconPath, 'general');
        $settingRepo->set('header_cta_label', trim((string) ($_POST['header_cta_label'] ?? 'Admission Open')), 'general');
        $settingRepo->set('header_cta_url', trim((string) ($_POST['header_cta_url'] ?? '/admission')), 'general');
        $settingRepo->set('footer_about', trim((string) ($_POST['footer_about'] ?? '')), 'general');
        $settingRepo->set('copyright_text', trim((string) ($_POST['copyright_text'] ?? '')), 'general');

        $settingRepo->set('facebook_url', trim((string) ($_POST['facebook_url'] ?? '#')), 'social');
        $settingRepo->set('instagram_url', trim((string) ($_POST['instagram_url'] ?? '#')), 'social');
        $settingRepo->set('youtube_url', trim((string) ($_POST['youtube_url'] ?? '#')), 'social');
        $settingRepo->set('whatsapp_url', trim((string) ($_POST['whatsapp_url'] ?? '')), 'social');
        $settingRepo->set('playstore_url', trim((string) ($_POST['parent_app_url'] ?? '')), 'social');

        (new ActivityLogRepository($schoolId))->log(
            'settings.school_updated',
            'school',
            $schoolId,
            'Updated school profile, contact, social, brochure, and footer settings.',
            Auth::id()
        );

        flash('success', 'School profile and site settings updated.');
        redirect('/admin/settings/school');
    }

    public function menus(): void
    {
        $schoolId = Auth::schoolId();
        $menuRepo = new MenuRepository($schoolId);

        $editId = isset($_GET['edit']) ? (int) $_GET['edit'] : 0;
        $editItem = $editId > 0 ? $menuRepo->findById($editId) : null;

        echo View::render('admin/screens/settings/menus', [
            'pageTitle' => 'Menus – KG Schools Admin',
            'headerItems' => $menuRepo->allFlatByLocation('header'),
            'footerItems' => $menuRepo->allFlatByLocation('footer'),
            'headerParents' => $menuRepo->topLevelByLocation('header'),
            'editItem' => $editItem,
        ], 'admin/layouts/main');
    }

    public function saveMenu(): void
    {
        if (!Csrf::verify($_POST['_csrf_token'] ?? null)) {
            flash('error', 'Invalid CSRF token.');
            redirect('/admin/settings/menus');
        }

        $schoolId = Auth::schoolId();
        $menuRepo = new MenuRepository($schoolId);

        $id = (int) ($_POST['id'] ?? 0);
        $location = ($_POST['location'] ?? 'header') === 'footer' ? 'footer' : 'header';
        $parentId = !empty($_POST['parent_id']) && $location === 'header' ? (int) $_POST['parent_id'] : null;
        $label = trim((string) ($_POST['label'] ?? ''));
        $url = trim((string) ($_POST['url'] ?? ''));
        $target = ($_POST['target'] ?? '_self') === '_blank' ? '_blank' : '_self';
        $sortOrder = (int) ($_POST['sort_order'] ?? 0);
        $isActive = isset($_POST['is_active']) ? 1 : 0;

        if ($label === '' || $url === '') {
            flash('error', 'Menu label and URL are required.');
            redirect('/admin/settings/menus');
        }

        if ($id > 0 && $parentId === $id) {
            $parentId = null;
        }

        $data = [
            'location' => $location,
            'parent_id' => $parentId,
            'label' => $label,
            'url' => $url,
            'target' => $target,
            'sort_order' => $sortOrder,
            'is_active' => $isActive,
        ];

        if ($id > 0) {
            $menuRepo->update($id, $data);
            $logMsg = "Updated {$location} menu item '{$label}'.";
            $entityId = $id;
        } else {
            $entityId = $menuRepo->create($data);
            $logMsg = "Created {$location} menu item '{$label}'.";
        }

        (new ActivityLogRepository($schoolId))->log('menu.saved', 'menu', $entityId, $logMsg, Auth::id());
        flash('success', 'Menu item saved.');
        redirect('/admin/settings/menus');
    }

    public function deleteMenu(string $id): void
    {
        if (!Csrf::verify($_POST['_csrf_token'] ?? null)) {
            flash('error', 'Invalid CSRF token.');
            redirect('/admin/settings/menus');
        }

        $schoolId = Auth::schoolId();
        $menuRepo = new MenuRepository($schoolId);
        $item = $menuRepo->findById((int) $id);
        if ($item !== null) {
            $menuRepo->delete((int) $id);
            (new ActivityLogRepository($schoolId))->log(
                'menu.deleted',
                'menu',
                (int) $id,
                "Deleted {$item['location']} menu item '{$item['label']}'.",
                Auth::id()
            );
            flash('success', 'Menu item deleted.');
        }

        redirect('/admin/settings/menus');
    }

    public function seo(): void
    {
        $schoolId = Auth::schoolId();
        $settings = (new SettingRepository($schoolId))->allAsMap();
        $pages = (new PageRepository($schoolId))->all();
        $mediaList = (new MediaRepository($schoolId))->images();

        echo View::render('admin/screens/settings/seo', [
            'pageTitle' => 'SEO Settings – KG Schools Admin',
            'settings' => $settings,
            'pages' => $pages,
            'mediaList' => $mediaList,
        ], 'admin/layouts/main');
    }

    public function updatePageSeo(string $id): void
    {
        if (!Csrf::verify($_POST['_csrf_token'] ?? null)) {
            flash('error', 'Invalid CSRF token.');
            redirect('/admin/settings/seo');
        }

        $schoolId = Auth::schoolId();
        $pageId = (int) $id;
        $pageRepo = new PageRepository($schoolId);
        $page = $pageRepo->findById($pageId);

        if ($page === null) {
            flash('error', 'Page not found.');
            redirect('/admin/settings/seo');
        }

        $ogImagePath = trim((string) ($_POST['og_image_path'] ?? ''));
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
                    'alt_text' => $page['title'] . ' social share image',
                    'folder' => 'seo',
                    'uploaded_by' => Auth::id(),
                ]);
                $ogImagePath = $uploaded['file_path'];
            } catch (\Throwable $e) {
                flash('error', 'Social image upload failed: ' . $e->getMessage());
                redirect('/admin/settings/seo');
            }
        }

        $pageRepo->updateSeoFields(
            $pageId,
            trim((string) ($_POST['meta_title'] ?? '')),
            trim((string) ($_POST['meta_description'] ?? '')),
            $ogImagePath !== '' ? $ogImagePath : null
        );

        (new ActivityLogRepository($schoolId))->log('seo.page_updated', 'page', $pageId, "Updated SEO metadata for '{$page['title']}'.", Auth::id());
        flash('success', "SEO metadata updated for '{$page['title']}'.");
        redirect('/admin/settings/seo');
    }

    public function updateSeo(): void
    {
        if (!Csrf::verify($_POST['_csrf_token'] ?? null)) {
            flash('error', 'Invalid CSRF token.');
            redirect('/admin/settings/seo');
        }

        $schoolId = Auth::schoolId();
        $settingRepo = new SettingRepository($schoolId);

        $settingRepo->set('seo_default_title', trim((string) ($_POST['seo_default_title'] ?? '')), 'seo');
        $settingRepo->set('seo_default_description', trim((string) ($_POST['seo_default_description'] ?? '')), 'seo');
        $settingRepo->set('designed_by_label', trim((string) ($_POST['designed_by_label'] ?? 'vijayantech')), 'general');
        $settingRepo->set('designed_by_url', trim((string) ($_POST['designed_by_url'] ?? 'https://vijayantech.com/')), 'general');

        (new ActivityLogRepository($schoolId))->log(
            'settings.seo_updated',
            'school',
            $schoolId,
            'Updated SEO defaults and footer attribution.',
            Auth::id()
        );

        flash('success', 'SEO settings updated.');
        redirect('/admin/settings/seo');
    }
}
