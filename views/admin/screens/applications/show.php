<?php

declare(strict_types=1);

use App\Core\Auth;
use App\Core\Csrf;

$canEdit = Auth::hasPermission('applications.edit');
$education = $application['education'] ?? [];
$experience = $application['experience'] ?? [];
?>
<div class="page-head">
  <div>
    <h1 class="page-head__title">Application #<?= (int) $application['id'] ?>: <?= e($application['name']) ?></h1>
    <p class="page-head__sub">Submitted on <?= e(date('d M Y, h:i A', strtotime((string) $application['created_at']))) ?></p>
  </div>
  <div style="display: flex; gap: 8px;">
<?php if (!empty($application['resume_path'])) : ?>
    <a href="<?= base_url('admin/applications/' . (int) $application['id'] . '/resume') ?>" class="btn-admin btn-admin--primary">Download Resume</a>
<?php endif; ?>
    <a href="<?= base_url('admin/applications') ?>" class="btn-admin btn-admin--secondary">&larr; All Applications</a>
  </div>
</div>

<div class="form-grid-2" style="align-items: start; margin-bottom: 16px;">
  <div class="admin-card">
    <h2 class="admin-card__title">Candidate Details</h2>
    <dl style="display: grid; grid-template-columns: 120px 1fr; gap: 10px 16px; font-size: 13.5px; margin: 0;">
      <dt style="color: var(--admin-muted);">Name</dt>
      <dd style="margin: 0; font-weight: 500;"><?= e($application['name']) ?></dd>
      <dt style="color: var(--admin-muted);">Email</dt>
      <dd style="margin: 0;"><?= e($application['email'] ?? '—') ?></dd>
      <dt style="color: var(--admin-muted);">Phone</dt>
      <dd style="margin: 0;"><a href="tel:<?= e($application['phone']) ?>"><?= e($application['phone']) ?></a></dd>
      <dt style="color: var(--admin-muted);">Address</dt>
      <dd style="margin: 0;"><?= e(trim(($application['street_address'] ?? '') . ' ' . ($application['city'] ?? '') . ', ' . ($application['state'] ?? '') . ' ' . ($application['pincode'] ?? ''), ' ,') ?: '—') ?></dd>
      <dt style="color: var(--admin-muted);">Resume</dt>
      <dd style="margin: 0;">
<?php if (!empty($application['resume_path'])) : ?>
        <a href="<?= base_url('admin/applications/' . (int) $application['id'] . '/resume') ?>"><?= e($application['resume_original_name'] ?: 'Download Resume') ?></a>
<?php else : ?>
        <span style="color: var(--admin-muted);">No resume uploaded</span>
<?php endif; ?>
      </dd>
    </dl>
  </div>

  <div class="admin-card">
    <h2 class="admin-card__title">Status &amp; Internal Notes</h2>
<?php if ($canEdit) : ?>
    <form method="post" action="<?= base_url('admin/applications/' . (int) $application['id']) ?>" class="form-stack">
      <?= Csrf::field() ?>
      <div class="field">
        <label class="field__label">Status</label>
        <select name="status" class="field__select">
<?php foreach ($statuses as $k => $label) : ?>
          <option value="<?= e($k) ?>" <?= $application['status'] === $k ? 'selected' : '' ?>><?= e($label) ?></option>
<?php endforeach; ?>
        </select>
      </div>
      <div class="field">
        <label class="field__label">Internal Notes</label>
        <textarea name="notes" class="field__input" style="height: 100px; padding: 10px 12px;" placeholder="Interview feedback, subject specialization, or remarks..."><?= e($application['notes'] ?? '') ?></textarea>
      </div>
      <div><button type="submit" class="btn-admin btn-admin--primary">Save Update</button></div>
    </form>
    <form method="post" action="<?= base_url('admin/applications/' . (int) $application['id'] . '/delete') ?>" style="margin-top: 14px; padding-top: 14px; border-top: 1px solid var(--admin-border);" onsubmit="return confirm('Delete this application permanently?');">
      <?= Csrf::field() ?>
      <button type="submit" class="btn-admin btn-admin--danger btn-admin--sm">Delete Application</button>
    </form>
<?php else : ?>
    <p style="font-size: 13.5px;">Status: <strong><?= e($statuses[$application['status']] ?? $application['status']) ?></strong></p>
    <p style="font-size: 13.5px; color: var(--admin-muted);"><?= nl2br(e($application['notes'] ?? 'No notes recorded.')) ?></p>
<?php endif; ?>
  </div>
</div>

<div class="form-grid-2" style="align-items: start;">
  <div class="admin-card">
    <h2 class="admin-card__title">Education (<?= count($education) ?>)</h2>
<?php if (empty($education)) : ?>
    <div style="font-size: 13px; color: var(--admin-muted);">No education details provided.</div>
<?php else : ?>
    <div class="table-wrap">
      <table class="admin-table">
        <thead><tr><th>Degree</th><th>Year</th><th>Institution</th></tr></thead>
        <tbody>
<?php foreach ($education as $edu) : ?>
          <tr>
            <td style="font-weight: 500;"><?= e($edu['degree_title'] ?? '—') ?></td>
            <td><?= e((string) ($edu['graduated_year'] ?? '—')) ?></td>
            <td><?= e($edu['institution_name'] ?? '—') ?></td>
          </tr>
<?php endforeach; ?>
        </tbody>
      </table>
    </div>
<?php endif; ?>
  </div>

  <div class="admin-card">
    <h2 class="admin-card__title">Experience (<?= count($experience) ?>)</h2>
<?php if (empty($experience)) : ?>
    <div style="font-size: 13px; color: var(--admin-muted);">No experience details provided.</div>
<?php else : ?>
    <div class="table-wrap">
      <table class="admin-table">
        <thead><tr><th>Institute</th><th>Years</th><th>Responsibilities</th></tr></thead>
        <tbody>
<?php foreach ($experience as $exp) : ?>
          <tr>
            <td style="font-weight: 500;"><?= e($exp['institute_name'] ?? '—') ?></td>
            <td><?= e((string) ($exp['years_experience'] ?? '—')) ?></td>
            <td><?= nl2br(e($exp['job_responsibilities'] ?? '—')) ?></td>
          </tr>
<?php endforeach; ?>
        </tbody>
      </table>
    </div>
<?php endif; ?>
  </div>
</div>
