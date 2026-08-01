<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

handleContactFormSubmission('contact.php');

$settings = getAllSettings();
require_once __DIR__ . '/includes/public-site-vars.php';

$contactInterestPrefill = '';
if (isset($_GET['interest']) && trim((string) $_GET['interest']) !== '') {
    $contactInterestPrefill = trim((string) $_GET['interest']);
}

$contactPhone = setting($settings, 'contact_phone', '');
$contactLocation = setting($settings, 'contact_location', '');
$contactBlurb = setting($settings, 'footer_contact_blurb', 'Reach out to discuss AI automation, intelligent workflows, or custom web development.');
$activeNav = 'contact';
$documentTitle = 'Contact — ' . setting($settings, 'site_title', 'Syeda Atiqa Kanwal');
$contactFormAction = 'contact.php';
if ($contactInterestPrefill !== '') {
    $contactFormAction = 'contact.php?interest=' . rawurlencode($contactInterestPrefill);
}

$includeSwiperCss = false;
$includeLightboxCss = false;
$includeSwiperJs = false;
$includeLightboxJs = false;
$includeIsotopeJs = false;
$includeMainJs = false;

require_once __DIR__ . '/includes/site-head.php';
require_once __DIR__ . '/includes/site-svg-icons.php';
require_once __DIR__ . '/includes/site-header.php';

?>


<main class="contact-page">
  
  <!-- Hero Section -->
  <div class="contact-hero">
    <div class="container">
      <div class="contact-hero-content text-center">
        <a href="index.php" class="contact-back-link d-inline-flex">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M19 12H5M12 19l-7-7 7-7"/>
          </svg>
          Back to Home
        </a>
        <h1 class="display-3 mb-3">Let's Connect</h1>
        <p class="fs-5 mb-0" style="max-width: 600px; margin: 0 auto; color: var(--bs-black);">
          <?= nl2br_e($contactBlurb) ?>
        </p>
      </div>
    </div>
  </div>
  
  <!-- Contact Information & Form -->
  <div class="contact-info-section">
    <div class="container">
      
      <!-- Contact Info Cards -->
      <div class="contact-info-grid">
        <!-- Email Card -->
        <div class="contact-info-card">
          <div class="contact-info-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
              <rect x="2" y="4" width="20" height="16" rx="2" ry="2"/>
              <polyline points="22,7 12,14 2,7"/>
            </svg>
          </div>
          <div class="contact-info-label">Email Me</div>
          <p class="contact-info-value">
            <a href="mailto:<?= e($contactEmail) ?>"><?= e($contactEmail) ?></a>
          </p>
        </div>
        
        <!-- Phone Card -->
        <?php if ($contactPhone !== ''): ?>
        <div class="contact-info-card">
          <div class="contact-info-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
              <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
            </svg>
          </div>
          <div class="contact-info-label">Call Me</div>
          <p class="contact-info-value">
            <a href="tel:<?= e(preg_replace('/\s+/', '', $contactPhone)) ?>"><?= e($contactPhone) ?></a>
          </p>
        </div>
        <?php endif; ?>
        
        <!-- Location Card -->
        <?php if ($contactLocation !== ''): ?>
        <div class="contact-info-card">
          <div class="contact-info-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
              <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
              <circle cx="12" cy="10" r="3"/>
            </svg>
          </div>
          <div class="contact-info-label">Location</div>
          <p class="contact-info-value"><?= e($contactLocation) ?></p>
        </div>
        <?php endif; ?>
      </div>
      
      <!-- Contact Form -->
      <div class="row justify-content-center">
        <div class="col-lg-8">
          <div class="contact-form-container">
            <div class="contact-form-header">
              <h2>Send a Message</h2>
              <p>I'll get back to you within 24 hours</p>
            </div>
            
            <?php require __DIR__ . '/includes/contact-form.php'; ?>
          </div>
        </div>
      </div>
      
      <!-- Social Links -->
      <?php if (!empty($headerSocials)): ?>
      <div class="contact-social-section">
        <div class="contact-social-title">Connect With Me</div>
        <div class="contact-social-links">
          <?php foreach ($headerSocials as $social): ?>
          <a href="<?= e($social['url'] !== '' ? $social['url'] : '#') ?>" 
             class="contact-social-link" 
             target="_blank" 
             rel="noopener noreferrer">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
              <?php 
                $symbol = strtolower($social['symbol']);
                if ($symbol === 'github'): ?>
                <path d="M9 19c-5 1.5-5-2.5-7-3m14 6v-3.87a3.37 3.37 0 0 0-.94-2.61c3.14-.35 6.44-1.54 6.44-7A5.44 5.44 0 0 0 20 4.77 5.07 5.07 0 0 0 19.91 1S18.73.65 16 2.48a13.38 13.38 0 0 0-7 0C6.27.65 5.09 1 5.09 1A5.07 5.07 0 0 0 5 4.77a5.44 5.44 0 0 0-1.5 3.78c0 5.42 3.3 6.61 6.44 7A3.37 3.37 0 0 0 9 18.13V22"/>
              <?php elseif ($symbol === 'linkedin'): ?>
                <path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"/>
                <rect x="2" y="9" width="4" height="12"/>
                <circle cx="4" cy="4" r="2"/>
              <?php elseif ($symbol === 'twitter'): ?>
                <path d="M23 3a10.9 10.9 0 0 1-3.14 1.53 4.48 4.48 0 0 0-7.86 3v1A10.66 10.66 0 0 1 3 4s-4 9 5 13a11.64 11.64 0 0 1-7 2c9 5 20 0 20-11.5a4.5 4.5 0 0 0-.08-.83A7.72 7.72 0 0 0 23 3z"/>
              <?php else: ?>
                <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/>
              <?php endif; ?>
            </svg>
            <?= e(ucfirst($social['symbol'])) ?>
          </a>
          <?php endforeach; ?>
        </div>
      </div>
      <?php endif; ?>
      
    </div>
  </div>
  
</main>

<?php require_once __DIR__ . '/includes/site-footer.php'; ?>
<?php require_once __DIR__ . '/includes/site-scripts.php'; ?>
