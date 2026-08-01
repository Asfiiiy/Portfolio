<?php

declare(strict_types=1);

if (!isset($settings) || !is_array($settings)) {
    $settings = getAllSettings();
}

$heroNameLine1 = setting($settings, 'hero_name_line1', '');
$heroNameLine2 = setting($settings, 'hero_name_line2', '');
if ($heroNameLine1 === '' && $heroNameLine2 === '') {
    $heroNameFull = setting($settings, 'hero_name', 'Syeda Atiqa Kanwal');
    $nameParts = preg_split('/\s+/', trim($heroNameFull), 2);
    $heroNameLine1 = isset($nameParts[0]) ? $nameParts[0] : $heroNameFull;
    $heroNameLine2 = isset($nameParts[1]) ? $nameParts[1] : '';
}

$contactEmail = setting(
    $settings,
    'contact_email',
    setting($settings, 'social_email', 'hello@zeviqai.co.uk')
);
$footerNewsletter = setting(
    $settings,
    'footer_newsletter_text',
    'AI Engineer & Full-Stack Developer · ZevIQ AI'
);
$siteTagline = setting($settings, 'site_tagline', 'AI Engineer & Full-Stack Developer');

if (defined('SITE_URL') && SITE_URL !== '') {
    $site_url = rtrim((string) SITE_URL, '/');
} else {
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (isset($_SERVER['SERVER_PORT']) && (string) $_SERVER['SERVER_PORT'] === '443');
    $host = isset($_SERVER['HTTP_HOST']) ? (string) $_SERVER['HTTP_HOST'] : 'localhost';
    $site_url = rtrim(($https ? 'https' : 'http') . '://' . $host, '/');
}

$headerSocials = [
    ['symbol' => 'linkedin', 'url' => setting($settings, 'social_linkedin', '#')],
    ['symbol' => 'github', 'url' => setting($settings, 'social_github', '#')],
    ['symbol' => 'instagram', 'url' => setting($settings, 'social_instagram', '#')],
    ['symbol' => 'facebook', 'url' => setting($settings, 'social_facebook', '#')],
    ['symbol' => 'gmail', 'url' => setting($settings, 'social_gmail', 'mailto:hello@zeviqai.co.uk')],
];

$footerSocials = $headerSocials;

$social_linkedin = setting($settings, 'social_linkedin', '#');
$social_github = setting($settings, 'social_github', '#');
$social_instagram = setting($settings, 'social_instagram', '#');
$social_facebook = setting($settings, 'social_facebook', '#');
$social_gmail = setting($settings, 'social_gmail', 'mailto:hello@zeviqai.co.uk');
