<?php

declare(strict_types=1);

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\View;

$canManage = Auth::hasPermission('media.manage') || Auth::hasPermission('content.edit');
$editing = $editItem !== null;
?>
<div class="page-head">
  <div>
    <h1 class="page-head__title">Downloads</h1>
    <p class="page-head__sub">Manage school brochures, forms, calendars, and downloadable PDFs.</p>
  </div>
</div>

<?php if ($canManage) : ?>
<div class="admin-card">
  <h2 class="admin-card__title"><?= $editing ? 'Edit Download: ' . e($editItem['title']) : 'Add Downloadable PDF' ?></h2>
  <form method="post" action="<?= base_url('admin/media/downloads/save') ?>" enctype="multipart/form-data" class="form-stack">
    <?= Csrf::field() ?>
<?php if ($editing) : ?>
    <input type="hidden" name="id" value="<?= (int) $editItem['id'] ?>">
<?php endif; ?>
    <div class="form-grid-3">
      <div class="field">
        <label class="field__label">Title</label>
        <input type="text" name="title" class="field__input" required value="<?= e($editItem['title'] ?? '') ?>" placeholder="e.g. Admission Brochure 2026–27">
      </div>
      <div class="field">
        <label class="field__label">Category</label>
        <input type="text" name="category" class="field__input" value="<?= e($editItem['category'] ?? 'General') ?>" placeholder="e.g. Admissions, Academics, Circulars">
      </div>
      <div class="field">
        <label class="field__label">Sort Order</label>
        <input type="number" name="sort_order" class="field__input" value="<?= e($editItem['sort_order'] ?? (string) (count($downloads) + 1)) ?>">
      </div>
      <div class="field">
        <label class="field__label">Select Existing PDF</label>
        <?= View::renderPartial('admin/components/media_picker', [
            'pickerName' => 'media_id',
            'pickerType' => 'pdfs',
            'pickerValue' => $editing ? (string) ($editItem['media_id'] ?? '') : '',
            'mediaList' => $pdfList,
        ]) ?>
      </div>
      <div class="field">
        <label class="field__label">Or Upload New PDF</label>
        <input type="file" name="pdf_file" class="field__input" style="padding-top: 7px;" accept=".pdf">
      </div>
      <div class="field">
        <label class="field__label">Button Label</label>
        <input type="text" name="cta_label" class="field__input" value="<?= e($editItem['cta_label'] ?? 'Download PDF') ?>">
      </div>
      <div class="field">
        <label class="field__label">Eyebrow (optional)</label>
        <input type="text" name="eyebrow" class="field__input" value="<?= e($editItem['eyebrow'] ?? '') ?>">
      </div>
      <div class="field">
        <label class="field__label">Slug (optional)</label>
        <input type="text" name="slug" class="field__input" value="<?= e($editItem['slug'] ?? '') ?>" placeholder="auto-generated">
      </div>
      <div class="field">
        <label class="field__label">External / Direct File URL (optional)</label>
        <input type="text" name="file_url" class="field__input" value="<?= e($editItem['file_url'] ?? '') ?>" placeholder="uploads/documents/...">
      </div>
      <div class="field" style="grid-column: 1 / -1;">
        <label class="field__label">Description (optional)</label>
        <textarea name="description" class="field__input" style="height: 64px; padding: 8px 12px;"><?= e($editItem['description'] ?? '') ?></textarea>
      </div>
    </div>

    <label style="display: inline-flex; align-items: center; gap: 8px; font-size: 13.5px;">
      <input type="checkbox" name="is_active" value="1" <?= (!$editing || (int) $editItem['is_active'] === 1) ? 'checked' : '' ?>>
      <span>Visible on website</span>
    </label>

    <div style="display: flex; gap: 8px;">
      <button type="submit" class="btn-admin btn-admin--primary"><?= $editing ? 'Update Download' : 'Add Download' ?></button>
<?php if ($editing) : ?>
      <a href="<?= base_url('admin/media/downloads') ?>" class="btn-admin btn-admin--secondary">Cancel</a>
<?php endif; ?>
    </div>
  </form>
</div>
<?php endif; ?>

<div class="admin-card">
  <h2 class="admin-card__title">All Downloads (<?= count($downloads) ?>)</h2>
<?php if (empty($downloads)) : ?>
  <div class="empty-state">
    <div class="empty-state__title">No downloads yet</div>
    <div>Add a downloadable PDF using the form above.</div>
  </div>
<?php else : ?>
  <div class="table-wrap">
    <table class="admin-table">
      <thead>
        <tr>
          <th>Order</th>
          <th>Title</th>
          <th>Category</th>
          <th>PDF File</th>
          <th>Status</th>
<?php if ($canManage) : ?>
          <th style="text-align: right;">Actions</th>
<?php endif; ?>
        </tr>
      </thead>
      <tbody>
<?php foreach ($downloads as $dl) : ?>
        <tr>
          <td><?= (int) $dl['sort_order'] ?></td>
          <td style="font-weight: 500;"><?= e($dl['title']) ?></td>
          <td><span class="badge-pill"><?= e($dl['category'] ?? 'General') ?></span></td>
          <td style="font-size: 12.5px;">
<?php if (!empty($dl['file_url'])) : ?>
            <a href="<?= e(asset((string) $dl['file_url'])) ?>" target="_blank" rel="noopener noreferrer"><?= e($dl['media_name'] ?: basename((string) $dl['file_url'])) ?></a>
<?php else : ?>
            <span style="color: var(--admin-muted);">—</span>
<?php endif; ?>
          </td>
          <td><span class="badge-pill <?= (int) $dl['is_active'] === 1 ? 'badge-pill--dark' : 'badge-pill--muted' ?>"><?= (int) $dl['is_active'] === 1 ? 'Visible' : 'Hidden' ?></span></td>
<?php if ($canManage) : ?>
          <td style="text-align: right; white-space: nowrap;">
            <a href="<?= base_url('admin/media/downloads?edit=' . (int) $dl['id']) ?>" class="btn-admin btn-admin--secondary btn-admin--sm">Edit</a>
            <form method="post" action="<?= base_url('admin/media/downloads/' . (int) $dl['id'] . '/toggle') ?>" style="display: inline;">
              <?= Csrf::field() ?>
              <button type="submit" class="btn-admin btn-admin--secondary btn-admin--sm"><?= (int) $dl['is_active'] === 1 ? 'Hide' : 'Show' ?></button>
            </form>
            <form method="post" action="<?= base_url('admin/media/downloads/' . (int) $dl['id'] . '/delete') ?>" style="display: inline;" onsubmit="return confirm('Delete this download?');">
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
