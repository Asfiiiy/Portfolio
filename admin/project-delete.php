<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/auth.php';

requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(adminUrl('projects.php'));
}

if (!csrfCheck()) {
    setFlash('Invalid security token. Project was not deleted.', 'error');
    redirect(adminUrl('projects.php'));
}

$id = (int) ($_POST['id'] ?? 0);

if ($id <= 0) {
    setFlash('Invalid project.', 'error');
    redirect(adminUrl('projects.php'));
}

$project = dbFetchOne('SELECT id, image, gallery FROM projects WHERE id = :id LIMIT 1', ['id' => $id]);

if ($project === null) {
    setFlash('Project not found.', 'error');
    redirect(adminUrl('projects.php'));
}

deleteProjectImageFile($project['image'] ?? '');
deleteProjectGalleryFiles(isset($project['gallery']) ? $project['gallery'] : null);

dbExecute('DELETE FROM projects WHERE id = :id', ['id' => $id]);

setFlash('Project deleted successfully.');
redirect(adminUrl('projects.php'));
