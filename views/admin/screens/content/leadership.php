<?php

declare(strict_types=1);

use App\Controllers\Admin\PageContentController;
use App\Core\Auth;
use App\Core\Csrf;

$editing = $editItem !== null;
$canEdit = Auth::hasPermission('content.edit');
$quoteParas = $editing ? PageContentController::extractParagraphs($editItem['quote_html'] ?? '') : [''];
?>
<div class="page-head">
  <div>
    <h1 class="page-head__title">Leadership &amp; Founder's Message</h1>
    <p class="page-head__sub">Manage the Founder's message and Executive Board members shown on the About page.</p>
  </div>
  <a href="<?= base_url('about') ?>" target="_blank" rel="noopener noreferrer" class="btn-admin btn-admin--secondary">Preview About Page</a>
</div>

<?php if ($canEdit) : ?>
<div class="admin-card">
  <h2 class="admin-card__title"><?= $editing ? 'Edit Leader: ' . e($editItem['name']) : 'Add Board Member' ?></h2>
  <form method="post" action="<?= base_url('admin/content/leadership/save') ?>" enctype="multipart/form-data" class="form-stack">
    <?= Csrf::field() ?>
<?php if ($editing) : ?>
    <input type="hidden" name="id" value="<?= (int) $editItem['id'] ?>">
<?php endif; ?>

    <div class="form-grid-2">
      <div class="field">
        <label class="field__label">Full Name &amp; Credentials</label>
        <input type="text" name="name" class="field__input" required value="<?= e($editItem['name'] ?? '') ?>" placeholder="e.g. R. Easwari M.Sc., B.Ed.">
      </div>
      <div class="field">
        <label class="field__label">Role Title</label>
        <input type="text" name="role_title" class="field__input" required value="<?= e($editItem['role_title'] ?? '') ?>" placeholder="e.g. Principal">
      </div>
      <div class="field">
        <label class="field__label">Select Photo</label>
        <?= \App\Core\View::renderPartial('admin/components/media_picker', [
            'pickerName' => 'photo_id',
            'pickerValue' => $editing ? (string) ($editItem['photo_id'] ?? '') : '',
            'mediaList' => $mediaList,
        ]) ?>
      </div>
      <div class="field">
        <label class="field__label">Or Upload Photo</label>
        <input type="file" name="photo_file" class="field__input" style="padding-top: 7px;" accept=".jpg,.jpeg,.png,.webp">
      </div>
      <div class="field">
        <label class="field__label">Sort Order</label>
        <input type="number" name="sort_order" class="field__input" value="<?= e($editItem['sort_order'] ?? '1') ?>">
      </div>
    </div>

    <div style="display: flex; gap: 18px; flex-wrap: wrap;">
      <label style="display: inline-flex; align-items: center; gap: 8px; font-size: 13.5px;">
        <input type="checkbox" name="is_founder" value="1" <?= ($editing && (int) $editItem['is_founder'] === 1) ? 'checked' : '' ?>>
        <span>Show in Founder's Message section</span>
      </label>
      <label style="display: inline-flex; align-items: center; gap: 8px; font-size: 13.5px;">
        <input type="checkbox" name="show_in_board" value="1" <?= (!$editing || (int) $editItem['show_in_board'] === 1) ? 'checked' : '' ?>>
        <span>Show in Executive Board grid</span>
      </label>
      <label style="display: inline-flex; align-items: center; gap: 8px; font-size: 13.5px;">
        <input type="checkbox" name="is_active" value="1" <?= (!$editing || (int) $editItem['is_active'] === 1) ? 'checked' : '' ?>>
        <span>Active</span>
      </label>
    </div>

    <div class="form-grid-2">
      <div class="field">
        <label class="field__label">Founder Quote Eyebrow (optional)</label>
        <input type="text" name="quote_eyebrow" class="field__input" value="<?= e($editItem['quote_eyebrow'] ?? '') ?>">
      </div>
      <div class="field">
        <label class="field__label">Founder Quote Title (optional)</label>
        <input type="text" name="quote_title" class="field__input" value="<?= e($editItem['quote_title'] ?? '') ?>">
      </div>
    </div>

    <div class="field" data-admin-repeater>
      <span class="field__label">Founder Message Paragraphs (for Founder)</span>
      <div data-repeater-list class="form-stack">
<?php foreach ($quoteParas as $qp) : ?>
        <div data-repeater-item style="display: flex; gap: 8px; align-items: flex-start;">
          <textarea name="quote_paragraphs[]" class="field__input" style="flex: 1; height: 70px; padding: 8px 12px;"><?= e($qp) ?></textarea>
          <button type="button" class="btn-admin btn-admin--danger btn-admin--sm" data-repeater-remove>Remove</button>
        </div>
<?php endforeach; ?>
      </div>
      <div><button type="button" class="btn-admin btn-admin--secondary btn-admin--sm" data-repeater-add>+ Add Paragraph</button></div>
    </div>

    <div style="display: flex; gap: 8px;">
      <button type="submit" class="btn-admin btn-admin--primary"><?= $editing ? 'Update Leader' : 'Add Leader' ?></button>
<?php if ($editing) : ?>
      <a href="<?= base_url('admin/content/leadership') ?>" class="btn-admin btn-admin--secondary">Cancel</a>
<?php endif; ?>
    </div>
  </form>
</div>
<?php endif; ?>

<div class="admin-card">
  <h2 class="admin-card__title">Executive Board &amp; Founder</h2>
  <div class="table-wrap">
    <table class="admin-table">
      <thead>
        <tr>
          <th>Order</th>
          <th>Photo</th>
          <th>Name</th>
          <th>Role</th>
          <th>Status</th>
<?php if ($canEdit) : ?>
          <th style="text-align: right;">Actions</th>
<?php endif; ?>
        </tr>
      </thead>
      <tbody>
<?php foreach ($leaders as $l) : ?>
        <tr>
          <td><?= (int) $l['sort_order'] ?></td>
          <td>
<?php if (!empty($l['photo_path'])) : ?>
            <img src="<?= asset((string) $l['photo_path']) ?>" alt="" style="width: 38px; height: 38px; object-fit: cover; border-radius: 999px;">
<?php endif; ?>
          </td>
          <td style="font-weight: 500;">
            <?= e($l['name']) ?>
<?php if ((int) $l['is_founder'] === 1) : ?>
            <span class="badge-pill badge-pill--dark" style="margin-left: 6px;">Founder</span>
<?php endif; ?>
          </td>
          <td><?= e($l['role_title']) ?></td>
          <td><span class="badge-pill <?= (int) $l['is_active'] === 1 ? 'badge-pill--dark' : 'badge-pill--muted' ?>"><?= (int) $l['is_active'] === 1 ? 'Visible' : 'Hidden' ?></span></td>
<?php if ($canEdit) : ?>
          <td style="text-align: right; white-space: nowrap;">
            <a href="<?= base_url('admin/content/leadership?edit=' . (int) $l['id']) ?>" class="btn-admin btn-admin--secondary btn-admin--sm">Edit</a>
            <form method="post" action="<?= base_url('admin/content/leadership/' . (int) $l['id'] . '/delete') ?>" style="display: inline;" onsubmit="return confirm('Delete this leader?');">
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
