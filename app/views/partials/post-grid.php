<div class="card-grid">
  <?php foreach ($posts as $p): ?>
    <article class="post-card">
      <a href="<?= url('blog/' . $p['slug']) ?>" tabindex="-1" aria-hidden="true"><?= picture($p['image'], $p['title'], 'post-img', 'Imagen del artículo') ?></a>
      <p class="date"><?= e(date_es($p['published_at'])) ?></p>
      <h3><a href="<?= url('blog/' . $p['slug']) ?>"><?= e($p['title']) ?></a></h3>
      <a class="read-more" href="<?= url('blog/' . $p['slug']) ?>">Leer más <?= icon('arrow-right', 16) ?></a>
    </article>
  <?php endforeach; ?>
</div>
