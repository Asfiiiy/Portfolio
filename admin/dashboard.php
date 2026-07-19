<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/auth.php';

requireLogin();

$pageTitle = 'Dashboard';
$adminPage = 'dashboard';

/**
 * @return int
 */
function countTable(string $table, string $where = '1=1'): int
{
    $allowed = ['projects', 'posts', 'testimonials', 'services', 'messages'];
    if (!in_array($table, $allowed, true)) {
        return 0;
    }

    $row = dbFetchOne("SELECT COUNT(*) AS cnt FROM `{$table}` WHERE {$where}");
    return $row ? (int) $row['cnt'] : 0;
}

$stats = [
    ['label' => 'Projects', 'value' => countTable('projects'), 'accent' => 'accent-coral'],
    ['label' => 'Blog Posts', 'value' => countTable('posts'), 'accent' => ''],
    ['label' => 'Testimonials', 'value' => countTable('testimonials'), 'accent' => 'accent-teal'],
    ['label' => 'Services', 'value' => countTable('services'), 'accent' => ''],
    ['label' => 'Unread Messages', 'value' => getUnreadMessageCount(), 'accent' => 'accent-coral'],
];

require __DIR__ . '/includes/admin-header.php';
?>

<p class="text-muted" style="margin-top:0;">
  Welcome back, <?= e(adminUsername() ?? 'Admin') ?>. Here is an overview of your site content.
</p>

<div class="stat-grid">
  <?php foreach ($stats as $stat): ?>
    <div class="stat-card <?= e($stat['accent']) ?>">
      <div class="stat-value"><?= (int) $stat['value'] ?></div>
      <div class="stat-label"><?= e($stat['label']) ?></div>
    </div>
  <?php endforeach; ?>
</div>

<div class="panel">
  <h3>Quick notes</h3>
  <p class="text-muted" style="margin:0;">
    Use the sidebar to manage projects, blog posts, services, testimonials, and messages.
    Site settings and password change will be available in the next steps.
    Expected seed counts: <strong>12</strong> projects, <strong>4</strong> posts,
    <strong>5</strong> testimonials, <strong>3</strong> services.
    Unread messages: <strong><?= getUnreadMessageCount() ?></strong>
    (seed sample is marked read).
    <?php if (getUnreadMessageCount() > 0): ?>
      <a href="messages.php">View inbox</a>
    <?php endif; ?>
  </p>
</div>

<?php require __DIR__ . '/includes/admin-footer.php'; ?>
