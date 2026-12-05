<section class="page-hero<?= !empty($heroClass) ? ' ' . e($heroClass) : '' ?>">
  <div class="wrap">
    <h1 data-reveal="clip"><?= $heading ?></h1>
    <nav class="crumbs" aria-label="Ruta">
      <a href="<?= url('/') ?>">Inicio</a>
      <?php foreach ($crumbs as [$label, $href]): ?>
        <span aria-hidden="true">/</span><?php if ($href): ?><a href="<?= e($href) ?>"><?= e($label) ?></a><?php else: ?><span aria-current="page"><?= e($label) ?></span><?php endif; ?>
      <?php endforeach; ?>
    </nav>
  </div>
</section>
<div class="marquee" aria-hidden="true">
  <div class="marquee-track">
    <?php for ($i = 0; $i < 2; $i++): ?>
      <span>✦ DESARROLLO WEB</span><span>✦ APPS MÓVILES</span><span>✦ SISTEMAS CRM Y ERP</span><span>✦ E-COMMERCE</span><span>✦ SERVIDORES Y DNS</span><span>✦ CONSULTORÍA</span>
    <?php endfor; ?>
  </div>
</div>
