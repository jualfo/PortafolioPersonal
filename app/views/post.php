<?= view('partials/page-hero', ['heading' => hl($p['title']), 'crumbs' => [['Blog', url('blog')], [$p['title'], null]]]) ?>
<section class="section wrap narrow">
  <p class="date"><?= e(date_es($p['published_at'])) ?></p>
  <?= picture($p['image'], $p['title'], 'detail-img', 'Imagen del artículo') ?>
  <div class="rich"><?= format_text($p['body']) ?></div>
</section>
<?php if ($more): ?>
<section class="section wrap">
  <h2>Más <span class="g">artículos</span></h2>
  <?= view('partials/post-grid', ['posts' => $more]) ?>
</section>
<?php endif; ?>
