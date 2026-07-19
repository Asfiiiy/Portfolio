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
<style>
  /* Blog Page Specific Styles - Using your color theme */
  .blog-hero {
    background-color: var(--bs-yellow) !important;
    border-radius: 0;
    position: relative;
    margin-bottom: 0;
  }
  
  .blog-hero-content {
    padding: 4rem 2rem;
  }
  
  /* Breadcrumb / Home link styling */
  .blog-home-link {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    color: var(--bs-gray);
    font-size: 0.875rem;
    text-decoration: none;
    transition: all 0.3s ease;
    margin-bottom: 1rem;
  }
  
  .blog-home-link:hover {
    color: var(--bs-primary);
  }
  
  /* Category Filter Buttons - Matching your .btn-primary styles */
  .blog-filter-btn {
    background-color: var(--bs-orange);
    color: var(--bs-black);
    padding: 0.5rem 1.25rem;
    border-radius: 0;
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    text-decoration: none;
    transition: all 0.3s ease;
    border: none;
    display: inline-block;
  }
  
  .blog-filter-btn:hover {
    background-color: var(--bs-black);
    color: var(--bs-white);
  }
  
  .blog-filter-btn.is-checked {
    background-color: var(--bs-black);
    color: var(--bs-white);
  }
  
  /* Blog Cards - Matching your design aesthetic */
  .blog-card {
    background: var(--bs-white);
    transition: all 0.3s ease;
    height: 100%;
    display: flex;
    flex-direction: column;
  }
  
  .blog-card:hover {
    transform: translateY(-5px);
  }
  
  .blog-card-image {
    position: relative;
    overflow: hidden;
    background-color: var(--bs-yellow);
    aspect-ratio: 16 / 10;
  }
  
  .blog-card-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
  }
  
  .blog-card:hover .blog-card-image img {
    transform: scale(1.05);
  }
  
  .blog-card-category {
    position: absolute;
    top: 1rem;
    left: 1rem;
    background-color: var(--bs-primary);
    color: var(--bs-white);
    padding: 0.25rem 0.75rem;
    font-size: 0.7rem;
    font-weight: 600;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    z-index: 1;
  }
  
  .blog-card-content {
    padding: 1.5rem;
    background: var(--bs-white);
    flex: 1;
    display: flex;
    flex-direction: column;
  }
  
  .blog-card-title {
    font-size: 1.25rem;
    font-weight: 700;
    margin-bottom: 0.75rem;
    line-height: 1.4;
  }
  
  .blog-card-title a {
    color: var(--bs-black);
    text-decoration: none;
    transition: color 0.3s ease;
  }
  
  .blog-card-title a:hover {
    color: var(--bs-primary);
  }
  
  .blog-card-excerpt {
    color: var(--bs-gray);
    font-size: 0.9375rem;
    line-height: 1.6;
    margin-bottom: 1rem;
    flex: 1;
  }
  
  .blog-card-meta {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding-top: 1rem;
    border-top: 1px solid var(--bs-orange);
    margin-top: auto;
  }
  
  .blog-card-date {
    color: var(--bs-gray);
    font-size: 0.8125rem;
    display: flex;
    align-items: center;
    gap: 0.375rem;
  }
  
  .blog-card-date svg {
    width: 14px;
    height: 14px;
    stroke: var(--bs-gray);
  }
  
  .blog-read-more {
    color: var(--bs-black);
    font-size: 0.8125rem;
    font-weight: 600;
    text-decoration: none;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    transition: color 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 0.375rem;
  }
  
  .blog-read-more:hover {
    color: var(--bs-primary);
  }
  
  .blog-read-more svg {
    width: 14px;
    height: 14px;
    stroke: currentColor;
  }
  
  /* Pagination - Matching your .pagination styles */
  .blog-pagination-custom {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 1rem;
    margin-top: 2rem;
    margin-bottom: 2rem;
  }
  
  .blog-pagination-btn {
    background-color: var(--bs-orange);
    color: var(--bs-black);
    padding: 0.5rem 1.25rem;
    font-size: 0.8125rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    text-decoration: none;
    transition: all 0.3s ease;
    border: none;
  }
  
  .blog-pagination-btn:hover:not(.disabled) {
    background-color: var(--bs-black);
    color: var(--bs-white);
  }
  
  .blog-pagination-btn.disabled {
    opacity: 0.5;
    cursor: not-allowed;
    pointer-events: none;
  }
  
  .blog-pagination-info {
    color: var(--bs-gray);
    font-size: 0.875rem;
  }
  
  /* Empty State */
  .blog-empty-state {
    text-align: center;
    padding: 4rem 2rem;
    background-color: var(--bs-yellow);
  }
  
  .blog-empty-icon {
    font-size: 3rem;
    margin-bottom: 1rem;
  }
  
  .blog-empty-title {
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--bs-black);
    margin-bottom: 0.5rem;
  }
  
  .blog-empty-text {
    color: var(--bs-gray);
  }
  
  /* Responsive Adjustments */
  @media (max-width: 768px) {
    .blog-hero-content {
      padding: 2.5rem 1.5rem;
    }
    
    .blog-hero-content h1 {
      font-size: 2rem;
    }
    
    .blog-filter-btn {
      padding: 0.375rem 0.875rem;
      font-size: 0.6875rem;
    }
    
    .blog-card-content {
      padding: 1rem;
    }
    
    .blog-card-title {
      font-size: 1.125rem;
    }
  }
  
  @media (max-width: 576px) {
    .blog-pagination-custom {
      gap: 0.75rem;
      flex-wrap: wrap;
    }
    
    .blog-pagination-btn {
      padding: 0.375rem 1rem;
      font-size: 0.75rem;
    }
  }
</style>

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