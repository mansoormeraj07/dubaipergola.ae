<?php
$related = array_values(array_filter(array_map([Content::class, 'service'], $svc['related'] ?? []), fn($r) => $r && !$r['draft']));
$projects = Content::projectsBySlugs($svc['projects'] ?? []);
?>
<?php if ($svc['draft']): ?><div class="draft-banner wrap">Draft preview: this page is not published, not linked and not in the sitemap.</div><?php endif ?>
<section class="page-hero">
  <div class="wrap page-hero-grid">
    <div class="page-hero-text">
      <p class="eyebrow"><?= e($svc['kicker']) ?></p>
      <h1 class="display-xl"><?= e($svc['h1']) ?></h1>
      <p class="lead"><?= e($svc['intro']) ?></p>
      <div class="hero-actions">
        <a class="btn btn-solid" href="/quote?service=<?= e(rawurlencode($svc['slug'])) ?>">Get a free quote</a>
        <a class="btn btn-line" href="<?= e(whatsapp_link('Hello, I am interested in ' . strtolower($svc['name']) . '.')) ?>" target="_blank" rel="noopener" data-track="whatsapp_service">WhatsApp us</a>
      </div>
    </div>
    <div class="page-hero-media"><?= picture($svc['image'], 'page-hero-img', '(min-width: 900px) 50vw, 100vw', true) ?></div>
  </div>
</section>

<section class="section section-tight">
  <div class="wrap content-grid">
    <article class="prose">
      <?php foreach ($svc['sections'] as [$h, $p]): ?>
      <h2><?= e($h) ?></h2>
      <?= Markdown::render($p) ?>
      <?php endforeach ?>
    </article>
    <aside class="side">
      <?php if ($svc['best_for']): ?>
      <div class="side-card">
        <p class="side-title">Is it right for you?</p>
        <p class="side-sub">A good fit for</p>
        <ul class="ticks ticks-sm"><?php foreach ($svc['best_for'] as $f): ?><li><?= e($f) ?></li><?php endforeach ?></ul>
        <?php if ($svc['not_for']): ?>
        <p class="side-sub">Consider another option for</p>
        <ul class="crosses ticks-sm"><?php foreach ($svc['not_for'] as $f): ?><li><?= e($f) ?></li><?php endforeach ?></ul>
        <?php endif ?>
        <a class="link-arrow" href="/products">Compare all pergola systems</a>
      </div>
      <?php endif ?>
      <?php if ($svc['features']): ?>
      <div class="side-card">
        <p class="side-title">What’s included</p>
        <ul class="ticks ticks-sm"><?php foreach ($svc['features'] as $f): ?><li><?= e($f) ?></li><?php endforeach ?></ul>
      </div>
      <?php endif ?>
      <?php if ($svc['specs']): ?>
      <div class="side-card">
        <p class="side-title">Specification</p>
        <dl class="spec-list"><?php foreach ($svc['specs'] as $k => $v): ?><div><dt><?= e($k) ?></dt><dd><?= e($v) ?></dd></div><?php endforeach ?></dl>
      </div>
      <?php endif ?>
      <div class="side-card side-card-dark">
        <p class="side-title">Free site visit</p>
        <p>We measure, advise and send drawings with an itemised quotation.</p>
        <a class="btn btn-light btn-block" href="/quote?service=<?= e(rawurlencode($svc['slug'])) ?>">Request a quote</a>
        <a class="side-phone" href="tel:<?= e(site('phone_href')) ?>"><?= e(site('phone')) ?></a>
      </div>
    </aside>
  </div>
</section>

<section class="section section-tight section-stone">
  <div class="wrap">
    <div class="section-head"><div><p class="eyebrow">How it works</p><h2 class="display-md">From site visit to handover, one team.</h2></div><a class="link-arrow" href="/pergola-installation-dubai">Installation in detail</a></div>
    <ol class="process process-light">
      <li><span>01</span><h3>Free site visit</h3><p>We measure, check fixing points and talk through how you will use the space.</p></li>
      <li><span>02</span><h3>Drawings &amp; itemised quote</h3><p>Drawings you can also submit for community or building approval.</p></li>
      <li><span>03</span><h3>Made in Al Quoz</h3><p>Cut, welded and powder coated in our own workshop, usually within a few weeks.</p></li>
      <li><span>04</span><h3>Installed by our crew</h3><p>Fixed, sealed and tested on site, typically in one to three days.</p></li>
    </ol>
    <ul class="trust-strip">
      <?php foreach (site('certifications') as $c): ?><li><strong><?= e($c['code']) ?></strong><span><?= e($c['name']) ?></span></li><?php endforeach ?>
      <li><strong>Own workshop</strong><span><?= e(site('address')['street']) ?>, Dubai</span></li>
      <li><strong>10+ years</strong><span>UAE construction experience</span></li>
    </ul>
  </div>
</section>

<?php if ($projects): ?>
<section class="section section-stone">
  <div class="wrap">
    <div class="section-head"><div><p class="eyebrow">Project</p><h2 class="display-lg">See it built.</h2></div><a class="link-arrow" href="/projects">All projects</a></div>
    <div class="grid grid-2"><?php foreach ($projects as $p): ?><?= view('partials/project-card', ['p' => $p]) ?><?php endforeach ?></div>
  </div>
</section>
<?php endif ?>

<?php if ($svc['faqs']): ?>
<section class="section section-tight">
  <div class="wrap faq-wrap">
    <div><p class="eyebrow">FAQ</p><h2 class="display-lg"><?= e($svc['name']) ?>: questions.</h2>
      <p class="muted">Want a number? Read <a href="/knowledge-centre/pergola-price-dubai">how pergola pricing works</a>.</p></div>
    <?= view('partials/faq', ['faqs' => $svc['faqs']]) ?>
  </div>
</section>
<?php endif ?>

<?php $guides = Content::postsLinkingTo($svc['path']); ?>
<?php if ($guides): ?>
<section class="section section-tight">
  <div class="wrap">
    <div class="section-head"><div><p class="eyebrow">Knowledge Centre</p><h2 class="display-md">Guides for this project</h2></div>
      <a class="link-arrow" href="/knowledge-centre">All guides</a></div>
    <div class="grid grid-3"><?php foreach ($guides as $p): ?><?= view('partials/post-card', ['p' => $p]) ?><?php endforeach ?></div>
  </div>
</section>
<?php endif ?>

<?php if ($related): ?>
<section class="section section-tight">
  <div class="wrap">
    <div class="section-head"><div><p class="eyebrow">Related</p><h2 class="display-md">You may also consider</h2></div></div>
    <div class="grid grid-3"><?php foreach (array_slice($related, 0, 3) as $r): ?><?= view('partials/service-card', ['s' => $r]) ?><?php endforeach ?></div>
  </div>
</section>
<?php endif ?>
