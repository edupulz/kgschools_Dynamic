<?php

declare(strict_types=1);

use App\Core\Csrf;
?>
<div class="page-head">
  <div>
    <h1 class="page-head__title">My Profile</h1>
    <p class="page-head__sub">Manage your account details, avatar, and password.</p>
  </div>
</div>

<div class="admin-grid-2">
  <div class="admin-card">
    <h2 class="admin-card__title">Profile Details</h2>
    <form method="post" action="<?= base_url('admin/profile') ?>" enctype="multipart/form-data" class="form-stack">
      <?= Csrf::field() ?>

      <div class="field">
        <label for="name" class="field__label">Full Name</label>
        <input type="text" id="name" name="name" class="field__input" required value="<?= e($user['name'] ?? '') ?>">
      </div>

      <div class="field">
        <label for="email" class="field__label">Email Address</label>
        <input type="email" id="email" name="email" class="field__input" required value="<?= e($user['email'] ?? '') ?>">
      </div>

      <div class="field">
        <label for="avatar" class="field__label">Avatar Image (optional)</label>
        <input type="file" id="avatar" name="avatar" class="field__input" style="padding-top: 7px;" accept=".jpg,.jpeg,.png,.webp">
      </div>

      <div class="field">
        <span class="field__label">Role</span>
        <div><span class="badge-pill badge-pill--dark"><?= e($user['role_name'] ?? '') ?></span></div>
      </div>

      <div>
        <button type="submit" class="btn-admin btn-admin--primary">Save Profile</button>
      </div>
    </form>
  </div>

  <div class="admin-card">
    <h2 class="admin-card__title">Change Password</h2>
    <form method="post" action="<?= base_url('admin/profile/password') ?>" class="form-stack">
      <?= Csrf::field() ?>

      <div class="field">
        <label for="current_password" class="field__label">Current Password</label>
        <input type="password" id="current_password" name="current_password" class="field__input" required autocomplete="current-password">
      </div>

      <div class="field">
        <label for="new_password" class="field__label">New Password</label>
        <input type="password" id="new_password" name="new_password" class="field__input" required minlength="8" autocomplete="new-password">
      </div>

      <div class="field">
        <label for="new_password_confirmation" class="field__label">Confirm New Password</label>
        <input type="password" id="new_password_confirmation" name="new_password_confirmation" class="field__input" required minlength="8" autocomplete="new-password">
      </div>

      <div>
        <button type="submit" class="btn-admin btn-admin--primary">Update Password</button>
      </div>
    </form>
  </div>
</div>
