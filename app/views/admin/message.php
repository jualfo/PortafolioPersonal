<p class="back"><a href="<?= admin_url('mensajes') ?>">← Volver a mensajes</a></p>
<section class="panel msg">
  <dl>
    <dt>Nombre</dt><dd><?= e($m['first_name'] . ' ' . $m['last_name']) ?></dd>
    <dt>Correo</dt><dd><a href="mailto:<?= e($m['email']) ?>"><?= e($m['email']) ?></a></dd>
    <?php if ($m['phone']): ?><dt>Teléfono</dt><dd><a href="tel:<?= e(preg_replace('/[^0-9+]/', '', $m['phone'])) ?>"><?= e($m['phone']) ?></a></dd><?php endif; ?>
    <dt>Fecha</dt><dd><?= e(date('d/m/Y H:i', strtotime($m['created_at']))) ?></dd>
  </dl>
  <div class="msg-body"><?= nl2br(e($m['message'])) ?></div>
  <div class="form-actions">
    <a class="btn" href="mailto:<?= e($m['email']) ?>?subject=<?= rawurlencode('Re: tu mensaje') ?>">Responder por correo</a>
    <form method="post" action="<?= admin_url('mensajes/' . $m['id'] . '/eliminar') ?>" data-confirm="¿Eliminar este mensaje?"><?= csrf_field() ?><button class="btn ghost danger" type="submit">Eliminar</button></form>
  </div>
</section>
