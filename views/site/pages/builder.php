<?php

declare(strict_types=1);

use App\Core\View;

$page = $page ?? [];
$sections = $sections ?? [];

$hasCustomBanner = false;
foreach ($sections as $s) {
    if (($s['section_type'] ?? '') === 'page_banner') {
        $hasCustomBanner = true;
        break;
    }
}

$allowedTypes = [
    'page_banner',
    'text',
    'image_text',
    'card_grid',
    'feature_list',
    'gallery',
    'leader_cards',
    'downloads',
    'cta_band',
    'enquiry_button',
];
?>
<?php if (!$hasCustomBanner) : ?>
<?= View::renderPartial('site/partials/page-banner', [
    'bannerEyebrow' => $page['eyebrow'] ?? '',
    'bannerTitle' => $page['title'] ?? '',
    'bannerDesc' => $page['banner_description'] ?? '',
    'breadcrumbs' => [
        ['label' => 'Home', 'url' => base_url()],
        ['label' => $page['title'] ?? ''],
    ],
]) ?>
<?php endif; ?>

<?php foreach ($sections as $section) : ?>
<?php
$type = (string) ($section['section_type'] ?? 'text');
if (!in_array($type, $allowedTypes, true)) {
    continue;
}
echo View::renderPartial('site/sections/' . $type, [
    'section' => $section,
    'page' => $page,
    'school' => $school ?? [],
    'homeGallery' => $homeGallery ?? [],
    'boardMembers' => $boardMembers ?? [],
]);
?>
<?php endforeach; ?>
