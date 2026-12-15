<?php

declare(strict_types=1);

use App\Core\Csrf;

$granted = $role['permissions_list'] ?? [];
$isSuperRole = ($role['slug'] ?? '') === 'super_admin';
?>
<div class="page-head">
  <div>
    <h1 class="page-head__title">Edit Role: <?= e($role['name']) ?></h1>
    <p class="page-head__sub">Configure granted permissions for <code><?= e($role['slug']) ?></code>.</p>
  </div>
  <a href="<?= base_url('admin/roles') ?>" class="btn-admin btn-admin--secondary">&larr; Back to Roles</a>
</div>

<div class="admin-card">
  <form method="post" action="<?= base_url('admin/roles/' . (int) $role['id'] . '/edit') ?>" class="form-stack">
    <?= Csrf::field() ?>

    <div class="field" style="max-width: 360px;">
      <label for="name" class="field__label">Role Name</label>
      <input type="text" id="name" name="name" class="field__input" required value="<?= e($role['name']) ?>">
    </div>

<?php if ($isSuperRole) : ?>
    <div class="alert alert--success">Super Admin always retains full access (<code>*</code>) to all screens and schools.</div>
<?php else : ?>
    <div class="field">
      <span class="field__label">Permissions</span>
      <div class="perm-grid">
<?php foreach ($allPermissions as $key => $label) : ?>
<?php
$checked = in_array('*', $granted, true) || in_array($key, $granted, true);
if (!$checked) {
    foreach ($granted as $g) {
        if (is_string($g) && str_ends_with($g, '.*') && str_starts_with($key, substr($g, 0, -1))) {
            $checked = true;
            break;
        }
    }
}
?>
        <label class="perm-item">
          <input type="checkbox" name="permissions[]" value="<?= e($key) ?>" <?= $checked ? 'checked' : '' ?>>
          <span><?= e($label) ?></span>
        </label>
<?php endforeach; ?>
      </div>
    </div>
<?php endif; ?>

    <div>
      <button type="submit" class="btn-admin btn-admin--primary">Save Permissions</button>
    </div>
  </form>
</div>
