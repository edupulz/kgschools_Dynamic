<?php

declare(strict_types=1);

$school = $school ?? [];
$phone = (string) ($school['phone_primary'] ?? '+91 78068 01025');
$email = (string) ($school['email'] ?? 'kgmatricschool@gmail.com');
$phoneHref = preg_replace('/[^0-9+]/', '', $phone) ?: '+917806801025';
?>
  <!-- Top Bar -->
  <div class="top-bar">
    <div class="container top-bar__inner">
      <div class="top-bar__left">
        <a href="tel:<?= e($phoneHref) ?>"><?= e($phone) ?></a>
        <span aria-hidden="true">·</span>
        <a href="mailto:<?= e($email) ?>"><?= e($email) ?></a>
      </div>
    </div>
  </div>
