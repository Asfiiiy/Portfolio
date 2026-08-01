<?php

declare(strict_types=1);

/**
 * Single portfolio grid card.
 * Expects: $project (array), optional $filterClass (string)
 */

if (!isset($project) || !is_array($project)) {
    return;
}

if (!isset($filterClass) || $filterClass === '') {
    $filterClass = portfolioFilterClass(isset($project['category']) ? (string) $project['category'] : '');
}

$categorySlug = isset($project['category']) ? trim((string) $project['category']) : '';
$isFeatured = isset($project['featured']) && (int) $project['featured'] === 1;
$imgPath = isset($project['image']) ? trim((string) $project['image']) : '';
$lightboxGroup = 'portfolio-' . (int) $project['id'];
$forSale = projectIsForSale($project);
$price = isset($project['price']) ? trim((string) $project['price']) : '';
$title = isset($project['title']) ? (string) $project['title'] : '';
$description = isset($project['description']) ? trim((string) $project['description']) : '';
$techStack = isset($project['tech_stack']) ? trim((string) $project['tech_stack']) : '';
$techParts = [];
if ($techStack !== '') {
    $techParts = preg_split('/\s*[·|,]\s*/u', $techStack) ?: [];
    $techParts = array_values(array_filter(array_map('trim', $techParts), static function ($part) {
        return $part !== '';
    }));
}

$stockImage = $imgPath === ''
    || (bool) preg_match('#(^|/)(images/)?(illustration-\d+|portfolio-image-\d+)\.(jpe?g|png|webp|gif)$#i', $imgPath);

$placeholderGradients = [
    'ai-rag' => ['#3B82F6', '#06B6D4'],
    'full-stack-saas' => ['#6366F1', '#8B5CF6'],
    'edtech' => ['#0EA5E9', '#38BDF8'],
    'automation' => ['#10B981', '#34D399'],
    'machine-learning' => ['#F59E0B', '#FBBF24'],
    'seo-web-product' => ['#EC4899', '#F472B6'],
];
$gradient = $placeholderGradients[$categorySlug] ?? ['#3B82F6', '#06B6D4'];
$placeholderStyle = 'background: linear-gradient(135deg, ' . $gradient[0] . ', ' . $gradient[1] . ');';

$placeholderSvg = sprintf(
    '<svg xmlns="http://www.w3.org/2000/svg" width="1200" height="675" viewBox="0 0 1200 675">'
    . '<defs><linearGradient id="g" x1="0%%" y1="0%%" x2="100%%" y2="100%%">'
    . '<stop offset="0%%" stop-color="%s"/><stop offset="100%%" stop-color="%s"/>'
    . '</linearGradient></defs>'
    . '<rect width="1200" height="675" fill="url(#g)"/>'
    . '<text x="600" y="340" fill="rgba(255,255,255,0.92)" font-family="Arial,sans-serif" font-size="48" font-weight="700" text-anchor="middle">%s</text>'
    . '</svg>',
    $gradient[0],
    $gradient[1],
    htmlspecialchars($title !== '' ? $title : 'Project', ENT_QUOTES | ENT_XML1, 'UTF-8')
);
$placeholderLightboxUrl = 'data:image/svg+xml,' . rawurlencode($placeholderSvg);

?>
          <div class="col mb-4 portfolio-item <?= e($filterClass) ?>" data-portfolio-category="<?= e($categorySlug) ?>">
            <div class="portfolio-card h-100">
              <?php if ($isFeatured): ?>
              <span class="portfolio-featured-badge">Featured</span>
              <?php endif; ?>
              <?php if (!$stockImage): ?>
              <a href="<?= assetUrl($imgPath) ?>" class="portfolio-card-image d-block"
                data-lightbox="<?= e($lightboxGroup) ?>" data-title="<?= e($title) ?>"
                title="<?= e($title) ?>">
                <img src="<?= assetUrl($imgPath) ?>" class="img-fluid rounded-4 w-100" alt="<?= e($title) ?>">
              </a>
              <?php else: ?>
              <a href="<?= e($placeholderLightboxUrl) ?>" class="portfolio-card-image d-block"
                data-lightbox="<?= e($lightboxGroup) ?>" data-title="<?= e($title) ?>"
                title="<?= e($title) ?>">
                <div class="project-img-placeholder" style="<?= e($placeholderStyle) ?>">
                  <span><?= e($title !== '' ? $title : 'Project') ?></span>
                </div>
              </a>
              <?php endif; ?>
              <?php if ($title !== ''): ?>
              <h3 class="portfolio-card-title"><?= e($title) ?></h3>
              <?php endif; ?>
              <?php if ($description !== ''): ?>
              <p class="portfolio-card-desc"><?= e($description) ?></p>
              <?php endif; ?>
              <?php if ($techParts !== []): ?>
              <div class="tech-stack-badges">
                <?php foreach ($techParts as $tech): ?>
                <span class="tech-badge"><?= e($tech) ?></span>
                <?php endforeach; ?>
              </div>
              <?php endif; ?>
              <div class="portfolio-card-actions mt-3">
                <a href="project.php?id=<?= (int) $project['id'] ?>" class="btn btn-primary btn-sm rounded-4 text-uppercase text-decoration-none">
                  View Case Study
                </a>
                <?php if ($forSale): ?>
                <a href="<?= e(portfolioContactBuyUrl($title)) ?>" class="btn btn-outline-dark btn-sm rounded-4 text-uppercase text-decoration-none">
                  Contact to Buy
                </a>
                <?php endif; ?>
              </div>
              <?php if ($forSale): ?>
              <div class="portfolio-sale-meta mt-2">
                <span class="portfolio-sale-badge">For Sale</span>
                <?php if ($price !== ''): ?>
                <p class="portfolio-sale-price mb-0"><?= e($price) ?></p>
                <?php endif; ?>
              </div>
              <?php endif; ?>
            </div>
          </div>
