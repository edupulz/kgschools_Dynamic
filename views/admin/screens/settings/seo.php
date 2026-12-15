<?php

declare(strict_types=1);

use App\Core\Csrf;
use App\Core\View;
?>
<div class="page-head">
  <div>
    <h1 class="page-head__title">SEO &amp; Attribution Settings</h1>
    <p class="page-head__sub">Configure global SEO defaults and edit every page's meta title, description, and social image in one place.</p>
  </div>
</div>

<div class="admin-card" style="max-width: 780px;">
  <h2 class="admin-card__title">Global SEO Defaults &amp; Footer Credit</h2>
  <form method="post" action="<?= base_url('admin/settings/seo') ?>" class="form-stack">
    <?= Csrf::field() ?>

    <div class="field">
      <label for="seo_default_title" class="field__label">Default Meta Title</label>
      <input type="text" id="seo_default_title" name="seo_default_title" class="field__input" value="<?= e($settings['seo_default_title'] ?? 'KG Matric Hr. Sec. School – KG SCHOOLS | Erode, Tamil Nadu') ?>">
    </div>

    <div class="field">
      <label for="seo_default_description" class="field__label">Default Meta Description</label>
      <input type="text" id="seo_default_description" name="seo_default_description" class="field__input" value="<?= e($settings['seo_default_description'] ?? 'Established in 2004 in Erode, Komarasamy Gounder Matric Higher Secondary School offers quality education from Pre-Primary to Class XII.') ?>">
    </div>

    <div class="form-grid-2">
      <div class="field">
        <label for="designed_by_label" class="field__label">Footer Credit Label</label>
        <input type="text" id="designed_by_label" name="designed_by_label" class="field__input" value="<?= e($settings['designed_by_label'] ?? 'vijayantech') ?>">
      </div>

      <div class="field">
        <label for="designed_by_url" class="field__label">Footer Credit URL</label>
        <input type="url" id="designed_by_url" name="designed_by_url" class="field__input" value="<?= e($settings['designed_by_url'] ?? 'https://vijayantech.com/') ?>">
      </div>
    </div>

    <div>
      <button type="submit" class="btn-admin btn-admin--primary">Save Global SEO Settings</button>
    </div>
  </form>
</div>

<div class="admin-card">
  <h2 class="admin-card__title">Page-by-Page SEO (<?= count($pages ?? []) ?> Pages)</h2>
  <div class="form-stack">
<?php foreach ($pages ?? [] as $p) : ?>
    <form method="post" action="<?= base_url('admin/settings/seo/page/' . (int) $p['id']) ?>" enctype="multipart/form-data" style="padding: 16px; border: 1px solid var(--admin-border); border-radius: 10px; background: #FAFAFA;">
      <?= Csrf::field() ?>
      <div style="display: flex; justify-content: space-between; align-items: center; gap: 12px; margin-bottom: 12px; flex-wrap: wrap;">
        <div>
          <strong style="font-size: 14px;"><?= e($p['title']) ?></strong>
          <code style="margin-left: 8px; font-size: 12px; color: var(--admin-muted);">/<?= e($p['slug'] === 'home' ? '' : $p['slug']) ?></code>
        </div>
        <button type="submit" class="btn-admin btn-admin--primary btn-admin--sm">Save Page SEO</button>
      </div>
      <div class="form-grid-2">
        <div class="field">
          <label class="field__label">Meta Title</label>
          <input type="text" name="meta_title" class="field__input" value="<?= e($p['meta_title'] ?? '') ?>" placeholder="Uses default if empty">
        </div>
        <div class="field">
          <label class="field__label">Social Share Image (og:image)</label>
          <?= View::renderPartial('admin/components/media_picker', [
              'pickerName' => 'og_image_path',
              'pickerMode' => 'path',
              'pickerValue' => (string) ($p['og_image_path'] ?? ''),
              'mediaList' => $mediaList ?? [],
          ]) ?>
        </div>
        <div class="field">
          <label class="field__label">Meta Description</label>
          <textarea name="meta_description" class="field__input" style="height: 60px; padding: 8px 12px;" placeholder="Uses default if empty"><?= e($p['meta_description'] ?? '') ?></textarea>
        </div>
        <div class="field">
          <label class="field__label">Or Upload Social Image</label>
          <input type="file" name="og_image_file" class="field__input" style="padding-top: 7px;" accept=".jpg,.jpeg,.png,.webp">
        </div>
      </div>
    </form>
<?php endforeach; ?>
  </div>
</div>
