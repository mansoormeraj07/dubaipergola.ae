<article class="card card-post reveal">
  <a href="/knowledge-centre/<?= e($p['slug']) ?>" class="card-media"><?= picture($p['image'] ?: 'pergola-louvered-villa', 'card-img', '(min-width: 900px) 33vw, 100vw') ?></a>
  <div class="card-body">
    <p class="card-kicker"><?= e($p['category']) ?></p>
    <h3 class="card-title"><a href="/knowledge-centre/<?= e($p['slug']) ?>"><?= e($p['title']) ?></a></h3>
    <p class="card-text"><?= e($p['excerpt']) ?></p>
  </div>
</article>
