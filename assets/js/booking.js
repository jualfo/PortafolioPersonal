/* Calendario de citas: los horarios y las reservas vienen de las Reservas de Matrix (vía /cita). */
(() => {
  const root = document.querySelector('[data-booking]');
  if (!root) return;
  const endpoint = root.dataset.endpoint;
  const TZ = 'America/Santo_Domingo';
  const $ = (s) => root.querySelector(s);
  const views = [...root.querySelectorAll('[data-bk-view]')];
  const show = (name) => views.forEach((v) => (v.hidden = v.dataset.bkView !== name));
  const MONTHS = ['enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'];
  let data = null, month = '', day = null, start = null, loaded = false;

  const time = (iso) => new Date(iso).toLocaleTimeString('es-DO', { timeZone: TZ, hour: 'numeric', minute: '2-digit' });
  const longDay = (d) => new Date(`${d}T12:00:00Z`).toLocaleDateString('es-DO', { weekday: 'long', day: 'numeric', month: 'long', timeZone: 'UTC' });
  const cap = (s) => s.charAt(0).toUpperCase() + s.slice(1);

  function load() {
    if (loaded) return;
    loaded = true;
    fetch(`${endpoint}/horarios`, { headers: { Accept: 'application/json' } })
      .then((r) => r.json().then((j) => ({ ok: r.ok, j })))
      .then(({ ok, j }) => {
        if (!ok || !j.slots) throw new Error(j.error || 'No se pudo cargar el calendario.');
        data = j;
        const days = Object.keys(j.slots).sort();
        if (!days.length) throw new Error('No hay horarios libres en los próximos días. Escríbeme por WhatsApp o por el formulario y coordinamos.');
        month = days[0].slice(0, 7);
        $('[data-bk-duration]').textContent = j.durationMin;
        render();
        pickDay(days[0]);
        show('pick');
      })
      .catch((e) => { $('[data-bk-view="error"]').textContent = e.message; show('error'); });
  }

  function render() {
    const [y, m] = month.split('-').map(Number);
    $('[data-bk-month]').textContent = `${cap(MONTHS[m - 1])} ${y}`;
    const first = new Date(Date.UTC(y, m - 1, 1));
    const lead = (first.getUTCDay() + 6) % 7;
    const count = new Date(Date.UTC(y, m, 0)).getUTCDate();
    const box = $('[data-bk-days]');
    box.innerHTML = '';
    for (let i = 0; i < lead; i++) box.appendChild(document.createElement('span'));
    for (let d = 1; d <= count; d++) {
      const iso = `${month}-${String(d).padStart(2, '0')}`;
      const b = document.createElement('button');
      b.type = 'button';
      b.textContent = d;
      const free = (data.slots[iso] || []).length > 0;
      b.disabled = !free;
      b.className = 'bk-day' + (free ? ' is-free' : '') + (iso === day ? ' is-active' : '') + (iso === data.today ? ' is-today' : '');
      if (free) b.setAttribute('aria-label', `${longDay(iso)}, ${data.slots[iso].length} horarios`);
      b.addEventListener('click', () => pickDay(iso));
      box.appendChild(b);
    }
    const months = Object.keys(data.slots).map((d) => d.slice(0, 7));
    $('[data-bk-prev]').disabled = month <= months.sort()[0];
    $('[data-bk-next]').disabled = month >= months.sort().at(-1);
  }

  function pickDay(iso) {
    day = iso;
    render();
    $('[data-bk-day-title]').textContent = cap(longDay(iso));
    const box = $('[data-bk-slots]');
    box.innerHTML = '';
    (data.slots[iso] || []).forEach((s) => {
      const b = document.createElement('button');
      b.type = 'button';
      b.className = 'bk-slot';
      b.textContent = time(s);
      b.addEventListener('click', () => {
        start = s;
        $('[data-bk-chosen]').textContent = `${cap(longDay(iso))} · ${time(s)} (${data.durationMin} min)`;
        $('[data-bk-form-error]').hidden = true;
        show('form');
        root.querySelector('input[name="name"]').focus();
      });
      box.appendChild(b);
    });
  }

  const shift = (n) => {
    const [y, m] = month.split('-').map(Number);
    month = new Date(Date.UTC(y, m - 1 + n, 1)).toISOString().slice(0, 7);
    render();
  };
  $('[data-bk-prev]').addEventListener('click', () => shift(-1));
  $('[data-bk-next]').addEventListener('click', () => shift(1));
  $('[data-bk-back]').addEventListener('click', () => show('pick'));

  const form = $('.bk-form');
  form.addEventListener('submit', (e) => {
    e.preventDefault();
    const err = $('[data-bk-form-error]');
    const f = new FormData(form);
    const name = String(f.get('name') || '').trim(), email = String(f.get('email') || '').trim();
    if (name.length < 2 || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
      err.textContent = 'Escribe tu nombre y un correo válido.';
      err.hidden = false;
      return;
    }
    const btn = $('[data-bk-submit]');
    btn.disabled = true;
    btn.textContent = 'Reservando…';
    fetch(endpoint, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
      body: JSON.stringify({ token: data.token, start, name, email, phone: f.get('phone') || '', notes: f.get('notes') || '', website: f.get('website') || '' }),
    })
      .then((r) => r.json().then((j) => ({ ok: r.ok, j })))
      .then(({ ok, j }) => {
        if (!ok || !j.ok) {
          const fe = j.fieldErrors ? Object.values(j.fieldErrors).filter(Boolean).join(' ') : '';
          throw new Error(fe || j.error || 'No se pudo reservar.');
        }
        const w = j.when ? cap(j.when).replace(/\.?$/, '. ') : '';
        $('[data-bk-done-text]').textContent = `${w}Te envié la confirmación a ${email}.`;
        show('done');
        if (typeof window.gtag === 'function') window.gtag('event', 'cita_reservada');
      })
      .catch((e2) => {
        err.textContent = e2.message;
        err.hidden = false;
        if (/ocupar|ocupó/.test(e2.message)) { loaded = false; setTimeout(load, 300); }
      })
      .finally(() => { btn.disabled = false; btn.textContent = 'Confirmar cita'; });
  });

  // Se carga al acercarse a la sección (no retrasa la carga de la página)
  if ('IntersectionObserver' in window) {
    const io = new IntersectionObserver((es) => { if (es.some((x) => x.isIntersecting)) { io.disconnect(); load(); } }, { rootMargin: '400px' });
    io.observe(root);
  } else load();
  document.querySelectorAll('a[href$="#agendar"]').forEach((a) => a.addEventListener('click', load));
})();
