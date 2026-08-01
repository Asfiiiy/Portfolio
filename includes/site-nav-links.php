<?php

declare(strict_types=1);

/**
 * Main site navigation links.
 * Expects: $navLinkClass (callable)
 */

if (!isset($navLinkClass) || !is_callable($navLinkClass)) {
    return;
}

?>
              <li class="nav-item">
                <a class="<?= e($navLinkClass('home')) ?>" href="index.php">Home</a>
              </li>
              <li class="nav-item">
                <a class="<?= e($navLinkClass('services')) ?>" href="index.php#services">Services</a>
              </li>
              <li class="nav-item">
                <a class="<?= e($navLinkClass('portfolio')) ?>" href="index.php#portfolio">Work</a>
              </li>
              <li class="nav-item">
                <a class="<?= e($navLinkClass('courses')) ?>" href="courses.php">Learn</a>
              </li>
              <li class="nav-item">
                <a class="<?= e($navLinkClass('about')) ?>" href="index.php#about">About</a>
              </li>
              <li class="nav-item">
                <a class="<?= e($navLinkClass('contact')) ?>" href="index.php#contact">Contact</a>
              </li>
