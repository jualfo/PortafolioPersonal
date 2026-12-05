<?php
/**
 * Logos e isotipos oficiales de los clientes.
 *
 * Se descargan una sola vez desde las webs oficiales de cada empresa (o se copian
 * desde assets/img/clients cuando el archivo vectorial viene en el repositorio)
 * y se guardan en uploads/. Solo se rellenan los clientes que aún no tienen logo,
 * así que lo que subas desde el panel nunca se sobrescribe.
 */

const CLIENT_LOGOS_VERSION = 1;

function client_logo_sources(): array
{
    return [
        'Industrias San Miguel del Caribe' => [
            'logo' => ['file' => 'client-ism.svg', 'url' => 'https://group-ism.com/wp-content/uploads/2025/07/ism-42.svg', 'svg_viewbox' => '0 0 392 237.3'],
            'isotype' => ['file' => 'client-ism-isotipo.png', 'url' => 'https://group-ism.com/wp-content/uploads/2023/05/favicon.png', 'trim' => true],
        ],
        'CEDIMAT' => [
            // Vector oficial (web de CEDIMAT); si no responde, el PNG oficial de cedimat.com
            'logo' => [
                ['file' => 'client-cedimat.svg', 'url' => 'https://beta.cedimat.com/wp-content/uploads/2026/07/LOGO-CEDIMAT-Editable-1.svg', 'svg_viewbox' => '95 120 1780 489'],
                ['file' => 'client-cedimat.png', 'url' => 'https://cedimat.com/wp-content/uploads/2023/04/LOGO-CEDIMAT-CON-PLAZA_editable-011.png', 'trim' => true],
            ],
            'isotype' => [
                ['file' => 'client-cedimat-isotipo.svg', 'url' => 'https://beta.cedimat.com/wp-content/uploads/2026/07/LOGO-CEDIMAT-Editable-1.svg', 'svg_viewbox' => '95 120 640 489'],
                ['file' => 'client-cedimat-isotipo.png', 'url' => 'https://cedimat.com/wp-content/uploads/2023/04/LOGO-CEDIMAT-CON-PLAZA_editable-011.png', 'crop_x' => [80, 310], 'trim' => true],
            ],
        ],
        'Gander Corporation' => [
            'logo' => ['file' => 'client-gander.svg', 'asset' => 'img/clients/gander.svg'],
            'isotype' => ['file' => 'client-gander-isotipo.svg', 'asset' => 'img/clients/gander-isotipo.svg'],
        ],
        'Kola Real' => [
            'logo' => ['file' => 'client-kola-real.png', 'url' => 'https://group-ism.com/wp-content/uploads/2023/05/kr-logo.jpg', 'white_to_alpha' => true, 'trim' => true],
            'isotype' => ['file' => 'client-kola-real.png', 'same' => true],
        ],
        'Orange Dominicana' => [
            'logo' => ['file' => 'client-orange.svg', 'asset' => 'img/clients/orange.svg'],
            'isotype' => ['file' => 'client-orange-isotipo.svg', 'asset' => 'img/clients/orange-isotipo.svg'],
        ],
    ];
}

/** Se llama en cada carga; solo trabaja hasta completar la instalación (reintenta cada 15 min si algo falla). */
function ensure_client_logos(): void
{
    if ((int)val("SELECT value FROM settings WHERE name = 'client_logos'") >= CLIENT_LOGOS_VERSION) {
        return;
    }
    // Los archivos que ya estén en uploads/ se asignan siempre; las descargas se reintentan cada 15 min
    $last = (int)val("SELECT value FROM settings WHERE name = 'client_logos_try2'");
    $canDownload = !$last || time() - $last >= 900;
    if ($canDownload) {
        q("DELETE FROM settings WHERE name = 'client_logos_try2'");
        q('INSERT INTO settings (name, value) VALUES (?, ?)', ['client_logos_try2', (string)time()]);
    }

    $dir = ROOT . '/uploads';
    if (!is_dir($dir) && !@mkdir($dir, 0755, true)) {
        return;
    }
    $complete = true;
    foreach (client_logo_sources() as $name => $kinds) {
        $client = row('SELECT id, logo, isotype FROM clients WHERE name = ?', [$name]);
        if (!$client) {
            continue;
        }
        foreach (['logo', 'isotype'] as $col) {
            if (!empty($client[$col])) {
                continue;
            }
            // Cada logo puede tener varias fuentes: se usa la primera que funcione
            $options = isset($kinds[$col]['file']) ? [$kinds[$col]] : $kinds[$col];
            $path = null;
            foreach ($options as $src) {
                $try = $dir . '/' . $src['file'];
                if (is_file($try)) {
                    $path = $try;
                    break;
                }
                if (empty($src['same']) && $canDownload) {
                    $data = client_logo_build($src);
                    if ($data !== null && @file_put_contents($try, $data)) {
                        $path = $try;
                        break;
                    }
                }
            }
            if ($path) {
                q("UPDATE clients SET $col = ? WHERE id = ?", [basename($path), $client['id']]);
            } else {
                $complete = false;
            }
        }
    }
    if ($complete) {
        q("DELETE FROM settings WHERE name IN ('client_logos', 'client_logos_try2')");
        q('INSERT INTO settings (name, value) VALUES (?, ?)', ['client_logos', (string)CLIENT_LOGOS_VERSION]);
    }
}

function client_logo_build(array $src): ?string
{
    if (!empty($src['asset'])) {
        $data = @file_get_contents(ROOT . '/assets/' . $src['asset']);
        return $data ?: null;
    }
    $data = client_logo_download($src['url']);
    if ($data === null) {
        return null;
    }
    if (str_ends_with($src['file'], '.svg')) {
        if (!str_contains($data, '<svg') || preg_match('/<script|<foreignObject|\son\w+\s*=|javascript:/i', $data)) {
            return null;
        }
        if (!empty($src['svg_viewbox'])) {
            // Recorta el lienzo para quedarse solo con el logotipo
            [, , $w, $h] = explode(' ', $src['svg_viewbox']);
            $data = preg_replace('/\bviewBox="[^"]*"/', 'viewBox="' . $src['svg_viewbox'] . '"', $data, 1);
            $data = preg_replace('/(<svg\b[^>]*?)\swidth="[^"]*"/', '$1 width="' . $w . 'px"', $data, 1);
            $data = preg_replace('/(<svg\b[^>]*?)\sheight="[^"]*"/', '$1 height="' . $h . 'px"', $data, 1);
            $data = preg_replace('/enable-background:new [^;"]*;?/', '', $data);
        }
        return $data;
    }
    if (!function_exists('imagecreatefromstring')) {
        // Sin GD se guarda el archivo original (solo si ya es PNG)
        return str_starts_with($data, "\x89PNG") ? $data : null;
    }
    $im = @imagecreatefromstring($data);
    if (!$im) {
        return null;
    }
    $im = client_logo_truecolor($im);
    if (!empty($src['white_to_alpha'])) {
        client_logo_white_to_alpha($im);
    }
    if (!empty($src['crop_x'])) {
        [$x0, $x1] = $src['crop_x'];
        $cut = imagecrop($im, ['x' => $x0, 'y' => 0, 'width' => min($x1, imagesx($im)) - $x0, 'height' => imagesy($im)]);
        if ($cut) {
            $im = client_logo_truecolor($cut);
        }
    }
    if (!empty($src['trim'])) {
        $im = client_logo_trim($im);
    }
    ob_start();
    imagepng($im, null, 9);
    return ob_get_clean() ?: null;
}

function client_logo_download(string $url): ?string
{
    $data = false;
    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true, CURLOPT_FOLLOWLOCATION => true, CURLOPT_MAXREDIRS => 3,
            CURLOPT_TIMEOUT => 10, CURLOPT_CONNECTTIMEOUT => 4,
            CURLOPT_USERAGENT => 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0 Safari/537.36',
            CURLOPT_HTTPHEADER => ['Accept: image/avif,image/webp,image/svg+xml,image/*,*/*;q=0.8', 'Accept-Language: es-DO,es;q=0.9'],
            CURLOPT_ENCODING => '',
        ]);
        $data = curl_exec($ch);
        $ok = curl_getinfo($ch, CURLINFO_HTTP_CODE) === 200;
        curl_close($ch);
        $data = $ok ? $data : false;
    } elseif (ini_get('allow_url_fopen')) {
        $data = @file_get_contents($url, false, stream_context_create(['http' => ['timeout' => 10, 'user_agent' => 'Mozilla/5.0']]));
    }
    return ($data && strlen($data) > 200 && strlen($data) < 5_000_000) ? $data : null;
}

function client_logo_truecolor(GdImage $im): GdImage
{
    $w = imagesx($im);
    $h = imagesy($im);
    $out = imagecreatetruecolor($w, $h);
    imagealphablending($out, false);
    imagesavealpha($out, true);
    imagefill($out, 0, 0, imagecolorallocatealpha($out, 0, 0, 0, 127));
    imagecopy($out, $im, 0, 0, 0, 0, $w, $h);
    return $out;
}

/** Convierte el fondo blanco de un JPG en transparencia suave (sin halo). */
function client_logo_white_to_alpha(GdImage $im): void
{
    imagealphablending($im, false);
    imagesavealpha($im, true);
    $w = imagesx($im);
    $h = imagesy($im);
    for ($y = 0; $y < $h; $y++) {
        for ($x = 0; $x < $w; $x++) {
            $c = imagecolorat($im, $x, $y);
            $r = ($c >> 16) & 255;
            $g = ($c >> 8) & 255;
            $b = $c & 255;
            $min = min($r, $g, $b);
            if ($min < 200) {
                continue;
            }
            // Cuanto más blanco, más transparente; se des-multiplica el color para conservar el tono
            $a = (255 - $min) / 55;
            if ($a <= 0.02) {
                imagesetpixel($im, $x, $y, imagecolorallocatealpha($im, 255, 255, 255, 127));
                continue;
            }
            $un = fn($v) => (int)max(0, min(255, round(($v - 255 * (1 - $a)) / $a)));
            imagesetpixel($im, $x, $y, imagecolorallocatealpha($im, $un($r), $un($g), $un($b), (int)round(127 * (1 - $a))));
        }
    }
}

/** Recorta los márgenes transparentes. */
function client_logo_trim(GdImage $im): GdImage
{
    $w = imagesx($im);
    $h = imagesy($im);
    $x0 = $w;
    $y0 = $h;
    $x1 = -1;
    $y1 = -1;
    for ($y = 0; $y < $h; $y++) {
        for ($x = 0; $x < $w; $x++) {
            if ((imagecolorat($im, $x, $y) >> 24 & 127) < 112) {
                if ($x < $x0) $x0 = $x;
                if ($x > $x1) $x1 = $x;
                if ($y < $y0) $y0 = $y;
                if ($y > $y1) $y1 = $y;
            }
        }
    }
    if ($x1 < 0) {
        return $im;
    }
    $pad = 2;
    $x0 = max(0, $x0 - $pad);
    $y0 = max(0, $y0 - $pad);
    $x1 = min($w - 1, $x1 + $pad);
    $y1 = min($h - 1, $y1 + $pad);
    $cut = imagecrop($im, ['x' => $x0, 'y' => $y0, 'width' => $x1 - $x0 + 1, 'height' => $y1 - $y0 + 1]);
    return $cut ? client_logo_truecolor($cut) : $im;
}
