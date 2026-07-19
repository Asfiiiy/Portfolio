<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

$settings = getAllSettings();
require_once __DIR__ . '/includes/public-site-vars.php';

$categorySlug = '';

if (isset($PORTFOLIO_CATEGORY) && $PORTFOLIO_CATEGORY !== '') {
    $categorySlug = resolveProjectCategoryKey($PORTFOLIO_CATEGORY);
} elseif (isset($_GET['category']) && trim((string) $_GET['category']) !== '') {
    $categorySlug = resolveProjectCategoryKey(trim((string) $_GET['category']));
}

$portfolioIntro = setting($settings, 'portfolio_intro', setting($settings, 'about_intro', ''));
$categoryPages = portfolioCategoryPages();
$activeCategorySlug = $categorySlug;

if ($categorySlug !== '') {
    $projects = dbFetchAll(
        'SELECT * FROM projects WHERE category = :category ORDER BY sort_order ASC, id ASC',
        ['category' => $categorySlug]
    );
    $pageHeading = projectCategoryLabel($categorySlug);
} else {
    $projects = dbFetchAll('SELECT * FROM projects ORDER BY sort_order ASC, id ASC');
    $pageHeading = 'All Works';
}

$activeNav = 'portfolio';
$documentTitle = $pageHeading . ' — ' . setting($settings, 'site_title', 'Syeda Atiqa Kanwal');
$includeSwiperCss = false;
$includeLightboxCss = true;
$includeSwiperJs = false;
$includeLightboxJs = true;
$includeIsotopeJs = false;
$includeMainJs = false;

require_once __DIR__ . '/includes/site-head.php';
require_once __DIR__ . '/includes/site-svg-icons.php';
require_once __DIR__ . '/includes/site-header.php';

?>

<!-- Additional Portfolio Page Styles -->
<style>
  /* Portfolio Page Specific Styles - Matching your design system */
  
  /* Hero Section */
  .portfolio-hero {
    background-color: var(--bs-yellow) !important;
    position: relative;
    margin-bottom: 0;
  }
  
  .portfolio-hero-content {
    padding: 4rem 2rem;
  }
  
  /* Back to Home Link */
  .portfolio-back-link {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    color: var(--bs-gray);
    font-size: 0.875rem;
    text-decoration: none;
    transition: all 0.3s ease;
    margin-bottom: 1rem;
  }
  
  .portfolio-back-link:hover {
    color: var(--bs-primary);
  }
  
  .portfolio-back-link svg {
    width: 16px;
    height: 16px;
    stroke: currentColor;
  }
  
  /* Portfolio Intro Text */
  .portfolio-intro {
    max-width: 700px;
    margin: 0 auto;
    color: var(--bs-gray);
    font-size: 1rem;
    line-height: 1.6;
  }
  
  /* Category Filter Buttons - Using your btn-primary styles */
  .portfolio-filter-btn {
    background-color: var(--bs-orange);
    color: var(--bs-black);
    padding: 0.5rem 1.5rem;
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
  
  .portfolio-filter-btn:hover {
    background-color: var(--bs-black);
    color: var(--bs-white);
  }
  
  .portfolio-filter-btn.is-checked {
    background-color: var(--bs-black);
    color: var(--bs-white);
  }
  
  /* Portfolio Grid */
  .portfolio-grid {
    margin-top: 2rem;
    margin-bottom: 2rem;
  }
  
  /* Portfolio Card - Modern Design */
  .portfolio-card {
    position: relative;
    display: block;
    text-decoration: none;
    overflow: hidden;
    margin-bottom: 1.5rem;
    background: var(--bs-white);
    transition: all 0.4s ease;
  }
  
  .portfolio-card-inner {
    position: relative;
    overflow: hidden;
    background-color: var(--bs-yellow);
  }
  
  .portfolio-card-image {
    position: relative;
    overflow: hidden;
    aspect-ratio: 4 / 3;
  }
  
  .portfolio-card-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.6s ease;
  }
  
  .portfolio-card:hover .portfolio-card-image img {
    transform: scale(1.08);
  }
  
  /* Overlay Effect */
  .portfolio-card-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(
      to top,
      rgba(0, 0, 0, 0.85) 0%,
      rgba(0, 0, 0, 0.4) 50%,
      rgba(0, 0, 0, 0) 100%
    );
    opacity: 0;
    transition: opacity 0.4s ease;
    display: flex;
    flex-direction: column;
    justify-content: flex-end;
    padding: 1.5rem;
  }
  
  .portfolio-card:hover .portfolio-card-overlay {
    opacity: 1;
  }
  
  .portfolio-card-title {
    color: var(--bs-white);
    font-size: 1.125rem;
    font-weight: 700;
    margin-bottom: 0.5rem;
    transform: translateY(20px);
    transition: transform 0.4s ease;
  }
  
  .portfolio-card-category {
    color: var(--bs-primary);
    font-size: 0.7rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    transform: translateY(20px);
    transition: transform 0.4s ease 0.05s;
  }
  
  .portfolio-card:hover .portfolio-card-title,
  .portfolio-card:hover .portfolio-card-category {
    transform: translateY(0);
  }
  
  /* For Sale Badge */
  .portfolio-card-badge {
    position: absolute;
    top: 1rem;
    right: 1rem;
    background-color: var(--bs-primary);
    color: var(--bs-white);
    padding: 0.25rem 0.75rem;
    font-size: 0.7rem;
    font-weight: 700;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    z-index: 2;
    border-radius: 0;
  }
  
  /* No Projects Empty State */
  .portfolio-empty-state {
    text-align: center;
    padding: 4rem 2rem;
    background-color: var(--bs-yellow);
    margin: 2rem 0;
  }
  
  .portfolio-empty-icon {
    font-size: 3rem;
    margin-bottom: 1rem;
  }
  
  .portfolio-empty-title {
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--bs-black);
    margin-bottom: 0.5rem;
  }
  
  .portfolio-empty-text {
    color: var(--bs-gray);
  }
  
  /* Lightbox Customization */
  .lightbox-overlay {
    background: rgba(0, 0, 0, 0.92);
  }
  
  .lightbox-caption {
    background: linear-gradient(to top, rgba(0,0,0,0.8), transparent);
    color: var(--bs-white);
    padding: 1rem;
  }
  
  /* Responsive Grid Adjustments */
  @media (max-width: 991.98px) {
    .portfolio-grid .row-cols-lg-3 {
      --bs-columns: 3;
    }
  }
  
  @media (max-width: 767.98px) {
    .portfolio-hero-content {
      padding: 2.5rem 1.5rem;
    }
    
    .portfolio-hero-content h1 {
      font-size: 2rem;
    }
    
    .portfolio-filter-btn {
      padding: 0.375rem 1rem;
      font-size: 0.6875rem;
    }
    
    .portfolio-grid {
      margin-top: 1rem;
    }
    
    .portfolio-card-overlay {
      padding: 1rem;
    }
    
    .portfolio-card-title {
      font-size: 0.875rem;
    }
    
    .portfolio-card-category {
      font-size: 0.625rem;
    }
  }
  
  @media (max-width: 575.98px) {
    .portfolio-grid .row-cols-2 {
      --bs-columns: 2;
    }
    
    .portfolio-card-badge {
      top: 0.75rem;
      right: 0.75rem;
      padding: 0.2rem 0.5rem;
      font-size: 0.625rem;
    }
  }
  
  /* Animation for grid items */
  @keyframes fadeInUp {
    from {
      opacity: 0;
      transform: translateY(30px);
    }
    to {
      opacity: 1;
      transform: translateY(0);
    }
  }
  
  .portfolio-card {
    animation: fadeInUp 0.6s ease forwards;
    opacity: 0;
  }
  
  /* Stagger animation for cards */
  .portfolio-card:nth-child(1) { animation-delay: 0.05s; }
  .portfolio-card:nth-child(2) { animation-delay: 0.1s; }
  .portfolio-card:nth-child(3) { animation-delay: 0.15s; }
  .portfolio-card:nth-child(4) { animation-delay: 0.2s; }
  .portfolio-card:nth-child(5) { animation-delay: 0.25s; }
  .portfolio-card:nth-child(6) { animation-delay: 0.3s; }
  .portfolio-card:nth-child(7) { animation-delay: 0.35s; }
  .portfolio-card:nth-child(8) { animation-delay: 0.4s; }
  .portfolio-card:nth-child(9) { animation-delay: 0.45s; }
  .portfolio-card:nth-child(10) { animation-delay: 0.5s; }
  .portfolio-card:nth-child(11) { animation-delay: 0.55s; }
  .portfolio-card:nth-child(12) { animation-delay: 0.6s; }

  .portfolio-grid-card {
    margin-bottom: 1.5rem;
  }

  .portfolio-card-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
    justify-content: center;
    padding: 0 0.25rem 0.5rem;
  }

  .portfolio-card-actions .btn {
    font-size: 0.6875rem;
    font-weight: 600;
    letter-spacing: 0.06em;
  }

  .portfolio-grid-sale {
    text-align: center;
    margin-top: 0.5rem;
  }

  .portfolio-grid-sale .portfolio-sale-badge {
    display: inline-block;
    background-color: var(--bs-primary);
    color: var(--bs-white);
    padding: 0.25rem 0.75rem;
    font-size: 0.65rem;
    font-weight: 700;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    margin-bottom: 0.35rem;
  }

  .portfolio-grid-sale .portfolio-sale-price {
    font-weight: 700;
    font-size: 0.9375rem;
    margin: 0 0 0.5rem;
    color: var(--bs-black);
  }
</style>

<section class="portfolio-page">
  <!-- Hero Section -->
  <div class="portfolio-hero">
    <div class="container">
      <div class="portfolio-hero-content text-center">
        <a href="index.php" class="portfolio-back-link">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M3 12L12 3L21 12M5 10V19H9V14H15V19H19V10L12 5L5 10Z"/>
          </svg>
          Back to Home
        </a>
        <h1 class="display-3 mb-3"><?= e($pageHeading) ?></h1>
        <?php if ($portfolioIntro !== '' && $categorySlug === ''): ?>
        <p class="portfolio-intro"><?= nl2br_e($portfolioIntro) ?></p>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <div class="container py-5">
    <!-- Category Filters -->
    <div id="filters" class="button-group d-flex flex-wrap gap-3 justify-content-center pb-4">
      <a href="portfolio.php" class="portfolio-filter-btn<?= $activeCategorySlug === '' ? ' is-checked' : '' ?>">
        All Works
      </a>
      <?php foreach ($categoryPages as $slug => $pageFile): ?>
      <a href="<?= e($pageFile) ?>" class="portfolio-filter-btn<?= $activeCategorySlug === $slug ? ' is-checked' : '' ?>">
        <?= e(projectCategoryLabel($slug)) ?>
      </a>
      <?php endforeach; ?>
    </div>

    <!-- Portfolio Grid -->
    <?php if ($projects === []): ?>
    <div class="portfolio-empty-state">
      <div class="portfolio-empty-icon">🎨</div>
      <h3 class="portfolio-empty-title">No works yet</h3>
      <p class="portfolio-empty-text">No portfolio items available in this category yet.</p>
      <?php if ($activeCategorySlug !== ''): ?>
      <a href="portfolio.php" class="portfolio-filter-btn is-checked mt-3 d-inline-block">
        View all works
      </a>
      <?php endif; ?>
    </div>
    <?php else: ?>
    <div class="portfolio-grid">
      <div class="row row-cols-2 row-cols-lg-3 row-cols-xl-4 g-4">
        <?php foreach ($projects as $project): ?>
        <?php
        $cardTitle = isset($project['title']) ? (string) $project['title'] : '';
        $cardImage = isset($project['image']) ? trim((string) $project['image']) : '';
        $cardDesc = isset($project['description']) ? trim((string) $project['description']) : '';
        $cardForSale = projectIsForSale($project);
        $cardPrice = isset($project['price']) ? trim((string) $project['price']) : '';
        $lightboxTitle = $cardTitle;
        if ($cardDesc !== '') {
            $lightboxTitle .= ' — ' . $cardDesc;
        }
        ?>
        <div class="col">
          <div class="portfolio-grid-card">
            <?php if ($cardImage !== ''): ?>
            <a href="<?= assetUrl($cardImage) ?>"
               data-lightbox="portfolio"
               data-title="<?= e($lightboxTitle) ?>"
               class="portfolio-card">
              <div class="portfolio-card-inner">
                <div class="portfolio-card-image">
                  <img src="<?= assetUrl($cardImage) ?>"
                       alt="<?= e($cardTitle) ?>"
                       loading="lazy">
                </div>
                <?php if ($cardForSale): ?>
                <div class="portfolio-card-badge">For Sale</div>
                <?php endif; ?>
                <div class="portfolio-card-overlay">
                  <h3 class="portfolio-card-title"><?= e($cardTitle) ?></h3>
                  <div class="portfolio-card-category">
                    <?= e(projectCategoryLabel(isset($project['category']) ? (string) $project['category'] : '')) ?>
                  </div>
                </div>
              </div>
            </a>
            <?php endif; ?>
            <div class="portfolio-card-actions">
              <a href="project.php?id=<?= (int) $project['id'] ?>" class="btn btn-primary btn-sm rounded-4 text-uppercase text-decoration-none">
                View Details
              </a>
              <?php if ($cardForSale): ?>
              <a href="<?= e(portfolioContactBuyUrl($cardTitle)) ?>" class="btn btn-outline-dark btn-sm rounded-4 text-uppercase text-decoration-none">
                Contact to Buy
              </a>
              <?php endif; ?>
            </div>
            <?php if ($cardForSale): ?>
            <div class="portfolio-grid-sale">
              <?php if ($cardPrice !== ''): ?>
              <p class="portfolio-sale-price"><?= e($cardPrice) ?></p>
              <?php endif; ?>
            </div>
            <?php endif; ?>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
    <?php endif; ?>
  </div>
</section>

<?php require_once __DIR__ . '/includes/site-footer.php'; ?>
<?php require_once __DIR__ . '/includes/site-scripts.php'; ?>