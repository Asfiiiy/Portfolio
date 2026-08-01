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
$page_title = 'Work — Atiqa | AI Engineer';
$page_description = 'Featured AI engineering projects — RAG systems, automation pipelines, LLM apps, and full-stack platforms.';
$page_og_title = $page_title;
$page_og_desc = $page_description;
$documentTitle = $page_title;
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
      <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
        <?php foreach ($projects as $project): ?>
        <?php require __DIR__ . '/includes/portfolio-project-card.php'; ?>
        <?php endforeach; ?>
      </div>
    </div>
    <?php endif; ?>
  </div>
</section>

<?php require_once __DIR__ . '/includes/site-footer.php'; ?>
<?php require_once __DIR__ . '/includes/site-scripts.php'; ?>