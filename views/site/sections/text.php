<?php

declare(strict_types=1);

$secClass = (($section['background'] ?? 'white') === 'ivory') ? 'section section--ivory' : 'section';
?>
    <section class="<?= $secClass ?>">
      <div class="container">
        <div class="section-intro reveal">
<?php if (!empty($section['eyebrow'])) : ?>
          <span class="eyebrow"><?= e($section['eyebrow']) ?></span>
<?php endif; ?>
<?php if (!empty($section['title'])) : ?>
          <h2><?= e($section['title']) ?></h2>
<?php endif; ?>
          <?= $section['body_html'] ?? '' ?>
        </div>
      </div>
    </section>
