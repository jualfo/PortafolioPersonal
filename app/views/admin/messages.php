<?php if (!$items): ?><p class="empty">Todavía no hay mensajes. Aquí llegarán los del formulario de contacto.</p><?php endif; ?>
<section class="panel">
<?php foreach ($items as $m): ?>
  <a class="msg-row<?= $m['is_read'] ? '' : ' unread' ?>" href="<?= admin_url('mensajes/' . $m['id']) ?>">
    <strong><?= e($m['first_name'] . ' ' . $m['last_name']) ?></strong><span><?= e(excerpt($m['message'], 90)) ?></span><time><?= e(date('d/m/Y H:i', strtotime($m['created_at']))) ?></time>
  </a>
<?php endforeach; ?>
</section>
