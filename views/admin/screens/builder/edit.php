<?php

declare(strict_types=1);

use App\Controllers\Admin\PageContentController;
use App\Core\Auth;
use App\Core\Csrf;

$canEdit = Auth::hasPermission('content.edit');
$sections = $page['sections'] ?? [];
$previewUrl = base_url($page['slug'] . '?preview=1');
?>
<div class="page-head">
  <div>
    <h1 class="page-head__title">Page Builder: <?= e($page['title']) ?></h1>
    <p class="page-head__sub">URL: <code>/<?= e($page['slug']) ?></code> · Status: <strong><?= e(ucfirst((string) $page['status'])) ?></strong></p>
  </div>
  <div style="display: flex; gap: 8px;">
    <a href="<?= e($previewUrl) ?>" target="_blank" rel="noopener noreferrer" class="btn-admin btn-admin--secondary">Preview Page</a>
    <a href="<?= base_url('admin/content/builder') ?>" class="btn-admin btn-admin--secondary">&larr; All Custom Pages</a>
  </div>
</div>

<!-- Page Settings, Banner, SEO & Publishing -->
<div class="admin-card">
  <h2 class="admin-card__title">Page Details, Banner, SEO &amp; Publishing</h2>
  <form method="post" action="<?= base_url('admin/content/builder/' . (int) $page['id'] . '/settings') ?>" enctype="multipart/form-data" class="form-stack">
    <?= Csrf::field() ?>

    <div class="form-grid-2">
      <div class="field">
        <label class="field__label">Page Title (Rename)</label>
        <input type="text" name="title" class="field__input" required value="<?= e($page['title']) ?>">
      </div>
      <div class="field">
        <label class="field__label">URL Slug</label>
        <input type="text" name="slug" class="field__input" required value="<?= e($page['slug']) ?>">
      </div>
      <div class="field">
        <label class="field__label">Banner Eyebrow</label>
        <input type="text" name="eyebrow" class="field__input" value="<?= e($page['eyebrow'] ?? '') ?>">
      </div>
      <div class="field">
        <label class="field__label">Quick-Add to Menu (optional)</label>
        <select name="menu_placement" class="field__select">
          <option value="none">— Keep current menu —</option>
          <option value="header">Add as Header Top-Level Link</option>
<?php foreach ($headerParents as $p) : ?>
          <option value="parent:<?= (int) $p['id'] ?>">Add under Dropdown: <?= e($p['label']) ?></option>
<?php endforeach; ?>
          <option value="footer">Add to Footer Quick Links</option>
        </select>
      </div>
      <div class="field" style="grid-column: 1 / -1;">
        <label class="field__label">Banner Text / Description</label>
        <input type="text" name="banner_description" class="field__input" value="<?= e($page['banner_description'] ?? '') ?>">
      </div>
      <div class="field">
        <label class="field__label">Banner Image Path (optional)</label>
        <input type="text" name="banner_image_path" class="field__input" value="<?= e($page['banner_image_path'] ?? '') ?>">
      </div>
      <div class="field">
        <label class="field__label">Or Upload Banner Image</label>
        <input type="file" name="banner_image_file" class="field__input" style="padding-top: 7px;" accept=".jpg,.jpeg,.png,.webp">
      </div>
      <div class="field">
        <label class="field__label">SEO Meta Title</label>
        <input type="text" name="meta_title" class="field__input" value="<?= e($page['meta_title'] ?? '') ?>">
      </div>
      <div class="field">
        <label class="field__label">Social Image Path (og:image)</label>
        <input type="text" name="og_image_path" class="field__input" value="<?= e($page['og_image_path'] ?? '') ?>">
      </div>
      <div class="field">
        <label class="field__label">SEO Meta Description</label>
        <textarea name="meta_description" class="field__input" style="height: 68px; padding: 10px 12px;"><?= e($page['meta_description'] ?? '') ?></textarea>
      </div>
      <div class="field">
        <label class="field__label">Or Upload Social Image</label>
        <input type="file" name="og_image_file" class="field__input" style="padding-top: 7px;" accept=".jpg,.jpeg,.png,.webp">
      </div>
    </div>

<?php if ($canEdit) : ?>
    <div style="display: flex; gap: 10px; flex-wrap: wrap;">
      <button type="submit" name="submit_action" value="publish" class="btn-admin btn-admin--primary">Publish</button>
      <button type="submit" name="submit_action" value="draft" class="btn-admin btn-admin--secondary">Save as Draft</button>
      <a href="<?= e($previewUrl) ?>" target="_blank" rel="noopener noreferrer" class="btn-admin btn-admin--secondary">Preview</a>
    </div>
<?php endif; ?>
  </form>
</div>

<!-- Add Section Form -->
<?php if ($canEdit) : ?>
<div class="admin-card">
  <h2 class="admin-card__title">Add Section</h2>
  <form method="post" action="<?= base_url('admin/content/builder/' . (int) $page['id'] . '/sections/add') ?>" style="display: flex; gap: 12px; flex-wrap: wrap; align-items: flex-end;">
    <?= Csrf::field() ?>
    <div class="field" style="min-width: 240px; flex: 1;">
      <label for="section_type" class="field__label">Section Type</label>
      <select id="section_type" name="section_type" class="field__select">
<?php foreach ($sectionTypes as $typeKey => $typeLabel) : ?>
        <option value="<?= e($typeKey) ?>"><?= e($typeLabel) ?></option>
<?php endforeach; ?>
      </select>
    </div>
    <div class="field" style="min-width: 160px;">
      <label for="background" class="field__label">Background</label>
      <select id="background" name="background" class="field__select">
        <option value="white">White</option>
        <option value="ivory">Ivory</option>
      </select>
    </div>
    <button type="submit" class="btn-admin btn-admin--primary">+ Add Section</button>
  </form>
</div>
<?php endif; ?>

<!-- Edit Selected Section -->
<?php if ($editSection !== null && $canEdit) : ?>
<?php
$sType = (string) $editSection['section_type'];
$sExtra = $editSection['extra'] ?? [];
$sParas = PageContentController::extractParagraphs($editSection['body_html'] ?? '');
$sItems = $sExtra['items'] ?? [['title' => '', 'description' => '']];
?>
<div class="admin-card" id="section-editor">
  <div class="panel-header" style="margin-bottom: 14px;">
    <h2 class="panel-header__title">Edit Section: <?= e($sectionTypes[$sType] ?? $sType) ?></h2>
    <a href="<?= base_url('admin/content/builder/' . (int) $page['id']) ?>" class="btn-admin btn-admin--secondary btn-admin--sm">Close</a>
  </div>

  <form method="post" action="<?= base_url('admin/content/builder/' . (int) $page['id'] . '/sections/' . (int) $editSection['id'] . '/save') ?>" enctype="multipart/form-data" class="form-stack">
    <?= Csrf::field() ?>

    <div class="form-grid-2">
      <div class="field">
        <label class="field__label">Background</label>
        <select name="background" class="field__select">
          <option value="white" <?= ($editSection['background'] ?? 'white') === 'white' ? 'selected' : '' ?>>White</option>
          <option value="ivory" <?= ($editSection['background'] ?? '') === 'ivory' ? 'selected' : '' ?>>Ivory</option>
        </select>
      </div>
      <div class="field">
        <label class="field__label">Sort Order</label>
        <input type="number" name="sort_order" class="field__input" value="<?= (int) $editSection['sort_order'] ?>">
      </div>
<?php if ($sType !== 'cta_band') : ?>
      <div class="field">
        <label class="field__label">Eyebrow</label>
        <input type="text" name="eyebrow" class="field__input" value="<?= e($editSection['eyebrow'] ?? '') ?>">
      </div>
<?php endif; ?>
      <div class="field">
        <label class="field__label">Heading / Title</label>
        <input type="text" name="title" class="field__input" value="<?= e($editSection['title'] ?? '') ?>">
      </div>
    </div>

<?php if (in_array($sType, ['page_banner', 'card_grid', 'feature_list', 'downloads', 'cta_band', 'enquiry_button'], true)) : ?>
    <div class="field">
      <label class="field__label">Subtitle / Description</label>
      <textarea name="subtitle" class="field__input" style="height: 68px; padding: 8px 12px;"><?= e($editSection['subtitle'] ?? '') ?></textarea>
    </div>
<?php endif; ?>

<?php if (in_array($sType, ['text', 'image_text'], true)) : ?>
    <div class="field" data-admin-repeater>
      <span class="field__label">Paragraphs</span>
      <div data-repeater-list class="form-stack">
<?php foreach ($sParas as $p) : ?>
        <div data-repeater-item style="display: flex; gap: 8px; align-items: flex-start;">
          <textarea name="paragraphs[]" class="field__input" style="flex: 1; height: 70px; padding: 8px 12px;"><?= e($p) ?></textarea>
          <button type="button" class="btn-admin btn-admin--danger btn-admin--sm" data-repeater-remove>Remove</button>
        </div>
<?php endforeach; ?>
      </div>
      <div><button type="button" class="btn-admin btn-admin--secondary btn-admin--sm" data-repeater-add>+ Add Paragraph</button></div>
    </div>
<?php endif; ?>

<?php if ($sType === 'image_text') : ?>
    <div class="field" style="max-width: 240px;">
      <label class="field__label">Image Position</label>
      <select name="image_position" class="field__select">
        <option value="left" <?= ($sExtra['image_position'] ?? 'left') === 'left' ? 'selected' : '' ?>>Image Left</option>
        <option value="right" <?= ($sExtra['image_position'] ?? '') === 'right' ? 'selected' : '' ?>>Image Right</option>
      </select>
    </div>
<?php endif; ?>

<?php if (in_array($sType, ['page_banner', 'image_text', 'downloads'], true)) : ?>
    <div class="form-grid-2">
      <div class="field">
        <label class="field__label">Select Image</label>
        <?= \App\Core\View::renderPartial('admin/components/media_picker', [
            'pickerName' => 'image_id',
            'pickerValue' => (string) ($editSection['image_id'] ?? ''),
            'mediaList' => $mediaList,
        ]) ?>
      </div>
      <div class="field">
        <label class="field__label">Or Upload Image</label>
        <input type="file" name="image_file" class="field__input" style="padding-top: 7px;" accept=".jpg,.jpeg,.png,.webp,.avif">
      </div>
    </div>
<?php endif; ?>

<?php if (in_array($sType, ['image_text', 'downloads', 'cta_band', 'enquiry_button'], true)) : ?>
    <div class="form-grid-2">
      <div class="field">
        <label class="field__label">Button / Link Label</label>
        <input type="text" name="cta_label" class="field__input" value="<?= e($editSection['cta_label'] ?? '') ?>">
      </div>
      <div class="field">
        <label class="field__label">Button / Link URL</label>
        <input type="text" name="cta_url" class="field__input" value="<?= e($editSection['cta_url'] ?? '') ?>">
      </div>
    </div>
<?php endif; ?>

<?php if (in_array($sType, ['card_grid', 'feature_list'], true)) : ?>
    <div class="field" data-admin-repeater>
      <span class="field__label"><?= $sType === 'card_grid' ? 'Cards' : 'Feature Bullet Items' ?></span>
      <div data-repeater-list class="form-stack">
<?php foreach ($sItems as $it) : ?>
        <div data-repeater-item style="display: grid; grid-template-columns: 1fr 2fr auto; gap: 8px; align-items: center;">
          <input type="text" name="item_titles[]" class="field__input" value="<?= e($it['title'] ?? '') ?>" placeholder="Title / Bold Label">
          <input type="text" name="item_descs[]" class="field__input" value="<?= e($it['description'] ?? '') ?>" placeholder="Description">
          <button type="button" class="btn-admin btn-admin--danger btn-admin--sm" data-repeater-remove>Remove</button>
        </div>
<?php endforeach; ?>
      </div>
      <div><button type="button" class="btn-admin btn-admin--secondary btn-admin--sm" data-repeater-add>+ Add Item</button></div>
    </div>
<?php endif; ?>

    <label style="display: inline-flex; align-items: center; gap: 8px; font-size: 13.5px;">
      <input type="checkbox" name="is_active" value="1" <?= (int) $editSection['is_active'] === 1 ? 'checked' : '' ?>>
      <span>Visible on page</span>
    </label>

    <div><button type="submit" class="btn-admin btn-admin--primary">Save Section</button></div>
  </form>
</div>
<?php endif; ?>

<!-- Sections List -->
<div class="admin-card">
  <h2 class="admin-card__title">Page Sections (<?= count($sections) ?>)</h2>
<?php if (empty($sections)) : ?>
  <div class="empty-state">
    <div class="empty-state__title">No sections added yet</div>
    <div>Use the Add Section form above to build this page.</div>
  </div>
<?php else : ?>
  <div class="table-wrap">
    <table class="admin-table">
      <thead>
        <tr>
          <th>Order</th>
          <th>Type</th>
          <th>Heading</th>
          <th>Background</th>
          <th>Status</th>
<?php if ($canEdit) : ?>
          <th style="text-align: right;">Actions</th>
<?php endif; ?>
        </tr>
      </thead>
      <tbody>
<?php foreach ($sections as $s) : ?>
        <tr>
          <td><?= (int) $s['sort_order'] ?></td>
          <td><span class="badge-pill"><?= e($sectionTypes[$s['section_type']] ?? $s['section_type']) ?></span></td>
          <td style="font-weight: 500;"><?= e($s['title'] ?? '—') ?></td>
          <td><?= e(ucfirst((string) ($s['background'] ?? 'white'))) ?></td>
          <td><span class="badge-pill <?= (int) $s['is_active'] === 1 ? 'badge-pill--dark' : 'badge-pill--muted' ?>"><?= (int) $s['is_active'] === 1 ? 'Visible' : 'Hidden' ?></span></td>
<?php if ($canEdit) : ?>
          <td style="text-align: right; white-space: nowrap;">
            <a href="<?= base_url('admin/content/builder/' . (int) $page['id'] . '?section=' . (int) $s['id']) ?>#section-editor" class="btn-admin btn-admin--primary btn-admin--sm">Edit</a>
            <form method="post" action="<?= base_url('admin/content/builder/' . (int) $page['id'] . '/sections/' . (int) $s['id'] . '/toggle') ?>" style="display: inline;">
              <?= Csrf::field() ?>
              <button type="submit" class="btn-admin btn-admin--secondary btn-admin--sm"><?= (int) $s['is_active'] === 1 ? 'Hide' : 'Show' ?></button>
            </form>
            <form method="post" action="<?= base_url('admin/content/builder/' . (int) $page['id'] . '/sections/' . (int) $s['id'] . '/duplicate') ?>" style="display: inline;">
              <?= Csrf::field() ?>
              <button type="submit" class="btn-admin btn-admin--secondary btn-admin--sm">Duplicate</button>
            </form>
            <form method="post" action="<?= base_url('admin/content/builder/' . (int) $page['id'] . '/sections/' . (int) $s['id'] . '/delete') ?>" style="display: inline;" onsubmit="return confirm('Delete this section?');">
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
