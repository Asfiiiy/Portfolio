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

?>
  <header id="top" class="position-sticky top-0 start-0" style="z-index:10;">
    <nav class="navbar navbar-expand-xl bg-white fixed-top site-navbar">
      <div class="container-fluid d-flex align-items-center justify-content-between gap-2">
          <a class="navbar-brand d-flex align-items-center flex-shrink-0 me-0" href="index.php">
            <span class="site-wordmark site-wordmark--striped" id="logo">Atiqa.</span>
          </a>
          <div class="d-none d-xl-flex align-items-center flex-grow-1 justify-content-end gap-4 ms-3">
            <div class="icon nav-socials d-flex align-items-center flex-wrap gap-2">
              <?php foreach ($headerSocials as $social): ?>
              <a href="<?= e($social['url'] !== '' ? $social['url'] : '#') ?>" class="text-decoration-none" target="_blank" rel="noopener noreferrer">
                <svg class="<?= e($social['symbol']) ?>" width="24" height="24">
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
            <svg class="text-primary menu" width="32" height="32">
              <use xlink:href="#menu"></use>
            </svg>
          </span>
        </button>
        <div class="offcanvas offcanvas-end d-xl-none text-white bg-black" tabindex="-1" id="offcanvasNavbar" aria-labelledby="offcanvasNavbarLabel">
          <div class="offcanvas-header">
            <button type="button" class="btn-close btn-close-white ms-3" data-bs-dismiss="offcanvas"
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
