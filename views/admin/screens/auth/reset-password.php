<?php

declare(strict_types=1);

use App\Core\Csrf;

$token = $token ?? '';
$isValidToken = $isValidToken ?? false;
?>
<h1 class="auth-title">Choose a new password</h1>

<?php if (!$isValidToken) : ?>
<p class="auth-subtitle">This password reset link is invalid, expired, or has already been used.</p>
<a href="<?= base_url('admin/forgot-password') ?>" class="btn-admin btn-admin--primary btn-admin--full">Request a New Link</a>
<?php else : ?>
<p class="auth-subtitle">Enter a new password (minimum 8 characters) for your account.</p>

<form method="post" action="<?= base_url('admin/reset-password') ?>" class="form-stack">
  <?= Csrf::field() ?>
  <input type="hidden" name="token" value="<?= e($token) ?>">

  <div class="field">
    <label for="password" class="field__label">New Password</label>
    <input type="password" id="password" name="password" class="field__input" required minlength="8" autocomplete="new-password">
  </div>

  <div class="field">
    <label for="password_confirmation" class="field__label">Confirm Password</label>
    <input type="password" id="password_confirmation" name="password_confirmation" class="field__input" required minlength="8" autocomplete="new-password">
  </div>

  <button type="submit" class="btn-admin btn-admin--primary btn-admin--full">Update Password</button>
</form>
<?php endif; ?>

<div class="auth-footer">
  <a href="<?= base_url('admin/login') ?>">&larr; Back to Sign In</a>
</div>
