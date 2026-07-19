<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/auth.php';

requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(adminUrl('messages.php'));
}

if (!csrfCheck()) {
    setFlash('Invalid security token. Message was not deleted.', 'error');
    redirect(adminUrl('messages.php'));
}

$id = (int) ($_POST['id'] ?? 0);

if ($id <= 0) {
    setFlash('Invalid message.', 'error');
    redirect(adminUrl('messages.php'));
}

$deleted = dbExecute('DELETE FROM messages WHERE id = :id', ['id' => $id]);

if ($deleted === 0) {
    setFlash('Message not found.', 'error');
} else {
    setFlash('Message deleted successfully.');
}

redirect(adminUrl('messages.php'));
