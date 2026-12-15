<?php

declare(strict_types=1);

use App\Core\View;

$page = $page ?? [];
$sections = $sections ?? [];
$intro = $sections['intro'] ?? [];
$facilities = $facilities ?? [];
?>
<?= View::renderPartial('site/partials/page-banner', [
    'bannerEyebrow' => $page['eyebrow'] ?? 'CAMPUS & FACILITIES',
    'bannerTitle' => $page['title'] ?? 'Infrastructure',
    'breadcrumbs' => [
        ['label' => 'Home', 'url' => base_url()],
        ['label' => $page['title'] ?? 'Infrastructure'],
    ],
]) ?>

<?php if ($intro === [] || (int) ($intro['is_active'] ?? 1) === 1) : ?>
    <!-- Intro -->
    <section class="section">
      <div class="container">
        <div class="section-intro reveal">
          <span class="eyebrow"><?= e($intro['eyebrow'] ?? 'FOUNDATION FOR EXCELLENCE') ?></span>
          <h2><?= e($intro['title'] ?? 'Infrastructure: The Foundation for Excellence') ?></h2>
          <?= $intro['body_html'] ?? '' ?>
        </div>
      </div>
    </section>
<?php endif; ?>

<?php foreach ($facilities as $idx => $fac) : ?>
<?php
$isEven = ($idx % 2 === 0);
$sectionClass = $isEven ? 'section section--ivory' : 'section';
$gridClass = $isEven ? 'container split-grid reveal' : 'container split-grid split-grid--reverse reveal';
$mediaClass = $isEven ? 'split-media split-media--3x2' : 'split-media split-media--3x2 split-grid__media';
$imgPath = !empty($fac['image_path']) ? (string) $fac['image_path'] : 'images/smart-class.jpg';
$imgAlt = !empty($fac['image_alt']) ? (string) $fac['image_alt'] : (string) $fac['title'];
$features = $fac['features'] ?? [];
?>
    <section class="<?= $sectionClass ?>">
      <div class="<?= $gridClass ?>">
        <div class="<?= $mediaClass ?>">
          <img src="<?= asset($imgPath) ?>" alt="<?= e($imgAlt) ?>" loading="lazy"<?= !empty($fac['image_width']) ? ' width="' . (int) $fac['image_width'] . '"' : '' ?><?= !empty($fac['image_height']) ? ' height="' . (int) $fac['image_height'] . '"' : '' ?>>
        </div>
        <div class="split-content">
          <span class="eyebrow"><?= e($fac['eyebrow'] ?? '') ?></span>
          <h2><?= e($fac['title']) ?></h2>
          <?= $fac['body_html'] ?? '' ?>
<?php if (!empty($features)) : ?>
          <ul class="feature-list">
<?php foreach ($features as $feat) : ?>
            <li><?php if (!empty($feat['label'])) : ?><strong><?= e($feat['label']) ?>:</strong> <?php endif; ?><?= e($feat['detail'] ?? '') ?></li>
<?php endforeach; ?>
          </ul>
<?php endif; ?>
<?php if (!empty($fac['closing_note'])) : ?>
          <p style="margin-top: 16px;"><?= e($fac['closing_note']) ?></p>
<?php endif; ?>
        </div>
      </div>
    </section>
<?php endforeach; ?>

<?= View::renderPartial('site/partials/parent-band', get_defined_vars()) ?>
