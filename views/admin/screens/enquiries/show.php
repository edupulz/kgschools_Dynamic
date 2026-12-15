<?php

declare(strict_types=1);

use App\Core\Auth;
use App\Core\Csrf;

$canEdit = Auth::hasPermission('enquiries.edit');
?>
<div class="page-head">
  <div>
    <h1 class="page-head__title">Enquiry #<?= (int) $enquiry['id'] ?>: <?= e($enquiry['student_name']) ?></h1>
    <p class="page-head__sub">Submitted on <?= e(date('d M Y, h:i A', strtotime((string) $enquiry['created_at']))) ?></p>
  </div>
  <a href="<?= base_url('admin/enquiries') ?>" class="btn-admin btn-admin--secondary">&larr; All Enquiries</a>
</div>

<div class="form-grid-2" style="align-items: start;">
  <div class="admin-card">
    <h2 class="admin-card__title">Student &amp; Parent Details</h2>
    <dl style="display: grid; grid-template-columns: 140px 1fr; gap: 10px 16px; font-size: 13.5px; margin: 0;">
      <dt style="color: var(--admin-muted);">Student Name</dt>
      <dd style="margin: 0; font-weight: 500;"><?= e($enquiry['student_name']) ?></dd>
      <dt style="color: var(--admin-muted);">Father / Guardian</dt>
      <dd style="margin: 0;"><?= e($enquiry['father_name']) ?></dd>
      <dt style="color: var(--admin-muted);">Phone</dt>
      <dd style="margin: 0;"><a href="tel:<?= e($enquiry['phone']) ?>"><?= e($enquiry['phone']) ?></a></dd>
      <dt style="color: var(--admin-muted);">Grade</dt>
      <dd style="margin: 0;"><span class="badge-pill"><?= e($enquiry['grade']) ?></span></dd>
      <dt style="color: var(--admin-muted);">Address</dt>
      <dd style="margin: 0;"><?= nl2br(e($enquiry['address'] ?? '—')) ?></dd>
    </dl>
  </div>

  <div class="admin-card">
    <h2 class="admin-card__title">Status &amp; Internal Notes</h2>
<?php if ($canEdit) : ?>
    <form method="post" action="<?= base_url('admin/enquiries/' . (int) $enquiry['id']) ?>" class="form-stack">
      <?= Csrf::field() ?>
      <div class="field">
        <label class="field__label">Status</label>
        <select name="status" class="field__select">
<?php foreach ($statuses as $k => $label) : ?>
          <option value="<?= e($k) ?>" <?= $enquiry['status'] === $k ? 'selected' : '' ?>><?= e($label) ?></option>
<?php endforeach; ?>
        </select>
      </div>
      <div class="field">
        <label class="field__label">Internal Notes</label>
        <textarea name="notes" class="field__input" style="height: 110px; padding: 10px 12px;" placeholder="Add follow-up call notes, visit date, or remarks..."><?= e($enquiry['notes'] ?? '') ?></textarea>
      </div>
      <div style="display: flex; justify-content: space-between; align-items: center; gap: 10px;">
        <button type="submit" class="btn-admin btn-admin--primary">Save Update</button>
      </div>
    </form>
    <form method="post" action="<?= base_url('admin/enquiries/' . (int) $enquiry['id'] . '/delete') ?>" style="margin-top: 14px; padding-top: 14px; border-top: 1px solid var(--admin-border);" onsubmit="return confirm('Delete this enquiry permanently?');">
      <?= Csrf::field() ?>
      <button type="submit" class="btn-admin btn-admin--danger btn-admin--sm">Delete Enquiry</button>
    </form>
<?php else : ?>
    <p style="font-size: 13.5px;">Status: <strong><?= e($statuses[$enquiry['status']] ?? $enquiry['status']) ?></strong></p>
    <p style="font-size: 13.5px; color: var(--admin-muted);"><?= nl2br(e($enquiry['notes'] ?? 'No notes recorded.')) ?></p>
<?php endif; ?>
  </div>
</div>
