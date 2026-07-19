<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/auth.php';

requireLogin();

$pageTitle = 'Add Testimonial';
$adminPage = 'testimonials';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$testimonial = null;
$errors = [];

if ($id > 0) {
    $testimonial = dbFetchOne('SELECT * FROM testimonials WHERE id = :id LIMIT 1', ['id' => $id]);
    if ($testimonial === null) {
        setFlash('Testimonial not found.', 'error');
        redirect(adminUrl('testimonials.php'));
    }
    $pageTitle = 'Edit Testimonial';
}

$form = [
    'author'     => $testimonial['author'] ?? '',
    'role'       => $testimonial['role'] ?? '',
    'quote'      => $testimonial['quote'] ?? '',
    'sort_order' => isset($testimonial['sort_order']) ? (int) $testimonial['sort_order'] : 0,
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrfCheck()) {
        $errors[] = 'Invalid security token. Please try again.';
    } else {
        $form['author'] = trim($_POST['author'] ?? '');
        $form['role'] = trim($_POST['role'] ?? '');
        $form['quote'] = trim($_POST['quote'] ?? '');
        $form['sort_order'] = (int) ($_POST['sort_order'] ?? 0);
        $form['role'] = $form['role'] !== '' ? $form['role'] : null;

        if ($form['author'] === '') {
            $errors[] = 'Author name is required.';
        }

        if ($form['quote'] === '') {
            $errors[] = 'Quote is required.';
        }

        if ($errors === []) {
            if ($id > 0) {
                dbExecute(
                    'UPDATE testimonials SET author = :author, role = :role, quote = :quote, sort_order = :sort_order WHERE id = :id',
                    [
                        'author'     => $form['author'],
                        'role'       => $form['role'],
                        'quote'      => $form['quote'],
                        'sort_order' => $form['sort_order'],
                        'id'         => $id,
                    ]
                );
                setFlash('Testimonial updated successfully.');
            } else {
                dbExecute(
                    'INSERT INTO testimonials (author, role, quote, sort_order) VALUES (:author, :role, :quote, :sort_order)',
                    [
                        'author'     => $form['author'],
                        'role'       => $form['role'],
                        'quote'      => $form['quote'],
                        'sort_order' => $form['sort_order'],
                    ]
                );
                setFlash('Testimonial created successfully.');
            }

            redirect(adminUrl('testimonials.php'));
        }
    }
}

require __DIR__ . '/includes/admin-header.php';
?>

<div class="page-toolbar">
  <h3><?= $id > 0 ? 'Edit testimonial' : 'New testimonial' ?></h3>
  <a href="testimonials.php" class="btn btn-outline btn-sm">← Back to list</a>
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
  <form method="post" action="testimonial-edit.php<?= $id > 0 ? '?id=' . $id : '' ?>" novalidate>
    <?= csrfField() ?>

    <div class="form-group">
      <label for="author">Author *</label>
      <input type="text" class="form-control" id="author" name="author" required value="<?= e($form['author']) ?>">
    </div>

    <div class="form-group">
      <label for="role">Role / title</label>
      <input type="text" class="form-control" id="role" name="role"
             placeholder="e.g. Operations Manager, Retail"
             value="<?= e($form['role'] ?? '') ?>">
    </div>

    <div class="form-group">
      <label for="quote">Quote *</label>
      <textarea class="form-control textarea-sm" id="quote" name="quote" required><?= e($form['quote']) ?></textarea>
    </div>

    <div class="form-group">
      <label for="sort_order">Sort order</label>
      <input type="number" class="form-control" id="sort_order" name="sort_order" value="<?= (int) $form['sort_order'] ?>">
      <p class="form-hint">Lower numbers appear first in the testimonial slider.</p>
    </div>

    <div class="form-actions">
      <button type="submit" class="btn btn-primary" style="width:auto;">
        <?= $id > 0 ? 'Save changes' : 'Create testimonial' ?>
      </button>
      <a href="testimonials.php" class="btn btn-outline">Cancel</a>
    </div>
  </form>
</div>

<?php require __DIR__ . '/includes/admin-footer.php'; ?>
