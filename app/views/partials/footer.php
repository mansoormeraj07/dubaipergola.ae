<?php $s = site(); ?>
<section class="cta-band">
  <div class="wrap cta-band-inner">
    <div>
      <p class="eyebrow">Free site visit · Written quotation</p>
      <h2 class="display-md">Let’s design the shade your outdoor space deserves.</h2>
    </div>
    <div class="cta-band-actions">
      <a class="btn btn-light" href="/quote">Request a quote</a>
      <a class="btn btn-line-light" href="<?= e(whatsapp_link()) ?>" target="_blank" rel="noopener" data-track="whatsapp_band">WhatsApp us</a>
    </div>
  </div>
</section>
<footer class="site-footer">
  <div class="wrap footer-grid">
    <div class="footer-brand">
      <a class="logo logo-light" href="/" aria-label="Dubai Pergola home">
        <svg class="logo-mark" viewBox="0 0 40 40" aria-hidden="true"><rect x="3" y="7" width="34" height="3" fill="currentColor"/><g fill="currentColor" opacity=".9"><rect x="6" y="13" width="28" height="1.6"/><rect x="6" y="17" width="28" height="1.6"/><rect x="6" y="21" width="28" height="1.6"/></g><rect x="6" y="10" width="3" height="25" fill="currentColor"/><rect x="31" y="10" width="3" height="25" fill="currentColor"/></svg>
        <span class="logo-text">Dubai<em>Pergola</em></span>
      </a>
      <p><?= e($s['tagline']) ?>.</p>
      <p class="small muted"><?= e($s['parent_note']) ?></p>
      <ul class="cert-list" aria-label="Certifications">
        <?php foreach ($s['certifications'] as $c): ?><li><?= e($c['code']) ?></li><?php endforeach ?>
      </ul>
    </div>
    <div>
      <p class="footer-title">Pergolas</p>
      <ul>
        <?php foreach (Content::services('systems') as $sv): ?><li><a href="<?= e($sv['path']) ?>"><?= e($sv['name']) ?></a></li><?php endforeach ?>
        <li><a href="/knowledge-centre/pergola-price-dubai">Pergola prices</a></li>
      </ul>
    </div>
    <div>
      <p class="footer-title">Spaces &amp; areas</p>
      <ul>
        <?php foreach (array_merge(Content::services('applications'), Content::services('services')) as $sv): ?><li><a href="<?= e($sv['path']) ?>"><?= e($sv['name']) ?></a></li><?php endforeach ?>
        <?php foreach (Content::locations('emirate') as $l): ?><li><a href="<?= e($l['path']) ?>">Pergolas in <?= e($l['city']) ?></a></li><?php endforeach ?>
      </ul>
    </div>
    <div>
      <p class="footer-title">Visit or call</p>
      <address>
        <?= e($s['address']['street']) ?><br><?= e($s['address']['locality']) ?>, UAE<br><?= e($s['address']['po_box']) ?>
      </address>
      <p><a href="tel:<?= e($s['phone_href']) ?>"><?= e($s['phone']) ?></a><br>
        <a href="<?= e(whatsapp_link()) ?>" target="_blank" rel="noopener">WhatsApp <?= e($s['whatsapp']) ?></a><br>
        <a href="mailto:<?= e($s['email']) ?>"><?= e($s['email']) ?></a></p>
      <p class="small muted"><?= e($s['hours_text']) ?></p>
    </div>
  </div>
  <div class="wrap footer-bottom">
    <p>© <?= date('Y') ?> <?= e($s['legal_name']) ?>. All rights reserved.</p>
    <ul>
      <li><a href="/privacy-policy">Privacy</a></li>
      <li><a href="/terms">Terms</a></li>
      <li><a href="/sitemap">Sitemap</a></li>
    </ul>
  </div>
  <div class="wrap footer-credit">
    <p>Developed by <a href="https://heptix.ae/" rel="noopener" target="_blank">Heptix Technologies</a> · <a href="tel:+971589021050">058 902 1050</a></p>
  </div>
</footer>
