<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/auth.php';

requireLogin();

$pageTitle = 'View Message';
$adminPage = 'messages';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id <= 0) {
    setFlash('Invalid message.', 'error');
    redirect(adminUrl('messages.php'));
}

$message = dbFetchOne('SELECT * FROM messages WHERE id = :id LIMIT 1', ['id' => $id]);

if ($message === null) {
    setFlash('Message not found.', 'error');
    redirect(adminUrl('messages.php'));
}

if ((int) $message['is_read'] === 0) {
    dbExecute('UPDATE messages SET is_read = 1 WHERE id = :id', ['id' => $id]);
    $message['is_read'] = 1;
}

require __DIR__ . '/includes/admin-header.php';
?>

<div class="page-toolbar">
  <h3>Message from <?= e($message['name']) ?></h3>
  <a href="messages.php" class="btn btn-outline btn-sm">← Back to inbox</a>
</div>

<div class="panel">
  <ul class="message-meta">
    <li><strong>From:</strong> <?= e($message['name']) ?></li>
    <li><strong>Email:</strong> <a href="mailto:<?= e($message['email']) ?>"><?= e($message['email']) ?></a></li>
    <li><strong>Received:</strong> <?= e(formatAdminDateTime($message['created_at'])) ?></li>
    <li><strong>Status:</strong> Read</li>
  </ul>

  <h4 style="margin:0 0 0.75rem;">Message</h4>
  <p class="message-view-body"><?= e($message['body']) ?></p>

  <div class="form-actions">
    <a href="mailto:<?= e($message['email']) ?>?subject=<?= rawurlencode('Re: Your message to Syeda Atiqa Kanwal') ?>" class="btn btn-primary" style="width:auto;">Reply via email</a>
    <form method="post" action="message-delete.php" class="inline-delete-form"
          onsubmit="return confirm('Delete this message permanently?');">
      <?= csrfField() ?>
      <input type="hidden" name="id" value="<?= (int) $message['id'] ?>">
      <button type="submit" class="btn btn-danger btn-sm">Delete</button>
    </form>
    <a href="messages.php" class="btn btn-outline">Back to inbox</a>
  </div>
</div>

<?php require __DIR__ . '/includes/admin-footer.php'; ?>
