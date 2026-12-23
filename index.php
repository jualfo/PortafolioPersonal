<?php
declare(strict_types=1);

// Dominio principal: los dominios anteriores redirigen (301) a juliojimenezdev.com conservando la ruta
const PRIMARY_HOST = 'juliojimenezdev.com';
$reqHost = strtolower(preg_replace('/:\d+$/', '', $_SERVER['HTTP_HOST'] ?? ''));
if (in_array($reqHost, ['julio.famjimenez.tech', 'www.' . PRIMARY_HOST], true)) {
    header('Location: https://' . PRIMARY_HOST . ($_SERVER['REQUEST_URI'] ?? '/'), true, 301);
    exit;
}

require __DIR__ . '/app/bootstrap.php';

// Cabeceras de seguridad (confianza del sitio; HSTS solo por HTTPS)
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');
header('X-Frame-Options: SAMEORIGIN');
header('Permissions-Policy: camera=(), microphone=(), geolocation=(), interest-cohort=()');
if ((!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https')) {
    header('Strict-Transport-Security: max-age=31536000');
}
header_remove('X-Powered-By');
try {
    ensure_schema();
} catch (PDOException $e) {
    http_response_code(500);
    error_log('DB: ' . $e->getMessage());
    echo '<h1>No se pudo conectar a la base de datos</h1><p>Revisa los datos de <code>db</code> en <code>app/config.php</code>.</p>';
    if (cfg('debug')) {
        echo '<pre>' . e($e->getMessage()) . '</pre>';
    }
    exit;
}
require APP . '/logos.php';
require APP . '/photo.php';
require APP . '/mailer.php';
require APP . '/autopost.php';
// Artículos programados: se revisan después de enviar la respuesta, para no hacer esperar a la visita
register_shutdown_function(function () {
    if (function_exists('litespeed_finish_request')) {
        litespeed_finish_request();
    } elseif (function_exists('fastcgi_finish_request')) {
        fastcgi_finish_request();
    }
    try {
        ensure_scheduled_posts();
    } catch (Throwable $e) {
        error_log('Artículos programados: ' . $e->getMessage());
    }
});
try {
    ensure_client_logos();
} catch (Throwable $e) {
    error_log('Logos de clientes: ' . $e->getMessage());
}

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$path = rawurldecode($path);
if (base_path() !== '' && str_starts_with($path, base_path())) {
    $path = substr($path, strlen(base_path()));
}
$path = trim($path, '/');
if ($path === 'index.php') {
    $path = '';
}
$seg = $path === '' ? [] : explode('/', $path);
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

// Panel admin: solo existe en la ruta secreta de config.php
$adminSlug = (string)cfg('admin_slug', '');
if ($adminSlug !== '' && strlen($adminSlug) >= 8 && ($seg[0] ?? '') === $adminSlug) {
    session_boot();
    require APP . '/admin.php';
    admin_dispatch(array_slice($seg, 1), $method);
    exit;
}

require APP . '/site.php';

switch (true) {
    case $seg === []:
        site_home();
    case $seg === ['sitemap.xml']:
        site_sitemap();
    case $seg === ['robots.txt']:
        site_robots();
    case $seg === ['llms.txt']:
        site_llms();
    case $seg === ['contacto'] && $method === 'POST':
        site_contact();
    case $seg === ['cita', 'horarios']:
        require APP . '/booking.php';
        site_booking_slots();
    case $seg === ['cita'] && $method === 'POST':
        require APP . '/booking.php';
        site_booking_create();
    case $seg === ['servicios']:
        site_services();
    case count($seg) === 2 && $seg[0] === 'servicios':
        site_service($seg[1]);
    case $seg === ['portafolio']:
        site_projects();
    case count($seg) === 2 && $seg[0] === 'portafolio':
        site_project($seg[1]);
    case $seg === ['blog']:
        site_blog();
    case count($seg) === 2 && $seg[0] === 'blog':
        site_post($seg[1]);
    default:
        not_found();
}
