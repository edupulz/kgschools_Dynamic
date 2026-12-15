<?php

declare(strict_types=1);

use App\Core\View;
?>
<?= View::renderPartial('site/partials/page-banner', [
    'bannerEyebrow' => 'ERROR 404',
    'bannerTitle' => 'Page Not Found',
    'bannerDesc' => 'The page you are looking for could not be found or may have been moved.',
    'breadcrumbs' => [
        ['label' => 'Home', 'url' => base_url()],
        ['label' => '404'],
    ],
]) ?>

    <section class="section">
      <div class="container" style="text-align: center;">
        <p style="margin-bottom: 24px;">Please return to the home page or use the navigation menu above.</p>
        <a href="<?= base_url() ?>" class="btn btn--maroon">Return to Home</a>
      </div>
    </section>

<?= View::renderPartial('site/partials/parent-band') ?>
