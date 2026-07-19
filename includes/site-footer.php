<?php

declare(strict_types=1);

$copyrightName = trim($heroNameLine1 . ' ' . $heroNameLine2);
if ($copyrightName === '') {
    $copyrightName = 'Syeda Atiqa Kanwal';
}

?>
  <footer id="footer" class="bg-black text-white py-5">
    <div class="container-sm">
      <div class="row g-md-5 my-5">
        <div class="col-md-4">
          <div class="info-box">
            <a href="index.php" class="text-decoration-none d-inline-block">
              <span class="site-wordmark site-wordmark--light">Atiqa.</span>
            </a>
            <p class="py-4">
              <?= nl2br_e($footerNewsletter) ?>
            </p>
            <div class="social-links">
              <?php foreach ($footerSocials as $social): ?>
              <a href="<?= e($social['url'] !== '' ? $social['url'] : '#') ?>" class="text-decoration-none text-white me-2" target="_blank" rel="noopener noreferrer">
              <svg class="<?= e($social['symbol']) ?>" width="24" height="24">
                <use xlink:href="#<?= e($social['symbol']) ?>"></use>
              </svg>
              </a>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="row">
            <div class="col-6">
              <ul class="list-unstyled">
                <li>
                  <a class="text-decoration-none text-white" href="index.php">Home</a>
                </li>
                <li>
                  <a class="text-decoration-none text-white" href="portfolio.php">Portfolio</a>
                </li>
                <li>
                  <a class="text-decoration-none text-white" href="blog.php">Blog</a>
                </li>
              </ul>
            </div>
            <div class="col-6">
              <h6>
                <a class="text-decoration-none text-white" href="contact.php">Contact</a>
              </h6>
            </div>
          </div>
        </div>
        <div class="col-md-5">
          <p>
            <?= nl2br_e(setting($settings, 'footer_contact_blurb', 'Just feel free to contact if you wanna collaborate with me, or simply have a conversation.')) ?>
          </p>
          <h3>
            <a href="mailto:<?= e($contactEmail) ?>" class="text-white text-decoration-none"><?= e($contactEmail) ?></a>
          </h3>
        </div>
      </div>
      <div class="row pt-4 mt-2 border-top border-secondary border-opacity-25">
        <div class="col-12">
          <p class="mb-1 small text-white-50">&copy; <?= date('Y') ?> <?= e($copyrightName) ?>. All rights reserved.</p>
          <p class="mb-0 small text-white-50"><?= e(setting($settings, 'hero_subtitle', 'Gold Medalist in Artificial Intelligence')) ?></p>
        </div>
      </div>
    </div>
  </footer>
