<?= view('partials/page-hero', ['heading' => 'Mis <span class="g">servicios</span>', 'crumbs' => [['Servicios', null]]]) ?>
<section class="section wrap">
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
