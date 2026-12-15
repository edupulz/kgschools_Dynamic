<?php

declare(strict_types=1);

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\View;

$canManage = Auth::hasPermission('media.manage') || Auth::hasPermission('content.edit');
?>
<div class="page-head">
  <div>
    <h1 class="page-head__title">Gallery Albums</h1>
    <p class="page-head__sub">Organize photo albums, captions, lightbox alt text, and display ordering.</p>
  </div>
</div>

<!-- Albums Selector & Create/Edit Album -->
<div class="admin-card">
  <div class="panel-header" style="margin-bottom: 14px;">
    <h2 class="panel-header__title">Albums</h2>
  </div>
  <div style="display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 16px;">
<?php foreach ($galleries as $g) : ?>
    <a href="<?= base_url('admin/media/gallery?album=' . (int) $g['id']) ?>"
       class="btn-admin btn-admin--sm <?= ($activeAlbum !== null && (int) $activeAlbum['id'] === (int) $g['id']) ? 'btn-admin--primary' : 'btn-admin--secondary' ?>">
      <?= e($g['title']) ?> (<?= (int) $g['item_count'] ?>)
    </a>
<?php endforeach; ?>
  </div>

<?php if ($canManage) : ?>
  <form method="post" action="<?= base_url('admin/media/gallery/album') ?>" class="form-stack" style="padding-top: 14px; border-top: 1px solid var(--admin-border);">
    <?= Csrf::field() ?>
<?php if ($editAlbum !== null) : ?>
    <input type="hidden" name="id" value="<?= (int) $editAlbum['id'] ?>">
<?php endif; ?>
    <div style="font-size: 13px; font-weight: 600;"><?= $editAlbum !== null ? 'Edit Album: ' . e($editAlbum['title']) : 'Create New Album' ?></div>
    <div class="form-grid-3">
      <div class="field">
        <label class="field__label">Album Title</label>
        <input type="text" name="title" class="field__input" required value="<?= e($editAlbum['title'] ?? '') ?>" placeholder="e.g. Annual Sports Day 2026">
      </div>
      <div class="field">
        <label class="field__label">Slug</label>
        <input type="text" name="slug" class="field__input" value="<?= e($editAlbum['slug'] ?? '') ?>" placeholder="auto-generated-from-title">
      </div>
      <div class="field">
        <label class="field__label">Eyebrow (optional)</label>
        <input type="text" name="eyebrow" class="field__input" value="<?= e($editAlbum['eyebrow'] ?? '') ?>">
      </div>
    </div>
    <div style="display: flex; gap: 12px; align-items: center;">
      <label style="display: inline-flex; align-items: center; gap: 6px; font-size: 13px;">
        <input type="checkbox" name="is_active" value="1" <?= ($editAlbum === null || (int) $editAlbum['is_active'] === 1) ? 'checked' : '' ?>>
        <span>Active</span>
      </label>
      <button type="submit" class="btn-admin btn-admin--primary btn-admin--sm"><?= $editAlbum !== null ? 'Update Album' : 'Create Album' ?></button>
<?php if ($editAlbum !== null) : ?>
      <a href="<?= base_url('admin/media/gallery?album=' . (int) $editAlbum['id']) ?>" class="btn-admin btn-admin--secondary btn-admin--sm">Cancel</a>
<?php endif; ?>
    </div>
  </form>
<?php endif; ?>
</div>

<?php if ($activeAlbum !== null) : ?>
<div class="admin-card">
  <div class="panel-header" style="margin-bottom: 14px;">
    <div>
      <h2 class="panel-header__title"><?= e($activeAlbum['title']) ?> — Photos (<?= count($items) ?>)</h2>
      <div style="font-size: 12.5px; color: var(--admin-muted);">Slug: <code><?= e($activeAlbum['slug']) ?></code></div>
    </div>
<?php if ($canManage) : ?>
    <div style="display: flex; gap: 8px;">
      <a href="<?= base_url('admin/media/gallery?album=' . (int) $activeAlbum['id'] . '&edit_album=' . (int) $activeAlbum['id']) ?>" class="btn-admin btn-admin--secondary btn-admin--sm">Edit Album</a>
<?php if ($activeAlbum['slug'] !== 'home-student-life') : ?>
      <form method="post" action="<?= base_url('admin/media/gallery/album/' . (int) $activeAlbum['id'] . '/delete') ?>" onsubmit="return confirm('Delete this album and all its photo entries?');">
        <?= Csrf::field() ?>
        <button type="submit" class="btn-admin btn-admin--danger btn-admin--sm">Delete Album</button>
      </form>
<?php endif; ?>
    </div>
<?php endif; ?>
  </div>

<?php if ($canManage) : ?>
  <form method="post" action="<?= base_url('admin/media/gallery/item') ?>" enctype="multipart/form-data" class="form-stack" style="margin-bottom: 20px; padding-bottom: 20px; border-bottom: 1px solid var(--admin-border);">
    <?= Csrf::field() ?>
    <input type="hidden" name="gallery_id" value="<?= (int) $activeAlbum['id'] ?>">
<?php if ($editItem !== null) : ?>
    <input type="hidden" name="id" value="<?= (int) $editItem['id'] ?>">
<?php endif; ?>
    <div class="form-grid-2">
      <div class="field">
        <label class="field__label">Caption</label>
        <input type="text" name="caption" class="field__input" required value="<?= e($editItem['caption'] ?? '') ?>" placeholder="e.g. Science Fair Exhibition">
      </div>
      <div class="field">
        <label class="field__label">Lightbox Description / Alt Text</label>
        <input type="text" name="lightbox_alt" class="field__input" value="<?= e($editItem['lightbox_alt'] ?? '') ?>" placeholder="Shown inside lightbox">
      </div>
      <div class="field">
        <label class="field__label">Select Image from Media Library</label>
        <?= View::renderPartial('admin/components/media_picker', [
            'pickerName' => 'media_id',
            'pickerValue' => $editItem !== null ? (string) ($editItem['media_id'] ?? '') : '',
            'mediaList' => $mediaList,
        ]) ?>
      </div>
      <div class="field">
        <label class="field__label">Or Upload New Image</label>
        <input type="file" name="image_file" class="field__input" style="padding-top: 7px;" accept=".jpg,.jpeg,.png,.webp,.avif">
      </div>
      <div class="field">
        <label class="field__label">Sort Order</label>
        <input type="number" name="sort_order" class="field__input" value="<?= e($editItem['sort_order'] ?? (string) (count($items) + 1)) ?>">
      </div>
      <div class="field" style="justify-content: flex-end;">
        <label style="display: inline-flex; align-items: center; gap: 6px; font-size: 13.5px; padding-bottom: 8px;">
          <input type="checkbox" name="is_active" value="1" <?= ($editItem === null || (int) $editItem['is_active'] === 1) ? 'checked' : '' ?>>
          <span>Visible in gallery &amp; lightbox</span>
        </label>
      </div>
    </div>
    <div style="display: flex; gap: 8px;">
      <button type="submit" class="btn-admin btn-admin--primary"><?= $editItem !== null ? 'Update Photo' : 'Add Photo to Album' ?></button>
<?php if ($editItem !== null) : ?>
      <a href="<?= base_url('admin/media/gallery?album=' . (int) $activeAlbum['id']) ?>" class="btn-admin btn-admin--secondary">Cancel Edit</a>
<?php endif; ?>
    </div>
  </form>
<?php endif; ?>

<?php if (empty($items)) : ?>
  <div class="empty-state">
    <div class="empty-state__title">No photos in this album yet</div>
    <div>Use the form above to pick or upload photos.</div>
  </div>
<?php else : ?>
  <div class="table-wrap">
    <table class="admin-table">
      <thead>
        <tr>
          <th>Order</th>
          <th>Photo</th>
          <th>Caption &amp; Lightbox Text</th>
          <th>Status</th>
<?php if ($canManage) : ?>
          <th style="text-align: right;">Actions</th>
<?php endif; ?>
        </tr>
      </thead>
      <tbody>
<?php foreach ($items as $it) : ?>
        <tr>
          <td><?= (int) $it['sort_order'] ?></td>
          <td style="width: 72px;">
            <img src="<?= e(asset((string) $it['file_path'])) ?>" alt="<?= e($it['alt_text'] ?? '') ?>" style="width: 56px; height: 42px; object-fit: cover; border-radius: 6px; border: 1px solid var(--admin-border);">
          </td>
          <td>
            <div style="font-weight: 500;"><?= e($it['caption']) ?></div>
            <div style="font-size: 12px; color: var(--admin-muted);"><?= e($it['lightbox_alt'] ?? $it['alt_text'] ?? '') ?></div>
          </td>
          <td><span class="badge-pill <?= (int) $it['is_active'] === 1 ? 'badge-pill--dark' : 'badge-pill--muted' ?>"><?= (int) $it['is_active'] === 1 ? 'Visible' : 'Hidden' ?></span></td>
<?php if ($canManage) : ?>
          <td style="text-align: right; white-space: nowrap;">
            <a href="<?= base_url('admin/media/gallery?album=' . (int) $activeAlbum['id'] . '&edit_item=' . (int) $it['id']) ?>" class="btn-admin btn-admin--secondary btn-admin--sm">Edit</a>
            <form method="post" action="<?= base_url('admin/media/gallery/item/' . (int) $it['id'] . '/delete') ?>" style="display: inline;" onsubmit="return confirm('Remove this photo from the album?');">
              <?= Csrf::field() ?>
              <button type="submit" class="btn-admin btn-admin--danger btn-admin--sm">Remove</button>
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
<?php endif; ?>
