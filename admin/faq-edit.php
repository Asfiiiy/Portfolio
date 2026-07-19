<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/auth.php';

requireLogin();

$pageTitle = 'Add FAQ';
$adminPage = 'faqs';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$faq = null;
$errors = [];

if ($id > 0) {
    $faq = dbFetchOne('SELECT * FROM faqs WHERE id = :id LIMIT 1', ['id' => $id]);
    if ($faq === null) {
        setFlash('FAQ not found.', 'error');
        redirect(adminUrl('faqs.php'));
    }
    $pageTitle = 'Edit FAQ';
}

$form = [
    'question'   => isset($faq['question']) ? (string) $faq['question'] : '',
    'answer'     => isset($faq['answer']) ? (string) $faq['answer'] : '',
    'sort_order' => isset($faq['sort_order']) ? (int) $faq['sort_order'] : 0,
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrfCheck()) {
        $errors[] = 'Invalid security token. Please try again.';
    } else {
        $form['question'] = trim(isset($_POST['question']) ? (string) $_POST['question'] : '');
        $form['answer'] = trim(isset($_POST['answer']) ? (string) $_POST['answer'] : '');
        $form['sort_order'] = (int) (isset($_POST['sort_order']) ? $_POST['sort_order'] : 0);

        if ($form['question'] === '') {
            $errors[] = 'Question is required.';
        }

        if ($form['answer'] === '') {
            $errors[] = 'Answer is required.';
        }

        if (function_exists('mb_strlen') && mb_strlen($form['question']) > 255) {
            $errors[] = 'Question must be 255 characters or fewer.';
        } elseif (strlen($form['question']) > 255) {
            $errors[] = 'Question must be 255 characters or fewer.';
        }

        if ($errors === []) {
            if ($id > 0) {
                dbExecute(
                    'UPDATE faqs SET question = :question, answer = :answer, sort_order = :sort_order WHERE id = :id',
                    [
                        'question'   => $form['question'],
                        'answer'     => $form['answer'],
                        'sort_order' => $form['sort_order'],
                        'id'         => $id,
                    ]
                );
                setFlash('FAQ updated successfully.');
            } else {
                dbExecute(
                    'INSERT INTO faqs (question, answer, sort_order) VALUES (:question, :answer, :sort_order)',
                    [
                        'question'   => $form['question'],
                        'answer'     => $form['answer'],
                        'sort_order' => $form['sort_order'],
                    ]
                );
                setFlash('FAQ created successfully.');
            }

            redirect(adminUrl('faqs.php'));
        }
    }
}

require __DIR__ . '/includes/admin-header.php';
?>

<div class="page-toolbar">
  <h3><?= $id > 0 ? 'Edit FAQ' : 'New FAQ' ?></h3>
  <a href="faqs.php" class="btn btn-outline btn-sm">← Back to list</a>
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
  <form method="post" action="faq-edit.php<?= $id > 0 ? '?id=' . $id : '' ?>" novalidate>
    <?= csrfField() ?>

    <div class="form-group">
      <label for="question">Question *</label>
      <input type="text" class="form-control" id="question" name="question" required maxlength="255"
             value="<?= e($form['question']) ?>">
    </div>

    <div class="form-group">
      <label for="answer">Answer *</label>
      <textarea class="form-control" id="answer" name="answer" rows="6" required><?= e($form['answer']) ?></textarea>
    </div>

    <div class="form-group">
      <label for="sort_order">Sort order</label>
      <input type="number" class="form-control" id="sort_order" name="sort_order" value="<?= (int) $form['sort_order'] ?>">
      <p class="form-hint">Lower numbers appear first on the homepage.</p>
    </div>

    <div class="form-actions">
      <button type="submit" class="btn btn-primary" style="width:auto;">
        <?= $id > 0 ? 'Save changes' : 'Create FAQ' ?>
      </button>
      <a href="faqs.php" class="btn btn-outline">Cancel</a>
    </div>
  </form>
</div>

<?php require __DIR__ . '/includes/admin-footer.php'; ?>
