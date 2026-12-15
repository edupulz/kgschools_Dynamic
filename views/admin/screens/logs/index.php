<?php

declare(strict_types=1);
?>
<div class="page-head">
  <div>
    <h1 class="page-head__title">Audit Logs</h1>
    <p class="page-head__sub"><?= $isSuper ? 'Recent administrative actions across all schools.' : 'Recent administrative actions for your school.' ?></p>
  </div>
</div>

<div class="admin-card">
  <div class="table-wrap">
    <table class="admin-table">
      <thead>
        <tr>
          <th>Action</th>
          <th>User</th>
<?php if ($isSuper) : ?>
          <th>School</th>
<?php endif; ?>
          <th>Description</th>
          <th>IP Address</th>
          <th>Timestamp</th>
        </tr>
      </thead>
      <tbody>
<?php foreach ($logs as $log) : ?>
        <tr>
          <td><span class="badge-pill"><?= e($log['action']) ?></span></td>
          <td><?= e($log['user_name'] ?? 'System') ?></td>
<?php if ($isSuper) : ?>
          <td><?= e($log['school_name'] ?? '') ?></td>
<?php endif; ?>
          <td><?= e($log['description'] ?? '') ?></td>
          <td style="color: var(--admin-muted);"><?= e($log['ip_address'] ?? '') ?></td>
          <td style="color: var(--admin-muted);"><?= e($log['created_at']) ?></td>
        </tr>
<?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
