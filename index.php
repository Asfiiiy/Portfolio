<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

handleContactFormSubmission('index.php#contact');

$settings = getAllSettings();
require_once __DIR__ . '/includes/public-site-vars.php';

$services = dbFetchAll('SELECT * FROM services ORDER BY sort_order ASC, id ASC');
$projects = dbFetchAll('SELECT * FROM projects ORDER BY featured DESC, sort_order ASC, id ASC');
$testimonials = dbFetchAll('SELECT * FROM testimonials ORDER BY sort_order ASC, id ASC');
$faqs = dbFetchAll('SELECT * FROM faqs ORDER BY sort_order ASC, id ASC');
$posts = dbFetchAll(
    'SELECT id, title, slug, category, excerpt, image, created_at
     FROM posts WHERE published = 1
     ORDER BY created_at DESC, id DESC
     LIMIT 4'
);

$portfolioCategories = dbFetchAll(
    'SELECT DISTINCT category FROM projects ORDER BY category ASC'
);

$educationItems = decodeJsonSetting(setting($settings, 'education_json'));
$experienceItems = decodeJsonSetting(setting($settings, 'experience_json'));
$interestsItems = decodeJsonSetting(setting($settings, 'interests_json'));
$referenceItems = decodeJsonSetting(setting($settings, 'references_json'));

$heroSubtitle = setting($settings, 'hero_subtitle', setting($settings, 'hero_title', ''));
$heroIntro = setting($settings, 'hero_intro', setting($settings, 'hero_tagline', setting($settings, 'about_intro', '')));
$portfolioIntro = setting($settings, 'portfolio_intro', setting($settings, 'about_intro', ''));
$blogIntro = setting($settings, 'blog_intro', 'Accusan maiores alias conseaut equatur aut perferendi.');
$contactBlurb = setting($settings, 'footer_contact_blurb', 'Labore accusam in modo compungi, iacentem substantiales um se sed esse haec.');
$contactInterestPrefill = '';
if (isset($_GET['interest']) && trim((string) $_GET['interest']) !== '') {
    $contactInterestPrefill = trim((string) $_GET['interest']);
}

$activeNav = 'home';
$documentTitle = setting($settings, 'site_title', 'Syeda Atiqa Kanwal');
$includeSwiperCss = true;
$includeLightboxCss = true;
$includeSwiperJs = true;
$includeLightboxJs = true;
$includeIsotopeJs = false;
$includeMainJs = true;

require_once __DIR__ . '/includes/site-head.php';
require_once __DIR__ . '/includes/site-svg-icons.php';
require_once __DIR__ . '/includes/site-header.php';

?>
  <section>
    <div class="container">
      <div class="banner rounded-4 p-4 p-md-5"
        style="background-image: url(images/banner.png); background-size: cover ; background-repeat: no-repeat; background-position: center;">
        <div class="text-content text-white py-5 my-5">
          <p class="fs-4">
            <?= e($heroSubtitle) ?>
          </p>
          <h1 class="display-1">
            <?= e($heroNameLine1) ?><?php if ($heroNameLine2 !== ''): ?> <br> <?= e($heroNameLine2) ?><?php endif; ?>
          </h1>
          <?php if ($heroIntro !== ''): ?>
          <p class="fs-5 mt-3 mb-0"><?= nl2br_e($heroIntro) ?></p>
          <?php endif; ?>
        </div>
        <div class="row text-uppercase bg-black rounded-4 p-3 mt-5 hero-stats g-2 g-md-3">
          <?php for ($si = 1; $si <= 4; $si++): ?>
          <div class="col-6 col-md-3">
            <div class="d-flex align-items-center gap-2 gap-md-4">
              <h2 class="display-2 text-light">
                <?= e(setting($settings, 'stat_' . $si . '_value')) ?>
              </h2>
              <p class="text-light-emphasis justify-content-center m-0 ls-4">
                <?= statLabelHtml(setting($settings, 'stat_' . $si . '_label')) ?>
              </p>
            </div>
          </div>
          <?php endfor; ?>
        </div>
      </div>
    </div>
  </section>

  <section class="py-4 py-md-5">
    <div class="container">
      <div class="row justify-content-center">
        <?php foreach ($services as $service): ?>
        <?php $icon = in_array($service['icon'], ['monitor', 'notes', 'laptop'], true) ? $service['icon'] : 'monitor'; ?>
        <div class="col-lg-3">
          <div class="d-flex gap-4 align-items-start">
            <div class="icon">
              <svg class="text-primary <?= e($icon) ?>" width="50" height="50">
                <use xlink:href="#<?= e($icon) ?>"></use>
              </svg>
            </div>
            <div class="text-md-start">
              <h5>
                <?= e($service['title']) ?>
              </h5>
              <p class="postf">
                <?= nl2br_e($service['description'] ?? '') ?>
              </p>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section>
    <div class="container">
      <div class="row">
        <div class="col-lg-4">
          <div class="h-100 bg-yellow p-4 rounded-4">
            <h3>
              Education
            </h3>
            <?php if ($educationItems === []): ?>
            <p class="text-dark-emphasis"><?= nl2br_e(setting($settings, 'education_text', '')) ?></p>
            <?php else: ?>
            <?php foreach ($educationItems as $idx => $item): ?>
            <div class="<?= $idx === 0 ? 'py-4' : '' ?>">
              <?php if (!empty($item['period'])): ?>
              <p class="text-dark-emphasis">
                <?= e((string) $item['period']) ?>
              </p>
              <?php endif; ?>
              <?php if (!empty($item['title'])): ?>
              <h5>
                <?= e((string) $item['title']) ?>
              </h5>
              <?php endif; ?>
              <?php if (!empty($item['detail'])): ?>
              <p class="text-dark-emphasis">
                <?= nl2br_e((string) $item['detail']) ?>
              </p>
              <?php endif; ?>
            </div>
            <?php endforeach; ?>
            <?php endif; ?>
          </div>
        </div>

        <div class="col-lg-4">
          <div class="h-100 bg-green p-4 rounded-4">
            <h3>
              Experiences
            </h3>
            <?php if ($experienceItems === []): ?>
            <p class="text-dark-emphasis"><?= nl2br_e(setting($settings, 'experience_text', '')) ?></p>
            <?php else: ?>
            <?php foreach ($experienceItems as $idx => $item): ?>
            <div class="<?= $idx === 0 ? 'py-4' : '' ?>">
              <?php if (!empty($item['period'])): ?>
              <p class="text-dark-emphasis">
                <?= e((string) $item['period']) ?>
              </p>
              <?php endif; ?>
              <?php if (!empty($item['title'])): ?>
              <h5>
                <?= e((string) $item['title']) ?>
              </h5>
              <?php endif; ?>
              <?php if (!empty($item['detail'])): ?>
              <p class="text-dark-emphasis">
                <?= nl2br_e((string) $item['detail']) ?>
              </p>
              <?php endif; ?>
            </div>
            <?php endforeach; ?>
            <?php endif; ?>
          </div>
        </div>

        <div class="col-lg-4">
          <div class="h-100 bg-teal p-4 rounded-4">
            <h3>
              Interests
            </h3>
            <?php if ($interestsItems === []): ?>
            <p class="text-dark-emphasis"><?= nl2br_e(setting($settings, 'about_text', setting($settings, 'skills_list', ''))) ?></p>
            <?php else: ?>
            <?php foreach ($interestsItems as $idx => $item): ?>
            <div class="<?= $idx === 0 ? 'py-4' : '' ?>">
              <?php if (!empty($item['period'])): ?>
              <p class="text-dark-emphasis">
                <?= e((string) $item['period']) ?>
              </p>
              <?php endif; ?>
              <?php if (!empty($item['title'])): ?>
              <h5>
                <?= e((string) $item['title']) ?>
              </h5>
              <?php endif; ?>
              <?php if (!empty($item['detail'])): ?>
              <p class="text-dark-emphasis">
                <?= nl2br_e((string) $item['detail']) ?>
              </p>
              <?php endif; ?>
            </div>
            <?php endforeach; ?>
            <?php endif; ?>
          </div>
        </div>

      </div>
    </div>
  </section>

  <section class="py-5">
    <div class="container">
      <div class="rounded-4 p-5"
        style="background-image: url(images/section-banner.png); background-size: cover ; background-repeat: no-repeat; background-position: center;">
        <div class="row">
          <div class="col-md-4">
            <div class="h-100 bg-black text-white p-4 rounded-4">
              <h3>
                References
              </h3>
              <?php if ($referenceItems === []): ?>
              <p class="text-light-emphasis"><?= nl2br_e(setting($settings, 'references_text', '')) ?></p>
              <?php else: ?>
              <?php foreach ($referenceItems as $idx => $item): ?>
              <div class="<?= $idx === 0 ? 'py-4' : '' ?>">
                <?php if (!empty($item['period'])): ?>
                <p class="text-light-emphasis">
                  <?= e((string) $item['period']) ?>
                </p>
                <?php endif; ?>
                <?php if (!empty($item['title'])): ?>
                <h5>
                  <?= e((string) $item['title']) ?>
                </h5>
                <?php endif; ?>
                <?php if (!empty($item['detail'])): ?>
                <p class="text-light-emphasis">
                  <?= nl2br_e((string) $item['detail']) ?>
                </p>
                <?php endif; ?>
              </div>
              <?php endforeach; ?>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="portfolio py-5" id="portfolio">
    <div class="container">
      <div class="justify-content-center">

        <div class="row justify-content-center">

          <div class="col-lg-6" data-aos="fade-up">
            <div class="section-header text-center">
              <h4 class="fw-bold fs-2 txt-fx slide-up">
                <?= nl2br_e($portfolioIntro) ?>
              </h4>
            </div><!--section-header-->
          </div>

          <?php if ($portfolioCategories !== []): ?>
          <div id="filters" class="button-group d-flex flex-wrap gap-3 justify-content-center py-5" data-aos="fade-up">
            <?php foreach ($portfolioCategories as $catIdx => $catRow): ?>
            <?php $catSlug = (string) $catRow['category']; ?>
            <a href="#portfolio"
              class="btn btn-primary text-decoration-none text-uppercase<?= $catIdx === 0 ? ' is-checked' : '' ?>"
              data-portfolio-filter="<?= e($catSlug) ?>">
              <?= e(portfolioFilterLabel($catSlug)) ?>
            </a>
            <?php endforeach; ?>
          </div>
          <?php endif; ?>
        </div>

        <div id="portfolio-grid" class="grid portfolio-grid p-0 clearfix row row-cols-2 row-cols-lg-3 row-cols-xl-4" data-aos="fade-up">
          <?php foreach ($projects as $project): ?>
          <?php require __DIR__ . '/includes/portfolio-project-card.php'; ?>
          <?php endforeach; ?>
        </div>
        <div id="portfolio-empty" class="text-center py-5 postf d-none" role="status">
          No projects in this category yet.
        </div>

        <?php if ($projects !== []): ?>
        <div class="text-center p-3">
          <a href="portfolio.php" class="btn btn-outline-dark btn-lg mt-3 text-uppercase text-decoration-none">
            View All Works
          </a>
        </div>
        <?php endif; ?>

      </div>
  </section>

  <section>
    <div class="container">
      <div class="text-center">
        <h2 class="display-3 mb-5">
          Testimonials
        </h2>
      </div>

      <div class="swiper testimonial-swiper overflow-hidden">
        <div class="swiper-wrapper ">
          <?php foreach ($testimonials as $tIdx => $testimonial): ?>
          <div class="testimonial-card<?= ($tIdx % 5 >= 3) ? ' bg-black' : '' ?> rounded-3 py-4 px-4 swiper-slide">
            <div class="text-start">
              <p>
                â€œ<?= nl2br_e($testimonial['quote']) ?>â€
              </p>
              <h5>
                <?= e($testimonial['author']) ?>
              </h5>
              <?php if (!empty($testimonial['role'])): ?>
              <p class="postd">
                <?= e($testimonial['role']) ?>
              </p>
              <?php endif; ?>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
        <div class="testimonial-swiper-pagination position-relative mt-5 text-center"></div>
      </div>

    </div>
  </section>

  <section>
    <div class="container">
      <div class="text-center pt-5">
        <h2 class="display-3">
          FAQs
        </h2>
      </div>
      <div class="row mt-5">
        <div class="col-lg-6">
          <img src="images/illustration-6.png" class="img-fluid">
        </div>
        <div class="col-lg-6">
          <div class="accordion accordion-flush" id="accordion-flush">
            <?php foreach ($faqs as $faqIndex => $faq): ?>
            <?php
              $collapseId = 'faq-collapse-' . (int) $faq['id'];
              $isFirst = ($faqIndex === 0);
              $buttonClass = 'accordion-button' . ($isFirst ? '' : ' collapsed');
              $collapseClass = 'accordion-collapse collapse' . ($isFirst ? ' show' : '');
              $expanded = $isFirst ? 'true' : 'false';
            ?>
            <div class="accordion-item border mb-3 rounded-3">
              <h5 class="accordion-header">
                <button class="<?= e($buttonClass) ?>" style="font-weight:bold;" type="button"
                  data-bs-toggle="collapse" data-bs-target="#<?= e($collapseId) ?>" aria-expanded="<?= e($expanded) ?>"
                  aria-controls="<?= e($collapseId) ?>">
                  <?= e($faq['question']) ?>
                </button>
              </h5>
              <div id="<?= e($collapseId) ?>" class="<?= e($collapseClass) ?>" data-bs-parent="#accordion-flush">
                <div class="accordion-body">
                  <p><?= nl2br(e($faq['answer'])) ?></p>
                </div>
              </div>
            </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </div>
    </div>
  </section>

  <section class="py-5">
    <div class="container">
      <div class="text-center">
        <h2 class="display-3">
          Latest News
        </h2>
        <p>
          <?= nl2br_e($blogIntro) ?>
        </p>
      </div>
      <div class="row py-4">
        <?php foreach ($posts as $post): ?>
        <?php $showExcerpt = false; ?>
        <?php require __DIR__ . '/includes/blog-post-card.php'; ?>
        <?php endforeach; ?>
      </div>
      <div class="text-center">
        <a href="blog.php" class="btn btn-outline-dark btn-lg mt-3 btn-color text-uppercase text-decoration-none">
          View All Blogs
        </a>
      </div>
    </div>
  </section>

  <section class="p-5 bg-yellow py-5" id="contact">
    <div class="container">
      <div class="row justify-content-center my-5">
        <div class="col-md-5">
          <h6>
            Quick Contact
          </h6>
          <h2 class="display-3">
            Leave a Message
          </h2>
          <p>
            <?= nl2br_e($contactBlurb) ?>
          </p>
        </div>
        <div class="col-md-5">
          <?php $contactFormAction = 'index.php#contact'; ?>
          <?php require __DIR__ . '/includes/contact-form.php'; ?>
        </div>
      </div>
    </div>
  </section>

<?php require_once __DIR__ . '/includes/site-footer.php'; ?>
<?php require_once __DIR__ . '/includes/site-scripts.php'; ?>
