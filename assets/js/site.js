// Menú móvil, scroll suave con resaltado de sección y carrusel de testimonios
(function () {
  var header = document.querySelector('.site-header');
  var btn = document.querySelector('.menu-btn');
  var nav = document.getElementById('main-nav');
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  function closeMenu() {
    if (!nav) return;
    nav.classList.remove('open');
    if (btn) { btn.setAttribute('aria-expanded', 'false'); btn.setAttribute('aria-label', 'Abrir menú'); }
  }
  if (btn && nav) {
    btn.addEventListener('click', function () {
      var open = nav.classList.toggle('open');
      btn.setAttribute('aria-expanded', open ? 'true' : 'false');
      btn.setAttribute('aria-label', open ? 'Cerrar menú' : 'Abrir menú');
    });
  }

  // Desplazamiento suave hasta una sección, descontando la altura del menú fijo
  function scrollToId(id, push) {
    var el = id === 'inicio' ? document.body : document.getElementById(id);
    if (!el) return false;
    var offset = header ? header.offsetHeight + 12 : 0;
    var top = id === 'inicio' ? 0 : el.getBoundingClientRect().top + window.pageYOffset - offset;
    window.scrollTo({ top: Math.max(0, top), behavior: reduce ? 'auto' : 'smooth' });
    if (push) history.pushState(null, '', '#' + id);
    // Mueve el foco a la sección para lectores de pantalla y teclado, sin saltar
    if (id !== 'inicio') {
      if (!el.hasAttribute('tabindex')) el.setAttribute('tabindex', '-1');
      el.focus({ preventScroll: true });
    }
    return true;
  }

  document.addEventListener('click', function (e) {
    var a = e.target.closest('a[href*="#"]');
    if (!a || e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey) return;
    var url = new URL(a.href, location.href);
    if (url.pathname !== location.pathname || url.origin !== location.origin || !url.hash || url.hash === '#') return;
    var id = decodeURIComponent(url.hash.slice(1));
    if (a.classList.contains('skip')) return;
    if (scrollToId(id, true)) { e.preventDefault(); closeMenu(); }
  });

  // Al llegar desde otra página con #seccion: el navegador salta; lo convertimos en scroll suave
  if (location.hash && location.hash.length > 1) {
    var target = decodeURIComponent(location.hash.slice(1));
    if (document.getElementById(target)) {
      window.scrollTo(0, 0);
      window.addEventListener('load', function () { setTimeout(function () { scrollToId(target, false); }, 80); });
    }
  }

  // Resalta en el menú la sección visible (solo en la portada)
  if (document.body.classList.contains('is-home') && nav && 'IntersectionObserver' in window) {
    var links = {};
    nav.querySelectorAll('a[data-section]').forEach(function (a) { links[a.getAttribute('data-section')] = a; });
    var current = null;
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (!en.isIntersecting) return;
        var id = en.target.id;
        if (!links[id] || id === current) return;
        if (current && links[current]) links[current].classList.remove('is-current');
        links[id].classList.add('is-current');
        current = id;
      });
    }, { rootMargin: '-45% 0px -50% 0px' });
    Object.keys(links).forEach(function (id) { var s = document.getElementById(id); if (s) io.observe(s); });
  }


  // ===== Animaciones al hacer scroll =====
  // [data-stagger="tipo"]: cada hijo aparece con ese efecto, uno tras otro (data-step = ms entre cada uno)
  document.querySelectorAll('[data-stagger]').forEach(function (box) {
    var type = box.getAttribute('data-stagger');
    var step = parseInt(box.getAttribute('data-step') || '100', 10);
    Array.prototype.forEach.call(box.children, function (el, i) {
      if (el.hasAttribute('data-reveal') || el.classList.contains('hp') || el.type === 'hidden') return;
      el.setAttribute('data-reveal', type);
      el.style.setProperty('--d', (i * step) + 'ms');
    });
  });
  document.querySelectorAll('[data-stagger-rows]').forEach(function (card) {
    card.querySelectorAll('.timeline-row').forEach(function (row, i) { row.style.setProperty('--d', (250 + i * 110) + 'ms'); });
  });

  function countUp(el) {
    var target = parseFloat(el.getAttribute('data-count'));
    var prefix = el.getAttribute('data-prefix') || '';
    if (reduce || isNaN(target)) return;
    var start = null, dur = 1400;
    function tick(t) {
      if (!start) start = t;
      var p = Math.min(1, (t - start) / dur);
      var eased = 1 - Math.pow(1 - p, 3);
      el.textContent = prefix + Math.round(target * eased);
      if (p < 1) requestAnimationFrame(tick);
    }
    el.textContent = prefix + '0';
    requestAnimationFrame(tick);
  }

  var revealEls = document.querySelectorAll('[data-reveal], [data-stagger-rows]');
  if (!('IntersectionObserver' in window) || reduce) {
    revealEls.forEach(function (el) { el.classList.add('is-visible'); });
  } else {
    // Los efectos con recorte (clip/curtain) ocultan el área del elemento, así que se vigila su contenedor
    var watch = new Map();
    function show(el) {
      el.classList.add('is-visible');
      el.querySelectorAll('[data-count]').forEach(countUp);
      if (el.hasAttribute('data-count')) countUp(el);
    }
    var ro = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (!en.isIntersecting) return;
        (watch.get(en.target) || []).forEach(show);
        ro.unobserve(en.target);
      });
    }, { rootMargin: '0px 0px -8% 0px', threshold: 0.12 });
    revealEls.forEach(function (el) {
      var clipped = /^(clip|curtain)$/.test(el.getAttribute('data-reveal') || '');
      var target = clipped && el.parentElement ? el.parentElement : el;
      if (!watch.has(target)) { watch.set(target, []); ro.observe(target); }
      watch.get(target).push(el);
    });
    // Seguridad: si algo quedó oculto (p. ej. al imprimir o con anclas), se muestra
    window.addEventListener('beforeprint', function () { revealEls.forEach(function (el) { el.classList.add('is-visible'); }); });
  }


  // ===== Carrusel de logos: el logo que pasa por el centro de la pantalla toma color =====
  document.querySelectorAll('[data-logo-focus]').forEach(function (car) {
    var items = car.querySelectorAll('.logo-item');
    if (!items.length) return;
    var running = false;
    function frame() {
      if (!running) return;
      var mid = window.innerWidth / 2, zone = Math.max(110, window.innerWidth * 0.12);
      for (var i = 0; i < items.length; i++) {
        var r = items[i].getBoundingClientRect();
        var c = r.left + r.width / 2;
        items[i].classList.toggle('is-center', Math.abs(c - mid) < zone);
      }
      requestAnimationFrame(frame);
    }
    if ('IntersectionObserver' in window) {
      new IntersectionObserver(function (en) {
        var vis = en[0].isIntersecting;
        if (vis && !running) { running = true; requestAnimationFrame(frame); }
        if (!vis) running = false;
      }).observe(car);
    }
  });

  // Carrusel de testimonios
  document.querySelectorAll('[data-slider]').forEach(function (box) {
    var slides = Array.prototype.slice.call(box.querySelectorAll('.slide'));
    if (slides.length < 2) return;
    var i = 0, timer;
    function show(n) {
      slides[i].hidden = true; slides[i].classList.remove('is-active');
      i = (n + slides.length) % slides.length;
      slides[i].hidden = false; slides[i].classList.add('is-active');
    }
    function auto() { clearInterval(timer); if (!reduce) timer = setInterval(function () { show(i + 1); }, 7000); }
    box.querySelector('[data-prev]').addEventListener('click', function () { show(i - 1); auto(); });
    box.querySelector('[data-next]').addEventListener('click', function () { show(i + 1); auto(); });
    box.addEventListener('mouseenter', function () { clearInterval(timer); });
    box.addEventListener('mouseleave', auto);
    auto();
  });
})();
