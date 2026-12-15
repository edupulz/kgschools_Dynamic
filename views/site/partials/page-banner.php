<?php

declare(strict_types=1);

$bannerEyebrow = $bannerEyebrow ?? '';
$bannerTitle = $bannerTitle ?? '';
$bannerDesc = $bannerDesc ?? '';
$breadcrumbs = $breadcrumbs ?? [];
$bannerStyle = '';
if (!empty($page['banner_image_path'])) {
    $imgUrl = asset((string) $page['banner_image_path']);
    $bannerStyle = ' style="background-image: linear-gradient(105deg, rgba(12, 41, 83, 0.90) 0%, rgba(12, 41, 83, 0.78) 100%), url(\'' . e($imgUrl) . '\'); background-size: cover; background-position: center;"';
}
?>
    <!-- Page Banner -->
    <section class="page-banner"<?= $bannerStyle ?>>
      <div class="container">
        <span class="eyebrow eyebrow--gold"><?= e($bannerEyebrow) ?></span>
        <h1><?= e($bannerTitle) ?></h1>
<?php if ($bannerDesc !== '') : ?>
        <p class="page-banner__desc"><?= e($bannerDesc) ?></p>
<?php endif; ?>
        <nav class="breadcrumb" aria-label="Breadcrumb">
<?php foreach ($breadcrumbs as $index => $crumb) : ?>
<?php if ($index > 0) : ?>
          <span aria-hidden="true">/</span>
<?php endif; ?>
<?php if (!empty($crumb['url'])) : ?>
          <a href="<?= e($crumb['url']) ?>"><?= e($crumb['label']) ?></a>
<?php else : ?>
          <span><?= e($crumb['label']) ?></span>
<?php endif; ?>
<?php endforeach; ?>
        </nav>
      </div>
    </section>
