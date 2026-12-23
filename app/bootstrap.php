<?php
declare(strict_types=1);

define('ROOT', dirname(__DIR__));
define('APP', __DIR__);

$configFile = APP . '/config.php';
if (!is_file($configFile)) {
    http_response_code(500);
    echo '<h1>Falta app/config.php</h1><p>Copia <code>app/config.sample.php</code> como <code>app/config.php</code> y completa tus datos.</p>';
    exit;
}
$GLOBALS['config'] = require $configFile;

if (!empty($GLOBALS['config']['debug'])) {
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '0');
}

date_default_timezone_set('America/Santo_Domingo');
mb_internal_encoding('UTF-8');

$https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
session_name('jjsess');
session_set_cookie_params([
    'lifetime' => 0,
    'path'     => '/',
    'secure'   => $https,
    'httponly' => true,
    'samesite' => 'Lax',
]);
// La sesión se abre solo cuando hace falta (panel, formulario enviado, avisos).
// Así las páginas públicas no llevan "Cache-Control: no-store" y el navegador puede
// guardarlas en caché y usar la caché de ida y vuelta (mejora la velocidad y las Core Web Vitals).
function session_boot(): void
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
}
if (isset($_COOKIE[session_name()])) {
    session_boot();
}

require APP . '/db.php';
require APP . '/helpers.php';
require APP . '/auth.php';
require APP . '/upload.php';
