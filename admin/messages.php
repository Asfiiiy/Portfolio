<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/auth.php';

requireLogin();

$pageTitle = 'Messages';
$adminPage = 'messages';

$messages = dbFetchAll(
    'SELECT id, name, email, body, is_read, created_at
     FROM messages
     ORDER BY created_at DESC, id DESC'
);

require __DIR__ . '/includes/admin-header.php';
?>

<div class="page-toolbar">
  <h3>Inbox (<?= count($messages) ?>)</h3>
  <span class="text-muted">Messages are submitted from the public contact form.</span>
</div>

<div class="panel table-wrap">
  <?php if ($messages === []): ?>
    <p class="text-muted">No messages yet. They will appear here when visitors use the contact form.</p>
  <?php else: ?>
    <table class="admin-table">
      <thead>
        <tr>
          <th>Status</th>
          <th>Name</th>
          <th>Email</th>
          <th>Preview</th>
          <th>Received</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($messages as $message): ?>
          <?php $isUnread = (int) $message['is_read'] === 0; ?>
          <tr class="<?= $isUnread ? 'row-unread' : '' ?>">
            <td>
              <?php if ($isUnread): ?>
                <span class="status-dot unread" title="Unread"></span><span class="text-muted">Unread</span>
              <?php else: ?>
                <span class="status-dot read" title="Read"></span><span class="text-muted">Read</span>
              <?php endif; ?>
            </td>
            <td><?= e($message['name']) ?></td>
            <td><a href="mailto:<?= e($message['email']) ?>"><?= e($message['email']) ?></a></td>
            <td><?= e(textPreview($message['body'], 70)) ?></td>
            <td><?= e(formatAdminDateTime($message['created_at'])) ?></td>
            <td>
              <div class="actions-inline">
                <a href="message-view.php?id=<?= (int) $message['id'] ?>" class="btn-link">View</a>
                <form class="inline-delete-form" method="post" action="message-delete.php"
                      onsubmit="return confirm('Delete this message permanently?');">
                  <?= csrfField() ?>
                  <input type="hidden" name="id" value="<?= (int) $message['id'] ?>">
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
