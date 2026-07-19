<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/auth.php';

requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(adminUrl('services.php'));
}

if (!csrfCheck()) {
    setFlash('Invalid security token. Service was not deleted.', 'error');
    redirect(adminUrl('services.php'));
}

$id = (int) ($_POST['id'] ?? 0);

if ($id <= 0) {
    setFlash('Invalid service.', 'error');
    redirect(adminUrl('services.php'));
}

$deleted = dbExecute('DELETE FROM services WHERE id = :id', ['id' => $id]);

if ($deleted === 0) {
    setFlash('Service not found.', 'error');
} else {
    setFlash('Service deleted successfully.');
}

redirect(adminUrl('services.php'));
