<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?= $mode === 'setup' ? 'Crear cuenta' : 'Entrar' ?> · Panel</title>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= asset('css/admin.css') ?>">
<link rel="icon" href="<?= asset('img/favicon.svg') ?>" type="image/svg+xml">
</head>
<body class="auth-body">
<form class="auth-card" method="post">
  <img src="<?= asset('img/logo/logo-jj-app.svg') ?>" alt="Logo JJ" width="56" height="56">
  <?php if ($mode === 'setup'): ?>
    <h1>Crea tu cuenta de administrador</h1>
    <p class="hint">Esta pantalla solo aparece una vez, cuando todavía no hay ningún usuario.</p>
  <?php else: ?>
    <h1>Entrar al panel</h1>
  <?php endif; ?>
  <?php if ($error): ?><p class="alert error" role="alert"><?= e($error) ?></p><?php endif; ?>
  <?= csrf_field() ?>
  <?php if ($mode === 'setup'): ?>
    <label>Nombre<input name="name" required autocomplete="name" value="<?= e($_POST['name'] ?? '') ?>"></label>
  <?php endif; ?>
  <label>Correo<input type="email" name="email" required autocomplete="username" value="<?= e($_POST['email'] ?? '') ?>"></label>
  <label>Contraseña<input type="password" name="password" required autocomplete="<?= $mode === 'setup' ? 'new-password' : 'current-password' ?>"<?= $mode === 'setup' ? ' minlength="10"' : '' ?>></label>
  <?php if ($mode === 'setup'): ?>
    <label>Repite la contraseña<input type="password" name="password2" required autocomplete="new-password" minlength="10"></label>
  <?php endif; ?>
  <button class="btn" type="submit"><?= $mode === 'setup' ? 'Crear cuenta' : 'Entrar' ?></button>
</form>
</body>
</html>
