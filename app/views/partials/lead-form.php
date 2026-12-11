<?php
Security::startSession();
$type = $type ?? 'quote';
$old = $_SESSION['form_old'] ?? [];
$err = $_SESSION['form_error'] ?? null;
unset($_SESSION['form_old'], $_SESSION['form_error']);
$o = fn($k) => e($old[$k] ?? '');
$preService = $old['service'] ?? ($_GET['service'] ?? ($service ?? ''));
?>
<form class="lead-form" method="post" action="/<?= e($type) ?>" id="form" data-lead-form novalidate>
  <?= Security::csrfField() ?>
  <input type="hidden" name="_ts" value="<?= time() ?>">
  <input type="hidden" name="source_page" value="<?= e(current_path()) ?>">
  <input type="hidden" name="utm" value="" data-utm>
  <div class="hp" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
  <div class="form-error" role="alert" data-form-error <?= $err ? '' : 'hidden' ?>><?= e($err) ?></div>
  <div class="field-row">
    <div class="field"><label for="f-name">Your name</label><input id="f-name" name="name" required autocomplete="name" value="<?= $o('name') ?>"></div>
    <div class="field"><label for="f-phone">Phone / WhatsApp</label><input id="f-phone" name="phone" type="tel" autocomplete="tel" inputmode="tel" placeholder="+971" value="<?= $o('phone') ?>"></div>
  </div>
  <div class="field-row">
    <div class="field"><label for="f-email">Email <span class="opt">(optional)</span></label><input id="f-email" name="email" type="email" autocomplete="email" value="<?= $o('email') ?>"></div>
    <div class="field"><label for="f-location">Area / community</label><input id="f-location" name="location" placeholder="e.g. Dubai Hills" value="<?= $o('location') ?>"></div>
  </div>
  <?php if ($type === 'quote'): ?>
  <div class="field">
    <label for="f-service">What would you like?</label>
    <select id="f-service" name="service">
      <option value="">Not sure yet, please advise</option>
      <?php foreach (Content::services() as $sv): ?>
      <option value="<?= e($sv['name']) ?>" <?= $preService === $sv['name'] || $preService === $sv['slug'] ? 'selected' : '' ?>><?= e($sv['name']) ?></option>
      <?php endforeach ?>
    </select>
  </div>
  <?php endif ?>
  <div class="field"><label for="f-message"><?= $type === 'quote' ? 'Tell us about the space (approximate size, villa / rooftop / restaurant)' : 'Message' ?></label><textarea id="f-message" name="message" rows="4"><?= $o('message') ?></textarea></div>
  <?php if ($k = config('turnstile.site_key')): ?>
  <div class="cf-turnstile" data-sitekey="<?= e($k) ?>"></div>
  <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
  <?php endif ?>
  <div class="form-foot">
    <button class="btn btn-solid" type="submit" data-track="<?= e($type) ?>_submit"><?= $type === 'quote' ? 'Request my free quote' : 'Send message' ?></button>
    <p class="small muted">We reply within working hours. By sending this form you agree to our <a href="/privacy-policy">privacy policy</a>.</p>
  </div>
</form>
