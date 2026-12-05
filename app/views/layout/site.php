<?php
$siteName = cfg('site.name');
$logo = cfg('site.logo_text', 'Julio');
$nav = [
    ['Inicio', url('/')],
    ['Sobre mí', url('/') . '#sobre'],
    ['Servicios', url('servicios')],
    ['Portafolio', url('portafolio')],
    ['Blog', url('blog')],
    ['Contacto', url('/') . '#contacto'],
];
$current = '/' . trim(substr(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/', strlen(base_path())), '/');
?><!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title ?? $siteName) ?></title>
<meta name="description" content="<?= e($description ?? cfg('site.role')) ?>">
<meta property="og:title" content="<?= e($title ?? $siteName) ?>">
<meta property="og:description" content="<?= e($description ?? cfg('site.role')) ?>">
<meta name="theme-color" content="#163031">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= asset('css/site.css') ?>">
<link rel="icon" href="<?= asset('img/favicon.svg') ?>" type="image/svg+xml">
</head>
<body>
<a class="skip" href="#main">Saltar al contenido</a>
<header class="site-header">
  <div class="wrap header-row">
    <a class="logo" href="<?= url('/') ?>"><span class="logo-mark"><?= icon('logo', 20) ?></span><span><?= e($logo) ?><span class="dot">.</span></span></a>
    <nav class="main-nav" id="main-nav" aria-label="Principal">
      <?php foreach ($nav as [$label, $href]):
          $hrefPath = '/' . trim(substr(parse_url($href, PHP_URL_PATH) ?: '/', strlen(base_path())), '/');
          $active = !str_contains($href, '#') && $hrefPath === $current
              || ($hrefPath !== '/' && !str_contains($href, '#') && str_starts_with($current, $hrefPath . '/')); ?>
        <a href="<?= e($href) ?>"<?= $active ? ' class="active" aria-current="page"' : '' ?>><?= e($label) ?></a>
      <?php endforeach; ?>
      <a class="btn nav-cv" href="<?= e(cfg('site.cv_url', '#')) ?>">Descargar CV</a>
    </nav>
    <a class="btn header-cv" href="<?= e(cfg('site.cv_url', '#')) ?>">Descargar CV</a>
    <button class="menu-btn" type="button" aria-controls="main-nav" aria-expanded="false" aria-label="Abrir menú"><?= icon('menu', 22) ?></button>
  </div>
</header>

<main id="main">
<?= $content ?>
</main>

<footer class="site-footer">
  <div class="wrap">
    <div class="cta-row">
      <div>
        <h2>¿LISTO PARA TRABAJAR JUNTOS?</h2>
        <p>Trabajemos en tu negocio y logremos resultados increíbles.</p>
      </div>
      <a class="round-badge" href="<?= url('/') ?>#contacto">EMPECEMOS<span><?= icon('arrow-up-right', 24) ?></span>AHORA</a>
    </div>
    <div class="footer-cols">
      <div class="footer-about">
        <a class="logo logo-dark" href="<?= url('/') ?>"><span class="logo-mark"><?= icon('logo', 20) ?></span><?= e($logo) ?>.</a>
        <p>Diseños intuitivos y centrados en las personas que dan vida a las ideas. Ayudo a empresas y emprendedores con creatividad e innovación.</p>
        <div class="socials">
          <?php foreach ((array)cfg('site.social', []) as $net => $link): if (!$link) continue; ?>
            <a href="<?= e($link) ?>" aria-label="<?= e(ucfirst($net)) ?>" target="_blank" rel="noopener"><?= icon($net, 18) ?></a>
          <?php endforeach; ?>
        </div>
      </div>
      <div>
        <h3>Enlaces rápidos</h3>
        <a href="<?= url('/') ?>">Inicio</a>
        <a href="<?= url('/') ?>#sobre">Sobre mí</a>
        <a href="<?= url('portafolio') ?>">Portafolio</a>
        <a href="<?= url('blog') ?>">Blog</a>
      </div>
      <div>
        <h3>Servicios</h3>
        <?php foreach (array_slice(all_services(), 0, 5) as $sv): ?>
          <a href="<?= url('servicios/' . $sv['slug']) ?>"><?= e($sv['title']) ?></a>
        <?php endforeach; ?>
      </div>
      <div>
        <h3>Contacto</h3>
        <a href="mailto:<?= e(cfg('site.email')) ?>"><?= e(cfg('site.email')) ?></a>
        <a href="tel:<?= e(preg_replace('/[^0-9+]/', '', (string)cfg('site.phone'))) ?>"><?= e(cfg('site.phone')) ?></a>
        <span><?= e(cfg('site.address')) ?></span>
      </div>
    </div>
    <p class="copy">Copyright © <?= date('Y') ?> <?= e($siteName) ?>. Todos los derechos reservados.</p>
  </div>
</footer>
<script src="<?= asset('js/site.js') ?>" defer></script>
</body>
</html>
