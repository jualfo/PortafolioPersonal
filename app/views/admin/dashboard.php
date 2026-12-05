<div class="stats-grid">
  <a class="tile" href="<?= admin_url('mensajes') ?>"><?= icon('mail', 22) ?><strong><?= $unread ?></strong><span>Mensajes sin leer</span></a>
  <?php foreach (admin_modules() as $k => $m): ?>
    <a class="tile" href="<?= admin_url($k) ?>"><?= icon($m['icon'], 22) ?><strong><?= $counts[$k] ?></strong><span><?= e($m['label']) ?></span></a>
  <?php endforeach; ?>
</div>
<div class="quick">
  <a class="btn" href="<?= admin_url('proyectos/nuevo') ?>">+ Nuevo proyecto</a>
  <a class="btn ghost" href="<?= admin_url('blog/nuevo') ?>">+ Nuevo artículo</a>
  <a class="btn ghost" href="<?= admin_url('testimonios/nuevo') ?>">+ Nuevo testimonio</a>
  <a class="btn ghost" href="<?= admin_url('clientes/nuevo') ?>">+ Nuevo cliente</a>
</div>
<section class="panel">
  <h2>Últimos mensajes</h2>
  <?php if (!$messages): ?><p class="empty">Todavía no hay mensajes del formulario de contacto.</p><?php endif; ?>
  <?php foreach ($messages as $m): ?>
    <a class="msg-row<?= $m['is_read'] ? '' : ' unread' ?>" href="<?= admin_url('mensajes/' . $m['id']) ?>">
      <strong><?= e($m['first_name'] . ' ' . $m['last_name']) ?></strong><span><?= e(excerpt($m['message'], 90)) ?></span><time><?= e(date('d/m/Y H:i', strtotime($m['created_at']))) ?></time>
    </a>
  <?php endforeach; ?>
</section>
