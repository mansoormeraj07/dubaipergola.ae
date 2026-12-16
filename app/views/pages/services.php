<section class="page-hero page-hero-plain">
  <div class="wrap">
    <p class="eyebrow">Services</p>
    <h1 class="display-xl">Pergolas and outdoor shade, designed and built in Dubai.</h1>
    <p class="lead narrow">Every service below is delivered by our own designers, workshop and installation crew. Choose a system, a space, or start with a conversation.</p>
  </div>
</section>
<?php foreach (Content::groups() as $g => [$title, $sub]): $items = Content::services($g); if (!$items) continue; ?>
<section class="section section-tight">
  <div class="wrap">
    <div class="section-head"><div><p class="eyebrow"><?= e($sub) ?></p><h2 class="display-lg"><?= e($title) ?></h2></div></div>
    <div class="grid grid-3"><?php foreach ($items as $s): ?><?= view('partials/service-card', ['s' => $s]) ?><?php endforeach ?></div>
  </div>
</section>
<?php endforeach ?>
<?php if ($locs = Content::locations()): ?>
<section class="section section-tight section-stone">
  <div class="wrap">
    <div class="section-head"><div><p class="eyebrow">Beyond Dubai</p><h2 class="display-lg">Areas we serve</h2></div></div>
    <ul class="area-list">
      <li><a href="/">Dubai</a></li>
      <?php foreach (Content::locations('emirate') as $l): ?><li><a href="<?= e($l['path']) ?>"><?= e($l['city']) ?></a></li><?php endforeach ?>
    </ul>
    <?php if ($comms = Content::locations('community')): ?>
    <h3 class="area-sub">Dubai communities</h3>
    <ul class="area-list">
      <?php foreach ($comms as $l): ?><li><a href="<?= e($l['path']) ?>"><?= e($l['city']) ?></a></li><?php endforeach ?>
    </ul>
    <?php endif ?>
  </div>
</section>
<?php endif ?>
