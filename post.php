<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

$settings = getAllSettings();
require_once __DIR__ . '/includes/public-site-vars.php';

$slug = trim(isset($_GET['slug']) ? (string) $_GET['slug'] : '');
$post = null;
$postNotFound = false;

if ($slug !== '') {
    $post = dbFetchOne(
        'SELECT * FROM posts WHERE slug = :slug AND published = 1 LIMIT 1',
        ['slug' => $slug]
    );
}

if ($slug === '' || $post === null) {
    $postNotFound = true;
    header('HTTP/1.1 404 Not Found');
    $documentTitle = 'Post not found — ' . setting($settings, 'site_title', 'Syeda Atiqa Kanwal');
} else {
    $documentTitle = (string) $post['title'] . ' — ' . setting($settings, 'site_title', 'Syeda Atiqa Kanwal');
}

$morePosts = [];
if (!$postNotFound && $post !== null) {
    $morePosts = dbFetchAll(
        'SELECT id, title, slug, category, excerpt, image, created_at
         FROM posts
         WHERE published = 1 AND slug != :slug
         ORDER BY created_at DESC, id DESC
         LIMIT 4',
        ['slug' => $slug]
    );
}

$activeNav = 'blog';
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

<!-- Additional Post Page Styles -->

<main class="post-page">
  <div class="container py-5">
    <?php if ($postNotFound): ?>
    <!-- 404 Error Page -->
    <div class="error-404">
      <div class="error-404-code">404</div>
      <h1 class="error-404-title">Post not found</h1>
      <p class="error-404-text">The blog post you are looking for does not exist or is no longer published.</p>
      <a href="index.php" class="error-404-btn">Back to Home</a>
    </div>
    <?php else: ?>
    
    <!-- Single Post Content -->
    <div class="row justify-content-center">
      <div class="col-lg-10">
        
        <!-- Back to Home Link -->
        <a href="index.php" class="post-back-link">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M3 12L12 3L21 12M5 10V19H9V14H15V19H19V10L12 5L5 10Z"/>
          </svg>
          Back to Home
        </a>
        
        <!-- Post Meta -->
        <div class="post-meta">
          <a href="blog.php?category=<?= e(urlencode((string) $post['category'])) ?>" class="post-category">
            <?= e((string) $post['category']) ?>
          </a>
          <span class="post-date">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
              <line x1="16" y1="2" x2="16" y2="6"></line>
              <line x1="8" y1="2" x2="8" y2="6"></line>
              <line x1="3" y1="10" x2="21" y2="10"></line>
            </svg>
            <?= e(formatPostCardDate($post['created_at'])) ?>
          </span>
        </div>
        
        <!-- Post Title -->
        <h1 class="post-title"><?= e((string) $post['title']) ?></h1>
        
        <!-- Post Banner Image -->
        <?php if (!empty($post['image'])): ?>
        <div class="post-banner">
          <img src="<?= assetUrl((string) $post['image']) ?>" alt="<?= e((string) $post['title']) ?>">
        </div>
        <?php endif; ?>
        
        <!-- Post Excerpt -->
        <?php if (!empty($post['excerpt'])): ?>
        <div class="post-excerpt">
          <?= nl2br_e((string) $post['excerpt']) ?>
        </div>
        <?php endif; ?>
        
        <!-- Post Content -->
        <div class="post-content">
          <?= nl2br_e(isset($post['content']) ? (string) $post['content'] : '') ?>
        </div>
      </div>
    </div>

    <!-- More Posts Section -->
    <?php if ($morePosts !== []): ?>
    <section class="more-posts-section">
      <div class="more-posts-title">
        <h2>More Posts</h2>
        <p>Continue reading more articles from our blog</p>
      </div>
      
      <div class="row g-4">
        <?php foreach ($morePosts as $morePost): ?>
        <div class="col-md-6 col-lg-3">
          <article class="more-post-card">
            <?php if (!empty($morePost['image'])): ?>
            <div class="more-post-image">
              <img src="<?= assetUrl((string) $morePost['image']) ?>" alt="<?= e((string) $morePost['title']) ?>" loading="lazy">
              <span class="more-post-category"><?= e((string) $morePost['category']) ?></span>
            </div>
            <?php endif; ?>
            <div class="more-post-content">
              <div class="more-post-meta">
                <span class="more-post-category-text"><?= e((string) $morePost['category']) ?></span>
                <span class="more-post-date">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                    <line x1="16" y1="2" x2="16" y2="6"></line>
                    <line x1="8" y1="2" x2="8" y2="6"></line>
                    <line x1="3" y1="10" x2="21" y2="10"></line>
                  </svg>
                  <?= e(formatPostCardDate($morePost['created_at'])) ?>
                </span>
              </div>
              <h3 class="more-post-title">
                <a href="post.php?slug=<?= e((string) $morePost['slug']) ?>">
                  <?= e((string) $morePost['title']) ?>
                </a>
              </h3>
              <?php if (!empty($morePost['excerpt'])): ?>
              <p class="more-post-excerpt">
                <?= e(textPreview((string) $morePost['excerpt'], 80)) ?>
              </p>
              <?php endif; ?>
              <a href="post.php?slug=<?= e((string) $morePost['slug']) ?>" class="more-post-link">
                Read More
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <line x1="5" y1="12" x2="19" y2="12"></line>
                  <polyline points="12 5 19 12 12 19"></polyline>
                </svg>
              </a>
            </div>
          </article>
        </div>
        <?php endforeach; ?>
      </div>
    </section>
    <?php endif; ?>
    
    <?php endif; ?>
  </div>
</main>

<?php require_once __DIR__ . '/includes/site-footer.php'; ?>
<?php require_once __DIR__ . '/includes/site-scripts.php'; ?>