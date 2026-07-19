<?php

declare(strict_types=1);

if (!isset($documentTitle) || $documentTitle === '') {
    $documentTitle = setting($settings, 'site_title', 'Syeda Atiqa Kanwal');
}

$includeSwiperCss = isset($includeSwiperCss) ? (bool) $includeSwiperCss : false;
$includeLightboxCss = isset($includeLightboxCss) ? (bool) $includeLightboxCss : false;

?>
<!doctype html>
<html lang="en">

<head>
  <title><?= e($documentTitle) ?></title>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous" />

<?php if ($includeSwiperCss): ?>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.css" />
<?php endif; ?>

<?php if ($includeLightboxCss): ?>
  <link rel="stylesheet" href="css/lightbox.min.css">
<?php endif; ?>

  <link rel="stylesheet" href="css/style.css">
</head>

<body>
