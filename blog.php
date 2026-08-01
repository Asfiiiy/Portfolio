<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

$settings = getAllSettings();
require_once __DIR__ . '/includes/public-site-vars.php';

$perPage = 6;
$currentPage = isset($_GET['page']) ? (int) $_GET['page'] : 1;
if ($currentPage < 1) {
    $currentPage = 1;
}

$activeCategory = isset($_GET['category']) ? trim((string) $_GET['category']) : '';

$whereSql = 'WHERE published = 1';
$queryParams = [];

if ($activeCategory !== '') {
    $whereSql .= ' AND category = :category';
    $queryParams['category'] = $activeCategory;
}

$countRow = dbFetchOne('SELECT COUNT(*) AS cnt FROM posts ' . $whereSql, $queryParams);
$totalPosts = $countRow ? (int) $countRow['cnt'] : 0;
$totalPages = $totalPosts > 0 ? (int) ceil($totalPosts / $perPage) : 1;

if ($currentPage > $totalPages) {
    $currentPage = $totalPages;
}

$offset = ($currentPage - 1) * $perPage;

$listSql = 'SELECT id, title, slug, category, excerpt, image, created_at
     FROM posts ' . $whereSql . '
     ORDER BY created_at DESC, id DESC
     LIMIT ' . (int) $offset . ', ' . (int) $perPage;

$posts = dbFetchAll($listSql, $queryParams);

$blogCategories = dbFetchAll(
    'SELECT DISTINCT category FROM posts WHERE published = 1 ORDER BY category ASC'
);

$blogIntro = setting($settings, 'blog_intro', 'Insights on AI automation, web development, and building smarter digital products.');
$activeNav = 'blog';
$documentTitle = 'Blog — ' . setting($settings, 'site_title', 'Syeda Atiqa Kanwal');
$includeSwiperCss = false;
$includeLightboxCss = false;
$includeSwiperJs = false;
$includeLightboxJs = false;
$includeIsotopeJs = false;
$includeMainJs = false;

require_once __DIR__ . '/includes/site-head.php';
require_once __DIR__ . '/includes/site-svg-icons.php';
require_once __DIR__ . '/includes/site-header.php';

?>

<!-- Additional Blog Page Styles (matching your design system) -->

<main class="blog-page">
  <!-- Hero Section -->
  <div class="blog-hero">
    <div class="container">
      <div class="blog-hero-content text-center">
        <a href="index.php" class="blog-home-link">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M3 12L12 3L21 12M5 10V19H9V14H15V19H19V10L12 5L5 10Z"/>
          </svg>
          Back to Home
        </a>
        <h1 class="display-3 mb-3">Blog</h1>
        <p class="postf fs-5 mb-0" style="max-width: 600px; margin: 0 auto;">
          <?= nl2br_e($blogIntro) ?>
        </p>
      </div>
    </div>
  </div>

  <div class="container py-5">
    <!-- Category Filters -->
    <?php if ($blogCategories !== []): ?>
    <div class="button-group d-flex flex-wrap gap-3 justify-content-center pb-5">
      <a href="<?= e(blogPageUrl(1, '')) ?>" 
         class="blog-filter-btn<?= $activeCategory === '' ? ' is-checked' : '' ?>">
        All
      </a>
      <?php foreach ($blogCategories as $catRow): ?>
      <?php $catName = (string) $catRow['category']; ?>
      <a href="<?= e(blogPageUrl(1, $catName)) ?>" 
         class="blog-filter-btn<?= $activeCategory === $catName ? ' is-checked' : '' ?>">
        <?= e($catName) ?>
      </a>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <!-- Blog Posts Grid -->
    <?php if ($posts === []): ?>
    <div class="blog-empty-state">
      <div class="blog-empty-icon">📝</div>
      <h3 class="blog-empty-title">No posts yet</h3>
      <p class="blog-empty-text">
        <?= $activeCategory !== '' ? 'No posts available in this category yet.' : 'Check back soon for new content!' ?>
      </p>
      <?php if ($activeCategory !== ''): ?>
      <a href="<?= e(blogPageUrl(1, '')) ?>" class="blog-filter-btn is-checked mt-3 d-inline-block">
        View all posts
      </a>
      <?php endif; ?>
    </div>
    <?php else: ?>
    <div class="row g-4">
      <?php foreach ($posts as $post): ?>
      <div class="col-md-6 col-lg-4">
        <article class="blog-card">
          <?php if (!empty($post['image'])): ?>
          <div class="blog-card-image">
            <img src="<?= e($post['image']) ?>" alt="<?= e($post['title']) ?>" loading="lazy">
            <?php if (!empty($post['category'])): ?>
            <span class="blog-card-category"><?= e($post['category']) ?></span>
            <?php endif; ?>
          </div>
          <?php endif; ?>
          <div class="blog-card-content">
            <h2 class="blog-card-title">
              <a href="post.php?slug=<?= e($post['slug']) ?>">
                <?= e($post['title']) ?>
              </a>
            </h2>
            <div class="blog-card-excerpt">
              <?= nl2br_e(substr(strip_tags($post['excerpt']), 0, 120)) ?>...
            </div>
            <div class="blog-card-meta">
              <div class="blog-card-date">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                  <line x1="16" y1="2" x2="16" y2="6"></line>
                  <line x1="8" y1="2" x2="8" y2="6"></line>
                  <line x1="3" y1="10" x2="21" y2="10"></line>
                </svg>
                <?= date('M d, Y', strtotime($post['created_at'])) ?>
              </div>
              <a href="post.php?slug=<?= e($post['slug']) ?>" class="blog-read-more">
                Read More
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <line x1="5" y1="12" x2="19" y2="12"></line>
                  <polyline points="12 5 19 12 12 19"></polyline>
                </svg>
              </a>
            </div>
          </div>
        </article>
      </div>
      <?php endforeach; ?>
    </div>

    <!-- Pagination -->
    <?php if ($totalPages > 1): ?>
    <nav class="blog-pagination-custom" aria-label="Blog pagination">
      <?php if ($currentPage > 1): ?>
      <a href="<?= e(blogPageUrl($currentPage - 1, $activeCategory)) ?>" 
         class="blog-pagination-btn">
        Previous
      </a>
      <?php else: ?>
      <span class="blog-pagination-btn disabled">Previous</span>
      <?php endif; ?>

      <span class="blog-pagination-info">
        Page <?= (int) $currentPage ?> of <?= (int) $totalPages ?>
      </span>

      <?php if ($currentPage < $totalPages): ?>
      <a href="<?= e(blogPageUrl($currentPage + 1, $activeCategory)) ?>" 
         class="blog-pagination-btn">
        Next
      </a>
      <?php else: ?>
      <span class="blog-pagination-btn disabled">Next</span>
      <?php endif; ?>
    </nav>
    <?php endif; ?>
    <?php endif; ?>
  </div>
</main>

<?php require_once __DIR__ . '/includes/site-footer.php'; ?>
<?php require_once __DIR__ . '/includes/site-scripts.php'; ?>