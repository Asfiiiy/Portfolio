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
                <a class="<?= e($navLinkClass('portfolio')) ?>" href="portfolio.php">Portfolio</a>
              </li>
              <li class="nav-item">
                <a class="<?= e($navLinkClass('blog')) ?>" href="blog.php">Blog</a>
              </li>
              <li class="nav-item">
                <a class="<?= e($navLinkClass('contact')) ?>" href="contact.php">Contact</a>
              </li>
