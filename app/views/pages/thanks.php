<section class="section center-page">
  <div class="wrap narrow-wrap">
    <p class="eyebrow">Thank you</p>
    <h1 class="display-xl">We’ve received your enquiry.</h1>
    <p class="lead">Our team will contact you during working hours (<?= e(site('hours_text')) ?>). For anything urgent, message us on WhatsApp.</p>
    <div class="hero-actions"><a class="btn btn-solid" href="<?= e(whatsapp_link('Hello, I just sent an enquiry on your website.')) ?>" target="_blank" rel="noopener">WhatsApp <?= e(site('whatsapp')) ?></a><a class="btn btn-line" href="/projects">See our projects</a></div>
  </div>
</section>
<script>window.dataLayer&&window.dataLayer.push({event:'generate_lead'});</script>
