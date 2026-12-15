<?php

declare(strict_types=1);

use App\Core\Csrf;

$isEdit = $user !== null;
$actionUrl = $isEdit ? base_url('admin/users/' . (int) $user['id'] . '/edit') : base_url('admin/users/create');
?>
<div class="page-head">
  <div>
    <h1 class="page-head__title"><?= $isEdit ? 'Edit User' : 'Create User' ?></h1>
    <p class="page-head__sub"><?= $isEdit ? 'Update user details, role, and status.' : 'Add a new team member to the admin panel.' ?></p>
  </div>
  <a href="<?= base_url('admin/users') ?>" class="btn-admin btn-admin--secondary">&larr; Back to Users</a>
</div>

<div class="admin-card" style="max-width: 720px;">
  <form method="post" action="<?= $actionUrl ?>" class="form-stack">
    <?= Csrf::field() ?>

    <div class="form-grid-2">
      <div class="field">
        <label for="name" class="field__label">Full Name</label>
        <input type="text" id="name" name="name" class="field__input" required value="<?= e($user['name'] ?? '') ?>">
      </div>

      <div class="field">
        <label for="email" class="field__label">Email Address</label>
        <input type="email" id="email" name="email" class="field__input" required value="<?= e($user['email'] ?? '') ?>">
      </div>

      <div class="field">
        <label for="role_id" class="field__label">Role</label>
        <select id="role_id" name="role_id" class="field__select" required>
<?php foreach ($roles as $r) : ?>
          <option value="<?= (int) $r['id'] ?>" <?= ($user !== null && (int) $user['role_id'] === (int) $r['id']) ? 'selected' : '' ?>>
            <?= e($r['name']) ?>
          </option>
<?php endforeach; ?>
        </select>
      </div>

<?php if ($isSuper) : ?>
      <div class="field">
        <label for="school_id" class="field__label">School</label>
        <select id="school_id" name="school_id" class="field__select" required>
<?php foreach ($schools as $s) : ?>
          <option value="<?= (int) $s['id'] ?>" <?= ($user !== null && (int) $user['school_id'] === (int) $s['id']) ? 'selected' : '' ?>>
            <?= e($s['short_name']) ?> – <?= e($s['name']) ?>
          </option>
<?php endforeach; ?>
        </select>
      </div>
<?php endif; ?>

      <div class="field">
        <label for="password" class="field__label"><?= $isEdit ? 'New Password (leave blank to keep)' : 'Password' ?></label>
        <input type="password" id="password" name="password" class="field__input" <?= $isEdit ? '' : 'required' ?> minlength="8" autocomplete="new-password">
      </div>
    </div>

    <label style="display: inline-flex; align-items: center; gap: 8px; font-size: 13.5px; cursor: pointer;">
      <input type="checkbox" name="is_active" value="1" <?= (!$isEdit || (int) ($user['is_active'] ?? 1) === 1) ? 'checked' : '' ?>>
      <span>Account is active</span>
    </label>

    <div>
      <button type="submit" class="btn-admin btn-admin--primary"><?= $isEdit ? 'Save Changes' : 'Create User' ?></button>
    </div>
  </form>
</div>
