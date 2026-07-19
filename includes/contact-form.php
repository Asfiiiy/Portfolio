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
    <input type="text" class="form-control p-3 rounded-4" name="name" id="name" required
      placeholder="your name" value="<?= e(isset($_POST['name']) ? (string) $_POST['name'] : '') ?>">
  </div>
  <div class="mb-3">
    <input type="email" class="form-control p-3 rounded-4" name="email" id="email" required
      placeholder="your email" value="<?= e(isset($_POST['email']) ? (string) $_POST['email'] : '') ?>">
  </div>
  <div class="mb-3">
    <textarea class="form-control p-3 rounded-4" name="message" id="message" rows="5" required
      placeholder="your message"><?= e($messageValue) ?></textarea>
  </div>
  <div class="d-grid">
    <button type="submit" class="btn btn-dark btn-lg text-uppercase rounded-4">
      Submit
    </button>
  </div>
</form>
