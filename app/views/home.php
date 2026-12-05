<?php
$first = explode(' ', (string)cfg('site.name'))[0];
$photo = is_file(ROOT . '/assets/img/perfil.jpg') ? asset('img/perfil.jpg') : null;
$photoHtml = fn(string $cls, string $label) => $photo
    ? '<img class="' . $cls . '" src="' . e($photo) . '" alt="' . e(cfg('site.name')) . '">'
    : '<div class="ph ' . $cls . '" role="img" aria-label="' . e($label) . '">' . icon('user', 64) . '<span>' . e($label) . '</span></div>';
$tools = [['Figma', 'Diseño de interfaces', '97%', 'Fg', '#1E1E1E'], ['PHP y MySQL', 'Backend y bases de datos', '95%', 'Php', '#4F5B93'], ['JavaScript', 'Interacción y front-end', '92%', 'JS', '#8A7A00'], ['WordPress', 'Sitios administrables', '94%', 'WP', '#21759B'], ['Photoshop', 'Edición de imágenes', '89%', 'Ps', '#0A3D66'], ['Next.js', 'Aplicaciones web', '88%', 'Nx', '#000000']];
$faqs = [
    ['¿Cuánto tarda un proyecto en completarse?', 'Depende del alcance: un sitio informativo suele tomar de 3 a 6 semanas; un producto más complejo, algunos meses. Te doy un calendario claro desde el inicio.'],
    ['¿Cómo es tu proceso de trabajo?', 'Tiene tres etapas: descubrimiento, diseño y entrega. Primero reúno los detalles de tu proyecto, tus metas y tu público. Luego creo wireframes y prototipos para validar la dirección antes de desarrollar.'],
    ['¿Puedo pedir cambios cuando el proyecto esté terminado?', 'Sí. Cada proyecto incluye rondas de revisión, y después puedes contratar soporte mensual para ajustes y mejoras.'],
    ['¿Trabajas con startups o negocios pequeños?', 'Claro. Adapto el alcance a la etapa de cada negocio, desde emprendedores hasta empresas establecidas.'],
    ['¿Qué necesitas de mí para empezar?', 'Una conversación inicial sobre tus objetivos, tu marca y referencias que te gusten. Con eso preparo la propuesta.'],
];
?>
<section class="hero wrap" id="inicio">
  <div class="hero-text">
    <p class="eyebrow">Tu visión, mi experiencia</p>
    <h1><span class="g">Soy <?= e($first) ?>,</span> <?= e(cfg('site.headline', 'desarrollador web en República Dominicana')) ?></h1>
    <p class="lead">Diseño y desarrollo productos digitales intuitivos y centrados en las personas, donde la función y la estética trabajan juntas para crear experiencias fluidas.</p>
    <div class="hero-actions">
      <a class="btn" href="#contacto">Empezar</a>
      <a class="play-link" href="<?= url('portafolio') ?>"><span class="play-ring"><?= icon('play', 16) ?></span>Ver mi trabajo</a>
    </div>
  </div>
  <div class="hero-visual">
    <div class="hero-blob" aria-hidden="true"></div>
    <?= $photoHtml('hero-photo', 'Tu foto aquí') ?>
    <div class="badge-years"><strong><?= e(cfg('site.years')) ?></strong><span>Años de<br>experiencia</span></div>
    <div class="badge-clients">
      <h3>Clientes reales</h3>
      <div class="avatars"><span></span><span></span><span></span><span></span><span class="plus">+<?= max(0, $clientCount) ?></span></div>
    </div>
  </div>
</section>

<div class="marquee" aria-hidden="true">
  <div class="marquee-track">
    <?php for ($i = 0; $i < 2; $i++): ?>
      <span>✦ DESARROLLO WEB</span><span>✦ DISEÑO DE APPS</span><span>✦ SISTEMAS UI/UX</span><span>✦ IDENTIDAD DE MARCA</span><span>✦ TIENDAS EN LÍNEA</span>
    <?php endfor; ?>
  </div>
</div>

<section class="section wrap" id="servicios">
  <div class="split-head">
    <div><p class="eyebrow">Mi especialidad</p><h2>Servicios innovadores de <span class="g">diseño y desarrollo</span></h2></div>
    <div><p class="muted">Ofrezco servicios a la medida para ayudarte a crear productos y experiencias digitales excepcionales.</p><a class="btn" href="<?= url('servicios') ?>">Ver todos los servicios</a></div>
  </div>
  <div class="service-grid">
    <?php foreach ($services as $s): ?>
      <a class="card service-card" href="<?= url('servicios/' . $s['slug']) ?>">
        <div class="service-top"><span class="icon-box"><?= icon($s['icon'], 28) ?></span><span class="round-arrow"><?= icon('arrow-up-right', 18) ?></span></div>
        <div><h3><?= e($s['title']) ?></h3><p><?= e($s['short']) ?></p></div>
      </a>
    <?php endforeach; ?>
  </div>
  <p class="center-note">Eleva tu marca con soluciones creativas. <a href="#contacto">¡Hagamos realidad tu visión hoy!</a></p>
</section>

<section class="section wrap about" id="sobre">
  <div class="about-photo"><div class="ring"><?= $photoHtml('about-img', 'Tu foto aquí') ?></div></div>
  <div class="stack">
    <p class="eyebrow">Sobre mí</p>
    <h2>¿Quién es <span class="g"><?= e(cfg('site.name')) ?>?</span></h2>
    <p class="quote">“Ayudo a los negocios a crecer con diseño web creativo y soluciones de desarrollo.”</p>
    <p class="muted">Soy <?= e(mb_strtolower((string)cfg('site.role'))) ?>, apasionado por convertir ideas en experiencias digitales que funcionan, con amor por la creatividad y atención meticulosa al detalle.</p>
    <div class="about-row">
      <div class="stack">
        <div class="contact-line"><?= icon('mail', 30) ?><div><h3>Escríbeme</h3><a href="mailto:<?= e(cfg('site.email')) ?>"><?= e(cfg('site.email')) ?></a></div></div>
        <div class="contact-line"><?= icon('phone', 30) ?><div><h3>Teléfono</h3><a href="tel:<?= e(preg_replace('/[^0-9+]/', '', (string)cfg('site.phone'))) ?>"><?= e(cfg('site.phone')) ?></a></div></div>
      </div>
      <div class="years-box"><div class="card"><strong class="g"><?= e(cfg('site.years')) ?></strong><span>Años de experiencia</span></div><a href="<?= e(cfg('site.cv_url', '#')) ?>">Mi currículum <span class="accent">✦</span></a></div>
    </div>
  </div>
</section>

<section class="section wrap two-col">
  <div class="stack">
    <p class="eyebrow">Mis cifras</p>
    <h2>Datos que quizás <span class="g">no conocías</span></h2>
    <div class="stats"><div><p class="g big">+60%</p><p class="muted">De los proyectos llegan por recomendación de clientes anteriores.</p></div><div><p class="g big">+80%</p><p class="muted">De los clientes renuevan conmigo para una segunda fase.</p></div></div>
  </div>
  <div class="stack facts">
    <p><?= icon('spark', 22, 'accent') ?><span><strong>Soluciones creativas:</strong> cada proyecto empieza con investigación y termina con un sistema listo para crecer junto a tu marca.</span></p>
    <p><?= icon('spark', 22, 'accent') ?><span><strong>Comercio electrónico:</strong> tiendas en línea rápidas, claras y pensadas para convertir visitas en ventas.</span></p>
  </div>
</section>

<section class="section wrap">
  <p class="eyebrow">Mis herramientas</p>
  <h2>Diseñar, desarrollar, entregar: <span class="g">mi equipo esencial</span></h2>
  <div class="tool-grid">
    <?php foreach ($tools as [$n, $sub, $pct, $abbr, $bg]): ?>
      <div class="card tool"><span class="tool-ic" style="background: <?= e($bg) ?>"><?= e($abbr) ?></span><div><h3><?= e($n) ?></h3><p><?= e($sub) ?></p></div><span class="g pct"><?= e($pct) ?></span></div>
    <?php endforeach; ?>
  </div>
</section>

<section class="section wrap" id="portafolio">
  <div class="split-head">
    <div><p class="eyebrow">Mi portafolio</p><h2>Mis proyectos y trabajos <span class="g">más recientes</span></h2></div>
    <div><p class="muted">Del concepto a la entrega, estos trabajos reflejan mi compromiso con soluciones de calidad y alto impacto.</p><a class="btn" href="<?= url('portafolio') ?>">Ver todo el portafolio</a></div>
  </div>
  <?= view('partials/project-grid', ['projects' => $projects]) ?>
  <p class="center-note"><span class="pill-free">Gratis</span> Hagamos juntos algo grandioso. <a href="#contacto">Pide tu cotización gratis</a></p>
</section>

<section class="section wrap">
  <div class="center-head"><p class="eyebrow">Formación y experiencia</p><h2>Base y crecimiento: mi <span class="g">formación y experiencia</span></h2></div>
  <div class="two-col">
    <?php foreach ([['Formación', 'school', [['[Universidad]', 'Licenciatura / Maestría', '20XX - 20XX'], ['[Instituto]', 'Certificación', '20XX - 20XX'], ['[Colegio]', 'Bachillerato', '20XX - 20XX']]], ['Experiencia laboral', 'briefcase', [['Independiente', 'Desarrollador web', '20XX - Hoy'], ['[Empresa]', 'Cargo', '20XX - 20XX'], ['[Empresa]', 'Cargo', '20XX - 20XX']]]] as [$t, $ic, $items]): ?>
      <div class="card timeline">
        <div class="timeline-head"><span class="ring-ic"><?= icon($ic, 22) ?></span><h3><?= e($t) ?></h3></div>
        <?php foreach ($items as [$place, $role, $years]): ?>
          <div class="timeline-row"><div><h4><?= e($place) ?></h4><p><?= e($role) ?></p></div><span class="pill"><?= e($years) ?></span></div>
        <?php endforeach; ?>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<section class="section wrap two-col center-v">
  <?= picture(null, 'Foto de trabajo', 'process-img', 'Foto de trabajo') ?>
  <div class="stack">
    <p class="eyebrow">Cómo trabajo</p>
    <h2>El proceso detrás de <span class="g">cada éxito</span></h2>
    <p class="muted">Empiezo entendiendo tu visión, tus metas y tus requisitos, mediante conversaciones colaborativas e investigación.</p>
    <div class="accordion plain">
      <?php foreach ([['1. Descubrimiento y planificación', 'Reunión inicial, objetivos, público y alcance. Sales con un plan y un calendario.'], ['2. Diseño y desarrollo', 'Prototipo para aprobar la dirección y construcción por etapas, con avances que puedes revisar.'], ['3. Entrega y soporte', 'Publicación, capacitación para usar tu panel y acompañamiento posterior.']] as $i => [$q, $a]): ?>
        <details<?= $i === 0 ? ' open' : '' ?>><summary><?= e($q) ?><?= icon('up', 18) ?></summary><p><?= e($a) ?></p></details>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php if ($testimonials): ?>
<section class="section wrap two-col center-v">
  <div class="stack">
    <p class="eyebrow">Opiniones de clientes</p>
    <h2>Lo que dicen <span class="g">de mi trabajo</span></h2>
    <div class="happy"><div class="avatars"><span></span><span></span><span></span></div><div><strong><?= $clientCount ?>+ clientes felices</strong><p class="muted">Trabajo con personas y marcas de todo el país.</p></div></div>
  </div>
  <div class="card testimonial-slider" data-slider>
    <?php foreach ($testimonials as $i => $t): ?>
      <figure class="slide<?= $i === 0 ? ' is-active' : '' ?>"<?= $i === 0 ? '' : ' hidden' ?>>
        <div class="stars" aria-label="<?= (int)$t['rating'] ?> de 5 estrellas"><?= str_repeat('★', max(1, min(5, (int)$t['rating']))) ?></div>
        <blockquote>“<?= e($t['quote']) ?>”</blockquote>
        <figcaption>
          <?php if ($t['photo']): ?><img src="<?= e(upload_url($t['photo'])) ?>" alt="" class="avatar"><?php else: ?><span class="avatar"></span><?php endif; ?>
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
<section class="logos-band" aria-label="Clientes">
  <div class="wrap"><p class="logos-title">Empresas que han confiado en mi trabajo</p></div>
  <div class="logo-carousel">
    <div class="logo-track">
      <?php for ($r = 0; $r < 2; $r++): foreach ($clients as $c): ?>
        <?php $inner = $c['logo'] ? '<img src="' . e(upload_url($c['logo'])) . '" alt="' . ($r ? '' : e($c['name'])) . '" loading="lazy">' : '<span class="logo-text">' . icon('logo', 26) . e($c['name']) . '</span>'; ?>
        <?php if ($c['website']): ?><a class="logo-item" href="<?= e($c['website']) ?>" target="_blank" rel="noopener"<?= $r ? ' tabindex="-1" aria-hidden="true"' : '' ?>><?= $inner ?></a><?php else: ?><div class="logo-item"<?= $r ? ' aria-hidden="true"' : '' ?>><?= $inner ?></div><?php endif; ?>
      <?php endforeach; endfor; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<section class="section wrap">
  <div class="center-head"><p class="eyebrow">Preguntas frecuentes</p><h2>¿Necesitas más información? <span class="g">Aquí la tienes</span></h2></div>
  <div class="faq-layout">
    <div class="card ask-card"><?= icon('headset', 56) ?><h3 class="g">¿Tienes otras preguntas? ¡Pregunta!</h3><p class="muted">Respondo personalmente cada mensaje.</p><a class="btn" href="#contacto">Contáctame ahora</a></div>
    <?= view('partials/faq', ['faqs' => $faqs]) ?>
  </div>
</section>

<?php if ($posts): ?>
<section class="section wrap" id="blog">
  <div class="split-head">
    <div><p class="eyebrow">Último blog</p><h2>Ideas y consejos <span class="g">de diseño</span></h2></div>
    <div><p class="muted">Artículos sobre procesos, herramientas y buenas prácticas para crear mejores productos digitales.</p><a class="btn" href="<?= url('blog') ?>">Ver todo el blog</a></div>
  </div>
  <?= view('partials/post-grid', ['posts' => $posts]) ?>
</section>
<?php endif; ?>

<section class="section wrap two-col center-v contact" id="contacto">
  <div class="stack">
    <p class="eyebrow">Contacto</p>
    <h2>Hablemos de tu <span class="g">próximo proyecto</span></h2>
    <p class="muted">¿Listo para llevar tu proyecto al siguiente nivel? Ya sea un sitio web nuevo, una aplicación o simplemente un consejo, aquí estoy.</p>
    <div class="about-row">
      <div class="stack">
        <div class="contact-line"><span class="grad-ic"><?= icon('pin', 22) ?></span><div><h3>Ubicación</h3><p><?= e(cfg('site.address')) ?></p></div></div>
        <div class="contact-line"><span class="grad-ic"><?= icon('phone', 22) ?></span><div><h3>Teléfono</h3><p><?= e(cfg('site.phone')) ?></p></div></div>
      </div>
      <a class="round-outline" href="mailto:<?= e(cfg('site.email')) ?>">ESCRÍBEME<span><?= icon('arrow-up-right', 20) ?></span>AHORA</a>
    </div>
  </div>
  <form class="card contact-form" method="post" action="<?= url('contacto') ?>">
    <?php foreach ($flash as $f): ?><p class="alert alert-<?= e($f['type']) ?>" role="status"><?= e($f['msg']) ?></p><?php endforeach; ?>
    <p class="muted">Completa el formulario y te responderé pronto para hablar de tu proyecto o resolver tus dudas.</p>
    <?= csrf_field() ?>
    <div class="hp" aria-hidden="true"><label>No llenar<input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
    <div class="form-grid">
      <label>Nombre<input type="text" name="first_name" required maxlength="120" value="<?= e($old['first_name'] ?? '') ?>" placeholder="Tu nombre"></label>
      <label>Apellido<input type="text" name="last_name" maxlength="120" value="<?= e($old['last_name'] ?? '') ?>" placeholder="Tu apellido"></label>
      <label>Correo<input type="email" name="email" required maxlength="190" value="<?= e($old['email'] ?? '') ?>" placeholder="tu@correo.com"></label>
      <label>Teléfono<input type="tel" name="phone" maxlength="60" value="<?= e($old['phone'] ?? '') ?>" placeholder="+1 (809) 000-0000"></label>
    </div>
    <label>Mensaje<textarea name="message" rows="5" required maxlength="5000" placeholder="Cuéntame sobre tu proyecto"><?= e($old['message'] ?? '') ?></textarea></label>
    <button class="btn" type="submit">Enviar mensaje</button>
  </form>
</section>
