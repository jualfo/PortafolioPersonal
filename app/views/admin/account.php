<?php if ($errors): ?><div class="alert error" role="alert"><?php foreach ($errors as $er): ?><p><?= e($er) ?></p><?php endforeach; ?></div><?php endif; ?>
<form class="panel form" method="post">
  <?= csrf_field() ?>
  <div class="field"><label for="a1">Nombre</label><input id="a1" name="name" value="<?= e($u['name']) ?>" required></div>
  <div class="field"><label for="a2">Correo para entrar</label><input id="a2" type="email" name="email" value="<?= e($u['email']) ?>" required autocomplete="username"></div>
  <div class="field"><label for="a3">Nueva contraseña</label><input id="a3" type="password" name="new_password" minlength="10" autocomplete="new-password"><p class="help">Déjala vacía para mantener la actual. Mínimo 10 caracteres.</p></div>
  <div class="field"><label for="a4">Repite la nueva contraseña</label><input id="a4" type="password" name="new_password2" autocomplete="new-password"></div>
  <div class="field"><label for="a5">Contraseña actual <span class="req">*</span></label><input id="a5" type="password" name="current_password" required autocomplete="current-password"><p class="help">Necesaria para guardar cualquier cambio.</p></div>
  <div class="form-actions"><button class="btn" type="submit">Guardar cambios</button></div>
</form>
