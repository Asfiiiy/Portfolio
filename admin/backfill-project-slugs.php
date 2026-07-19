<?php

declare(strict_types=1);

/**
 * One-time helper: assign unique slugs to projects where slug IS NULL.
 * Run once while logged in as admin, then you can delete or ignore this file.
 */

require_once dirname(__DIR__) . '/includes/auth.php';

requireLogin();

$pageTitle = 'Backfill Project Slugs';
$adminPage = 'projects';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrfCheck()) {
        setFlash('Invalid security token.', 'error');
        redirect(adminUrl('backfill-project-slugs.php'));
    }

    $updated = 0;
    $skipped = 0;

    $rows = dbFetchAll(
        'SELECT id, title, slug FROM projects WHERE slug IS NULL OR slug = \'\' ORDER BY id ASC'
    );

    foreach ($rows as $row) {
        $title = trim((string) $row['title']);
        if ($title === '') {
            $skipped++;
            continue;
        }

        $slug = uniqueProjectSlug($title, (int) $row['id']);
        dbExecute(
            'UPDATE projects SET slug = :slug WHERE id = :id',
            ['slug' => $slug, 'id' => (int) $row['id']]
        );
        $updated++;
    }

    setFlash('Backfill complete: ' . $updated . ' slug(s) assigned' . ($skipped > 0 ? ', ' . $skipped . ' skipped (empty title).' : '.'), 'success');
    redirect(adminUrl('backfill-project-slugs.php'));
}

$pending = dbFetchAll(
    'SELECT id, title FROM projects WHERE slug IS NULL OR slug = \'\' ORDER BY id ASC'
);

require __DIR__ . '/includes/admin-header.php';
?>

<div class="page-toolbar">
  <h3>Backfill project slugs</h3>
  <a href="projects.php" class="btn btn-outline btn-sm">← Back to projects</a>
</div>

<div class="panel">
  <p>Generates a unique URL slug from each project&rsquo;s title for rows where <code>slug</code> is empty. Safe to run more than once — only empty slugs are updated.</p>

  <?php if ($pending === []): ?>
    <p class="text-muted">All projects already have a slug. Nothing to do.</p>
  <?php else: ?>
    <p><strong><?= count($pending) ?></strong> project(s) need a slug:</p>
    <ul>
      <?php foreach ($pending as $row): ?>
        <li><?= e($row['title']) ?> <span class="text-muted">(ID <?= (int) $row['id'] ?>)</span></li>
      <?php endforeach; ?>
    </ul>
    <form method="post" action="backfill-project-slugs.php" onsubmit="return confirm('Assign slugs to all projects listed above?');">
      <?= csrfField() ?>
      <button type="submit" class="btn btn-primary" style="width:auto;">Run backfill now</button>
    </form>
  <?php endif; ?>
</div>

<?php require __DIR__ . '/includes/admin-footer.php'; ?>
