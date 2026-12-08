<?php
/**
 * Foto de perfil optimizada.
 *
 * Toma la foto original (la subida en Ajustes o assets/img/logo/julio-jimenez.png),
 * recorta los márgenes transparentes y genera una sola vez versiones WebP en varios
 * anchos más una de respaldo. Se guardan en uploads/ y se reutilizan mientras la
 * foto original no cambie.
 */

const PHOTO_WIDTHS = [400, 640, 900];

/** Ruta absoluta en disco de la foto original, o null. */
function photo_source_path(): ?string
{
    $up = setting('photo');
    if ($up !== '' && !str_starts_with($up, 'stock:') && is_file(ROOT . '/uploads/' . basename($up))) {
        return ROOT . '/uploads/' . basename($up);
    }
    foreach (['assets/img/logo/julio-jimenez.png', 'assets/img/julio-jimenez.png', 'assets/img/perfil.jpg'] as $f) {
        if (is_file(ROOT . '/' . $f)) {
            return ROOT . '/' . $f;
        }
    }
    return null;
}

/**
 * Devuelve la foto lista para usar:
 * ['src' => respaldo, 'webp' => [ancho => url], 'w' => ancho, 'h' => alto, 'cutout' => bool]
 */
function profile_picture(): ?array
{
    static $memo = false;
    if ($memo !== false) {
        return $memo;
    }
    $memo = null;
    $src = photo_source_path();
    if (!$src) {
        return null;
    }
    $key = substr(md5($src . '|' . filemtime($src) . '|' . filesize($src) . '|v2'), 0, 10);
    $dir = ROOT . '/uploads';
    $meta = $dir . "/photo-$key.json";

    if (is_file($meta)) {
        $memo = json_decode((string)file_get_contents($meta), true) ?: null;
        if ($memo) {
            return $memo;
        }
    }
    $built = photo_build($src, $key, $dir);
    if ($built) {
        @file_put_contents($meta, json_encode($built));
        // Borra las versiones de fotos anteriores
        foreach (glob($dir . '/photo-*') ?: [] as $old) {
            if (!str_contains($old, $key)) {
                @unlink($old);
            }
        }
        return $memo = $built;
    }
    // Sin GD: se usa la foto tal cual
    [$w, $h] = @getimagesize($src) ?: [800, 1000];
    $rel = substr($src, strlen(ROOT) + 1);
    $url = str_starts_with($rel, 'assets/') ? asset(substr($rel, 7)) : url($rel);
    return $memo = ['src' => $url, 'webp' => [], 'w' => $w, 'h' => $h, 'cutout' => str_ends_with(strtolower($src), '.png')];
}

function photo_build(string $src, string $key, string $dir): ?array
{
    if (!function_exists('imagecreatefromstring') || !is_dir($dir) || !is_writable($dir)) {
        return null;
    }
    $im = @imagecreatefromstring((string)file_get_contents($src));
    if (!$im) {
        return null;
    }
    $im = client_logo_truecolor($im);
    $cutout = photo_has_alpha($im);
    if ($cutout) {
        $im = client_logo_trim($im);
    }
    $sw = imagesx($im);
    $sh = imagesy($im);
    $out = ['src' => '', 'webp' => [], 'w' => 0, 'h' => 0, 'cutout' => $cutout];
    $webp = function_exists('imagewebp');

    foreach (PHOTO_WIDTHS as $w) {
        $w = min($w, $sw);
        $h = (int)round($sh * $w / $sw);
        $r = imagecreatetruecolor($w, $h);
        imagealphablending($r, false);
        imagesavealpha($r, true);
        imagefill($r, 0, 0, imagecolorallocatealpha($r, 0, 0, 0, 127));
        imagecopyresampled($r, $im, 0, 0, 0, 0, $w, $h, $sw, $sh);
        if ($webp && imagewebp($r, "$dir/photo-$key-$w.webp", 80)) {
            $out['webp'][$w] = url("uploads/photo-$key-$w.webp");
        }
        // Respaldo para navegadores sin WebP: el ancho intermedio
        if ($w === min(640, $sw) || ($out['src'] === '' && $w === $sw)) {
            $ext = $cutout ? 'png' : 'jpg';
            $file = "$dir/photo-$key-$w.$ext";
            $ok = $cutout ? imagepng($r, $file, 9) : imagejpeg($r, $file, 82);
            if ($ok) {
                $out['src'] = url("uploads/photo-$key-$w.$ext");
                $out['w'] = $w;
                $out['h'] = $h;
            }
        }
        if ($w === $sw) {
            break;
        }
    }
    return $out['src'] !== '' ? $out : null;
}

function photo_has_alpha(GdImage $im): bool
{
    $w = imagesx($im);
    $h = imagesy($im);
    foreach ([[1, 1], [$w - 2, 1], [1, (int)($h / 2)], [$w - 2, (int)($h / 2)]] as [$x, $y]) {
        if ((imagecolorat($im, $x, $y) >> 24 & 127) > 100) {
            return true;
        }
    }
    return false;
}

/** srcset WebP listo para atributos. */
function photo_srcset(array $p): string
{
    $parts = [];
    foreach ($p['webp'] as $w => $u) {
        $parts[] = $u . ' ' . $w . 'w';
    }
    return implode(', ', $parts);
}
