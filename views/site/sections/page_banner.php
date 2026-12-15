<?php

declare(strict_types=1);

$bannerStyle = '';
if (!empty($section['image_path'])) {
    $imgUrl = asset((string) $section['image_path']);
    $bannerStyle = ' style="background-image: linear-gradient(105deg, rgba(12, 41, 83, 0.90) 0%, rgba(12, 41, 83, 0.78) 100%), url(\'' . e($imgUrl) . '\'); background-size: cover; background-position: center;"';
}
?>
    <section class="page-banner"<?= $bannerStyle ?>>
      <div class="container">
<?php if (!empty($section['eyebrow'])) : ?>
        <span class="eyebrow eyebrow--gold"><?= e($section['eyebrow']) ?></span>
<?php endif; ?>
        <h1><?= e($section['title'] ?? ($page['title'] ?? '')) ?></h1>
<?php if (!empty($section['subtitle'])) : ?>
        <p class="page-banner__desc"><?= e($section['subtitle']) ?></p>
<?php endif; ?>
        <nav class="breadcrumb" aria-label="Breadcrumb">
          <a href="<?= base_url() ?>">Home</a>
          <span aria-hidden="true">/</span>
          <span><?= e($section['title'] ?? ($page['title'] ?? '')) ?></span>
        </nav>
      </div>
    </section>
