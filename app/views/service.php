<?php $statsImg = ['desarrollo-web-a-medida' => 'stock:1587620962725-abab7fe55159', 'aplicaciones-moviles' => 'stock:1512941937669-90a1b58e7e9c', 'sistemas-crm-erp' => 'stock:1460925895917-afdab827c52f', 'consultoria-tecnologica' => 'stock:1454165804606-c3d57bc86b40', 'tiendas-en-linea' => 'stock:1556742049-0cfed4f6a45d', 'servidores-y-soporte-it' => 'stock:1580106815433-a5b1d1d53d85']; ?>
<?= view('partials/page-hero', ['heading' => hl($s['title']), 'crumbs' => [['Servicios', url('servicios')], [$s['title'], null]]]) ?>

<section class="section wrap detail-layout">
  <aside class="sidebar" data-reveal="slide-right">
    <div class="card side-menu">
      <p class="side-title">Mis servicios</p>
      <?php foreach ($services as $sv): ?>
        <a href="<?= url('servicios/' . $sv['slug']) ?>"<?= $sv['slug'] === $s['slug'] ? ' class="active" aria-current="page"' : '' ?>><?= e($sv['title']) ?><?= icon('arrow-up-right', 16) ?></a>
      <?php endforeach; ?>
    </div>
    <div class="card side-cta">
      <p class="side-cta-title">Empieza hoy con tu proyecto</p>
      <a class="btn" href="<?= e(phone_href(setting('phone'))) ?>"><?= icon('phone', 18) ?><?= e(setting('phone')) ?></a>
      <a class="side-mail" href="<?= url('/') ?>#contacto">o escríbeme por el formulario</a>
    </div>
  </aside>

  <article class="detail-main">
    <div class="reveal-box" data-reveal="curtain"><?= picture($s['image'], $s['title'], 'detail-img', 'Imagen del servicio', 1600, 900, false) ?></div>
    <div class="rich"><?= format_text($s['intro']) ?></div>

    <?php if ($s['why_title'] || $s['why_text'] || $s['bullets']): ?>
      <div class="detail-block" data-reveal="fade-up">
        <h2><?= hl((string)$s['why_title']) ?></h2>
        <?php if ($s['why_text']): ?><p class="muted"><?= e($s['why_text']) ?></p><?php endif; ?>
        <?php if (lines($s['bullets'])): ?>
          <ul class="check-list" data-stagger="pop" data-step="80"><?php foreach (lines($s['bullets']) as $b): ?><li><?= icon('check', 20) ?><?= e($b) ?></li><?php endforeach; ?></ul>
        <?php endif; ?>
        <?php if (pairs($s['features'])): ?>
          <div class="card feature-row" data-reveal="zoom">
            <?php foreach (pairs($s['features']) as [$t, $d]): ?>
              <div class="feature"><span class="icon-box sm"><?= icon($s['icon'], 22) ?></span><div><p class="feature-title"><?= e($t) ?></p><?php if ($d): ?><p><?= e($d) ?></p><?php endif; ?></div></div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    <?php endif; ?>

    <?php if ($s['stats_title'] || pairs($s['stats'])): ?>
      <div class="detail-block" data-reveal="fade-up">
        <h2><?= hl((string)$s['stats_title'], 1) ?></h2>
        <?php if ($s['stats_text']): ?><p class="muted"><?= e($s['stats_text']) ?></p><?php endif; ?>
        <div class="stats-row">
          <?= picture($statsImg[$s['slug']] ?? $s['image'], $s['stats_title'] ?: $s['title'], 'stats-img', 'Foto', 800, 600) ?>
          <div class="stack">
            <?php foreach (pairs($s['stats']) as [$n, $t]): ?>
              <div class="stat"><p class="g big"><?= e($n) ?></p><p class="muted"><?= e($t) ?></p></div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    <?php endif; ?>

    <?php if (pairs($s['process'])): ?>
      <div class="detail-block" data-reveal="fade-up">
        <h2>Proceso para un <span class="g">resultado impecable</span></h2>
        <p class="muted">Un proceso ordenado, con comunicación constante y mejoras en cada etapa.</p>
        <div class="steps" data-stagger="flip" data-step="130">
          <?php foreach (pairs($s['process']) as $i => [$t, $d]): ?>
            <div class="card step"><span class="step-n" aria-hidden="true"><?= sprintf('%02d', $i + 1) ?></span><p class="step-title"><?= e($t) ?></p><p class="muted"><?= e($d) ?></p></div>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endif; ?>

    <?php if (pairs($s['faqs'])): ?>
      <div class="detail-block" data-reveal="fade-up">
        <h2>Preguntas <span class="g">frecuentes</span></h2>
        <?= view('partials/faq', ['faqs' => pairs($s['faqs'])]) ?>
      </div>
    <?php endif; ?>
  </article>
</section>
