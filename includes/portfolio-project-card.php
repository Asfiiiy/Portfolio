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

?>
          <div class="col mb-4 portfolio-item <?= e($filterClass) ?>" data-portfolio-category="<?= e($categorySlug) ?>">
            <div class="portfolio-card h-100">
              <?php if ($isFeatured): ?>
              <span class="portfolio-featured-badge">Featured</span>
              <?php endif; ?>
              <?php if ($imgPath !== ''): ?>
              <a href="<?= assetUrl($imgPath) ?>" class="portfolio-card-image d-block"
                data-lightbox="<?= e($lightboxGroup) ?>" data-title="<?= e($title) ?>"
                title="<?= e($title) ?>">
                <img src="<?= assetUrl($imgPath) ?>" class="img-fluid rounded-4 w-100" alt="<?= e($title) ?>">
              </a>
              <?php endif; ?>
              <div class="portfolio-card-actions mt-3">
                <a href="project.php?id=<?= (int) $project['id'] ?>" class="btn btn-primary btn-sm rounded-4 text-uppercase text-decoration-none">
                  View Details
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
