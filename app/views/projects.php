<?= view('partials/page-hero', ['heading' => 'Portafolio de <span class="g">proyectos web y apps</span>', 'crumbs' => [['Portafolio', null]]]) ?>
<section class="section wrap">
  <div class="listing-intro" data-reveal="fade-up">
    <p class="lead">Una selección de proyectos que he desarrollado: plataformas web, aplicaciones móviles, tiendas en línea y sitios corporativos para empresas en República Dominicana.</p>
    <p>En cada caso explico el reto, lo que construí y la tecnología que usé. Si buscas algo parecido para tu negocio, revisa mis <a href="<?= url('servicios') ?>">servicios</a> o <a href="<?= url('/') ?>#contacto">cuéntame tu proyecto</a>.</p>
  </div>
  <?= view('partials/project-grid', ['projects' => $projects]) ?>
</section>
