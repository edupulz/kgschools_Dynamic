<?php

declare(strict_types=1);

use App\Core\Auth;
use App\Core\Csrf;

$canManage = Auth::hasPermission('media.manage') || Auth::hasPermission('content.edit');
?>
<div class="page-head">
  <div>
    <h1 class="page-head__title">Media Library</h1>
    <p class="page-head__sub">Upload, search, replace, and manage images and PDF documents across the website.</p>
  </div>
</div>

<?php if ($confirmDeleteItem !== null) : ?>
<div class="admin-card" style="border-color: #9D291F; background: #FFF5F5;">
  <h2 class="admin-card__title" style="color: #9D291F;">Warning: This File Is Currently In Use</h2>
  <p style="font-size: 13.5px; margin-bottom: 10px;">
    <strong><?= e($confirmDeleteItem['original_name']) ?></strong> (<code><?= e($confirmDeleteItem['file_path']) ?></code>) is referenced in <?= count($confirmDeleteUsages) ?> place(s):
  </p>
  <ul style="font-size: 13px; margin: 0 0 14px 18px; color: #102744;">
<?php foreach ($confirmDeleteUsages as $u) : ?>
    <li><?= e($u) ?></li>
<?php endforeach; ?>
  </ul>
  <p style="font-size: 13px; color: #717182; margin-bottom: 12px;">Deleting it will leave those references empty until replaced. Do you still want to delete it?</p>
  <div style="display: flex; gap: 10px;">
    <form method="post" action="<?= base_url('admin/media/' . (int) $confirmDeleteItem['id'] . '/delete') ?>">
      <?= Csrf::field() ?>
      <input type="hidden" name="confirm_in_use" value="1">
      <button type="submit" class="btn-admin btn-admin--danger">Yes, Delete Anyway</button>
    </form>
    <a href="<?= base_url('admin/media') ?>" class="btn-admin btn-admin--secondary">Cancel</a>
  </div>
</div>
<?php endif; ?>

<?php if ($editItem !== null && $canManage) : ?>
<div class="admin-card" id="edit-media">
  <div class="panel-header" style="margin-bottom: 14px;">
    <h2 class="panel-header__title">Edit / Replace Media: <?= e($editItem['original_name']) ?></h2>
    <a href="<?= base_url('admin/media') ?>" class="btn-admin btn-admin--secondary btn-admin--sm">Cancel</a>
  </div>
  <form method="post" action="<?= base_url('admin/media/' . (int) $editItem['id'] . '/update') ?>" enctype="multipart/form-data" class="form-stack">
    <?= Csrf::field() ?>
    <div style="display: flex; gap: 16px; align-items: center; flex-wrap: wrap;">
<?php if (str_starts_with((string) $editItem['mime_type'], 'image/')) : ?>
      <img src="<?= e(asset((string) $editItem['file_path'])) ?>" alt="<?= e($editItem['alt_text'] ?? '') ?>" style="width: 96px; height: 72px; object-fit: cover; border-radius: 8px; border: 1px solid var(--admin-border);">
<?php else : ?>
      <div style="width: 96px; height: 72px; border-radius: 8px; border: 1px solid var(--admin-border); display: flex; align-items: center; justify-content: center; background: #F3F3F5; font-weight: 600; font-size: 12px;">PDF</div>
<?php endif; ?>
      <div style="font-size: 13px; color: var(--admin-muted);">
        <div>Path: <code><?= e($editItem['file_path']) ?></code></div>
        <div>Type: <?= e($editItem['mime_type']) ?> · Size: <?= number_format(((int) $editItem['file_size']) / 1024, 1) ?> KB<?php if ($editItem['width']) : ?> · <?= (int) $editItem['width'] ?>×<?= (int) $editItem['height'] ?>px<?php endif; ?></div>
      </div>
    </div>
    <div class="form-grid-2">
      <div class="field">
        <label class="field__label">Alt Text / Description (required)</label>
        <input type="text" name="alt_text" class="field__input" required value="<?= e($editItem['alt_text'] ?? '') ?>">
      </div>
      <div class="field">
        <label class="field__label">Folder</label>
        <input type="text" name="folder" class="field__input" value="<?= e($editItem['folder'] ?? 'general') ?>">
      </div>
      <div class="field" style="grid-column: 1 / -1;">
        <label class="field__label">Replace File (optional — keeps all existing links)</label>
        <input type="file" name="replace_file" class="field__input" style="padding-top: 7px;" accept=".jpg,.jpeg,.png,.webp,.avif,.gif,.ico,.pdf">
      </div>
    </div>
    <div><button type="submit" class="btn-admin btn-admin--primary">Save Changes</button></div>
  </form>
</div>
<?php endif; ?>

<?php if ($canManage) : ?>
<div class="admin-card">
  <h2 class="admin-card__title">Upload Image or PDF</h2>
  <form method="post" action="<?= base_url('admin/media/upload') ?>" enctype="multipart/form-data" class="form-stack">
    <?= Csrf::field() ?>
    <div class="form-grid-3">
      <div class="field">
        <label class="field__label">File (Image or PDF)</label>
        <input type="file" name="media_file" class="field__input" style="padding-top: 7px;" required accept=".jpg,.jpeg,.png,.webp,.avif,.gif,.ico,.pdf">
      </div>
      <div class="field">
        <label class="field__label">Alt Text / Description (required)</label>
        <input type="text" name="alt_text" class="field__input" required placeholder="Describe the image or PDF for accessibility">
      </div>
      <div class="field">
        <label class="field__label">Folder</label>
        <input type="text" name="folder" class="field__input" value="general" placeholder="e.g. gallery, campus, documents">
      </div>
    </div>
    <div><button type="submit" class="btn-admin btn-admin--primary">Upload to Library</button></div>
  </form>
</div>
<?php endif; ?>

<div class="admin-card">
  <form method="get" action="<?= base_url('admin/media') ?>" style="display: flex; gap: 10px; flex-wrap: wrap; align-items: flex-end; margin-bottom: 16px;">
    <div class="field" style="flex: 1; min-width: 220px;">
      <label class="field__label">Search</label>
      <input type="text" name="q" class="field__input" value="<?= e($q) ?>" placeholder="Search filename or alt text...">
    </div>
    <div class="field" style="min-width: 140px;">
      <label class="field__label">Type</label>
      <select name="type" class="field__select">
        <option value="all" <?= $type === 'all' ? 'selected' : '' ?>>All Files</option>
        <option value="images" <?= $type === 'images' ? 'selected' : '' ?>>Images Only</option>
        <option value="pdfs" <?= $type === 'pdfs' ? 'selected' : '' ?>>PDFs Only</option>
      </select>
    </div>
    <div class="field" style="min-width: 140px;">
      <label class="field__label">Folder</label>
      <select name="folder" class="field__select">
        <option value="">All Folders</option>
<?php foreach ($folders as $f) : ?>
        <option value="<?= e($f) ?>" <?= $folder === $f ? 'selected' : '' ?>><?= e($f) ?></option>
<?php endforeach; ?>
      </select>
    </div>
    <button type="submit" class="btn-admin btn-admin--secondary">Filter</button>
<?php if ($q !== '' || $type !== 'all' || $folder !== '') : ?>
    <a href="<?= base_url('admin/media') ?>" class="btn-admin btn-admin--secondary">Reset</a>
<?php endif; ?>
  </form>

<?php if (empty($items)) : ?>
  <div class="empty-state">
    <div class="empty-state__title">No media files found</div>
    <div>Try adjusting your search or upload a new image/PDF above.</div>
  </div>
<?php else : ?>
  <div class="table-wrap">
    <table class="admin-table">
      <thead>
        <tr>
          <th>Preview</th>
          <th>File &amp; Alt Text</th>
          <th>Folder</th>
          <th>Size</th>
<?php if ($canManage) : ?>
          <th style="text-align: right;">Actions</th>
<?php endif; ?>
        </tr>
      </thead>
      <tbody>
<?php foreach ($items as $m) : ?>
        <tr>
          <td style="width: 76px;">
<?php if (str_starts_with((string) $m['mime_type'], 'image/')) : ?>
            <img src="<?= e(asset((string) $m['file_path'])) ?>" alt="<?= e($m['alt_text'] ?? '') ?>" style="width: 60px; height: 44px; object-fit: cover; border-radius: 6px; border: 1px solid var(--admin-border);">
<?php else : ?>
            <a href="<?= e(asset((string) $m['file_path'])) ?>" target="_blank" rel="noopener noreferrer" class="badge-pill badge-pill--dark">PDF</a>
<?php endif; ?>
          </td>
          <td>
            <div style="font-weight: 500;"><?= e($m['original_name']) ?></div>
            <div style="font-size: 12px; color: var(--admin-muted);"><?= e($m['alt_text'] ?? '—') ?></div>
          </td>
          <td><span class="badge-pill"><?= e($m['folder'] ?? 'general') ?></span></td>
          <td style="font-size: 12.5px; color: var(--admin-muted);">
            <?= number_format(((int) $m['file_size']) / 1024, 1) ?> KB
<?php if (!empty($m['width'])) : ?>
            <div><?= (int) $m['width'] ?>×<?= (int) $m['height'] ?></div>
<?php endif; ?>
          </td>
<?php if ($canManage) : ?>
          <td style="text-align: right; white-space: nowrap;">
            <a href="<?= base_url('admin/media?edit=' . (int) $m['id']) ?>#edit-media" class="btn-admin btn-admin--secondary btn-admin--sm">Edit / Replace</a>
            <form method="post" action="<?= base_url('admin/media/' . (int) $m['id'] . '/delete') ?>" style="display: inline;">
              <?= Csrf::field() ?>
              <button type="submit" class="btn-admin btn-admin--danger btn-admin--sm">Delete</button>
            </form>
          </td>
<?php endif; ?>
        </tr>
<?php endforeach; ?>
      </tbody>
    </table>
  </div>
<?php endif; ?>
</div>
