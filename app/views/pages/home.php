<?php
$s = site();
$systems = Content::services('systems');
$spaces = Content::services('applications');
$featured = Content::projects(null, true);
$posts = Content::posts(3);
?>
<section class="hero">
  <div class="hero-media"><?= picture('pergola-louvered-villa', 'hero-img', '100vw', true) ?></div>
  <div class="hero-shade" aria-hidden="true"></div>
  <div class="wrap hero-inner">
    <p class="eyebrow eyebrow-light">Aluminium pergolas · Dubai &amp; UAE</p>
    <h1 class="display-xl">Pergolas in Dubai, <em>engineered</em> for life outdoors.</h1>
    <p class="hero-lead">Bioclimatic louvered, motorised, fixed and glass roof pergolas, designed for your space, fabricated in our Al Quoz workshop and installed by our own crew.</p>
    <div class="hero-actions">
      <a class="btn btn-light" href="/quote">Book a free site visit</a>
      <a class="btn btn-line-light" href="<?= e(whatsapp_link()) ?>" target="_blank" rel="noopener" data-track="whatsapp_hero">WhatsApp <?= e($s['whatsapp']) ?></a>
    </div>
  </div>
  <div class="hero-strip">
    <div class="wrap hero-strip-inner">
      <?php foreach ($s['facts'] as $f): ?>
      <div class="stat"><span class="stat-value"><?= e($f['value']) ?></span><span class="stat-label"><?= e($f['label']) ?></span></div>
      <?php endforeach ?>
    </div>
  </div>
</section>

<section class="section intro">
  <div class="wrap intro-grid">
    <p class="eyebrow">Dubai Pergola</p>
    <div>
      <p class="statement reveal">We design and build aluminium pergolas that look like part of the architecture, not an afterthought. Every structure is measured on site, drawn, fabricated and finished in our own workshop, then installed by the people who made it.</p>
      <div class="intro-links reveal">
        <a class="link-arrow" href="/pergola-design-dubai">Our design approach</a>
        <a class="link-arrow" href="/pergola-installation-dubai">How installation works</a>
      </div>
    </div>
  </div>
</section>

<section class="section section-tight">
  <div class="wrap">
    <div class="section-head">
      <div>
        <p class="eyebrow">Pergola systems</p>
        <h2 class="display-lg">Choose the roof, we engineer the rest.</h2>
      </div>
      <a class="link-arrow" href="/products">Compare all systems</a>
    </div>
    <div class="grid grid-3">
      <?php foreach ($systems as $sv): ?><?= view('partials/service-card', ['s' => $sv]) ?><?php endforeach ?>
    </div>
  </div>
</section>

<section class="section compare-section">
  <div class="wrap">
    <div class="section-head">
      <div>
        <p class="eyebrow">Find your pergola</p>
        <h2 class="display-lg">How each roof behaves through a UAE year.</h2>
      </div>
    </div>
    <div class="roof-picker" data-tabs>
      <div class="roof-tabs" role="tablist" aria-label="Roof types">
        <?php $roofs = [
          ['louvered', 'Louvered', 'bioclimatic-pergola-dubai', 'pergola-louvered-led-terrace', 'Blades rotate to tune shade, airflow and winter sun. Closed, they shed rain into hidden gutters.', ['Shade' => 'Adjustable', 'Rain' => 'Sheds when closed', 'Airflow' => 'Excellent', 'Moving parts' => 'Yes, manual or motorised']],
          ['fixed', 'Fixed roof', 'fixed-roof-pergola-dubai', 'pergola-fixed-garden', 'A solid aluminium or polycarbonate roof for permanent cover with nothing to adjust.', ['Shade' => 'Full', 'Rain' => 'Keeps rain out', 'Airflow' => 'Open sides', 'Moving parts' => 'None']],
          ['slatted', 'Slatted', 'fixed-roof-pergola-dubai', 'pergola-fixed-garden', 'Fixed aluminium slats cast filtered shade and keep a light, open look.', ['Shade' => 'Filtered', 'Rain' => 'Shade only', 'Airflow' => 'Excellent', 'Moving parts' => 'None']],
          ['glass', 'Glass roof', 'glass-pergola-dubai', 'pergola-glass-roof', 'Laminated glass on an aluminium grid keeps the sky in view and rain and dust out.', ['Shade' => 'Solar glass option', 'Rain' => 'Keeps rain out', 'Airflow' => 'Open or enclosed', 'Moving parts' => 'None']],
        ]; ?>
        <?php foreach ($roofs as $i => $r): ?>
        <button role="tab" id="tab-<?= $r[0] ?>" aria-controls="panel-<?= $r[0] ?>" aria-selected="<?= $i === 0 ? 'true' : 'false' ?>" tabindex="<?= $i === 0 ? '0' : '-1' ?>"><?= e($r[1]) ?></button>
        <?php endforeach ?>
      </div>
      <?php foreach ($roofs as $i => $r): ?>
      <div class="roof-panel" role="tabpanel" id="panel-<?= $r[0] ?>" aria-labelledby="tab-<?= $r[0] ?>" <?= $i ? 'hidden' : '' ?>>
        <div class="roof-media"><?= picture($r[3], 'roof-img', '(min-width: 900px) 55vw, 100vw') ?></div>
        <div class="roof-info">
          <h3 class="display-md"><?= e($r[1]) ?> pergola</h3>
          <p><?= e($r[4]) ?></p>
          <dl class="spec-list">
            <?php foreach ($r[5] as $k => $v): ?><div><dt><?= e($k) ?></dt><dd><?= e($v) ?></dd></div><?php endforeach ?>
          </dl>
          <a class="link-arrow" href="<?= e(Content::servicePath($r[2]) ?? '/services') ?>">Explore <?= e(strtolower($r[1])) ?> pergolas</a>
        </div>
      </div>
      <?php endforeach ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="wrap">
    <div class="section-head">
      <div>
        <p class="eyebrow">Designed for the space</p>
        <h2 class="display-lg">From villa gardens to rooftop restaurants.</h2>
      </div>
    </div>
    <div class="spaces">
      <?php foreach ($spaces as $i => $sv): ?>
      <a class="space reveal" href="<?= e($sv['path']) ?>">
        <?= picture($sv['image'], 'space-img', '(min-width: 900px) 33vw, 100vw') ?>
        <div class="space-body">
          <span class="space-num">0<?= $i + 1 ?></span>
          <h3><?= e($sv['name']) ?></h3>
          <p><?= e(mb_strimwidth($sv['intro'], 0, 120, '…')) ?></p>
        </div>
      </a>
      <?php endforeach ?>
    </div>
    <?php if ($comms = Content::locations('community')): ?>
    <p class="area-sub">Pergolas across Dubai communities</p>
    <ul class="area-list">
      <?php foreach ($comms as $l): ?><li><a href="<?= e($l['path']) ?>"><?= e($l['city']) ?></a></li><?php endforeach ?>
      <?php foreach (Content::locations('emirate') as $l): ?><li><a href="<?= e($l['path']) ?>"><?= e($l['city']) ?></a></li><?php endforeach ?>
    </ul>
    <?php endif ?>
  </div>
</section>

<section class="section section-dark">
  <div class="wrap">
    <div class="section-head">
      <div>
        <p class="eyebrow eyebrow-light">How we work</p>
        <h2 class="display-lg">One team from first visit to handover.</h2>
      </div>
      <a class="link-arrow link-light" href="/pergola-installation-dubai">Installation in detail</a>
    </div>
    <ol class="process">
      <li class="reveal"><span>01</span><h3>Site visit</h3><p>We measure, check fixing points and talk through how you will use the space.</p></li>
      <li class="reveal"><span>02</span><h3>Drawings &amp; quote</h3><p>Drawings and an itemised quotation, ready for community approval if needed.</p></li>
      <li class="reveal"><span>03</span><h3>Workshop</h3><p>Cut, welded and powder coated in our Al Quoz workshop, usually within a few weeks.</p></li>
      <li class="reveal"><span>04</span><h3>Installation</h3><p>Installed, sealed and tested by our own crew, typically in one to three days on site.</p></li>
    </ol>
  </div>
</section>

<?php if ($featured): ?>
<section class="section">
  <div class="wrap">
    <div class="section-head">
      <div>
        <p class="eyebrow">Selected work</p>
        <h2 class="display-lg">Recent pergola projects.</h2>
      </div>
      <a class="link-arrow" href="/projects">All projects</a>
    </div>
    <div class="grid grid-2">
      <?php foreach (array_slice($featured, 0, 2) as $p): ?><?= view('partials/project-card', ['p' => $p]) ?><?php endforeach ?>
    </div>
  </div>
</section>
<?php endif ?>

<section class="section section-stone">
  <div class="wrap why">
    <div class="why-media reveal"><?= picture('workshop-welding', 'why-img', '(min-width: 900px) 45vw, 100vw') ?></div>
    <div class="why-body">
      <p class="eyebrow">Why Dubai Pergola</p>
      <h2 class="display-lg">Made in our own workshop. Installed by our own crew.</h2>
      <ul class="ticks">
        <li><strong>In-house fabrication.</strong> Profiles are cut, welded and finished in Al Quoz Industrial Area 3, not bought in as a kit.</li>
        <li><strong>Certified management systems.</strong> ISO 9001:2015, ISO 14001:2015 and ISO 45001:2018, certified by <?= e($s['certifier']) ?>.</li>
        <li><strong>Any RAL colour.</strong> Powder coated after fabrication to match your windows, railings or facade.</li>
        <li><strong>Drawings first.</strong> You approve the design, and your community can too, before anything is cut.</li>
        <li><strong>After-care.</strong> We repair motors, seals, gutters and lighting, including on pergolas by other installers.</li>
      </ul>
      <a class="btn btn-solid" href="/about">About the company</a>
    </div>
  </div>
</section>

<?php if ($posts): ?>
<section class="section">
  <div class="wrap">
    <div class="section-head">
      <div>
        <p class="eyebrow">Knowledge Centre</p>
        <h2 class="display-lg">Plan your pergola with confidence.</h2>
      </div>
      <a class="link-arrow" href="/knowledge-centre">All guides</a>
    </div>
    <div class="grid grid-3">
      <?php foreach ($posts as $p): ?><?= view('partials/post-card', ['p' => $p]) ?><?php endforeach ?>
    </div>
  </div>
</section>
<?php endif ?>

<section class="section section-tight">
  <div class="wrap faq-wrap">
    <div>
      <p class="eyebrow">Questions</p>
      <h2 class="display-lg">Good to know.</h2>
      <p class="muted">Still unsure? <a href="<?= e(whatsapp_link('Hello, I have a question about pergolas.')) ?>" target="_blank" rel="noopener">Ask us on WhatsApp</a>.</p>
    </div>
    <?= view('partials/faq', ['faqs' => Router::homeFaqs()]) ?>
  </div>
</section>
