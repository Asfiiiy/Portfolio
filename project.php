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

<style>
  /* Professional Single Project Page Styles */
  
  /* Reset spacing */
  .project-page {
    background: var(--bs-white);
  }
  
  /* Hero Section */
  .project-hero {
    position: relative;
    background: var(--bs-black);
    min-height: 60vh;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
  }
  
  .project-hero-bg {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    opacity: 0.4;
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    filter: blur(8px);
    transform: scale(1.1);
  }
  
  .project-hero-content {
    position: relative;
    z-index: 2;
    text-align: center;
    color: var(--bs-white);
    padding: 4rem 2rem;
    max-width: 900px;
    margin: 0 auto;
  }
  
  .project-hero-category {
    display: inline-block;
    background: var(--bs-primary);
    color: var(--bs-white);
    padding: 0.25rem 1rem;
    font-size: 0.7rem;
    font-weight: 600;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    margin-bottom: 1.5rem;
    border-radius: 30px;
  }
  
  .project-hero-title {
    font-size: clamp(2.5rem, 6vw, 4.5rem);
    font-weight: 800;
    line-height: 1.2;
    margin-bottom: 1.5rem;
    letter-spacing: -0.02em;
  }
  
  .project-hero-description {
    font-size: 1.125rem;
    line-height: 1.6;
    opacity: 0.9;
    max-width: 700px;
    margin: 0 auto;
  }
  
  /* Back Navigation */
  .project-back-nav {
    background: var(--bs-white);
    border-bottom: 1px solid var(--bs-orange);
    padding: 1rem 0;
  }
  
  .project-back-link {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    color: var(--bs-black);
    font-size: 0.875rem;
    font-weight: 500;
    text-decoration: none;
    transition: all 0.3s ease;
  }
  
  .project-back-link:hover {
    color: var(--bs-primary);
    transform: translateX(-5px);
  }
  
  .project-back-link svg {
    width: 18px;
    height: 18px;
    stroke: currentColor;
  }
  
  /* Main Content */
  .project-main {
    padding: 4rem 0;
  }
  
  /* Project Stats Grid */
  .project-stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 2rem;
    margin-bottom: 4rem;
    padding-bottom: 2rem;
    border-bottom: 1px solid var(--bs-orange);
  }
  
  .project-stat {
    text-align: center;
  }
  
  .project-stat-label {
    font-size: 0.7rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.1em;
    color: var(--bs-primary);
    margin-bottom: 0.5rem;
  }
  
  .project-stat-value {
    font-size: 1rem;
    font-weight: 500;
    color: var(--bs-black);
    margin: 0;
  }
  
  .project-stat-value a {
    color: var(--bs-black);
    text-decoration: none;
    transition: color 0.3s ease;
  }
  
  .project-stat-value a:hover {
    color: var(--bs-primary);
  }
  
  /* For Sale Banner */
  .project-sale-banner {
    background: linear-gradient(135deg, var(--bs-primary) 0%, var(--bs-black) 100%);
    color: var(--bs-white);
    padding: 2rem;
    margin-bottom: 3rem;
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 1.5rem;
  }
  
  .project-sale-info h3 {
    font-size: 1.5rem;
    font-weight: 700;
    margin-bottom: 0.5rem;
  }
  
  .project-sale-info p {
    opacity: 0.9;
    margin: 0;
  }
  
  .project-sale-price {
    font-size: 2rem;
    font-weight: 800;
  }
  
  .project-sale-btn {
    background: var(--bs-white);
    color: var(--bs-black);
    padding: 0.75rem 2rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    text-decoration: none;
    transition: all 0.3s ease;
    border: none;
    display: inline-block;
  }
  
  .project-sale-btn:hover {
    background: var(--bs-black);
    color: var(--bs-white);
    transform: translateY(-2px);
  }
  
  /* Content Sections */
  .project-section {
    margin-bottom: 3rem;
  }
  
  .project-section-title {
    font-size: 1.75rem;
    font-weight: 700;
    margin-bottom: 1.5rem;
    position: relative;
    padding-bottom: 0.75rem;
  }
  
  .project-section-title::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 60px;
    height: 3px;
    background: var(--bs-primary);
  }
  
  .project-section-content {
    color: var(--bs-gray);
    line-height: 1.8;
    font-size: 1rem;
  }
  
  .project-section-content p {
    margin-bottom: 1rem;
  }
  
  /* Features Grid */
  .project-features-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 1rem;
    list-style: none;
    padding: 0;
    margin: 0;
  }
  
  .project-features-grid li {
    padding: 0.75rem 0;
    padding-left: 1.5rem;
    position: relative;
    color: var(--bs-gray);
  }
  
  .project-features-grid li::before {
    content: '✓';
    position: absolute;
    left: 0;
    color: var(--bs-primary);
    font-weight: bold;
  }
  
  /* Tech Stack Tags */
  .project-tech-stack {
    display: flex;
    flex-wrap: wrap;
    gap: 0.75rem;
    margin-top: 1rem;
  }
  
  .project-tech-tag {
    background: var(--bs-orange);
    color: var(--bs-black);
    padding: 0.5rem 1.25rem;
    font-size: 0.875rem;
    font-weight: 500;
    border-radius: 30px;
    transition: all 0.3s ease;
  }
  
  .project-tech-tag:hover {
    background: var(--bs-primary);
    color: var(--bs-white);
    transform: translateY(-2px);
  }
  
  /* Gallery */
  .project-gallery {
    margin: 3rem 0;
  }
  
  .project-gallery-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 1.5rem;
  }
  
  .project-gallery-item {
    position: relative;
    overflow: hidden;
    border-radius: 8px;
    cursor: pointer;
    aspect-ratio: 4 / 3;
  }
  
  .project-gallery-item img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
  }
  
  .project-gallery-item:hover img {
    transform: scale(1.05);
  }
  
  .project-gallery-item::after {
    content: '🔍';
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%) scale(0);
    background: rgba(0,0,0,0.8);
    color: white;
    width: 50px;
    height: 50px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    transition: transform 0.3s ease;
    pointer-events: none;
  }
  
  .project-gallery-item:hover::after {
    transform: translate(-50%, -50%) scale(1);
  }
  
  /* More Projects Section */
  .more-projects {
    background: var(--bs-yellow);
    padding: 4rem 0;
    margin-top: 4rem;
  }
  
  .more-projects-header {
    text-align: center;
    margin-bottom: 3rem;
  }
  
  .more-projects-header h2 {
    font-size: 2rem;
    font-weight: 700;
    margin-bottom: 0.5rem;
  }
  
  .more-projects-header p {
    color: var(--bs-gray);
  }
  
  .more-projects-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
    gap: 2rem;
  }
  
  .more-project-card {
    background: var(--bs-white);
    text-decoration: none;
    transition: all 0.3s ease;
    display: block;
    overflow: hidden;
  }
  
  .more-project-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 40px rgba(0,0,0,0.1);
  }
  
  .more-project-image {
    aspect-ratio: 16 / 10;
    overflow: hidden;
    background: var(--bs-orange);
  }
  
  .more-project-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
  }
  
  .more-project-card:hover .more-project-image img {
    transform: scale(1.05);
  }
  
  .more-project-content {
    padding: 1.5rem;
  }
  
  .more-project-category {
    color: var(--bs-primary);
    font-size: 0.7rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    margin-bottom: 0.5rem;
  }
  
  .more-project-title {
    font-size: 1.25rem;
    font-weight: 700;
    color: var(--bs-black);
    margin-bottom: 0.75rem;
  }
  
  .more-project-description {
    color: var(--bs-gray);
    font-size: 0.875rem;
    line-height: 1.5;
    margin-bottom: 0;
  }
  
  /* 404 Page */
  .error-page {
    min-height: 60vh;
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    padding: 4rem 2rem;
  }
  
  .error-code {
    font-size: 6rem;
    font-weight: 900;
    color: var(--bs-primary);
    line-height: 1;
    margin-bottom: 1rem;
  }
  
  .error-title {
    font-size: 1.5rem;
    font-weight: 700;
    margin-bottom: 1rem;
  }
  
  .error-text {
    color: var(--bs-gray);
    margin-bottom: 2rem;
  }
  
  .error-btn {
    background: var(--bs-black);
    color: var(--bs-white);
    padding: 0.75rem 2rem;
    text-decoration: none;
    display: inline-block;
    transition: all 0.3s ease;
  }
  
  .error-btn:hover {
    background: var(--bs-primary);
    color: var(--bs-white);
  }
  
  /* Responsive */
  @media (max-width: 768px) {
    .project-hero {
      min-height: 50vh;
    }
    
    .project-hero-content {
      padding: 2rem 1.5rem;
    }
    
    .project-main {
      padding: 2rem 0;
    }
    
    .project-stats {
      gap: 1rem;
      margin-bottom: 2rem;
    }
    
    .project-section-title {
      font-size: 1.5rem;
    }
    
    .project-sale-banner {
      flex-direction: column;
      text-align: center;
    }
    
    .more-projects-grid {
      gap: 1rem;
    }
  }
</style>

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