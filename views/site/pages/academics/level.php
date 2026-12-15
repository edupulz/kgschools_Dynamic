<?php

declare(strict_types=1);

use App\Core\View;

$level = $level ?? [];
$sections = $level['sections'] ?? [];
$imgPath = !empty($level['image_path']) ? (string) $level['image_path'] : 'images/kindergarten.jpg';
$imgAlt = !empty($level['image_alt']) ? (string) $level['image_alt'] : (string) ($level['name'] ?? '');
?>
<?= View::renderPartial('site/partials/page-banner', [
    'bannerEyebrow' => $level['banner_eyebrow'] ?? '',
    'bannerTitle' => $level['banner_title'] ?? '',
    'bannerDesc' => $level['banner_description'] ?? '',
    'breadcrumbs' => [
        ['label' => 'Home', 'url' => base_url()],
        ['label' => 'Academics', 'url' => base_url('academics')],
        ['label' => $level['short_name'] ?? ''],
    ],
]) ?>

    <!-- Section 02: Introduction -->
    <section class="section">
      <div class="container split-grid reveal">
        <div class="split-media split-media--3x2">
          <img src="<?= asset($imgPath) ?>" alt="<?= e($imgAlt) ?>" loading="lazy">
        </div>
        <div class="split-content">
          <span class="eyebrow"><?= e($level['intro_eyebrow'] ?? '') ?></span>
          <h2><?= e($level['intro_title'] ?? '') ?></h2>
          <?= $level['intro_html'] ?? '' ?>
        </div>
      </div>
    </section>

<?php foreach ($sections as $idx => $sec) : ?>
<?php
$bgClass = ($idx % 2 === 0) ? 'section section--ivory' : 'section';
$layout = (string) ($sec['layout'] ?? 'approach_grid');
$items = $sec['items'] ?? [];
?>
    <section class="<?= $bgClass ?>">
      <div class="container">
<?php if ($layout === 'method_list') : ?>
        <div class="method-header reveal">
          <div>
            <span class="eyebrow"><?= e($sec['eyebrow'] ?? '') ?></span>
            <h2><?= e($sec['title'] ?? '') ?></h2>
          </div>
          <p><?= e($sec['description'] ?? '') ?></p>
        </div>

        <div class="method-list">
<?php foreach ($items as $item) : ?>
          <article class="method-row reveal">
            <span class="method-row__num"><?= e($item['num'] ?? '') ?></span>
            <h3 class="method-row__title"><?= e($item['title'] ?? '') ?></h3>
            <p class="method-row__desc"><?= e($item['description'] ?? '') ?></p>
          </article>
<?php endforeach; ?>
        </div>
<?php elseif ($layout === 'day_journey') : ?>
        <div class="section-header reveal">
          <span class="eyebrow"><?= e($sec['eyebrow'] ?? '') ?></span>
          <h2><?= e($sec['title'] ?? '') ?></h2>
          <p><?= e($sec['description'] ?? '') ?></p>
        </div>

        <div class="day-journey">
<?php foreach ($items as $item) : ?>
          <article class="day-step reveal">
            <h3><?= e($item['title'] ?? '') ?></h3>
            <p><?= e($item['description'] ?? '') ?></p>
          </article>
<?php endforeach; ?>
        </div>
<?php else : ?>
<?php $cardClass = ($layout === 'skill_grid') ? 'skill-card' : 'approach-card'; ?>
        <div class="section-header reveal">
          <span class="eyebrow"><?= e($sec['eyebrow'] ?? '') ?></span>
          <h2><?= e($sec['title'] ?? '') ?></h2>
          <p><?= e($sec['description'] ?? '') ?></p>
        </div>

        <div class="card-grid-3">
<?php foreach ($items as $item) : ?>
          <article class="<?= $cardClass ?> reveal">
            <h3><?= e($item['title'] ?? '') ?></h3>
            <p><?= e($item['description'] ?? '') ?></p>
          </article>
<?php endforeach; ?>
        </div>
<?php endif; ?>
      </div>
    </section>
<?php endforeach; ?>

<?= View::renderPartial('site/partials/parent-band', get_defined_vars()) ?>
