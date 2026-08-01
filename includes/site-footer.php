<?php

declare(strict_types=1);

$copyrightName = trim($heroNameLine1 . ' ' . $heroNameLine2);
if ($copyrightName === '') {
    $copyrightName = 'Syeda Atiqa Kanwal';
}

$footerTagline = setting($settings, 'site_tagline', 'AI Engineer & Full-Stack Developer') . ' · ZevIQ AI';

?>
  <footer id="footer" class="text-white py-5">
    <div class="container">
      <div class="row g-4 g-lg-5 mb-5">
        <div class="col-lg-4">
          <div class="info-box">
            <a href="index.php" class="text-decoration-none d-inline-block mb-3">
              <span class="site-wordmark site-wordmark--light">Atiqa.</span>
            </a>
            <p class="mb-4">
              <?= e($footerTagline) ?>
            </p>
            <div class="social-links">
              <?php foreach ($footerSocials as $social): ?>
              <a href="<?= e($social['url'] !== '' ? $social['url'] : '#') ?>" class="text-decoration-none" target="_blank" rel="noopener noreferrer" aria-label="<?= e($social['symbol']) ?>">
              <svg class="<?= e($social['symbol']) ?>" width="18" height="18" aria-hidden="true">
                <use xlink:href="#<?= e($social['symbol']) ?>"></use>
              </svg>
              </a>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
        <div class="col-6 col-lg-2">
          <h6 class="text-uppercase ls-4 mb-3" style="font-size:0.7rem;letter-spacing:0.14em;color:var(--text-muted);">Explore</h6>
          <ul class="list-unstyled mb-0 d-flex flex-column gap-2">
            <li><a class="text-decoration-none" href="index.php">Home</a></li>
            <li><a class="text-decoration-none" href="index.php#services">Services</a></li>
            <li><a class="text-decoration-none" href="index.php#portfolio">Work</a></li>
            <li><a class="text-decoration-none" href="courses.php">Learn</a></li>
            <li><a class="text-decoration-none" href="index.php#about">About</a></li>
            <li><a class="text-decoration-none" href="index.php#contact">Contact</a></li>
          </ul>
        </div>
        <div class="col-6 col-lg-2">
          <h6 class="text-uppercase ls-4 mb-3" style="font-size:0.7rem;letter-spacing:0.14em;color:var(--text-muted);">Work</h6>
          <ul class="list-unstyled mb-0 d-flex flex-column gap-2">
            <li><a class="text-decoration-none" href="index.php#portfolio">Featured Work</a></li>
            <li><a class="text-decoration-none" href="portfolio.php">All Projects</a></li>
            <li><a class="text-decoration-none" href="courses.php">Courses &amp; E-books</a></li>
            <li><a class="text-decoration-none" href="blog.php">Blog</a></li>
          </ul>
        </div>
        <div class="col-lg-4">
          <h6 class="text-uppercase ls-4 mb-3" style="font-size:0.7rem;letter-spacing:0.14em;color:var(--text-muted);">Contact</h6>
          <p class="mb-3">
            <?= nl2br_e(setting($settings, 'contact_blurb', setting($settings, 'footer_contact_blurb', 'Have an AI project, automation challenge, or a platform to build? Let\'s talk.'))) ?>
          </p>
          <h3 class="h4 mb-0">
            <a href="mailto:<?= e($contactEmail) ?>" class="text-decoration-none"><?= e($contactEmail) ?></a>
          </h3>
        </div>
      </div>
      <div class="row pt-4 border-top">
        <div class="col-md-6">
          <p class="mb-1 small text-white-50">&copy; <?= date('Y') ?> <?= e($copyrightName) ?>. All rights reserved.</p>
        </div>
        <div class="col-md-6 text-md-end">
          <p class="mb-0 small text-white-50"><?= e(setting($settings, 'site_tagline', 'AI Engineer & Full-Stack Developer')) ?></p>
        </div>
      </div>
    </div>
  </footer>
