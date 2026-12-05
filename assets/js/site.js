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
