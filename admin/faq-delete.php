<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/auth.php';

requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(adminUrl('faqs.php'));
}

if (!csrfCheck()) {
    setFlash('Invalid security token. FAQ was not deleted.', 'error');
    redirect(adminUrl('faqs.php'));
}

$id = (int) (isset($_POST['id']) ? $_POST['id'] : 0);

if ($id <= 0) {
    setFlash('Invalid FAQ.', 'error');
    redirect(adminUrl('faqs.php'));
}

$deleted = dbExecute('DELETE FROM faqs WHERE id = :id', ['id' => $id]);

if ($deleted === 0) {
    setFlash('FAQ not found.', 'error');
} else {
    setFlash('FAQ deleted successfully.');
}

redirect(adminUrl('faqs.php'));
