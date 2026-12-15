<?php

declare(strict_types=1);

use App\Core\Auth;
use App\Core\Csrf;

$canEdit = Auth::hasPermission('content.edit');
?>
<div class="page-head">
  <div>
    <h1 class="page-head__title">Page Builder</h1>
    <p class="page-head__sub">Create custom pages without code using structured sections, SEO fields, and menu placement.</p>
  </div>
</div>

<?php if ($canEdit) : ?>
<div class="admin-card">
  <h2 class="admin-card__title">Create New Page</h2>
  <form method="post" action="<?= base_url('admin/content/builder/create') ?>" class="form-stack">
    <?= Csrf::field() ?>

    <div class="form-grid-2">
      <div class="field">
        <label for="title" class="field__label">Page Title</label>
        <input type="text" id="title" name="title" class="field__input" required placeholder="e.g. Scholarships &amp; Awards">
      </div>
      <div class="field">
        <label for="slug" class="field__label">URL Slug (reserved slugs like admin/login are blocked)</label>
        <input type="text" id="slug" name="slug" class="field__input" placeholder="e.g. scholarships (auto-generated if blank)">
      </div>
      <div class="field">
        <label for="eyebrow" class="field__label">Banner Eyebrow</label>
        <input type="text" id="eyebrow" name="eyebrow" class="field__input" placeholder="e.g. STUDENT SUPPORT">
      </div>
      <div class="field">
        <label for="menu_placement" class="field__label">Add to Navigation Menu (optional)</label>
        <select id="menu_placement" name="menu_placement" class="field__select">
          <option value="none">— Do not add to menu —</option>
          <option value="header">Header Top-Level Link</option>
<?php foreach ($headerParents as $p) : ?>
          <option value="parent:<?= (int) $p['id'] ?>">Header Dropdown: <?= e($p['label']) ?></option>
<?php endforeach; ?>
          <option value="footer">Footer Quick Links</option>
        </select>
      </div>
      <div class="field" style="grid-column: 1 / -1;">
        <label for="banner_description" class="field__label">Banner Description (optional)</label>
        <input type="text" id="banner_description" name="banner_description" class="field__input" placeholder="Short subtitle shown in the page banner">
      </div>
    </div>

    <div>
      <button type="submit" class="btn-admin btn-admin--primary">Create Page &amp; Add Sections</button>
    </div>
  </form>
</div>
<?php endif; ?>

<div class="admin-card">
  <h2 class="admin-card__title">Custom Pages</h2>
<?php if (empty($pages)) : ?>
  <div class="empty-state">
    <div class="empty-state__title">No custom pages yet</div>
    <div>Create your first custom page above and add structured sections without writing code.</div>
  </div>
<?php else : ?>
  <div class="table-wrap">
    <table class="admin-table">
      <thead>
        <tr>
          <th>Title</th>
          <th>Slug</th>
          <th>Sections</th>
          <th>Status</th>
          <th style="text-align: right;">Actions</th>
        </tr>
      </thead>
      <tbody>
<?php foreach ($pages as $p) : ?>
        <tr>
          <td style="font-weight: 500;"><?= e($p['title']) ?></td>
          <td><code>/<?= e($p['slug']) ?></code></td>
          <td><?= (int) ($p['section_count'] ?? 0) ?></td>
          <td>
            <span class="badge-pill <?= $p['status'] === 'published' ? 'badge-pill--dark' : 'badge-pill--muted' ?>">
              <?= e(ucfirst((string) $p['status'])) ?>
            </span>
          </td>
          <td style="text-align: right; white-space: nowrap;">
            <a href="<?= base_url(e($p['slug']) . '?preview=1') ?>" target="_blank" rel="noopener noreferrer" class="btn-admin btn-admin--secondary btn-admin--sm">Preview</a>
            <a href="<?= base_url('admin/content/builder/' . (int) $p['id']) ?>" class="btn-admin btn-admin--primary btn-admin--sm">Edit</a>
<?php if ($canEdit) : ?>
            <form method="post" action="<?= base_url('admin/content/builder/' . (int) $p['id'] . '/duplicate') ?>" style="display: inline;">
              <?= Csrf::field() ?>
              <button type="submit" class="btn-admin btn-admin--secondary btn-admin--sm">Duplicate</button>
            </form>
            <form method="post" action="<?= base_url('admin/content/builder/' . (int) $p['id'] . '/delete') ?>" style="display: inline;" onsubmit="return confirm('Delete this custom page and all its sections?');">
              <?= Csrf::field() ?>
              <button type="submit" class="btn-admin btn-admin--danger btn-admin--sm">Delete</button>
            </form>
<?php endif; ?>
          </td>
        </tr>
<?php endforeach; ?>
      </tbody>
    </table>
  </div>
<?php endif; ?>
</div>
