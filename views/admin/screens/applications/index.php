<?php

declare(strict_types=1);

$exportQuery = http_build_query(array_filter([
    'q' => $q ?? '',
    'status' => $status ?? '',
]));
?>
<div class="page-head">
  <div>
    <h1 class="page-head__title">Job Applications</h1>
    <p class="page-head__sub">Review candidate applications, education &amp; experience, resumes, and export CSV.</p>
  </div>
  <a href="<?= base_url('admin/applications/export.csv' . ($exportQuery !== '' ? '?' . $exportQuery : '')) ?>" class="btn-admin btn-admin--secondary">Export CSV</a>
</div>

<div class="admin-card">
  <form method="get" action="<?= base_url('admin/applications') ?>" style="display: flex; gap: 10px; flex-wrap: wrap; align-items: flex-end; margin-bottom: 16px;">
    <div class="field" style="flex: 1; min-width: 220px;">
      <label class="field__label">Search</label>
      <input type="text" name="q" class="field__input" value="<?= e($q) ?>" placeholder="Candidate name, email, or phone...">
    </div>
    <div class="field" style="min-width: 160px;">
      <label class="field__label">Status</label>
      <select name="status" class="field__select">
        <option value="">All Statuses</option>
<?php foreach ($statuses as $k => $label) : ?>
        <option value="<?= e($k) ?>" <?= $status === $k ? 'selected' : '' ?>><?= e($label) ?></option>
<?php endforeach; ?>
      </select>
    </div>
    <button type="submit" class="btn-admin btn-admin--secondary">Filter</button>
<?php if ($q !== '' || $status !== '') : ?>
    <a href="<?= base_url('admin/applications') ?>" class="btn-admin btn-admin--secondary">Reset</a>
<?php endif; ?>
  </form>

<?php if (empty($applications)) : ?>
  <div class="empty-state">
    <div class="empty-state__title">No job applications found</div>
    <div>Try adjusting your search or status filter.</div>
  </div>
<?php else : ?>
  <div class="table-wrap">
    <table class="admin-table">
      <thead>
        <tr>
          <th>Applicant</th>
          <th>Contact</th>
          <th>Location</th>
          <th>Resume</th>
          <th>Status</th>
          <th>Submitted</th>
          <th style="text-align: right;">Action</th>
        </tr>
      </thead>
      <tbody>
<?php foreach ($applications as $app) : ?>
        <tr>
          <td style="font-weight: 500;"><?= e($app['name']) ?></td>
          <td style="font-size: 12.5px;">
            <div><?= e($app['phone']) ?></div>
            <div style="color: var(--admin-muted);"><?= e($app['email'] ?? '—') ?></div>
          </td>
          <td style="font-size: 12.5px; color: var(--admin-muted);"><?= e(trim(($app['city'] ?? '') . ', ' . ($app['state'] ?? ''), ', ') ?: '—') ?></td>
          <td style="font-size: 12.5px;">
<?php if (!empty($app['resume_path'])) : ?>
            <a href="<?= base_url('admin/applications/' . (int) $app['id'] . '/resume') ?>" class="badge-pill badge-pill--dark">Download</a>
<?php else : ?>
            <span style="color: var(--admin-muted);">—</span>
<?php endif; ?>
          </td>
          <td>
            <span class="badge-pill <?= $app['status'] === 'hired' ? 'badge-pill--dark' : ($app['status'] === 'rejected' ? 'badge-pill--muted' : '') ?>">
              <?= e($statuses[$app['status']] ?? ucfirst((string) $app['status'])) ?>
            </span>
          </td>
          <td style="font-size: 12.5px; color: var(--admin-muted);"><?= e(date('d M Y', strtotime((string) $app['created_at']))) ?></td>
          <td style="text-align: right;">
            <a href="<?= base_url('admin/applications/' . (int) $app['id']) ?>" class="btn-admin btn-admin--primary btn-admin--sm">View</a>
          </td>
        </tr>
<?php endforeach; ?>
      </tbody>
    </table>
  </div>
<?php endif; ?>
</div>
