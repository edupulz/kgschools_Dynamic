<?php

declare(strict_types=1);

$secClass = (($section['background'] ?? 'white') === 'ivory') ? 'section section--ivory' : 'section';
$extra = $section['extra'] ?? [];
$cards = !empty($extra['items']) ? $extra['items'] : ($boardMembers ?? []);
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

        <div class="card-grid-4">
<?php foreach ($cards as $c) : ?>
<?php
$photo = (string) ($c['photo_path'] ?? ($c['file_path'] ?? 'images/founder.jpg'));
$name = (string) ($c['name'] ?? ($c['title'] ?? ''));
$role = (string) ($c['role_title'] ?? ($c['description'] ?? ''));
?>
          <article class="leader-card reveal">
            <div class="leader-card__photo">
              <img src="<?= asset($photo) ?>" alt="<?= e($name) ?>" loading="lazy">
            </div>
            <div class="leader-card__body">
              <div class="leader-card__role"><?= e($role) ?></div>
              <h3 class="leader-card__name"><?= e($name) ?></h3>
            </div>
          </article>
<?php endforeach; ?>
        </div>
      </div>
    </section>
