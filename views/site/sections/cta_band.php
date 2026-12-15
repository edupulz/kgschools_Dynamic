<?php

declare(strict_types=1);
?>
    <section class="parent-band">
      <div class="container parent-band__inner">
        <div>
          <h2><?= e($section['title'] ?? '') ?></h2>
          <p><?= e($section['subtitle'] ?? '') ?></p>
        </div>
<?php if (!empty($section['cta_label']) && !empty($section['cta_url'])) : ?>
        <a href="<?= e($section['cta_url']) ?>" class="btn btn--gold"><?= e($section['cta_label']) ?></a>
<?php endif; ?>
      </div>
    </section>
