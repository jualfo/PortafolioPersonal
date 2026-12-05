<?= view('partials/page-hero', ['heading' => hl($p['title']), 'crumbs' => [['Portafolio', url('portafolio')], [$p['title'], null]]]) ?>
<section class="section wrap detail-layout">
  <aside class="sidebar" data-reveal="slide-right">
    <div class="card info-card">
      <p class="side-title">Detalles del proyecto</p>
      <?php if ($p['client_name']): ?><div><span>Cliente</span><strong><?= e($p['client_name']) ?></strong></div><?php endif; ?>
      <?php if ($p['category']): ?><div><span>Categoría</span><strong><?= e($p['category']) ?></strong></div><?php endif; ?>
            <?php if ($p['client_site']): ?><a class="side-link" href="<?= e($p['client_site']) ?>" target="_blank" rel="noopener">Sitio de <?= e($p['client_name']) ?></a><?php endif; ?>
      <?php if ($p['project_url']): ?><a class="btn" href="<?= e($p['project_url']) ?>" target="_blank" rel="noopener">Ver proyecto en línea <?= icon('arrow-up-right', 16) ?></a><?php endif; ?>
    </div>
  </aside>
  <article class="detail-main">
    <?= picture($p['image'], $p['title'], 'detail-img', 'Imagen del proyecto', 1600, 900, false) ?>
    <?php if ($p['summary']): ?><p class="quote"><?= e($p['summary']) ?></p><?php endif; ?>
    <div class="rich"><?= format_text($p['body']) ?></div>
  </article>
</section>
<?php if ($more): ?>
<section class="section wrap">
  <h2>Otros <span class="g">proyectos</span></h2>
  <?= view('partials/project-grid', ['projects' => $more]) ?>
</section>
<?php endif; ?>
