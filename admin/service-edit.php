<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/auth.php';

requireLogin();

$pageTitle = 'Add Service';
$adminPage = 'services';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$service = null;
$errors = [];

if ($id > 0) {
    $service = dbFetchOne('SELECT * FROM services WHERE id = :id LIMIT 1', ['id' => $id]);
    if ($service === null) {
        setFlash('Service not found.', 'error');
        redirect(adminUrl('services.php'));
    }
    $pageTitle = 'Edit Service';
}

$icons = serviceIconOptions();

$form = [
    'title'       => $service['title'] ?? '',
    'description' => $service['description'] ?? '',
    'icon'        => $service['icon'] ?? 'monitor',
    'sort_order'  => isset($service['sort_order']) ? (int) $service['sort_order'] : 0,
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrfCheck()) {
        $errors[] = 'Invalid security token. Please try again.';
    } else {
        $form['title'] = trim($_POST['title'] ?? '');
        $form['description'] = trim($_POST['description'] ?? '');
        $form['icon'] = trim($_POST['icon'] ?? '');
        $form['sort_order'] = (int) ($_POST['sort_order'] ?? 0);

        if ($form['title'] === '') {
            $errors[] = 'Title is required.';
        }

        if (!array_key_exists($form['icon'], $icons)) {
            $errors[] = 'Please select a valid icon.';
        }

        if ($errors === []) {
            if ($id > 0) {
                dbExecute(
                    'UPDATE services SET title = :title, description = :description, icon = :icon, sort_order = :sort_order WHERE id = :id',
                    [
                        'title'       => $form['title'],
                        'description' => $form['description'],
                        'icon'        => $form['icon'],
                        'sort_order'  => $form['sort_order'],
                        'id'          => $id,
                    ]
                );
                setFlash('Service updated successfully.');
            } else {
                dbExecute(
                    'INSERT INTO services (title, description, icon, sort_order) VALUES (:title, :description, :icon, :sort_order)',
                    [
                        'title'       => $form['title'],
                        'description' => $form['description'],
                        'icon'        => $form['icon'],
                        'sort_order'  => $form['sort_order'],
                    ]
                );
                setFlash('Service created successfully.');
            }

            redirect(adminUrl('services.php'));
        }
    }
}

require __DIR__ . '/includes/admin-header.php';
?>

<div class="page-toolbar">
  <h3><?= $id > 0 ? 'Edit service' : 'New service' ?></h3>
  <a href="services.php" class="btn btn-outline btn-sm">← Back to list</a>
</div>

<?php if ($errors !== []): ?>
  <div class="alert alert-danger" role="alert">
    <ul style="margin:0;padding-left:1.25rem;">
      <?php foreach ($errors as $err): ?>
        <li><?= e($err) ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?>

<div class="panel">
  <form method="post" action="service-edit.php<?= $id > 0 ? '?id=' . $id : '' ?>" novalidate>
    <?= csrfField() ?>

    <div class="form-group">
      <label for="title">Title *</label>
      <input type="text" class="form-control" id="title" name="title" required value="<?= e($form['title']) ?>">
    </div>

    <div class="form-group">
      <label for="description">Description</label>
      <textarea class="form-control" id="description" name="description"><?= e($form['description']) ?></textarea>
    </div>

    <div class="form-group">
      <label for="icon">Icon *</label>
      <select class="form-control" id="icon" name="icon" required>
        <?php foreach ($icons as $value => $label): ?>
          <option value="<?= e($value) ?>" <?= $form['icon'] === $value ? 'selected' : '' ?>><?= e($label) ?></option>
        <?php endforeach; ?>
      </select>
      <p class="form-hint">Matches SVG icons on the public site (robot, database, workflow, layers, chart, search, monitor, notes, laptop).</p>
    </div>

    <div class="form-group">
      <label for="sort_order">Sort order</label>
      <input type="number" class="form-control" id="sort_order" name="sort_order" value="<?= (int) $form['sort_order'] ?>">
      <p class="form-hint">Lower numbers appear first.</p>
    </div>

    <div class="form-actions">
      <button type="submit" class="btn btn-primary" style="width:auto;">
        <?= $id > 0 ? 'Save changes' : 'Create service' ?>
      </button>
      <a href="services.php" class="btn btn-outline">Cancel</a>
    </div>
  </form>
</div>

<?php require __DIR__ . '/includes/admin-footer.php'; ?>
