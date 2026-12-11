<a class="card card-service reveal" href="<?= e($s['path']) ?>">
  <div class="card-media"><?= picture($s['image'], 'card-img', '(min-width: 900px) 33vw, 100vw') ?></div>
  <div class="card-body">
    <p class="card-kicker"><?= e($s['kicker']) ?></p>
    <h3 class="card-title"><?= e($s['name']) ?></h3>
    <p class="card-text"><?= e(mb_strimwidth($s['intro'], 0, 140, '…')) ?></p>
    <span class="link-arrow">Explore</span>
  </div>
</a>
