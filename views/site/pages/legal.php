<?php

declare(strict_types=1);

use App\Core\View;

$page = $page ?? [];
$cards = $page['sections'] ?? [];
?>
<?= View::renderPartial('site/partials/page-banner', [
    'bannerEyebrow' => $page['eyebrow'] ?? 'LEGAL',
    'bannerTitle' => $page['title'] ?? 'Legal',
    'breadcrumbs' => [
        ['label' => 'Home', 'url' => base_url()],
        ['label' => $page['title'] ?? 'Legal'],
    ],
]) ?>

    <!-- Legal Content -->
    <section class="section section--ivory">
      <div class="container">
        <div class="legal-doc">
<?php foreach ($cards as $card) : ?>
          <article class="legal-card reveal">
            <span class="eyebrow"><?= e($card['eyebrow'] ?? '') ?></span>
            <h2><?= e($card['title'] ?? '') ?></h2>
            <?= $card['body_html'] ?? '' ?>
          </article>
<?php endforeach; ?>
        </div>
      </div>
    </section>

<?= View::renderPartial('site/partials/parent-band', get_defined_vars()) ?>
