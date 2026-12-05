<?= view('partials/page-hero', ['heading' => hl($p['title']), 'crumbs' => [['Blog', url('blog')], [$p['title'], null]]]) ?>
<section class="section wrap narrow">
  <p class="date">Publicado el <time datetime="<?= e($p['published_at']) ?>"><?= e(date_es($p['published_at'])) ?></time> · por <?= e(setting('full_name')) ?></p>
  <?= picture($p['image'], $p['title'], 'detail-img', 'Imagen del artículo', 1600, 900, false) ?>
  <div class="rich"><?= format_text($p['body']) ?></div>
</section>
<?php if ($more): ?>
<section class="section wrap">
  <h2>Más <span class="g">artículos</span></h2>
  <?= view('partials/post-grid', ['posts' => $more]) ?>
</section>
<?php endif; ?>
