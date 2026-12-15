<?php

declare(strict_types=1);

use App\Controllers\Admin\PageContentController;
use App\Core\Auth;
use App\Core\Csrf;

$editing = $editItem !== null;
$canEdit = Auth::hasPermission('content.edit');
$paras = $editing ? PageContentController::extractParagraphs($editItem['body_html'] ?? '') : [''];
$features = ($editing && !empty($editItem['features'])) ? $editItem['features'] : [['label' => '', 'detail' => '']];
?>
<div class="page-head">
  <div>
    <h1 class="page-head__title">Infrastructure &amp; Facilities</h1>
    <p class="page-head__sub">Manage campus infrastructure sections with structured feature bullet lists.</p>
  </div>
  <div style="display: flex; gap: 8px;">
    <a href="<?= base_url('admin/content/pages?slug=infrastructure') ?>" class="btn-admin btn-admin--secondary">Edit Intro &amp; SEO</a>
    <a href="<?= base_url('infrastructure?preview=1') ?>" target="_blank" rel="noopener noreferrer" class="btn-admin btn-admin--secondary">Preview</a>
  </div>
</div>

<?php if ($canEdit) : ?>
<div class="admin-card">
  <h2 class="admin-card__title"><?= $editing ? 'Edit Infrastructure: ' . e($editItem['title']) : 'Add Infrastructure Section' ?></h2>
  <form method="post" action="<?= base_url('admin/content/facilities/save') ?>" enctype="multipart/form-data" class="form-stack">
    <?= Csrf::field() ?>
<?php if ($editing) : ?>
    <input type="hidden" name="id" value="<?= (int) $editItem['id'] ?>">
<?php endif; ?>

    <div class="form-grid-2">
      <div class="field">
        <label class="field__label">Eyebrow</label>
        <input type="text" name="eyebrow" class="field__input" value="<?= e($editItem['eyebrow'] ?? '') ?>" placeholder="e.g. DIGITAL LEARNING">
      </div>
      <div class="field">
        <label class="field__label">Heading</label>
        <input type="text" name="title" class="field__input" required value="<?= e($editItem['title'] ?? '') ?>" placeholder="e.g. Smart Classrooms">
      </div>
      <div class="field">
        <label class="field__label">Select Image</label>
        <?= \App\Core\View::renderPartial('admin/components/media_picker', [
            'pickerName' => 'image_id',
            'pickerValue' => $editing ? (string) ($editItem['image_id'] ?? '') : '',
            'mediaList' => $mediaList,
        ]) ?>
      </div>
      <div class="field">
        <label class="field__label">Or Upload Image</label>
        <input type="file" name="image_file" class="field__input" style="padding-top: 7px;" accept=".jpg,.jpeg,.png,.webp">
      </div>
      <div class="field">
        <label class="field__label">Sort Order</label>
        <input type="number" name="infra_sort_order" class="field__input" value="<?= e($editItem['infra_sort_order'] ?? '1') ?>">
      </div>
      <div class="field" style="justify-content: flex-end;">
        <label style="display: inline-flex; align-items: center; gap: 8px; height: 38px; font-size: 13.5px;">
          <input type="checkbox" name="is_active" value="1" <?= (!$editing || (int) $editItem['is_active'] === 1) ? 'checked' : '' ?>>
          <span>Visible on Infrastructure page</span>
        </label>
      </div>
    </div>

    <div class="field" data-admin-repeater>
      <span class="field__label">Lead Paragraphs</span>
      <div data-repeater-list class="form-stack">
<?php foreach ($paras as $p) : ?>
        <div data-repeater-item style="display: flex; gap: 8px; align-items: flex-start;">
          <textarea name="paragraphs[]" class="field__input" style="flex: 1; height: 68px; padding: 8px 12px;"><?= e($p) ?></textarea>
          <button type="button" class="btn-admin btn-admin--danger btn-admin--sm" data-repeater-remove>Remove</button>
        </div>
<?php endforeach; ?>
      </div>
      <div><button type="button" class="btn-admin btn-admin--secondary btn-admin--sm" data-repeater-add>+ Add Paragraph</button></div>
    </div>

    <div class="field" data-admin-repeater>
      <span class="field__label">Feature List Bullets</span>
      <div data-repeater-list class="form-stack">
<?php foreach ($features as $feat) : ?>
        <div data-repeater-item style="display: grid; grid-template-columns: 1fr 2fr auto; gap: 8px; align-items: center;">
          <input type="text" name="feature_labels[]" class="field__input" value="<?= e($feat['label'] ?? '') ?>" placeholder="Feature title">
          <input type="text" name="feature_details[]" class="field__input" value="<?= e($feat['detail'] ?? '') ?>" placeholder="Feature description">
          <button type="button" class="btn-admin btn-admin--danger btn-admin--sm" data-repeater-remove>Remove</button>
        </div>
<?php endforeach; ?>
      </div>
      <div><button type="button" class="btn-admin btn-admin--secondary btn-admin--sm" data-repeater-add>+ Add Feature</button></div>
    </div>

    <div class="field">
      <label class="field__label">Closing Note (optional)</label>
      <textarea name="closing_note" class="field__input" style="height: 60px; padding: 8px 12px;"><?= e($editItem['closing_note'] ?? '') ?></textarea>
    </div>

    <div style="display: flex; gap: 8px;">
      <button type="submit" class="btn-admin btn-admin--primary"><?= $editing ? 'Update Infrastructure' : 'Add Infrastructure' ?></button>
<?php if ($editing) : ?>
      <a href="<?= base_url('admin/content/facilities') ?>" class="btn-admin btn-admin--secondary">Cancel</a>
<?php endif; ?>
    </div>
  </form>
</div>
<?php endif; ?>

<div class="admin-card">
  <h2 class="admin-card__title">Infrastructure Sections</h2>
  <div class="table-wrap">
    <table class="admin-table">
      <thead>
        <tr>
          <th>Order</th>
          <th>Eyebrow</th>
          <th>Title</th>
          <th>Status</th>
<?php if ($canEdit) : ?>
          <th style="text-align: right;">Actions</th>
<?php endif; ?>
        </tr>
      </thead>
      <tbody>
<?php foreach ($items as $it) : ?>
        <tr>
          <td><?= (int) $it['infra_sort_order'] ?></td>
          <td><?= e($it['eyebrow'] ?? '') ?></td>
          <td style="font-weight: 500;"><?= e($it['title']) ?></td>
          <td><span class="badge-pill <?= (int) $it['is_active'] === 1 ? 'badge-pill--dark' : 'badge-pill--muted' ?>"><?= (int) $it['is_active'] === 1 ? 'Visible' : 'Hidden' ?></span></td>
<?php if ($canEdit) : ?>
          <td style="text-align: right; white-space: nowrap;">
            <a href="<?= base_url('admin/content/facilities?edit=' . (int) $it['id']) ?>" class="btn-admin btn-admin--secondary btn-admin--sm">Edit</a>
            <form method="post" action="<?= base_url('admin/content/facilities/' . (int) $it['id'] . '/delete') ?>" style="display: inline;" onsubmit="return confirm('Delete this infrastructure section?');">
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
</div>
