<section class="section quote-page">
  <div class="wrap quote-grid">
    <div class="quote-intro">
      <p class="eyebrow">Free quote</p>
      <h1 class="display-xl">Request a free site visit and quotation.</h1>
      <p class="lead">Tell us a little about your space. We will call or WhatsApp you to arrange a visit, then send drawings with an itemised quotation.</p>
      <ol class="mini-steps">
        <li><strong>Today</strong><span>Send the form or a WhatsApp with photos.</span></li>
        <li><strong>Site visit</strong><span>We measure and talk through options.</span></li>
        <li><strong>Drawings &amp; quote</strong><span>Clear, itemised, no obligation.</span></li>
      </ol>
      <p class="muted">Prefer to chat? <a href="<?= e(whatsapp_link()) ?>" target="_blank" rel="noopener">WhatsApp <?= e(site('whatsapp')) ?></a> or call <a href="tel:<?= e(site('phone_href')) ?>"><?= e(site('phone')) ?></a>.</p>
    </div>
    <div class="form-card"><?= view('partials/lead-form', ['type' => 'quote']) ?></div>
  </div>
</section>
