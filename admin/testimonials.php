<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/auth.php';

requireLogin();

$pageTitle = 'Testimonials';
$adminPage = 'testimonials';

$testimonials = dbFetchAll(
    'SELECT id, author, role, quote, sort_order
     FROM testimonials
     ORDER BY sort_order ASC, id ASC'
);

require __DIR__ . '/includes/admin-header.php';
?>

<div class="page-toolbar">
  <h3>All testimonials (<?= count($testimonials) ?>)</h3>
  <a href="testimonial-edit.php" class="btn btn-primary" style="width:auto;">Add New Testimonial</a>
</div>

<div class="panel table-wrap">
  <?php if ($testimonials === []): ?>
    <p class="text-muted">No testimonials yet. <a href="testimonial-edit.php">Add your first testimonial</a>.</p>
  <?php else: ?>
    <table class="admin-table">
      <thead>
        <tr>
          <th>Author</th>
          <th>Role</th>
          <th>Quote preview</th>
          <th>Sort</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($testimonials as $item): ?>
          <tr>
            <td><?= e($item['author']) ?></td>
            <td><?= e($item['role'] ?? '—') ?></td>
            <td class="text-muted"><?= e(textPreview($item['quote'], 80)) ?></td>
            <td><?= (int) $item['sort_order'] ?></td>
            <td>
              <div class="actions-inline">
                <a href="testimonial-edit.php?id=<?= (int) $item['id'] ?>" class="btn-link">Edit</a>
                <form class="inline-delete-form" method="post" action="testimonial-delete.php"
                      onsubmit="return confirm('Delete this testimonial permanently?');">
                  <?= csrfField() ?>
                  <input type="hidden" name="id" value="<?= (int) $item['id'] ?>">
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
