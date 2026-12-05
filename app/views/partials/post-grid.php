<div class="card-grid" data-stagger="<?= e($anim ?? 'fade-up') ?>" data-step="120">
  <?php foreach ($posts as $p): ?>
    <article class="post-card">
      <a href="<?= url('blog/' . $p['slug']) ?>" tabindex="-1" aria-hidden="true"><?= picture($p['image'], $p['title'], 'post-img', 'Imagen del artículo', 900, 600) ?></a>
      <p class="date"><time datetime="<?= e($p['published_at']) ?>"><?= e(date_es($p['published_at'])) ?></time></p>
      <h3><a href="<?= url('blog/' . $p['slug']) ?>"><?= e($p['title']) ?></a></h3>
      <a class="read-more" href="<?= url('blog/' . $p['slug']) ?>">Leer el artículo <?= icon('arrow-right', 16) ?></a>
    </article>
  <?php endforeach; ?>
</div>
