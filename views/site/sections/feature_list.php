<?php

declare(strict_types=1);

$secClass = (($section['background'] ?? 'white') === 'ivory') ? 'section section--ivory' : 'section';
$extra = $section['extra'] ?? [];
$items = $extra['items'] ?? [];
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
<?php if (!empty($section['subtitle'])) : ?>
          <p><?= e($section['subtitle']) ?></p>
<?php endif; ?>
        </div>

        <div class="legal-doc">
          <article class="legal-card reveal">
            <ul class="feature-list">
<?php foreach ($items as $item) : ?>
              <li><?php if (!empty($item['title'])) : ?><strong><?= e($item['title']) ?>:</strong> <?php endif; ?><?= e($item['description'] ?? '') ?></li>
<?php endforeach; ?>
            </ul>
          </article>
        </div>
      </div>
    </section>
