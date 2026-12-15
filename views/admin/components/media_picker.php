<?php

declare(strict_types=1);

$pickerName = (string) ($pickerName ?? 'image_id');
$pickerMode = (string) ($pickerMode ?? 'id'); // 'id' or 'path'
$pickerType = (string) ($pickerType ?? 'images'); // 'images' or 'pdfs'
$pickerValue = (string) ($pickerValue ?? '');
$mediaList = $mediaList ?? [];

$selectedMedia = null;
if ($pickerValue !== '' && $pickerValue !== '0') {
    foreach ($mediaList as $m) {
        if ($pickerMode === 'path' && (string) ($m['file_path'] ?? '') === $pickerValue) {
            $selectedMedia = $m;
            break;
        }
        if ($pickerMode === 'id' && (string) ($m['id'] ?? '') === $pickerValue) {
            $selectedMedia = $m;
            break;
        }
    }
}
?>
<div class="media-picker" data-media-picker data-picker-mode="<?= e($pickerMode) ?>" data-picker-type="<?= e($pickerType) ?>" style="display: flex; align-items: center; gap: 12px; padding: 8px 10px; border: 1px solid var(--admin-border); border-radius: 10px; background: #FAFAFA; flex-wrap: wrap;">
  <input type="hidden" name="<?= e($pickerName) ?>" value="<?= e($pickerValue) ?>" data-media-picker-input>
  <div data-media-picker-preview style="display: flex; align-items: center; gap: 10px; flex: 1; min-width: 180px;">
<?php if ($selectedMedia !== null && str_starts_with((string) ($selectedMedia['mime_type'] ?? ''), 'image/')) : ?>
    <img src="<?= e(asset((string) $selectedMedia['file_path'])) ?>" alt="<?= e($selectedMedia['alt_text'] ?? '') ?>" style="width: 44px; height: 34px; object-fit: cover; border-radius: 6px; border: 1px solid var(--admin-border);">
    <span style="font-size: 12.5px; font-weight: 500; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;"><?= e($selectedMedia['original_name'] ?? $selectedMedia['filename']) ?></span>
<?php elseif ($pickerMode === 'path' && $pickerValue !== '') : ?>
    <img src="<?= e(asset($pickerValue)) ?>" alt="" style="width: 44px; height: 34px; object-fit: cover; border-radius: 6px; border: 1px solid var(--admin-border);">
    <span style="font-size: 12.5px; font-weight: 500; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;"><?= e($pickerValue) ?></span>
<?php elseif ($selectedMedia !== null) : ?>
    <span class="badge-pill badge-pill--dark">PDF</span>
    <span style="font-size: 12.5px; font-weight: 500;"><?= e($selectedMedia['original_name'] ?? $selectedMedia['filename']) ?></span>
<?php else : ?>
    <span style="font-size: 12.5px; color: var(--admin-muted);">— None selected —</span>
<?php endif; ?>
  </div>
  <div style="display: flex; gap: 6px;">
    <button type="button" class="btn-admin btn-admin--secondary btn-admin--sm" data-media-picker-open>Choose from Library</button>
    <button type="button" class="btn-admin btn-admin--secondary btn-admin--sm" data-media-picker-clear>Clear</button>
  </div>
</div>
