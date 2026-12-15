<?php

declare(strict_types=1);

use App\Controllers\Admin\AcademicsController;
use App\Controllers\Admin\ActivityController;
use App\Controllers\Admin\ActivityLogController;
use App\Controllers\Admin\AnnouncementController;
use App\Controllers\Admin\ApplicationController;
use App\Controllers\Admin\AuthController;
use App\Controllers\Admin\DashboardController;
use App\Controllers\Admin\DownloadController;
use App\Controllers\Admin\EnquiryController;
use App\Controllers\Admin\GalleryController;
use App\Controllers\Admin\HomeContentController;
use App\Controllers\Admin\InfrastructureController;
use App\Controllers\Admin\LeadershipController;
use App\Controllers\Admin\MediaController;
use App\Controllers\Admin\PageBuilderController;
use App\Controllers\Admin\PageContentController;
use App\Controllers\Admin\ProfileController;
use App\Controllers\Admin\RoleController;
use App\Controllers\Admin\SettingsController;
use App\Controllers\Admin\UserController;
use App\Controllers\Site\FormController;
use App\Controllers\Site\PageController;
use App\Core\Auth;
use App\Core\Router;

$requestUri = $_SERVER['REQUEST_URI'] ?? '/';
$requestPath = (string) parse_url($requestUri, PHP_URL_PATH);

// Map legacy CSS reference /assets/images/* -> public/images/* for PHP built-in server
if (preg_match('#^/assets/images/(.+)$#', $requestPath, $m)) {
    $mapped = __DIR__ . '/images/' . basename($m[1]);
    if (is_file($mapped)) {
        $ext = strtolower(pathinfo($mapped, PATHINFO_EXTENSION));
        $mimeMap = [
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'webp' => 'image/webp',
            'avif' => 'image/avif',
            'gif' => 'image/gif',
            'svg' => 'image/svg+xml',
        ];
        header('Content-Type: ' . ($mimeMap[$ext] ?? 'application/octet-stream'));
        readfile($mapped);
        exit;
    }
}

// Let PHP's built-in server serve existing static files directly
if (PHP_SAPI === 'cli-server') {
    $staticFile = __DIR__ . $requestPath;
    if ($requestPath !== '/' && is_file($staticFile)) {
        return false;
    }
}

$vendorAutoload = dirname(__DIR__) . '/vendor/autoload.php';
if (is_file($vendorAutoload)) {
    require $vendorAutoload;
} else {
    require dirname(__DIR__) . '/app/Core/helpers.php';
    spl_autoload_register(static function (string $class): void {
        if (str_starts_with($class, 'App\\')) {
            $relative = str_replace('\\', '/', substr($class, 4));
            $file = dirname(__DIR__) . '/app/' . $relative . '.php';
            if (is_file($file)) {
                require $file;
            }
        }
    });
}

date_default_timezone_set((string) config('app.timezone', 'Asia/Kolkata'));

if ((bool) config('app.debug', false)) {
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '0');
    error_reporting(E_ALL);
}

set_exception_handler(static function (\Throwable $e): void {
    log_error($e->getMessage(), ['file' => $e->getFile(), 'line' => $e->getLine()]);
    http_response_code(500);
    if ((bool) config('app.debug', false)) {
        echo '<pre>' . e((string) $e) . '</pre>';
    } else {
        echo 'An unexpected error occurred. Please try again later.';
    }
});

Auth::startSession();

if (!headers_sent()) {
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('Referrer-Policy: strict-origin-when-cross-origin');
}

$router = new Router();

// Legacy .html -> clean URL 301 redirects
$router->redirect301('/index.html', '/');
$router->redirect301('/about.html', '/about');
$router->redirect301('/academics.html', '/academics');
$router->redirect301('/academics/pre-primary.html', '/academics/pre-primary');
$router->redirect301('/academics/primary.html', '/academics/primary');
$router->redirect301('/academics/secondary.html', '/academics/secondary');
$router->redirect301('/academics/higher-secondary.html', '/academics/higher-secondary');
$router->redirect301('/infrastructure.html', '/infrastructure');
$router->redirect301('/extracurricular.html', '/extracurricular');
$router->redirect301('/admission.html', '/admission');
$router->redirect301('/join-the-team.html', '/join-the-team');
$router->redirect301('/privacy-policy.html', '/privacy-policy');
$router->redirect301('/terms-of-service.html', '/terms-of-service');

// Public website clean URL routes
$router->get('/', [PageController::class, 'home']);
$router->get('/about', [PageController::class, 'about']);
$router->get('/academics', [PageController::class, 'academics']);
$router->get('/academics/{slug}', [PageController::class, 'academicLevel']);
$router->get('/infrastructure', [PageController::class, 'infrastructure']);
$router->get('/extracurricular', [PageController::class, 'extracurricular']);
$router->get('/admission', [PageController::class, 'admission']);
$router->post('/admission/submit', [FormController::class, 'submitAdmission']);
$router->get('/join-the-team', [PageController::class, 'joinTheTeam']);
$router->post('/join-the-team/submit', [FormController::class, 'submitCareer']);
$router->get('/privacy-policy', [PageController::class, 'privacyPolicy']);
$router->get('/terms-of-service', [PageController::class, 'termsOfService']);

// Admin Auth routes
$guest = static fn (): bool => Auth::guestOnly();
$router->get('/admin/login', [AuthController::class, 'showLogin'], [$guest]);
$router->post('/admin/login', [AuthController::class, 'login'], [$guest]);
$router->get('/admin/forgot-password', [AuthController::class, 'showForgotPassword'], [$guest]);
$router->post('/admin/forgot-password', [AuthController::class, 'sendResetLink'], [$guest]);
$router->get('/admin/reset-password', [AuthController::class, 'showResetPassword'], [$guest]);
$router->post('/admin/reset-password', [AuthController::class, 'resetPassword'], [$guest]);
$router->post('/admin/logout', [AuthController::class, 'logout']);

// Admin Protected routes with router-level RBAC middleware
$require = static fn (?string $perm = null): callable => static fn (): bool => Auth::requireAuth($perm);

$router->get('/admin', [DashboardController::class, 'index'], [$require('dashboard.view')]);
$router->get('/admin/profile', [ProfileController::class, 'show'], [$require(null)]);
$router->post('/admin/profile', [ProfileController::class, 'update'], [$require(null)]);
$router->post('/admin/profile/password', [ProfileController::class, 'updatePassword'], [$require(null)]);

$stubRoute = static fn (string $heading, string $subtitle): callable => static function () use ($heading, $subtitle): void {
    (new DashboardController())->stub($heading, $subtitle);
};

$router->get('/admin/content', [PageContentController::class, 'index'], [$require('content.view')]);
$router->get('/admin/announcements', [AnnouncementController::class, 'index'], [$require('content.view')]);
$router->post('/admin/announcements/save', [AnnouncementController::class, 'save'], [$require('content.edit')]);
$router->post('/admin/announcements/{id}/delete', [AnnouncementController::class, 'delete'], [$require('content.edit')]);

$router->get('/admin/content/home', [HomeContentController::class, 'index'], [$require('content.view')]);
$router->post('/admin/content/home/section', [HomeContentController::class, 'saveSection'], [$require('content.edit')]);
$router->post('/admin/content/home/facility', [HomeContentController::class, 'saveFacility'], [$require('content.edit')]);
$router->post('/admin/content/home/facility/{id}/delete', [HomeContentController::class, 'deleteFacility'], [$require('content.edit')]);
$router->post('/admin/content/home/gallery', [HomeContentController::class, 'saveGalleryItem'], [$require('content.edit')]);
$router->post('/admin/content/home/gallery/{id}/delete', [HomeContentController::class, 'deleteGalleryItem'], [$require('content.edit')]);

$router->get('/admin/content/pages', [PageContentController::class, 'index'], [$require('content.view')]);
$router->post('/admin/content/pages/save', [PageContentController::class, 'savePage'], [$require('content.edit')]);
$router->post('/admin/content/pages/section', [PageContentController::class, 'saveSection'], [$require('content.edit')]);
$router->post('/admin/content/pages/section/{id}/delete', [PageContentController::class, 'deleteSection'], [$require('content.edit')]);

$router->get('/admin/content/academics', [AcademicsController::class, 'index'], [$require('content.view')]);
$router->get('/admin/content/academics/{id}/edit', [AcademicsController::class, 'edit'], [$require('content.view')]);
$router->post('/admin/content/academics/{id}/edit', [AcademicsController::class, 'update'], [$require('content.edit')]);

$router->get('/admin/content/facilities', [InfrastructureController::class, 'index'], [$require('content.view')]);
$router->post('/admin/content/facilities/save', [InfrastructureController::class, 'save'], [$require('content.edit')]);
$router->post('/admin/content/facilities/{id}/delete', [InfrastructureController::class, 'delete'], [$require('content.edit')]);

$router->get('/admin/content/activities', [ActivityController::class, 'index'], [$require('content.view')]);
$router->post('/admin/content/activities/save', [ActivityController::class, 'save'], [$require('content.edit')]);
$router->post('/admin/content/activities/{id}/delete', [ActivityController::class, 'delete'], [$require('content.edit')]);

$router->get('/admin/content/leadership', [LeadershipController::class, 'index'], [$require('content.view')]);
$router->post('/admin/content/leadership/save', [LeadershipController::class, 'save'], [$require('content.edit')]);
$router->post('/admin/content/leadership/{id}/delete', [LeadershipController::class, 'delete'], [$require('content.edit')]);

$router->get('/admin/content/builder', [PageBuilderController::class, 'index'], [$require('content.view')]);
$router->post('/admin/content/builder/create', [PageBuilderController::class, 'create'], [$require('content.edit')]);
$router->post('/admin/content/builder/{id}/duplicate', [PageBuilderController::class, 'duplicate'], [$require('content.edit')]);
$router->post('/admin/content/builder/{id}/delete', [PageBuilderController::class, 'delete'], [$require('content.edit')]);
$router->get('/admin/content/builder/{id}', [PageBuilderController::class, 'edit'], [$require('content.view')]);
$router->post('/admin/content/builder/{id}/settings', [PageBuilderController::class, 'saveSettings'], [$require('content.edit')]);
$router->post('/admin/content/builder/{id}/sections/add', [PageBuilderController::class, 'addSection'], [$require('content.edit')]);
$router->post('/admin/content/builder/{id}/sections/{sectionId}/save', [PageBuilderController::class, 'saveSection'], [$require('content.edit')]);
$router->post('/admin/content/builder/{id}/sections/{sectionId}/toggle', [PageBuilderController::class, 'toggleSection'], [$require('content.edit')]);
$router->post('/admin/content/builder/{id}/sections/{sectionId}/duplicate', [PageBuilderController::class, 'duplicateSection'], [$require('content.edit')]);
$router->post('/admin/content/builder/{id}/sections/{sectionId}/delete', [PageBuilderController::class, 'deleteSection'], [$require('content.edit')]);

$router->get('/admin/media', [MediaController::class, 'index'], [$require('media.view')]);
$router->get('/admin/media/picker.json', [MediaController::class, 'pickerJson'], [$require('media.view')]);
$router->post('/admin/media/upload', [MediaController::class, 'upload'], [$require('media.manage')]);
$router->post('/admin/media/{id}/update', [MediaController::class, 'update'], [$require('media.manage')]);
$router->post('/admin/media/{id}/delete', [MediaController::class, 'delete'], [$require('media.manage')]);

$router->get('/admin/media/gallery', [GalleryController::class, 'index'], [$require('media.view')]);
$router->post('/admin/media/gallery/album', [GalleryController::class, 'saveAlbum'], [$require('media.manage')]);
$router->post('/admin/media/gallery/album/{id}/delete', [GalleryController::class, 'deleteAlbum'], [$require('media.manage')]);
$router->post('/admin/media/gallery/item', [GalleryController::class, 'saveItem'], [$require('media.manage')]);
$router->post('/admin/media/gallery/item/{id}/delete', [GalleryController::class, 'deleteItem'], [$require('media.manage')]);

$router->get('/admin/media/downloads', [DownloadController::class, 'index'], [$require('media.view')]);
$router->post('/admin/media/downloads/save', [DownloadController::class, 'save'], [$require('media.manage')]);
$router->post('/admin/media/downloads/{id}/toggle', [DownloadController::class, 'toggle'], [$require('media.manage')]);
$router->post('/admin/media/downloads/{id}/delete', [DownloadController::class, 'delete'], [$require('media.manage')]);

$router->get('/admin/settings/school', [SettingsController::class, 'school'], [$require('settings.edit')]);
$router->post('/admin/settings/school', [SettingsController::class, 'updateSchool'], [$require('settings.edit')]);
$router->get('/admin/settings/menus', [SettingsController::class, 'menus'], [$require('settings.edit')]);
$router->post('/admin/settings/menus/save', [SettingsController::class, 'saveMenu'], [$require('settings.edit')]);
$router->post('/admin/settings/menus/{id}/delete', [SettingsController::class, 'deleteMenu'], [$require('settings.edit')]);
$router->get('/admin/settings/seo', [SettingsController::class, 'seo'], [$require('settings.edit')]);
$router->post('/admin/settings/seo', [SettingsController::class, 'updateSeo'], [$require('settings.edit')]);
$router->post('/admin/settings/seo/page/{id}', [SettingsController::class, 'updatePageSeo'], [$require('settings.edit')]);

$router->get('/admin/enquiries', [EnquiryController::class, 'index'], [$require('enquiries.view')]);
$router->get('/admin/enquiries/export.csv', [EnquiryController::class, 'exportCsv'], [$require('enquiries.view')]);
$router->get('/admin/enquiries/{id}', [EnquiryController::class, 'show'], [$require('enquiries.view')]);
$router->post('/admin/enquiries/{id}', [EnquiryController::class, 'update'], [$require('enquiries.edit')]);
$router->post('/admin/enquiries/{id}/delete', [EnquiryController::class, 'delete'], [$require('enquiries.edit')]);

$router->get('/admin/applications', [ApplicationController::class, 'index'], [$require('applications.view')]);
$router->get('/admin/applications/export.csv', [ApplicationController::class, 'exportCsv'], [$require('applications.view')]);
$router->get('/admin/applications/{id}', [ApplicationController::class, 'show'], [$require('applications.view')]);
$router->get('/admin/applications/{id}/resume', [ApplicationController::class, 'downloadResume'], [$require('applications.view')]);
$router->post('/admin/applications/{id}', [ApplicationController::class, 'update'], [$require('applications.edit')]);
$router->post('/admin/applications/{id}/delete', [ApplicationController::class, 'delete'], [$require('applications.edit')]);

$router->get('/admin/users', [UserController::class, 'index'], [$require('users.view')]);
$router->get('/admin/users/create', [UserController::class, 'create'], [$require('users.create')]);
$router->post('/admin/users/create', [UserController::class, 'store'], [$require('users.create')]);
$router->get('/admin/users/{id}/edit', [UserController::class, 'edit'], [$require('users.edit')]);
$router->post('/admin/users/{id}/edit', [UserController::class, 'update'], [$require('users.edit')]);
$router->post('/admin/users/{id}/delete', [UserController::class, 'destroy'], [$require('users.delete')]);

$router->get('/admin/roles', [RoleController::class, 'index'], [$require('roles.view')]);
$router->get('/admin/roles/{id}/edit', [RoleController::class, 'edit'], [$require('roles.edit')]);
$router->post('/admin/roles/{id}/edit', [RoleController::class, 'update'], [$require('roles.edit')]);

$router->get('/admin/logs', [ActivityLogController::class, 'index'], [$require('logs.view')]);

$router->get('/sitemap.xml', [PageController::class, 'sitemap']);
$router->get('/robots.txt', [PageController::class, 'robots']);

// Custom dynamic pages created in Page Builder (must be last route before 404)
$router->get('/{slug}', [PageController::class, 'customPage']);

$router->setNotFound([PageController::class, 'notFound']);

$router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', $requestUri);
