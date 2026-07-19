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
<style>
  /* Post Page Specific Styles - Matching your design system */
  
  /* Back to Home link */
  .post-back-link {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    color: var(--bs-gray);
    font-size: 0.875rem;
    text-decoration: none;
    transition: all 0.3s ease;
    margin-bottom: 1.5rem;
  }
  
  .post-back-link:hover {
    color: var(--bs-primary);
  }
  
  .post-back-link svg {
    width: 18px;
    height: 18px;
    stroke: currentColor;
  }
  
  /* Post Meta Information */
  .post-meta {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 0.75rem;
    margin-bottom: 1rem;
  }
  
  .post-category {
    display: inline-flex;
    align-items: center;
    background-color: var(--bs-primary);
    color: var(--bs-white);
    padding: 0.25rem 0.875rem;
    font-size: 0.7rem;
    font-weight: 600;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    text-decoration: none;
  }
  
  .post-category:hover {
    background-color: var(--bs-black);
    color: var(--bs-white);
  }
  
  .post-date {
    color: var(--bs-gray);
    font-size: 0.875rem;
    display: flex;
    align-items: center;
    gap: 0.375rem;
  }
  
  .post-date svg {
    width: 16px;
    height: 16px;
    stroke: var(--bs-gray);
  }
  
  /* Post Title */
  .post-title {
    font-size: clamp(2rem, 5vw, 3.5rem);
    font-weight: 700;
    margin-bottom: 1.5rem;
    line-height: 1.2;
  }
  
  /* Post Banner Image */
  .post-banner {
    margin: 2rem 0;
    border-radius: 0;
    overflow: hidden;
  }
  
  .post-banner img {
    width: 100%;
    height: auto;
    display: block;
  }
  
  /* Post Excerpt - Lead text */
  .post-excerpt {
    font-size: 1.125rem;
    line-height: 1.6;
    color: var(--bs-gray);
    margin-bottom: 2rem;
    padding-bottom: 1rem;
    border-bottom: 2px solid var(--bs-orange);
  }
  
  /* Post Content */
  .post-content {
    font-size: 1rem;
    line-height: 1.8;
    color: var(--bs-black);
  }
  
  .post-content h2,
  .post-content h3,
  .post-content h4 {
    font-weight: 700;
    margin-top: 2rem;
    margin-bottom: 1rem;
  }
  
  .post-content h2 {
    font-size: 1.75rem;
  }
  
  .post-content h3 {
    font-size: 1.5rem;
  }
  
  .post-content p {
    margin-bottom: 1.25rem;
  }
  
  .post-content img {
    max-width: 100%;
    height: auto;
    margin: 1.5rem 0;
  }
  
  .post-content blockquote {
    border-left: 4px solid var(--bs-primary);
    padding: 1rem 1.5rem;
    margin: 1.5rem 0;
    background-color: var(--bs-yellow);
    font-style: italic;
  }
  
  .post-content ul,
  .post-content ol {
    margin: 1rem 0 1rem 1.5rem;
  }
  
  .post-content li {
    margin-bottom: 0.5rem;
  }
  
  /* More Posts Section */
  .more-posts-section {
    margin-top: 4rem;
    padding-top: 3rem;
    border-top: 1px solid var(--bs-orange);
  }
  
  .more-posts-title {
    text-align: center;
    margin-bottom: 2.5rem;
  }
  
  .more-posts-title h2 {
    font-size: clamp(1.75rem, 4vw, 2.5rem);
    font-weight: 700;
    margin-bottom: 0.5rem;
  }
  
  .more-posts-title p {
    color: var(--bs-gray);
  }
  
  /* More Post Cards - Matching blog card style */
  .more-post-card {
    background: var(--bs-white);
    border: 1px solid var(--bs-orange);
    transition: all 0.3s ease;
    height: 100%;
    display: flex;
    flex-direction: column;
  }
  
  .more-post-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
  }
  
  .more-post-image {
    position: relative;
    overflow: hidden;
    background-color: var(--bs-yellow);
    aspect-ratio: 16 / 10;
  }
  
  .more-post-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
  }
  
  .more-post-card:hover .more-post-image img {
    transform: scale(1.05);
  }
  
  .more-post-category {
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
  
  .more-post-content {
    padding: 1.25rem;
    flex: 1;
    display: flex;
    flex-direction: column;
  }
  
  .more-post-meta {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    margin-bottom: 0.75rem;
    flex-wrap: wrap;
  }
  
  .more-post-category-text {
    color: var(--bs-primary);
    font-size: 0.7rem;
    font-weight: 600;
    letter-spacing: 0.06em;
    text-transform: uppercase;
  }
  
  .more-post-date {
    color: var(--bs-gray);
    font-size: 0.7rem;
    display: flex;
    align-items: center;
    gap: 0.25rem;
  }
  
  .more-post-date svg {
    width: 12px;
    height: 12px;
    stroke: var(--bs-gray);
  }
  
  .more-post-title {
    font-size: 1.125rem;
    font-weight: 700;
    margin-bottom: 0.75rem;
    line-height: 1.4;
  }
  
  .more-post-title a {
    color: var(--bs-black);
    text-decoration: none;
    transition: color 0.3s ease;
  }
  
  .more-post-title a:hover {
    color: var(--bs-primary);
  }
  
  .more-post-excerpt {
    color: var(--bs-gray);
    font-size: 0.875rem;
    line-height: 1.5;
    margin-bottom: 0;
  }
  
  .more-post-link {
    margin-top: 1rem;
    display: inline-flex;
    align-items: center;
    gap: 0.375rem;
    color: var(--bs-black);
    font-size: 0.8125rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    text-decoration: none;
    transition: color 0.3s ease;
  }
  
  .more-post-link:hover {
    color: var(--bs-primary);
  }
  
  .more-post-link svg {
    width: 14px;
    height: 14px;
    stroke: currentColor;
  }
  
  /* 404 Page Styling */
  .error-404 {
    text-align: center;
    padding: 4rem 2rem;
    background-color: var(--bs-yellow);
    margin: 2rem 0;
  }
  
  .error-404-code {
    font-size: 6rem;
    font-weight: 900;
    color: var(--bs-primary);
    margin-bottom: 1rem;
    line-height: 1;
  }
  
  .error-404-title {
    font-size: clamp(1.5rem, 4vw, 2rem);
    font-weight: 700;
    margin-bottom: 1rem;
  }
  
  .error-404-text {
    color: var(--bs-gray);
    margin-bottom: 2rem;
  }
  
  .error-404-btn {
    background-color: var(--bs-black);
    color: var(--bs-white);
    padding: 0.75rem 2rem;
    font-size: 0.875rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    text-decoration: none;
    display: inline-block;
    transition: all 0.3s ease;
    border: none;
  }
  
  .error-404-btn:hover {
    background-color: var(--bs-primary);
    color: var(--bs-white);
  }
  
  /* Responsive Adjustments */
  @media (max-width: 768px) {
    .post-banner {
      margin: 1.5rem 0;
    }
    
    .post-excerpt {
      font-size: 1rem;
    }
    
    .post-content {
      font-size: 0.9375rem;
    }
    
    .post-content h2 {
      font-size: 1.5rem;
    }
    
    .post-content h3 {
      font-size: 1.25rem;
    }
    
    .more-posts-section {
      margin-top: 2rem;
      padding-top: 2rem;
    }
    
    .more-post-content {
      padding: 1rem;
    }
    
    .more-post-title {
      font-size: 1rem;
    }
  }
</style>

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