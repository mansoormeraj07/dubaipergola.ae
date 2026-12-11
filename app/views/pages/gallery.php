<?php
$items = [];
foreach (Content::projects() as $p) {
    foreach ($p['images'] as $k) { $items[] = [$k, $p['title'], '/projects/' . $p['slug'], $p['category']]; }
}
foreach (Content::services() as $s) { $items[] = [$s['image'], $s['name'], $s['path'], 'Pergolas']; }
$seen = []; $items = array_values(array_filter($items, function ($i) use (&$seen) { if (isset($seen[$i[0]])) return false; return $seen[$i[0]] = true; }));
$cats = array_values(array_unique(array_column($items, 3)));
?>
<section class="page-hero page-hero-plain">
  <div class="wrap">
    <p class="eyebrow">Gallery</p>
    <h1 class="display-xl">Pergolas and outdoor spaces.</h1>
    <p class="lead narrow">Photographs of pergola systems and completed work. Select any image to view it larger.</p>
  </div>
</section>
<section class="section section-tight">
  <div class="wrap">
    <div class="filters" data-filter-group>
      <button class="chip is-active" data-filter="*">All</button>
      <?php foreach ($cats as $c): ?><button class="chip" data-filter="<?= e(slugify($c)) ?>"><?= e($c) ?></button><?php endforeach ?>
    </div>
    <div class="masonry" data-lightbox-group>
      <?php foreach ($items as [$key, $title, $link, $cat]): $info = image_info($key); ?>
      <figure class="masonry-item reveal" data-cat="<?= e(slugify($cat)) ?>">
        <?php if ($info['variants']): ?><a href="<?= e(end($info['variants'])) ?>" data-lightbox data-caption="<?= e($info['alt']) ?>"><?= picture($key, 'masonry-img', '(min-width: 900px) 33vw, 50vw') ?></a>
        <?php else: ?><?= picture($key, 'masonry-img') ?><?php endif ?>
        <figcaption><a href="<?= e($link) ?>"><?= e($title) ?></a></figcaption>
      </figure>
      <?php endforeach ?>
    </div>
  </div>
</section>
