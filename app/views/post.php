<?= view('partials/page-hero', ['heading' => e($p['title']), 'heroClass' => 'post-hero', 'crumbs' => [['Blog', url('blog')], [$p['title'], null]]]) ?>
<article class="section wrap article">
  <p class="post-meta">Publicado el <time datetime="<?= e($p['published_at']) ?>"><?= e(date_es($p['published_at'])) ?></time> · por <?= e(setting('full_name')) ?> · <?= max(1, (int)ceil(count(preg_split('/\s+/u', trim(strip_tags(format_text($p['body']))))) / 200)) ?> min de lectura</p>
  <?= picture($p['image'], $p['title'], 'detail-img', 'Imagen del artículo', 1400, 788, false) ?>
  <div class="rich"><?= format_text($p['body']) ?></div>
  <aside class="card post-cta">
    <p class="post-cta-title">¿Quieres aplicar esto en tu empresa?</p>
    <p class="muted">Cuéntame tu proyecto y te ayudo a elegir la mejor solución.</p>
    <a class="btn" href="<?= url('/') ?>#contacto">Hablemos</a>
  </aside>
</article>
<?php if ($more): ?>
<section class="section wrap" aria-labelledby="t-mas">
  <h2 id="t-mas">Más <span class="g">artículos</span></h2>
  <?= view('partials/post-grid', ['posts' => $more]) ?>
</section>
<?php endif; ?>
