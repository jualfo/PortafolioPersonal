<?= view('partials/page-hero', ['heading' => 'Blog de <span class="g">desarrollo web y tecnología</span>', 'crumbs' => [['Blog', null]]]) ?>
<section class="section wrap">
  <div class="listing-intro" data-reveal="fade-up">
    <p class="lead">Guías prácticas para decidir mejor cuando tu empresa necesita tecnología: cuánto cuesta una página web, cuándo conviene un CRM o un ERP, cómo elegir hosting, cómo vender en línea y cómo cuidar la seguridad y la velocidad de tu sitio.</p>
    <p>Escribo desde la experiencia de desarrollar y mantener proyectos reales. Si un artículo te deja dudas sobre tu caso, <a href="<?= url('/') ?>#contacto">escríbeme</a>.</p>
  </div>
  <?php if ($posts): ?><?= view('partials/post-grid', ['posts' => $posts]) ?><?php else: ?><p class="muted">Pronto habrá artículos aquí.</p><?php endif; ?>
</section>
