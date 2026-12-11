<?php $s = site(); ?>
<section class="page-hero">
  <div class="wrap page-hero-grid">
    <div class="page-hero-text">
      <p class="eyebrow">About us</p>
      <h1 class="display-xl">A pergola specialist with its own workshop in Al Quoz.</h1>
      <p class="lead"><?= e($s['parent_note']) ?> The company has worked in UAE construction for more than ten years and has completed work for over a hundred clients, from villa owners to developers and fit-out contractors.</p>
    </div>
    <div class="page-hero-media"><?= picture('workshop-welding', 'page-hero-img', '(min-width: 900px) 50vw, 100vw', true) ?></div>
  </div>
</section>
<section class="section section-tight">
  <div class="wrap">
    <div class="stats-row">
      <?php foreach ($s['facts'] as $f): ?><div class="stat stat-dark"><span class="stat-value"><?= e($f['value']) ?></span><span class="stat-label"><?= e($f['label']) ?></span></div><?php endforeach ?>
    </div>
  </div>
</section>
<section class="section section-tight">
  <div class="wrap content-grid">
    <article class="prose">
      <h2>Design, fabrication and installation under one roof</h2>
      <p>Our engineers prepare the shop drawings. Our workshop in Al Quoz Industrial Area 3 cuts, welds and finishes the aluminium, steel and glass. Our own crew installs on site. Keeping every stage in house means the people who measured your terrace are the ones accountable for how the finished pergola performs.</p>
      <h2>Why a dedicated pergola brand</h2>
      <p>Dubai Pergola focuses entirely on pergolas and the shade and outdoor-living elements around them. The wider group’s aluminium and glass work, from curtain walls and cladding to doors and windows, is presented by <a href="https://ecopergola.ae/" rel="noopener">Eco Pergola</a> and <a href="https://www.ecosmartline.com/" rel="noopener">Eco Smart Line</a>.</p>
      <h2>Our commitments</h2>
      <ul>
        <li><strong>Quality you can check.</strong> Drawings before fabrication, and a walk-through at handover.</li>
        <li><strong>Safe sites.</strong> Our occupational health and safety management is certified to ISO 45001:2018.</li>
        <li><strong>Responsible materials.</strong> Aluminium is durable and recyclable, and our environmental management is certified to ISO 14001:2015.</li>
      </ul>
    </article>
    <aside class="side" id="certifications">
      <div class="side-card">
        <p class="side-title">Certifications</p>
        <ul class="cert-stack">
          <?php foreach ($s['certifications'] as $c): ?><li><strong><?= e($c['code']) ?></strong><span><?= e($c['name']) ?></span></li><?php endforeach ?>
        </ul>
        <p class="small muted">Certified by <?= e($s['certifier']) ?>. Scope: <?= e($s['cert_scope']) ?> Initial registration May 2023; certificates valid to June 2027, subject to annual audit.</p>
      </div>
      <div class="side-card">
        <p class="side-title">Aluminium systems we work with</p>
        <p><?= e(implode(', ', $s['systems'])) ?>.</p>
      </div>
    </aside>
  </div>
</section>
<section class="section section-stone">
  <div class="wrap">
    <div class="section-head"><div><p class="eyebrow">The wider group</p><h2 class="display-lg">Aluminium and glass work across the UAE.</h2></div>
      <a class="link-arrow" href="<?= e($s['group_work_url']) ?>" rel="noopener">See these projects on Eco Pergola</a></div>
    <ul class="group-work">
      <?php foreach ($s['group_work'] as [$name, $type]): ?><li><strong><?= e($name) ?></strong><span><?= e($type) ?></span></li><?php endforeach ?>
    </ul>
  </div>
</section>
