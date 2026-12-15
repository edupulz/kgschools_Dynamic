<?php

declare(strict_types=1);

use App\Core\Csrf;
?>
<h1 class="auth-title">Welcome back</h1>
<p class="auth-subtitle">Sign in to manage KG SCHOOLS content, enquiries, and users.</p>

<form method="post" action="<?= base_url('admin/login') ?>" class="form-stack">
  <?= Csrf::field() ?>

  <div class="field">
    <label for="email" class="field__label">Email Address</label>
    <input type="email" id="email" name="email" class="field__input" required autocomplete="email" placeholder="admin@kgschools.org" autofocus>
  </div>

  <div class="field">
    <div class="field-row-between">
      <label for="password" class="field__label">Password</label>
      <a href="<?= base_url('admin/forgot-password') ?>" class="link-muted">Forgot password?</a>
    </div>
    <input type="password" id="password" name="password" class="field__input" required autocomplete="current-password" placeholder="Enter your password">
  </div>

  <button type="submit" class="btn-admin btn-admin--primary btn-admin--full">Sign In</button>
</form>

<div class="auth-footer">
  <a href="<?= base_url() ?>">&larr; Back to public website</a>
</div>
