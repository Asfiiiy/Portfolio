<?php

declare(strict_types=1);

if (!isset($documentTitle) || $documentTitle === '') {
    $documentTitle = setting($settings, 'site_title', 'Atiqa. | AI Engineer & Full-Stack Developer');
}

if (!isset($page_title) || $page_title === '') {
    $page_title = $documentTitle;
}

if (!isset($page_description) || $page_description === '') {
    $page_description = setting(
        $settings,
        'hero_subheadline',
        'AI Engineer and Full-Stack Developer specialising in RAG pipelines, LLM apps, n8n automation, and production web platforms.'
    );
}

if (!isset($page_og_title) || $page_og_title === '') {
    $page_og_title = $page_title;
}

if (!isset($page_og_desc) || $page_og_desc === '') {
    $page_og_desc = $page_description;
}

if (!isset($site_url) || $site_url === '') {
    if (defined('SITE_URL') && SITE_URL !== '') {
        $site_url = rtrim((string) SITE_URL, '/');
    } else {
        $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
            || (isset($_SERVER['SERVER_PORT']) && (string) $_SERVER['SERVER_PORT'] === '443');
        $host = isset($_SERVER['HTTP_HOST']) ? (string) $_SERVER['HTTP_HOST'] : 'localhost';
        $site_url = ($https ? 'https' : 'http') . '://' . $host;
    }
}

$requestUri = isset($_SERVER['REQUEST_URI']) ? (string) $_SERVER['REQUEST_URI'] : '/';
$requestPath = parse_url($requestUri, PHP_URL_PATH);
if (!is_string($requestPath) || $requestPath === '') {
    $requestPath = '/';
}
$canonical_url = $site_url . $requestPath;

if (!isset($page_og_image) || $page_og_image === '') {
    $page_og_image = $site_url . '/images/hero-atiqa.png';
}

if (!isset($page_og_type) || $page_og_type === '') {
    $page_og_type = 'website';
}

$includeSwiperCss = isset($includeSwiperCss) ? (bool) $includeSwiperCss : false;
$includeLightboxCss = isset($includeLightboxCss) ? (bool) $includeLightboxCss : false;

?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title><?= e($page_title) ?></title>
  <meta name="description" content="<?= e($page_description) ?>" />
  <meta name="robots" content="index, follow" />
  <link rel="canonical" href="<?= e($canonical_url) ?>" />

  <meta property="og:type" content="<?= e($page_og_type) ?>" />
  <meta property="og:title" content="<?= e($page_og_title) ?>" />
  <meta property="og:description" content="<?= e($page_og_desc) ?>" />
  <meta property="og:url" content="<?= e($canonical_url) ?>" />
  <meta property="og:image" content="<?= e($page_og_image) ?>" />
  <meta property="og:site_name" content="Atiqa." />

  <meta name="twitter:card" content="summary_large_image" />
  <meta name="twitter:title" content="<?= e($page_og_title) ?>" />
  <meta name="twitter:description" content="<?= e($page_og_desc) ?>" />
  <meta name="twitter:image" content="<?= e($page_og_image) ?>" />

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous" />

<?php if ($includeSwiperCss): ?>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.css" />
<?php endif; ?>

<?php if ($includeLightboxCss): ?>
  <link rel="stylesheet" href="css/lightbox.min.css">
<?php endif; ?>

  <link rel="stylesheet" href="css/style.css">

<?php if (!empty($page_schema) && is_string($page_schema)): ?>
  <script type="application/ld+json"><?= $page_schema ?></script>
<?php endif; ?>
</head>

<body>
