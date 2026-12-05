<?php
declare(strict_types=1);

const UPLOAD_MAX_BYTES = 5 * 1024 * 1024;
const UPLOAD_TYPES = [
    'image/jpeg'    => 'jpg',
    'image/png'     => 'png',
    'image/webp'    => 'webp',
    'image/gif'     => 'gif',
    'image/svg+xml' => 'svg',
];

/**
 * Guarda una imagen subida en /uploads y devuelve el nombre de archivo.
 * null si no se subió nada. Lanza RuntimeException con un mensaje claro si falla.
 */
function save_upload(string $field): ?string
{
    $f = $_FILES[$field] ?? null;
    if (!$f || ($f['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($f['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException('No se pudo subir la imagen (código ' . (int)$f['error'] . '). Puede que sea demasiado grande.');
    }
    if ($f['size'] > UPLOAD_MAX_BYTES) {
        throw new RuntimeException('La imagen pesa más de 5 MB.');
    }
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
    if ($mime === 'text/xml' || $mime === 'text/plain') {
        // algunos servidores detectan los SVG como XML
        $head = (string)file_get_contents($f['tmp_name'], false, null, 0, 2048);
        if (stripos($head, '<svg') !== false) {
            $mime = 'image/svg+xml';
        }
    }
    if (!isset(UPLOAD_TYPES[$mime])) {
        throw new RuntimeException('Formato no permitido. Usa JPG, PNG, WEBP, GIF o SVG.');
    }
    if ($mime === 'image/svg+xml') {
        $svg = (string)file_get_contents($f['tmp_name']);
        if (preg_match('/<script|on\w+\s*=|javascript:|<foreignObject/i', $svg)) {
            throw new RuntimeException('El SVG contiene código no permitido. Expórtalo de nuevo como SVG simple o usa PNG.');
        }
    } elseif (@getimagesize($f['tmp_name']) === false) {
        throw new RuntimeException('El archivo no es una imagen válida.');
    }
    $name = date('Ymd') . '-' . bin2hex(random_bytes(8)) . '.' . UPLOAD_TYPES[$mime];
    $dest = ROOT . '/uploads/' . $name;
    if (!move_uploaded_file($f['tmp_name'], $dest)) {
        throw new RuntimeException('No se pudo guardar la imagen. Revisa que la carpeta uploads tenga permisos de escritura (755).');
    }
    @chmod($dest, 0644);
    return $name;
}

function delete_upload(?string $file): void
{
    if ($file && preg_match('/^[A-Za-z0-9._-]+$/', $file)) {
        $p = ROOT . '/uploads/' . $file;
        if (is_file($p)) {
            @unlink($p);
        }
    }
}
