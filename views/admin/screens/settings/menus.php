<?php

declare(strict_types=1);

use App\Core\Csrf;

$editing = $editItem !== null;
?>
<div class="page-head">
  <div>
    <h1 class="page-head__title">Menus &amp; Navigation</h1>
    <p class="page-head__sub">Manage header navigation items (including dropdown sub-items) and footer quick links.</p>
  </div>
<?php if ($editing) : ?>
  <a href="<?= base_url('admin/settings/menus') ?>" class="btn-admin btn-admin--secondary">Cancel Edit</a>
<?php endif; ?>
</div>

<div class="admin-card">
  <h2 class="admin-card__title"><?= $editing ? 'Edit Menu Item' : 'Add Menu Item' ?></h2>
  <form method="post" action="<?= base_url('admin/settings/menus/save') ?>" class="form-stack">
    <?= Csrf::field() ?>
<?php if ($editing) : ?>
    <input type="hidden" name="id" value="<?= (int) $editItem['id'] ?>">
<?php endif; ?>

    <div class="form-grid-2">
      <div class="field">
        <label for="location" class="field__label">Menu Location</label>
        <select id="location" name="location" class="field__select" required>
          <option value="header" <?= ($editing && $editItem['location'] === 'header') ? 'selected' : '' ?>>Header Navigation</option>
          <option value="footer" <?= ($editing && $editItem['location'] === 'footer') ? 'selected' : '' ?>>Footer Quick Links</option>
        </select>
      </div>

      <div class="field">
        <label for="parent_id" class="field__label">Dropdown Parent (Header only)</label>
        <select id="parent_id" name="parent_id" class="field__select">
          <option value="">— Top-level item —</option>
<?php foreach ($headerParents as $p) : ?>
<?php if ($editing && (int) $p['id'] === (int) $editItem['id']) continue; ?>
          <option value="<?= (int) $p['id'] ?>" <?= ($editing && (int) ($editItem['parent_id'] ?? 0) === (int) $p['id']) ? 'selected' : '' ?>>
            <?= e($p['label']) ?>
          </option>
<?php endforeach; ?>
        </select>
      </div>

      <div class="field">
        <label for="label" class="field__label">Label</label>
        <input type="text" id="label" name="label" class="field__input" required value="<?= e($editItem['label'] ?? '') ?>" placeholder="e.g. Admissions">
      </div>

      <div class="field">
        <label for="url" class="field__label">URL (use # for dropdown-only toggle)</label>
        <input type="text" id="url" name="url" class="field__input" required value="<?= e($editItem['url'] ?? '') ?>" placeholder="e.g. /academics">
      </div>

      <div class="field">
        <label for="sort_order" class="field__label">Sort Order</label>
        <input type="number" id="sort_order" name="sort_order" class="field__input" value="<?= e($editItem['sort_order'] ?? '1') ?>">
      </div>

      <div class="field">
        <label for="target" class="field__label">Target</label>
        <select id="target" name="target" class="field__select">
          <option value="_self" <?= (!$editing || $editItem['target'] === '_self') ? 'selected' : '' ?>>Same Tab (_self)</option>
          <option value="_blank" <?= ($editing && $editItem['target'] === '_blank') ? 'selected' : '' ?>>New Tab (_blank)</option>
        </select>
      </div>
    </div>

    <label style="display: inline-flex; align-items: center; gap: 8px; font-size: 13.5px; cursor: pointer;">
      <input type="checkbox" name="is_active" value="1" <?= (!$editing || (int) $editItem['is_active'] === 1) ? 'checked' : '' ?>>
      <span>Visible on public website</span>
    </label>

    <div>
      <button type="submit" class="btn-admin btn-admin--primary"><?= $editing ? 'Update Menu Item' : 'Add Menu Item' ?></button>
    </div>
  </form>
</div>

<div class="admin-grid-2">
  <div class="admin-card">
    <h2 class="admin-card__title">Header Navigation</h2>
    <div class="table-wrap">
      <table class="admin-table">
        <thead>
          <tr>
            <th>Label</th>
            <th>URL</th>
            <th>Order</th>
            <th style="text-align: right;">Actions</th>
          </tr>
        </thead>
        <tbody>
<?php foreach ($headerItems as $item) : ?>
          <tr>
            <td>
<?php if (!empty($item['parent_id'])) : ?>
              <span style="color: var(--admin-muted); padding-left: 14px;">&lfloor;</span>
<?php endif; ?>
              <span style="font-weight: <?= empty($item['parent_id']) ? '500' : '400' ?>;"><?= e($item['label']) ?></span>
<?php if ((int) $item['is_active'] === 0) : ?>
              <span class="badge-pill badge-pill--muted">Hidden</span>
<?php endif; ?>
            </td>
            <td><code><?= e($item['url']) ?></code></td>
            <td><?= (int) $item['sort_order'] ?></td>
            <td style="text-align: right; white-space: nowrap;">
              <a href="<?= base_url('admin/settings/menus?edit=' . (int) $item['id']) ?>" class="btn-admin btn-admin--secondary btn-admin--sm">Edit</a>
              <form method="post" action="<?= base_url('admin/settings/menus/' . (int) $item['id'] . '/delete') ?>" style="display: inline;" onsubmit="return confirm('Delete this menu item?');">
                <?= Csrf::field() ?>
                <button type="submit" class="btn-admin btn-admin--danger btn-admin--sm">Delete</button>
              </form>
            </td>
          </tr>
<?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

  <div class="admin-card">
    <h2 class="admin-card__title">Footer Quick Links</h2>
    <div class="table-wrap">
      <table class="admin-table">
        <thead>
          <tr>
            <th>Label</th>
            <th>URL</th>
            <th>Order</th>
            <th style="text-align: right;">Actions</th>
          </tr>
        </thead>
        <tbody>
<?php foreach ($footerItems as $item) : ?>
          <tr>
            <td style="font-weight: 500;">
              <?= e($item['label']) ?>
<?php if ((int) $item['is_active'] === 0) : ?>
              <span class="badge-pill badge-pill--muted">Hidden</span>
<?php endif; ?>
            </td>
            <td><code><?= e($item['url']) ?></code></td>
            <td><?= (int) $item['sort_order'] ?></td>
            <td style="text-align: right; white-space: nowrap;">
              <a href="<?= base_url('admin/settings/menus?edit=' . (int) $item['id']) ?>" class="btn-admin btn-admin--secondary btn-admin--sm">Edit</a>
              <form method="post" action="<?= base_url('admin/settings/menus/' . (int) $item['id'] . '/delete') ?>" style="display: inline;" onsubmit="return confirm('Delete this menu item?');">
                <?= Csrf::field() ?>
                <button type="submit" class="btn-admin btn-admin--danger btn-admin--sm">Delete</button>
              </form>
            </td>
          </tr>
<?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
