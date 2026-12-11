<?php $toc = Markdown::toc((string) $post['body']); ?>
<article>
  <header class="page-hero page-hero-plain">
    <div class="wrap narrow-wrap">
      <p class="eyebrow"><?= e($post['category']) ?> · <time datetime="<?= e($post['published_at']) ?>"><?= e(date('j F Y', strtotime((string) $post['published_at']))) ?></time></p>
      <h1 class="display-xl"><?= e($post['title']) ?></h1>
      <p class="lead"><?= e($post['excerpt']) ?></p>
    </div>
  </header>
  <div class="wrap narrow-wrap post-media"><?= picture($post['image'] ?: 'pergola-louvered-villa', 'post-img', '(min-width: 900px) 900px, 100vw', true) ?></div>
  <div class="wrap content-grid section-tight">
    <div class="prose"><?= Markdown::render((string) $post['body']) ?></div>
    <aside class="side">
      <?php if ($toc): ?><nav class="side-card toc" aria-label="On this page"><p class="side-title">On this page</p><ol><?php foreach ($toc as $t): ?><li><a href="#<?= e($t['id']) ?>"><?= e($t['text']) ?></a></li><?php endforeach ?></ol></nav><?php endif ?>
      <div class="side-card side-card-dark"><p class="side-title">Planning a pergola?</p><p>Free site visit and itemised quotation.</p><a class="btn btn-light btn-block" href="/quote">Request a quote</a></div>
    </aside>
  </div>
</article>
<?php if ($more): ?>
<section class="section section-tight section-stone">
  <div class="wrap"><div class="section-head"><div><p class="eyebrow">Keep reading</p><h2 class="display-md">More guides</h2></div></div>
  <div class="grid grid-3"><?php foreach (array_slice(array_values($more), 0, 3) as $p): ?><?= view('partials/post-card', ['p' => $p]) ?><?php endforeach ?></div></div>
</section>
<?php endif ?>
