<?php
/**
 * Artículos programados del blog.
 *
 * Los artículos nuevos se escriben como archivos Markdown en content/posts/ del repositorio
 * de GitHub (jualfo/PortafolioPersonal). La web los busca cada 10 minutos en GitHub (en el último
 * commit de main) y en la
 * carpeta local content/posts/, y crea en la base de datos los que aún no existen (por slug)
 * cuya fecha de publicación ya llegó. Un artículo que borres o edites en el panel no se vuelve
 * a importar: solo se crean los slugs que nunca se han importado.
 *
 * Formato del archivo (front matter + cuerpo en el formato de format_text()):
 *   ---
 *   title: Título (máx. 60 caracteres)
 *   slug: titulo-del-articulo
 *   excerpt: Descripción de 140–160 caracteres
 *   image: 1461749280684-dccba630e2f6        (id de Unsplash)
 *   date: 2026-12-23
 *   ---
 *   Cuerpo…
 */

const POSTS_REPO = 'jualfo/PortafolioPersonal';

/** Base de los archivos en GitHub, fijada al último commit de main (evita la caché de 5 min de raw). */
function posts_raw_base(): string
{
    $sha = trim((string)posts_http('https://api.github.com/repos/' . POSTS_REPO . '/commits/main', ['Accept: application/vnd.github.sha']));
    $ref = preg_match('/^[0-9a-f]{40}$/', $sha) ? $sha : 'main';
    return 'https://raw.githubusercontent.com/' . POSTS_REPO . '/' . $ref . '/content/posts/';
}

function ensure_scheduled_posts(): void
{
    $last = (int)val("SELECT value FROM settings WHERE name = 'posts_sync_at'");
    if ($last && time() - $last < 600) {
        return;
    }
    q("DELETE FROM settings WHERE name = 'posts_sync_at'");
    q('INSERT INTO settings (name, value) VALUES (?, ?)', ['posts_sync_at', (string)time()]);

    $imported = json_decode((string)val("SELECT value FROM settings WHERE name = 'posts_imported'"), true) ?: [];
    $files = [];
    // 1) Carpeta local (llega con cada despliegue)
    foreach (glob(ROOT . '/content/posts/*.md') ?: [] as $f) {
        $files[basename($f)] = fn() => (string)file_get_contents($f);
    }
    // 2) GitHub (llega sin desplegar): índice de archivos
    $base = posts_raw_base();
    $index = posts_http($base . 'index.json');
    foreach ((json_decode((string)$index, true) ?: []) as $name) {
        if (is_string($name) && preg_match('/^[a-z0-9-]+\.md$/', $name) && !isset($files[$name])) {
            $files[$name] = fn() => (string)posts_http($base . $name);
        }
    }
    ksort($files);
    $changed = false;
    foreach ($files as $name => $read) {
        if (in_array($name, $imported, true)) {
            continue;
        }
        $post = parse_post_file($read());
        if (!$post) {
            continue;
        }
        if ($post['date'] > date('Y-m-d')) {
            continue; // aún no toca
        }
        if (!val('SELECT COUNT(*) FROM posts WHERE slug = ?', [$post['slug']])) {
            q('INSERT INTO posts (title, slug, image, excerpt, body, published_at, active, created_at) VALUES (?,?,?,?,?,?,1,?)', [
                $post['title'], $post['slug'], $post['image'] ? 'stock:' . $post['image'] : null,
                $post['excerpt'], $post['body'], $post['date'], date('Y-m-d H:i:s'),
            ]);
            if ($post['image']) {
                stock_url($post['image'], 1400, 788); // descarga la portada ya
            }
        }
        $imported[] = $name;
        $changed = true;
    }
    if ($changed) {
        q("DELETE FROM settings WHERE name = 'posts_imported'");
        q('INSERT INTO settings (name, value) VALUES (?, ?)', ['posts_imported', json_encode(array_values($imported))]);
    }
}

function parse_post_file(string $raw): ?array
{
    if (!preg_match('/^---\R(.*?)\R---\R(.*)$/s', ltrim($raw, "\xEF\xBB\xBF"), $m)) {
        return null;
    }
    $meta = [];
    foreach (preg_split('/\R/', $m[1]) as $line) {
        if (preg_match('/^([a-z_]+):\s*(.*)$/', trim($line), $kv)) {
            $meta[$kv[1]] = trim($kv[2], " \t\"'");
        }
    }
    $slug = slugify($meta['slug'] ?? ($meta['title'] ?? ''));
    $date = preg_match('/^\d{4}-\d{2}-\d{2}$/', $meta['date'] ?? '') ? $meta['date'] : '';
    $body = trim($m[2]);
    if (($meta['title'] ?? '') === '' || $slug === '' || $date === '' || mb_strlen($body) < 400) {
        return null;
    }
    $image = preg_replace('/^stock:/', '', $meta['image'] ?? '');
    return [
        'title' => mb_substr($meta['title'], 0, 200),
        'slug' => mb_substr($slug, 0, 220),
        'excerpt' => mb_substr($meta['excerpt'] ?? excerpt($body, 155), 0, 300),
        'image' => preg_match('/^[0-9]+-[0-9a-f]+$/', $image) ? $image : null,
        'date' => $date,
        'body' => $body,
    ];
}

function posts_http(string $url, array $headers = []): ?string
{
    if (!function_exists('curl_init')) {
        return null;
    }
    $ch = curl_init($url);
    curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_FOLLOWLOCATION => true, CURLOPT_TIMEOUT => 8, CURLOPT_CONNECTTIMEOUT => 3, CURLOPT_USERAGENT => 'juliojimenezdev.com', CURLOPT_HTTPHEADER => $headers]);
    $data = curl_exec($ch);
    $ok = curl_getinfo($ch, CURLINFO_HTTP_CODE) === 200;
    curl_close($ch);
    return $ok && is_string($data) ? $data : null;
}
