<?php
$systems = Content::services('systems');
$projects = Content::projectsBySlugs($loc['projects']);
$siblings = array_values(array_filter(Content::locations($loc['kind']), fn($l) => $l['slug'] !== $loc['slug']));
$isCommunity = $loc['kind'] === 'community';
?>
<?php if ($loc['draft']): ?><div class="draft-banner wrap">Draft preview: this page is not published, not linked and not in the sitemap.</div><?php endif ?>
<section class="page-hero">
  <div class="wrap page-hero-grid">
    <div class="page-hero-text">
      <p class="eyebrow"><?= $isCommunity ? 'Dubai communities' : 'Areas we serve' ?> · <?= e($loc['city']) ?></p>
      <h1 class="display-xl"><?= e($loc['h1']) ?></h1>
      <p class="lead"><?= e($loc['intro']) ?></p>
      <div class="hero-actions">
        <a class="btn btn-solid" href="/quote">Book a site visit in <?= e($loc['city']) ?></a>
        <a class="btn btn-line" href="<?= e(whatsapp_link('Hello, I would like a pergola in ' . $loc['city'] . '.')) ?>" target="_blank" rel="noopener">WhatsApp us</a>
      </div>
    </div>
    <div class="page-hero-media"><?= picture($loc['image'], 'page-hero-img', '(min-width: 900px) 50vw, 100vw', true) ?></div>
  </div>
</section>
<section class="section section-tight">
  <div class="wrap content-grid">
    <article class="prose">
      <?php foreach ($loc['body'] as [$h, $p]): ?><h2><?= e($h) ?></h2><?= Markdown::render($p) ?><?php endforeach ?>
    </article>
    <aside class="side">
      <div class="side-card side-card-dark">
        <p class="side-title">Based in Dubai</p>
        <p>Workshop: <?= e(site('address')['street']) ?>, Dubai. <?= e(site('hours_text')) ?>.</p>
        <a class="btn btn-light btn-block" href="/quote">Request a quote</a>
      </div>
    </aside>
  </div>
</section>
<section class="section section-tight">
  <div class="wrap">
    <div class="section-head"><div><p class="eyebrow">Available in <?= e($loc['city']) ?></p><h2 class="display-md">Pergola systems</h2></div></div>
    <div class="grid grid-3"><?php foreach (array_slice($systems, 0, 6) as $s): ?><?= view('partials/service-card', ['s' => $s]) ?><?php endforeach ?></div>
  </div>
</section>
<?php if ($projects): ?>
<section class="section section-stone">
  <div class="wrap">
    <div class="section-head"><div><p class="eyebrow">In <?= e($loc['city']) ?></p><h2 class="display-lg">Our work here.</h2></div><a class="link-arrow" href="/projects">All projects</a></div>
    <div class="grid grid-2"><?php foreach ($projects as $p): ?><?= view('partials/project-card', ['p' => $p]) ?><?php endforeach ?></div>
  </div>
</section>
<?php endif ?>
<?php if ($loc['faqs']): ?>
<section class="section section-tight">
  <div class="wrap faq-wrap">
    <div><p class="eyebrow">FAQ</p><h2 class="display-lg">Pergolas in <?= e($loc['city']) ?>: questions.</h2>
      <p class="muted">Planning ahead? Read <a href="/knowledge-centre/pergola-approval-dubai">pergola approval in Dubai communities</a> and <a href="/knowledge-centre/pergola-price-dubai">how pergola pricing works</a>.</p></div>
    <?= view('partials/faq', ['faqs' => $loc['faqs']]) ?>
  </div>
</section>
<?php endif ?>
<?php if ($siblings): ?>
<section class="section section-tight section-stone">
  <div class="wrap">
    <div class="section-head"><div><p class="eyebrow"><?= $isCommunity ? 'Other Dubai communities' : 'Other areas' ?></p><h2 class="display-md">We also serve</h2></div></div>
    <ul class="area-list">
      <?php foreach ($siblings as $l): ?><li><a href="<?= e($l['path']) ?>"><?= e($l['city']) ?></a></li><?php endforeach ?>
    </ul>
  </div>
</section>
<?php endif ?>
