<div class="accordion faq">
  <?php foreach ($faqs as $i => [$q, $a]): ?>
    <details<?= $i === 0 ? ' open' : '' ?>><summary><?= e($q) ?><span class="sign" aria-hidden="true"></span></summary><p><?= e($a) ?></p></details>
  <?php endforeach; ?>
</div>
