<?php $s = site(); ?>
<section class="page-hero page-hero-plain">
  <div class="wrap">
    <p class="eyebrow">Contact</p>
    <h1 class="display-xl">Talk to a pergola specialist.</h1>
    <p class="lead narrow">WhatsApp is the fastest way to reach us. Send photos of your space and we will come back with ideas and arrange a free site visit.</p>
  </div>
</section>
<section class="section section-tight">
  <div class="wrap contact-grid">
    <div class="contact-cards">
      <a class="contact-card" href="<?= e(whatsapp_link()) ?>" target="_blank" rel="noopener" data-track="whatsapp_contact"><span class="cc-label">WhatsApp</span><span class="cc-value"><?= e($s['whatsapp']) ?></span></a>
      <a class="contact-card" href="tel:<?= e($s['phone_href']) ?>" data-track="call_contact"><span class="cc-label">Phone</span><span class="cc-value"><?= e($s['phone']) ?></span></a>
      <a class="contact-card" href="mailto:<?= e($s['email']) ?>"><span class="cc-label">Email</span><span class="cc-value"><?= e($s['email']) ?></span></a>
      <div class="contact-card"><span class="cc-label">Office &amp; workshop</span><span class="cc-value small"><?= e($s['address']['street']) ?>, Dubai, UAE · <?= e($s['address']['po_box']) ?></span><span class="small muted"><?= e($s['hours_text']) ?></span>
        <a class="link-arrow" href="https://www.google.com/maps/search/?api=1&amp;query=<?= e(rawurlencode('Eco Pergola Technical Services LLC, Al Quoz Industrial Area 3, Dubai')) ?>" target="_blank" rel="noopener">Open in Google Maps</a></div>
    </div>
    <div class="form-card">
      <h2 class="display-md">Send a message</h2>
      <?= view('partials/lead-form', ['type' => 'contact']) ?>
    </div>
  </div>
</section>
