<?php

declare(strict_types=1);

/**
 * Contact form partial.
 * Expects: $contactFormAction (string), optional $contactInterestPrefill (string)
 */

if (!isset($contactFormAction) || $contactFormAction === '') {
    $contactFormAction = 'contact.php';
}

$contactFlash = getFlash();
$interestValue = isset($contactInterestPrefill) ? (string) $contactInterestPrefill : '';
if (isset($_POST['message']) && trim((string) $_POST['message']) !== '') {
    $messageValue = (string) $_POST['message'];
} else {
    $messageValue = $interestValue;
}

$projectTypeValue = isset($_POST['project_type']) ? (string) $_POST['project_type'] : '';
$projectTypeOptions = [
    '' => 'Select project type',
    'AI Chatbot / LLM App' => 'AI Chatbot / LLM App',
    'RAG Pipeline' => 'RAG Pipeline',
    'Automation (n8n)' => 'Automation (n8n)',
    'Full-Stack Platform' => 'Full-Stack Platform',
    'ML / Data Engineering' => 'ML / Data Engineering',
    'Other' => 'Other',
];

?>
<?php if ($contactFlash !== null): ?>
<div class="alert contact-alert rounded-4 mb-4 <?= $contactFlash['type'] === 'error' ? 'alert-danger' : 'alert-success' ?>" role="alert">
  <?= e($contactFlash['message']) ?>
</div>
<?php endif; ?>
<form method="post" action="<?= e($contactFormAction) ?>">
  <?= publicCsrfField() ?>
  <input type="hidden" name="contact_form" value="1">
  <input type="hidden" name="contact_return" value="<?= e($contactFormAction) ?>">
  <div class="contact-honeypot" aria-hidden="true">
    <label for="website">Website</label>
    <input type="text" name="website" id="website" tabindex="-1" autocomplete="off">
  </div>
  <div class="mb-3">
    <label class="form-label text-secondary small text-uppercase" style="letter-spacing:0.08em;" for="name">Name</label>
    <input type="text" class="form-control p-3" name="name" id="name" required
      placeholder="Your name" value="<?= e(isset($_POST['name']) ? (string) $_POST['name'] : '') ?>" autocomplete="name">
  </div>
  <div class="mb-3">
    <label class="form-label text-secondary small text-uppercase" style="letter-spacing:0.08em;" for="email">Email</label>
    <input type="email" class="form-control p-3" name="email" id="email" required
      placeholder="Your email" value="<?= e(isset($_POST['email']) ? (string) $_POST['email'] : '') ?>" autocomplete="email">
  </div>
  <div class="mb-3">
    <label class="form-label text-secondary small text-uppercase" style="letter-spacing:0.08em;" for="project_type">Project type</label>
    <select class="form-control form-select p-3" name="project_type" id="project_type" required>
      <?php foreach ($projectTypeOptions as $value => $label): ?>
      <option value="<?= e($value) ?>" <?= $projectTypeValue === $value ? 'selected' : '' ?>><?= e($label) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="mb-3">
    <label class="form-label text-secondary small text-uppercase" style="letter-spacing:0.08em;" for="message">Message</label>
    <textarea class="form-control p-3" name="message" id="message" rows="5" required
      placeholder="Tell me about your project"><?= e($messageValue) ?></textarea>
  </div>
  <div class="d-grid">
    <button type="submit" class="btn btn-primary btn-lg text-uppercase">
      Send Message
    </button>
  </div>
</form>
