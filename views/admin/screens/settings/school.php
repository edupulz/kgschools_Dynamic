<?php

declare(strict_types=1);

use App\Core\Csrf;
?>
<div class="page-head">
  <div>
    <h1 class="page-head__title">School Profile &amp; Site Settings</h1>
    <p class="page-head__sub">Changes here update the header, top bar, social bar, brochure links, and footer across every public page.</p>
  </div>
</div>

<form method="post" action="<?= base_url('admin/settings/school') ?>" enctype="multipart/form-data" class="form-stack">
  <?= Csrf::field() ?>

  <!-- Brand & Media -->
  <div class="admin-card">
    <h2 class="admin-card__title">Brand, Logo &amp; Favicon</h2>
    <div class="form-grid-2">
      <div class="field">
        <label for="short_name" class="field__label">Brand Short Name</label>
        <input type="text" id="short_name" name="short_name" class="field__input" required value="<?= e($school['short_name'] ?? 'KG SCHOOLS') ?>">
      </div>

      <div class="field">
        <label for="brand_subtitle" class="field__label">Header Subtitle</label>
        <input type="text" id="brand_subtitle" name="brand_subtitle" class="field__input" value="<?= e($settings['brand_subtitle'] ?? 'KG Matric Hr. Sec. School') ?>">
      </div>

      <div class="field" style="grid-column: 1 / -1;">
        <label for="name" class="field__label">Full School Name</label>
        <input type="text" id="name" name="name" class="field__input" required value="<?= e($school['name'] ?? '') ?>">
      </div>

      <div class="field">
        <label for="logo_file" class="field__label">School Logo (current: <code><?= e($school['logo_path'] ?? 'images/logo.png') ?></code>)</label>
        <input type="file" id="logo_file" name="logo_file" class="field__input" style="padding-top: 7px;" accept=".png,.jpg,.jpeg,.webp">
      </div>

      <div class="field">
        <label for="favicon_file" class="field__label">Favicon (current: <code><?= e($settings['favicon_path'] ?? ($school['logo_path'] ?? 'images/logo.png')) ?></code>)</label>
        <input type="file" id="favicon_file" name="favicon_file" class="field__input" style="padding-top: 7px;" accept=".png,.ico,.webp">
      </div>
    </div>
  </div>

  <!-- Contact & Address -->
  <div class="admin-card">
    <h2 class="admin-card__title">Contact &amp; Location</h2>
    <div class="form-grid-2">
      <div class="field">
        <label for="phone_primary" class="field__label">Primary Phone (Top Bar &amp; Footer)</label>
        <input type="text" id="phone_primary" name="phone_primary" class="field__input" value="<?= e($school['phone_primary'] ?? '') ?>">
      </div>

      <div class="field">
        <label for="phone_secondary" class="field__label">Additional Phones (comma-separated)</label>
        <input type="text" id="phone_secondary" name="phone_secondary" class="field__input" value="<?= e($school['phone_secondary'] ?? '') ?>">
      </div>

      <div class="field">
        <label for="email" class="field__label">School Email</label>
        <input type="email" id="email" name="email" class="field__input" required value="<?= e($school['email'] ?? '') ?>">
      </div>

      <div class="field">
        <label for="whatsapp_number" class="field__label">WhatsApp Number (digits with country code)</label>
        <input type="text" id="whatsapp_number" name="whatsapp_number" class="field__input" value="<?= e($school['whatsapp_number'] ?? '') ?>">
      </div>

      <div class="field" style="grid-column: 1 / -1;">
        <label for="address" class="field__label">School Address</label>
        <input type="text" id="address" name="address" class="field__input" value="<?= e($school['address'] ?? '') ?>">
      </div>

      <div class="field" style="grid-column: 1 / -1;">
        <label for="map_embed_url" class="field__label">Google Maps Embed URL</label>
        <input type="url" id="map_embed_url" name="map_embed_url" class="field__input" value="<?= e($school['map_embed_url'] ?? '') ?>">
      </div>
    </div>
  </div>

  <!-- Social, App & Brochure -->
  <div class="admin-card">
    <h2 class="admin-card__title">Social Links, Parent App &amp; Brochure PDF</h2>
    <div class="form-grid-2">
      <div class="field">
        <label for="facebook_url" class="field__label">Facebook URL</label>
        <input type="text" id="facebook_url" name="facebook_url" class="field__input" value="<?= e($settings['facebook_url'] ?? '#') ?>">
      </div>

      <div class="field">
        <label for="instagram_url" class="field__label">Instagram URL</label>
        <input type="text" id="instagram_url" name="instagram_url" class="field__input" value="<?= e($settings['instagram_url'] ?? '#') ?>">
      </div>

      <div class="field">
        <label for="youtube_url" class="field__label">YouTube URL</label>
        <input type="text" id="youtube_url" name="youtube_url" class="field__input" value="<?= e($settings['youtube_url'] ?? '#') ?>">
      </div>

      <div class="field">
        <label for="whatsapp_url" class="field__label">WhatsApp Link URL</label>
        <input type="text" id="whatsapp_url" name="whatsapp_url" class="field__input" value="<?= e($settings['whatsapp_url'] ?? '') ?>">
      </div>

      <div class="field" style="grid-column: 1 / -1;">
        <label for="parent_app_url" class="field__label">Parent Connect App Link (Google Play)</label>
        <input type="url" id="parent_app_url" name="parent_app_url" class="field__input" value="<?= e($school['parent_app_url'] ?? '') ?>">
      </div>

      <div class="field">
        <label for="brochure_url" class="field__label">Brochure PDF URL</label>
        <input type="text" id="brochure_url" name="brochure_url" class="field__input" value="<?= e($school['brochure_url'] ?? '') ?>">
      </div>

      <div class="field">
        <label for="brochure_file" class="field__label">Or Upload Brochure PDF (overrides URL)</label>
        <input type="file" id="brochure_file" name="brochure_file" class="field__input" style="padding-top: 7px;" accept=".pdf">
      </div>
    </div>
  </div>

  <!-- Header Button & Footer -->
  <div class="admin-card">
    <h2 class="admin-card__title">Header CTA Button &amp; Footer</h2>
    <div class="form-grid-2">
      <div class="field">
        <label for="header_cta_label" class="field__label">Header Button Label</label>
        <input type="text" id="header_cta_label" name="header_cta_label" class="field__input" value="<?= e($settings['header_cta_label'] ?? 'Admission Open') ?>">
      </div>

      <div class="field">
        <label for="header_cta_url" class="field__label">Header Button URL</label>
        <input type="text" id="header_cta_url" name="header_cta_url" class="field__input" value="<?= e($settings['header_cta_url'] ?? '/admission') ?>">
      </div>

      <div class="field" style="grid-column: 1 / -1;">
        <label for="footer_about" class="field__label">Footer About Text</label>
        <input type="text" id="footer_about" name="footer_about" class="field__input" value="<?= e($settings['footer_about'] ?? '') ?>">
      </div>

      <div class="field" style="grid-column: 1 / -1;">
        <label for="copyright_text" class="field__label">Copyright Text</label>
        <input type="text" id="copyright_text" name="copyright_text" class="field__input" value="<?= e($settings['copyright_text'] ?? '') ?>">
      </div>
    </div>
  </div>

  <div>
    <button type="submit" class="btn-admin btn-admin--primary">Save School Profile</button>
  </div>
</form>
