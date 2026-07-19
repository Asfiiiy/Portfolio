<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/auth.php';

requireLogin();

$pageTitle = 'Add Project';
$adminPage = 'projects';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$project = null;
$errors = [];

if ($id > 0) {
    $project = dbFetchOne('SELECT * FROM projects WHERE id = :id LIMIT 1', ['id' => $id]);
    if ($project === null) {
        setFlash('Project not found.', 'error');
        redirect(adminUrl('projects.php'));
    }
    $pageTitle = 'Edit Project';
}

$categories = projectCategoryOptions();

$form = [
    'title'             => isset($project['title']) ? (string) $project['title'] : '',
    'slug'              => isset($project['slug']) ? (string) $project['slug'] : '',
    'category'          => isset($project['category']) ? (string) $project['category'] : 'ai-automation',
    'description'       => isset($project['description']) ? (string) $project['description'] : '',
    'full_description'  => isset($project['full_description']) ? (string) $project['full_description'] : '',
    'problem'           => isset($project['problem']) ? (string) $project['problem'] : '',
    'solution'          => isset($project['solution']) ? (string) $project['solution'] : '',
    'features'          => isset($project['features']) ? (string) $project['features'] : '',
    'results'           => isset($project['results']) ? (string) $project['results'] : '',
    'tech_stack'        => isset($project['tech_stack']) ? (string) $project['tech_stack'] : '',
    'client'            => isset($project['client']) ? (string) $project['client'] : '',
    'project_role'      => isset($project['project_role']) ? (string) $project['project_role'] : '',
    'duration'          => isset($project['duration']) ? (string) $project['duration'] : '',
    'project_url'       => isset($project['project_url']) ? (string) $project['project_url'] : '',
    'featured'          => isset($project['featured']) ? (int) $project['featured'] : 0,
    'sort_order'        => isset($project['sort_order']) ? (int) $project['sort_order'] : 0,
    'image'             => isset($project['image']) ? (string) $project['image'] : '',
    'gallery'           => parseProjectGallery(isset($project['gallery']) ? $project['gallery'] : ''),
    'is_for_sale'       => isset($project['is_for_sale']) ? (int) $project['is_for_sale'] : 0,
    'price'             => isset($project['price']) ? (string) $project['price'] : '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrfCheck()) {
        $errors[] = 'Invalid security token. Please try again.';
    } else {
        $form['title'] = trim($_POST['title'] ?? '');
        $form['slug'] = trim($_POST['slug'] ?? '');
        $form['category'] = trim($_POST['category'] ?? '');
        $form['description'] = trim($_POST['description'] ?? '');
        $form['full_description'] = trim($_POST['full_description'] ?? '');
        $form['problem'] = trim($_POST['problem'] ?? '');
        $form['solution'] = trim($_POST['solution'] ?? '');
        $form['features'] = trim($_POST['features'] ?? '');
        $form['results'] = trim($_POST['results'] ?? '');
        $form['tech_stack'] = trim($_POST['tech_stack'] ?? '');
        $form['client'] = trim($_POST['client'] ?? '');
        $form['project_role'] = trim($_POST['project_role'] ?? '');
        $form['duration'] = trim($_POST['duration'] ?? '');
        $form['project_url'] = trim($_POST['project_url'] ?? '');
        $form['featured'] = isset($_POST['featured']) ? 1 : 0;
        $form['is_for_sale'] = isset($_POST['is_for_sale']) ? 1 : 0;
        $form['price'] = trim(isset($_POST['price']) ? (string) $_POST['price'] : '');
        $form['sort_order'] = (int) (isset($_POST['sort_order']) ? $_POST['sort_order'] : 0);
        $form['project_url'] = $form['project_url'] !== '' ? $form['project_url'] : null;
        $form['price'] = $form['price'] !== '' ? $form['price'] : null;
        $form['full_description'] = $form['full_description'] !== '' ? $form['full_description'] : null;
        $form['problem'] = $form['problem'] !== '' ? $form['problem'] : null;
        $form['solution'] = $form['solution'] !== '' ? $form['solution'] : null;
        $form['features'] = $form['features'] !== '' ? $form['features'] : null;
        $form['results'] = $form['results'] !== '' ? $form['results'] : null;
        $form['tech_stack'] = $form['tech_stack'] !== '' ? $form['tech_stack'] : null;
        $form['client'] = $form['client'] !== '' ? $form['client'] : null;
        $form['project_role'] = $form['project_role'] !== '' ? $form['project_role'] : null;
        $form['duration'] = $form['duration'] !== '' ? $form['duration'] : null;

        if ($form['title'] === '') {
            $errors[] = 'Title is required.';
        }

        if ($form['category'] === '' || !array_key_exists($form['category'], $categories)) {
            $errors[] = 'Please select a valid category.';
        }

        if ($form['project_url'] !== null && !filter_var($form['project_url'], FILTER_VALIDATE_URL)) {
            $errors[] = 'Project URL must be a valid URL or left empty.';
        }

        list($resolvedSlug, $slugError) = resolveProjectSlugForSave(
            $form['title'],
            $form['slug'],
            $id > 0 ? $id : null
        );
        if ($slugError !== null) {
            $errors[] = $slugError;
        }

        $imagePath = $form['image'];
        $oldImagePath = $project['image'] ?? '';
        $newUploadPath = null;
        $newGalleryPaths = [];

        $galleryPaths = $form['gallery'];
        $removeGallery = isset($_POST['gallery_remove']) && is_array($_POST['gallery_remove'])
            ? $_POST['gallery_remove']
            : [];

        foreach ($removeGallery as $removePath) {
            $removePath = trim((string) $removePath);
            if ($removePath === '') {
                continue;
            }
            $normalized = str_replace('\\', '/', $removePath);
            if (strpos($normalized, 'uploads/') !== 0) {
                continue;
            }
            deleteProjectImageFile($removePath);
            $galleryPaths = array_values(array_filter($galleryPaths, function ($path) use ($removePath) {
                return $path !== $removePath;
            }));
        }

        try {
            $uploadedFilename = uploadImage('image');

            if ($uploadedFilename !== null) {
                $newUploadPath = uploadsRelativePath($uploadedFilename);
                $imagePath = $newUploadPath;
            }

            $newGalleryPaths = uploadMultipleImages('gallery');
            foreach ($newGalleryPaths as $path) {
                $galleryPaths[] = $path;
            }
        } catch (RuntimeException $e) {
            $errors[] = $e->getMessage();
        }

        if ($id === 0 && $imagePath === '') {
            $errors[] = 'An image is required for new projects.';
        }

        $galleryStored = serializeProjectGallery($galleryPaths);

        if ($errors === []) {
            $saveParams = [
                'title'            => $form['title'],
                'slug'             => $resolvedSlug,
                'category'         => $form['category'],
                'description'      => $form['description'],
                'full_description' => $form['full_description'],
                'problem'          => $form['problem'],
                'solution'         => $form['solution'],
                'features'         => $form['features'],
                'results'          => $form['results'],
                'tech_stack'       => $form['tech_stack'],
                'client'           => $form['client'],
                'project_role'     => $form['project_role'],
                'duration'         => $form['duration'],
                'gallery'          => $galleryStored,
                'image'            => $imagePath,
                'project_url'      => $form['project_url'],
                'featured'         => $form['featured'],
                'is_for_sale'      => $form['is_for_sale'],
                'price'            => $form['price'],
                'sort_order'       => $form['sort_order'],
            ];

            if ($id > 0) {
                $saveParams['id'] = $id;
                dbExecute(
                    'UPDATE projects SET
                        title = :title,
                        slug = :slug,
                        category = :category,
                        description = :description,
                        full_description = :full_description,
                        problem = :problem,
                        solution = :solution,
                        features = :features,
                        results = :results,
                        tech_stack = :tech_stack,
                        client = :client,
                        project_role = :project_role,
                        duration = :duration,
                        gallery = :gallery,
                        image = :image,
                        project_url = :project_url,
                        featured = :featured,
                        is_for_sale = :is_for_sale,
                        price = :price,
                        sort_order = :sort_order
                     WHERE id = :id',
                    $saveParams
                );

                if ($newUploadPath !== null && $oldImagePath !== '' && $oldImagePath !== $newUploadPath) {
                    deleteProjectImageFile($oldImagePath);
                }

                setFlash('Project updated successfully.');
            } else {
                dbExecute(
                    'INSERT INTO projects (
                        title, slug, category, description, full_description, problem, solution,
                        features, results, tech_stack, client, project_role, duration, gallery,
                        image, project_url, featured, is_for_sale, price, sort_order, created_at
                     ) VALUES (
                        :title, :slug, :category, :description, :full_description, :problem, :solution,
                        :features, :results, :tech_stack, :client, :project_role, :duration, :gallery,
                        :image, :project_url, :featured, :is_for_sale, :price, :sort_order, NOW()
                     )',
                    $saveParams
                );
                setFlash('Project created successfully.');
            }

            redirect(adminUrl('projects.php'));
        }

        if ($newUploadPath !== null) {
            deleteProjectImageFile($newUploadPath);
            $imagePath = $oldImagePath;
        }

        foreach ($newGalleryPaths as $path) {
            deleteProjectImageFile($path);
        }

        $form['image'] = $imagePath;
        $form['gallery'] = $galleryPaths;
    }
}

require __DIR__ . '/includes/admin-header.php';
?>

<div class="page-toolbar">
  <h3><?= $id > 0 ? 'Edit project' : 'New project' ?></h3>
  <a href="projects.php" class="btn btn-outline btn-sm">← Back to list</a>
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
  <form method="post" action="project-edit.php<?= $id > 0 ? '?id=' . $id : '' ?>" enctype="multipart/form-data" novalidate>
    <?= csrfField() ?>

    <section class="form-section">
      <h4 class="form-section-title">Basics</h4>

      <div class="form-group">
        <label for="title">Title *</label>
        <input type="text" class="form-control" id="title" name="title" required
               value="<?= e($form['title']) ?>">
        <p class="form-hint">Shown on portfolio cards and the future project detail page.</p>
      </div>

      <div class="form-group">
        <label for="slug">URL slug</label>
        <input type="text" class="form-control" id="slug" name="slug"
               placeholder="auto-generated-from-title"
               value="<?= e($form['slug']) ?>">
        <p class="form-hint">Leave blank to generate from the title (e.g. <code>customer-support-ai-agent</code>). Must be unique.</p>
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
        <label for="description">Short description</label>
        <textarea class="form-control textarea-sm" id="description" name="description"><?= e($form['description']) ?></textarea>
        <p class="form-hint">Brief summary for portfolio grids (not the full case study).</p>
      </div>

      <div class="form-group">
        <label for="sort_order">Sort order</label>
        <input type="number" class="form-control" id="sort_order" name="sort_order"
               value="<?= (int) $form['sort_order'] ?>">
        <p class="form-hint">Lower numbers appear first in the portfolio grid.</p>
      </div>

      <div class="form-group form-check">
        <input type="checkbox" id="featured" name="featured" value="1"
               <?= (int) $form['featured'] === 1 ? 'checked' : '' ?>>
        <label for="featured">Featured project</label>
      </div>

      <div class="form-group">
        <label for="project_url">Live project URL</label>
        <input type="url" class="form-control" id="project_url" name="project_url"
               placeholder="https://"
               value="<?= e($form['project_url'] !== null ? (string) $form['project_url'] : '') ?>">
        <p class="form-hint">Optional link to a demo or live site.</p>
      </div>
    </section>

    <section class="form-section">
      <h4 class="form-section-title">Sale</h4>

      <div class="form-group form-check">
        <input type="checkbox" id="is_for_sale" name="is_for_sale" value="1"
               <?= (int) $form['is_for_sale'] === 1 ? 'checked' : '' ?>>
        <label for="is_for_sale">For sale</label>
      </div>

      <div class="form-group">
        <label for="price">Price</label>
        <input type="text" class="form-control" id="price" name="price" maxlength="50"
               placeholder="e.g. $120 or PKR 15,000"
               value="<?= e($form['price'] !== null ? (string) $form['price'] : '') ?>">
        <p class="form-hint">Shown on the public portfolio when &ldquo;For sale&rdquo; is checked.</p>
      </div>
    </section>

    <section class="form-section">
      <h4 class="form-section-title">Main image</h4>

      <div class="form-group">
        <label for="image">Project image <?= $id === 0 ? '*' : '' ?></label>
        <input type="file" class="form-control" id="image" name="image" accept="image/jpeg,image/png,image/webp,image/gif"
               <?= $id === 0 ? 'required' : '' ?>>
        <p class="form-hint">JPG, PNG, WebP, or GIF. Max 3 MB. Used as the hero/thumbnail.<?= $id > 0 ? ' Leave empty to keep the current image.' : '' ?></p>

        <?php if (!empty($form['image'])): ?>
          <div class="current-image-preview">
            <img src="<?= e(adminAssetUrl($form['image'])) ?>" alt="Current project image">
            <p>Current: <?= e($form['image']) ?></p>
          </div>
        <?php endif; ?>
      </div>
    </section>

    <section class="form-section">
      <h4 class="form-section-title">Project story</h4>
      <p class="form-hint form-section-intro">Content for the future full project detail page.</p>

      <div class="form-group">
        <label for="full_description">Full description</label>
        <textarea class="form-control textarea-lg" id="full_description" name="full_description"
                  placeholder="Overview of the project, goals, and outcomes."><?= e($form['full_description'] !== null ? (string) $form['full_description'] : '') ?></textarea>
        <p class="form-hint">Main narrative on the detail page. Plain text or simple HTML.</p>
      </div>

      <div class="form-group">
        <label for="problem">Problem</label>
        <textarea class="form-control" id="problem" name="problem"
                  placeholder="What challenge did the client face?"><?= e($form['problem'] !== null ? (string) $form['problem'] : '') ?></textarea>
      </div>

      <div class="form-group">
        <label for="solution">Solution</label>
        <textarea class="form-control" id="solution" name="solution"
                  placeholder="How did you solve it?"><?= e($form['solution'] !== null ? (string) $form['solution'] : '') ?></textarea>
      </div>

      <div class="form-group">
        <label for="features">Features</label>
        <textarea class="form-control" id="features" name="features"
                  placeholder="One feature per line"><?= e($form['features'] !== null ? (string) $form['features'] : '') ?></textarea>
        <p class="form-hint">One feature per line — shown as a bulleted list on the detail page.</p>
      </div>

      <div class="form-group">
        <label for="results">Results</label>
        <textarea class="form-control" id="results" name="results"
                  placeholder="Metrics, outcomes, or impact."><?= e($form['results'] !== null ? (string) $form['results'] : '') ?></textarea>
      </div>
    </section>

    <section class="form-section">
      <h4 class="form-section-title">Details</h4>

      <div class="form-group">
        <label for="tech_stack">Tech stack</label>
        <input type="text" class="form-control" id="tech_stack" name="tech_stack"
               placeholder="Python, OpenAI API, PHP, MySQL"
               value="<?= e($form['tech_stack'] !== null ? (string) $form['tech_stack'] : '') ?>">
        <p class="form-hint">Comma-separated tags (e.g. Python, OpenAI API, PHP, MySQL).</p>
      </div>

      <div class="form-group">
        <label for="client">Client</label>
        <input type="text" class="form-control" id="client" name="client"
               value="<?= e($form['client'] !== null ? (string) $form['client'] : '') ?>">
      </div>

      <div class="form-group">
        <label for="project_role">Your role</label>
        <input type="text" class="form-control" id="project_role" name="project_role"
               placeholder="e.g. Lead developer, ML engineer"
               value="<?= e($form['project_role'] !== null ? (string) $form['project_role'] : '') ?>">
      </div>

      <div class="form-group">
        <label for="duration">Duration</label>
        <input type="text" class="form-control" id="duration" name="duration"
               placeholder="e.g. 3 months, Jan–Mar 2025"
               value="<?= e($form['duration'] !== null ? (string) $form['duration'] : '') ?>">
      </div>
    </section>

    <section class="form-section">
      <h4 class="form-section-title">Gallery</h4>
      <p class="form-hint form-section-intro">Extra screenshots for the detail page. JPG, PNG, WebP, or GIF — max 3 MB each.</p>

      <?php if ($form['gallery'] !== []): ?>
        <div class="gallery-thumbs">
          <?php foreach ($form['gallery'] as $galleryPath): ?>
            <div class="gallery-thumb-item">
              <img src="<?= e(adminAssetUrl($galleryPath)) ?>" alt="">
              <label class="gallery-remove-label">
                <input type="checkbox" name="gallery_remove[]" value="<?= e($galleryPath) ?>">
                Remove
              </label>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <div class="form-group">
        <label for="gallery">Add gallery images</label>
        <input type="file" class="form-control" id="gallery" name="gallery[]" multiple
               accept="image/jpeg,image/png,image/webp,image/gif">
        <p class="form-hint">Select one or more files. New uploads are appended to existing images.</p>
      </div>
    </section>

    <div class="form-actions">
      <button type="submit" class="btn btn-primary" style="width:auto;">
        <?= $id > 0 ? 'Save changes' : 'Create project' ?>
      </button>
      <a href="projects.php" class="btn btn-outline">Cancel</a>
    </div>
  </form>
</div>

<?php require __DIR__ . '/includes/admin-footer.php'; ?>
