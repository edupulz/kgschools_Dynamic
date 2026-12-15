<?php

declare(strict_types=1);

$secClass = (($section['background'] ?? 'white') === 'ivory') ? 'section section--ivory' : 'section';
$extra = $section['extra'] ?? [];
$cards = $extra['items'] ?? [];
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

        <div class="card-grid-3">
<?php foreach ($cards as $card) : ?>
          <article class="approach-card reveal">
            <h3><?= e($card['title'] ?? '') ?></h3>
            <p><?= e($card['description'] ?? '') ?></p>
          </article>
<?php endforeach; ?>
        </div>
      </div>
    </section>
