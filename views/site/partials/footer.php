<?php

declare(strict_types=1);

$school = $school ?? [];
$settings = $settings ?? [];
$footerMenu = $footerMenu ?? [];

$logoPath = (string) ($school['logo_path'] ?? 'images/logo.png');
$shortName = (string) ($school['short_name'] ?? 'KG SCHOOLS');
$subtitle = (string) ($settings['brand_subtitle'] ?? 'KG Matric Hr. Sec. School');
$footerAbout = (string) ($settings['footer_about'] ?? 'Established in 2004 in Erode, Komarasamy Gounder Matric Higher Secondary School is dedicated to providing quality education from Pre-Primary to Class XII.');
$email = (string) ($school['email'] ?? 'kgmatricschool@gmail.com');
$address = (string) ($school['address'] ?? 'VKC Thottam, Vettayampalayam, Kurumandur (PO), Nambiyur (TK), Erode (DT), Tamil Nadu – 638457.');
$mapUrl = (string) ($school['map_embed_url'] ?? 'https://maps.google.com/maps?q=Komarasamy%20Gounder%20Matric%20Hr.sec.schoolV.K%2C%20C.THOTTAM%2C%20Nambiyur%2C%20Tamil%20Nadu%20638457&z=12&hl=en&t=m&output=embed&iwloc=near');
$copyrightText = (string) ($settings['copyright_text'] ?? 'Copyright © 2026 KG Matric Hr Sec School');
$designedLabel = (string) ($settings['designed_by_label'] ?? 'vijayantech');
$designedUrl = (string) ($settings['designed_by_url'] ?? 'https://vijayantech.com/');

$allPhones = array_filter(array_map('trim', array_merge(
    [(string) ($school['phone_primary'] ?? '+91 78068 01025')],
    explode(',', (string) ($school['phone_secondary'] ?? '+91 96775 82924, 04285-258261, 04285-258271'))
)));
?>
  <!-- Footer -->
  <footer class="site-footer" id="contact">
    <div class="container footer-grid">
      <div>
        <div class="footer-brand-row">
          <img src="<?= asset($logoPath) ?>" alt="<?= e($subtitle) ?> Logo" class="footer-logo" width="48" height="48" loading="lazy">
          <div class="footer-brand"><?= e($shortName) ?></div>
        </div>
        <p class="footer-about"><?= e($footerAbout) ?></p>
      </div>
      <div>
        <h3>Quick Links</h3>
        <ul class="footer-links">
<?php foreach ($footerMenu as $link) : ?>
          <li><a href="<?= e($link['url']) ?>"<?= ($link['target'] ?? '_self') === '_blank' ? ' target="_blank" rel="noopener noreferrer"' : '' ?>><?= e($link['label']) ?></a></li>
<?php endforeach; ?>
        </ul>
      </div>
      <div>
        <h3>Contact</h3>
        <div class="footer-contact-item">
          <span class="footer-contact-label">Phone</span>
<?php foreach ($allPhones as $idx => $ph) : ?>
<?php $tel = preg_replace('/[^0-9+]/', '', $ph) ?: $ph; ?>
          <a href="tel:<?= e($tel) ?>"><?= e($ph) ?></a><?= ($idx === 1 && count($allPhones) > 2) ? '<br>' : ($idx < count($allPhones) - 1 ? ', ' : '') ?>
<?php endforeach; ?>
        </div>
        <div class="footer-contact-item">
          <span class="footer-contact-label">Email</span>
          <a href="mailto:<?= e($email) ?>"><?= e($email) ?></a>
        </div>
        <div class="footer-contact-item">
          <span class="footer-contact-label">Address</span>
          <?= e($subtitle) ?>,<br>
          <?= e($address) ?>
        </div>
      </div>
      <div>
        <h3>Location</h3>
        <div class="footer-map">
          <iframe src="<?= e($mapUrl) ?>" title="<?= e($subtitle) ?> Location Map" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
      </div>
    </div>
    <div class="footer-bottom">
      <div class="container footer-bottom__inner">
        <span><?= e($copyrightText) ?></span>
        <div class="footer-legal">
          <a href="<?= base_url('privacy-policy') ?>">Privacy Policy</a>
          <span aria-hidden="true">·</span>
          <a href="<?= base_url('terms-of-service') ?>">Terms of Service</a>
        </div>
        <span class="footer-designed">Designed by <a href="<?= e($designedUrl) ?>" target="_blank" rel="noopener noreferrer"><?= e($designedLabel) ?></a></span>
      </div>
    </div>
  </footer>

  <!-- Scroll to Top -->
  <button type="button" class="scroll-top-btn" id="scrollTopBtn" aria-label="Scroll to top">
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
      <polyline points="18 15 12 9 6 15"></polyline>
    </svg>
  </button>

  <script src="<?= asset('js/announcements.js') ?>"></script>
  <script src="<?= asset('js/main.js') ?>"></script>
