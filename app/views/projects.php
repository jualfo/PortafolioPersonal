<?= view('partials/page-hero', ['heading' => 'Mi <span class="g">portafolio</span>', 'crumbs' => [['Portafolio', null]]]) ?>
<section class="section wrap">
  <?= view('partials/project-grid', ['projects' => $projects]) ?>
</section>
