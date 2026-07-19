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

<style>
  /* Professional Contact Page Styles */
  
  /* Hero Section */
  .contact-hero {
    background: linear-gradient(135deg, var(--bs-yellow) 0%, var(--bs-orange) 100%);
    position: relative;
    overflow: hidden;
  }
  
  .contact-hero::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -30%;
    width: 80%;
    height: 200%;
    background: radial-gradient(circle, rgba(255,255,255,0.3) 1px, transparent 1px);
    background-size: 30px 30px;
    transform: rotate(15deg);
    pointer-events: none;
  }
  
  .contact-hero-content {
    position: relative;
    z-index: 1;
    padding: 4rem 2rem;
  }
  
  /* Back Link */
  .contact-back-link {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    color: var(--bs-black);
    font-size: 0.875rem;
    font-weight: 500;
    text-decoration: none;
    transition: all 0.3s ease;
    margin-bottom: 1rem;
  }
  
  .contact-back-link:hover {
    color: var(--bs-primary);
    transform: translateX(-5px);
  }
  
  .contact-back-link svg {
    width: 18px;
    height: 18px;
    stroke: currentColor;
  }
  
  /* Contact Info Cards */
  .contact-info-section {
    padding: 4rem 0;
    background: var(--bs-white);
  }
  
  .contact-info-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 2rem;
    margin-bottom: 3rem;
  }
  
  .contact-info-card {
    background: var(--bs-white);
    border: 1px solid var(--bs-orange);
    padding: 2rem;
    transition: all 0.3s ease;
    text-align: center;
  }
  
  .contact-info-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 40px rgba(0,0,0,0.08);
    border-color: var(--bs-primary);
  }
  
  .contact-info-icon {
    width: 60px;
    height: 60px;
    background: var(--bs-orange);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1.5rem;
    transition: all 0.3s ease;
  }
  
  .contact-info-card:hover .contact-info-icon {
    background: var(--bs-primary);
    transform: scale(1.1);
  }
  
  .contact-info-icon svg {
    width: 28px;
    height: 28px;
    stroke: var(--bs-black);
  }
  
  .contact-info-label {
    font-size: 0.7rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.1em;
    color: var(--bs-primary);
    margin-bottom: 0.5rem;
  }
  
  .contact-info-value {
    font-size: 1rem;
    font-weight: 500;
    color: var(--bs-black);
    margin: 0;
    word-break: break-word;
  }
  
  .contact-info-value a {
    color: var(--bs-black);
    text-decoration: none;
    transition: color 0.3s ease;
  }
  
  .contact-info-value a:hover {
    color: var(--bs-primary);
  }
  
  /* Form Container */
  .contact-form-container {
    background: var(--bs-white);
    border: 1px solid var(--bs-orange);
    padding: 2.5rem;
  }
  
  .contact-form-header {
    text-align: center;
    margin-bottom: 2rem;
  }
  
  .contact-form-header h2 {
    font-size: 1.75rem;
    font-weight: 700;
    margin-bottom: 0.5rem;
  }
  
  .contact-form-header p {
    color: var(--bs-gray);
    font-size: 0.875rem;
  }
  
  /* Form Styling */
  .contact-form .form-group {
    margin-bottom: 1.5rem;
  }
  
  .contact-form label {
    display: block;
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    color: var(--bs-black);
    margin-bottom: 0.5rem;
  }
  
  .contact-form .form-control {
    width: 100%;
    padding: 0.75rem 1rem;
    border: 1px solid var(--bs-orange);
    background: var(--bs-white);
    font-size: 0.9375rem;
    transition: all 0.3s ease;
  }
  
  .contact-form .form-control:focus {
    outline: none;
    border-color: var(--bs-primary);
    box-shadow: 0 0 0 3px rgba(240, 117, 108, 0.1);
  }
  
  .contact-form textarea.form-control {
    resize: vertical;
    min-height: 120px;
  }
  
  .contact-form select.form-control {
    cursor: pointer;
  }
  
  /* Submit Button */
  .contact-submit-btn {
    width: 100%;
    background: var(--bs-black);
    color: var(--bs-white);
    padding: 1rem;
    font-size: 0.875rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.1em;
    border: none;
    cursor: pointer;
    transition: all 0.3s ease;
  }
  
  .contact-submit-btn:hover {
    background: var(--bs-primary);
    transform: translateY(-2px);
  }
  
  .contact-submit-btn:active {
    transform: translateY(0);
  }
  
  /* Social Links */
  .contact-social-section {
    margin-top: 4rem;
    padding-top: 3rem;
    border-top: 1px solid var(--bs-orange);
    text-align: center;
  }
  
  .contact-social-title {
    font-size: 0.7rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.1em;
    color: var(--bs-primary);
    margin-bottom: 1rem;
  }
  
  .contact-social-links {
    display: flex;
    flex-wrap: wrap;
    gap: 1rem;
    justify-content: center;
  }
  
  .contact-social-link {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    background: var(--bs-orange);
    color: var(--bs-black);
    padding: 0.6rem 1.25rem;
    font-size: 0.8125rem;
    font-weight: 500;
    text-decoration: none;
    transition: all 0.3s ease;
  }
  
  .contact-social-link:hover {
    background: var(--bs-primary);
    color: var(--bs-white);
    transform: translateY(-2px);
  }
  
  .contact-social-link svg {
    width: 16px;
    height: 16px;
    stroke: currentColor;
  }
  
  /* Alert Messages */
  .contact-alert {
    padding: 1rem;
    margin-bottom: 1.5rem;
    border-left: 4px solid;
    font-size: 0.875rem;
  }
  
  .contact-alert-success {
    background: rgba(76, 175, 80, 0.1);
    border-left-color: #4caf50;
    color: #2e7d32;
  }
  
  .contact-alert-error {
    background: rgba(244, 67, 54, 0.1);
    border-left-color: #f44336;
    color: #c62828;
  }
  
  /* Responsive */
  @media (max-width: 991.98px) {
    .contact-hero-content {
      padding: 3rem 1.5rem;
    }
    
    .contact-hero-content h1 {
      font-size: 2rem;
    }
    
    .contact-info-section {
      padding: 3rem 0;
    }
    
    .contact-info-grid {
      gap: 1.5rem;
      margin-bottom: 2rem;
    }
    
    .contact-form-container {
      padding: 1.5rem;
    }
    
    .contact-form-header h2 {
      font-size: 1.5rem;
    }
  }
  
  @media (max-width: 767.98px) {
    .contact-info-card {
      padding: 1.5rem;
    }
    
    .contact-info-icon {
      width: 50px;
      height: 50px;
    }
    
    .contact-info-icon svg {
      width: 24px;
      height: 24px;
    }
    
    .contact-social-links {
      gap: 0.75rem;
    }
    
    .contact-social-link {
      padding: 0.5rem 1rem;
      font-size: 0.75rem;
    }
  }
  
  /* Animation */
  @keyframes fadeInUp {
    from {
      opacity: 0;
      transform: translateY(30px);
    }
    to {
      opacity: 1;
      transform: translateY(0);
    }
  }
  
  .contact-info-card {
    animation: fadeInUp 0.6s ease forwards;
    opacity: 0;
  }
  
  .contact-info-card:nth-child(1) { animation-delay: 0.1s; }
  .contact-info-card:nth-child(2) { animation-delay: 0.2s; }
  .contact-info-card:nth-child(3) { animation-delay: 0.3s; }
  
  .contact-form-container {
    animation: fadeInUp 0.6s ease 0.2s forwards;
    opacity: 0;
  }
</style>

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