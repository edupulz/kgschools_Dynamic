<?php

declare(strict_types=1);

use App\Controllers\Admin\PageContentController;
use App\Core\Auth;
use App\Core\Csrf;

$canEdit = Auth::hasPermission('content.edit');
$introParas = PageContentController::extractParagraphs($level['intro_html'] ?? '');
$introBullets = PageContentController::extractBullets($level['intro_html'] ?? '');
if ($introBullets === []) {
    $introBullets = [['label' => '', 'detail' => '']];
}
$sections = $level['sections'] ?? [];
?>
<div class="page-head">
  <div>
    <h1 class="page-head__title">Edit <?= e($level['short_name']) ?> (<?= e($level['classes_label']) ?>)</h1>
    <p class="page-head__sub">Structured fields for overview card, banner, intro, learning areas, methods, skills, and SEO.</p>
  </div>
  <div style="display: flex; gap: 8px;">
    <a href="<?= base_url('academics/' . e($level['slug']) . '?preview=1') ?>" target="_blank" rel="noopener noreferrer" class="btn-admin btn-admin--secondary">Preview</a>
    <a href="<?= base_url('admin/content/academics') ?>" class="btn-admin btn-admin--secondary">&larr; Back</a>
  </div>
</div>

<form method="post" action="<?= base_url('admin/content/academics/' . (int) $level['id'] . '/edit') ?>" enctype="multipart/form-data" class="form-stack">
  <?= Csrf::field() ?>

  <!-- Overview Card & SEO -->
  <div class="admin-card">
    <div class="panel-header" style="margin-bottom: 14px;">
      <h2 class="panel-header__title">Overview Card, SEO &amp; Publishing</h2>
      <span class="badge-pill <?= ($level['status'] ?? 'published') === 'published' ? 'badge-pill--dark' : 'badge-pill--muted' ?>">
        <?= e(ucfirst((string) ($level['status'] ?? 'published'))) ?>
      </span>
    </div>

    <div class="form-grid-2">
      <div class="field">
        <label class="field__label">Stage Label</label>
        <input type="text" name="stage_label" class="field__input" value="<?= e($level['stage_label']) ?>">
      </div>
      <div class="field">
        <label class="field__label">Short Name</label>
        <input type="text" name="short_name" class="field__input" value="<?= e($level['short_name']) ?>">
      </div>
      <div class="field">
        <label class="field__label">Classes Label</label>
        <input type="text" name="classes_label" class="field__input" value="<?= e($level['classes_label']) ?>">
      </div>
      <div class="field">
        <label class="field__label">Journey Status</label>
        <input type="text" name="journey_status" class="field__input" value="<?= e($level['journey_status'] ?? '') ?>">
      </div>
      <div class="field" style="grid-column: 1 / -1;">
        <label class="field__label">Overview Card Title</label>
        <input type="text" name="card_title" class="field__input" value="<?= e($level['card_title']) ?>">
      </div>
      <div class="field" style="grid-column: 1 / -1;">
        <label class="field__label">Overview Card Summary</label>
        <textarea name="card_summary" class="field__input" style="height: 68px; padding: 10px 12px;"><?= e($level['card_summary']) ?></textarea>
      </div>
      <div class="field">
        <label class="field__label">Select Card / Intro Image</label>
        <?= \App\Core\View::renderPartial('admin/components/media_picker', [
            'pickerName' => 'image_id',
            'pickerValue' => (string) ($level['image_id'] ?? ''),
            'mediaList' => $mediaList,
        ]) ?>
      </div>
      <div class="field">
        <label class="field__label">Or Upload Image</label>
        <input type="file" name="image_file" class="field__input" style="padding-top: 7px;" accept=".jpg,.jpeg,.png,.webp,.avif">
      </div>
      <div class="field">
        <label class="field__label">SEO Meta Title</label>
        <input type="text" name="meta_title" class="field__input" value="<?= e($level['meta_title'] ?? '') ?>">
      </div>
      <div class="field">
        <label class="field__label">Social Image Path (og:image)</label>
        <input type="text" name="og_image_path" class="field__input" value="<?= e($level['og_image_path'] ?? '') ?>">
      </div>
      <div class="field">
        <label class="field__label">SEO Meta Description</label>
        <textarea name="meta_description" class="field__input" style="height: 68px; padding: 10px 12px;"><?= e($level['meta_description'] ?? '') ?></textarea>
      </div>
      <div class="field">
        <label class="field__label">Or Upload Social Image</label>
        <input type="file" name="og_image_file" class="field__input" style="padding-top: 7px;" accept=".jpg,.jpeg,.png,.webp">
      </div>
      <div class="field">
        <label class="field__label">Sort Order</label>
        <input type="number" name="sort_order" class="field__input" value="<?= (int) $level['sort_order'] ?>">
      </div>
      <div class="field" style="justify-content: flex-end;">
        <label style="display: inline-flex; align-items: center; gap: 8px; height: 38px; font-size: 13.5px;">
          <input type="checkbox" name="is_active" value="1" <?= (int) $level['is_active'] === 1 ? 'checked' : '' ?>>
          <span>Active in navigation &amp; overview</span>
        </label>
      </div>
    </div>
  </div>

  <!-- Banner & Intro -->
  <div class="admin-card">
    <h2 class="admin-card__title">Page Banner &amp; Introduction</h2>
    <div class="form-stack">
      <div class="form-grid-2">
        <div class="field">
          <label class="field__label">Banner Eyebrow</label>
          <input type="text" name="banner_eyebrow" class="field__input" value="<?= e($level['banner_eyebrow']) ?>">
        </div>
        <div class="field">
          <label class="field__label">Banner Heading</label>
          <input type="text" name="banner_title" class="field__input" value="<?= e($level['banner_title']) ?>">
        </div>
      </div>
      <div class="field">
        <label class="field__label">Banner Description</label>
        <textarea name="banner_description" class="field__input" style="height: 68px; padding: 10px 12px;"><?= e($level['banner_description']) ?></textarea>
      </div>
      <div class="form-grid-2">
        <div class="field">
          <label class="field__label">Intro Eyebrow</label>
          <input type="text" name="intro_eyebrow" class="field__input" value="<?= e($level['intro_eyebrow']) ?>">
        </div>
        <div class="field">
          <label class="field__label">Intro Heading</label>
          <input type="text" name="intro_title" class="field__input" value="<?= e($level['intro_title']) ?>">
        </div>
      </div>

      <div class="field" data-admin-repeater>
        <span class="field__label">Intro Paragraphs</span>
        <div data-repeater-list class="form-stack">
<?php foreach ($introParas as $ip) : ?>
          <div data-repeater-item style="display: flex; gap: 8px; align-items: flex-start;">
            <textarea name="intro_paragraphs[]" class="field__input" style="flex: 1; height: 68px; padding: 8px 12px;"><?= e($ip) ?></textarea>
            <button type="button" class="btn-admin btn-admin--danger btn-admin--sm" data-repeater-remove>Remove</button>
          </div>
<?php endforeach; ?>
        </div>
        <div><button type="button" class="btn-admin btn-admin--secondary btn-admin--sm" data-repeater-add>+ Add Paragraph</button></div>
      </div>

      <div class="field" data-admin-repeater>
        <span class="field__label">Intro Bullet Highlights (optional)</span>
        <div data-repeater-list class="form-stack">
<?php foreach ($introBullets as $ib) : ?>
          <div data-repeater-item class="form-grid-2" style="grid-template-columns: 1fr 2fr auto; gap: 8px; align-items: center;">
            <input type="text" name="highlight_labels[]" class="field__input" value="<?= e($ib['label']) ?>" placeholder="Bold label">
            <input type="text" name="highlight_details[]" class="field__input" value="<?= e($ib['detail']) ?>" placeholder="Highlight text">
            <button type="button" class="btn-admin btn-admin--danger btn-admin--sm" data-repeater-remove>Remove</button>
          </div>
<?php endforeach; ?>
        </div>
        <div><button type="button" class="btn-admin btn-admin--secondary btn-admin--sm" data-repeater-add>+ Add Highlight</button></div>
      </div>
    </div>
  </div>

  <!-- 3 Structured Repeatable Sections -->
<?php foreach ($sections as $sIdx => $sec) : ?>
  <div class="admin-card">
    <h2 class="admin-card__title">Section <?= $sIdx + 1 ?>: <?= e($sec['title'] ?? '') ?></h2>
    <div class="form-stack">
      <div class="form-grid-2">
        <div class="field">
          <label class="field__label">Eyebrow</label>
          <input type="text" name="sec[<?= $sIdx ?>][eyebrow]" class="field__input" value="<?= e($sec['eyebrow'] ?? '') ?>">
        </div>
        <div class="field">
          <label class="field__label">Heading</label>
          <input type="text" name="sec[<?= $sIdx ?>][title]" class="field__input" value="<?= e($sec['title'] ?? '') ?>">
        </div>
      </div>
      <div class="field">
        <label class="field__label">Section Description</label>
        <textarea name="sec[<?= $sIdx ?>][description]" class="field__input" style="height: 60px; padding: 8px 12px;"><?= e($sec['description'] ?? '') ?></textarea>
      </div>

      <div class="field" data-admin-repeater>
        <span class="field__label">Repeatable Items</span>
        <div data-repeater-list class="form-stack">
<?php foreach (($sec['items'] ?? []) as $item) : ?>
          <div data-repeater-item style="display: grid; grid-template-columns: <?= $sec['layout'] === 'method_list' ? '70px ' : '' ?>1fr 2fr auto; gap: 8px; align-items: center;">
<?php if ($sec['layout'] === 'method_list') : ?>
            <input type="text" name="sec[<?= $sIdx ?>][item_num][]" class="field__input" value="<?= e($item['num'] ?? '') ?>" placeholder="01">
<?php endif; ?>
            <input type="text" name="sec[<?= $sIdx ?>][item_title][]" class="field__input" value="<?= e($item['title'] ?? '') ?>" placeholder="Item title">
            <input type="text" name="sec[<?= $sIdx ?>][item_desc][]" class="field__input" value="<?= e($item['description'] ?? '') ?>" placeholder="Item description">
            <button type="button" class="btn-admin btn-admin--danger btn-admin--sm" data-repeater-remove>Remove</button>
          </div>
<?php endforeach; ?>
        </div>
        <div><button type="button" class="btn-admin btn-admin--secondary btn-admin--sm" data-repeater-add>+ Add Item</button></div>
      </div>
    </div>
  </div>
<?php endforeach; ?>

<?php if ($canEdit) : ?>
  <div style="display: flex; gap: 10px; flex-wrap: wrap;">
    <button type="submit" name="submit_action" value="publish" class="btn-admin btn-admin--primary">Publish Level</button>
    <button type="submit" name="submit_action" value="draft" class="btn-admin btn-admin--secondary">Save as Draft</button>
    <a href="<?= base_url('academics/' . e($level['slug']) . '?preview=1') ?>" target="_blank" rel="noopener noreferrer" class="btn-admin btn-admin--secondary">Preview</a>
  </div>
<?php endif; ?>
</form>
