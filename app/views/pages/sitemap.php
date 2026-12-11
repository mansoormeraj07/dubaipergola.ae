<section class="page-hero page-hero-plain"><div class="wrap"><h1 class="display-xl">Sitemap</h1></div></section>
<section class="section section-tight">
  <div class="wrap sitemap-grid">
    <div><h2 class="display-md">Main pages</h2><ul class="link-list">
      <li><a href="/">Home</a></li><li><a href="/about">About us</a></li><li><a href="/services">Services</a></li><li><a href="/products">Pergola systems</a></li>
      <li><a href="/projects">Projects</a></li><li><a href="/gallery">Gallery</a></li><li><a href="/knowledge-centre">Knowledge Centre</a></li>
      <li><a href="/contact">Contact</a></li><li><a href="/quote">Request a quote</a></li><li><a href="/privacy-policy">Privacy policy</a></li><li><a href="/terms">Terms</a></li></ul></div>
    <div><h2 class="display-md">Services</h2><ul class="link-list"><?php foreach (Content::services() as $s): ?><li><a href="<?= e($s['path']) ?>"><?= e($s['name']) ?></a></li><?php endforeach ?>
      <?php foreach (Content::locations() as $l): ?><li><a href="<?= e($l['path']) ?>">Pergolas in <?= e($l['city']) ?></a></li><?php endforeach ?></ul></div>
    <div><h2 class="display-md">Projects &amp; guides</h2><ul class="link-list"><?php foreach (Content::projects() as $p): ?><li><a href="/projects/<?= e($p['slug']) ?>"><?= e($p['title']) ?></a></li><?php endforeach ?>
      <li><a href="/knowledge-centre/pergola-price-dubai">Pergola price guide</a></li>
      <?php foreach (Content::posts() as $p): ?><li><a href="/knowledge-centre/<?= e($p['slug']) ?>"><?= e($p['title']) ?></a></li><?php endforeach ?></ul></div>
  </div>
</section>
