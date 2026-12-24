<?php
declare(strict_types=1);

function e($v): string
{
    return htmlspecialchars((string)($v ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Logotipo completo (monograma + nombre + línea profesional) como un solo SVG.
 * El nombre y cada línea del eslogan comparten exactamente el mismo ancho (textLength),
 * y el monograma es un poco más alto que el bloque de texto y queda centrado verticalmente.
 * $theme: 'light' (sobre fondo oscuro) o 'dark' (sobre fondo claro/degradado).
 */
function brand_lockup(string $theme = 'light', string $uid = 'h'): string
{
    $name = setting('logo_text');
    $lines = array_values(array_filter(array_map('trim', explode('|', setting('tagline'))), 'strlen'));
    $lines = array_slice($lines, 0, 2);
    $W = 250;                       // ancho común del nombre y del eslogan
    $mark = 64;                     // alto del monograma
    $gap = 12;
    $tx = $mark + $gap;
    $nameColor = $theme === 'dark' ? '#163031' : '#f8f8f8';
    $tagColor = $theme === 'dark' ? 'rgba(22,48,49,.85)' : 'rgba(248,248,248,.72)';
    $sq = $theme === 'dark' ? '#163031' : 'url(#jjg-' . $uid . ')';
    $front = $theme === 'dark' ? '#ffffff' : '#163031';
    $back = $theme === 'dark' ? '#6bfdd9' : '#163031';
    // Bloque de texto: nombre (30) + 2 líneas (8.6) ≈ 50 de alto, centrado en el alto del monograma
    $nameY = $lines ? 29.5 : 41;
    $svg = '<svg class="lockup lockup-' . $theme . '" viewBox="0 0 ' . ($tx + $W) . ' ' . $mark . '" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="' . e($name . ($lines ? ' — ' . implode(' | ', $lines) : '')) . '">'
        . '<defs><linearGradient id="jjg-' . $uid . '" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#6bfdd9"/><stop offset="1" stop-color="#f0ff6c"/></linearGradient>'
        . '<mask id="jjm-' . $uid . '" maskUnits="userSpaceOnUse" x="0" y="0" width="100" height="100"><rect width="100" height="100" fill="#fff"/>'
        . '<path d="M44 16H74M69 16V52C69 66 60 74 48 74C40 74 34 70 31 64" fill="none" stroke="#000" stroke-width="21" transform="translate(50 50) skewX(-12) translate(-44 -48)"/></mask></defs>'
        . '<g transform="scale(' . ($mark / 100) . ')"><rect width="100" height="100" rx="24" fill="' . $sq . '"/>'
        . '<g fill="none" stroke-width="10">'
        . '<path d="M22 28H49M44.5 28V60.4C44.5 73 36.4 80.2 25.6 80.2C18.4 80.2 13 76.6 10.3 71.2" stroke="' . $back . '" mask="url(#jjm-' . $uid . ')" transform="translate(50 50) skewX(-12) translate(-44 -48)"/>'
        . '<path d="M44 16H74M69 16V52C69 66 60 74 48 74C40 74 34 70 31 64" stroke="' . $front . '" transform="translate(50 50) skewX(-12) translate(-44 -48)"/></g></g>'
        . '<text x="' . $tx . '" y="' . $nameY . '" textLength="' . $W . '" lengthAdjust="spacingAndGlyphs" font-family="Montserrat, Arial, sans-serif" font-size="30" font-weight="800" fill="' . $nameColor . '">' . e($name) . '</text>';
    foreach ($lines as $i => $l) {
        $svg .= '<text x="' . $tx . '" y="' . (42.5 + $i * 11) . '" textLength="' . $W . '" lengthAdjust="spacingAndGlyphs" font-family="Montserrat, Arial, sans-serif" font-size="8.6" font-weight="600" fill="' . $tagColor . '">' . e($l) . '</text>';
    }
    return $svg . '</svg>';
}

/** Valores por defecto de los ajustes del sitio (se editan en el panel › Ajustes). */
function settings_defaults(): array
{
    return [
        'name'      => 'Julio Jiménez',
        'full_name' => 'Julio Alfonso Jiménez Salazar',
        'logo_text' => 'Julio Jiménez',
        'tagline'   => 'Digital Ecosystems & CRM Solutions Architect | Full-Stack Engineering, E-commerce & Sales Optimization',
        'role'      => 'Programador web, apps e infraestructura IT',
        'headline'  => 'programador web y de apps en República Dominicana',
        'lead'      => 'Desarrollo plataformas web, aplicaciones móviles y sistemas a la medida (CRM, ERP y e-commerce), y administro la infraestructura que los mantiene en línea. Más de 10 años creando soluciones escalables y seguras.',
        'about'     => 'Programador web y desarrollador de software con más de 10 años de trayectoria en desarrollo web, aplicaciones móviles híbridas, administración de bases de datos y soporte de infraestructura de redes. Desarrollo a medida para empresas de los sectores corporativo y comercial, con soluciones escalables, de alta disponibilidad y seguras.',
        'email'     => 'jjimenezsalazar27@gmail.com',
        'phone'     => '809-628-7827',
        'whatsapp'  => '18096287827',
        'address'   => 'Santo Domingo, República Dominicana',
        'years'     => '10+',
        'cv_url'    => '',
        'photo'     => '',
        'instagram' => '',
        'facebook'  => '',
        'tiktok'    => '',
        'linkedin'  => '',
        'github'    => 'https://github.com/jualfo',
        'meta_description' => 'Julio Jiménez, programador web y de apps en Santo Domingo: desarrollo web a medida, aplicaciones móviles, sistemas CRM y ERP, tiendas en línea y servidores.',
    ];
}

/** Ajuste del sitio: primero la base de datos, luego el valor por defecto. */
function setting(string $key): string
{
    static $vals = null;
    if ($vals === null) {
        $vals = [];
        try {
            foreach (rows('SELECT name, value FROM settings') as $r) {
                $vals[$r['name']] = (string)$r['value'];
            }
        } catch (Throwable $e) {
        }
    }
    if (array_key_exists($key, $vals) && $vals[$key] !== '') {
        return $vals[$key];
    }
    return (string)(settings_defaults()[$key] ?? '');
}

/** Iniciales de una empresa para el recuadro de confianza cuando aún no hay isotipo (p. ej. «ISM», «C»). */
function client_initials(string $name): string
{
    $skip = ['de', 'del', 'la', 'las', 'los', 'y', 'el', 'corporation', 'dominicana', 'group', 'grupo'];
    $out = '';
    foreach (preg_split('/\s+/u', trim($name)) as $w) {
        if ($w !== '' && !in_array(mb_strtolower($w), $skip, true)) {
            $out .= mb_strtoupper(mb_substr($w, 0, 1));
        }
    }
    return mb_substr($out ?: mb_strtoupper(mb_substr($name, 0, 1)), 0, 3);
}

function phone_href(string $phone): string
{
    $d = preg_replace('/\D/', '', $phone);
    return 'tel:+' . (strlen($d) === 10 ? '1' . $d : $d);
}

/** Foto de perfil: la subida en Ajustes o la incluida en assets/img. */
function profile_photo(): ?string
{
    // Versión optimizada (recortada y redimensionada) cuando está disponible
    if (function_exists('profile_picture') && ($p = profile_picture())) {
        return $p['src'];
    }
    if (setting('photo') !== '') {
        return upload_url(setting('photo'));
    }
    return is_file(ROOT . '/assets/img/perfil.jpg') ? asset('img/perfil.jpg') : null;
}

function site_url(string $path = ''): string
{
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
    $host = preg_replace('/[^a-z0-9.:-]/i', '', $_SERVER['HTTP_HOST'] ?? 'localhost');
    return ($https ? 'https' : 'http') . '://' . $host . url($path);
}

function cfg(string $key, $default = null)
{
    $v = $GLOBALS['config'];
    foreach (explode('.', $key) as $k) {
        if (!is_array($v) || !array_key_exists($k, $v)) {
            return $default;
        }
        $v = $v[$k];
    }
    return $v;
}

/** Carpeta base (permite instalar en un subdirectorio). */
function base_path(): string
{
    static $b = null;
    if ($b === null) {
        $b = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/');
    }
    return $b;
}

function url(string $path = ''): string
{
    return base_path() . '/' . ltrim($path, '/');
}

function asset(string $path): string
{
    $file = ROOT . '/assets/' . ltrim($path, '/');
    $v = is_file($file) ? '?v=' . filemtime($file) : '';
    return url('assets/' . ltrim($path, '/')) . $v;
}

function upload_url(?string $file, int $w = 1200, int $h = 0): string
{
    if (!$file) {
        return '';
    }
    if (str_starts_with($file, 'stock:')) {
        return stock_url(substr($file, 6), $w, $h);
    }
    return url('uploads/' . rawurlencode($file));
}

/**
 * Foto de banco (Unsplash, licencia libre). La primera vez se descarga en uploads/stock
 * y desde entonces se sirve desde tu propio servidor. Si la descarga falla, usa la URL de Unsplash.
 */
function stock_url(string $id, int $w = 1200, int $h = 0): string
{
    if (!preg_match('/^[0-9]+-[0-9a-f]+$/', $id)) {
        return '';
    }
    $remote = 'https://images.unsplash.com/photo-' . $id . '?auto=format&fm=webp&q=72&fit=crop&w=' . $w . ($h ? '&h=' . $h : '');
    $name = $id . '-' . $w . ($h ? 'x' . $h : '') . '.webp';
    $dir = ROOT . '/uploads/stock';
    $path = $dir . '/' . $name;
    if (is_file($path) && filesize($path) > 1000) {
        return url('uploads/stock/' . $name);
    }
    static $tries = 0;
    if ($tries++ < 4 && (is_dir($dir) || @mkdir($dir, 0755, true))) {
        $data = false;
        if (function_exists('curl_init')) {
            $ch = curl_init($remote);
            curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_FOLLOWLOCATION => true, CURLOPT_TIMEOUT => 6, CURLOPT_CONNECTTIMEOUT => 3]);
            $data = curl_exec($ch);
            $ok = curl_getinfo($ch, CURLINFO_HTTP_CODE) === 200;
            curl_close($ch);
            $data = $ok ? $data : false;
        } elseif (ini_get('allow_url_fopen')) {
            $data = @file_get_contents($remote, false, stream_context_create(['http' => ['timeout' => 6]]));
        }
        if ($data && strlen($data) > 1000 && @file_put_contents($path . '.tmp', $data)) {
            @rename($path . '.tmp', $path);
            return url('uploads/stock/' . $name);
        }
    }
    return $remote;
}

function admin_url(string $path = ''): string
{
    return url(cfg('admin_slug') . ($path !== '' ? '/' . ltrim($path, '/') : ''));
}

function redirect(string $to): never
{
    header('Location: ' . $to, true, 303);
    exit;
}

function csrf_token(): string
{
    session_boot();
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">';
}

function csrf_check(): void
{
    $t = $_POST['_csrf'] ?? '';
    if (!is_string($t) || !hash_equals(csrf_token(), $t)) {
        http_response_code(400);
        exit('La sesión expiró. Vuelve atrás, recarga la página e inténtalo de nuevo.');
    }
}

function flash(string $type, string $msg): void
{
    session_boot();
    $_SESSION['flash'][] = ['type' => $type, 'msg' => $msg];
}

function flashes(): array
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        return [];
    }
    $f = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    // Si la sesión quedó vacía (visitante, no administrador), se cierra y se borra la cookie
    if (!$_SESSION) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', ['expires' => time() - 3600, 'path' => $p['path'], 'secure' => $p['secure'], 'httponly' => true, 'samesite' => 'Lax']);
        session_destroy();
    }
    return $f;
}

/** Clave secreta del sitio (se crea una vez y se guarda en la base de datos). */
function app_secret(): string
{
    static $s = null;
    if ($s === null) {
        $s = (string)val("SELECT value FROM settings WHERE name = 'app_secret'");
        if (strlen($s) < 32) {
            $s = bin2hex(random_bytes(32));
            q("DELETE FROM settings WHERE name = 'app_secret'");
            q('INSERT INTO settings (name, value) VALUES (?, ?)', ['app_secret', $s]);
        }
    }
    return $s;
}

/** Token firmado para formularios públicos: no necesita sesión. Válido 2 s – 24 h. */
function form_token_value(): string
{
    $ts = (string)time();
    return $ts . '.' . hash_hmac('sha256', 'contacto|' . $ts, app_secret());
}

function form_token_field(): string
{
    return '<input type="hidden" name="_ft" value="' . form_token_value() . '">';
}

function form_token_valid(?string $t = null): bool
{
    $t ??= $_POST['_ft'] ?? '';
    if (!is_string($t) || !preg_match('/^(\d{9,11})\.([a-f0-9]{64})$/', $t, $m)) {
        return false;
    }
    $age = time() - (int)$m[1];
    return $age >= 2 && $age <= 86400 && hash_equals(hash_hmac('sha256', 'contacto|' . $m[1], app_secret()), $m[2]);
}

function slugify(string $text): string
{
    $text = mb_strtolower(trim($text));
    $map = ['á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u', 'ü' => 'u', 'ñ' => 'n', 'à' => 'a', 'è' => 'e', 'ò' => 'o', 'ç' => 'c'];
    $text = strtr($text, $map);
    $text = preg_replace('/[^a-z0-9]+/', '-', $text);
    return trim((string)$text, '-') ?: 'item';
}

/** Líneas no vacías de un texto. */
function lines(?string $text): array
{
    return array_values(array_filter(array_map('trim', preg_split('/\R/', (string)$text)), 'strlen'));
}

/** Líneas "título | texto" → [[título, texto], ...] */
function pairs(?string $text): array
{
    $out = [];
    foreach (lines($text) as $l) {
        $p = array_map('trim', explode('|', $l, 2));
        $out[] = [$p[0], $p[1] ?? ''];
    }
    return $out;
}

/** Formato en línea: **negrita** y [enlace](/ruta o https://...). Todo lo demás se escapa. */
function format_inline(string $s): string
{
    $s = e($s);
    $s = preg_replace('/\*\*(.+?)\*\*/u', '<strong>$1</strong>', $s);
    return preg_replace_callback('/\[([^\]]+)\]\(((?:\/|https:\/\/)[^)\s]*)\)/u', function ($m) {
        $href = html_entity_decode($m[2], ENT_QUOTES, 'UTF-8');
        $ext = str_starts_with($href, 'https://');
        $href = $ext ? $href : url($href);
        return '<a href="' . e($href) . '"' . ($ext ? ' target="_blank" rel="noopener"' : '') . '>' . $m[1] . '</a>';
    }, (string)$s);
}

/**
 * Texto simple a HTML seguro, línea por línea.
 * "## " subtítulo, "### " sub-subtítulo, "- " lista, "1. " lista numerada, "> " cita,
 * línea en blanco separa párrafos, **negrita**, [texto del enlace](/ruta) e imágenes
 * de banco libres: ![texto alternativo](stock:ID "Pie de foto opcional").
 */
function format_text(?string $text): string
{
    $html = '';
    $para = [];
    $list = [];
    $listTag = 'ul';
    $quote = [];
    $flushPara = function () use (&$para, &$html) {
        if ($para) {
            $html .= '<p>' . implode('<br>', array_map('format_inline', $para)) . '</p>';
            $para = [];
        }
    };
    $flushList = function () use (&$list, &$html, &$listTag) {
        if ($list) {
            $html .= "<{$listTag}>" . implode('', array_map(fn($l) => '<li>' . format_inline($l) . '</li>', $list)) . "</{$listTag}>";
            $list = [];
        }
    };
    $flushQuote = function () use (&$quote, &$html) {
        if ($quote) {
            $html .= '<blockquote><p>' . implode('<br>', array_map('format_inline', $quote)) . '</p></blockquote>';
            $quote = [];
        }
    };
    $flush = function () use ($flushPara, $flushList, $flushQuote) {
        $flushPara();
        $flushList();
        $flushQuote();
    };
    foreach (preg_split('/\R/', trim((string)$text)) as $line) {
        $t = trim($line);
        if ($t === '') {
            $flush();
        } elseif (preg_match('/^!\[([^\]]*)\]\(stock:([0-9]+-[0-9a-f]+)(?:\s+"([^"]*)")?\)$/u', $t, $m)) {
            $flush();
            $html .= content_figure($m[2], $m[1], $m[3] ?? '');
        } elseif (preg_match('/^(#{2,3})\s+(.+)$/u', $t, $m)) {
            $flush();
            $tag = strlen($m[1]) === 2 ? 'h2' : 'h3';
            $html .= "<{$tag}>" . format_inline($m[2]) . "</{$tag}>";
        } elseif (preg_match('/^[-*]\s+(.+)$/u', $t, $m) || preg_match('/^\d+[.)]\s+(.+)$/u', $t, $m2)) {
            $flushPara();
            $flushQuote();
            $tag = isset($m2) && $m2 ? 'ol' : 'ul';
            if ($list && $tag !== $listTag) {
                $flushList();
            }
            $listTag = $tag;
            $list[] = ($m2 ?? null) ? $m2[1] : $m[1];
            unset($m2);
        } elseif (preg_match('/^>\s?(.*)$/u', $t, $m)) {
            $flushPara();
            $flushList();
            $quote[] = $m[1];
        } else {
            $flushList();
            $flushQuote();
            $para[] = $t;
        }
    }
    $flush();
    return $html;
}

/** Imagen de banco (Unsplash, uso libre) dentro de un artículo: WebP responsivo 16:9 con pie de foto. */
function content_figure(string $id, string $alt, string $caption = ''): string
{
    $sizes = [];
    foreach ([800, 1400] as $w) {
        $u = stock_url($id, $w, (int)round($w * 9 / 16));
        if ($u !== '') {
            $sizes[$w] = $u;
        }
    }
    if (!$sizes) {
        return '';
    }
    $srcset = implode(', ', array_map(fn($w, $u) => $u . ' ' . $w . 'w', array_keys($sizes), $sizes));
    $src = end($sizes);
    return '<figure class="rich-figure"><img src="' . e($src) . '" srcset="' . e($srcset) . '" sizes="(max-width: 900px) 100vw, 860px" alt="' . e($alt) . '" width="1400" height="788" loading="lazy" decoding="async">'
        . ($caption !== '' ? '<figcaption>' . format_inline($caption) . '</figcaption>' : '') . '</figure>';
}

function excerpt(?string $text, int $len = 150): string
{
    $t = preg_replace('/^!\[[^\]]*\]\([^)]*\)$/mu', '', (string)$text);
    $t = preg_replace('/\[([^\]]+)\]\([^)]*\)/u', '$1', $t);
    $t = trim(preg_replace('/\s+/', ' ', str_replace(['###', '##', '**', '- '], '', $t)));
    return mb_strlen($t) > $len ? mb_substr($t, 0, $len) . '…' : $t;
}

function date_es(?string $date): string
{
    if (!$date) {
        return '';
    }
    $m = ['enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'];
    $t = strtotime($date);
    return date('j', $t) . ' de ' . $m[(int)date('n', $t) - 1] . ' de ' . date('Y', $t);
}

/** Título con las últimas palabras resaltadas en degradado (HTML seguro). */
function hl(string $title, int $words = 2): string
{
    $w = preg_split('/\s+/', trim($title));
    if (count($w) <= $words) {
        return '<span class="g">' . e($title) . '</span>';
    }
    $tail = array_splice($w, -$words);
    return e(implode(' ', $w)) . ' <span class="g">' . e(implode(' ', $tail)) . '</span>';
}

/** Iconos de trazo (SVG en línea). */
function icon(string $name, int $size = 24, string $extra = ''): string
{
    $p = [
        'arrow-up-right' => '<path d="M7 17L17 7M8 7h9v9"/>',
        'arrow-right'    => '<path d="M5 12h14M13 6l6 6-6 6"/>',
        'arrow-left'     => '<path d="M19 12H5M11 6l-6 6 6 6"/>',
        'play'           => '<path d="M7 4l13 8-13 8z" fill="currentColor" stroke="none"/>',
        'mail'           => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/>',
        'phone'          => '<path d="M5 4h4l2 5-2.5 1.5a11 11 0 005 5L15 13l5 2v4a2 2 0 01-2 2A16 16 0 013 6a2 2 0 012-2"/>',
        'pin'            => '<path d="M12 21s-7-6.2-7-11a7 7 0 0114 0c0 4.8-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/>',
        'calendar'       => '<rect x="3.5" y="5" width="17" height="15.5" rx="2.5"/><path d="M3.5 10h17M8 3v4M16 3v4"/>',
        'check'          => '<circle cx="12" cy="12" r="9"/><path d="M8 12l3 3 5-6"/>',
        'spark'          => '<path d="M12 2l2.5 7.5L22 12l-7.5 2.5L12 22l-2.5-7.5L2 12l7.5-2.5z" fill="currentColor" stroke="none"/>',
        'headset'        => '<path d="M4 14v-2a8 8 0 0116 0v2"/><rect x="3" y="14" width="4" height="6" rx="1.5"/><rect x="17" y="14" width="4" height="6" rx="1.5"/>',
        'menu'           => '<path d="M4 7h16M4 12h16M4 17h16"/>',
        'close'          => '<path d="M6 6l12 12M18 6L6 18"/>',
        'up'             => '<path d="M12 19V5M5 12l7-7 7 7"/>',
        'school'         => '<path d="M2 9l10-5 10 5-10 5zM6 11v5c3 2 9 2 12 0v-5"/>',
        'briefcase'      => '<path d="M4 7h16v12H4zM9 7V5h6v2"/>',
        'image'          => '<rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="9" cy="10" r="2"/><path d="M21 17l-5-5-9 8"/>',
        'user'           => '<circle cx="12" cy="8" r="4"/><path d="M4 21c0-4.4 3.6-7 8-7s8 2.6 8 7"/>',
        'phone-app'      => '<path d="M8 2h8a2 2 0 012 2v16a2 2 0 01-2 2H8a2 2 0 01-2-2V4a2 2 0 012-2zM11 18h2"/>',
        'grid'           => '<path d="M3 3h7v7H3zM14 3h7v7h-7zM3 14h7v7H3zM14 14h7v7h-7z"/>',
        'diamond'        => '<path d="M6 3h12l4 6-10 12L2 9zM2 9h20M12 21L8 9l4-6 4 6z"/>',
        'pulse'          => '<path d="M3 12h4l3-8 4 16 3-8h4"/>',
        'code'           => '<path d="M8 6l-6 6 6 6M16 6l6 6-6 6M14 4l-4 16"/>',
        'video'          => '<rect x="2" y="6" width="14" height="12" rx="2"/><path d="M16 10l6-3v10l-6-3z"/>',
        'cart'           => '<circle cx="9" cy="20" r="1.5"/><circle cx="18" cy="20" r="1.5"/><path d="M3 4h2l2.5 11h11L21 8H7"/>',
        'layers'         => '<path d="M12 3l9 5-9 5-9-5zM3 13l9 5 9-5"/>',
        'users'          => '<circle cx="9" cy="8" r="3.5"/><path d="M2 20c0-3.5 3-6 7-6s7 2.5 7 6M16 4.5a3.5 3.5 0 010 7M18 14c2.5.6 4 2.7 4 6"/>',
        'server'         => '<rect x="3" y="4" width="18" height="7" rx="1.5"/><rect x="3" y="13" width="18" height="7" rx="1.5"/><path d="M7 7.5h.01M7 16.5h.01M11 7.5h6M11 16.5h6"/>',
        'database'       => '<ellipse cx="12" cy="5.5" rx="8" ry="3"/><path d="M4 5.5v13c0 1.7 3.6 3 8 3s8-1.3 8-3v-13M4 12c0 1.7 3.6 3 8 3s8-1.3 8-3"/>',
        'whatsapp'       => '<path d="M4 20l1.3-3.9A8 8 0 1112 20a8 8 0 01-4.1-1.1z"/><path d="M9 8.5c0 3.5 3 6.5 6.5 6.5l1-1.6-2-1-1 1a4 4 0 01-2.4-2.4l1-1-1-2z"/>',
        'logo'           => '<circle cx="8" cy="8" r="3"/><circle cx="16" cy="16" r="3"/><path d="M16 5v6M13 8h6M8 13v6M5 16h6"/>',
        'instagram'      => '<rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/>',
        'tiktok'         => '<path d="M14 3v11.5a3.5 3.5 0 11-3.5-3.5M14 3c.4 2.6 2.2 4.4 5 4.6"/>',
        'facebook'       => '<path d="M15 3h-3a4 4 0 00-4 4v3H5v4h3v7h4v-7h3l1-4h-4V7a1 1 0 011-1h3z"/>',
        'linkedin'       => '<path d="M4 9h4v11H4zM6 4a2 2 0 110 4 2 2 0 010-4zM10 9h4v2c.6-1.2 2-2 3.5-2 2.5 0 3.5 1.6 3.5 4.5V20h-4v-6c0-1.4-.5-2-1.6-2-1.2 0-1.4 1-1.4 2v6h-4z"/>',
        'github'         => '<path d="M9 19c-4 1.3-4-2-6-2.5M15 22v-3.5a3 3 0 00-.9-2.4c3-.3 6-1.5 6-6.6a5 5 0 00-1.4-3.6 4.7 4.7 0 00-.1-3.5s-1.1-.3-3.6 1.4a12.4 12.4 0 00-6.5 0C6 2.1 4.9 2.4 4.9 2.4a4.7 4.7 0 00-.1 3.5A5 5 0 003.4 9.5c0 5.1 3 6.3 6 6.6a3 3 0 00-.9 2.4V22"/>',
    ];
    $path = $p[$name] ?? $p['spark'];
    // pathLength permite animar el trazo (dibujarse) en cualquier forma
    $path = preg_replace('/<(path|rect|circle|ellipse)\b/', '<$1 pathLength="100"', $path);
    return '<svg class="ic ' . e($extra) . '" width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $path . '</svg>';
}

/** Figura animada (Hairline) que representa cada servicio según su icono. */
function hairline_for(string $icon): string
{
    return [
        'code' => 'exploded', 'phone-app' => 'phone', 'layers' => 'hub', 'users' => 'hub',
        'cart' => 'basket', 'server' => 'cabinet', 'pulse' => 'plot', 'database' => 'terminal', 'grid' => 'laptop',
    ][$icon] ?? 'laptop';
}

/** Iconos disponibles para servicios (para el selector del panel). */
function service_icons(): array
{
    return ['code' => 'Código', 'phone-app' => 'App móvil', 'users' => 'Clientes (CRM)', 'layers' => 'Módulos (ERP)', 'cart' => 'Tienda', 'server' => 'Servidor', 'database' => 'Base de datos', 'grid' => 'Cuadrícula', 'pulse' => 'Métricas'];
}

/** URL absoluta de una imagen (subida o de banco) para Open Graph y datos estructurados. */
function upload_abs(?string $file, int $w = 1200, int $h = 630): string
{
    $u = upload_url($file, $w, $h);
    return str_starts_with($u, 'http') ? $u : site_url(ltrim(substr($u, strlen(base_path())), '/'));
}

/** Descripciones (texto alternativo) de las fotos de banco usadas en el sitio. */
function stock_alt(?string $file): ?string
{
    static $alts = [
        '1498050108023-c5249f4df085' => 'Portátil con código en pantalla sobre un escritorio de trabajo',
        '1512941937669-90a1b58e7e9c' => 'Pantalla de un teléfono inteligente con iconos de aplicaciones',
        '1551650975-87deedd944c3' => 'Mano sosteniendo un teléfono con una aplicación móvil abierta',
        '1551288049-bebda4e38f71' => 'Monitor con un tablero de analítica, gráficos e indicadores',
        '1460925895917-afdab827c52f' => 'Portátil mostrando gráficos de ventas y reportes de gestión',
        '1454165804606-c3d57bc86b40' => 'Personas revisando documentos y planificando junto a un portátil',
        '1517245386807-bb43f82c33c4' => 'Reunión de trabajo con portátiles sobre la mesa',
        '1563013544-824ae1b704d3' => 'Persona pagando en línea con tarjeta de crédito desde un portátil',
        '1558494949-ef010cbdcc31' => 'Racks de servidores con cableado de red en un centro de datos',
        '1580106815433-a5b1d1d53d85' => 'Pasillo de un centro de datos con servidores iluminados',
        '1555066931-4365d14bab8c' => 'Código de programación en un editor sobre fondo oscuro',
        '1522071820081-009f0129c71c' => 'Equipo de trabajo colaborando con portátiles en una oficina',
        '1550439062-609e1531270e' => 'Programador frente a tres monitores con código',
        '1461749280684-dccba630e2f6' => 'Monitor con código fuente de una aplicación web',
        '1515879218367-8466d910aaa4' => 'Pantalla con líneas de código de un proyecto de software',
        '1587620962725-abab7fe55159' => 'Portátil abierto con un editor de código en pantalla',
        '1576091160550-2173dba999ef' => 'Estetoscopio junto a un portátil sobre un escritorio',
        '1607706189992-eae578626c86' => 'Código HTML y CSS en un editor de desarrollo',
        '1504639725590-34d0984388bd' => 'Gafas frente a monitores con código de programación',
        '1556742049-0cfed4f6a45d' => 'Pago con tarjeta en una terminal de punto de venta',
        '1531297484001-80022131f5a1' => 'Portátil iluminado sobre una superficie oscura',
    ];
    if (!$file || !str_starts_with($file, 'stock:')) {
        return null;
    }
    return $alts[substr($file, 6)] ?? null;
}

/** Imagen subida, foto de banco o recuadro de relleno. */
function picture(?string $file, string $alt, string $class = '', string $placeholder = 'Imagen', int $w = 1200, int $h = 800, bool $lazy = true): string
{
    if ($file) {
        $alt = stock_alt($file) ?? (trim($alt) !== '' ? $alt : 'Imagen');
        return '<img class="' . e($class) . '" src="' . e(upload_url($file, $w, $h)) . '" alt="' . e($alt) . '" width="' . $w . '" height="' . $h . '"' . ($lazy ? ' loading="lazy" decoding="async"' : ' fetchpriority="high"') . '>';
    }
    return '<div class="ph ' . e($class) . '" role="img" aria-label="' . e($alt) . '">' . icon('image', 40) . '<span>' . e($placeholder) . '</span></div>';
}

function view(string $name, array $data = []): string
{
    extract($data, EXTR_SKIP);
    ob_start();
    require APP . '/views/' . $name . '.php';
    return (string)ob_get_clean();
}

/** Renderiza una página pública dentro del layout. */
function page(string $name, array $data = [], int $status = 200): never
{
    http_response_code($status);
    $data['content'] = view($name, $data);
    echo view('layout/site', $data);
    exit;
}

function not_found(): never
{
    page('404', ['title' => 'Página no encontrada | ' . setting('name'), 'noindex' => true], 404);
}

function client_ip(): string
{
    return substr((string)($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0'), 0, 45);
}

/** Servicios activos (menú y pie). */
/** Ancho y alto reales de un archivo de uploads/ (PNG/JPG/WebP o SVG), o null. */
function upload_dims(string $file): ?array
{
    static $memo = [];
    $path = ROOT . '/uploads/' . basename($file);
    if (isset($memo[$path])) {
        return $memo[$path];
    }
    $dims = null;
    if (is_file($path)) {
        if (str_ends_with(strtolower($path), '.svg')) {
            $head = (string)file_get_contents($path, false, null, 0, 4096);
            if (preg_match('/viewBox="\s*[-\d.]+[\s,]+[-\d.]+[\s,]+([\d.]+)[\s,]+([\d.]+)/', $head, $m)) {
                $dims = [(float)$m[1], (float)$m[2]];
            }
        } elseif ($s = @getimagesize($path)) {
            $dims = [$s[0], $s[1]];
        }
    }
    return $memo[$path] = ($dims && $dims[0] > 0 && $dims[1] > 0) ? $dims : null;
}

/** Atributos width/height para mostrar una imagen a cierta altura (evita saltos de diseño, CLS). */
function dims_attr(string $file, int $height): string
{
    $d = upload_dims($file);
    $w = $d ? (int)round($d[0] * $height / $d[1]) : $height * 3;
    return 'width="' . $w . '" height="' . $height . '"';
}

function all_services(): array
{
    static $s = null;
    if ($s === null) {
        try {
            $s = rows('SELECT id, title, slug, icon, short FROM services WHERE active = 1 ORDER BY sort, id');
        } catch (Throwable $e) {
            $s = [];
        }
    }
    return $s;
}
