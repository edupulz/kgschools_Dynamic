<?php

declare(strict_types=1);

$announcements = $announcements ?? [];
$tickerItems = array_map(static fn (array $a): array => [
    'text' => (string) ($a['text'] ?? ''),
    'linkText' => (string) ($a['link_text'] ?? ''),
    'url' => (string) ($a['url'] ?? ''),
    'new' => ((int) ($a['is_new'] ?? 0)) === 1,
], $announcements);
?>
  <!-- Announcements Bar -->
  <section class="announcement-bar" id="announcementBar" aria-label="Announcements"<?= empty($tickerItems) ? ' style="display:none;"' : '' ?>>
    <div class="announcement-bar__label">
      <span class="announcement-bar__label-full">ANNOUNCEMENTS</span>
      <span class="announcement-bar__label-short" aria-hidden="true">NEWS</span>
    </div>
    <div class="announcement-bar__viewport">
      <div class="announcement-bar__track"></div>
    </div>
  </section>
  <script>window.KG_ANNOUNCEMENTS = <?= json_encode($tickerItems, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;</script>
