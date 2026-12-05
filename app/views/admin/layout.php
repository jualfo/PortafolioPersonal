<?php $u = current_user(); $mods = admin_modules(); $unread = (int)val('SELECT COUNT(*) FROM messages WHERE is_read = 0');
$cur = $mod['key'] ?? ($title === 'Mensajes' || $title === 'Mensaje' ? 'mensajes' : ($title === 'Mi cuenta' ? 'cuenta' : ($title === 'Ajustes del sitio' ? 'ajustes' : ''))); ?>
<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?= e($title) ?> · Panel</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= asset('css/admin.css') ?>">
<link rel="icon" href="<?= asset('img/favicon.svg') ?>" type="image/svg+xml">
</head>
<body>
<div class="admin">
  <aside class="side" id="side">
    <a class="brand" href="<?= admin_url() ?>"><img class="mark-img" src="<?= asset('img/logo/logo-jj-app.svg') ?>" alt="Logo JJ" width="34" height="34">Panel</a>
    <nav aria-label="Panel">
      <a href="<?= admin_url() ?>"<?= $cur === '' && $title === 'Inicio' ? ' class="on"' : '' ?>><?= icon('grid', 18) ?>Inicio</a>
      <a href="<?= admin_url('mensajes') ?>"<?= $cur === 'mensajes' ? ' class="on"' : '' ?>><?= icon('mail', 18) ?>Mensajes<?php if ($unread): ?><span class="count"><?= $unread ?></span><?php endif; ?></a>
      <p class="nav-label">Contenido</p>
      <?php foreach ($mods as $k => $m): ?>
        <a href="<?= admin_url($k) ?>"<?= $cur === $k ? ' class="on"' : '' ?>><?= icon($m['icon'], 18) ?><?= e($m['label']) ?></a>
      <?php endforeach; ?>
      <p class="nav-label">Sitio</p>
      <a href="<?= admin_url('ajustes') ?>"<?= $cur === 'ajustes' ? ' class="on"' : '' ?>><?= icon('pulse', 18) ?>Ajustes</a>
      <p class="nav-label">Cuenta</p>
      <a href="<?= admin_url('cuenta') ?>"<?= $cur === 'cuenta' ? ' class="on"' : '' ?>><?= icon('user', 18) ?>Mi cuenta</a>
      <a href="<?= url('/') ?>" target="_blank" rel="noopener"><?= icon('arrow-up-right', 18) ?>Ver la web</a>
    </nav>
    <form method="post" action="<?= admin_url('logout') ?>" class="logout"><?= csrf_field() ?><button type="submit">Cerrar sesión</button></form>
  </aside>
  <div class="main">
    <header class="top">
      <button class="menu" type="button" aria-controls="side" aria-expanded="false" aria-label="Menú"><?= icon('menu', 22) ?></button>
      <h1><?= e($title) ?></h1>
      <span class="who"><?= e($u['name'] ?? '') ?></span>
    </header>
    <div class="content">
      <?php foreach (flashes() as $f): ?><p class="alert <?= e($f['type']) ?>" role="status"><?= e($f['msg']) ?></p><?php endforeach; ?>
      <?= $content ?>
    </div>
  </div>
</div>
<script>
document.querySelector('.menu').addEventListener('click', function () { var s = document.getElementById('side'); var o = s.classList.toggle('open'); this.setAttribute('aria-expanded', o); });
document.querySelectorAll('[data-confirm]').forEach(function (f) { f.addEventListener('submit', function (e) { if (!confirm(f.getAttribute('data-confirm'))) e.preventDefault(); }); });
document.querySelectorAll('input[type=file][data-preview]').forEach(function (i) { i.addEventListener('change', function () { var p = document.getElementById(i.getAttribute('data-preview')); if (p && i.files[0]) { p.src = URL.createObjectURL(i.files[0]); p.hidden = false; } }); });
</script>
</body>
</html>
