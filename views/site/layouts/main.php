<?php

declare(strict_types=1);

use App\Core\View;

$chrome = [
    'school' => $school ?? [],
    'settings' => $settings ?? [],
    'headerMenu' => $headerMenu ?? [],
    'footerMenu' => $footerMenu ?? [],
    'announcements' => $announcements ?? [],
];
?>
<!DOCTYPE html>
<html lang="en" data-base-path="/">
<head>
<?= View::renderPartial('site/partials/head', get_defined_vars()) ?>
</head>
<body>
  <a class="skip-link" href="#main-content">Skip to main content</a>

<?= View::renderPartial('site/partials/announcement-bar', $chrome) ?>
<?= View::renderPartial('site/partials/top-bar', $chrome) ?>
<?= View::renderPartial('site/partials/header', $chrome) ?>
<?= View::renderPartial('site/partials/social-float', $chrome) ?>

  <main id="main-content">
<?= $content ?? '' ?>
  </main>

<?php if (!empty($includeLightbox)) : ?>
<?= View::renderPartial('site/partials/lightbox', $chrome) ?>
<?php endif; ?>

<?= View::renderPartial('site/partials/footer', $chrome) ?>
</body>
</html>
