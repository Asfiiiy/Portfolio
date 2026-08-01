<?php

declare(strict_types=1);

if (!isset($activeNav)) {
    $activeNav = '';
}

$navLinkClass = function ($slug) use ($activeNav) {
    $class = 'nav-link text-uppercase ls-4';
    if ($activeNav === $slug) {
        $class .= ' active';
    }
    return $class;
};

$brandTagline = isset($siteTagline) ? (string) $siteTagline : 'AI Engineer & Full-Stack Developer';

?>
  <header id="top" class="position-fixed top-0 start-0 w-100">
    <nav class="navbar navbar-expand-xl navbar-dark fixed-top site-navbar" aria-label="Primary">
      <div class="container-fluid d-flex align-items-center justify-content-between gap-2">
          <a class="navbar-brand d-flex align-items-center flex-shrink-0 me-0" href="index.php">
            <span class="site-brand-lockup">
              <span class="site-wordmark site-wordmark--striped" id="logo">Atiqa.</span>
              <span class="site-brand-sub"><?= e($brandTagline) ?></span>
            </span>
          </a>
          <div class="d-none d-xl-flex align-items-center flex-grow-1 justify-content-end gap-4 ms-3">
            <div class="icon nav-socials d-flex align-items-center flex-wrap gap-2">
              <?php foreach ($headerSocials as $social): ?>
              <?php
                $socialUrl = isset($social['url']) && $social['url'] !== '' ? (string) $social['url'] : '#';
                $isMailto = strncasecmp($socialUrl, 'mailto:', 7) === 0;
              ?>
              <a href="<?= e($socialUrl) ?>"
                class="text-decoration-none"
                <?php if (!$isMailto): ?>target="_blank" rel="noopener noreferrer"<?php endif; ?>
                aria-label="<?= e($social['symbol']) ?>">
                <svg class="<?= e($social['symbol']) ?>" width="20" height="20" aria-hidden="true">
                  <use xlink:href="#<?= e($social['symbol']) ?>"></use>
                </svg>
              </a>
              <?php endforeach; ?>
            </div>
            <ul class="navbar-nav site-navbar-menu flex-row align-items-center gap-3 mb-0">
              <?php require __DIR__ . '/site-nav-links.php'; ?>
            </ul>
          </div>
        <button class="navbar-toggler border-0 flex-shrink-0 d-xl-none" type="button" data-bs-toggle="offcanvas"
          data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar" aria-label="Open menu">
          <span class="navabar-toggler-icon">
            <svg class="text-primary menu" width="28" height="28" aria-hidden="true">
              <use xlink:href="#menu"></use>
            </svg>
          </span>
        </button>
        <div class="offcanvas offcanvas-end d-xl-none text-white" tabindex="-1" id="offcanvasNavbar" aria-labelledby="offcanvasNavbarLabel">
          <div class="offcanvas-header">
            <span class="site-brand-lockup">
              <span class="site-wordmark site-wordmark--light" id="offcanvasNavbarLabel">Atiqa.</span>
              <span class="site-brand-sub"><?= e($brandTagline) ?></span>
            </span>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"
              aria-label="Close"></button>
          </div>
          <div class="offcanvas-body">
            <ul class="navbar-nav flex-grow-1 p-4">
              <?php require __DIR__ . '/site-nav-links.php'; ?>
            </ul>
          </div>
        </div>
      </div>
    </nav>
  </header>
