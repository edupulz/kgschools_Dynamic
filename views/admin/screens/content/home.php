<?php

declare(strict_types=1);

use App\Core\Auth;
use App\Core\Csrf;

$canEdit = Auth::hasPermission('content.edit');
$sectionLabels = [
    'hero' => '1. Hero Banner',
    'about_split' => '2. About Us Section',
    'facilities_header' => '3. Infrastructure & Facilities (Section Header)',
    'gallery_header' => '4. Beyond the Classroom Gallery (Section Header)',
    'parent_band' => '5. Parent Connect App Band',
    'brochure' => '6. School Brochure Block',
];
?>
<div class="page-head">
  <div>
    <h1 class="page-head__title">Home Page Sections</h1>
    <p class="page-head__sub">Edit content, show/hide sections, and adjust sort order for the public Home page.</p>
  </div>
  <a href="<?= base_url() ?>" target="_blank" rel="noopener noreferrer" class="btn-admin btn-admin--secondary">Preview Home Page</a>
</div>

<?php foreach ($sections as $sec) : ?>
<?php
$key = (string) $sec['section_key'];
$label = $sectionLabels[$key] ?? ucfirst($key);
$extra = $sec['extra'] ?? [];
?>
<div class="admin-card">
  <div class="panel-header" style="margin-bottom: 14px;">
    <div>
      <h2 class="panel-header__title"><?= e($label) ?></h2>
      <span style="font-size: 12px; color: var(--admin-muted);">Key: <code><?= e($key) ?></code></span>
    </div>
    <span class="badge-pill <?= (int) $sec['is_active'] === 1 ? 'badge-pill--dark' : 'badge-pill--muted' ?>">
      <?= (int) $sec['is_active'] === 1 ? 'Visible' : 'Hidden' ?> · Order <?= (int) $sec['sort_order'] ?>
    </span>
  </div>

  <form method="post" action="<?= base_url('admin/content/home/section') ?>" enctype="multipart/form-data" class="form-stack">
    <?= Csrf::field() ?>
    <input type="hidden" name="id" value="<?= (int) $sec['id'] ?>">

    <div class="form-grid-2">
<?php if (in_array($key, ['hero', 'about_split', 'facilities_header', 'gallery_header', 'brochure'], true)) : ?>
      <div class="field">
        <label class="field__label">Eyebrow</label>
        <input type="text" name="eyebrow" class="field__input" value="<?= e($sec['eyebrow'] ?? '') ?>">
      </div>
<?php endif; ?>

      <div class="field">
        <label class="field__label">Title / Heading</label>
        <input type="text" name="title" class="field__input" value="<?= e($sec['title'] ?? '') ?>">
      </div>

      <div class="field">
        <label class="field__label">Sort Order</label>
        <input type="number" name="sort_order" class="field__input" value="<?= (int) $sec['sort_order'] ?>">
      </div>

      <div class="field" style="justify-content: flex-end;">
        <label style="display: inline-flex; align-items: center; gap: 8px; font-size: 13.5px; cursor: pointer; height: 38px;">
          <input type="checkbox" name="is_active" value="1" <?= (int) $sec['is_active'] === 1 ? 'checked' : '' ?>>
          <span>Show this section on Home Page</span>
        </label>
      </div>
    </div>

<?php if (in_array($key, ['hero', 'parent_band', 'brochure'], true)) : ?>
    <div class="field">
      <label class="field__label">Lead / Description Text</label>
      <textarea name="subtitle" class="field__input" style="height: 76px; padding: 10px 12px;"><?= e($sec['subtitle'] ?? '') ?></textarea>
    </div>
<?php endif; ?>

<?php if ($key === 'about_split') : ?>
    <div class="field">
      <label class="field__label">About Paragraphs (HTML allowed)</label>
      <textarea name="body_html" class="field__input" style="height: 120px; padding: 10px 12px;"><?= e($sec['body_html'] ?? '') ?></textarea>
    </div>
<?php endif; ?>

<?php if (in_array($key, ['hero', 'about_split', 'parent_band', 'brochure'], true)) : ?>
    <div class="form-grid-2">
      <div class="field">
        <label class="field__label">Primary Button Label</label>
        <input type="text" name="cta_label" class="field__input" value="<?= e($sec['cta_label'] ?? '') ?>">
      </div>
      <div class="field">
        <label class="field__label">Primary Button URL</label>
        <input type="text" name="cta_url" class="field__input" value="<?= e($sec['cta_url'] ?? '') ?>">
      </div>
    </div>
<?php endif; ?>

<?php if ($key === 'hero') : ?>
    <div class="form-grid-2">
      <div class="field">
        <label class="field__label">Secondary Button Label</label>
        <input type="text" name="secondary_cta_label" class="field__input" value="<?= e($extra['secondary_cta_label'] ?? '') ?>">
      </div>
      <div class="field">
        <label class="field__label">Secondary Button URL</label>
        <input type="text" name="secondary_cta_url" class="field__input" value="<?= e($extra['secondary_cta_url'] ?? '') ?>">
      </div>
    </div>
<?php endif; ?>

<?php if (in_array($key, ['hero', 'about_split', 'brochure'], true)) : ?>
    <div class="form-grid-2">
      <div class="field">
        <label class="field__label">Select Existing Image</label>
        <?= \App\Core\View::renderPartial('admin/components/media_picker', [
            'pickerName' => 'image_id',
            'pickerValue' => (string) ($sec['image_id'] ?? ''),
            'mediaList' => $mediaList,
        ]) ?>
      </div>
      <div class="field">
        <label class="field__label">Or Upload New Image</label>
        <input type="file" name="image_file" class="field__input" style="padding-top: 7px;" accept=".jpg,.jpeg,.png,.webp,.avif">
      </div>
    </div>
<?php endif; ?>

<?php if ($canEdit) : ?>
    <div>
      <button type="submit" class="btn-admin btn-admin--primary btn-admin--sm">Save <?= e($label) ?></button>
    </div>
<?php endif; ?>
  </form>
</div>
<?php endforeach; ?>

<!-- Home Facility Cards Management -->
<div class="admin-card" id="home-facilities">
  <h2 class="admin-card__title">Home Facility Cards</h2>
<?php if ($canEdit) : ?>
  <form method="post" action="<?= base_url('admin/content/home/facility') ?>" enctype="multipart/form-data" class="form-stack" style="margin-bottom: 20px; padding-bottom: 20px; border-bottom: 1px solid var(--admin-border);">
    <?= Csrf::field() ?>
<?php if ($editFacility !== null) : ?>
    <input type="hidden" name="id" value="<?= (int) $editFacility['id'] ?>">
<?php endif; ?>
    <div class="form-grid-2">
      <div class="field">
        <label class="field__label">Card Title</label>
        <input type="text" name="title" class="field__input" required value="<?= e($editFacility['title'] ?? '') ?>" placeholder="e.g. Smart Classrooms">
      </div>
      <div class="field">
        <label class="field__label">Sort Order</label>
        <input type="number" name="sort_order" class="field__input" value="<?= e($editFacility['sort_order'] ?? '1') ?>">
      </div>
      <div class="field" style="grid-column: 1 / -1;">
        <label class="field__label">Summary</label>
        <textarea name="summary" class="field__input" style="height: 68px; padding: 10px 12px;"><?= e($editFacility['summary'] ?? '') ?></textarea>
      </div>
      <div class="field">
        <label class="field__label">Select Image</label>
        <?= \App\Core\View::renderPartial('admin/components/media_picker', [
            'pickerName' => 'image_id',
            'pickerValue' => $editFacility !== null ? (string) ($editFacility['image_id'] ?? '') : '',
            'mediaList' => $mediaList,
        ]) ?>
      </div>
      <div class="field">
        <label class="field__label">Or Upload Image</label>
        <input type="file" name="image_file" class="field__input" style="padding-top: 7px;" accept=".jpg,.jpeg,.png,.webp,.avif">
      </div>
    </div>
    <div style="display: flex; gap: 18px; align-items: center; flex-wrap: wrap;">
      <label style="display: inline-flex; align-items: center; gap: 8px; font-size: 13px;">
        <input type="checkbox" name="image_contain" value="1" <?= ($editFacility !== null && (int) $editFacility['image_contain'] === 1) ? 'checked' : '' ?>>
        <span>Contain image (no crop)</span>
      </label>
      <label style="display: inline-flex; align-items: center; gap: 8px; font-size: 13px;">
        <input type="checkbox" name="is_active" value="1" <?= ($editFacility === null || (int) $editFacility['is_active'] === 1) ? 'checked' : '' ?>>
        <span>Visible on Home</span>
      </label>
      <button type="submit" class="btn-admin btn-admin--primary btn-admin--sm"><?= $editFacility !== null ? 'Update Card' : 'Add Facility Card' ?></button>
<?php if ($editFacility !== null) : ?>
      <a href="<?= base_url('admin/content/home#home-facilities') ?>" class="btn-admin btn-admin--secondary btn-admin--sm">Cancel</a>
<?php endif; ?>
    </div>
  </form>
<?php endif; ?>

  <div class="table-wrap">
    <table class="admin-table">
      <thead>
        <tr>
          <th>Order</th>
          <th>Title</th>
          <th>Status</th>
<?php if ($canEdit) : ?>
          <th style="text-align: right;">Actions</th>
<?php endif; ?>
        </tr>
      </thead>
      <tbody>
<?php foreach ($facilities as $f) : ?>
        <tr>
          <td><?= (int) $f['sort_order'] ?></td>
          <td style="font-weight: 500;"><?= e($f['title']) ?></td>
          <td><span class="badge-pill <?= (int) $f['is_active'] === 1 ? 'badge-pill--dark' : 'badge-pill--muted' ?>"><?= (int) $f['is_active'] === 1 ? 'Visible' : 'Hidden' ?></span></td>
<?php if ($canEdit) : ?>
          <td style="text-align: right; white-space: nowrap;">
            <a href="<?= base_url('admin/content/home?edit_facility=' . (int) $f['id'] . '#home-facilities') ?>" class="btn-admin btn-admin--secondary btn-admin--sm">Edit</a>
            <form method="post" action="<?= base_url('admin/content/home/facility/' . (int) $f['id'] . '/delete') ?>" style="display: inline;" onsubmit="return confirm('Delete this facility card?');">
              <?= Csrf::field() ?>
              <button type="submit" class="btn-admin btn-admin--danger btn-admin--sm">Delete</button>
            </form>
          </td>
<?php endif; ?>
        </tr>
<?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Student Life Gallery Management -->
<div class="admin-card" id="home-gallery">
  <h2 class="admin-card__title">Student Life Gallery Photos</h2>
<?php if ($canEdit) : ?>
  <form method="post" action="<?= base_url('admin/content/home/gallery') ?>" enctype="multipart/form-data" class="form-stack" style="margin-bottom: 20px; padding-bottom: 20px; border-bottom: 1px solid var(--admin-border);">
    <?= Csrf::field() ?>
<?php if ($editGalleryItem !== null) : ?>
    <input type="hidden" name="id" value="<?= (int) $editGalleryItem['id'] ?>">
<?php endif; ?>
    <div class="form-grid-2">
      <div class="field">
        <label class="field__label">Caption</label>
        <input type="text" name="caption" class="field__input" required value="<?= e($editGalleryItem['caption'] ?? '') ?>" placeholder="e.g. Silambam">
      </div>
      <div class="field">
        <label class="field__label">Lightbox Description</label>
        <input type="text" name="lightbox_alt" class="field__input" value="<?= e($editGalleryItem['lightbox_alt'] ?? '') ?>" placeholder="e.g. Silambam – Traditional Martial Art">
      </div>
      <div class="field">
        <label class="field__label">Select Image</label>
        <?= \App\Core\View::renderPartial('admin/components/media_picker', [
            'pickerName' => 'media_id',
            'pickerValue' => $editGalleryItem !== null ? (string) ($editGalleryItem['media_id'] ?? '') : '',
            'mediaList' => $mediaList,
        ]) ?>
      </div>
      <div class="field">
        <label class="field__label">Or Upload Image</label>
        <input type="file" name="image_file" class="field__input" style="padding-top: 7px;" accept=".jpg,.jpeg,.png,.webp,.avif">
      </div>
      <div class="field">
        <label class="field__label">Sort Order</label>
        <input type="number" name="sort_order" class="field__input" value="<?= e($editGalleryItem['sort_order'] ?? '1') ?>">
      </div>
    </div>
    <div style="display: flex; gap: 18px; align-items: center; flex-wrap: wrap;">
      <label style="display: inline-flex; align-items: center; gap: 8px; font-size: 13px;">
        <input type="checkbox" name="is_active" value="1" <?= ($editGalleryItem === null || (int) $editGalleryItem['is_active'] === 1) ? 'checked' : '' ?>>
        <span>Visible in Gallery</span>
      </label>
      <button type="submit" class="btn-admin btn-admin--primary btn-admin--sm"><?= $editGalleryItem !== null ? 'Update Photo' : 'Add Gallery Photo' ?></button>
<?php if ($editGalleryItem !== null) : ?>
      <a href="<?= base_url('admin/content/home#home-gallery') ?>" class="btn-admin btn-admin--secondary btn-admin--sm">Cancel</a>
<?php endif; ?>
    </div>
  </form>
<?php endif; ?>

  <div class="table-wrap">
    <table class="admin-table">
      <thead>
        <tr>
          <th>Order</th>
          <th>Photo</th>
          <th>Caption</th>
          <th>Status</th>
<?php if ($canEdit) : ?>
          <th style="text-align: right;">Actions</th>
<?php endif; ?>
        </tr>
      </thead>
      <tbody>
<?php foreach ($galleryItems as $gi) : ?>
        <tr>
          <td><?= (int) $gi['sort_order'] ?></td>
          <td><img src="<?= asset((string) $gi['file_path']) ?>" alt="" style="width: 48px; height: 34px; object-fit: cover; border-radius: 6px;"></td>
          <td style="font-weight: 500;"><?= e($gi['caption']) ?></td>
          <td><span class="badge-pill <?= (int) $gi['is_active'] === 1 ? 'badge-pill--dark' : 'badge-pill--muted' ?>"><?= (int) $gi['is_active'] === 1 ? 'Visible' : 'Hidden' ?></span></td>
<?php if ($canEdit) : ?>
          <td style="text-align: right; white-space: nowrap;">
            <a href="<?= base_url('admin/content/home?edit_gallery=' . (int) $gi['id'] . '#home-gallery') ?>" class="btn-admin btn-admin--secondary btn-admin--sm">Edit</a>
            <form method="post" action="<?= base_url('admin/content/home/gallery/' . (int) $gi['id'] . '/delete') ?>" style="display: inline;" onsubmit="return confirm('Delete this gallery photo?');">
              <?= Csrf::field() ?>
              <button type="submit" class="btn-admin btn-admin--danger btn-admin--sm">Delete</button>
            </form>
          </td>
<?php endif; ?>
        </tr>
<?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
