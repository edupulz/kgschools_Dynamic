<?php

declare(strict_types=1);

$school = $school ?? [];
$settings = $settings ?? [];

$title = $title ?? ($settings['seo_default_title'] ?? 'KG Matric Hr. Sec. School – KG SCHOOLS | Erode, Tamil Nadu');
$description = $description ?? ($settings['seo_default_description'] ?? 'Established in 2004 in Erode, Komarasamy Gounder Matric Higher Secondary School offers quality education from Pre-Primary to Class XII.');
$ogTitle = $ogTitle ?? $title;
$ogDescription = $ogDescription ?? $description;
$ogImage = $ogImage ?? '/images/campus.jpg';
$faviconPath = !empty($settings['favicon_path']) ? (string) $settings['favicon_path'] : (string) ($school['logo_path'] ?? 'images/logo.png');
?>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#FFFFFF">
  <title><?= e($title) ?></title>
  <meta name="description" content="<?= e($description) ?>">
<?php if (!empty($noindex)) : ?>
  <meta name="robots" content="noindex, nofollow">
<?php endif; ?>
<?php if (!empty($canonicalUrl)) : ?>
  <link rel="canonical" href="<?= e($canonicalUrl) ?>">
<?php endif; ?>
  <meta property="og:site_name" content="<?= e($school['name'] ?? 'KG Matric Hr. Sec. School') ?>">
  <meta property="og:title" content="<?= e($ogTitle) ?>">
  <meta property="og:description" content="<?= e($ogDescription) ?>">
  <meta property="og:type" content="website">
<?php if (!empty($ogUrl)) : ?>
  <meta property="og:url" content="<?= e($ogUrl) ?>">
<?php endif; ?>
  <meta property="og:image" content="<?= e($ogImage) ?>">
  <link rel="icon" type="image/png" href="<?= asset($faviconPath) ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="preconnect" href="https://maps.google.com">
  <link rel="dns-prefetch" href="https://maps.googleapis.com">
  <link rel="dns-prefetch" href="https://maps.gstatic.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= asset('css/style.css') ?>">
<?php if (!empty($headExtra)) : ?>
<?= $headExtra ?>
<?php endif; ?>
