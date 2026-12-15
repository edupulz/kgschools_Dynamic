<?php

declare(strict_types=1);

use App\Repositories\SchoolRepository;
use App\Repositories\SettingRepository;

if (empty($settings)) {
    $s = (new SchoolRepository())->findDefault();
    $sid = (int) ($s['id'] ?? 1);
    $school = $s ?? [];
    $settings = (new SettingRepository($sid))->allAsMap();
}

$bandTitle = (string) ($settings['parent_band_title'] ?? 'Parent Connect App');
$bandSub = (string) ($settings['parent_band_subtitle'] ?? 'Attendance, progress and announcements — in real time.');
$bandCta = (string) ($settings['parent_band_cta'] ?? 'Get it on Google Play');
$appUrl = (string) ($school['parent_app_url'] ?? 'https://play.google.com/store/apps/details?id=com.vijayantech.komarasamy_gounder_mhss&hl=en_IN');
?>
    <!-- Parent Connect Band -->
    <section class="parent-band">
      <div class="container parent-band__inner">
        <div>
          <h2><?= e($bandTitle) ?></h2>
          <p><?= e($bandSub) ?></p>
        </div>
        <a href="<?= e($appUrl) ?>" target="_blank" rel="noopener noreferrer" class="btn btn--gold"><?= e($bandCta) ?></a>
      </div>
    </section>
