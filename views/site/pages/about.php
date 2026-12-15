<?php

declare(strict_types=1);

use App\Core\View;

$page = $page ?? [];
$sections = $sections ?? [];
$overview = $sections['overview_vision'] ?? [];
$boardHeader = $sections['board_header'] ?? [];
$extra = $overview['extra'] ?? [];
$founder = $founder ?? null;
$boardMembers = $boardMembers ?? [];

$overviewImg = !empty($overview['image_path']) ? (string) $overview['image_path'] : 'images/about-campus.jpg';
$overviewAlt = !empty($overview['image_alt']) ? (string) $overview['image_alt'] : 'KG Matric Hr. Sec. School Building and Campus';
?>
<?= View::renderPartial('site/partials/page-banner', [
    'bannerEyebrow' => $page['eyebrow'] ?? 'ABOUT US',
    'bannerTitle' => $page['title'] ?? 'About Us',
    'breadcrumbs' => [
        ['label' => 'Home', 'url' => base_url()],
        ['label' => $page['title'] ?? 'About Us'],
    ],
]) ?>

<?php if ($overview === [] || (int) ($overview['is_active'] ?? 1) === 1) : ?>
    <!-- School Overview & Vision -->
    <section class="section">
      <div class="container split-grid reveal">
        <div class="split-media split-media--portrait">
          <img src="<?= asset($overviewImg) ?>" alt="<?= e($overviewAlt) ?>" loading="lazy" width="576" height="1024">
        </div>
        <div class="split-content">
          <span class="eyebrow"><?= e($overview['eyebrow'] ?? 'ESTABLISHED 2004') ?></span>
          <h2><?= e($overview['title'] ?? 'KG Matric Hr. Sec. School') ?></h2>
          <?= $overview['body_html'] ?? '' ?>

<?php if (!empty($extra['vision_title']) || !empty($extra['vision_text'])) : ?>
          <div class="gold-bar" style="margin-top: 28px;"></div>
          <h3><?= e($extra['vision_title'] ?? 'Our Vision: Fostering Responsible Global Citizens') ?></h3>
          <p><?= e($extra['vision_text'] ?? '') ?></p>
<?php endif; ?>
        </div>
      </div>
    </section>
<?php endif; ?>

<?php if ($founder !== null) : ?>
    <!-- Message from the Founder -->
    <section class="section section--ivory">
      <div class="container">
        <div class="founder-message-grid reveal">
          <div class="founder-avatar">
            <img src="<?= asset((string) ($founder['photo_path'] ?? 'images/founder.jpg')) ?>" alt="<?= e($founder['name'] . ' – ' . $founder['role_title']) ?>" class="founder-avatar__img" width="220" height="220" loading="lazy">
            <div class="founder-avatar__name"><?= e($founder['name']) ?></div>
            <div class="founder-avatar__role"><?= e($founder['role_title']) ?></div>
          </div>
          <div class="quote-box">
            <span class="eyebrow"><?= e($founder['quote_eyebrow'] ?? "FOUNDER'S MESSAGE") ?></span>
            <h2><?= e($founder['quote_title'] ?? 'Message from the Founder') ?></h2>
            <?= $founder['quote_html'] ?? '' ?>
          </div>
        </div>
      </div>
    </section>
<?php endif; ?>

<?php if (!empty($boardMembers)) : ?>
    <!-- Executive Board -->
    <section class="section">
      <div class="container">
        <div class="section-header reveal">
          <span class="eyebrow"><?= e($boardHeader['eyebrow'] ?? 'LEADERSHIP') ?></span>
          <h2><?= e($boardHeader['title'] ?? 'Executive Board') ?></h2>
        </div>

        <div class="card-grid-4">
<?php foreach ($boardMembers as $member) : ?>
          <article class="leader-card reveal">
            <div class="leader-card__photo">
              <img src="<?= asset((string) ($member['photo_path'] ?? 'images/founder.jpg')) ?>" alt="<?= e($member['name'] . ' – ' . $member['role_title']) ?>" loading="lazy">
            </div>
            <div class="leader-card__body">
              <div class="leader-card__role"><?= e($member['role_title']) ?></div>
              <h3 class="leader-card__name"><?= e($member['name']) ?></h3>
            </div>
          </article>
<?php endforeach; ?>
        </div>
      </div>
    </section>
<?php endif; ?>

<?= View::renderPartial('site/partials/parent-band', get_defined_vars()) ?>
