/* Dubai Pergola — progressive enhancement only. The site works fully without JS. */
(function () {
  'use strict';
  var d = document;
  d.documentElement.classList.add('js');

  // Sticky header state
  var header = d.querySelector('[data-header]');
  var onScroll = function () { header && header.classList.toggle('is-scrolled', window.scrollY > 40); };
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();

  // Mobile menu
  var burger = d.querySelector('[data-burger]');
  if (burger && header) {
    burger.addEventListener('click', function () {
      var open = header.classList.toggle('is-open');
      burger.setAttribute('aria-expanded', open ? 'true' : 'false');
      d.body.style.overflow = open ? 'hidden' : '';
    });
    var mega = d.querySelector('.has-mega > a');
    mega && mega.addEventListener('click', function (e) {
      if (window.innerWidth <= 960) { e.preventDefault(); this.parentNode.classList.toggle('is-expanded'); }
    });
  }

  // Reveal on scroll
  var items = d.querySelectorAll('.reveal');
  if ('IntersectionObserver' in window) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) { if (en.isIntersecting) { en.target.classList.add('is-in'); io.unobserve(en.target); } });
    }, { rootMargin: '0px 0px -8% 0px' });
    items.forEach(function (el) { io.observe(el); });
  } else { items.forEach(function (el) { el.classList.add('is-in'); }); }

  // Tabs (roof picker) with keyboard support
  d.querySelectorAll('[data-tabs]').forEach(function (wrap) {
    var tabs = [].slice.call(wrap.querySelectorAll('[role="tab"]'));
    var select = function (t) {
      tabs.forEach(function (x) {
        var on = x === t;
        x.setAttribute('aria-selected', on); x.tabIndex = on ? 0 : -1;
        d.getElementById(x.getAttribute('aria-controls')).hidden = !on;
      });
    };
    tabs.forEach(function (t, i) {
      t.addEventListener('click', function () { select(t); });
      t.addEventListener('keydown', function (e) {
        var n = e.key === 'ArrowRight' ? 1 : e.key === 'ArrowLeft' ? -1 : 0;
        if (n) { var nx = tabs[(i + n + tabs.length) % tabs.length]; select(nx); nx.focus(); }
      });
    });
  });

  // Gallery filter
  d.querySelectorAll('[data-filter-group]').forEach(function (g) {
    g.addEventListener('click', function (e) {
      var b = e.target.closest('[data-filter]'); if (!b) return;
      g.querySelectorAll('.chip').forEach(function (c) { c.classList.toggle('is-active', c === b); });
      var f = b.getAttribute('data-filter');
      d.querySelectorAll('.masonry-item').forEach(function (it) { it.hidden = f !== '*' && it.getAttribute('data-cat') !== f; });
    });
  });

  // Lightbox
  d.addEventListener('click', function (e) {
    var a = e.target.closest('[data-lightbox]'); if (!a) return;
    e.preventDefault();
    var box = d.createElement('div');
    box.className = 'lightbox'; box.setAttribute('role', 'dialog'); box.setAttribute('aria-modal', 'true');
    var img = d.createElement('img'); img.src = a.href; img.alt = a.getAttribute('data-caption') || '';
    var cap = d.createElement('p'); cap.textContent = img.alt;
    var close = d.createElement('button'); close.type = 'button'; close.setAttribute('aria-label', 'Close'); close.textContent = '×';
    box.append(img, cap, close); d.body.appendChild(box); close.focus();
    var shut = function () { box.remove(); d.removeEventListener('keydown', esc); a.focus(); };
    var esc = function (ev) { if (ev.key === 'Escape') shut(); };
    box.addEventListener('click', function (ev) { if (ev.target !== img) shut(); });
    d.addEventListener('keydown', esc);
  });

  // UTM capture for lead attribution
  try {
    var p = new URLSearchParams(location.search), utm = [];
    ['utm_source', 'utm_medium', 'utm_campaign', 'gclid'].forEach(function (k) { if (p.get(k)) utm.push(k + '=' + p.get(k)); });
    if (utm.length) sessionStorage.setItem('dp_utm', utm.join('&'));
    var stored = sessionStorage.getItem('dp_utm');
    if (stored) d.querySelectorAll('[data-utm]').forEach(function (i) { i.value = stored; });
  } catch (err) { /* storage unavailable */ }

  // Lead forms: inline validation + AJAX submit with graceful fallback
  d.querySelectorAll('[data-lead-form]').forEach(function (form) {
    form.addEventListener('submit', function (e) {
      var err = form.querySelector('[data-form-error]');
      var name = form.elements.name, phone = form.elements.phone, email = form.elements.email;
      var msg = '';
      [name, phone, email].forEach(function (i) { i && i.classList.remove('is-invalid'); });
      if (!name.value.trim()) { msg = 'Please tell us your name.'; name.classList.add('is-invalid'); }
      else if (!phone.value.trim() && !email.value.trim()) { msg = 'Please give a phone number or an email address.'; phone.classList.add('is-invalid'); }
      if (msg) { e.preventDefault(); err.textContent = msg; err.hidden = false; return; }
      if (!window.fetch || !window.FormData) return;
      e.preventDefault();
      var btn = form.querySelector('[type="submit"]'); btn.disabled = true; btn.textContent = 'Sending…';
      fetch(form.action, { method: 'POST', body: new FormData(form), headers: { Accept: 'application/json' }, credentials: 'same-origin' })
        .then(function (r) { return r.json(); })
        .then(function (j) {
          if (j.ok) { window.gtag && gtag('event', 'generate_lead'); location.href = j.redirect; return; }
          err.textContent = j.error || 'Something went wrong. Please try WhatsApp.'; err.hidden = false;
          btn.disabled = false; btn.textContent = 'Try again';
        })
        .catch(function () { form.submit(); });
    });
  });

  // Click tracking for calls / WhatsApp (only if GA is configured)
  d.addEventListener('click', function (e) {
    var t = e.target.closest('[data-track]');
    if (t && window.gtag) gtag('event', 'contact_click', { method: t.getAttribute('data-track') });
  });
})();
