<?= view('partials/page-hero', ['heading' => 'Servicios de <span class="g">desarrollo web, apps y sistemas</span>', 'crumbs' => [['Servicios', null]]]) ?>
<section class="section wrap">
  <div class="listing-intro" data-reveal="fade-up">
    <p class="lead">Desarrollo software a medida para empresas y emprendedores en Santo Domingo y toda República Dominicana: <a href="<?= url('servicios/desarrollo-web-a-medida') ?>">páginas y plataformas web</a>, <a href="<?= url('servicios/aplicaciones-moviles') ?>">aplicaciones móviles</a> para Android e iOS, <a href="<?= url('servicios/sistemas-crm-erp') ?>">sistemas CRM y ERP</a>, <a href="<?= url('servicios/tiendas-en-linea') ?>">tiendas en línea</a> y la <a href="<?= url('servicios/servidores-y-soporte-it') ?>">infraestructura de servidores</a> que las mantiene funcionando.</p>
    <p>Trabajo cada proyecto de principio a fin: entiendo tu proceso, propongo la solución, la desarrollo, la publico y le doy soporte. Si todavía no sabes qué necesitas, empieza por una <a href="<?= url('servicios/consultoria-tecnologica') ?>">consultoría tecnológica</a> o <a href="<?= url('/') ?>#contacto">escríbeme</a> y lo vemos juntos.</p>
  </div>
  <div class="service-grid" data-stagger="fade-up" data-step="90">
    <?php foreach ($services as $s): ?>
      <a class="card service-card" href="<?= url('servicios/' . $s['slug']) ?>" data-hairline-card>
        <span class="round-arrow"><?= icon('arrow-up-right', 18) ?></span>
        <div class="svc-figure" data-hairline="<?= e(hairline_for($s['icon'])) ?>" role="img" aria-label="Ilustración animada: <?= e($s['title']) ?>"></div>
        <div><h3><?= e($s['title']) ?></h3><p><?= e($s['short']) ?></p></div>
      </a>
    <?php endforeach; ?>
  </div>
</section>

<script src="<?= asset('js/vendor/hairline.min.js') ?>" defer></script>
