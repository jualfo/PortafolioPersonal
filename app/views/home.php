<?php
$first = explode(' ', setting('name'))[0];
$photo = profile_photo();
$pic = profile_picture();
if ($pic && $pic['webp']) {
    // Se precarga la foto de portada: es lo primero que se ve (mejora el LCP)
    $GLOBALS['preload_image'] = ['srcset' => photo_srcset($pic), 'sizes' => '(max-width: 640px) 300px, (max-width: 1024px) 400px, 440px'];
}
$tools = [
    ['PHP', 'Backend y aplicaciones web', 'Backend', 'PHP', '#4F5B93'],
    ['JavaScript', 'Interacción y frontend', 'Frontend', 'JS', '#8A7A00'],
    ['React', 'Interfaces web modernas', 'Frontend', 'Re', '#087EA4'],
    ['Flutter', 'Apps para Android e iOS', 'Móvil', 'Fl', '#0468D7'],
    ['MariaDB / MySQL', 'Diseño y administración de bases de datos', 'Datos', 'DB', '#00618A'],
    ['APIs REST', 'Integraciones seguras entre sistemas', 'Integración', 'API', '#5A3E99'],
    ['WordPress', 'Sitios administrables y e-commerce', 'CMS', 'WP', '#21759B'],
    ['Tailwind CSS', 'Maquetación responsive', 'Frontend', 'Tw', '#0E7490'],
    ['cPanel / WHM', 'Servidores, DNS, SSL y correo', 'Infraestructura', 'cP', '#B4471B'],
];
$work = [
    ['CEDIMAT', 'Desarrollador web y de apps', '2026 – Hoy'],
    ['Grupo Saavedra · H&D Marketing', 'Programador web, marketing y TI', '2018 – 2024'],
    ['Grupo ISM · Kola Real', 'Programador web y desarrollador de apps', '2018'],
    ['Creativa', 'Programador web', '2017'],
    ['J2 Group', 'Desarrollador web y soporte IT', '2014 – 2017'],
    ['Orange Dominicana', 'Soporte técnico especializado', '2011 – 2014'],
];
$edu = [
    ['INTEC', 'Ingeniería en Sistemas (en curso)', '2018 – Hoy'],
    ['Universidad O&M', 'Lic. en Administración de Empresas (en curso)', '2024 – Hoy'],
    ['Next U', 'Ionic, web, JavaScript, PHP, Big Data y SEO', 'Técnico'],
    ['Udemy', 'WordPress Pro, PHP y CSS', 'Técnico'],
    ['INFOTEP', 'Soporte técnico y redes', '2010'],
    ['Academia Militar del Caribe', 'Bachillerato', '2010 – 2013'],
];
$faqs = [
    ['¿Cuánto tarda un proyecto de desarrollo?', 'Un sitio corporativo suele tomar de 3 a 6 semanas. Una app, un CRM o un ERP se desarrollan por etapas: la primera versión útil suele estar lista en uno a tres meses según el alcance.'],
    ['¿Cómo es tu proceso de trabajo?', 'Tres etapas: análisis, desarrollo y publicación. Primero entiendo tus procesos y objetivos, luego desarrollo por módulos con avances que puedes probar, y al final publico, capacito a tu equipo y doy soporte.'],
    ['¿Desarrollas sistemas a medida como CRM o ERP?', 'Sí. Desarrollo sistemas web a la medida de tu operación: clientes y ventas (CRM), inventario y facturación (ERP), portales internos e integraciones con tus sistemas actuales.'],
    ['¿Te encargas del servidor, el dominio y el SSL?', 'Sí. Administro servidores cPanel/WHM y VPS, configuro DNS, certificados SSL, correo y respaldos.'],
    ['¿Ofreces mantenimiento después de publicar?', 'Sí. Ofrezco mantenimiento evolutivo: mejoras, actualizaciones de seguridad, respaldos y soporte técnico.'],
];
?>
<section class="hero wrap" id="inicio">
  <div class="hero-text" data-stagger="fade-up" data-step="120">
    <p class="eyebrow">Desarrollo web, apps e infraestructura IT</p>
    <h1><span class="g">Soy <?= e($first) ?>,</span> <?= e(setting('headline')) ?></h1>
    <p class="lead"><?= e(setting('lead')) ?></p>
    <div class="hero-actions">
      <a class="btn" href="#contacto">Cotiza tu proyecto</a>
      <a class="play-link" href="#portafolio"><span class="play-ring"><?= icon('play', 16) ?></span>Ver mi trabajo</a>
    </div>
  </div>
  <div class="hero-visual" data-reveal="rise-zoom" style="--d:250ms">
    <div class="hero-blob" aria-hidden="true"></div>
    <?php if ($pic): ?>
      <picture>
        <?php if ($pic['webp']): ?><source type="image/webp" srcset="<?= e(photo_srcset($pic)) ?>" sizes="(max-width: 640px) 300px, (max-width: 1024px) 400px, 440px"><?php endif; ?>
        <img class="<?= $pic['cutout'] ? 'hero-cutout' : 'hero-photo' ?>" src="<?= e($pic['src']) ?>" alt="<?= e(setting('full_name')) ?>, <?= e(mb_strtolower(setting('role'))) ?> en Santo Domingo" width="<?= (int)$pic['w'] ?>" height="<?= (int)$pic['h'] ?>" fetchpriority="high" decoding="async">
      </picture>
    <?php else: ?>
      <img class="hero-mark" src="<?= asset('img/logo/logo-jj-dark.svg') ?>" alt="Monograma JJ de <?= e(setting('name')) ?>" width="260" height="260">
    <?php endif; ?>
    <div class="badge-years"><strong><?= e(setting('years')) ?></strong><span>Años de<br>experiencia</span></div>
    <div class="badge-clients">
      <p class="badge-title">Empresas que confían</p>
      <ul class="trust-logos">
        <?php foreach ($badgeClients as $bc): $mark = $bc['isotype'] ?: ($bc['logo'] ?: null); ?>
          <li title="<?= e($bc['name']) ?>"><?php if ($mark): ?><img src="<?= e(upload_url($mark, 96, 96)) ?>" alt="Isotipo de <?= e($bc['name']) ?>" width="36" height="36" loading="lazy"><?php else: ?><span class="initials" role="img" aria-label="<?= e($bc['name']) ?>"><?= e(client_initials($bc['name'])) ?></span><?php endif; ?></li>
        <?php endforeach; ?>
        <?php if ($clientCount > count($badgeClients)): ?><li class="plus" aria-label="y <?= $clientCount - count($badgeClients) ?> más">+<?= $clientCount - count($badgeClients) ?></li><?php endif; ?>
      </ul>
    </div>
  </div>
</section>

<div class="marquee" aria-hidden="true">
  <div class="marquee-track">
    <?php for ($i = 0; $i < 2; $i++): ?>
      <span>✦ DESARROLLO WEB</span><span>✦ APPS MÓVILES</span><span>✦ SISTEMAS CRM Y ERP</span><span>✦ E-COMMERCE</span><span>✦ SERVIDORES Y DNS</span><span>✦ CONSULTORÍA</span>
    <?php endfor; ?>
  </div>
</div>

<section class="section wrap" id="servicios" aria-labelledby="t-servicios">
  <div class="split-head" data-stagger="clip" data-step="160">
    <div><p class="eyebrow">Servicios</p><h2 id="t-servicios">Soluciones de desarrollo <span class="g">a la medida</span></h2></div>
    <div><p class="muted">Desde sitios web y apps hasta sistemas CRM y ERP: tecnología pensada para la forma en que trabaja tu empresa.</p><a class="btn" href="<?= url('servicios') ?>">Ver todos los servicios</a></div>
  </div>
  <div class="service-grid" data-stagger="fade-up" data-step="90">
    <?php foreach ($services as $s): ?>
      <a class="card service-card" href="<?= url('servicios/' . $s['slug']) ?>" data-hairline-card>
        <span class="round-arrow"><?= icon('arrow-up-right', 18) ?></span>
        <div class="svc-figure" data-hairline="<?= e(hairline_for($s['icon'])) ?>" role="img" aria-label="Ilustración animada: <?= e($s['title']) ?>"></div>
        <div><h3><?= e($s['title']) ?></h3><p><?= e($s['short']) ?></p></div>
      </a>
    <?php endforeach; ?>
  </div>
  <p class="center-note">¿Tienes un proceso que quieres automatizar? <a href="#contacto">Hablemos de tu proyecto</a></p>
</section>

<section class="section wrap about" id="sobre" aria-labelledby="t-sobre">
  <div class="about-photo" data-reveal="spin-in"><div class="ring">
    <?php if ($pic): ?><picture><?php if ($pic['webp']): ?><source type="image/webp" srcset="<?= e(photo_srcset($pic)) ?>" sizes="(max-width: 640px) 280px, 480px"><?php endif; ?><img class="about-img<?= $pic['cutout'] ? ' is-cutout' : '' ?>" src="<?= e($pic['src']) ?>" alt="Foto de <?= e(setting('full_name')) ?>" width="<?= (int)$pic['w'] ?>" height="<?= (int)$pic['h'] ?>" loading="lazy" decoding="async"></picture><?php else: ?><div class="ph about-img"><?= icon('user', 64) ?></div><?php endif; ?>
  </div></div>
  <div class="stack" data-stagger="fade-left" data-step="110">
    <p class="eyebrow">Sobre mí</p>
    <h2 id="t-sobre">¿Quién es <span class="g"><?= e(setting('name')) ?>?</span></h2>
    <p class="quote">“Desarrollo soluciones escalables, seguras y de alta disponibilidad para que la tecnología trabaje a favor de tu negocio.”</p>
    <p class="muted"><?= e(setting('about')) ?></p>
    <div class="about-row">
      <div class="stack">
        <div class="contact-line"><?= icon('mail', 30) ?><div><p class="cl-label">Escríbeme</p><a href="mailto:<?= e(setting('email')) ?>"><?= e(setting('email')) ?></a></div></div>
        <div class="contact-line"><?= icon('phone', 30) ?><div><p class="cl-label">Teléfono</p><a href="<?= e(phone_href(setting('phone'))) ?>"><?= e(setting('phone')) ?></a></div></div>
      </div>
      <div class="years-box"><div class="card"><strong class="g"><?= e(setting('years')) ?></strong><span>Años de experiencia</span></div><a href="#experiencia">Mi trayectoria <span class="accent">✦</span></a></div>
    </div>
  </div>
</section>

<section class="section wrap two-col" aria-labelledby="t-cifras">
  <div class="stack" data-reveal="fade-up">
    <p class="eyebrow">En números</p>
    <h2 id="t-cifras">Experiencia que <span class="g">suma a tu proyecto</span></h2>
    <div class="stats" data-stagger="pop" data-step="150">
      <div><p class="g big" data-count="10" data-prefix="+">+10</p><p class="muted">Años desarrollando web, apps y administrando infraestructura.</p></div>
      <div><p class="g big" data-count="6">6</p><p class="muted">Empresas en mi trayectoria, en los sectores corporativo y comercial.</p></div>
    </div>
  </div>
  <div class="stack facts" data-stagger="slide-right" data-step="140">
    <p><?= icon('spark', 22, 'accent') ?><span><strong>Corporativo:</strong> apps móviles, portales web y sistemas internos para optimizar procesos comerciales y operativos.</span></p>
    <p><?= icon('spark', 22, 'accent') ?><span><strong>Comercial:</strong> e-commerce y landing pages de alto rendimiento integradas con campañas SEO/SEM.</span></p>
    <p><?= icon('spark', 22, 'accent') ?><span><strong>Pymes y emprendedores:</strong> soluciones a la medida de cada etapa, desde el primer sitio web hasta sistemas de gestión completos.</span></p>
  </div>
</section>

<section class="section wrap" aria-labelledby="t-tools">
  <div data-reveal="blur"><p class="eyebrow">Tecnologías</p>
  <h2 id="t-tools">Las herramientas con las que <span class="g">desarrollo</span></h2></div>
  <ul class="tool-grid" data-stagger="pop" data-step="70">
    <?php foreach ($tools as [$n, $sub, $cat, $abbr, $bg]): ?>
      <li class="card tool"><span class="tool-ic" style="background: <?= e($bg) ?>" aria-hidden="true"><?= e($abbr) ?></span><div><p class="tool-name"><?= e($n) ?></p><p><?= e($sub) ?></p></div><span class="tool-tag"><?= e($cat) ?></span></li>
    <?php endforeach; ?>
  </ul>
</section>

<section class="section wrap" id="portafolio" aria-labelledby="t-portafolio">
  <div class="split-head" data-stagger="fade-up" data-step="140">
    <div><p class="eyebrow">Portafolio</p><h2 id="t-portafolio">Proyectos <span class="g">recientes</span></h2></div>
    <div><p class="muted">Apps, plataformas web y sistemas desarrollados para empresas de distintos sectores.</p><a class="btn" href="<?= url('portafolio') ?>">Ver todo el portafolio</a></div>
  </div>
  <?= view('partials/project-grid', ['projects' => $projects, 'anim' => 'flip']) ?>
  <p class="center-note"><span class="pill-free">Gratis</span> Cuéntame tu idea y te envío una propuesta. <a href="#contacto">Pide tu cotización</a></p>
</section>

<section class="section wrap" id="experiencia" aria-labelledby="t-exp">
  <div class="center-head" data-reveal="zoom"><p class="eyebrow">Trayectoria</p><h2 id="t-exp">Formación y <span class="g">experiencia laboral</span></h2></div>
  <div class="two-col">
    <?php foreach ([['Experiencia laboral', 'briefcase', $work, 'slide-right'], ['Formación', 'school', $edu, 'slide-left']] as [$t, $ic, $items, $anim]): ?>
      <div class="card timeline" data-reveal="<?= $anim ?>" data-stagger-rows>
        <div class="timeline-head"><span class="ring-ic"><?= icon($ic, 22) ?></span><h3><?= e($t) ?></h3></div>
        <?php foreach ($items as [$place, $role, $years]): ?>
          <div class="timeline-row"><div><p class="tl-place"><?= e($place) ?></p><p><?= e($role) ?></p></div><span class="pill"><?= e($years) ?></span></div>
        <?php endforeach; ?>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<section class="section wrap two-col center-v" aria-labelledby="t-proceso">
  <div class="reveal-box" data-reveal="curtain"><?= picture('stock:1550439062-609e1531270e', 'Puesto de desarrollo con tres monitores y código', 'process-img', '', 900, 1100) ?></div>
  <div class="stack" data-stagger="fade-up" data-step="120">
    <p class="eyebrow">Cómo trabajo</p>
    <h2 id="t-proceso">Un proceso claro <span class="g">de principio a fin</span></h2>
    <p class="muted">Desarrollo por etapas, con avances que puedes probar y comunicación constante.</p>
    <div class="accordion plain">
      <?php foreach ([['1. Análisis y planificación', 'Entiendo tus procesos, usuarios y objetivos. Defino alcance, tecnologías y un calendario realista.'], ['2. Desarrollo por etapas', 'Construyo el frontend, el backend, la base de datos y las integraciones por módulos, con entregas que puedes revisar.'], ['3. Publicación y soporte', 'Configuro el servidor, DNS y SSL, publico, capacito a tu equipo y doy mantenimiento evolutivo.']] as $i => [$q, $a]): ?>
        <details<?= $i === 0 ? ' open' : '' ?>><summary><?= e($q) ?><?= icon('up', 18) ?></summary><p><?= e($a) ?></p></details>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php if ($testimonials): ?>
<section class="section wrap two-col center-v" aria-labelledby="t-testi">
  <div class="stack">
    <p class="eyebrow">Opiniones de clientes</p>
    <h2 id="t-testi">Lo que dicen <span class="g">de mi trabajo</span></h2>
  </div>
  <div class="card testimonial-slider" data-slider data-reveal="tilt">
    <?php foreach ($testimonials as $i => $t): ?>
      <figure class="slide<?= $i === 0 ? ' is-active' : '' ?>"<?= $i === 0 ? '' : ' hidden' ?>>
        <div class="stars" role="img" aria-label="<?= (int)$t['rating'] ?> de 5 estrellas"><?= str_repeat('★', max(1, min(5, (int)$t['rating']))) ?></div>
        <blockquote>“<?= e($t['quote']) ?>”</blockquote>
        <figcaption>
          <?php if ($t['photo']): ?><img src="<?= e(upload_url($t['photo'], 120, 120)) ?>" alt="Foto de <?= e($t['name']) ?>" class="avatar" width="52" height="52" loading="lazy"><?php else: ?><span class="avatar" aria-hidden="true"></span><?php endif; ?>
          <div><strong><?= e($t['name']) ?></strong><span><?= e($t['role']) ?></span></div>
        </figcaption>
      </figure>
    <?php endforeach; ?>
    <?php if (count($testimonials) > 1): ?>
      <div class="slider-nav"><button type="button" data-prev aria-label="Testimonio anterior"><?= icon('arrow-left', 18) ?></button><button type="button" data-next aria-label="Siguiente testimonio"><?= icon('arrow-right', 18) ?></button></div>
    <?php endif; ?>
  </div>
</section>
<?php endif; ?>

<?php if ($clients): ?>
<section class="logos-band" aria-labelledby="t-clientes">
  <div class="wrap"><h2 class="logos-title" id="t-clientes">Empresas con las que he trabajado</h2></div>
  <div class="logo-carousel" data-reveal="fade" data-logo-focus>
    <div class="logo-track">
      <?php for ($r = 0; $r < 2; $r++): foreach ($clients as $c): ?>
        <?php $inner = $c['logo'] ? '<img src="' . e(upload_url($c['logo'], 340, 0)) . '" alt="Logo de ' . e($c['name']) . '" ' . dims_attr($c['logo'], 56) . ' loading="lazy" decoding="async">' : '<span class="logo-text">' . icon('logo', 26) . e($c['name']) . '</span>'; ?>
        <?php $cls = 'logo-item' . ($c['logo'] ? ' has-img' : ''); ?>
        <?php if ($c['website']): ?><a class="<?= $cls ?>" href="<?= e($c['website']) ?>" target="_blank" rel="noopener"<?= $r ? ' tabindex="-1" aria-hidden="true"' : '' ?>><?= $inner ?></a><?php else: ?><div class="<?= $cls ?>"<?= $r ? ' aria-hidden="true"' : '' ?>><?= $inner ?></div><?php endif; ?>
      <?php endforeach; endfor; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<section class="section wrap" aria-labelledby="t-faq">
  <div class="center-head" data-reveal="blur"><p class="eyebrow">Preguntas frecuentes</p><h2 id="t-faq">¿Necesitas más información? <span class="g">Aquí la tienes</span></h2></div>
  <div class="faq-layout">
    <div class="card ask-card" data-reveal="swing"><?= icon('headset', 56) ?><p class="g ask-title">¿Tienes otra pregunta?</p><p class="muted">Respondo personalmente cada mensaje.</p><a class="btn" href="#contacto">Contáctame ahora</a></div>
    <?= view('partials/faq', ['faqs' => $faqs]) ?>
  </div>
</section>

<?php if ($posts): ?>
<section class="section wrap" id="blog" aria-labelledby="t-blog">
  <div class="split-head" data-stagger="clip" data-step="160">
    <div><p class="eyebrow">Blog</p><h2 id="t-blog">Artículos sobre <span class="g">desarrollo y tecnología</span></h2></div>
    <div><p class="muted">Consejos prácticos sobre sitios web, apps, sistemas a medida e infraestructura para empresas.</p><a class="btn" href="<?= url('blog') ?>">Ver todo el blog</a></div>
  </div>
  <?= view('partials/post-grid', ['posts' => $posts, 'anim' => 'tilt']) ?>
</section>
<?php endif; ?>

<section class="section wrap two-col center-v contact" id="contacto" aria-labelledby="t-contacto">
  <div class="stack" data-stagger="fade-right" data-step="110">
    <p class="eyebrow">Contacto</p>
    <h2 id="t-contacto">Hablemos de tu <span class="g">próximo proyecto</span></h2>
    <p class="muted">¿Necesitas un sitio web, una app, un sistema a medida o soporte para tu servidor? Escríbeme y te respondo pronto, o <a class="link-g" href="#agendar">agenda una reunión</a> directamente en mi calendario.</p>
    <div class="about-row">
      <div class="stack">
        <div class="contact-line"><span class="grad-ic"><?= icon('pin', 22) ?></span><div><p class="cl-title">Ubicación</p><p><?= e(setting('address')) ?></p></div></div>
        <div class="contact-line"><span class="grad-ic"><?= icon('phone', 22) ?></span><div><p class="cl-title">Teléfono</p><p><a href="<?= e(phone_href(setting('phone'))) ?>"><?= e(setting('phone')) ?></a></p></div></div>
        <?php if (setting('whatsapp') !== ''): ?><div class="contact-line"><span class="grad-ic"><?= icon('whatsapp', 22) ?></span><div><p class="cl-title">WhatsApp</p><p><a href="https://wa.me/<?= e(preg_replace('/\D/', '', setting('whatsapp'))) ?>" target="_blank" rel="noopener">Escríbeme por WhatsApp</a></p></div></div><?php endif; ?>
      </div>
      <a class="round-outline" href="mailto:<?= e(setting('email')) ?>" aria-label="Escríbeme un correo">ESCRÍBEME<span><?= icon('arrow-up-right', 20) ?></span>AHORA</a>
    </div>
  </div>
  <form class="card contact-form" method="post" action="<?= url('contacto') ?>" data-reveal="slide-left">
    <?php foreach ($flash as $f): ?><p class="alert alert-<?= e($f['type']) ?>" role="status"><?= e($f['msg']) ?></p><?php endforeach; ?>
    <p class="muted">Completa el formulario y te responderé pronto para hablar de tu proyecto o resolver tus dudas.</p>
    <?= form_token_field() ?>
    <div class="hp" aria-hidden="true"><label>No llenar<input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
    <div class="form-grid">
      <label>Nombre<input type="text" name="first_name" required maxlength="120" autocomplete="given-name" value="<?= e($old['first_name'] ?? '') ?>" placeholder="Tu nombre"></label>
      <label>Apellido<input type="text" name="last_name" maxlength="120" autocomplete="family-name" value="<?= e($old['last_name'] ?? '') ?>" placeholder="Tu apellido"></label>
      <label>Correo<input type="email" name="email" required maxlength="190" autocomplete="email" value="<?= e($old['email'] ?? '') ?>" placeholder="tu@correo.com"></label>
      <label>Teléfono<input type="tel" name="phone" maxlength="60" autocomplete="tel" value="<?= e($old['phone'] ?? '') ?>" placeholder="809-000-0000"></label>
    </div>
    <label>Mensaje<textarea name="message" rows="5" required maxlength="5000" placeholder="Cuéntame sobre tu proyecto"><?= e($old['message'] ?? '') ?></textarea></label>
    <button class="btn" type="submit">Enviar mensaje</button>
  </form>
</section>

<section class="section wrap booking" id="agendar" aria-labelledby="t-agendar">
  <div class="split-head" data-stagger="clip" data-step="160">
    <div><p class="eyebrow">Agenda una cita</p><h2 id="t-agendar">Reserva una <span class="g">reunión conmigo</span></h2></div>
    <div><p class="muted">Elige el día y la hora que te queden mejor y conversamos sobre tu proyecto, en línea o por llamada. Recibirás la confirmación en tu correo.</p></div>
  </div>
  <div class="card booking-card" data-booking data-endpoint="<?= url('cita') ?>" data-reveal="fade-up">
    <div class="bk-loading" data-bk-view="loading"><span class="bk-spinner" aria-hidden="true"></span> Cargando horarios disponibles…</div>
    <p class="bk-error" data-bk-view="error" hidden></p>
    <div class="bk-pick" data-bk-view="pick" hidden>
      <div class="bk-cal">
        <div class="bk-month"><button type="button" class="bk-nav" data-bk-prev aria-label="Mes anterior">‹</button><strong data-bk-month></strong><button type="button" class="bk-nav" data-bk-next aria-label="Mes siguiente">›</button></div>
        <div class="bk-dow" aria-hidden="true"><span>L</span><span>M</span><span>M</span><span>J</span><span>V</span><span>S</span><span>D</span></div>
        <div class="bk-days" data-bk-days role="grid" aria-label="Días disponibles"></div>
        <p class="bk-tz">Hora de Santo Domingo (GMT−4) · <span data-bk-duration></span> min</p>
      </div>
      <div class="bk-times">
        <p class="bk-day-title" data-bk-day-title>Elige un día</p>
        <div class="bk-slots" data-bk-slots></div>
      </div>
    </div>
    <form class="bk-form" data-bk-view="form" hidden novalidate>
      <button type="button" class="bk-back" data-bk-back>‹ Cambiar horario</button>
      <p class="bk-chosen" data-bk-chosen></p>
      <div class="hp" aria-hidden="true"><label>No llenar<input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
      <div class="form-grid">
        <label>Nombre completo<input type="text" name="name" required minlength="2" maxlength="120" autocomplete="name" placeholder="Tu nombre"></label>
        <label>Correo<input type="email" name="email" required maxlength="190" autocomplete="email" placeholder="tu@correo.com"></label>
        <label>Teléfono / WhatsApp<input type="tel" name="phone" maxlength="40" autocomplete="tel" placeholder="809-000-0000"></label>
      </div>
      <label>¿De qué quieres hablar?<textarea name="notes" rows="3" maxlength="2000" placeholder="Cuéntame brevemente tu proyecto"></textarea></label>
      <p class="bk-form-error" data-bk-form-error hidden></p>
      <button class="btn" type="submit" data-bk-submit>Confirmar cita</button>
    </form>
    <div class="bk-done" data-bk-view="done" hidden>
      <span class="grad-ic"><?= icon('check', 26) ?></span>
      <h3>¡Cita confirmada!</h3>
      <p class="muted" data-bk-done-text></p>
    </div>
  </div>
</section>

<script src="<?= asset('js/booking.js') ?>" defer></script>
<script src="<?= asset('js/vendor/hairline.min.js') ?>" defer></script>
