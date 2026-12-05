<?= view('partials/page-hero', ['heading' => 'Último <span class="g">blog</span>', 'crumbs' => [['Blog', null]]]) ?>
<section class="section wrap">
  <?php if ($posts): ?><?= view('partials/post-grid', ['posts' => $posts]) ?><?php else: ?><p class="muted">Pronto habrá artículos aquí.</p><?php endif; ?>
</section>
