<?php

declare(strict_types=1);

/**
 * Blog post card (homepage / blog listing).
 * Expects: $post (array), optional $showExcerpt (bool)
 */

if (!isset($post) || !is_array($post)) {
    return;
}

$showExcerpt = isset($showExcerpt) ? (bool) $showExcerpt : false;
$hasImage = !empty($post['image']);

?>
        <div class="col-lg-6 p-3">
          <a href="post.php?slug=<?= e((string) $post['slug']) ?>" class="text-decoration-none text-dark">
          <div class="post-item p-3 border rounded-5 h-100">
            <div class="row g-md-5">
              <?php if ($hasImage): ?>
              <div class="col-lg-5">
                <img src="<?= assetUrl((string) $post['image']) ?>" class="img-fluid rounded-4" alt="<?= e((string) $post['title']) ?>">
              </div>
              <?php endif; ?>
              <div class="col-lg-<?= $hasImage ? '7' : '12' ?>">
                <p class="text-uppercase text-muted mt-3 mb-2">
                  <?= e((string) $post['category']) ?> / <?= e(formatPostCardDate($post['created_at'])) ?>
                </p>
                <h3 class="h4 mb-2"><?= e((string) $post['title']) ?></h3>
                <?php if ($showExcerpt && !empty($post['excerpt'])): ?>
                <p class="postf mb-0"><?= e(textPreview((string) $post['excerpt'], 160)) ?></p>
                <?php endif; ?>
              </div>
            </div>
          </div>
          </a>
        </div>
