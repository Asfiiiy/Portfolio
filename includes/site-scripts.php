<?php

declare(strict_types=1);

$includeSwiperJs = isset($includeSwiperJs) ? (bool) $includeSwiperJs : false;
$includeLightboxJs = isset($includeLightboxJs) ? (bool) $includeLightboxJs : false;
$includeIsotopeJs = isset($includeIsotopeJs) ? (bool) $includeIsotopeJs : false;
$includeMainJs = isset($includeMainJs) ? (bool) $includeMainJs : false;

?>
  <script src="js/site-chrome.js"></script>
  <script src="js/jquery-1.11.0.min.js"></script>

  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
    integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
    crossorigin="anonymous"></script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"
    integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+"
    crossorigin="anonymous"></script>

<?php if ($includeSwiperJs): ?>
  <script src="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.js"></script>
<?php endif; ?>

<?php if ($includeLightboxJs || $includeMainJs): ?>
  <script src="js/plugins.js"></script>
<?php endif; ?>

<?php if ($includeLightboxJs): ?>
  <script type="text/javascript" src="js/lightbox.min.js"></script>
<?php endif; ?>

<?php if ($includeIsotopeJs): ?>
  <script src="https://unpkg.com/isotope-layout@3/dist/isotope.pkgd.min.js"></script>
<?php endif; ?>

<?php if ($includeMainJs): ?>
  <script src="js/script.js"></script>
<?php endif; ?>
</body>

</html>
