<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/auth.php';

requireLogin();

$pageTitle = 'FAQs';
$adminPage = 'faqs';

$faqs = dbFetchAll(
    'SELECT id, question, sort_order
     FROM faqs
     ORDER BY sort_order ASC, id ASC'
);

require __DIR__ . '/includes/admin-header.php';
?>

<div class="page-toolbar">
  <h3>All FAQs (<?= count($faqs) ?>)</h3>
  <a href="faq-edit.php" class="btn btn-primary" style="width:auto;">Add New FAQ</a>
</div>

<div class="panel table-wrap">
  <?php if ($faqs === []): ?>
    <p class="text-muted">No FAQs yet. <a href="faq-edit.php">Add your first FAQ</a>.</p>
  <?php else: ?>
    <table class="admin-table">
      <thead>
        <tr>
          <th>Question</th>
          <th>Sort</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($faqs as $faq): ?>
          <tr>
            <td><?= e($faq['question']) ?></td>
            <td><?= (int) $faq['sort_order'] ?></td>
            <td>
              <div class="actions-inline">
                <a href="faq-edit.php?id=<?= (int) $faq['id'] ?>" class="btn-link">Edit</a>
                <form class="inline-delete-form" method="post" action="faq-delete.php"
                      onsubmit="return confirm('Delete this FAQ permanently?');">
                  <?= csrfField() ?>
                  <input type="hidden" name="id" value="<?= (int) $faq['id'] ?>">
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
