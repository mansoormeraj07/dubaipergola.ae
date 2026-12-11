<section class="page-hero page-hero-plain">
  <div class="wrap">
    <p class="eyebrow">Projects</p>
    <h1 class="display-xl">Pergola projects across Dubai.</h1>
    <p class="lead narrow">Real work by our team, with only the details we can publish. More case studies are added as projects are completed.</p>
  </div>
</section>
<section class="section section-tight">
  <div class="wrap">
    <?php if (count($categories) > 1): ?>
    <nav class="filters" aria-label="Filter projects">
      <a class="chip <?= !$active ? 'is-active' : '' ?>" href="/projects">All</a>
      <?php foreach ($categories as $c): ?><a class="chip <?= $active === $c ? 'is-active' : '' ?>" href="/projects?category=<?= e(rawurlencode($c)) ?>"><?= e($c) ?></a><?php endforeach ?>
    </nav>
    <?php endif ?>
    <div class="grid grid-2">
      <?php foreach ($projects as $p): ?><?= view('partials/project-card', ['p' => $p]) ?><?php endforeach ?>
    </div>
    <?php if (!$projects): ?><p>No projects in this category yet.</p><?php endif ?>
  </div>
</section>
<section class="section section-stone section-tight">
  <div class="wrap">
    <div class="section-head"><div><p class="eyebrow">The wider group</p><h2 class="display-md">Aluminium and glass credentials</h2></div>
      <a class="link-arrow" href="<?= e(site('group_work_url')) ?>" rel="noopener">View on Eco Pergola</a></div>
    <ul class="group-work">
      <?php foreach (site('group_work') as [$name, $type]): ?><li><strong><?= e($name) ?></strong><span><?= e($type) ?></span></li><?php endforeach ?>
    </ul>
  </div>
</section>
