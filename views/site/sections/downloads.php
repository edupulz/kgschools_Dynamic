<?php

declare(strict_types=1);

$secClass = (($section['background'] ?? 'white') === 'ivory') ? 'section section--ivory' : 'section';
$imgPath = !empty($section['image_path']) ? (string) $section['image_path'] : 'images/brochure.webp';
$ctaUrl = !empty($section['cta_url']) ? (string) $section['cta_url'] : (string) ($school['brochure_url'] ?? '#');
?>
    <section class="<?= $secClass ?>">
      <div class="container">
        <div class="brochure-card reveal">
          <div class="brochure-card__preview">
            <img src="<?= asset($imgPath) ?>" alt="<?= e($section['title'] ?? 'Download Preview') ?>" loading="lazy" width="789" height="1024">
          </div>
          <div>
<?php if (!empty($section['eyebrow'])) : ?>
            <span class="eyebrow"><?= e($section['eyebrow']) ?></span>
<?php endif; ?>
<?php if (!empty($section['title'])) : ?>
            <h2><?= e($section['title']) ?></h2>
<?php endif; ?>
<?php if (!empty($section['subtitle'])) : ?>
            <p><?= e($section['subtitle']) ?></p>
<?php endif; ?>
<?php if (!empty($section['cta_label'])) : ?>
            <a href="<?= e($ctaUrl) ?>" target="_blank" rel="noopener noreferrer" class="btn btn--maroon"><?= e($section['cta_label']) ?></a>
<?php endif; ?>
          </div>
        </div>
      </div>
    </section>
