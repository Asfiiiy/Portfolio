<?php
/**
 * Shared admin layout header (sidebar + topbar).
 *
 * Expects: $pageTitle (string), $adminPage (string slug for active nav)
 */

declare(strict_types=1);

if (!isset($pageTitle)) {
    $pageTitle = 'Dashboard';
}
if (!isset($adminPage)) {
    $adminPage = '';
}

$navItems = [
    'dashboard'    => ['label' => 'Dashboard',       'url' => 'dashboard.php'],
    'projects'     => ['label' => 'Projects',          'url' => 'projects.php'],
    'posts'        => ['label' => 'Blog Posts',        'url' => 'posts.php'],
    'services'     => ['label' => 'Services',          'url' => 'services.php'],
    'testimonials' => ['label' => 'Testimonials',      'url' => 'testimonials.php'],
    'faqs'         => ['label' => 'FAQs',              'url' => 'faqs.php'],
    'enrollments'  => ['label' => 'Enrollments',       'url' => 'enrollments.php'],
    'messages'     => ['label' => 'Messages',          'url' => 'messages.php'],
    'settings'     => ['label' => 'Site Settings',     'url' => 'settings.php'],
    'password'     => ['label' => 'Change Password',   'url' => 'change-password.php'],
];

$username = adminUsername() ?? 'Admin';
$unreadMessageCount = getUnreadMessageCount();

$flash = getFlash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle) ?> — Atiqa Admin</title>
  <link rel="stylesheet" href="assets/admin.css">
</head>
<body class="admin-body">
<div class="admin-shell">
  <aside class="admin-sidebar">
    <div class="admin-sidebar-brand">
      <span>Atiqa</span> Admin
    </div>
    <ul class="admin-nav">
      <?php foreach ($navItems as $slug => $item): ?>
        <li>
          <a href="<?= e($item['url']) ?>" class="<?= $adminPage === $slug ? 'active' : '' ?>">
            <?= e($item['label']) ?>
            <?php if ($slug === 'messages' && $unreadMessageCount > 0): ?>
              <span class="nav-badge"><?= (int) $unreadMessageCount ?></span>
            <?php endif; ?>
          </a>
        </li>
      <?php endforeach; ?>
    </ul>
    <div class="admin-sidebar-footer">
      Portfolio CMS
    </div>
  </aside>
  <div class="admin-main">
    <header class="admin-topbar">
      <h2><?= e($pageTitle) ?></h2>
      <div class="admin-topbar-actions">
        <span class="admin-topbar-user">Signed in as <?= e($username) ?></span>
        <a href="logout.php" class="btn btn-outline btn-sm">Logout</a>
      </div>
    </header>
    <main class="admin-content">
      <?php if ($flash !== null && $flash['message'] !== ''): ?>
        <div class="alert alert-<?= $flash['type'] === 'error' ? 'danger' : 'success' ?>" role="alert">
          <?= e($flash['message']) ?>
        </div>
      <?php endif; ?>
