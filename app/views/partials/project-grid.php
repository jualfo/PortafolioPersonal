<div class="card-grid" data-stagger="<?= e($anim ?? 'fade-up') ?>" data-step="120">
  <?php foreach ($projects as $p): ?>
    <a class="project-card" href="<?= url('portafolio/' . $p['slug']) ?>">
      <?= picture($p['image'], $p['title'], 'project-img', 'Imagen del proyecto', 800, 880) ?>
      <h3><?= e($p['title']) ?></h3>
      <p class="muted"><?= e($p['category']) ?></p>
    </a>
  <?php endforeach; ?>
  <?php if (!$projects): ?><p class="muted">Pronto publicaré proyectos aquí.</p><?php endif; ?>
</div>
