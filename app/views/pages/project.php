<?php $p = $project; $svc = $p['service_slug'] ? Content::service($p['service_slug']) : null; if ($svc && $svc['draft']) $svc = null; ?>
<section class="page-hero page-hero-plain">
  <div class="wrap">
    <p class="eyebrow"><?= e($p['category']) ?></p>
    <h1 class="display-xl"><?= e($p['title']) ?></h1>
    <dl class="facts-inline">
      <?php if ($p['location']): ?><div><dt>Location</dt><dd><?= e($p['location']) ?></dd></div><?php endif ?>
      <?php if ($p['year']): ?><div><dt>Year</dt><dd><?= e($p['year']) ?></dd></div><?php endif ?>
      <div><dt>Type</dt><dd><?= e($p['category']) ?></dd></div>
      <div><dt>Delivered by</dt><dd>Our own workshop and crew</dd></div>
    </dl>
  </div>
</section>
<?php if ($p['images']): ?>
<section class="section section-tight">
  <div class="wrap">
    <div class="project-gallery" data-lightbox-group>
      <?php foreach ($p['images'] as $i => $k): $info = image_info($k); ?>
      <figure class="pg-item <?= $i === 0 ? 'pg-lead' : '' ?>">
        <?php if ($info['variants']): ?><a href="<?= e(end($info['variants'])) ?>" data-lightbox data-caption="<?= e($info['alt']) ?>"><?= picture($k, 'pg-img', $i === 0 ? '100vw' : '33vw', $i === 0) ?></a>
        <?php else: ?><?= picture($k, 'pg-img') ?><?php endif ?>
      </figure>
      <?php endforeach ?>
    </div>
  </div>
</section>
<?php endif ?>
<section class="section section-tight">
  <div class="wrap content-grid">
    <article class="prose">
      <h2>About the project</h2>
      <?= nl2p((string) $p['body']) ?>
    </article>
    <aside class="side">
      <?php if ($svc): ?>
      <div class="side-card"><p class="side-title">Related service</p><a class="link-arrow" href="<?= e($svc['path']) ?>"><?= e($svc['name']) ?></a></div>
      <?php endif ?>
      <div class="side-card side-card-dark">
        <p class="side-title">Want something similar?</p>
        <p>Share your space with us for a free site visit and quotation.</p>
        <a class="btn btn-light btn-block" href="/quote">Request a quote</a>
      </div>
    </aside>
  </div>
</section>
