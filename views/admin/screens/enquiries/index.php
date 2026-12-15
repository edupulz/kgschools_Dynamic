<?php

declare(strict_types=1);

$exportQuery = http_build_query(array_filter([
    'q' => $q ?? '',
    'status' => $status ?? '',
    'grade' => $grade ?? '',
]));
?>
<div class="page-head">
  <div>
    <h1 class="page-head__title">Admission Enquiries</h1>
    <p class="page-head__sub">Search, filter, update status, and export student admission enquiries.</p>
  </div>
  <a href="<?= base_url('admin/enquiries/export.csv' . ($exportQuery !== '' ? '?' . $exportQuery : '')) ?>" class="btn-admin btn-admin--secondary">Export CSV</a>
</div>

<div class="admin-card">
  <form method="get" action="<?= base_url('admin/enquiries') ?>" style="display: flex; gap: 10px; flex-wrap: wrap; align-items: flex-end; margin-bottom: 16px;">
    <div class="field" style="flex: 1; min-width: 220px;">
      <label class="field__label">Search</label>
      <input type="text" name="q" class="field__input" value="<?= e($q) ?>" placeholder="Student name, father name, or phone...">
    </div>
    <div class="field" style="min-width: 150px;">
      <label class="field__label">Status</label>
      <select name="status" class="field__select">
        <option value="">All Statuses</option>
<?php foreach ($statuses as $k => $label) : ?>
        <option value="<?= e($k) ?>" <?= $status === $k ? 'selected' : '' ?>><?= e($label) ?></option>
<?php endforeach; ?>
      </select>
    </div>
    <div class="field" style="min-width: 130px;">
      <label class="field__label">Grade</label>
      <select name="grade" class="field__select">
        <option value="">All Grades</option>
<?php foreach ($grades as $g) : ?>
        <option value="<?= e($g) ?>" <?= $grade === $g ? 'selected' : '' ?>><?= e($g) ?></option>
<?php endforeach; ?>
      </select>
    </div>
    <button type="submit" class="btn-admin btn-admin--secondary">Filter</button>
<?php if ($q !== '' || $status !== '' || $grade !== '') : ?>
    <a href="<?= base_url('admin/enquiries') ?>" class="btn-admin btn-admin--secondary">Reset</a>
<?php endif; ?>
  </form>

<?php if (empty($enquiries)) : ?>
  <div class="empty-state">
    <div class="empty-state__title">No admission enquiries found</div>
    <div>Try adjusting your search or filter criteria.</div>
  </div>
<?php else : ?>
  <div class="table-wrap">
    <table class="admin-table">
      <thead>
        <tr>
          <th>Student</th>
          <th>Father / Guardian</th>
          <th>Phone</th>
          <th>Grade</th>
          <th>Status</th>
          <th>Submitted</th>
          <th style="text-align: right;">Action</th>
        </tr>
      </thead>
      <tbody>
<?php foreach ($enquiries as $row) : ?>
        <tr>
          <td style="font-weight: 500;"><?= e($row['student_name']) ?></td>
          <td><?= e($row['father_name']) ?></td>
          <td><?= e($row['phone']) ?></td>
          <td><span class="badge-pill"><?= e($row['grade']) ?></span></td>
          <td>
            <span class="badge-pill <?= $row['status'] === 'admitted' ? 'badge-pill--dark' : ($row['status'] === 'rejected' ? 'badge-pill--muted' : '') ?>">
              <?= e($statuses[$row['status']] ?? ucfirst((string) $row['status'])) ?>
            </span>
          </td>
          <td style="font-size: 12.5px; color: var(--admin-muted);"><?= e(date('d M Y', strtotime((string) $row['created_at']))) ?></td>
          <td style="text-align: right;">
            <a href="<?= base_url('admin/enquiries/' . (int) $row['id']) ?>" class="btn-admin btn-admin--primary btn-admin--sm">View</a>
          </td>
        </tr>
<?php endforeach; ?>
      </tbody>
    </table>
  </div>
<?php endif; ?>
</div>
