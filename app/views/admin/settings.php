<?php if ($errors): ?><div class="alert error" role="alert"><?php foreach ($errors as $er): ?><p><?= e($er) ?></p><?php endforeach; ?></div><?php endif; ?>
<form class="form" method="post" enctype="multipart/form-data">
  <?= csrf_field() ?>
  <?php foreach (settings_fields() as [$group, $fields]): ?>
    <section class="panel form">
      <h2><?= e($group) ?></h2>
      <?php foreach ($fields as [$name, $label, $type, $help]): $v = setting($name); $fid = 's_' . $name; ?>
        <div class="field">
          <label for="<?= $fid ?>"><?= e($label) ?></label>
          <?php if ($type === 'textarea'): ?>
            <textarea id="<?= $fid ?>" name="<?= e($name) ?>" rows="4"><?= e($v) ?></textarea>
          <?php elseif ($type === 'image'): ?>
            <div class="img-field">
              <img id="pv_<?= e($name) ?>" class="preview" alt="Vista previa de la imagen" src="<?= e((string)profile_photo()) ?>"<?= profile_photo() ? '' : ' hidden' ?>>
              <div>
                <input type="file" id="<?= $fid ?>" name="<?= e($name) ?>" accept="image/jpeg,image/png,image/webp" data-preview="pv_<?= e($name) ?>">
                <?php if (setting('photo') !== ''): ?><label class="check small"><input type="checkbox" name="<?= e($name) ?>_remove" value="1"> Quitar la foto subida</label><?php endif; ?>
              </div>
            </div>
          <?php elseif ($type === 'password'): ?>
            <input id="<?= $fid ?>" name="<?= e($name) ?>" type="password" autocomplete="new-password" placeholder="<?= $v !== '' ? '•••••••• (guardada)' : '' ?>">
            <?php if ($v !== ''): ?><label class="check small"><input type="checkbox" name="<?= e($name) ?>_clear" value="1"> Borrar la contraseña guardada</label><?php endif; ?>
          <?php else: ?>
            <input id="<?= $fid ?>" name="<?= e($name) ?>" value="<?= e($v) ?>">
          <?php endif; ?>
          <?php if ($help): ?><p class="help"><?= e($help) ?></p><?php endif; ?>
        </div>
      <?php endforeach; ?>
    </section>
  <?php endforeach; ?>
  <div class="form-actions"><button class="btn" type="submit">Guardar ajustes</button></div>
</form>
<form class="form" method="post">
  <?= csrf_field() ?>
  <section class="panel form">
    <h2>Probar los avisos por correo</h2>
    <p class="help">Envía un correo de prueba a <strong><?= e(notify_address() ?: 'tu correo') ?></strong> con la configuración guardada.</p>
    <div class="form-actions"><button class="btn" type="submit" name="test_mail" value="1">Enviar correo de prueba</button></div>
  </section>
</form>
