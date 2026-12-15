<?php

declare(strict_types=1);

use App\Core\Auth;
use App\Core\Csrf;
?>
<div class="page-head">
  <div>
    <h1 class="page-head__title">Users</h1>
    <p class="page-head__sub"><?= $isSuper ? 'Manage admin users across all schools.' : 'Manage users for your school.' ?></p>
  </div>
<?php if (Auth::hasPermission('users.create')) : ?>
  <a href="<?= base_url('admin/users/create') ?>" class="btn-admin btn-admin--primary">
    <i data-lucide="plus" width="16" height="16"></i>
    <span>Add User</span>
  </a>
<?php endif; ?>
</div>

<div class="admin-card">
  <div class="table-wrap">
    <table class="admin-table">
      <thead>
        <tr>
          <th>Name</th>
          <th>Email</th>
<?php if ($isSuper) : ?>
          <th>School</th>
<?php endif; ?>
          <th>Role</th>
          <th>Status</th>
          <th>Last Login</th>
          <th style="text-align: right;">Actions</th>
        </tr>
      </thead>
      <tbody>
<?php foreach ($users as $u) : ?>
        <tr>
          <td style="font-weight: 500;"><?= e($u['name']) ?></td>
          <td><?= e($u['email']) ?></td>
<?php if ($isSuper) : ?>
          <td><?= e($u['school_name']) ?></td>
<?php endif; ?>
          <td><span class="badge-pill"><?= e($u['role_name']) ?></span></td>
          <td>
<?php if ((int) $u['is_active'] === 1) : ?>
            <span class="badge-pill badge-pill--dark">Active</span>
<?php else : ?>
            <span class="badge-pill badge-pill--muted">Inactive</span>
<?php endif; ?>
          </td>
          <td style="color: var(--admin-muted);"><?= e($u['last_login_at'] ?? 'Never') ?></td>
          <td style="text-align: right;">
<?php if ($isSuper || $u['role_slug'] !== 'super_admin') : ?>
<?php if (Auth::hasPermission('users.edit')) : ?>
            <a href="<?= base_url('admin/users/' . (int) $u['id'] . '/edit') ?>" class="btn-admin btn-admin--secondary btn-admin--sm">Edit</a>
<?php endif; ?>
<?php if (Auth::hasPermission('users.delete') && (int) $u['id'] !== Auth::id()) : ?>
            <form method="post" action="<?= base_url('admin/users/' . (int) $u['id'] . '/delete') ?>" style="display: inline;" onsubmit="return confirm('Delete this user?');">
              <?= Csrf::field() ?>
              <button type="submit" class="btn-admin btn-admin--danger btn-admin--sm">Delete</button>
            </form>
<?php endif; ?>
<?php endif; ?>
          </td>
        </tr>
<?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
