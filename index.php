<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

handleContactFormSubmission('index.php#contact');

$settings = getAllSettings();
require_once __DIR__ . '/includes/public-site-vars.php';

$fallbackProjects = [
    [
        'id' => 1,
        'title' => 'Zeviq RAG Application',
        'slug' => 'zeviq-rag-application',
        'category' => 'ai-rag',
        'description' => 'Built a RAG app for ZevIQ AI — users query internal documents via natural language. FastAPI backend, ChromaDB vector store, HuggingFace embeddings, Ollama local LLM.',
        'full_description' => null,
        'problem' => null,
        'solution' => null,
        'features' => null,
        'results' => null,
        'tech_stack' => 'FastAPI · ChromaDB · HuggingFace · Ollama · Python · React',
        'client' => 'ZevIQ AI',
        'project_role' => 'AI Engineer',
        'duration' => null,
        'gallery' => null,
        'image' => '',
        'project_url' => null,
        'featured' => 1,
        'is_for_sale' => 0,
        'price' => null,
        'sort_order' => 1,
        'created_at' => '2025-01-01 10:00:00',
    ],
    [
        'id' => 2,
        'title' => 'CarePulse Business Platform',
        'slug' => 'carepulse-business-platform',
        'category' => 'full-stack-saas',
        'description' => 'Complete business management platform for a UK care org — client management, staff scheduling, compliance tracking, internal messaging. VPS-deployed with Nginx + PM2 + Cloudflare.',
        'full_description' => null,
        'problem' => null,
        'solution' => null,
        'features' => null,
        'results' => null,
        'tech_stack' => 'React · Node.js · MySQL · Socket.io · Nginx · PM2 · Cloudflare',
        'client' => null,
        'project_role' => 'Full-Stack Developer',
        'duration' => null,
        'gallery' => null,
        'image' => '',
        'project_url' => null,
        'featured' => 1,
        'is_for_sale' => 0,
        'price' => null,
        'sort_order' => 2,
        'created_at' => '2025-01-01 10:00:00',
    ],
    [
        'id' => 3,
        'title' => 'Inspire LMS',
        'slug' => 'inspire-lms',
        'category' => 'edtech',
        'description' => 'Custom LMS for Inspire London College — Moodle integration, branded frontend, automated student onboarding via n8n, VPS migration from shared hosting to Ubuntu server.',
        'full_description' => null,
        'problem' => null,
        'solution' => null,
        'features' => null,
        'results' => null,
        'tech_stack' => 'Moodle · n8n · PHP · MySQL · React · VPS · Nginx',
        'client' => 'Inspire London College',
        'project_role' => 'Full-Stack Developer',
        'duration' => null,
        'gallery' => null,
        'image' => '',
        'project_url' => null,
        'featured' => 1,
        'is_for_sale' => 0,
        'price' => null,
        'sort_order' => 3,
        'created_at' => '2025-01-01 10:00:00',
    ],
    [
        'id' => 4,
        'title' => 'n8n Automation Suite',
        'slug' => 'n8n-automation-suite',
        'category' => 'automation',
        'description' => 'Suite of n8n workflows automating student registration, course enrolment, WhatsApp notifications, Google Sheets sync, and email triggers for UK education clients. 80%+ manual work reduced.',
        'full_description' => null,
        'problem' => null,
        'solution' => null,
        'features' => null,
        'results' => null,
        'tech_stack' => 'n8n · Google Workspace · WhatsApp Business API · Moodle REST · MySQL',
        'client' => 'Lets Care All / UKPDA',
        'project_role' => 'Automation Engineer',
        'duration' => null,
        'gallery' => null,
        'image' => '',
        'project_url' => null,
        'featured' => 1,
        'is_for_sale' => 0,
        'price' => null,
        'sort_order' => 4,
        'created_at' => '2025-01-01 10:00:00',
    ],
    [
        'id' => 5,
        'title' => 'Employee Performance ML Pipeline',
        'slug' => 'employee-performance-ml-pipeline',
        'category' => 'machine-learning',
        'description' => 'End-to-end ML pipeline for HR data — fuzzy name deduplication, feature engineering, scikit-learn classification, exportable performance reports via FastAPI.',
        'full_description' => null,
        'problem' => null,
        'solution' => null,
        'features' => null,
        'results' => null,
        'tech_stack' => 'Python · scikit-learn · pandas · fuzzy matching · FastAPI',
        'client' => null,
        'project_role' => 'ML Engineer',
        'duration' => null,
        'gallery' => null,
        'image' => '',
        'project_url' => null,
        'featured' => 1,
        'is_for_sale' => 0,
        'price' => null,
        'sort_order' => 5,
        'created_at' => '2025-01-01 10:00:00',
    ],
    [
        'id' => 6,
        'title' => 'DigiToolVault',
        'slug' => 'digitoolvault',
        'category' => 'seo-web-product',
        'description' => 'Built and scaled a free online tools platform from zero to organic traffic using technical SEO, bot SSR middleware, dynamic sitemaps, schema markup, and Semrush-driven content strategy.',
        'full_description' => null,
        'problem' => null,
        'solution' => null,
        'features' => null,
        'results' => null,
        'tech_stack' => 'React · Node.js · Cloudflare · Semrush · JSON-LD · SSR Middleware',
        'client' => null,
        'project_role' => 'Full-Stack / SEO',
        'duration' => null,
        'gallery' => null,
        'image' => '',
        'project_url' => null,
        'featured' => 1,
        'is_for_sale' => 0,
        'price' => null,
        'sort_order' => 6,
        'created_at' => '2025-01-01 10:00:00',
    ],
];

$services = dbFetchAll('SELECT * FROM services ORDER BY sort_order ASC, id ASC');
$projects = dbFetchAll('SELECT * FROM projects ORDER BY featured DESC, sort_order ASC, id ASC');
if ($projects === []) {
    $projects = $fallbackProjects;
}

/* HOMEPAGE OVERHAUL: kept for easy restore of hidden sections — do not delete */
$testimonials = dbFetchAll('SELECT * FROM testimonials ORDER BY sort_order ASC, id ASC');
$faqs = dbFetchAll('SELECT * FROM faqs ORDER BY sort_order ASC, id ASC');
$posts = dbFetchAll(
    'SELECT id, title, slug, category, excerpt, image, created_at
     FROM posts WHERE published = 1
     ORDER BY created_at DESC, id DESC
     LIMIT 4'
);

$portfolioCategories = [];
$seenCategories = [];
foreach ($projects as $projectRow) {
    $cat = isset($projectRow['category']) ? trim((string) $projectRow['category']) : '';
    if ($cat !== '' && !isset($seenCategories[$cat])) {
        $seenCategories[$cat] = true;
        $portfolioCategories[] = ['category' => $cat];
    }
}

$educationItems = decodeJsonSetting(setting($settings, 'education_json'));
$experienceItems = decodeJsonSetting(setting($settings, 'experience_json'));
$interestsItems = decodeJsonSetting(setting($settings, 'interests_json'));
$referenceItems = decodeJsonSetting(setting($settings, 'references_json'));

$heroHeadline = setting(
    $settings,
    'hero_headline',
    'AI Engineer. Problem Solver. Builder.'
);
$heroSubheadline = setting(
    $settings,
    'hero_subheadline',
    setting(
        $settings,
        'hero_intro',
        setting(
            $settings,
            'hero_tagline',
            'I design and ship intelligent systems — RAG pipelines, LLM-powered apps, automation workflows, and full-stack platforms — from prototype to production.'
        )
    )
);
$siteTagline = setting($settings, 'site_tagline', 'AI Engineer & Full-Stack Developer');
$aboutBio = setting(
    $settings,
    'about_bio',
    "I'm Atiqa — an AI Engineer and Full-Stack Developer with a Gold Medal in Artificial Intelligence. I build systems that are actually useful: RAG pipelines that answer questions from your own documents, automation workflows that eliminate hours of manual work, and full-stack platforms that scale in production.\n\nI work closely with ZevIQ AI, a UK-based AI development and automation agency, leading end-to-end delivery across ML engineering, web platforms, DevOps, and intelligent automation."
);
$blogIntro = setting($settings, 'blog_intro', 'Accusan maiores alias conseaut equatur aut perferendi.');
$contactBlurb = setting(
    $settings,
    'contact_blurb',
    setting(
        $settings,
        'footer_contact_blurb',
        'Have an AI project, automation challenge, or a platform to build? Let\'s talk.'
    )
);
$contactInterestPrefill = '';
if (isset($_GET['interest']) && trim((string) $_GET['interest']) !== '') {
    $contactInterestPrefill = trim((string) $_GET['interest']);
}

$serviceIcons = array_keys(serviceIconOptions());
$socialLinkedIn = setting($settings, 'social_linkedin', '#');
$socialGithub = setting($settings, 'social_github', '#');
$socialEmail = setting($settings, 'social_email', setting($settings, 'contact_email', 'hello@zeviqai.co.uk'));

$activeNav = 'home';
$page_title = 'Atiqa — AI Engineer & Full-Stack Developer';
$page_description = 'AI Engineer and Full-Stack Developer specialising in RAG pipelines, LLM apps, n8n automation, and production web platforms.';
$page_og_title = 'Atiqa — AI Engineer & Full-Stack Developer';
$page_og_desc = 'Building intelligent systems — RAG pipelines, LLM apps, automation workflows, and full-stack platforms from prototype to production.';
$documentTitle = $page_title;

$sameAs = [];
if ($socialLinkedIn !== '' && $socialLinkedIn !== '#') {
    $sameAs[] = $socialLinkedIn;
}
if ($socialGithub !== '' && $socialGithub !== '#') {
    $sameAs[] = $socialGithub;
}

$page_schema = json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'Person',
    'name' => 'Atiqa',
    'jobTitle' => 'AI Engineer & Full-Stack Developer',
    'url' => isset($site_url) ? $site_url . '/' : 'http://localhost:8080/',
    'email' => $socialEmail,
    'description' => $page_description,
    'worksFor' => [
        '@type' => 'Organization',
        'name' => 'ZevIQ AI',
    ],
    'sameAs' => $sameAs,
    'knowsAbout' => [
        'RAG Pipelines',
        'LLM Integration',
        'n8n Automation',
        'Full-Stack Development',
        'Machine Learning',
        'Technical SEO',
    ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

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
  <section class="hero-section">
    <div class="banner" style="background-image: url(images/hero-atiqa.png);">
      <div class="hero-texture" aria-hidden="true"></div>
      <div class="container hero-inner">
        <div class="text-content text-white">
          <p class="fs-4 mb-3"><?= e($siteTagline) ?></p>
          <h1 class="display-1 hero-headline"><?= e($heroHeadline) ?></h1>
          <?php if ($heroSubheadline !== ''): ?>
          <p class="fs-5 mt-4 mb-0 hero-subheadline"><?= nl2br_e($heroSubheadline) ?></p>
          <?php endif; ?>
          <div class="hero-cta">
            <a href="#portfolio" class="btn btn-primary btn-lg text-uppercase text-decoration-none px-4">View My Work</a>
            <a href="#contact" class="btn btn-outline-light btn-lg text-uppercase text-decoration-none px-4">Let's Talk</a>
          </div>
        </div>
      </div>
      <div class="stats-bar">
        <div class="stats-grid">
          <div class="stat-item">
            <span class="stat-number">5</span>
            <span class="stat-label">Years of<br>Experience</span>
          </div>
          <div class="stat-item">
            <span class="stat-number">40</span>
            <span class="stat-label">Automation &amp;<br>Web Projects</span>
          </div>
          <div class="stat-item">
            <span class="stat-number">15</span>
            <span class="stat-label">Industries<br>Served</span>
          </div>
          <div class="stat-item">
            <span class="stat-number">12</span>
            <span class="stat-label">AI Workflows<br>Deployed</span>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="py-5" id="services" data-reveal>
    <div class="container">
      <div class="section-header text-center mb-5">
        <span class="section-kicker">Services</span>
        <h2 class="display-3 section-title">What I Build</h2>
        <p class="section-subtitle mb-0">End-to-end AI and software solutions tailored to your business.</p>
        <div class="section-divider" aria-hidden="true"></div>
      </div>
      <div class="row justify-content-center g-4">
        <?php foreach ($services as $service): ?>
        <?php
          $iconRaw = isset($service['icon']) ? (string) $service['icon'] : 'monitor';
          $icon = in_array($iconRaw, $serviceIcons, true) ? $iconRaw : 'monitor';
        ?>
        <div class="col-md-6 col-lg-4">
          <div class="d-flex gap-3 align-items-start service-item">
            <div class="icon flex-shrink-0">
              <svg class="text-primary <?= e($icon) ?>" width="40" height="40" aria-hidden="true">
                <use xlink:href="#<?= e($icon) ?>"></use>
              </svg>
            </div>
            <div class="text-md-start">
              <h5><?= e($service['title']) ?></h5>
              <p class="postf mb-0"><?= nl2br_e($service['description'] ?? '') ?></p>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <?php if (false): /* HOMEPAGE OVERHAUL: Education / Experience / Interests — restore by setting if (true) */ ?>
  <section class="pb-5" data-reveal>
    <div class="container">
      <div class="row g-4">
        <div class="col-lg-4">
          <div class="h-100 bg-yellow p-4 p-md-4 rounded-4 info-panel">
            <h3>Education</h3>
            <?php if ($educationItems === []): ?>
            <p class="text-dark-emphasis"><?= nl2br_e(setting($settings, 'education_text', '')) ?></p>
            <?php else: ?>
            <?php foreach ($educationItems as $idx => $item): ?>
            <div class="<?= $idx === 0 ? 'py-4' : 'pb-3' ?>">
              <?php if (!empty($item['period'])): ?>
              <p class="text-dark-emphasis mb-1"><?= e((string) $item['period']) ?></p>
              <?php endif; ?>
              <?php if (!empty($item['title'])): ?>
              <h5><?= e((string) $item['title']) ?></h5>
              <?php endif; ?>
              <?php if (!empty($item['detail'])): ?>
              <p class="text-dark-emphasis mb-0"><?= nl2br_e((string) $item['detail']) ?></p>
              <?php endif; ?>
            </div>
            <?php endforeach; ?>
            <?php endif; ?>
          </div>
        </div>
        <div class="col-lg-4">
          <div class="h-100 bg-green p-4 rounded-4 info-panel">
            <h3>Experiences</h3>
            <?php if ($experienceItems === []): ?>
            <p class="text-dark-emphasis"><?= nl2br_e(setting($settings, 'experience_text', '')) ?></p>
            <?php else: ?>
            <?php foreach ($experienceItems as $idx => $item): ?>
            <div class="<?= $idx === 0 ? 'py-4' : 'pb-3' ?>">
              <?php if (!empty($item['period'])): ?>
              <p class="text-dark-emphasis mb-1"><?= e((string) $item['period']) ?></p>
              <?php endif; ?>
              <?php if (!empty($item['title'])): ?>
              <h5><?= e((string) $item['title']) ?></h5>
              <?php endif; ?>
              <?php if (!empty($item['detail'])): ?>
              <p class="text-dark-emphasis mb-0"><?= nl2br_e((string) $item['detail']) ?></p>
              <?php endif; ?>
            </div>
            <?php endforeach; ?>
            <?php endif; ?>
          </div>
        </div>
        <div class="col-lg-4">
          <div class="h-100 bg-teal p-4 rounded-4 info-panel">
            <h3>Interests</h3>
            <?php if ($interestsItems === []): ?>
            <p class="text-dark-emphasis"><?= nl2br_e(setting($settings, 'about_text', setting($settings, 'skills_list', ''))) ?></p>
            <?php else: ?>
            <?php foreach ($interestsItems as $idx => $item): ?>
            <div class="<?= $idx === 0 ? 'py-4' : 'pb-3' ?>">
              <?php if (!empty($item['period'])): ?>
              <p class="text-dark-emphasis mb-1"><?= e((string) $item['period']) ?></p>
              <?php endif; ?>
              <?php if (!empty($item['title'])): ?>
              <h5><?= e((string) $item['title']) ?></h5>
              <?php endif; ?>
              <?php if (!empty($item['detail'])): ?>
              <p class="text-dark-emphasis mb-0"><?= nl2br_e((string) $item['detail']) ?></p>
              <?php endif; ?>
            </div>
            <?php endforeach; ?>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <?php if (false): /* HOMEPAGE OVERHAUL: References — restore by setting if (true) */ ?>
  <section class="py-5" data-reveal>
    <div class="container">
      <div class="rounded-4 p-4 p-md-5 references-banner"
        style="background-image: url(images/about-atiqa.png);">
        <div class="row">
          <div class="col-md-5 col-lg-4">
            <div class="h-100 bg-black text-white p-4 rounded-4">
              <h3>References</h3>
              <?php if ($referenceItems === []): ?>
              <p class="text-light-emphasis"><?= nl2br_e(setting($settings, 'references_text', '')) ?></p>
              <?php else: ?>
              <?php foreach ($referenceItems as $idx => $item): ?>
              <div class="<?= $idx === 0 ? 'py-4' : 'pb-3' ?>">
                <?php if (!empty($item['period'])): ?>
                <p class="text-light-emphasis mb-1"><?= e((string) $item['period']) ?></p>
                <?php endif; ?>
                <?php if (!empty($item['title'])): ?>
                <h5><?= e((string) $item['title']) ?></h5>
                <?php endif; ?>
                <?php if (!empty($item['detail'])): ?>
                <p class="text-light-emphasis mb-0"><?= nl2br_e((string) $item['detail']) ?></p>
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
  <?php endif; ?>

  <section class="portfolio py-5" id="portfolio" data-reveal>
    <div class="container">
      <div class="justify-content-center">
        <div class="row justify-content-center">
          <div class="col-lg-8">
            <div class="section-header text-center">
              <span class="section-kicker">Projects</span>
              <h2 class="display-3 section-title">Featured Work</h2>
              <p class="section-subtitle mb-0">Real projects. Real problems solved.</p>
              <div class="section-divider" aria-hidden="true"></div>
            </div>
          </div>

          <?php if ($portfolioCategories !== []): ?>
          <div id="filters" class="button-group d-flex flex-wrap gap-3 justify-content-center py-4 py-md-5">
            <a href="#portfolio"
              class="btn btn-primary text-decoration-none text-uppercase is-checked"
              data-portfolio-filter="*">
              All
            </a>
            <?php foreach ($portfolioCategories as $catRow): ?>
            <?php $catSlug = (string) $catRow['category']; ?>
            <a href="#portfolio"
              class="btn btn-outline-light text-decoration-none text-uppercase"
              data-portfolio-filter="<?= e($catSlug) ?>">
              <?= e(portfolioFilterLabel($catSlug)) ?>
            </a>
            <?php endforeach; ?>
          </div>
          <?php endif; ?>
        </div>

        <div id="portfolio-grid" class="grid portfolio-grid p-0 clearfix row row-cols-1 row-cols-md-2 row-cols-xl-3 g-3 g-md-4">
          <?php foreach ($projects as $project): ?>
          <?php require __DIR__ . '/includes/portfolio-project-card.php'; ?>
          <?php endforeach; ?>
        </div>
        <div id="portfolio-empty" class="text-center py-5 postf d-none" role="status">
          No projects in this category yet.
        </div>
      </div>
    </div>
  </section>

  <section class="py-5" id="faqs" data-reveal>
    <div class="container">
      <div class="text-center">
        <h2 class="display-3">FAQs</h2>
      </div>
      <div class="row mt-5 align-items-center g-4">
        <div class="col-lg-6">
          <img src="images/illustration-6.png" class="img-fluid rounded-4" alt="">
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
                <button class="<?= e($buttonClass) ?>" type="button"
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
  </section>

  <section class="py-5" id="testimonials" data-reveal>
    <div class="container">
      <div class="text-center">
        <h2 class="display-3 mb-5">Testimonials</h2>
      </div>
      <div class="swiper testimonial-swiper overflow-hidden">
        <div class="swiper-wrapper">
          <?php foreach ($testimonials as $tIdx => $testimonial): ?>
          <div class="testimonial-card rounded-3 py-4 px-4 swiper-slide">
            <div class="text-start">
              <p>&ldquo;<?= nl2br_e($testimonial['quote']) ?>&rdquo;</p>
              <h5><?= e($testimonial['author']) ?></h5>
              <?php if (!empty($testimonial['role'])): ?>
              <p class="postd mb-0"><?= e($testimonial['role']) ?></p>
              <?php endif; ?>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
        <div class="testimonial-swiper-pagination position-relative mt-5 text-center"></div>
      </div>
    </div>
  </section>

  <section class="py-5" id="news" data-reveal>
    <div class="container">
      <div class="text-center">
        <h2 class="display-3">Latest News</h2>
        <p class="mx-auto" style="max-width:36rem;"><?= nl2br_e($blogIntro) ?></p>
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

  <section class="about-section py-5" id="about" data-reveal>
    <div class="container">
      <div class="section-header text-center mb-5">
        <span class="section-kicker">About</span>
        <h2 class="display-3 section-title">About Me</h2>
        <div class="section-divider" aria-hidden="true"></div>
      </div>
      <div class="row align-items-center g-4 g-lg-5">
        <div class="col-lg-6">
          <div class="about-bio">
            <?= nl2br_e($aboutBio) ?>
          </div>
          <div class="about-stats">
            <div class="about-stat-card">
              <span class="stat-value">5+</span>
              <p class="stat-label">Production AI Systems Shipped</p>
            </div>
            <div class="about-stat-card">
              <span class="stat-value">3+</span>
              <p class="stat-label">Industries Served</p>
            </div>
            <div class="about-stat-card">
              <span class="stat-value">🥇</span>
              <p class="stat-label">Gold Medal in Artificial Intelligence</p>
            </div>
          </div>
        </div>
        <div class="col-lg-6">
          <img src="images/about-atiqa.png" class="about-photo" alt="Atiqa — AI Engineer & Full-Stack Developer">
        </div>
      </div>
    </div>
  </section>

  <section class="py-5" id="contact" data-reveal>
    <div class="container">
      <div class="row justify-content-center g-5 my-2 my-md-4">
        <div class="col-md-5">
          <div class="section-header text-start mb-4">
            <span class="section-kicker">Contact</span>
            <h2 class="display-3 section-title">Work With Me</h2>
            <div class="section-divider ms-0" aria-hidden="true"></div>
          </div>
          <p><?= nl2br_e($contactBlurb) ?></p>
          <div class="contact-socials">
            <a href="<?= e($socialLinkedIn !== '' ? $socialLinkedIn : '#') ?>" target="_blank" rel="noopener noreferrer">
              <svg width="18" height="18" aria-hidden="true"><use xlink:href="#linkedin"></use></svg>
              LinkedIn
            </a>
            <a href="<?= e($socialGithub !== '' ? $socialGithub : '#') ?>" target="_blank" rel="noopener noreferrer">
              <svg width="18" height="18" aria-hidden="true"><use xlink:href="#github"></use></svg>
              GitHub
            </a>
            <a href="mailto:<?= e($socialEmail) ?>">
              <svg width="18" height="18" aria-hidden="true"><use xlink:href="#email"></use></svg>
              Email
            </a>
          </div>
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
