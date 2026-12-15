<?php

declare(strict_types=1);

$pageTitle = $pageTitle ?? 'Admin Login – KG SCHOOLS';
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
  <div class="auth-shell">
    <div class="auth-card">
      <div class="auth-brand">
        <div class="auth-brand__logo" aria-hidden="true">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21.42 10.922a1 1 0 0 0-.019-1.838L12.83 5.18a2 2 0 0 0-1.66 0L2.6 9.08a1 1 0 0 0 0 1.832l8.57 3.908a2 2 0 0 0 1.66 0z"/><path d="M22 10v6"/><path d="M6 12.5V16a6 3 0 0 0 12 0v-3.5"/></svg>
        </div>
        <div>
          <div class="auth-brand__title">KG SCHOOLS</div>
          <div class="auth-brand__sub">Admin Platform</div>
        </div>
      </div>

<?php if ($err = flash('error')) : ?>
      <div class="alert alert--error" style="margin-bottom: 16px;"><?= e($err) ?></div>
<?php endif; ?>
<?php if ($ok = flash('success')) : ?>
      <div class="alert alert--success" style="margin-bottom: 16px;"><?= e($ok) ?></div>
<?php endif; ?>

<?= $content ?? '' ?>
    </div>
  </div>

  <script src="https://unpkg.com/lucide@0.460.0/dist/umd/lucide.min.js"></script>
  <script src="<?= asset('admin-assets/admin.js') ?>"></script>
</body>
</html>
