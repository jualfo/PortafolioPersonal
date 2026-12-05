<?php
declare(strict_types=1);

function page_title(string $t): string
{
    return $t . ' | ' . setting('name');
}

function crumbs_ld(array $items): array
{
    $list = [['@type' => 'ListItem', 'position' => 1, 'name' => 'Inicio', 'item' => site_url('/')]];
    foreach ($items as $i => [$name, $path]) {
        $list[] = ['@type' => 'ListItem', 'position' => $i + 2, 'name' => $name, 'item' => site_url($path)];
    }
    return ['@type' => 'BreadcrumbList', 'itemListElement' => $list];
}

function person_ld(): array
{
    $same = array_values(array_filter([setting('linkedin'), setting('github'), setting('instagram'), setting('facebook')]));
    $p = [
        '@type'       => 'Person',
        '@id'         => site_url('/') . '#persona',
        'name'        => setting('full_name'),
        'alternateName' => setting('name'),
        'jobTitle'    => setting('role'),
        'description' => setting('about'),
        'url'         => site_url('/'),
        'email'       => 'mailto:' . setting('email'),
        'telephone'   => '+' . preg_replace('/\D/', '', phone_href(setting('phone'))),
        'address'     => ['@type' => 'PostalAddress', 'addressLocality' => 'Santo Domingo', 'addressCountry' => 'DO'],
        'knowsAbout'  => ['Desarrollo web', 'PHP', 'JavaScript', 'React', 'Flutter', 'WordPress', 'MySQL', 'MariaDB', 'APIs REST', 'cPanel/WHM', 'DNS', 'SSL', 'CRM', 'ERP', 'E-commerce', 'SEO'],
        'alumniOf'    => [['@type' => 'CollegeOrUniversity', 'name' => 'INTEC'], ['@type' => 'CollegeOrUniversity', 'name' => 'Universidad O&M']],
    ];
    if ($same) {
        $p['sameAs'] = $same;
    }
    if (profile_photo()) {
        $p['image'] = site_url(ltrim(parse_url((string)profile_photo(), PHP_URL_PATH) ?: '', '/'));
    }
    return $p;
}

function site_home(): never
{
    $services = all_services();
    page('home', [
        'title'        => setting('name') . ' | Programador web y de apps en Santo Domingo',
        'description'  => setting('meta_description'),
        'services'     => $services,
        'projects'     => rows('SELECT p.*, c.name AS client_name FROM projects p LEFT JOIN clients c ON c.id = p.client_id WHERE p.active = 1 ORDER BY p.sort, p.id DESC LIMIT 3'),
        'testimonials' => rows('SELECT * FROM testimonials WHERE active = 1 ORDER BY sort, id DESC'),
        'clients'      => rows('SELECT * FROM clients WHERE active = 1 AND in_carousel = 1 ORDER BY sort, id'),
        'clientCount'  => (int)val('SELECT COUNT(*) FROM clients WHERE active = 1'),
        'badgeClients' => rows('SELECT name, logo, isotype FROM clients WHERE active = 1 AND in_badge = 1 ORDER BY sort, id LIMIT 4'),
        'posts'        => rows('SELECT * FROM posts WHERE active = 1 AND published_at <= ? ORDER BY published_at DESC, id DESC LIMIT 3', [date('Y-m-d')]),
        'flash'        => flashes(),
        'old'          => $_SESSION['old_contact'] ?? [],
        'isHome'       => true,
        'jsonld'       => [
            ['@type' => 'WebSite', '@id' => site_url('/') . '#web', 'url' => site_url('/'), 'name' => setting('name'), 'inLanguage' => 'es-DO', 'publisher' => ['@id' => site_url('/') . '#persona']],
            person_ld() + ['makesOffer' => array_map(fn($s) => ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => $s['title'], 'url' => site_url('servicios/' . $s['slug'])]], $services)],
            ['@type' => 'ProfessionalService', 'name' => setting('name') . ' — Desarrollo web y de software', 'url' => site_url('/'), 'telephone' => '+' . preg_replace('/\D/', '', phone_href(setting('phone'))), 'email' => setting('email'), 'areaServed' => 'República Dominicana', 'address' => ['@type' => 'PostalAddress', 'addressLocality' => 'Santo Domingo', 'addressCountry' => 'DO'], 'founder' => ['@id' => site_url('/') . '#persona']],
        ],
    ]);
}

function site_contact(): never
{
    csrf_check();
    $back = url('/') . '#contacto';
    // Campo trampa para bots: si viene lleno, se ignora en silencio
    if (!empty($_POST['website'])) {
        flash('ok', '¡Gracias! Te responderé pronto.');
        redirect($back);
    }
    $d = [
        'first_name' => trim((string)($_POST['first_name'] ?? '')),
        'last_name'  => trim((string)($_POST['last_name'] ?? '')),
        'email'      => trim((string)($_POST['email'] ?? '')),
        'phone'      => trim((string)($_POST['phone'] ?? '')),
        'message'    => trim((string)($_POST['message'] ?? '')),
    ];
    $_SESSION['old_contact'] = $d;
    if ($d['first_name'] === '' || $d['message'] === '' || !filter_var($d['email'], FILTER_VALIDATE_EMAIL)) {
        flash('error', 'Escribe tu nombre, un correo válido y tu mensaje.');
        redirect($back);
    }
    $recent = (int)val('SELECT COUNT(*) FROM messages WHERE ip = ? AND created_at > ?', [client_ip(), date('Y-m-d H:i:s', time() - 3600)]);
    if ($recent >= 5) {
        flash('error', 'Has enviado varios mensajes seguidos. Inténtalo más tarde o escríbeme por correo.');
        redirect($back);
    }
    foreach ($d as $k => $v) {
        $d[$k] = mb_substr($v, 0, $k === 'message' ? 5000 : 190);
    }
    q('INSERT INTO messages (first_name, last_name, email, phone, message, ip, is_read, created_at) VALUES (?,?,?,?,?,?,0,?)',
        [$d['first_name'], $d['last_name'], $d['email'], $d['phone'], $d['message'], client_ip(), date('Y-m-d H:i:s')]);

    $to = (string)cfg('notify_email', '');
    if ($to !== '') {
        $body = "Nuevo mensaje desde la web\n\nNombre: {$d['first_name']} {$d['last_name']}\nCorreo: {$d['email']}\nTeléfono: {$d['phone']}\n\n{$d['message']}\n";
        $host = preg_replace('/[^a-z0-9.-]/i', '', $_SERVER['HTTP_HOST'] ?? 'localhost');
        $headers = "From: web@{$host}\r\nReply-To: " . str_replace(["\r", "\n"], '', $d['email']) . "\r\nContent-Type: text/plain; charset=UTF-8";
        @mail($to, '=?UTF-8?B?' . base64_encode('Nuevo mensaje de ' . $d['first_name']) . '?=', $body, $headers);
    }
    unset($_SESSION['old_contact']);
    flash('ok', '¡Gracias, ' . $d['first_name'] . '! Recibí tu mensaje y te responderé pronto.');
    redirect($back);
}

function site_services(): never
{
    page('services', [
        'title'       => page_title('Servicios de desarrollo web, apps, CRM y ERP'),
        'description' => 'Servicios de desarrollo: sitios web a medida, aplicaciones móviles, sistemas CRM y ERP, tiendas en línea y administración de servidores en República Dominicana.',
        'services'    => rows('SELECT * FROM services WHERE active = 1 ORDER BY sort, id'),
        'jsonld'      => [crumbs_ld([['Servicios', 'servicios']])],
    ]);
}

function site_service(string $slug): never
{
    $s = row('SELECT * FROM services WHERE slug = ? AND active = 1', [$slug]);
    if (!$s) {
        not_found();
    }
    $faqs = pairs($s['faqs']);
    $ld = [
        ['@type' => 'Service', 'name' => $s['title'], 'description' => $s['short'], 'serviceType' => $s['title'], 'url' => site_url('servicios/' . $s['slug']), 'areaServed' => 'República Dominicana', 'provider' => person_ld()] + ($s['image'] ? ['image' => upload_abs($s['image'])] : []),
        crumbs_ld([['Servicios', 'servicios'], [$s['title'], 'servicios/' . $s['slug']]]),
    ];
    if ($faqs) {
        $ld[] = ['@type' => 'FAQPage', 'mainEntity' => array_map(fn($f) => ['@type' => 'Question', 'name' => $f[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f[1]]], $faqs)];
    }
    page('service', [
        'title'       => page_title($s['title']),
        'description' => $s['short'],
        'ogImage'     => $s['image'],
        's'           => $s,
        'services'    => all_services(),
        'jsonld'      => $ld,
    ]);
}

function site_projects(): never
{
    page('projects', [
        'title'       => page_title('Portafolio de proyectos'),
        'description' => 'Proyectos de desarrollo web, apps móviles, e-commerce e infraestructura realizados por ' . setting('name') . '.',
        'projects'    => rows('SELECT p.*, c.name AS client_name FROM projects p LEFT JOIN clients c ON c.id = p.client_id WHERE p.active = 1 ORDER BY p.sort, p.id DESC'),
        'jsonld'      => [crumbs_ld([['Portafolio', 'portafolio']])],
    ]);
}

function site_project(string $slug): never
{
    $p = row('SELECT p.*, c.name AS client_name, c.website AS client_site FROM projects p LEFT JOIN clients c ON c.id = p.client_id WHERE p.slug = ? AND p.active = 1', [$slug]);
    if (!$p) {
        not_found();
    }
    page('project', [
        'title'       => page_title($p['title']),
        'description' => $p['summary'] ?: excerpt($p['body'], 155),
        'ogImage'     => $p['image'],
        'p'           => $p,
        'more'        => rows('SELECT * FROM projects WHERE active = 1 AND id <> ? ORDER BY sort, id DESC LIMIT 3', [$p['id']]),
        'jsonld'      => [
            ['@type' => 'CreativeWork', 'name' => $p['title'], 'description' => $p['summary'], 'url' => site_url('portafolio/' . $p['slug']), 'creator' => ['@type' => 'Person', 'name' => setting('full_name')]] + ($p['image'] ? ['image' => upload_abs($p['image'])] : []),
            crumbs_ld([['Portafolio', 'portafolio'], [$p['title'], 'portafolio/' . $p['slug']]]),
        ],
    ]);
}

function site_blog(): never
{
    page('blog', [
        'title'       => page_title('Blog de desarrollo web y tecnología'),
        'description' => 'Artículos sobre desarrollo web, aplicaciones móviles, sistemas CRM y ERP, servidores y buenas prácticas para empresas.',
        'posts'       => rows('SELECT * FROM posts WHERE active = 1 AND published_at <= ? ORDER BY published_at DESC, id DESC', [date('Y-m-d')]),
        'jsonld'      => [crumbs_ld([['Blog', 'blog']])],
    ]);
}

function site_post(string $slug): never
{
    $p = row('SELECT * FROM posts WHERE slug = ? AND active = 1 AND published_at <= ?', [$slug, date('Y-m-d')]);
    if (!$p) {
        not_found();
    }
    page('post', [
        'title'       => page_title($p['title']),
        'description' => $p['excerpt'] ?: excerpt($p['body'], 155),
        'ogImage'     => $p['image'],
        'ogType'      => 'article',
        'p'           => $p,
        'more'        => rows('SELECT * FROM posts WHERE active = 1 AND id <> ? AND published_at <= ? ORDER BY published_at DESC LIMIT 3', [$p['id'], date('Y-m-d')]),
        'jsonld'      => [
            ['@type' => 'BlogPosting', 'headline' => $p['title'], 'description' => $p['excerpt'], 'datePublished' => $p['published_at'], 'dateModified' => $p['published_at'], 'inLanguage' => 'es-DO', 'mainEntityOfPage' => site_url('blog/' . $p['slug']), 'author' => ['@type' => 'Person', 'name' => setting('full_name'), 'url' => site_url('/')]] + ($p['image'] ? ['image' => upload_abs($p['image'])] : []),
            crumbs_ld([['Blog', 'blog'], [$p['title'], 'blog/' . $p['slug']]]),
        ],
    ]);
}

function site_sitemap(): never
{
    header('Content-Type: application/xml; charset=UTF-8');
    $urls = [['', date('Y-m-d'), '1.0'], ['servicios', date('Y-m-d'), '0.9'], ['portafolio', date('Y-m-d'), '0.8'], ['blog', date('Y-m-d'), '0.8']];
    foreach (rows('SELECT slug, created_at FROM services WHERE active = 1') as $r) {
        $urls[] = ['servicios/' . $r['slug'], substr($r['created_at'], 0, 10), '0.9'];
    }
    foreach (rows('SELECT slug, created_at FROM projects WHERE active = 1') as $r) {
        $urls[] = ['portafolio/' . $r['slug'], substr($r['created_at'], 0, 10), '0.7'];
    }
    foreach (rows('SELECT slug, published_at FROM posts WHERE active = 1 AND published_at <= ?', [date('Y-m-d')]) as $r) {
        $urls[] = ['blog/' . $r['slug'], $r['published_at'], '0.7'];
    }
    echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n" . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
    foreach ($urls as [$path, $mod, $prio]) {
        echo '  <url><loc>' . e(site_url($path)) . '</loc><lastmod>' . e($mod) . '</lastmod><priority>' . $prio . "</priority></url>\n";
    }
    echo '</urlset>';
    exit;
}

function site_robots(): never
{
    header('Content-Type: text/plain; charset=UTF-8');
    echo "User-agent: *\nAllow: /\nDisallow: /contacto\n\nSitemap: " . site_url('sitemap.xml') . "\n";
    exit;
}
