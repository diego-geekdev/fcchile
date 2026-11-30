/* First Coffee — movimiento de las páginas internas (La empresa, Ficha, Manual, Servicio, Brochures).
   No se carga en la portada (esa usa main.js). Respeta «reducir movimiento» del sistema. */
(function () {
  const $ = (s, r = document) => r.querySelector(s), $$ = (s, r = document) => [...r.querySelectorAll(s)];
  const html = document.documentElement;
  const RM = matchMedia('(prefers-reduced-motion: reduce)').matches;
  const clamp = (v, a, b) => Math.min(b, Math.max(a, v));
  if (!RM) html.classList.add('anim');

  /* Scroll suave */
  let lenis = null;
  if (window.Lenis && !RM) { try { lenis = new Lenis({ lerp: .11, smoothWheel: true }); } catch (e) { lenis = null; } }
  function goTo(el) {
    if (!el) return;
    if (lenis) lenis.scrollTo(el, { offset: -96 }); else el.scrollIntoView({ behavior: RM ? 'auto' : 'smooth', block: 'start' });
  }

  /* Menú móvil */
  const menu = $('#menu'), menuBtn = $('#menuBtn');
  function closeMenu() { if (!menu || menu.hidden) return; menu.hidden = true; menuBtn.setAttribute('aria-expanded', 'false'); if (lenis) lenis.start(); menuBtn.focus({ preventScroll: true }); }
  if (menu && menuBtn) {
    menuBtn.addEventListener('click', () => { menu.hidden = false; menuBtn.setAttribute('aria-expanded', 'true'); if (lenis) lenis.stop(); $('#menuClose').focus(); });
    $('#menuClose').addEventListener('click', closeMenu);
    addEventListener('keydown', e => { if (e.key === 'Escape') closeMenu(); });
  }

  /* Anclas internas con scroll suave */
  document.addEventListener('click', e => {
    const a = e.target.closest('a[href*="#"]'); if (!a) return;
    const u = new URL(a.href, location.href);
    if (u.pathname !== location.pathname || u.hash.length < 2) return;
    const el = document.getElementById(decodeURIComponent(u.hash.slice(1))); if (!el) return;
    e.preventDefault(); closeMenu(); goTo(el); history.replaceState(null, '', u.hash);
  });

  /* Título: entra palabra por palabra */
  requestAnimationFrame(() => html.classList.add('ready'));

  /* Índice «En esta página» (si hay 3 o más secciones) */
  const cuerpo = $('.pagina-cuerpo'), toc = $('#paginaToc');
  const slug = t => t.toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g, '').replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '');
  const h2s = cuerpo ? $$('h2', cuerpo) : [];
  let tocLinks = [];
  if (toc && h2s.length >= 3) {
    const ol = document.createElement('ol');
    h2s.forEach((h, i) => {
      if (!h.id) { let id = slug(h.textContent) || 'seccion-' + i; while (document.getElementById(id)) id += '-' + i; h.id = id; }
      const li = document.createElement('li'), a = document.createElement('a');
      a.href = '#' + h.id; a.textContent = h.textContent; a.style.setProperty('--i', i);
      li.appendChild(a); ol.appendChild(li); tocLinks.push([h, a]);
    });
    toc.querySelector('.toc-lista').appendChild(ol); toc.hidden = false;
    document.querySelector('.pagina-layout').classList.add('con-toc');
  }

  /* Aparición al bajar */
  const bloques = cuerpo ? [...cuerpo.children].filter(el => el.tagName !== 'SCRIPT') : [];
  const extras = $$('.pagina-sig, .pagina-cta');
  const animar = [...bloques, ...extras];
  if (!RM && 'IntersectionObserver' in window) {
    animar.forEach(el => { if (el.getBoundingClientRect().top > innerHeight * .92) el.classList.add('pv'); });
    $$('.fc-tabla tbody tr').forEach((tr, i) => tr.style.setProperty('--d', (i % 12) * 45 + 'ms'));
    $$('.fc-lista li, .fc-pasos li, .fc-aviso li').forEach(li => { const n = [...li.parentElement.children].indexOf(li); li.style.setProperty('--d', n * 60 + 'ms'); });
    const io = new IntersectionObserver(es => es.forEach(e => {
      if (!e.isIntersecting) return;
      e.target.classList.add('in'); io.unobserve(e.target);
      $$('[data-cuenta]', e.target).forEach(contar);
      $$('.fc-bar', e.target).forEach(b => b.classList.add('in'));
    }), { rootMargin: '0px 0px -10% 0px' });
    animar.forEach(el => io.observe(el));
  } else {
    animar.forEach(el => el.classList.add('in'));
  }

  /* Cifras que cuentan hacia arriba (.fc-cifras b) */
  function prepararCifras() {
    $$('.fc-cifras b').forEach(b => {
      const t = b.textContent.trim(), m = t.match(/^(\D*?)(\d[\d.]*(?:,\d+)?)(.*)$/);
      if (!m) return;
      const dec = (m[2].split(',')[1] || '').length, n = parseFloat(m[2].replace(/\./g, '').replace(',', '.'));
      if (!isFinite(n) || n === 0) return;
      b.dataset.cuenta = n; b.dataset.pre = m[1]; b.dataset.suf = m[3]; b.dataset.dec = dec; b.dataset.miles = /\d\.\d{3}/.test(m[2]) ? '1' : '';
      if (!RM) b.textContent = m[1] + '0' + m[3];
    });
  }
  function fmt(v, dec, miles) { return Number(v).toLocaleString('es-CL', { minimumFractionDigits: dec, maximumFractionDigits: dec, useGrouping: !!miles || v >= 10000 }); }
  function contar(b) {
    if (b.dataset.hecho) return; b.dataset.hecho = 1;
    const to = +b.dataset.cuenta, dec = +b.dataset.dec, t0 = performance.now(), d = 1300;
    (function paso(now) {
      const p = clamp((now - t0) / d, 0, 1), e = 1 - Math.pow(1 - p, 3);
      b.textContent = b.dataset.pre + fmt(to * e, dec, b.dataset.miles) + b.dataset.suf;
      if (p < 1) requestAnimationFrame(paso);
    })(t0);
  }
  prepararCifras();

  /* Barras en la tabla de escenarios: cuánto demora cada caso en pagarse */
  $$('.fc-escenarios').forEach(tabla => {
    const celdas = $$('tbody td:nth-child(4)', tabla), vals = celdas.map(td => parseFloat((td.textContent.match(/[\d.,]+/) || ['0'])[0].replace(/\./g, '').replace(',', '.')) || 0);
    const max = Math.max(...vals, 1);
    celdas.forEach((td, i) => { const s = document.createElement('span'); s.className = 'fc-bar'; s.innerHTML = '<i></i>'; s.style.setProperty('--w', (vals[i] / max * 100).toFixed(1) + '%'); s.style.setProperty('--d', i * 120 + 'ms'); td.appendChild(s); });
    if (RM) $$('.fc-bar', tabla).forEach(b => b.classList.add('in'));
  });

  /* Brillo que sigue al mouse en las tarjetas */
  $$('.fc-tarjeta, .pagina-sig a, .fc-aviso').forEach(c => c.addEventListener('pointermove', e => {
    const r = c.getBoundingClientRect(); c.style.setProperty('--mx', (e.clientX - r.left) + 'px'); c.style.setProperty('--my', (e.clientY - r.top) + 'px');
  }));

  /* Calculadora: resalta el resultado cuando cambia */
  $$('.fc-calc [data-o]').forEach(o => new MutationObserver(() => { o.classList.remove('bump'); void o.offsetWidth; o.classList.add('bump'); }).observe(o, { childList: true, characterData: true, subtree: true }));

  /* Cuadro por cuadro: progreso de lectura, cabecera, pasos e índice activo */
  const nav = $('#nav'), prog = $('#progress span'), pasos = $$('.fc-pasos'), deco = $('.pagina-deco');
  let lastY = scrollY;
  function frame(t) {
    if (lenis) lenis.raf(t);
    const y = scrollY, dy = y - lastY; lastY = y;
    const vh = innerHeight, max = document.documentElement.scrollHeight - vh;
    if (prog) prog.style.transform = `scaleX(${max > 0 ? y / max : 0})`;
    if (nav && (!menu || menu.hidden)) { if (y > 140 && dy > 2) nav.classList.add('hide'); else if (dy < -2 || y < 140) nav.classList.remove('hide'); nav.classList.toggle('compact', y > 60); }
    if (deco && !RM) deco.style.transform = `translate3d(0,${y * .25}px,0)`;
    pasos.forEach(ol => {
      const r = ol.getBoundingClientRect(), p = clamp((vh * .62 - r.top) / r.height, 0, 1);
      ol.style.setProperty('--fill', p.toFixed(3));
      [...ol.children].forEach(li => { const lr = li.getBoundingClientRect(); li.classList.toggle('on', lr.top < vh * .62); });
    });
    if (tocLinks.length) {
      let act = tocLinks[0][1];
      tocLinks.forEach(([h, a]) => { if (h.getBoundingClientRect().top < vh * .35) act = a; });
      tocLinks.forEach(([, a]) => a.classList.toggle('act', a === act));
      const p = clamp((vh * .35 - h2s[0].getBoundingClientRect().top) / (cuerpo.getBoundingClientRect().height || 1), 0, 1);
      toc.style.setProperty('--leido', p.toFixed(3));
    }
    requestAnimationFrame(frame);
  }
  requestAnimationFrame(frame);
})();
