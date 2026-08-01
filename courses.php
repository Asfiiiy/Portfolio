<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

$typeFilter = '';
if (isset($_GET['type'])) {
    $rawType = strtolower(trim((string) $_GET['type']));
    if ($rawType === 'course' || $rawType === 'ebook') {
        $typeFilter = $rawType;
    }
}

$returnPath = 'courses.php';
if ($typeFilter !== '') {
    $returnPath .= '?type=' . rawurlencode($typeFilter);
}

handleCourseEnrollmentSubmission($returnPath);

$settings = getAllSettings();
require_once __DIR__ . '/includes/public-site-vars.php';

$learningItems = getPublishedLearningItems($typeFilter);
$allItemsForSelect = getPublishedLearningItems('');
$preselectId = isset($_GET['enroll']) ? (int) $_GET['enroll'] : 0;
if ($preselectId < 1 && isset($_POST['learning_item_id'])) {
    $preselectId = (int) $_POST['learning_item_id'];
}

$enrollFlash = getFlash();
$activeNav = 'courses';
$page_title = 'Courses & E-books — Atiqa | AI Engineer';
$page_description = 'Self-enroll in free AI engineering courses and e-books — RAG, LLM apps, n8n automation, and career guides.';
$page_og_title = $page_title;
$page_og_desc = $page_description;
$documentTitle = $page_title;
$includeSwiperCss = false;
$includeLightboxCss = false;
$includeSwiperJs = false;
$includeLightboxJs = false;
$includeIsotopeJs = false;
$includeMainJs = false;

require_once __DIR__ . '/includes/site-head.php';
require_once __DIR__ . '/includes/site-svg-icons.php';
require_once __DIR__ . '/includes/site-header.php';

$filterBase = 'courses.php';

?>

<section class="learn-page">
  <div class="learn-hero">
    <div class="learn-hero-glow" aria-hidden="true"></div>
    <div class="container">
      <div class="learn-hero-content">
        <p class="learn-brand">Atiqa.</p>
        <h1 class="learn-title">Courses &amp; E-books</h1>
        <p class="learn-lead">
          Practical AI engineering materials you can enroll in yourself — courses and downloadable guides from real client work.
        </p>
        <div class="learn-hero-actions">
          <a class="btn btn-primary" href="#catalogue">Browse catalogue</a>
          <a class="btn btn-outline-light learn-btn-ghost" href="#enroll">Enroll now</a>
        </div>
      </div>
    </div>
  </div>

  <div id="catalogue" class="learn-catalogue">
    <div class="container">
      <div class="learn-section-head">
        <h2>Catalogue</h2>
        <p>Filter by type, then enroll to unlock access details.</p>
      </div>

      <div class="learn-filters button-group d-flex flex-wrap gap-3 justify-content-center pb-4">
        <a href="<?= e($filterBase) ?>#catalogue" class="portfolio-filter-btn<?= $typeFilter === '' ? ' is-checked' : '' ?>">All</a>
        <a href="<?= e($filterBase) ?>?type=course#catalogue" class="portfolio-filter-btn<?= $typeFilter === 'course' ? ' is-checked' : '' ?>">Courses</a>
        <a href="<?= e($filterBase) ?>?type=ebook#catalogue" class="portfolio-filter-btn<?= $typeFilter === 'ebook' ? ' is-checked' : '' ?>">E-books</a>
      </div>

      <?php if ($learningItems === []): ?>
      <div class="learn-empty">
        <h3>Nothing published yet</h3>
        <p>Check back soon for new courses and e-books.</p>
      </div>
      <?php else: ?>
      <ul class="learn-grid">
        <?php foreach ($learningItems as $index => $item): ?>
        <?php
          $itemId = (int) ($item['id'] ?? 0);
          $itemType = (string) ($item['item_type'] ?? 'course');
          $typeLabel = $itemType === 'ebook' ? 'E-book' : 'Course';
          $price = trim((string) ($item['price_label'] ?? 'Free'));
          $isFree = $price === '' || strcasecmp($price, 'Free') === 0;
          $cover = trim((string) ($item['cover_image'] ?? ''));
          $level = trim((string) ($item['level'] ?? ''));
          $duration = trim((string) ($item['duration'] ?? ''));
          $enrollHref = $returnPath . (strpos($returnPath, '?') !== false ? '&' : '?') . 'enroll=' . $itemId . '#enroll';
          $hue = (int) ((($itemId > 0 ? $itemId : $index) * 47) % 360);
        ?>
        <li class="learn-card" style="--i: <?= (int) $index ?>; --learn-hue: <?= $hue ?>">
          <div class="learn-card-media">
            <?php if ($cover !== ''): ?>
            <img class="learn-card-cover" src="<?= assetUrl($cover) ?>" alt="" loading="lazy" width="480" height="280">
            <?php else: ?>
            <div class="learn-card-cover learn-card-cover--placeholder" aria-hidden="true"></div>
            <?php endif; ?>
            <div class="learn-card-badges">
              <div class="learn-card-price<?= $isFree ? ' learn-card-price--free' : '' ?>">
                <?php if ($isFree): ?>
                <span class="learn-card-price-now">Free</span>
                <?php else: ?>
                <span class="learn-card-price-now"><?= e($price) ?></span>
                <?php endif; ?>
              </div>
            </div>
          </div>
          <div class="learn-card-body">
            <span class="learn-card-tag learn-card-tag--<?= e($itemType) ?>"><?= e(strtoupper($typeLabel)) ?></span>
            <h3 class="learn-card-title"><?= e((string) ($item['title'] ?? '')) ?></h3>
            <?php if ($level !== '' || $duration !== ''): ?>
            <p class="learn-card-meta">
              <?php if ($level !== ''): ?><span><?= e($level) ?></span><?php endif; ?>
              <?php if ($level !== '' && $duration !== ''): ?><span class="learn-card-meta-sep" aria-hidden="true">·</span><?php endif; ?>
              <?php if ($duration !== ''): ?><span><?= e($duration) ?></span><?php endif; ?>
            </p>
            <?php endif; ?>
            <a class="learn-card-cta" href="<?= e($enrollHref) ?>">
              Enrol Now
              <svg class="learn-card-cta-icon" width="16" height="16" aria-hidden="true" focusable="false">
                <use xlink:href="#external-link"></use>
              </svg>
            </a>
          </div>
        </li>
        <?php endforeach; ?>
      </ul>
      <?php endif; ?>
    </div>
  </div>

  <div id="enroll" class="learn-enroll">
    <div class="container">
      <div class="row g-4 g-lg-5 align-items-start">
        <div class="col-lg-5">
          <div class="learn-section-head learn-section-head--left">
            <h2>Self-enroll</h2>
            <p>
              Submit your details to register. After enrollment you will see access instructions here —
              and we will follow up if materials are delivered by email.
            </p>
          </div>
        </div>
        <div class="col-lg-7">
          <?php if ($enrollFlash !== null): ?>
          <div class="alert contact-alert rounded-4 mb-4 <?= $enrollFlash['type'] === 'error' ? 'alert-danger' : 'alert-success' ?>" role="alert">
            <?= e($enrollFlash['message']) ?>
          </div>
          <?php endif; ?>

          <form class="learn-enroll-form" method="post" action="<?= e($returnPath) ?>#enroll">
            <?= publicCsrfField() ?>
            <input type="hidden" name="enrollment_form" value="1">
            <input type="hidden" name="enrollment_return" value="<?= e($returnPath) ?>">
            <div class="contact-honeypot" aria-hidden="true">
              <label for="website">Website</label>
              <input type="text" name="website" id="website" tabindex="-1" autocomplete="off">
            </div>

            <div class="mb-3">
              <label class="form-label text-secondary small text-uppercase" style="letter-spacing:0.08em;" for="learning_item_id">Course or e-book</label>
              <select class="form-control form-select p-3" name="learning_item_id" id="learning_item_id" required>
                <option value="">Select one</option>
                <?php foreach ($allItemsForSelect as $optionItem): ?>
                <?php
                  $optId = (int) ($optionItem['id'] ?? 0);
                  $optType = ((string) ($optionItem['item_type'] ?? '')) === 'ebook' ? 'E-book' : 'Course';
                  $optTitle = (string) ($optionItem['title'] ?? '');
                ?>
                <option value="<?= $optId ?>" <?= $preselectId === $optId ? 'selected' : '' ?>>
                  <?= e($optType . ' — ' . $optTitle) ?>
                </option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="mb-3">
              <label class="form-label text-secondary small text-uppercase" style="letter-spacing:0.08em;" for="name">Name</label>
              <input type="text" class="form-control p-3" name="name" id="name" required
                placeholder="Your name"
                value="<?= e(isset($_POST['name']) ? (string) $_POST['name'] : '') ?>"
                autocomplete="name">
            </div>

            <div class="mb-3">
              <label class="form-label text-secondary small text-uppercase" style="letter-spacing:0.08em;" for="email">Email</label>
              <input type="email" class="form-control p-3" name="email" id="email" required
                placeholder="Your email"
                value="<?= e(isset($_POST['email']) ? (string) $_POST['email'] : '') ?>"
                autocomplete="email">
            </div>

            <div class="mb-3">
              <label class="form-label text-secondary small text-uppercase" style="letter-spacing:0.08em;" for="message">Note (optional)</label>
              <textarea class="form-control p-3" name="message" id="message" rows="3"
                placeholder="Anything we should know?"><?= e(isset($_POST['message']) ? (string) $_POST['message'] : '') ?></textarea>
            </div>

            <div class="d-grid">
              <button type="submit" class="btn btn-primary btn-lg text-uppercase">Enroll &amp; get access</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/site-footer.php'; ?>
<?php require_once __DIR__ . '/includes/site-scripts.php'; ?>
