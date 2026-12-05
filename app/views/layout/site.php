<?php
$siteName = setting('name');
$logo = setting('logo_text');
$tagline = setting('tagline');
$taglineParts = array_values(array_filter(array_map('trim', explode('|', $tagline)), 'strlen'));
$isHome = !empty($isHome);
// En la portada el menú hace scroll suave a cada sección; en las demás páginas lleva a la portada y luego a la sección.
$h = $isHome ? '' : url('/');
$nav = [
    ['Inicio', $isHome ? '#inicio' : url('/'), 'inicio'],
    ['Sobre mí', $h . '#sobre', 'sobre'],
    ['Servicios', $h . '#servicios', 'servicios'],
    ['Portafolio', $h . '#portafolio', 'portafolio'],
    ['Blog', $h . '#blog', 'blog'],
    ['Contacto', $h . '#contacto', 'contacto'],
];
$path = '/' . trim(substr(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/', strlen(base_path())), '/');
$section = explode('/', trim($path, '/'))[0] ?? '';
$canonical = site_url(ltrim($path, '/'));
$desc = $description ?? setting('meta_description');
$ogImg = !empty($ogImage) ? upload_abs($ogImage) : upload_abs('stock:1498050108023-c5249f4df085');
$cvUrl = setting('cv_url');
$ctaHref = $cvUrl !== '' ? $cvUrl : $h . '#contacto';
$ctaText = $cvUrl !== '' ? 'Descargar CV' : 'Hablemos';
$socials = array_filter(['linkedin' => setting('linkedin'), 'github' => setting('github'), 'instagram' => setting('instagram'), 'facebook' => setting('facebook')]);
$wa = preg_replace('/\D/', '', setting('whatsapp'));
?><!doctype html>
<html lang="es-DO">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title ?? $siteName) ?></title>
<meta name="description" content="<?= e($desc) ?>">
<?php if (!empty($noindex)): ?>
<meta name="robots" content="noindex, follow">
<?php else: ?>
<meta name="robots" content="index, follow, max-image-preview:large">
<link rel="canonical" href="<?= e($canonical) ?>">
<?php endif; ?>
<meta name="author" content="<?= e(setting('full_name')) ?>">
<meta property="og:locale" content="es_DO">
<meta property="og:type" content="<?= e($ogType ?? 'website') ?>">
<meta property="og:site_name" content="<?= e($siteName) ?>">
<meta property="og:title" content="<?= e($title ?? $siteName) ?>">
<meta property="og:description" content="<?= e($desc) ?>">
<meta property="og:url" content="<?= e($canonical) ?>">
<meta property="og:image" content="<?= e($ogImg) ?>">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?= e($title ?? $siteName) ?>">
<meta name="twitter:description" content="<?= e($desc) ?>">
<meta name="twitter:image" content="<?= e($ogImg) ?>">
<meta name="theme-color" content="#163031">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= asset('css/site.css') ?>">
<link rel="icon" href="<?= asset('img/favicon.svg') ?>" type="image/svg+xml">
<link rel="apple-touch-icon" href="<?= asset('img/favicon.svg') ?>">
<?php if (!empty($jsonld)): ?>
<script type="application/ld+json"><?= json_encode(['@context' => 'https://schema.org', '@graph' => array_values($jsonld)], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) ?></script>
<?php endif; ?>
</head>
<body<?= $isHome ? ' class="is-home"' : '' ?>>
<a class="skip" href="#main">Saltar al contenido</a>
<header class="site-header">
  <div class="wrap header-row">
    <a class="logo" href="<?= url('/') ?>" aria-label="<?= e($siteName) ?>, ir al inicio"><img class="logo-mark" src="<?= asset('img/logo/logo-jj-app.svg') ?>" alt="Logo JJ de <?= e($siteName) ?>" width="44" height="44"><span class="brand-text"><span class="logo-name"><?= e($logo) ?></span><?php if ($tagline !== ''): ?><span class="logo-tagline"><?php foreach ($taglineParts as $tp): ?><span><?= e($tp) ?></span><?php endforeach; ?></span><?php endif; ?></span></a>
    <nav class="main-nav" id="main-nav" aria-label="Principal">
      <?php foreach ($nav as [$label, $href, $key]):
          $active = !$isHome && $key === $section; ?>
        <a href="<?= e($href) ?>" data-section="<?= e($key) ?>"<?= $active ? ' class="active" aria-current="page"' : '' ?>><?= e($label) ?></a>
      <?php endforeach; ?>
      <a class="btn nav-cv" href="<?= e($ctaHref) ?>"><?= e($ctaText) ?></a>
    </nav>
    <a class="btn header-cv" href="<?= e($ctaHref) ?>"><?= e($ctaText) ?></a>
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
        <p class="cta-title">¿LISTO PARA TRABAJAR JUNTOS?</p>
        <p>Desarrollemos la plataforma que tu negocio necesita.</p>
      </div>
      <a class="round-badge" href="<?= e($h) ?>#contacto">EMPECEMOS<span><?= icon('arrow-up-right', 24) ?></span>AHORA</a>
    </div>
    <div class="footer-cols">
      <div class="footer-about">
        <a class="logo logo-dark" href="<?= url('/') ?>" aria-label="<?= e($siteName) ?>, ir al inicio"><span class="logo-mark"><img src="<?= asset('img/logo/logo-jj.svg') ?>" alt="Logo JJ de <?= e($siteName) ?>" width="30" height="30"></span><span class="brand-text"><span class="logo-name"><?= e($logo) ?></span><?php if ($tagline !== ''): ?><span class="logo-tagline"><?php foreach ($taglineParts as $tp): ?><span><?= e($tp) ?></span><?php endforeach; ?></span><?php endif; ?></span></a>
        <p>Desarrollo web, aplicaciones móviles, sistemas CRM y ERP, e-commerce e infraestructura IT en Santo Domingo, República Dominicana.</p>
        <?php if ($socials): ?>
        <div class="socials">
          <?php foreach ($socials as $net => $link): ?>
            <a href="<?= e($link) ?>" aria-label="<?= e(ucfirst($net)) ?> de <?= e($siteName) ?>" target="_blank" rel="noopener me"><?= icon($net, 18) ?></a>
          <?php endforeach; ?>
        </div>
        <?php endif; ?>
      </div>
      <nav aria-label="Enlaces rápidos">
        <p class="foot-title">Enlaces rápidos</p>
        <a href="<?= url('/') ?>">Inicio</a>
        <a href="<?= url('servicios') ?>">Servicios</a>
        <a href="<?= url('portafolio') ?>">Portafolio</a>
        <a href="<?= url('blog') ?>">Blog</a>
      </nav>
      <nav aria-label="Servicios">
        <p class="foot-title">Servicios</p>
        <?php foreach (array_slice(all_services(), 0, 6) as $sv): ?>
          <a href="<?= url('servicios/' . $sv['slug']) ?>"><?= e($sv['title']) ?></a>
        <?php endforeach; ?>
      </nav>
      <div>
        <p class="foot-title">Contacto</p>
        <a href="mailto:<?= e(setting('email')) ?>"><?= e(setting('email')) ?></a>
        <a href="<?= e(phone_href(setting('phone'))) ?>"><?= e(setting('phone')) ?></a>
        <?php if ($wa !== ''): ?><a href="https://wa.me/<?= e($wa) ?>" target="_blank" rel="noopener">WhatsApp</a><?php endif; ?>
        <span><?= e(setting('address')) ?></span>
      </div>
    </div>
    <p class="copy">Copyright © <?= date('Y') ?> <?= e(setting('full_name')) ?>. Todos los derechos reservados.</p>
  </div>
</footer>
<?php if ($wa !== ''): ?>
<a class="wa-float" href="https://wa.me/<?= e($wa) ?>" target="_blank" rel="noopener" aria-label="Escríbeme por WhatsApp"><?= icon('whatsapp', 26) ?></a>
<?php endif; ?>
<script src="<?= asset('js/site.js') ?>" defer></script>
</body>
</html>
