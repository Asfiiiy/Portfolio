<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/auth.php';

requireLogin();

$pageTitle = 'Projects';
$adminPage = 'projects';

$projects = dbFetchAll(
    'SELECT id, title, slug, category, image, featured, is_for_sale, price, sort_order
     FROM projects
     ORDER BY sort_order ASC, id ASC'
);

require __DIR__ . '/includes/admin-header.php';
?>

<div class="page-toolbar">
  <h3>All projects (<?= count($projects) ?>)</h3>
  <a href="project-edit.php" class="btn btn-primary" style="width:auto;">Add New Project</a>
</div>

<div class="panel table-wrap">
  <?php if ($projects === []): ?>
    <p class="text-muted">No projects yet. <a href="project-edit.php">Add your first project</a>.</p>
  <?php else: ?>
    <table class="admin-table">
      <thead>
        <tr>
          <th>Thumb</th>
          <th>Title</th>
          <th>Category</th>
          <th>Featured</th>
          <th>Sort</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($projects as $project): ?>
          <tr>
            <td class="thumb-cell">
              <?php if (!empty($project['image'])): ?>
                <img src="<?= e(adminAssetUrl($project['image'])) ?>" alt="">
              <?php else: ?>
                <span class="text-muted">—</span>
              <?php endif; ?>
            </td>
            <td>
              <?= e($project['title']) ?>
              <?php if (!empty($project['slug'])): ?>
                <br><span class="text-muted" style="font-size:0.85rem;"><code><?= e((string) $project['slug']) ?></code></span>
              <?php endif; ?>
              <?php if (projectIsForSale($project)): ?>
                <span class="badge badge-sale">For Sale</span>
                <?php if (!empty($project['price'])): ?>
                  <span class="text-muted"> — <?= e((string) $project['price']) ?></span>
                <?php endif; ?>
              <?php endif; ?>
            </td>
            <td><?= e(projectCategoryLabel($project['category'])) ?></td>
            <td>
              <?php if ((int) $project['featured'] === 1): ?>
                <span class="badge badge-yes">Yes</span>
              <?php else: ?>
                <span class="badge badge-no">No</span>
              <?php endif; ?>
            </td>
            <td><?= (int) $project['sort_order'] ?></td>
            <td>
              <div class="actions-inline">
                <a href="project-edit.php?id=<?= (int) $project['id'] ?>" class="btn-link">Edit</a>
                <form class="inline-delete-form" method="post" action="project-delete.php"
                      onsubmit="return confirm('Delete this project permanently?');">
                  <?= csrfField() ?>
                  <input type="hidden" name="id" value="<?= (int) $project['id'] ?>">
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
