<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/auth.php';

requireLogin();

$pageTitle = 'Enrollments';
$adminPage = 'enrollments';

$enrollments = [];
$tablesReady = false;

try {
    db()->query('SELECT 1 FROM enrollments LIMIT 1');
    $tablesReady = true;
    $enrollments = dbFetchAll(
        'SELECT e.id, e.name, e.email, e.message, e.created_at,
                li.title AS item_title, li.item_type, li.access_url
         FROM enrollments e
         INNER JOIN learning_items li ON li.id = e.learning_item_id
         ORDER BY e.created_at DESC, e.id DESC'
    );
} catch (Throwable $e) {
    $tablesReady = false;
}

require __DIR__ . '/includes/admin-header.php';
?>

<div class="page-toolbar">
  <h3>Student enrollments (<?= count($enrollments) ?>)</h3>
  <span class="text-muted">Submitted from the public Courses &amp; E-books page.</span>
</div>

<div class="panel table-wrap">
  <?php if (!$tablesReady): ?>
    <p class="text-muted">Learning tables are not installed yet. Run <code>sql/courses_ebooks.sql</code> on the database.</p>
  <?php elseif ($enrollments === []): ?>
    <p class="text-muted">No enrollments yet. They will appear here when students use the Learn page.</p>
  <?php else: ?>
    <table class="admin-table">
      <thead>
        <tr>
          <th>Student</th>
          <th>Email</th>
          <th>Item</th>
          <th>Type</th>
          <th>Note</th>
          <th>Enrolled</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($enrollments as $row): ?>
          <?php $typeLabel = (($row['item_type'] ?? '') === 'ebook') ? 'E-book' : 'Course'; ?>
          <tr>
            <td><?= e((string) $row['name']) ?></td>
            <td><a href="mailto:<?= e((string) $row['email']) ?>"><?= e((string) $row['email']) ?></a></td>
            <td><?= e((string) $row['item_title']) ?></td>
            <td><?= e($typeLabel) ?></td>
            <td><?= e(textPreview((string) ($row['message'] ?? ''), 60)) ?></td>
            <td><?= e(formatAdminDateTime($row['created_at'] ?? null)) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</div>

<?php require __DIR__ . '/includes/admin-footer.php'; ?>
