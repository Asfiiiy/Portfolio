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

$contactEmail = setting($settings, 'contact_email', 'contact@yourwebsite.com');
$footerNewsletter = setting($settings, 'footer_newsletter_text', 'Subscribe to newsletter to get some updates related with branding, designs and more.');

$headerSocials = [
    ['symbol' => 'skype', 'url' => setting($settings, 'social_skype', '#')],
    ['symbol' => 'snapchat', 'url' => setting($settings, 'social_snapchat', '#')],
    ['symbol' => 'telegram', 'url' => setting($settings, 'social_telegram', '#')],
    ['symbol' => 'tumblr', 'url' => setting($settings, 'social_tumblr', '#')],
    ['symbol' => 'twitter', 'url' => setting($settings, 'social_twitter', '#')],
    ['symbol' => 'whatsapp', 'url' => setting($settings, 'social_whatsapp', '#')],
    ['symbol' => 'github', 'url' => setting($settings, 'social_github', '#')],
    ['symbol' => 'facebook', 'url' => setting($settings, 'social_facebook', '#')],
    ['symbol' => 'messenger', 'url' => setting($settings, 'social_messenger', '#')],
    ['symbol' => 'behance', 'url' => setting($settings, 'social_behance', '#')],
];

$footerSocials = $headerSocials;
