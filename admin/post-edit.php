<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/auth.php';

requireLogin();

$pageTitle = 'Add Post';
$adminPage = 'posts';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$post = null;
$errors = [];

if ($id > 0) {
    $post = dbFetchOne('SELECT * FROM posts WHERE id = :id LIMIT 1', ['id' => $id]);
    if ($post === null) {
        setFlash('Post not found.', 'error');
        redirect(adminUrl('posts.php'));
    }
    $pageTitle = 'Edit Post';
}

$categories = postCategoryOptions();

$form = [
    'title'     => $post['title'] ?? '',
    'slug'      => $post['slug'] ?? '',
    'category'  => $post['category'] ?? 'AI',
    'excerpt'   => $post['excerpt'] ?? '',
    'content'   => $post['content'] ?? '',
    'published' => isset($post['published']) ? (int) $post['published'] : 0,
    'image'     => $post['image'] ?? '',
];

// Keep legacy seed categories selectable when editing older posts
if ($form['category'] !== '' && !array_key_exists($form['category'], $categories)) {
    $categories[$form['category']] = $form['category'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrfCheck()) {
        $errors[] = 'Invalid security token. Please try again.';
    } else {
        $form['title'] = trim($_POST['title'] ?? '');
        $form['category'] = trim($_POST['category'] ?? '');
        $form['excerpt'] = trim($_POST['excerpt'] ?? '');
        $form['content'] = trim($_POST['content'] ?? '');
        $form['published'] = isset($_POST['published']) ? 1 : 0;

        if ($form['title'] === '') {
            $errors[] = 'Title is required.';
        }

        if ($form['category'] === '') {
            $errors[] = 'Please select a category.';
        }

        if (mb_strlen($form['excerpt']) > 400) {
            $errors[] = 'Excerpt must be 400 characters or fewer.';
        }

        $slug = uniquePostSlug($form['title'], $id > 0 ? $id : null);
        $form['slug'] = $slug;

        $imagePath = $form['image'];
        $oldImagePath = $post['image'] ?? '';
        $newUploadPath = null;

        try {
            $uploadedFilename = uploadImage('image');

            if ($uploadedFilename !== null) {
                $newUploadPath = uploadsRelativePath($uploadedFilename);
                $imagePath = $newUploadPath;
            }
        } catch (RuntimeException $e) {
            $errors[] = $e->getMessage();
        }

        if ($errors === []) {
            if ($id > 0) {
                dbExecute(
                    'UPDATE posts SET
                        title = :title,
                        slug = :slug,
                        category = :category,
                        excerpt = :excerpt,
                        content = :content,
                        image = :image,
                        published = :published
                     WHERE id = :id',
                    [
                        'title'     => $form['title'],
                        'slug'      => $slug,
                        'category'  => $form['category'],
                        'excerpt'   => $form['excerpt'],
                        'content'   => $form['content'],
                        'image'     => $imagePath,
                        'published' => $form['published'],
                        'id'        => $id,
                    ]
                );

                if ($newUploadPath !== null && $oldImagePath !== '' && $oldImagePath !== $newUploadPath) {
                    deleteProjectImageFile($oldImagePath);
                }

                setFlash('Post updated successfully.');
            } else {
                dbExecute(
                    'INSERT INTO posts (title, slug, category, excerpt, content, image, published, created_at)
                     VALUES (:title, :slug, :category, :excerpt, :content, :image, :published, NOW())',
                    [
                        'title'     => $form['title'],
                        'slug'      => $slug,
                        'category'  => $form['category'],
                        'excerpt'   => $form['excerpt'],
                        'content'   => $form['content'],
                        'image'     => $imagePath,
                        'published' => $form['published'],
                    ]
                );
                setFlash('Post created successfully.');
            }

            redirect(adminUrl('posts.php'));
        }

        if ($newUploadPath !== null) {
            deleteProjectImageFile($newUploadPath);
            $imagePath = $oldImagePath;
        }

        $form['image'] = $imagePath;
    }
}

require __DIR__ . '/includes/admin-header.php';
?>

<div class="page-toolbar">
  <h3><?= $id > 0 ? 'Edit post' : 'New post' ?></h3>
  <a href="posts.php" class="btn btn-outline btn-sm">← Back to list</a>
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
  <form method="post" action="post-edit.php<?= $id > 0 ? '?id=' . $id : '' ?>" enctype="multipart/form-data" novalidate>
    <?= csrfField() ?>

    <div class="form-group">
      <label for="title">Title *</label>
      <input type="text" class="form-control" id="title" name="title" required
             value="<?= e($form['title']) ?>">
      <?php if ($form['slug'] !== ''): ?>
        <p class="form-hint">URL slug: <code><?= e($form['slug']) ?></code> (auto-generated from title on save)</p>
      <?php else: ?>
        <p class="form-hint">Slug will be auto-generated from the title when you save.</p>
      <?php endif; ?>
    </div>

    <div class="form-group">
      <label for="category">Category *</label>
      <select class="form-control" id="category" name="category" required>
        <?php foreach ($categories as $value => $label): ?>
          <option value="<?= e($value) ?>" <?= $form['category'] === $value ? 'selected' : '' ?>>
            <?= e($label) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="form-group">
      <label for="excerpt">Excerpt</label>
      <textarea class="form-control textarea-sm" id="excerpt" name="excerpt"
                maxlength="400"><?= e($form['excerpt']) ?></textarea>
      <p class="form-hint">Short summary for the blog list (max 400 characters).</p>
    </div>

    <div class="form-group">
      <label for="content">Content</label>
      <textarea class="form-control textarea-lg" id="content" name="content"
                placeholder="Write your post. Plain text or simple HTML is fine."><?= e($form['content']) ?></textarea>
      <p class="form-hint">Plain text or simple HTML. Line breaks will be preserved on the public site.</p>
    </div>

    <div class="form-group form-check">
      <input type="checkbox" id="published" name="published" value="1"
             <?= (int) $form['published'] === 1 ? 'checked' : '' ?>>
      <label for="published">Published (visible on the public site when live)</label>
    </div>

    <div class="form-group">
      <label for="image">Featured image</label>
      <input type="file" class="form-control" id="image" name="image"
             accept="image/jpeg,image/png,image/webp,image/gif">
      <p class="form-hint">JPG, PNG, WebP, or GIF. Max 3 MB.<?= $id > 0 ? ' Leave empty to keep the current image.' : '' ?></p>

      <?php if (!empty($form['image'])): ?>
        <div class="current-image-preview">
          <img src="<?= e(adminAssetUrl($form['image'])) ?>" alt="Current post image">
          <p>Current: <?= e($form['image']) ?></p>
        </div>
      <?php endif; ?>
    </div>

    <div class="form-actions">
      <button type="submit" class="btn btn-primary" style="width:auto;">
        <?= $id > 0 ? 'Save changes' : 'Create post' ?>
      </button>
      <a href="posts.php" class="btn btn-outline">Cancel</a>
    </div>
  </form>
</div>

<?php require __DIR__ . '/includes/admin-footer.php'; ?>
