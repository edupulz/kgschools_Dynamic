<?php

declare(strict_types=1);

use App\Core\View;

$page = $page ?? [];
$sections = $sections ?? [];
$progHeader = $sections['programmes_header'] ?? [];
$journeyHeader = $sections['journey_header'] ?? [];
$levels = $levels ?? [];
?>
<?= View::renderPartial('site/partials/page-banner', [
    'bannerEyebrow' => $page['eyebrow'] ?? 'OUR ACADEMIC PROGRAMMES',
    'bannerTitle' => $page['title'] ?? 'Learning Today. Leading Tomorrow.',
    'bannerDesc' => $page['banner_description'] ?? '',
    'breadcrumbs' => [
        ['label' => 'Home', 'url' => base_url()],
        ['label' => 'Academics'],
    ],
]) ?>

    <!-- Four Academic Programmes -->
    <section class="section">
      <div class="container">
        <div class="section-header reveal">
          <span class="eyebrow"><?= e($progHeader['eyebrow'] ?? 'PRE-PRIMARY TO CLASS XII') ?></span>
          <h2><?= e($progHeader['title'] ?? 'Explore Our Academic Programmes') ?></h2>
          <p><?= e($progHeader['subtitle'] ?? '') ?></p>
        </div>

        <div class="programme-grid">
<?php foreach ($levels as $lvl) : ?>
          <a href="<?= base_url('academics/' . e($lvl['slug'])) ?>" class="card facility-card programme-slide-card reveal">
            <div class="facility-card__img">
              <img src="<?= asset((string) ($lvl['image_path'] ?? 'images/kindergarten.jpg')) ?>" alt="<?= e($lvl['image_alt'] ?? $lvl['name']) ?>" loading="lazy">
            </div>
            <div class="facility-card__content">
              <div class="gold-bar"></div>
              <h3><?= e($lvl['card_title']) ?></h3>
              <div class="programme-slide-card__meta"><?= e($lvl['classes_label']) ?></div>
              <p><?= e($lvl['card_summary']) ?></p>
              <span class="programme-slide-card__cta">Explore Programme &rarr;</span>
            </div>
          </a>
<?php endforeach; ?>
        </div>
      </div>
    </section>

    <!-- Academic Journey Progression -->
    <section class="section section--ivory">
      <div class="container">
        <div class="section-header reveal">
          <span class="eyebrow"><?= e($journeyHeader['eyebrow'] ?? 'LEARNING PROGRESSION') ?></span>
          <h2><?= e($journeyHeader['title'] ?? 'The KG Schools Academic Journey') ?></h2>
          <p><?= e($journeyHeader['subtitle'] ?? '') ?></p>
        </div>

        <div class="journey-nav reveal">
          <div class="journey-nav__grid">
<?php foreach ($levels as $lvl) : ?>
            <article class="journey-step">
              <span class="journey-step__stage"><?= e($lvl['stage_label']) ?></span>
              <span class="journey-step__title"><?= e($lvl['short_name']) ?></span>
              <span class="journey-step__classes"><?= e($lvl['classes_label']) ?></span>
              <span class="journey-step__status"><?= e($lvl['journey_status'] ?? '') ?></span>
            </article>
<?php endforeach; ?>
          </div>
        </div>
      </div>
    </section>

<?= View::renderPartial('site/partials/parent-band', get_defined_vars()) ?>
