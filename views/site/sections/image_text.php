<?php

declare(strict_types=1);

$secClass = (($section['background'] ?? 'white') === 'ivory') ? 'section section--ivory' : 'section';
$extra = $section['extra'] ?? [];
$isRight = ($extra['image_position'] ?? 'left') === 'right';
$gridClass = $isRight ? 'container split-grid split-grid--reverse reveal' : 'container split-grid reveal';
$mediaClass = $isRight ? 'split-media split-media--3x2 split-grid__media' : 'split-media split-media--3x2';
$imgPath = !empty($section['image_path']) ? (string) $section['image_path'] : 'images/campus.jpg';
$imgAlt = !empty($section['image_alt']) ? (string) $section['image_alt'] : (string) ($section['title'] ?? '');
?>
    <section class="<?= $secClass ?>">
      <div class="<?= $gridClass ?>">
        <div class="<?= $mediaClass ?>">
          <img src="<?= asset($imgPath) ?>" alt="<?= e($imgAlt) ?>" loading="lazy">
        </div>
        <div class="split-content">
<?php if (!empty($section['eyebrow'])) : ?>
          <span class="eyebrow"><?= e($section['eyebrow']) ?></span>
<?php endif; ?>
<?php if (!empty($section['title'])) : ?>
          <h2><?= e($section['title']) ?></h2>
<?php endif; ?>
          <?= $section['body_html'] ?? '' ?>
<?php if (!empty($section['cta_label']) && !empty($section['cta_url'])) : ?>
          <a href="<?= e($section['cta_url']) ?>" class="text-link"><?= e($section['cta_label']) ?> &rarr;</a>
<?php endif; ?>
        </div>
      </div>
    </section>
