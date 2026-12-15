<?php

declare(strict_types=1);

$secClass = (($section['background'] ?? 'white') === 'ivory') ? 'section section--ivory' : 'section';
$extra = $section['extra'] ?? [];
$items = $extra['items'] ?? ($homeGallery ?? []);
?>
    <section class="<?= $secClass ?>">
      <div class="container">
        <div class="section-header reveal">
<?php if (!empty($section['eyebrow'])) : ?>
          <span class="eyebrow"><?= e($section['eyebrow']) ?></span>
<?php endif; ?>
<?php if (!empty($section['title'])) : ?>
          <h2><?= e($section['title']) ?></h2>
<?php endif; ?>
        </div>

        <div class="gallery-grid">
<?php foreach ($items as $gi) : ?>
<?php $path = (string) ($gi['file_path'] ?? ''); ?>
<?php if ($path === '') continue; ?>
          <button type="button" class="gallery-item reveal" data-lightbox-src="<?= asset($path) ?>" data-lightbox-alt="<?= e($gi['lightbox_alt'] ?? ($gi['caption'] ?? '')) ?>">
            <img src="<?= asset($path) ?>" alt="<?= e($gi['caption'] ?? '') ?>" loading="lazy">
            <span class="gallery-item__caption"><?= e($gi['caption'] ?? '') ?></span>
          </button>
<?php endforeach; ?>
        </div>
      </div>
    </section>
