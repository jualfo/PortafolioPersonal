<?php
declare(strict_types=1);

function site_home(): never
{
    page('home', [
        'title'        => cfg('site.name') . ' — ' . cfg('site.role'),
        'description'  => 'Portafolio de ' . cfg('site.name') . ': ' . cfg('site.role') . ' en República Dominicana.',
        'services'     => all_services(),
        'projects'     => rows('SELECT p.*, c.name AS client_name FROM projects p LEFT JOIN clients c ON c.id = p.client_id WHERE p.active = 1 ORDER BY p.sort, p.id DESC LIMIT 3'),
        'testimonials' => rows('SELECT * FROM testimonials WHERE active = 1 ORDER BY sort, id DESC'),
        'clients'      => rows('SELECT * FROM clients WHERE active = 1 AND in_carousel = 1 ORDER BY sort, id'),
        'clientCount'  => (int)val('SELECT COUNT(*) FROM clients WHERE active = 1'),
        'posts'        => rows('SELECT * FROM posts WHERE active = 1 AND published_at <= ? ORDER BY published_at DESC, id DESC LIMIT 3', [date('Y-m-d')]),
        'flash'        => flashes(),
        'old'          => $_SESSION['old_contact'] ?? [],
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
    // Límite simple: 5 mensajes por hora por IP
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
        'title'    => 'Servicios — ' . cfg('site.name'),
        'services' => rows('SELECT * FROM services WHERE active = 1 ORDER BY sort, id'),
    ]);
}

function site_service(string $slug): never
{
    $s = row('SELECT * FROM services WHERE slug = ? AND active = 1', [$slug]);
    if (!$s) {
        not_found();
    }
    page('service', [
        'title'       => $s['title'] . ' — ' . cfg('site.name'),
        'description' => $s['short'],
        's'           => $s,
        'services'    => all_services(),
    ]);
}

function site_projects(): never
{
    page('projects', [
        'title'    => 'Portafolio — ' . cfg('site.name'),
        'projects' => rows('SELECT p.*, c.name AS client_name FROM projects p LEFT JOIN clients c ON c.id = p.client_id WHERE p.active = 1 ORDER BY p.sort, p.id DESC'),
    ]);
}

function site_project(string $slug): never
{
    $p = row('SELECT p.*, c.name AS client_name, c.website AS client_site FROM projects p LEFT JOIN clients c ON c.id = p.client_id WHERE p.slug = ? AND p.active = 1', [$slug]);
    if (!$p) {
        not_found();
    }
    page('project', [
        'title'       => $p['title'] . ' — ' . cfg('site.name'),
        'description' => $p['summary'],
        'p'           => $p,
        'more'        => rows('SELECT * FROM projects WHERE active = 1 AND id <> ? ORDER BY sort, id DESC LIMIT 3', [$p['id']]),
    ]);
}

function site_blog(): never
{
    page('blog', [
        'title' => 'Blog — ' . cfg('site.name'),
        'posts' => rows('SELECT * FROM posts WHERE active = 1 AND published_at <= ? ORDER BY published_at DESC, id DESC', [date('Y-m-d')]),
    ]);
}

function site_post(string $slug): never
{
    $p = row('SELECT * FROM posts WHERE slug = ? AND active = 1 AND published_at <= ?', [$slug, date('Y-m-d')]);
    if (!$p) {
        not_found();
    }
    page('post', [
        'title'       => $p['title'] . ' — ' . cfg('site.name'),
        'description' => $p['excerpt'],
        'p'           => $p,
        'more'        => rows('SELECT * FROM posts WHERE active = 1 AND id <> ? AND published_at <= ? ORDER BY published_at DESC LIMIT 3', [$p['id'], date('Y-m-d')]),
    ]);
}
