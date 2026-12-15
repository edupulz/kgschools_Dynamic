<?php

declare(strict_types=1);

use App\Core\View;

$page = $page ?? [];
$sections = $sections ?? [];
$intro = $sections['intro'] ?? [];
$activities = $activities ?? [];
?>
<?= View::renderPartial('site/partials/page-banner', [
    'bannerEyebrow' => $page['eyebrow'] ?? 'BEYOND ACADEMICS',
    'bannerTitle' => $page['title'] ?? 'Extra Curricular',
    'breadcrumbs' => [
        ['label' => 'Home', 'url' => base_url()],
        ['label' => $page['title'] ?? 'Extra Curricular'],
    ],
]) ?>

<?php if ($intro === [] || (int) ($intro['is_active'] ?? 1) === 1) : ?>
    <!-- Intro -->
    <section class="section">
      <div class="container">
        <div class="section-intro reveal">
          <span class="eyebrow"><?= e($intro['eyebrow'] ?? 'STUDENT LIFE') ?></span>
          <h2><?= e($intro['title'] ?? 'Beyond Academics: Nurturing the Whole Child') ?></h2>
          <?= $intro['body_html'] ?? '' ?>
        </div>
      </div>
    </section>
<?php endif; ?>

<?php foreach ($activities as $idx => $act) : ?>
<?php
$isEven = ($idx % 2 === 0);
$sectionClass = $isEven ? 'section section--ivory' : 'section';
$gridClass = $isEven ? 'container split-grid reveal' : 'container split-grid split-grid--reverse reveal';
$ratioClass = (($act['aspect_ratio'] ?? '3x2') === '4x3') ? 'split-media--4x3' : 'split-media--3x2';
$mediaClass = $isEven ? "split-media {$ratioClass}" : "split-media {$ratioClass} split-grid__media";
$imgPath = !empty($act['image_path']) ? (string) $act['image_path'] : 'images/yoga.jpg';
$imgAlt = !empty($act['image_alt']) ? (string) $act['image_alt'] : (string) $act['title'];
?>
    <section class="<?= $sectionClass ?>">
      <div class="<?= $gridClass ?>">
        <div class="<?= $mediaClass ?>">
          <img src="<?= asset($imgPath) ?>" alt="<?= e($imgAlt) ?>" loading="lazy"<?= !empty($act['image_width']) ? ' width="' . (int) $act['image_width'] . '"' : '' ?><?= !empty($act['image_height']) ? ' height="' . (int) $act['image_height'] . '"' : '' ?>>
        </div>
        <div class="split-content">
          <span class="eyebrow"><?= e($act['eyebrow'] ?? '') ?></span>
          <h2><?= e($act['title']) ?></h2>
          <?= $act['body_html'] ?? '' ?>
        </div>
      </div>
    </section>
<?php endforeach; ?>

<?= View::renderPartial('site/partials/parent-band', get_defined_vars()) ?>
