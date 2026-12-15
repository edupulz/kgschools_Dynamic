<?php

declare(strict_types=1);

use App\Core\Csrf;
?>
<h1 class="auth-title">Reset your password</h1>
<p class="auth-subtitle">Enter your account email and we will send a one-time reset link valid for 60 minutes.</p>

<form method="post" action="<?= base_url('admin/forgot-password') ?>" class="form-stack">
  <?= Csrf::field() ?>

  <div class="field">
    <label for="email" class="field__label">Email Address</label>
    <input type="email" id="email" name="email" class="field__input" required autocomplete="email" placeholder="admin@kgschools.org" autofocus>
  </div>

  <button type="submit" class="btn-admin btn-admin--primary btn-admin--full">Send Reset Link</button>
</form>

<div class="auth-footer">
  <a href="<?= base_url('admin/login') ?>">&larr; Back to Sign In</a>
</div>
