<?= view('partials/page-hero', ['heading' => 'Mis <span class="g">servicios</span>', 'crumbs' => [['Servicios', null]]]) ?>
<section class="section wrap">
  <div class="service-grid" data-stagger="fade-up" data-step="90">
    <?php foreach ($services as $s): ?>
      <a class="card service-card" href="<?= url('servicios/' . $s['slug']) ?>">
        <div class="service-top"><span class="icon-box" data-icon="<?= e($s['icon']) ?>"><?= icon($s['icon'], 28) ?></span><span class="round-arrow"><?= icon('arrow-up-right', 18) ?></span></div>
        <div><h3><?= e($s['title']) ?></h3><p><?= e($s['short']) ?></p></div>
      </a>
    <?php endforeach; ?>
  </div>
</section>
