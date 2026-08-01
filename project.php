<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

$settings = getAllSettings();
require_once __DIR__ . '/includes/public-site-vars.php';

$projectId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$project = null;
$projectNotFound = false;

if ($projectId > 0) {
    $project = dbFetchOne(
        'SELECT * FROM projects WHERE id = :id LIMIT 1',
        ['id' => $projectId]
    );
}

if ($projectId <= 0 || $project === null) {
    $projectNotFound = true;
    header('HTTP/1.1 404 Not Found');
    $documentTitle = 'Project not found — ' . setting($settings, 'site_title', 'Syeda Atiqa Kanwal');
} else {
    $documentTitle = (string) $project['title'] . ' — ' . setting($settings, 'site_title', 'Syeda Atiqa Kanwal');
}

$moreProjects = [];
if (!$projectNotFound && $project !== null) {
    $currentId = (int) $project['id'];
    $category = isset($project['category']) ? (string) $project['category'] : '';

    $moreProjects = dbFetchAll(
        'SELECT id, title, category, description, image, is_for_sale, price
         FROM projects
         WHERE id != :id AND category = :category
         ORDER BY sort_order ASC, id ASC
         LIMIT 3',
        ['id' => $currentId, 'category' => $category]
    );

    if (count($moreProjects) < 3) {
        $needed = 3 - count($moreProjects);
        $moreProjects = array_merge(
            $moreProjects,
            dbFetchAll(
                'SELECT id, title, category, description, image, is_for_sale, price
                 FROM projects
                 WHERE id != :id AND category != :category
                 ORDER BY sort_order ASC, id ASC
                 LIMIT ' . (int) $needed,
                ['id' => $currentId, 'category' => $category]
            )
        );
    }
}

$activeNav = 'portfolio';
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


<main class="project-page">
  
  <?php if ($projectNotFound): ?>
  <div class="error-page">
    <div class="container">
      <div class="error-code">404</div>
      <h1 class="error-title">Project Not Found</h1>
      <p class="error-text">The project you're looking for doesn't exist or has been moved.</p>
      <a href="portfolio.php" class="error-btn">View All Projects</a>
    </div>
  </div>
  <?php else: 
    $title = isset($project['title']) ? (string) $project['title'] : '';
    $category = isset($project['category']) ? (string) $project['category'] : '';
    $imgPath = isset($project['image']) ? trim((string) $project['image']) : '';
    $forSale = projectIsForSale($project);
    $price = isset($project['price']) ? trim((string) $project['price']) : '';
    $fullDescription = isset($project['full_description']) ? trim((string) $project['full_description']) : '';
    $shortDescription = isset($project['description']) ? trim((string) $project['description']) : '';
    $problem = isset($project['problem']) ? trim((string) $project['problem']) : '';
    $solution = isset($project['solution']) ? trim((string) $project['solution']) : '';
    $results = isset($project['results']) ? trim((string) $project['results']) : '';
    $client = isset($project['client']) ? trim((string) $project['client']) : '';
    $projectRole = isset($project['project_role']) ? trim((string) $project['project_role']) : '';
    $duration = isset($project['duration']) ? trim((string) $project['duration']) : '';
    $projectUrl = isset($project['project_url']) ? trim((string) $project['project_url']) : '';
    $galleryPaths = parseProjectGallery(isset($project['gallery']) ? $project['gallery'] : '');
    $featuresList = parseProjectFeaturesList(isset($project['features']) ? $project['features'] : '');
    $techTags = parseProjectTechStackList(isset($project['tech_stack']) ? $project['tech_stack'] : '');
    $overviewText = $fullDescription !== '' ? $fullDescription : $shortDescription;
  ?>
  
  <!-- Hero Section with Background Image -->
  <div class="project-hero">
    <?php if ($imgPath !== ''): ?>
    <div class="project-hero-bg" style="background-image: url('<?= assetUrl($imgPath) ?>');"></div>
    <?php endif; ?>
    <div class="project-hero-content">
      <div class="project-hero-category"><?= e(projectCategoryLabel($category)) ?></div>
      <h1 class="project-hero-title"><?= e($title) ?></h1>
      <?php if ($shortDescription !== ''): ?>
      <p class="project-hero-description"><?= e($shortDescription) ?></p>
      <?php endif; ?>
    </div>
  </div>
  
  <!-- Back Navigation -->
  <div class="project-back-nav">
    <div class="container">
      <a href="portfolio.php" class="project-back-link">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M19 12H5M12 19l-7-7 7-7"/>
        </svg>
        Back to Portfolio
      </a>
    </div>
  </div>
  
  <!-- Main Content -->
  <div class="project-main">
    <div class="container">
      
      <!-- Project Stats -->
      <?php if ($client !== '' || $projectRole !== '' || $duration !== '' || $projectUrl !== ''): ?>
      <div class="project-stats">
        <?php if ($client !== ''): ?>
        <div class="project-stat">
          <div class="project-stat-label">Client</div>
          <p class="project-stat-value"><?= e($client) ?></p>
        </div>
        <?php endif; ?>
        <?php if ($projectRole !== ''): ?>
        <div class="project-stat">
          <div class="project-stat-label">My Role</div>
          <p class="project-stat-value"><?= e($projectRole) ?></p>
        </div>
        <?php endif; ?>
        <?php if ($duration !== ''): ?>
        <div class="project-stat">
          <div class="project-stat-label">Duration</div>
          <p class="project-stat-value"><?= e($duration) ?></p>
        </div>
        <?php endif; ?>
        <?php if ($projectUrl !== ''): ?>
        <div class="project-stat">
          <div class="project-stat-label">Live Project</div>
          <p class="project-stat-value">
            <a href="<?= e($projectUrl) ?>" target="_blank" rel="noopener noreferrer">Visit Website →</a>
          </p>
        </div>
        <?php endif; ?>
      </div>
      <?php endif; ?>
      
      <!-- For Sale Banner -->
      <?php if ($forSale && $price !== ''): ?>
      <div class="project-sale-banner">
        <div class="project-sale-info">
          <h3>This Project is Available for Purchase</h3>
          <p>Complete rights and source code included</p>
        </div>
        <div>
          <div class="project-sale-price"><?= e($price) ?></div>
        </div>
        <a href="<?= e(portfolioContactBuyUrl($title)) ?>" class="project-sale-btn">
          Inquire Now
        </a>
      </div>
      <?php endif; ?>
      
      <!-- Overview Section -->
      <?php if ($overviewText !== '' && ($shortDescription === '' || $overviewText !== $shortDescription)): ?>
      <div class="project-section">
        <h2 class="project-section-title">Project Overview</h2>
        <div class="project-section-content">
          <?= nl2br_e($overviewText) ?>
        </div>
      </div>
      <?php endif; ?>
      
      <!-- Problem Section -->
      <?php if ($problem !== ''): ?>
      <div class="project-section">
        <h2 class="project-section-title">The Challenge</h2>
        <div class="project-section-content">
          <?= nl2br_e($problem) ?>
        </div>
      </div>
      <?php endif; ?>
      
      <!-- Solution Section -->
      <?php if ($solution !== ''): ?>
      <div class="project-section">
        <h2 class="project-section-title">The Solution</h2>
        <div class="project-section-content">
          <?= nl2br_e($solution) ?>
        </div>
      </div>
      <?php endif; ?>
      
      <!-- Features Section -->
      <?php if ($featuresList !== []): ?>
      <div class="project-section">
        <h2 class="project-section-title">Key Features</h2>
        <ul class="project-features-grid">
          <?php foreach ($featuresList as $feature): ?>
          <li><?= e($feature) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
      <?php endif; ?>
      
      <!-- Tech Stack Section -->
      <?php if ($techTags !== []): ?>
      <div class="project-section">
        <h2 class="project-section-title">Technologies Used</h2>
        <div class="project-tech-stack">
          <?php foreach ($techTags as $tech): ?>
          <span class="project-tech-tag"><?= e($tech) ?></span>
          <?php endforeach; ?>
        </div>
      </div>
      <?php endif; ?>
      
      <!-- Results Section -->
      <?php if ($results !== ''): ?>
      <div class="project-section">
        <h2 class="project-section-title">Results & Impact</h2>
        <div class="project-section-content">
          <?= nl2br_e($results) ?>
        </div>
      </div>
      <?php endif; ?>
      
      <!-- Gallery Section -->
      <?php if ($galleryPaths !== []): ?>
      <div class="project-gallery">
        <h2 class="project-section-title">Project Gallery</h2>
        <div class="project-gallery-grid">
          <?php foreach ($galleryPaths as $index => $galleryPath): ?>
          <a href="<?= assetUrl($galleryPath) ?>" 
             class="project-gallery-item"
             data-lightbox="project-gallery"
             data-title="<?= e($title) . ' - Image ' . ($index + 1) ?>">
            <img src="<?= assetUrl($galleryPath) ?>" alt="<?= e($title) ?>" loading="lazy">
          </a>
          <?php endforeach; ?>
        </div>
      </div>
      <?php endif; ?>
      
    </div>
  </div>
  
  <!-- More Projects Section -->
  <?php if ($moreProjects !== []): ?>
  <div class="more-projects">
    <div class="container">
      <div class="more-projects-header">
        <h2>More Projects</h2>
        <p>Explore similar work from my portfolio</p>
      </div>
      <div class="more-projects-grid">
        <?php foreach ($moreProjects as $moreProject): 
          $moreTitle = isset($moreProject['title']) ? (string) $moreProject['title'] : '';
          $moreDesc = isset($moreProject['description']) ? trim((string) $moreProject['description']) : '';
          $moreImage = isset($moreProject['image']) ? trim((string) $moreProject['image']) : '';
          $moreCategory = isset($moreProject['category']) ? (string) $moreProject['category'] : '';
        ?>
        <a href="project.php?id=<?= (int) $moreProject['id'] ?>" class="more-project-card">
          <?php if ($moreImage !== ''): ?>
          <div class="more-project-image">
            <img src="<?= assetUrl($moreImage) ?>" alt="<?= e($moreTitle) ?>" loading="lazy">
          </div>
          <?php endif; ?>
          <div class="more-project-content">
            <div class="more-project-category"><?= e(projectCategoryLabel($moreCategory)) ?></div>
            <h3 class="more-project-title"><?= e($moreTitle) ?></h3>
            <?php if ($moreDesc !== ''): ?>
            <p class="more-project-description"><?= e(textPreview($moreDesc, 80)) ?></p>
            <?php endif; ?>
          </div>
        </a>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
  <?php endif; ?>
  
  <?php endif; ?>
</main>

<?php require_once __DIR__ . '/includes/site-footer.php'; ?>
<?php require_once __DIR__ . '/includes/site-scripts.php'; ?>