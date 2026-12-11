<?php $systems = Content::services('systems'); ?>
<section class="page-hero page-hero-plain">
  <div class="wrap">
    <p class="eyebrow">Pergola systems &amp; options</p>
    <h1 class="display-xl">Compare our pergola systems.</h1>
    <p class="lead narrow">All our pergolas share a powder-coated aluminium frame, made to measure. What changes is the roof, how it is controlled, and the options you build in.</p>
  </div>
</section>
<section class="section section-tight">
  <div class="wrap">
    <div class="table-scroll">
      <table class="compare">
        <caption class="sr-only">Comparison of pergola roof types</caption>
        <thead><tr><th scope="col">System</th><th scope="col">Shade</th><th scope="col">Rain</th><th scope="col">Moving parts</th><th scope="col">Best for</th></tr></thead>
        <tbody>
          <tr><th scope="row"><a href="/pergolas/bioclimatic-pergola-dubai">Bioclimatic louvered</a></th><td>Adjustable</td><td>Sheds rain when closed</td><td>Yes</td><td>Year-round living spaces</td></tr>
          <tr><th scope="row"><a href="/pergolas/motorized-pergola-dubai">Motorised louvered</a></th><td>Adjustable by remote</td><td>Closes automatically with rain sensor</td><td>Yes, motorised</td><td>Rooftops, convenience, automation</td></tr>
          <tr><th scope="row"><a href="/pergolas/fixed-roof-pergola-dubai">Fixed solid / polycarbonate</a></th><td>Full</td><td>Keeps rain out</td><td>None</td><td>Outdoor kitchens, majlis, entrances</td></tr>
          <tr><th scope="row"><a href="/pergolas/fixed-roof-pergola-dubai">Slatted</a></th><td>Filtered</td><td>Shade only</td><td>None</td><td>Gardens, pool decks</td></tr>
          <tr><th scope="row"><a href="/pergolas/glass-pergola-dubai">Glass roof</a></th><td>Solar glass option</td><td>Keeps rain and dust out</td><td>None</td><td>Daylight, enclosed pergolas</td></tr>
          <tr><th scope="row"><a href="/pergolas/car-parking-pergola-dubai">Car parking</a></th><td>Full</td><td>Keeps rain out</td><td>None</td><td>Driveways, entrances</td></tr>
        </tbody>
      </table>
    </div>
  </div>
</section>
<section class="section section-tight">
  <div class="wrap">
    <div class="section-head"><div><p class="eyebrow">Options</p><h2 class="display-lg">Build in comfort from day one.</h2></div></div>
    <div class="options">
      <div class="option reveal"><h3>Integrated LED lighting</h3><p>Strip lighting set into the frame or blades for evenings outdoors.</p></div>
      <div class="option reveal"><h3>Concealed drainage</h3><p>Gutters hidden in the frame drain down through the posts.</p></div>
      <div class="option reveal"><h3>Side screens</h3><p>Screens on the sides for privacy, low sun and wind.</p></div>
      <div class="option reveal"><h3>Rain &amp; wind sensors</h3><p>On motorised roofs, the louvres react to the weather automatically.</p></div>
      <div class="option reveal"><h3>Any RAL colour</h3><p>Powder coated after fabrication to match or contrast with your facade.</p></div>
      <div class="option reveal"><h3>Sliding glass walls</h3><p>Enclose a glass or louvered pergola against wind and dust.</p></div>
    </div>
  </div>
</section>
<section class="section section-tight">
  <div class="wrap"><div class="grid grid-3"><?php foreach ($systems as $s): ?><?= view('partials/service-card', ['s' => $s]) ?><?php endforeach ?></div></div>
</section>
