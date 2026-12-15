<?php

declare(strict_types=1);

use App\Core\Auth;
use App\Core\Csrf;

$editing = $editItem !== null;
$canEdit = Auth::hasPermission('content.edit');

$toInputDt = static function (?string $dt): string {
    if (empty($dt)) {
        return '';
    }
    return date('Y-m-d\TH:i', strtotime($dt));
};
?>
<div class="page-head">
  <div>
    <h1 class="page-head__title">Announcements</h1>
    <p class="page-head__sub">Manage the scrolling announcement ticker shown at the top of every public page.</p>
  </div>
<?php if ($editing) : ?>
  <a href="<?= base_url('admin/announcements') ?>" class="btn-admin btn-admin--secondary">Cancel Edit</a>
<?php endif; ?>
</div>

<?php if ($canEdit) : ?>
<div class="admin-card">
  <h2 class="admin-card__title"><?= $editing ? 'Edit Announcement' : 'Add Announcement' ?></h2>
  <form method="post" action="<?= base_url('admin/announcements/save') ?>" class="form-stack">
    <?= Csrf::field() ?>
<?php if ($editing) : ?>
    <input type="hidden" name="id" value="<?= (int) $editItem['id'] ?>">
<?php endif; ?>

    <div class="field">
      <label for="text" class="field__label">Announcement Text</label>
      <input type="text" id="text" name="text" class="field__input" required value="<?= e($editItem['text'] ?? '') ?>" placeholder="e.g. Admissions open for 2026–27 · Pre-Primary to Class XII">
    </div>

    <div class="form-grid-2">
      <div class="field">
        <label for="link_text" class="field__label">Link Text (optional)</label>
        <input type="text" id="link_text" name="link_text" class="field__input" value="<?= e($editItem['link_text'] ?? '') ?>" placeholder="e.g. Apply now">
      </div>

      <div class="field">
        <label for="url" class="field__label">Link URL (optional)</label>
        <input type="text" id="url" name="url" class="field__input" value="<?= e($editItem['url'] ?? '') ?>" placeholder="e.g. /admission">
      </div>

      <div class="field">
        <label for="starts_at" class="field__label">Publish Date (optional)</label>
        <input type="datetime-local" id="starts_at" name="starts_at" class="field__input" value="<?= e($toInputDt($editItem['starts_at'] ?? null)) ?>">
      </div>

      <div class="field">
        <label for="ends_at" class="field__label">Expiry Date (optional)</label>
        <input type="datetime-local" id="ends_at" name="ends_at" class="field__input" value="<?= e($toInputDt($editItem['ends_at'] ?? null)) ?>">
      </div>

      <div class="field">
        <label for="sort_order" class="field__label">Sort Order</label>
        <input type="number" id="sort_order" name="sort_order" class="field__input" value="<?= e($editItem['sort_order'] ?? '1') ?>">
      </div>
    </div>

    <div style="display: flex; gap: 20px; flex-wrap: wrap;">
      <label style="display: inline-flex; align-items: center; gap: 8px; font-size: 13.5px; cursor: pointer;">
        <input type="checkbox" name="is_new" value="1" <?= ($editing && (int) $editItem['is_new'] === 1) ? 'checked' : '' ?>>
        <span>Show <strong>NEW</strong> badge</span>
      </label>

      <label style="display: inline-flex; align-items: center; gap: 8px; font-size: 13.5px; cursor: pointer;">
        <input type="checkbox" name="is_active" value="1" <?= (!$editing || (int) $editItem['is_active'] === 1) ? 'checked' : '' ?>>
        <span>Active</span>
      </label>
    </div>

    <div>
      <button type="submit" class="btn-admin btn-admin--primary"><?= $editing ? 'Update Announcement' : 'Add Announcement' ?></button>
    </div>
  </form>
</div>
<?php endif; ?>

<div class="admin-card">
  <h2 class="admin-card__title">All Announcements</h2>
<?php if (empty($items)) : ?>
  <div class="empty-state">
    <div class="empty-state__title">No announcements yet</div>
    <div>Create an announcement above to display it in the public ticker bar.</div>
  </div>
<?php else : ?>
  <div class="table-wrap">
    <table class="admin-table">
      <thead>
        <tr>
          <th>Order</th>
          <th>Text</th>
          <th>Link</th>
          <th>Status</th>
          <th>Schedule</th>
<?php if ($canEdit) : ?>
          <th style="text-align: right;">Actions</th>
<?php endif; ?>
        </tr>
      </thead>
      <tbody>
<?php foreach ($items as $item) : ?>
<?php
$now = time();
$startsOk = empty($item['starts_at']) || strtotime((string) $item['starts_at']) <= $now;
$endsOk = empty($item['ends_at']) || strtotime((string) $item['ends_at']) >= $now;
if ((int) $item['is_active'] === 0) {
    $statusLabel = 'Hidden';
    $statusClass = 'badge-pill badge-pill--muted';
} elseif (!$startsOk) {
    $statusLabel = 'Scheduled';
    $statusClass = 'badge-pill';
} elseif (!$endsOk) {
    $statusLabel = 'Expired';
    $statusClass = 'badge-pill badge-pill--muted';
} else {
    $statusLabel = 'Live';
    $statusClass = 'badge-pill badge-pill--dark';
}
?>
        <tr>
          <td><?= (int) $item['sort_order'] ?></td>
          <td>
<?php if ((int) $item['is_new'] === 1) : ?>
            <span class="badge-pill badge-pill--dark" style="margin-right: 6px;">NEW</span>
<?php endif; ?>
            <?= e($item['text']) ?>
          </td>
          <td>
<?php if (!empty($item['link_text']) && !empty($item['url'])) : ?>
            <a href="<?= e($item['url']) ?>" target="_blank" rel="noopener noreferrer" class="link-muted"><?= e($item['link_text']) ?></a>
<?php else : ?>
            <span style="color: var(--admin-muted);">—</span>
<?php endif; ?>
          </td>
          <td><span class="<?= $statusClass ?>"><?= e($statusLabel) ?></span></td>
          <td style="font-size: 12px; color: var(--admin-muted);">
            <?= !empty($item['starts_at']) ? 'From ' . e(date('d M Y H:i', strtotime((string) $item['starts_at']))) : 'Immediate' ?>
            <?= !empty($item['ends_at']) ? '<br>Until ' . e(date('d M Y H:i', strtotime((string) $item['ends_at']))) : '' ?>
          </td>
<?php if ($canEdit) : ?>
          <td style="text-align: right; white-space: nowrap;">
            <a href="<?= base_url('admin/announcements?edit=' . (int) $item['id']) ?>" class="btn-admin btn-admin--secondary btn-admin--sm">Edit</a>
            <form method="post" action="<?= base_url('admin/announcements/' . (int) $item['id'] . '/delete') ?>" style="display: inline;" onsubmit="return confirm('Delete this announcement?');">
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
