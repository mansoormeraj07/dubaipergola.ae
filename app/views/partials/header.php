<header class="site-header" data-header>
  <div class="wrap header-inner">
    <a class="logo" href="/" aria-label="Dubai Pergola home">
      <svg class="logo-mark" viewBox="0 0 40 40" aria-hidden="true"><rect x="3" y="7" width="34" height="3" fill="currentColor"/><g fill="currentColor" opacity=".9"><rect x="6" y="13" width="28" height="1.6"/><rect x="6" y="17" width="28" height="1.6"/><rect x="6" y="21" width="28" height="1.6"/></g><rect x="6" y="10" width="3" height="25" fill="currentColor"/><rect x="31" y="10" width="3" height="25" fill="currentColor"/></svg>
      <span class="logo-text">Dubai<em>Pergola</em></span>
    </a>
    <nav class="nav" aria-label="Main" data-nav>
      <ul>
        <li class="has-mega">
          <a href="/services" class="<?= (is_active('/services') || is_active('/pergola')) ? 'active' : '' ?>" aria-haspopup="true">Pergolas</a>
          <div class="mega" role="region" aria-label="Pergola services">
            <div class="wrap mega-grid">
              <?php foreach (Content::groups() as $g => [$title, $sub]): ?>
              <div>
                <p class="mega-title"><?= e($title) ?></p>
                <ul>
                  <?php foreach (Content::services($g) as $s): ?>
                  <li><a href="<?= e($s['path']) ?>"><?= e($s['name']) ?></a></li>
                  <?php endforeach ?>
                </ul>
              </div>
              <?php endforeach ?>
              <div class="mega-cta">
                <p class="mega-title">Not sure which pergola?</p>
                <p>Compare roof types, options and finishes side by side.</p>
                <a class="link-arrow" href="/products">Compare pergola systems</a>
                <a class="link-arrow" href="/knowledge-centre/pergola-price-dubai">How pricing works</a>
              </div>
            </div>
          </div>
        </li>
        <li><a href="/products" class="<?= is_active('/products') ? 'active' : '' ?>">Systems</a></li>
        <li><a href="/projects" class="<?= is_active('/projects') ? 'active' : '' ?>">Projects</a></li>
        <li><a href="/gallery" class="<?= is_active('/gallery') ? 'active' : '' ?>">Gallery</a></li>
        <li><a href="/knowledge-centre" class="<?= is_active('/knowledge-centre') ? 'active' : '' ?>">Guides</a></li>
        <li><a href="/about" class="<?= is_active('/about') ? 'active' : '' ?>">About</a></li>
        <li><a href="/contact" class="<?= is_active('/contact') ? 'active' : '' ?>">Contact</a></li>
      </ul>
      <div class="nav-mobile-cta">
        <a class="btn btn-solid" href="/quote">Request a free quote</a>
        <a class="btn btn-line" href="tel:<?= e(site('phone_href')) ?>">Call <?= e(site('phone')) ?></a>
      </div>
    </nav>
    <div class="header-cta">
      <a class="header-phone" href="tel:<?= e(site('phone_href')) ?>" data-track="call_header"><?= e(site('phone')) ?></a>
      <a class="btn btn-solid btn-sm" href="/quote">Free quote</a>
      <button class="burger" type="button" aria-label="Open menu" aria-expanded="false" data-burger><span></span><span></span></button>
    </div>
  </div>
</header>
