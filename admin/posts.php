<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/auth.php';

requireLogin();

$pageTitle = 'Blog Posts';
$adminPage = 'posts';

$posts = dbFetchAll(
    'SELECT id, title, slug, category, image, published, created_at
     FROM posts
     ORDER BY created_at DESC, id DESC'
);

require __DIR__ . '/includes/admin-header.php';
?>

<div class="page-toolbar">
  <h3>All posts (<?= count($posts) ?>)</h3>
  <a href="post-edit.php" class="btn btn-primary" style="width:auto;">Add New Post</a>
</div>

<div class="panel table-wrap">
  <?php if ($posts === []): ?>
    <p class="text-muted">No blog posts yet. <a href="post-edit.php">Write your first post</a>.</p>
  <?php else: ?>
    <table class="admin-table">
      <thead>
        <tr>
          <th>Thumb</th>
          <th>Title</th>
          <th>Category</th>
          <th>Status</th>
          <th>Created</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($posts as $post): ?>
          <tr>
            <td class="thumb-cell">
              <?php if (!empty($post['image'])): ?>
                <img src="<?= e(adminAssetUrl($post['image'])) ?>" alt="">
              <?php else: ?>
                <span class="text-muted">—</span>
              <?php endif; ?>
            </td>
            <td>
              <?= e($post['title']) ?>
              <br><small class="text-muted">/<?= e($post['slug']) ?></small>
            </td>
            <td><?= e(postCategoryLabel($post['category'])) ?></td>
            <td>
              <?php if ((int) $post['published'] === 1): ?>
                <span class="badge badge-yes">Published</span>
              <?php else: ?>
                <span class="badge badge-no">Draft</span>
              <?php endif; ?>
            </td>
            <td><?= e(formatAdminDate($post['created_at'])) ?></td>
            <td>
              <div class="actions-inline">
                <a href="post-edit.php?id=<?= (int) $post['id'] ?>" class="btn-link">Edit</a>
                <form class="inline-delete-form" method="post" action="post-delete.php"
                      onsubmit="return confirm('Delete this blog post permanently?');">
                  <?= csrfField() ?>
                  <input type="hidden" name="id" value="<?= (int) $post['id'] ?>">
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
