<?php

declare(strict_types=1);
?>
<div class="page-head">
  <div>
    <h1 class="page-head__title">Academics &amp; Level Pages</h1>
    <p class="page-head__sub">Manage the 4 academic stages (learning areas, teaching methods, skills) and overview settings.</p>
  </div>
  <div style="display: flex; gap: 8px;">
    <a href="<?= base_url('admin/content/pages?slug=academics') ?>" class="btn-admin btn-admin--secondary">Edit Overview &amp; SEO</a>
    <a href="<?= base_url('academics?preview=1') ?>" target="_blank" rel="noopener noreferrer" class="btn-admin btn-admin--secondary">Preview Overview</a>
  </div>
</div>

<div class="admin-card">
  <div class="table-wrap">
    <table class="admin-table">
      <thead>
        <tr>
          <th>Stage</th>
          <th>Level</th>
          <th>Classes</th>
          <th>Status</th>
          <th style="text-align: right;">Actions</th>
        </tr>
      </thead>
      <tbody>
<?php foreach ($levels as $lvl) : ?>
        <tr>
          <td><?= e($lvl['stage_label']) ?></td>
          <td style="font-weight: 500;"><?= e($lvl['short_name']) ?></td>
          <td><?= e($lvl['classes_label']) ?></td>
          <td>
            <span class="badge-pill <?= ($lvl['status'] ?? 'published') === 'published' ? 'badge-pill--dark' : 'badge-pill--muted' ?>">
              <?= e(ucfirst((string) ($lvl['status'] ?? 'published'))) ?>
            </span>
          </td>
          <td style="text-align: right; white-space: nowrap;">
            <a href="<?= base_url('academics/' . e($lvl['slug']) . '?preview=1') ?>" target="_blank" rel="noopener noreferrer" class="btn-admin btn-admin--secondary btn-admin--sm">Preview</a>
            <a href="<?= base_url('admin/content/academics/' . (int) $lvl['id'] . '/edit') ?>" class="btn-admin btn-admin--primary btn-admin--sm">Edit</a>
          </td>
        </tr>
<?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
