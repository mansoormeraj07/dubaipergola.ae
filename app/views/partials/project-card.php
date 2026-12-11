<a class="card card-project reveal" href="/projects/<?= e($p['slug']) ?>">
  <div class="card-media"><?= picture($p['images'][0] ?? 'pergola-louvered-villa', 'card-img', '(min-width: 900px) 50vw, 100vw', false, $p['title']) ?></div>
  <div class="card-body">
    <p class="card-kicker"><?= e($p['category']) ?><?= $p['location'] ? ' · ' . e($p['location']) : '' ?><?= $p['year'] ? ' · ' . e($p['year']) : '' ?></p>
    <h3 class="card-title"><?= e($p['title']) ?></h3>
    <p class="card-text"><?= e($p['summary']) ?></p>
  </div>
</a>
