<?php

declare(strict_types=1);

$homeSections = $homeSections ?? [];
$homeFacilities = $homeFacilities ?? [];
$homeGallery = $homeGallery ?? [];
$brochureUrl = (string) ($school['brochure_url'] ?? 'https://www.kgschools.org/wp-content/uploads/2026/04/kgschool_broucher.pdf');

foreach ($homeSections as $sec) :
    $key = (string) ($sec['section_key'] ?? '');
    $extra = $sec['extra'] ?? [];

    if ($key === 'hero') :
        $heroStyle = '';
        if (!empty($sec['image_path'])) {
            $heroImgUrl = asset((string) $sec['image_path']);
            $heroStyle = ' style="background-image: linear-gradient(105deg, rgba(12, 41, 83, 0.90) 0%, rgba(12, 41, 83, 0.72) 55%, rgba(12, 41, 83, 0.45) 100%), url(\'' . e($heroImgUrl) . '\');"';
        }
        $secCtaLabel = (string) ($extra['secondary_cta_label'] ?? 'Download Brochure');
        $secCtaUrl = (string) ($extra['secondary_cta_url'] ?? $brochureUrl);
        if ($secCtaUrl === '') {
            $secCtaUrl = $brochureUrl;
        }
?>
    <!-- 1. Hero -->
    <section class="hero"<?= $heroStyle ?>>
      <div class="container">
        <div class="hero__content">
          <span class="eyebrow eyebrow--gold"><?= e($sec['eyebrow'] ?? 'ESTABLISHED 2004 · ERODE') ?></span>
          <h1><?= e($sec['title'] ?? 'Nurturing Excellence, Building Character.') ?></h1>
          <p class="hero__lead"><?= e($sec['subtitle'] ?? '') ?></p>
          <div class="hero__actions">
<?php if (!empty($sec['cta_label']) && !empty($sec['cta_url'])) : ?>
            <a href="<?= e($sec['cta_url']) ?>" class="btn btn--gold"><?= e($sec['cta_label']) ?></a>
<?php endif; ?>
<?php if ($secCtaLabel !== '' && $secCtaUrl !== '') : ?>
            <a href="<?= e($secCtaUrl) ?>" target="_blank" rel="noopener noreferrer" class="btn btn--gold-outline"><?= e($secCtaLabel) ?></a>
<?php endif; ?>
          </div>
        </div>
      </div>
    </section>
<?php
    elseif ($key === 'about_split') :
        $aboutImg = !empty($sec['image_path']) ? (string) $sec['image_path'] : 'images/yoga.jpg';
        $aboutAlt = !empty($sec['image_alt']) ? (string) $sec['image_alt'] : 'Students practicing Yoga at KG Matric Hr. Sec. School';
?>
    <!-- 2. About -->
    <section class="section section--ivory">
      <div class="container split-grid reveal">
        <div class="split-media split-media--3x2">
          <img src="<?= asset($aboutImg) ?>" alt="<?= e($aboutAlt) ?>" loading="lazy" width="1024" height="683">
        </div>
        <div class="split-content">
          <span class="eyebrow"><?= e($sec['eyebrow'] ?? 'ABOUT US') ?></span>
          <h2><?= e($sec['title'] ?? 'Welcome to KG Matric Hr. Sec. School') ?></h2>
          <?= $sec['body_html'] ?? '' ?>
<?php if (!empty($sec['cta_label']) && !empty($sec['cta_url'])) : ?>
          <a href="<?= e($sec['cta_url']) ?>" class="text-link"><?= e($sec['cta_label']) ?> &rarr;</a>
<?php endif; ?>
        </div>
      </div>
    </section>
<?php
    elseif ($key === 'facilities_header') :
?>
    <!-- 3. Infrastructure & Facilities -->
    <section class="section">
      <div class="container">
        <div class="section-header reveal">
          <span class="eyebrow"><?= e($sec['eyebrow'] ?? 'CAMPUS') ?></span>
          <h2><?= e($sec['title'] ?? 'Infrastructure & Facilities') ?></h2>
        </div>

        <div class="card-grid-3">
<?php foreach ($homeFacilities as $f) : ?>
<?php
$fImg = !empty($f['image_path']) ? (string) $f['image_path'] : 'images/smart-class.jpg';
$fAlt = !empty($f['image_alt']) ? (string) $f['image_alt'] : (string) $f['title'];
$containClass = !empty($f['image_contain']) ? ' facility-card__img--contain' : '';
?>
          <article class="card facility-card reveal" tabindex="0">
            <div class="facility-card__img<?= $containClass ?>">
              <img src="<?= asset($fImg) ?>" alt="<?= e($fAlt) ?>" loading="lazy"<?= !empty($f['image_width']) ? ' width="' . (int) $f['image_width'] . '"' : '' ?><?= !empty($f['image_height']) ? ' height="' . (int) $f['image_height'] . '"' : '' ?>>
            </div>
            <div class="facility-card__content">
              <div class="gold-bar"></div>
              <h3><?= e($f['title']) ?></h3>
              <p><?= e($f['summary'] ?? '') ?></p>
            </div>
          </article>
<?php endforeach; ?>
        </div>
      </div>
    </section>
<?php
    elseif ($key === 'gallery_header') :
?>
    <!-- 4. Beyond the Classroom -->
    <section class="section section--ivory">
      <div class="container">
        <div class="section-header reveal">
          <span class="eyebrow"><?= e($sec['eyebrow'] ?? 'STUDENT LIFE') ?></span>
          <h2><?= e($sec['title'] ?? 'Beyond the Classroom: Life at KGMHSS') ?></h2>
        </div>

        <div class="gallery-grid">
<?php foreach ($homeGallery as $gi) : ?>
          <button type="button" class="gallery-item reveal" data-lightbox-src="<?= asset((string) $gi['file_path']) ?>" data-lightbox-alt="<?= e($gi['lightbox_alt'] ?? $gi['caption']) ?>">
            <img src="<?= asset((string) $gi['file_path']) ?>" alt="<?= e($gi['alt_text'] ?? $gi['caption']) ?>" loading="lazy">
            <span class="gallery-item__caption"><?= e($gi['caption']) ?></span>
          </button>
<?php endforeach; ?>
        </div>
      </div>
    </section>
<?php
    elseif ($key === 'parent_band') :
?>
    <!-- Parent Connect Band -->
    <section class="parent-band">
      <div class="container parent-band__inner">
        <div>
          <h2><?= e($sec['title'] ?? 'Parent Connect App') ?></h2>
          <p><?= e($sec['subtitle'] ?? 'Attendance, progress and announcements — in real time.') ?></p>
        </div>
        <a href="<?= e($sec['cta_url'] ?? ($school['parent_app_url'] ?? '#')) ?>" target="_blank" rel="noopener noreferrer" class="btn btn--gold"><?= e($sec['cta_label'] ?? 'Get it on Google Play') ?></a>
      </div>
    </section>
<?php
    elseif ($key === 'brochure') :
        $brochureImg = !empty($sec['image_path']) ? (string) $sec['image_path'] : 'images/brochure.webp';
        $brochureAlt = !empty($sec['image_alt']) ? (string) $sec['image_alt'] : 'KG Matric Hr. Sec. School Brochure Preview';
        $bUrl = !empty($sec['cta_url']) ? (string) $sec['cta_url'] : $brochureUrl;
?>
    <!-- 6. Brochure Section -->
    <section class="section">
      <div class="container">
        <div class="brochure-card reveal">
          <div class="brochure-card__preview">
            <img src="<?= asset($brochureImg) ?>" alt="<?= e($brochureAlt) ?>" loading="lazy" width="789" height="1024">
          </div>
          <div>
            <span class="eyebrow"><?= e($sec['eyebrow'] ?? 'PROSPECTUS') ?></span>
            <h2><?= e($sec['title'] ?? 'School Brochure') ?></h2>
            <p><?= e($sec['subtitle'] ?? '') ?></p>
            <a href="<?= e($bUrl) ?>" target="_blank" rel="noopener noreferrer" class="btn btn--maroon"><?= e($sec['cta_label'] ?? 'Download Brochure') ?></a>
          </div>
        </div>
      </div>
    </section>
<?php
    endif;
endforeach;
?>
