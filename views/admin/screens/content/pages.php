<?php

declare(strict_types=1);

use App\Controllers\Admin\PageContentController;
use App\Core\Auth;
use App\Core\Csrf;

$canEdit = Auth::hasPermission('content.edit');
$sections = $page['sections'] ?? [];
$isLegal = in_array($activeSlug, ['privacy-policy', 'terms-of-service'], true);
$previewUrl = base_url($activeSlug . '?preview=1');
?>
<div class="page-head">
  <div>
    <h1 class="page-head__title">Pages &amp; Legal Content</h1>
    <p class="page-head__sub">Edit structured page sections, SEO metadata, social images, and draft/publish status.</p>
  </div>
  <div style="display: flex; gap: 8px; flex-wrap: wrap;">
    <a href="<?= e($previewUrl) ?>" target="_blank" rel="noopener noreferrer" class="btn-admin btn-admin--secondary">Preview Page</a>
  </div>
</div>

<!-- Page Selector Tabs -->
<div style="display: flex; gap: 8px; flex-wrap: wrap;">
<?php foreach ($pages as $p) : ?>
<?php $isCurrent = $p['slug'] === $activeSlug; ?>
  <a href="<?= base_url('admin/content/pages?slug=' . urlencode((string) $p['slug'])) ?>" class="btn-admin btn-admin--sm <?= $isCurrent ? 'btn-admin--primary' : 'btn-admin--secondary' ?>">
    <?= e($p['title']) ?>
    <?php if (($p['status'] ?? 'published') === 'draft') : ?>
      <span class="badge-pill badge-pill--muted" style="margin-left: 4px;">Draft</span>
    <?php endif; ?>
  </a>
<?php endforeach; ?>
</div>

<?php if ($page !== null) : ?>
<!-- SEO, Banner & Publishing Card -->
<div class="admin-card">
  <div class="panel-header" style="margin-bottom: 14px;">
    <h2 class="panel-header__title">Page Settings, SEO &amp; Publishing: <?= e($page['title']) ?></h2>
    <span class="badge-pill <?= $page['status'] === 'published' ? 'badge-pill--dark' : 'badge-pill--muted' ?>">
      <?= e(ucfirst((string) $page['status'])) ?>
    </span>
  </div>

  <form method="post" action="<?= base_url('admin/content/pages/save') ?>" enctype="multipart/form-data" class="form-stack">
    <?= Csrf::field() ?>
    <input type="hidden" name="slug" value="<?= e($activeSlug) ?>">

    <div class="form-grid-2">
      <div class="field">
        <label class="field__label">Banner Eyebrow</label>
        <input type="text" name="eyebrow" class="field__input" value="<?= e($page['eyebrow'] ?? '') ?>">
      </div>
      <div class="field">
        <label class="field__label">Page Heading (H1)</label>
        <input type="text" name="title" class="field__input" required value="<?= e($page['title'] ?? '') ?>">
      </div>
<?php if ($activeSlug === 'academics') : ?>
      <div class="field" style="grid-column: 1 / -1;">
        <label class="field__label">Banner Description</label>
        <textarea name="banner_description" class="field__input" style="height: 68px; padding: 10px 12px;"><?= e($page['banner_description'] ?? '') ?></textarea>
      </div>
<?php endif; ?>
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

<?php if ($activeSlug === 'about') : ?>
  <div class="admin-card">
    <div class="panel-header" style="margin-bottom: 8px;">
      <h2 class="panel-header__title">Founder's Message &amp; Executive Board</h2>
      <a href="<?= base_url('admin/content/leadership') ?>" class="btn-admin btn-admin--secondary btn-admin--sm">Manage Leadership &rarr;</a>
    </div>
    <p style="margin: 0; color: var(--admin-muted); font-size: 13px;">Edit the Founder's quote and Executive Board members on the dedicated Leadership screen.</p>
  </div>
<?php endif; ?>

<?php if ($isLegal && $canEdit) : ?>
<div class="admin-card">
  <h2 class="admin-card__title"><?= $editCard !== null ? 'Edit Legal Card' : 'Add Legal Card' ?></h2>
  <?php
  $cardParas = $editCard !== null ? PageContentController::extractParagraphs($editCard['body_html'] ?? '') : [''];
  $cardBullets = $editCard !== null ? PageContentController::extractBullets($editCard['body_html'] ?? '') : [];
  if ($cardBullets === []) {
      $cardBullets = [['label' => '', 'detail' => '']];
  }
  ?>
  <form method="post" action="<?= base_url('admin/content/pages/section') ?>" class="form-stack">
    <?= Csrf::field() ?>
    <input type="hidden" name="slug" value="<?= e($activeSlug) ?>">
<?php if ($editCard !== null) : ?>
    <input type="hidden" name="section_id" value="<?= (int) $editCard['id'] ?>">
<?php endif; ?>

    <div class="form-grid-2">
      <div class="field">
        <label class="field__label">Eyebrow</label>
        <input type="text" name="eyebrow" class="field__input" value="<?= e($editCard['eyebrow'] ?? '') ?>" placeholder="e.g. OVERVIEW">
      </div>
      <div class="field">
        <label class="field__label">Card Title</label>
        <input type="text" name="title" class="field__input" required value="<?= e($editCard['title'] ?? '') ?>" placeholder="e.g. Commitment to Privacy">
      </div>
      <div class="field">
        <label class="field__label">Sort Order</label>
        <input type="number" name="sort_order" class="field__input" value="<?= e($editCard['sort_order'] ?? '1') ?>">
      </div>
      <div class="field" style="justify-content: flex-end;">
        <label style="display: inline-flex; align-items: center; gap: 8px; height: 38px; font-size: 13.5px;">
          <input type="checkbox" name="is_active" value="1" <?= ($editCard === null || (int) $editCard['is_active'] === 1) ? 'checked' : '' ?>>
          <span>Visible on page</span>
        </label>
      </div>
    </div>

    <div class="field" data-admin-repeater>
      <span class="field__label">Paragraphs</span>
      <div data-repeater-list class="form-stack">
<?php foreach ($cardParas as $pText) : ?>
        <div data-repeater-item style="display: flex; gap: 8px; align-items: flex-start;">
          <textarea name="paragraphs[]" class="field__input" style="flex: 1; height: 70px; padding: 8px 12px;"><?= e($pText) ?></textarea>
          <button type="button" class="btn-admin btn-admin--danger btn-admin--sm" data-repeater-remove>Remove</button>
        </div>
<?php endforeach; ?>
      </div>
      <div><button type="button" class="btn-admin btn-admin--secondary btn-admin--sm" data-repeater-add>+ Add Paragraph</button></div>
    </div>

    <div class="field" data-admin-repeater>
      <span class="field__label">Bullet Points (optional)</span>
      <div data-repeater-list class="form-stack">
<?php foreach ($cardBullets as $b) : ?>
        <div data-repeater-item class="form-grid-2" style="grid-template-columns: 1fr 2fr auto; gap: 8px; align-items: center;">
          <input type="text" name="bullet_labels[]" class="field__input" value="<?= e($b['label']) ?>" placeholder="Bold label (optional)">
          <input type="text" name="bullet_details[]" class="field__input" value="<?= e($b['detail']) ?>" placeholder="Bullet text">
          <button type="button" class="btn-admin btn-admin--danger btn-admin--sm" data-repeater-remove>Remove</button>
        </div>
<?php endforeach; ?>
      </div>
      <div><button type="button" class="btn-admin btn-admin--secondary btn-admin--sm" data-repeater-add>+ Add Bullet</button></div>
    </div>

    <div style="display: flex; gap: 8px;">
      <button type="submit" class="btn-admin btn-admin--primary"><?= $editCard !== null ? 'Update Legal Card' : 'Add Legal Card' ?></button>
<?php if ($editCard !== null) : ?>
      <a href="<?= base_url('admin/content/pages?slug=' . urlencode($activeSlug)) ?>" class="btn-admin btn-admin--secondary">Cancel</a>
<?php endif; ?>
    </div>
  </form>
</div>

<div class="admin-card">
  <h2 class="admin-card__title">Legal Cards List</h2>
  <div class="table-wrap">
    <table class="admin-table">
      <thead>
        <tr>
          <th>Order</th>
          <th>Eyebrow</th>
          <th>Title</th>
          <th>Status</th>
          <th style="text-align: right;">Actions</th>
        </tr>
      </thead>
      <tbody>
<?php foreach ($sections as $sec) : ?>
        <tr>
          <td><?= (int) $sec['sort_order'] ?></td>
          <td><?= e($sec['eyebrow'] ?? '') ?></td>
          <td style="font-weight: 500;"><?= e($sec['title'] ?? '') ?></td>
          <td><span class="badge-pill <?= (int) $sec['is_active'] === 1 ? 'badge-pill--dark' : 'badge-pill--muted' ?>"><?= (int) $sec['is_active'] === 1 ? 'Visible' : 'Hidden' ?></span></td>
          <td style="text-align: right; white-space: nowrap;">
            <a href="<?= base_url('admin/content/pages?slug=' . urlencode($activeSlug) . '&edit_card=' . (int) $sec['id']) ?>" class="btn-admin btn-admin--secondary btn-admin--sm">Edit</a>
            <form method="post" action="<?= base_url('admin/content/pages/section/' . (int) $sec['id'] . '/delete') ?>" style="display: inline;" onsubmit="return confirm('Delete this card?');">
              <?= Csrf::field() ?>
              <input type="hidden" name="slug" value="<?= e($activeSlug) ?>">
              <button type="submit" class="btn-admin btn-admin--danger btn-admin--sm">Delete</button>
            </form>
          </td>
        </tr>
<?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php else : ?>

<?php foreach ($sections as $sec) : ?>
<?php
$secParas = PageContentController::extractParagraphs($sec['body_html'] ?? '');
$extra = $sec['extra'] ?? [];
?>
<div class="admin-card">
  <h2 class="admin-card__title">Section: <?= e($sec['title'] ?? $sec['section_key']) ?></h2>
  <form method="post" action="<?= base_url('admin/content/pages/section') ?>" enctype="multipart/form-data" class="form-stack">
    <?= Csrf::field() ?>
    <input type="hidden" name="slug" value="<?= e($activeSlug) ?>">
    <input type="hidden" name="section_id" value="<?= (int) $sec['id'] ?>">
    <input type="hidden" name="sort_order" value="<?= (int) $sec['sort_order'] ?>">

    <div class="form-grid-2">
      <div class="field">
        <label class="field__label">Eyebrow</label>
        <input type="text" name="eyebrow" class="field__input" value="<?= e($sec['eyebrow'] ?? '') ?>">
      </div>
      <div class="field">
        <label class="field__label">Section Heading</label>
        <input type="text" name="title" class="field__input" value="<?= e($sec['title'] ?? '') ?>">
      </div>
    </div>

<?php if ($sec['section_type'] === 'section_header' && $sec['subtitle'] !== null) : ?>
    <div class="field">
      <label class="field__label">Subtitle</label>
      <textarea name="subtitle" class="field__input" style="height: 68px; padding: 10px 12px;"><?= e($sec['subtitle'] ?? '') ?></textarea>
    </div>
<?php endif; ?>

<?php if ($sec['section_type'] !== 'section_header') : ?>
    <div class="field" data-admin-repeater>
      <span class="field__label">Paragraphs</span>
      <div data-repeater-list class="form-stack">
<?php foreach ($secParas as $pText) : ?>
        <div data-repeater-item style="display: flex; gap: 8px; align-items: flex-start;">
          <textarea name="paragraphs[]" class="field__input" style="flex: 1; height: 74px; padding: 8px 12px;"><?= e($pText) ?></textarea>
          <button type="button" class="btn-admin btn-admin--danger btn-admin--sm" data-repeater-remove>Remove</button>
        </div>
<?php endforeach; ?>
      </div>
      <div><button type="button" class="btn-admin btn-admin--secondary btn-admin--sm" data-repeater-add>+ Add Paragraph</button></div>
    </div>
<?php endif; ?>

<?php if ($activeSlug === 'about' && $sec['section_key'] === 'overview_vision') : ?>
    <div class="form-grid-2">
      <div class="field">
        <label class="field__label">Select Campus Image</label>
        <?= \App\Core\View::renderPartial('admin/components/media_picker', [
            'pickerName' => 'image_id',
            'pickerValue' => (string) ($sec['image_id'] ?? ''),
            'mediaList' => $mediaList,
        ]) ?>
      </div>
      <div class="field">
        <label class="field__label">Or Upload Image</label>
        <input type="file" name="image_file" class="field__input" style="padding-top: 7px;" accept=".jpg,.jpeg,.png,.webp">
      </div>
      <div class="field" style="grid-column: 1 / -1;">
        <label class="field__label">Vision Heading</label>
        <input type="text" name="vision_title" class="field__input" value="<?= e($extra['vision_title'] ?? '') ?>">
      </div>
      <div class="field" style="grid-column: 1 / -1;">
        <label class="field__label">Vision Text</label>
        <textarea name="vision_text" class="field__input" style="height: 80px; padding: 10px 12px;"><?= e($extra['vision_text'] ?? '') ?></textarea>
      </div>
    </div>
<?php endif; ?>

    <label style="display: inline-flex; align-items: center; gap: 8px; font-size: 13.5px;">
      <input type="checkbox" name="is_active" value="1" <?= (int) $sec['is_active'] === 1 ? 'checked' : '' ?>>
      <span>Show this section</span>
    </label>

<?php if ($canEdit) : ?>
    <div><button type="submit" class="btn-admin btn-admin--primary btn-admin--sm">Save Section</button></div>
<?php endif; ?>
  </form>
</div>
<?php endforeach; ?>
<?php endif; ?>
<?php endif; ?>
