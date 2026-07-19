<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/auth.php';

requireLogin();

$pageTitle = 'Services';
$adminPage = 'services';

$services = dbFetchAll(
    'SELECT id, title, icon, sort_order
     FROM services
     ORDER BY sort_order ASC, id ASC'
);

require __DIR__ . '/includes/admin-header.php';
?>

<div class="page-toolbar">
  <h3>All services (<?= count($services) ?>)</h3>
  <a href="service-edit.php" class="btn btn-primary" style="width:auto;">Add New Service</a>
</div>

<div class="panel table-wrap">
  <?php if ($services === []): ?>
    <p class="text-muted">No services yet. <a href="service-edit.php">Add your first service</a>.</p>
  <?php else: ?>
    <table class="admin-table">
      <thead>
        <tr>
          <th>Title</th>
          <th>Icon</th>
          <th>Sort</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($services as $service): ?>
          <tr>
            <td><?= e($service['title']) ?></td>
            <td><?= e(serviceIconLabel($service['icon'])) ?> <span class="text-muted">(<?= e($service['icon']) ?>)</span></td>
            <td><?= (int) $service['sort_order'] ?></td>
            <td>
              <div class="actions-inline">
                <a href="service-edit.php?id=<?= (int) $service['id'] ?>" class="btn-link">Edit</a>
                <form class="inline-delete-form" method="post" action="service-delete.php"
                      onsubmit="return confirm('Delete this service permanently?');">
                  <?= csrfField() ?>
                  <input type="hidden" name="id" value="<?= (int) $service['id'] ?>">
                  <button type="submit" class="btn-link btn-link-danger">Delete</button>
                </form>
              </div>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</div>

<?php require __DIR__ . '/includes/admin-footer.php'; ?>
