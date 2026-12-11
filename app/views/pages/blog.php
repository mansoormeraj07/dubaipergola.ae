<section class="page-hero page-hero-plain">
  <div class="wrap">
    <p class="eyebrow">Knowledge Centre</p>
    <h1 class="display-xl">Pergola guides for Dubai homes and businesses.</h1>
    <p class="lead narrow">Straight answers on choosing, planning, pricing and caring for an aluminium pergola in the UAE.</p>
  </div>
</section>
<section class="section section-tight">
  <div class="wrap">
    <a class="feature-guide reveal" href="/knowledge-centre/pergola-price-dubai">
      <span class="eyebrow">Pricing guide</span>
      <strong class="display-md">Pergola price in Dubai: what decides the cost</strong>
      <span class="link-arrow">Read the guide</span>
    </a>
    <div class="grid grid-3"><?php foreach ($posts as $p): ?><?= view('partials/post-card', ['p' => $p]) ?><?php endforeach ?></div>
  </div>
</section>
