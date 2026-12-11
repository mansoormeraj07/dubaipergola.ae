<?php if (!empty($faqs)): ?>
<div class="faq">
  <?php foreach ($faqs as [$q, $a]): ?>
  <details class="faq-item">
    <summary><?= e($q) ?><span class="faq-icon" aria-hidden="true"></span></summary>
    <div class="faq-a"><p><?= e($a) ?></p></div>
  </details>
  <?php endforeach ?>
</div>
<?php endif ?>
