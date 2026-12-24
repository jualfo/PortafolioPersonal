<?php
declare(strict_types=1);

/** Definición de las secciones administrables. */
function admin_modules(): array
{
    $clients = fn() => ['' => '— Sin cliente —'] + array_column(rows('SELECT id, name FROM clients ORDER BY name'), 'name', 'id');
    $icons = fn() => service_icons();
    return [
        'proyectos' => [
            'table' => 'projects', 'label' => 'Proyectos', 'singular' => 'proyecto', 'icon' => 'briefcase',
            'order' => 'sort, id DESC', 'slug_from' => 'title', 'public' => 'portafolio',
            'list' => ['image' => 'Imagen', 'title' => 'Título', 'category' => 'Categoría', 'active' => 'Visible'],
            'fields' => [
                ['title', 'Título', 'text', true],
                ['slug', 'Dirección (URL)', 'slug', false, 'Se genera sola a partir del título si la dejas vacía.'],
                ['category', 'Categoría', 'text', false, 'Ej.: Diseño web, Desarrollo, Tienda en línea'],
                ['client_id', 'Cliente', 'select', false, '', $clients],
                ['image', 'Imagen principal', 'image', false, 'JPG, PNG o WEBP. Ideal 1200 × 1100 px.'],
                ['summary', 'Resumen corto', 'text', false, 'Una frase que se muestra debajo del título.'],
                ['body', 'Descripción', 'rich', false],
                ['project_url', 'Enlace al proyecto en línea', 'url', false],
                ['sort', 'Orden', 'number', false, 'Los números más bajos aparecen primero.'],
                ['active', 'Visible en la web', 'checkbox', false],
            ],
        ],
        'testimonios' => [
            'table' => 'testimonials', 'label' => 'Testimonios', 'singular' => 'testimonio', 'icon' => 'users',
            'order' => 'sort, id DESC',
            'list' => ['photo' => 'Foto', 'name' => 'Nombre', 'role' => 'Cargo / empresa', 'active' => 'Visible'],
            'fields' => [
                ['name', 'Nombre', 'text', true],
                ['role', 'Cargo y empresa', 'text', false, 'Ej.: Gerente, Empresa XYZ'],
                ['quote', 'Testimonio', 'textarea', true],
                ['rating', 'Estrellas (1 a 5)', 'number', false],
                ['photo', 'Foto', 'image', false, 'Cuadrada, mínimo 200 × 200 px.'],
                ['sort', 'Orden', 'number', false],
                ['active', 'Visible en la web', 'checkbox', false],
            ],
        ],
        'clientes' => [
            'table' => 'clients', 'label' => 'Clientes y logos', 'singular' => 'cliente', 'icon' => 'logo',
            'order' => 'sort, id',
            'list' => ['logo' => 'Logo', 'isotype' => 'Isotipo', 'name' => 'Nombre', 'in_carousel' => 'Carrusel', 'in_badge' => 'Recuadro', 'active' => 'Activo'],
            'fields' => [
                ['name', 'Nombre del cliente', 'text', true],
                ['logo', 'Logo completo (carrusel)', 'image', false, 'Logo oficial horizontal, PNG o SVG con fondo transparente. En la web se ve en gris y toma su color al pasar el cursor o al llegar al centro de la pantalla.'],
                ['isotype', 'Isotipo (símbolo)', 'image', false, 'Solo el símbolo de la marca, cuadrado, PNG o SVG. Se usa en el recuadro «Empresas que confían» de la portada.'],
                ['website', 'Sitio web del cliente', 'url', false],
                ['in_carousel', 'Mostrar en el carrusel de logos', 'checkbox', false],
                ['in_badge', 'Mostrar en «Empresas que confían» (máx. 4)', 'checkbox', false],
                ['sort', 'Orden', 'number', false],
                ['active', 'Activo', 'checkbox', false],
            ],
        ],
        'blog' => [
            'table' => 'posts', 'label' => 'Blog', 'singular' => 'artículo', 'icon' => 'layers',
            'order' => 'published_at DESC, id DESC', 'slug_from' => 'title', 'public' => 'blog',
            'list' => ['image' => 'Imagen', 'title' => 'Título', 'published_at' => 'Fecha', 'active' => 'Publicado'],
            'fields' => [
                ['title', 'Título', 'text', true],
                ['slug', 'Dirección (URL)', 'slug', false, 'Se genera sola a partir del título si la dejas vacía.'],
                ['published_at', 'Fecha de publicación', 'date', true, 'Si pones una fecha futura, el artículo aparece ese día.'],
                ['image', 'Imagen destacada', 'image', false, 'Ideal 1200 × 800 px.'],
                ['excerpt', 'Resumen', 'text', false, 'Se usa para Google y redes sociales.'],
                ['body', 'Contenido', 'rich', false],
                ['active', 'Publicado', 'checkbox', false],
            ],
        ],
        'servicios' => [
            'table' => 'services', 'label' => 'Servicios', 'singular' => 'servicio', 'icon' => 'grid',
            'order' => 'sort, id', 'slug_from' => 'title', 'public' => 'servicios',
            'list' => ['title' => 'Servicio', 'short' => 'Descripción', 'active' => 'Visible'],
            'fields' => [
                ['title', 'Nombre del servicio', 'text', true],
                ['slug', 'Dirección (URL)', 'slug', false],
                ['icon', 'Icono', 'select', false, '', $icons],
                ['short', 'Descripción corta (tarjeta)', 'text', false],
                ['image', 'Imagen principal', 'image', false, 'Ideal 1600 × 900 px.'],
                ['intro', 'Introducción', 'rich', false],
                ['why_title', 'Título "Por qué elegirme"', 'text', false],
                ['why_text', 'Texto "Por qué elegirme"', 'textarea', false],
                ['bullets', 'Puntos con check', 'textarea', false, 'Uno por línea.'],
                ['features', 'Tres ventajas', 'textarea', false, 'Una por línea: Título | texto corto'],
                ['stats_title', 'Título de cifras', 'text', false],
                ['stats_text', 'Texto de cifras', 'textarea', false],
                ['stats', 'Cifras', 'textarea', false, 'Una por línea: +60% | descripción'],
                ['process', 'Pasos del proceso', 'textarea', false, 'Uno por línea: Título | descripción'],
                ['faqs', 'Preguntas frecuentes', 'textarea', false, 'Una por línea: Pregunta | Respuesta'],
                ['sort', 'Orden', 'number', false],
                ['active', 'Visible en la web', 'checkbox', false],
            ],
        ],
    ];
}

function admin_dispatch(array $seg, string $method): void
{
    header('X-Robots-Tag: noindex, nofollow');
    header('Cache-Control: no-store');
    header('X-Frame-Options: DENY');

    $a = $seg[0] ?? '';
    $hasUsers = (int)val('SELECT COUNT(*) FROM users') > 0;

    if ($a === 'setup') {
        if ($hasUsers) {
            redirect(admin_url('login'));
        }
        admin_setup($method);
        return;
    }
    if (!$hasUsers) {
        redirect(admin_url('setup'));
    }
    if ($a === 'login') {
        admin_login($method);
        return;
    }
    if ($a === 'logout' && $method === 'POST') {
        csrf_check();
        logout();
        redirect(admin_url('login'));
    }

    require_login();

    if ($a === '') {
        admin_dashboard();
        return;
    }
    if ($a === 'ajustes') {
        admin_settings($method);
        return;
    }
    if ($a === 'cuenta') {
        admin_account($method);
        return;
    }
    if ($a === 'mensajes') {
        admin_messages(array_slice($seg, 1), $method);
        return;
    }
    $mods = admin_modules();
    if (!isset($mods[$a])) {
        not_found();
    }
    $mod = $mods[$a] + ['key' => $a];
    $b = $seg[1] ?? '';
    $c = $seg[2] ?? '';
    if ($b === '') {
        admin_list($mod);
    } elseif ($b === 'nuevo') {
        admin_form($mod, null, $method);
    } elseif (ctype_digit($b) && $c === 'editar') {
        admin_form($mod, (int)$b, $method);
    } elseif (ctype_digit($b) && $c === 'eliminar' && $method === 'POST') {
        admin_delete($mod, (int)$b);
    } else {
        not_found();
    }
}

function admin_render(string $view, array $data = []): void
{
    $data['content'] = view('admin/' . $view, $data);
    echo view('admin/layout', $data);
}

function admin_setup(string $method): void
{
    $error = '';
    if ($method === 'POST') {
        csrf_check();
        $name = trim((string)($_POST['name'] ?? ''));
        $email = mb_strtolower(trim((string)($_POST['email'] ?? '')));
        $pass = (string)($_POST['password'] ?? '');
        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Escribe tu nombre y un correo válido.';
        } elseif (mb_strlen($pass) < 10) {
            $error = 'La contraseña debe tener al menos 10 caracteres.';
        } elseif ($pass !== ($_POST['password2'] ?? '')) {
            $error = 'Las contraseñas no coinciden.';
        } else {
            q('INSERT INTO users (name, email, password_hash, created_at) VALUES (?,?,?,?)', [$name, $email, password_hash($pass, PASSWORD_DEFAULT), date('Y-m-d H:i:s')]);
            attempt_login($email, $pass);
            flash('ok', 'Cuenta creada. ¡Bienvenido a tu panel!');
            redirect(admin_url());
        }
    }
    echo view('admin/auth', ['mode' => 'setup', 'error' => $error]);
}

function admin_login(string $method): void
{
    if (current_user()) {
        redirect(admin_url());
    }
    $error = '';
    if ($method === 'POST') {
        csrf_check();
        if (login_blocked()) {
            $error = 'Demasiados intentos. Espera ' . LOGIN_WINDOW_MIN . ' minutos e inténtalo de nuevo.';
        } elseif (attempt_login((string)($_POST['email'] ?? ''), (string)($_POST['password'] ?? ''))) {
            redirect(admin_url());
        } else {
            $error = 'Correo o contraseña incorrectos.';
        }
    }
    echo view('admin/auth', ['mode' => 'login', 'error' => $error]);
}

function admin_dashboard(): void
{
    $counts = [];
    foreach (admin_modules() as $k => $m) {
        $counts[$k] = (int)val("SELECT COUNT(*) FROM {$m['table']}");
    }
    admin_render('dashboard', [
        'title'    => 'Inicio',
        'counts'   => $counts,
        'unread'   => (int)val('SELECT COUNT(*) FROM messages WHERE is_read = 0'),
        'messages' => rows('SELECT * FROM messages ORDER BY created_at DESC LIMIT 5'),
    ]);
}

function admin_list(array $mod): void
{
    admin_render('list', [
        'title' => $mod['label'],
        'mod'   => $mod,
        'items' => rows("SELECT * FROM {$mod['table']} ORDER BY {$mod['order']}"),
    ]);
}

function admin_defaults(array $mod): array
{
    $d = [];
    foreach ($mod['fields'] as $f) {
        $d[$f[0]] = match ($f[2]) {
            'checkbox' => 1,
            'number'   => $f[0] === 'rating' ? 5 : 0,
            'date'     => date('Y-m-d'),
            'select'   => $f[0] === 'icon' ? 'grid' : '',
            default    => '',
        };
    }
    return $d;
}

function admin_form(array $mod, ?int $id, string $method): void
{
    $table = $mod['table'];
    $item = $id ? row("SELECT * FROM {$table} WHERE id = ?", [$id]) : admin_defaults($mod);
    if ($id && !$item) {
        not_found();
    }
    $errors = [];

    if ($method === 'POST') {
        csrf_check();
        $data = [];
        $newFiles = [];
        try {
            foreach ($mod['fields'] as $f) {
                [$name, $label, $type] = $f;
                $required = $f[3] ?? false;
                switch ($type) {
                    case 'checkbox':
                        $data[$name] = isset($_POST[$name]) ? 1 : 0;
                        break;
                    case 'number':
                        $v = (int)($_POST[$name] ?? 0);
                        $data[$name] = $name === 'rating' ? max(1, min(5, $v)) : $v;
                        break;
                    case 'image':
                        $up = save_upload($name);
                        if ($up) {
                            $newFiles[] = $up;
                            $data[$name] = $up;
                        } elseif (!empty($_POST[$name . '_remove'])) {
                            $data[$name] = null;
                        } else {
                            $data[$name] = $item[$name] ?? null;
                        }
                        break;
                    case 'select':
                        $opts = ($f[5])();
                        $v = (string)($_POST[$name] ?? '');
                        $data[$name] = array_key_exists($v, $opts) ? ($v === '' ? null : $v) : null;
                        if ($name === 'icon' && $data[$name] === null) {
                            $data[$name] = 'grid';
                        }
                        break;
                    case 'date':
                        $v = (string)($_POST[$name] ?? '');
                        $data[$name] = preg_match('/^\d{4}-\d{2}-\d{2}$/', $v) ? $v : date('Y-m-d');
                        break;
                    case 'url':
                        $v = trim((string)($_POST[$name] ?? ''));
                        if ($v !== '' && !preg_match('#^https?://#i', $v)) {
                            $v = 'https://' . $v;
                        }
                        if ($v !== '' && !filter_var($v, FILTER_VALIDATE_URL)) {
                            $errors[] = "“{$label}” no es un enlace válido.";
                        }
                        $data[$name] = $v === '' ? null : $v;
                        break;
                    default:
                        $data[$name] = trim((string)($_POST[$name] ?? ''));
                }
                if ($required && ($data[$name] === '' || $data[$name] === null)) {
                    $errors[] = "Falta “{$label}”.";
                }
            }
            if (isset($mod['slug_from'])) {
                $base = slugify($data['slug'] !== '' ? $data['slug'] : $data[$mod['slug_from']]);
                $slug = $base;
                $n = 2;
                while (val("SELECT id FROM {$table} WHERE slug = ? AND id <> ?", [$slug, $id ?? 0])) {
                    $slug = $base . '-' . $n++;
                }
                $data['slug'] = $slug;
            }
        } catch (RuntimeException $ex) {
            $errors[] = $ex->getMessage();
        }

        if ($errors) {
            foreach ($newFiles as $nf) {
                delete_upload($nf);
            }
            $item = array_merge((array)$item, $data);
        } else {
            $cols = array_keys($data);
            if ($id) {
                $set = implode(', ', array_map(fn($c) => "$c = ?", $cols));
                q("UPDATE {$table} SET {$set} WHERE id = ?", [...array_values($data), $id]);
                foreach ($mod['fields'] as $f) {
                    if ($f[2] === 'image' && ($item[$f[0]] ?? null) && $item[$f[0]] !== $data[$f[0]]) {
                        delete_upload($item[$f[0]]);
                    }
                }
                flash('ok', ucfirst($mod['singular']) . ' guardado.');
            } else {
                $cols[] = 'created_at';
                $data['created_at'] = date('Y-m-d H:i:s');
                $ph = implode(', ', array_fill(0, count($cols), '?'));
                q("INSERT INTO {$table} (" . implode(', ', $cols) . ") VALUES ({$ph})", array_values($data));
                flash('ok', ucfirst($mod['singular']) . ' creado.');
            }
            redirect(admin_url($mod['key']));
        }
    }

    admin_render('form', [
        'title'  => ($id ? 'Editar ' : 'Nuevo ') . $mod['singular'],
        'mod'    => $mod,
        'item'   => $item,
        'id'     => $id,
        'errors' => $errors,
    ]);
}

function admin_delete(array $mod, int $id): void
{
    csrf_check();
    $item = row("SELECT * FROM {$mod['table']} WHERE id = ?", [$id]);
    if ($item) {
        if ($mod['table'] === 'clients') {
            q('UPDATE projects SET client_id = NULL WHERE client_id = ?', [$id]);
        }
        q("DELETE FROM {$mod['table']} WHERE id = ?", [$id]);
        foreach ($mod['fields'] as $f) {
            if ($f[2] === 'image') {
                delete_upload($item[$f[0]] ?? null);
            }
        }
        flash('ok', ucfirst($mod['singular']) . ' eliminado.');
    }
    redirect(admin_url($mod['key']));
}

function admin_messages(array $seg, string $method): void
{
    $id = isset($seg[0]) && ctype_digit($seg[0]) ? (int)$seg[0] : null;
    if ($id && ($seg[1] ?? '') === 'eliminar' && $method === 'POST') {
        csrf_check();
        q('DELETE FROM messages WHERE id = ?', [$id]);
        flash('ok', 'Mensaje eliminado.');
        redirect(admin_url('mensajes'));
    }
    if ($id) {
        $m = row('SELECT * FROM messages WHERE id = ?', [$id]);
        if (!$m) {
            not_found();
        }
        q('UPDATE messages SET is_read = 1 WHERE id = ?', [$id]);
        admin_render('message', ['title' => 'Mensaje', 'm' => $m]);
        return;
    }
    if ($seg !== []) {
        not_found();
    }
    admin_render('messages', ['title' => 'Mensajes', 'items' => rows('SELECT * FROM messages ORDER BY created_at DESC')]);
}

function admin_account(string $method): void
{
    $u = current_user();
    $errors = [];
    if ($method === 'POST') {
        csrf_check();
        $full = row('SELECT * FROM users WHERE id = ?', [$u['id']]);
        $name = trim((string)($_POST['name'] ?? ''));
        $email = mb_strtolower(trim((string)($_POST['email'] ?? '')));
        $new = (string)($_POST['new_password'] ?? '');
        if (!password_verify((string)($_POST['current_password'] ?? ''), $full['password_hash'])) {
            $errors[] = 'La contraseña actual no es correcta.';
        }
        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Escribe tu nombre y un correo válido.';
        }
        if ($new !== '' && mb_strlen($new) < 10) {
            $errors[] = 'La nueva contraseña debe tener al menos 10 caracteres.';
        }
        if ($new !== '' && $new !== ($_POST['new_password2'] ?? '')) {
            $errors[] = 'Las contraseñas nuevas no coinciden.';
        }
        if (!$errors) {
            q('UPDATE users SET name = ?, email = ? WHERE id = ?', [$name, $email, $u['id']]);
            if ($new !== '') {
                q('UPDATE users SET password_hash = ? WHERE id = ?', [password_hash($new, PASSWORD_DEFAULT), $u['id']]);
                session_regenerate_id(true);
            }
            flash('ok', 'Cuenta actualizada.');
            redirect(admin_url('cuenta'));
        }
    }
    admin_render('account', ['title' => 'Mi cuenta', 'u' => $u, 'errors' => $errors]);
}

function settings_fields(): array
{
    return [
        ['Identidad', [
            ['name', 'Nombre corto', 'text', 'Se usa en títulos y en el logo. Ej.: Julio Jiménez'],
            ['full_name', 'Nombre completo', 'text', 'Para Google y el pie de página.'],
            ['logo_text', 'Nombre en el logo', 'text', 'Ej.: Julio Jiménez'],
            ['tagline', 'Línea bajo el nombre del logo', 'textarea', 'Se muestra en letra pequeña debajo del nombre, en el menú y el pie.'],
            ['role', 'Profesión', 'text', ''],
            ['photo', 'Foto de perfil', 'image', 'Vertical y de buena calidad (mín. 800 × 1100 px). Se muestra en la portada y en "Sobre mí".'],
            ['years', 'Años de experiencia', 'text', 'Ej.: 10+'],
        ]],
        ['Textos de la portada', [
            ['headline', 'Titular (después de "Soy Julio,")', 'text', ''],
            ['lead', 'Texto bajo el titular', 'textarea', ''],
            ['about', 'Sobre mí', 'textarea', ''],
        ]],
        ['Contacto', [
            ['email', 'Correo', 'text', ''],
            ['phone', 'Teléfono', 'text', ''],
            ['whatsapp', 'WhatsApp (solo números con código de país)', 'text', 'Ej.: 18096287827. Vacío oculta el botón de WhatsApp.'],
            ['address', 'Ubicación', 'text', ''],
            ['cv_url', 'Enlace para descargar tu CV', 'text', 'Vacío muestra el botón "Hablemos" en su lugar.'],
        ]],
        ['Redes sociales', [
            ['linkedin', 'LinkedIn', 'text', ''],
            ['github', 'GitHub', 'text', ''],
            ['instagram', 'Instagram', 'text', ''],
            ['facebook', 'Facebook', 'text', ''],
            ['tiktok', 'TikTok', 'text', ''],
        ]],
        ['Avisos por correo', [
            ['notify_email', 'Correo que recibe los mensajes del formulario', 'text', 'Vacío usa el correo de contacto de arriba.'],
            ['smtp_host', 'Servidor SMTP', 'text', 'Recomendado para que los avisos no caigan en spam. Gmail: smtp.gmail.com. Vacío usa el correo del propio servidor.'],
            ['smtp_port', 'Puerto SMTP', 'text', 'Gmail: 465 (o 587).'],
            ['smtp_user', 'Usuario SMTP (tu correo)', 'text', 'Gmail: tu dirección completa. Los avisos salen desde esta cuenta.'],
            ['smtp_pass', 'Contraseña SMTP', 'password', 'Gmail: una "contraseña de aplicación" de 16 letras (Cuenta de Google › Seguridad › Contraseñas de aplicaciones), no tu contraseña normal. Déjalo vacío para conservar la guardada.'],
        ]],
        ['Google (SEO)', [
            ['meta_description', 'Descripción de la portada', 'textarea', 'Lo que aparece bajo tu nombre en Google. Ideal: 140 a 160 caracteres.'],
        ]],
    ];
}

function save_setting(string $name, string $value): void
{
    q('DELETE FROM settings WHERE name = ?', [$name]);
    q('INSERT INTO settings (name, value) VALUES (?, ?)', [$name, $value]);
}

function admin_settings(string $method): void
{
    $errors = [];
    if ($method === 'POST' && !empty($_POST['test_mail'])) {
        csrf_check();
        $to = notify_address();
        $err = $to === '' ? 'Primero guarda un correo para recibir los avisos.'
            : send_mail($to, 'Prueba de avisos de tu web', "Si lees esto, los mensajes del formulario de contacto te llegarán a $to.\n");
        flash($err === '' ? 'ok' : 'error', $err === '' ? "Correo de prueba enviado a $to. Revisa tu bandeja (y la carpeta de spam)." : $err);
        redirect(admin_url('ajustes'));
    }
    if ($method === 'POST') {
        csrf_check();
        try {
            foreach (settings_fields() as [, $fields]) {
                foreach ($fields as [$name, $label, $type]) {
                    if ($type === 'image') {
                        $old = (string)val('SELECT value FROM settings WHERE name = ?', [$name]);
                        $up = save_upload($name);
                        if ($up) {
                            save_setting($name, $up);
                            delete_upload($old);
                        } elseif (!empty($_POST[$name . '_remove'])) {
                            save_setting($name, '');
                            delete_upload($old);
                        }
                        continue;
                    }
                    $v = trim((string)($_POST[$name] ?? ''));
                    if ($type === 'password') {
                        if (!empty($_POST[$name . '_clear'])) {
                            save_setting($name, '');
                        } elseif ($v !== '') {
                            save_setting($name, $v);
                        }
                        continue;
                    }
                    if ($name === 'notify_email' && $v !== '' && !filter_var($v, FILTER_VALIDATE_EMAIL)) {
                        $errors[] = 'El correo para los avisos no es válido.';
                        continue;
                    }
                    if (in_array($name, ['linkedin', 'github', 'instagram', 'facebook', 'tiktok', 'cv_url'], true) && $v !== '' && !preg_match('#^(https?://|/)#i', $v)) {
                        $v = 'https://' . $v;
                    }
                    if ($name === 'email' && $v !== '' && !filter_var($v, FILTER_VALIDATE_EMAIL)) {
                        $errors[] = 'El correo no es válido.';
                        continue;
                    }
                    save_setting($name, mb_substr($v, 0, 2000));
                }
            }
        } catch (RuntimeException $ex) {
            $errors[] = $ex->getMessage();
        }
        if (!$errors) {
            flash('ok', 'Ajustes guardados.');
            redirect(admin_url('ajustes'));
        }
    }
    admin_render('settings', ['title' => 'Ajustes del sitio', 'errors' => $errors]);
}
