<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/auth.php';

requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(adminUrl('posts.php'));
}

if (!csrfCheck()) {
    setFlash('Invalid security token. Post was not deleted.', 'error');
    redirect(adminUrl('posts.php'));
}

$id = (int) ($_POST['id'] ?? 0);

if ($id <= 0) {
    setFlash('Invalid post.', 'error');
    redirect(adminUrl('posts.php'));
}

$post = dbFetchOne('SELECT id, image FROM posts WHERE id = :id LIMIT 1', ['id' => $id]);

if ($post === null) {
    setFlash('Post not found.', 'error');
    redirect(adminUrl('posts.php'));
}

deleteProjectImageFile($post['image'] ?? '');

dbExecute('DELETE FROM posts WHERE id = :id', ['id' => $id]);

setFlash('Post deleted successfully.');
redirect(adminUrl('posts.php'));
