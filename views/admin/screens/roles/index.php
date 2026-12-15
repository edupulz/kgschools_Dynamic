<?php

declare(strict_types=1);
?>
<div class="page-head">
  <div>
    <h1 class="page-head__title">Roles &amp; Permissions</h1>
    <p class="page-head__sub">Manage role access levels across the admin panel.</p>
  </div>
</div>

<div class="admin-card">
  <div class="table-wrap">
    <table class="admin-table">
      <thead>
        <tr>
          <th>Role</th>
          <th>Slug</th>
          <th>Users</th>
          <th>Permissions</th>
          <th style="text-align: right;">Actions</th>
        </tr>
      </thead>
      <tbody>
<?php foreach ($roles as $r) : ?>
        <tr>
          <td style="font-weight: 500;"><?= e($r['name']) ?></td>
          <td><code><?= e($r['slug']) ?></code></td>
          <td><?= (int) $r['user_count'] ?></td>
          <td>
<?php foreach (($r['permissions_list'] ?? []) as $perm) : ?>
            <span class="badge-pill" style="margin: 2px 4px 2px 0;"><?= e($perm) ?></span>
<?php endforeach; ?>
          </td>
          <td style="text-align: right;">
            <a href="<?= base_url('admin/roles/' . (int) $r['id'] . '/edit') ?>" class="btn-admin btn-admin--secondary btn-admin--sm">Edit</a>
          </td>
        </tr>
<?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
