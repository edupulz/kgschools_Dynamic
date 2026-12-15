<?php

declare(strict_types=1);

use App\Core\Auth;
use App\Core\Csrf;
use App\Repositories\AdmissionEnquiryRepository;

$currentUser = Auth::user();
$currentPath = (string) parse_url($_SERVER['REQUEST_URI'] ?? '/admin', PHP_URL_PATH);
$pageTitle = $pageTitle ?? 'Dashboard – KG Schools Admin';

$initials = 'AU';
if (!empty($currentUser['name'])) {
    $parts = preg_split('/\s+/', trim((string) $currentUser['name'])) ?: [];
    $initials = strtoupper(substr($parts[0] ?? 'A', 0, 1) . substr($parts[1] ?? '', 0, 1));
}

$newEnquiryBadge = 0;
if (Auth::hasPermission('enquiries.view')) {
    try {
        $newEnquiryBadge = (new AdmissionEnquiryRepository(Auth::schoolId()))->countByStatus('new');
    } catch (\Throwable) {
        $newEnquiryBadge = 0;
    }
}

$isActive = static function (string $path, bool $exact = false) use ($currentPath): string {
    if ($exact) {
        return $currentPath === $path ? 'is-active' : '';
    }
    return $currentPath === $path || str_starts_with($currentPath, $path . '/') ? 'is-active' : '';
};

$canMainEnquiries = Auth::hasPermission('enquiries.view');
$canMainApps = Auth::hasPermission('applications.view');
$canContent = Auth::hasPermission('content.view');
$canMedia = Auth::hasPermission('media.view') || $canContent;
$canSettings = Auth::hasPermission('settings.edit');
$canUsers = Auth::hasPermission('users.view');
$canRoles = Auth::hasPermission('roles.view');
$canLogs = Auth::hasPermission('logs.view');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle) ?></title>
  <link rel="icon" type="image/png" href="<?= asset('images/logo.png') ?>">
  <link rel="stylesheet" href="<?= asset('admin-assets/admin.css') ?>">
</head>
<body>
  <div class="admin-shell">
    <div class="admin-backdrop" id="adminBackdrop"></div>

    <aside class="admin-sidebar" id="adminSidebar" aria-label="Admin Navigation">
      <div class="admin-sidebar__brand">
        <div class="admin-sidebar__logo" aria-hidden="true">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21.42 10.922a1 1 0 0 0-.019-1.838L12.83 5.18a2 2 0 0 0-1.66 0L2.6 9.08a1 1 0 0 0 0 1.832l8.57 3.908a2 2 0 0 0 1.66 0z"/><path d="M22 10v6"/><path d="M6 12.5V16a6 3 0 0 0 12 0v-3.5"/></svg>
        </div>
        <div>
          <div class="admin-sidebar__title">KG Schools</div>
          <div class="admin-sidebar__sub">Admin Panel</div>
        </div>
      </div>

      <nav class="admin-nav">
        <div class="admin-nav__group">
          <div class="admin-nav__label">Main Menu</div>
          <a href="<?= base_url('admin') ?>" class="admin-nav__item <?= $isActive('/admin', true) ?>">
            <i data-lucide="layout-grid" class="admin-nav__icon"></i>
            <span>Dashboard</span>
          </a>
<?php if ($canMainEnquiries) : ?>
          <a href="<?= base_url('admin/enquiries') ?>" class="admin-nav__item <?= $isActive('/admin/enquiries') ?>">
            <i data-lucide="user-plus" class="admin-nav__icon"></i>
            <span>Admission Enquiries</span>
          </a>
<?php endif; ?>
<?php if ($canMainApps) : ?>
          <a href="<?= base_url('admin/applications') ?>" class="admin-nav__item <?= $isActive('/admin/applications') ?>">
            <i data-lucide="briefcase" class="admin-nav__icon"></i>
            <span>Job Applications</span>
          </a>
<?php endif; ?>
<?php if ($canContent) : ?>
          <a href="<?= base_url('admin/announcements') ?>" class="admin-nav__item <?= $isActive('/admin/announcements') ?>">
            <i data-lucide="megaphone" class="admin-nav__icon"></i>
            <span>Announcements</span>
          </a>
<?php endif; ?>
        </div>

<?php if ($canContent) : ?>
        <div class="admin-nav__group">
          <div class="admin-nav__label">Website Content</div>
          <a href="<?= base_url('admin/content/home') ?>" class="admin-nav__item <?= $isActive('/admin/content/home') ?>">
            <i data-lucide="home" class="admin-nav__icon"></i>
            <span>Home Page</span>
          </a>
          <a href="<?= base_url('admin/content/pages') ?>" class="admin-nav__item <?= $isActive('/admin/content/pages') ?>">
            <i data-lucide="file-text" class="admin-nav__icon"></i>
            <span>Pages</span>
          </a>
          <a href="<?= base_url('admin/content/builder') ?>" class="admin-nav__item <?= $isActive('/admin/content/builder') ?>">
            <i data-lucide="blocks" class="admin-nav__icon"></i>
            <span>Page Builder</span>
          </a>
          <a href="<?= base_url('admin/content/academics') ?>" class="admin-nav__item <?= $isActive('/admin/content/academics') ?>">
            <i data-lucide="book-open" class="admin-nav__icon"></i>
            <span>Academics</span>
          </a>
          <a href="<?= base_url('admin/content/facilities') ?>" class="admin-nav__item <?= $isActive('/admin/content/facilities') ?>">
            <i data-lucide="building-2" class="admin-nav__icon"></i>
            <span>Facilities</span>
          </a>
          <a href="<?= base_url('admin/content/activities') ?>" class="admin-nav__item <?= $isActive('/admin/content/activities') ?>">
            <i data-lucide="trophy" class="admin-nav__icon"></i>
            <span>Activities</span>
          </a>
          <a href="<?= base_url('admin/content/leadership') ?>" class="admin-nav__item <?= $isActive('/admin/content/leadership') ?>">
            <i data-lucide="award" class="admin-nav__icon"></i>
            <span>Leadership</span>
          </a>
        </div>
<?php endif; ?>

<?php if ($canMedia) : ?>
        <div class="admin-nav__group">
          <div class="admin-nav__label">Media</div>
          <a href="<?= base_url('admin/media/gallery') ?>" class="admin-nav__item <?= $isActive('/admin/media/gallery') ?>">
            <i data-lucide="images" class="admin-nav__icon"></i>
            <span>Gallery</span>
          </a>
          <a href="<?= base_url('admin/media') ?>" class="admin-nav__item <?= $isActive('/admin/media', true) ?>">
            <i data-lucide="folder-open" class="admin-nav__icon"></i>
            <span>Media Library</span>
          </a>
          <a href="<?= base_url('admin/media/downloads') ?>" class="admin-nav__item <?= $isActive('/admin/media/downloads') ?>">
            <i data-lucide="download" class="admin-nav__icon"></i>
            <span>Downloads</span>
          </a>
        </div>
<?php endif; ?>

<?php if ($canSettings) : ?>
        <div class="admin-nav__group">
          <div class="admin-nav__label">Settings</div>
          <a href="<?= base_url('admin/settings/school') ?>" class="admin-nav__item <?= $isActive('/admin/settings/school') ?>">
            <i data-lucide="school" class="admin-nav__icon"></i>
            <span>School Profile</span>
          </a>
          <a href="<?= base_url('admin/settings/menus') ?>" class="admin-nav__item <?= $isActive('/admin/settings/menus') ?>">
            <i data-lucide="menu" class="admin-nav__icon"></i>
            <span>Menus</span>
          </a>
          <a href="<?= base_url('admin/settings/seo') ?>" class="admin-nav__item <?= $isActive('/admin/settings/seo') ?>">
            <i data-lucide="search-check" class="admin-nav__icon"></i>
            <span>SEO</span>
          </a>
        </div>
<?php endif; ?>

<?php if ($canUsers || $canRoles || $canLogs) : ?>
        <div class="admin-nav__group">
          <div class="admin-nav__label">Administration</div>
<?php if ($canUsers) : ?>
          <a href="<?= base_url('admin/users') ?>" class="admin-nav__item <?= $isActive('/admin/users') ?>">
            <i data-lucide="users" class="admin-nav__icon"></i>
            <span>Users</span>
          </a>
<?php endif; ?>
<?php if ($canRoles) : ?>
          <a href="<?= base_url('admin/roles') ?>" class="admin-nav__item <?= $isActive('/admin/roles') ?>">
            <i data-lucide="shield" class="admin-nav__icon"></i>
            <span>Roles &amp; Permissions</span>
          </a>
<?php endif; ?>
<?php if ($canLogs) : ?>
          <a href="<?= base_url('admin/logs') ?>" class="admin-nav__item <?= $isActive('/admin/logs') ?>">
            <i data-lucide="activity" class="admin-nav__icon"></i>
            <span>Audit Logs</span>
          </a>
<?php endif; ?>
        </div>
<?php endif; ?>
      </nav>
    </aside>

    <div class="admin-main">
      <header class="admin-topbar">
        <div class="admin-topbar__left">
          <button type="button" class="admin-menu-btn" id="adminMenuBtn" aria-label="Toggle sidebar">
            <i data-lucide="menu" width="18" height="18"></i>
          </button>
          <div class="admin-search">
            <i data-lucide="search" class="admin-search__icon"></i>
            <input type="search" class="admin-search__input" placeholder="Search enquiries, applications, pages..." aria-label="Search">
          </div>
        </div>

        <div class="admin-topbar__right">
          <a href="<?= base_url() ?>" target="_blank" rel="noopener noreferrer" class="admin-icon-btn" title="View Public Website" aria-label="View Public Website">
            <i data-lucide="globe" width="18" height="18"></i>
          </a>

          <a href="<?= $canMainEnquiries ? base_url('admin/enquiries') : base_url('admin') ?>" class="admin-icon-btn" title="New Enquiries" aria-label="New Enquiries">
            <i data-lucide="bell" width="18" height="18"></i>
<?php if ($newEnquiryBadge > 0) : ?>
            <span class="admin-badge-count"><?= (int) $newEnquiryBadge ?></span>
<?php endif; ?>
          </a>

          <div class="admin-user-menu">
            <button type="button" class="admin-user-trigger" id="adminUserTrigger" aria-expanded="false">
              <span class="admin-avatar">
<?php if (!empty($currentUser['avatar_path'])) : ?>
                <img src="<?= asset((string) $currentUser['avatar_path']) ?>" alt="">
<?php else : ?>
                <?= e($initials) ?>
<?php endif; ?>
              </span>
              <span class="admin-user-meta">
                <div class="admin-user-name"><?= e($currentUser['name'] ?? 'Admin') ?></div>
                <div class="admin-user-role"><?= e($currentUser['role_name'] ?? 'User') ?></div>
              </span>
              <i data-lucide="chevron-down" width="16" height="16" style="color: var(--admin-muted);"></i>
            </button>

            <div class="admin-dropdown" id="adminUserDropdown">
              <a href="<?= base_url('admin/profile') ?>" class="admin-dropdown__item">
                <i data-lucide="user" width="15" height="15"></i>
                <span>My Profile</span>
              </a>
              <form method="post" action="<?= base_url('admin/logout') ?>" style="margin: 0;">
                <?= Csrf::field() ?>
                <button type="submit" class="admin-dropdown__item admin-dropdown__item--danger">
                  <i data-lucide="log-out" width="15" height="15"></i>
                  <span>Sign Out</span>
                </button>
              </form>
            </div>
          </div>
        </div>
      </header>

      <main class="admin-content">
<?php if ($err = flash('error')) : ?>
        <div class="alert alert--error"><?= e($err) ?></div>
<?php endif; ?>
<?php if ($ok = flash('success')) : ?>
        <div class="alert alert--success"><?= e($ok) ?></div>
<?php endif; ?>

<?= $content ?? '' ?>
      </main>
    </div>
  </div>

  <script src="https://unpkg.com/lucide@0.460.0/dist/umd/lucide.min.js"></script>
  <script src="<?= asset('admin-assets/admin.js') ?>"></script>
</body>
</html>
