<?php

declare(strict_types=1);

$school = $school ?? [];
$settings = $settings ?? [];
$headerMenu = $headerMenu ?? [];

$logoPath = (string) ($school['logo_path'] ?? 'images/logo.png');
$shortName = (string) ($school['short_name'] ?? 'KG SCHOOLS');
$subtitle = (string) ($settings['brand_subtitle'] ?? 'KG Matric Hr. Sec. School');
$ctaLabel = (string) ($settings['header_cta_label'] ?? 'Admission Open');
$ctaUrl = (string) ($settings['header_cta_url'] ?? '/admission');
?>
  <!-- Header -->
  <header class="site-header">
    <div class="container site-header__inner">
      <a class="brand" href="<?= base_url() ?>">
        <img src="<?= asset($logoPath) ?>" alt="<?= e($subtitle) ?> Logo" class="brand__logo" width="56" height="56">
        <div>
          <div class="brand__title"><?= e($shortName) ?></div>
          <div class="brand__subtitle"><?= e($subtitle) ?></div>
        </div>
      </a>

      <button type="button" class="nav-toggle" id="navToggle" aria-label="Toggle navigation menu" aria-expanded="false" aria-controls="mainNav">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
          <line x1="3" y1="6" x2="21" y2="6"></line>
          <line x1="3" y1="12" x2="21" y2="12"></line>
          <line x1="3" y1="18" x2="21" y2="18"></line>
        </svg>
      </button>

      <nav class="main-nav" id="mainNav" aria-label="Main navigation">
<?php foreach ($headerMenu as $item) : ?>
<?php $children = $item['children'] ?? []; ?>
<?php if (!empty($children)) : ?>
<?php
$slugId = preg_replace('/[^a-z0-9]+/i', '', strtolower((string) $item['label']));
$btnId = $slugId . 'DropdownBtn';
$menuId = $slugId . 'DropdownMenu';
$isButtonOnly = ((string) $item['url'] === '#');
?>
        <div class="nav-dropdown">
<?php if ($isButtonOnly) : ?>
          <button type="button" class="nav-dropdown__toggle" id="<?= e($btnId) ?>" aria-expanded="false" aria-controls="<?= e($menuId) ?>">
            <span><?= e($item['label']) ?></span>
            <svg class="nav-dropdown__caret" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <polyline points="6 9 12 15 18 9"></polyline>
            </svg>
          </button>
<?php else : ?>
          <a href="<?= e($item['url']) ?>" class="nav-dropdown__toggle" id="<?= e($btnId) ?>" aria-expanded="false" aria-controls="<?= e($menuId) ?>">
            <span><?= e($item['label']) ?></span>
            <svg class="nav-dropdown__caret" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <polyline points="6 9 12 15 18 9"></polyline>
            </svg>
          </a>
<?php endif; ?>
          <div class="nav-dropdown__menu" id="<?= e($menuId) ?>" aria-labelledby="<?= e($btnId) ?>">
<?php foreach ($children as $child) : ?>
            <a href="<?= e($child['url']) ?>"<?= ($child['target'] ?? '_self') === '_blank' ? ' target="_blank" rel="noopener noreferrer"' : '' ?>><?= e($child['label']) ?></a>
<?php endforeach; ?>
          </div>
        </div>
<?php else : ?>
        <a href="<?= e($item['url']) ?>"<?= ($item['target'] ?? '_self') === '_blank' ? ' target="_blank" rel="noopener noreferrer"' : '' ?>><?= e($item['label']) ?></a>
<?php endif; ?>
<?php endforeach; ?>
        <a href="<?= e($ctaUrl) ?>" class="btn btn--maroon main-nav__mobile-cta"><?= e($ctaLabel) ?></a>
      </nav>

      <a href="<?= e($ctaUrl) ?>" class="btn btn--maroon header-cta"><?= e($ctaLabel) ?></a>
    </div>
  </header>
