// Menú móvil y carrusel de testimonios
(function () {
  var btn = document.querySelector('.menu-btn');
  var nav = document.getElementById('main-nav');
  if (btn && nav) {
    btn.addEventListener('click', function () {
      var open = nav.classList.toggle('open');
      btn.setAttribute('aria-expanded', open ? 'true' : 'false');
      btn.setAttribute('aria-label', open ? 'Cerrar menú' : 'Abrir menú');
    });
    nav.addEventListener('click', function (e) {
      if (e.target.closest('a')) { nav.classList.remove('open'); btn.setAttribute('aria-expanded', 'false'); }
    });
  }

  document.querySelectorAll('[data-slider]').forEach(function (box) {
    var slides = Array.prototype.slice.call(box.querySelectorAll('.slide'));
    if (slides.length < 2) return;
    var i = 0, timer;
    function show(n) {
      slides[i].hidden = true; slides[i].classList.remove('is-active');
      i = (n + slides.length) % slides.length;
      slides[i].hidden = false; slides[i].classList.add('is-active');
    }
    function auto() { clearInterval(timer); timer = setInterval(function () { show(i + 1); }, 7000); }
    box.querySelector('[data-prev]').addEventListener('click', function () { show(i - 1); auto(); });
    box.querySelector('[data-next]').addEventListener('click', function () { show(i + 1); auto(); });
    box.addEventListener('mouseenter', function () { clearInterval(timer); });
    box.addEventListener('mouseleave', auto);
    auto();
  });
})();
