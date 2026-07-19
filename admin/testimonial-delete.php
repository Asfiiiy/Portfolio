<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/auth.php';

requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(adminUrl('testimonials.php'));
}

if (!csrfCheck()) {
    setFlash('Invalid security token. Testimonial was not deleted.', 'error');
    redirect(adminUrl('testimonials.php'));
}

$id = (int) ($_POST['id'] ?? 0);

if ($id <= 0) {
    setFlash('Invalid testimonial.', 'error');
    redirect(adminUrl('testimonials.php'));
}

$deleted = dbExecute('DELETE FROM testimonials WHERE id = :id', ['id' => $id]);

if ($deleted === 0) {
    setFlash('Testimonial not found.', 'error');
} else {
    setFlash('Testimonial deleted successfully.');
}

redirect(adminUrl('testimonials.php'));
