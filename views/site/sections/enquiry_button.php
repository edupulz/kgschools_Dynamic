<?php

declare(strict_types=1);

$secClass = (($section['background'] ?? 'white') === 'ivory') ? 'section section--ivory' : 'section';
$btnLabel = !empty($section['cta_label']) ? (string) $section['cta_label'] : 'Apply for Admission';
$btnUrl = !empty($section['cta_url']) ? (string) $section['cta_url'] : base_url('admission');
?>
    <section class="<?= $secClass ?>">
      <div class="container" style="text-align: center;">
        <div class="section-header reveal" style="margin-bottom: 24px;">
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
        <a href="<?= e($btnUrl) ?>" class="btn btn--maroon"><?= e($btnLabel) ?></a>
      </div>
    </section>
