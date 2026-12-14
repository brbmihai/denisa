/* Conversion components - progressive enhancement, no dependencies.
   Load with <script src="js/conversion.js" defer></script>.
   - Forms [data-form]: validare în browser, preselectare și feedback la trimitere
   - FAQ [data-faq][data-single]: only one <details> open at a time
   - Cookie banner [data-cookie]: choice in localStorage ("cookie-consent"), event "cookie-consent"
   - Sticky mobile CTA [data-sticky-cta]: show after scroll, hide near footer
   Integrarea poate seta detail.submit la o funcție care întoarce o promisiune. */
(function () {
  'use strict';

  var RO = {
    required: 'Completează acest câmp.',
    email: 'Introdu o adresă de email validă, de exemplu nume@domeniu.ro.',
    tel: 'Introdu un număr de telefon valid, de exemplu 0712 345 678.',
    group: 'Alege o variantă pentru a continua.',
    consent: 'Bifează că ai citit și ești de acord cu politica de confidențialitate.',
    select: 'Alege o opțiune din listă.',
    minlength: function (n) { return 'Scrie cel puțin ' + n + ' caractere.'; },
    status: function (n) { return n === 1 ? 'Mai trebuie corectat un câmp. Am mutat cursorul pe el.' : 'Mai trebuie corectate ' + n + ' câmpuri. Am mutat cursorul pe primul.'; }
  };
  var DRUM = { incepator: 1, obiectiv: 1, trail: 1 };
  var uid = 0;

  function qs(s, r) { return (r || document).querySelector(s); }
  function qsa(s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); }
  function store(op, key, val) {
    try { return op === 'get' ? window.localStorage.getItem(key) : op === 'set' ? window.localStorage.setItem(key, val) : window.localStorage.removeItem(key); } catch (e) { return null; }
  }

  /* ------------------------------------------------------------------ FORMS */
  function digits(s) { return (s.match(/\d/g) || []).length; }

  function controlsOf(form) {
    // one entry per field: a control, or a fieldset[data-group] for radio groups
    var out = [], seen = {};
    qsa('input, select, textarea, fieldset[data-group]', form).forEach(function (el) {
      if (el.type === 'hidden' || el.type === 'submit' || el.disabled) return;
      if (el.tagName === 'INPUT' && el.type === 'radio') return; // handled via group
      if (el.tagName === 'INPUT' && el.type === 'radio') return;
      var key = el.name || el.id || ('u' + (uid++));
      if (el.tagName === 'FIELDSET') { out.push(el); return; }
      if (seen[key]) return; seen[key] = 1; out.push(el);
    });
    return out;
  }

  function fieldOf(el) { return el.closest('.field') || el.parentNode; }

  function message(el, form) {
    var d = el.dataset, v;
    if (el.tagName === 'FIELDSET') {
      var radios = qsa('input[type="radio"]', el);
      var req = d.required !== undefined || radios.some(function (r) { return r.required; });
      if (req && !radios.some(function (r) { return r.checked; })) return d.msgRequired || RO.group;
      return '';
    }
    var type = el.type, val = (el.value || '').trim();
    if (type === 'checkbox') {
      return el.required && !el.checked ? (d.msgRequired || (el.closest('.choice--consent') ? RO.consent : RO.required)) : '';
    }
    var required = el.required;
    if (!required && d.requiredIf) { // data-required-if="contact=telefon,whatsapp"
      var parts = d.requiredIf.split('='), other = form.elements[parts[0]];
      var cur = other && (other.value !== undefined ? other.value : '');
      if (other && other.length) { cur = ''; qsa('input[name="' + parts[0] + '"]', form).forEach(function (r) { if (r.checked) cur = r.value; }); }
      required = parts[1].split(',').indexOf(cur) !== -1;
    }
    if (required && !val) return d.msgRequired || (el.tagName === 'SELECT' ? RO.select : RO.required);
    if (!val) return '';
    if (type === 'email') {
      v = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(val);
      if (!v) return d.msgType || RO.email;
    }
    if (type === 'tel') {
      if (!/^[+()\d\s.\-]+$/.test(val) || digits(val) < 9 || digits(val) > 15) return d.msgType || RO.tel;
    }
    if (el.minLength > 0 && val.length < el.minLength) return RO.minlength(el.minLength);
    return '';
  }

  function ensureError(el) {
    var f = fieldOf(el), e = qs('.field__error', f);
    if (!e) {
      e = document.createElement('p'); e.className = 'field__error'; e.hidden = true;
      f.appendChild(e);
    }
    if (!e.id) e.id = ((el.id || el.name || 'f' + (uid++)) + '-err');
    return e;
  }

  function setState(el, msg, form) {
    var f = fieldOf(el), err = ensureError(el), isGroup = el.tagName === 'FIELDSET';
    var targets = isGroup ? [el].concat(qsa('input', el)) : [el];
    targets.forEach(function (t) {
      if (t.dataset.base === undefined) t.dataset.base = t.getAttribute('aria-describedby') || '';
      var ids = (t.dataset.base ? t.dataset.base.split(' ') : []);
      if (msg) { if (!ids.includes(err.id)) ids.push(err.id); t.setAttribute('aria-invalid', 'true'); }
      else t.removeAttribute('aria-invalid');
      if (ids.length) t.setAttribute('aria-describedby', ids.join(' ')); else t.removeAttribute('aria-describedby');
    });
    f.classList.toggle('is-invalid', !!msg);
    f.classList.toggle('is-valid', !msg && !isGroup && el.type !== 'checkbox' && !!(el.value || '').trim() && (el.required || el.dataset.requiredIf !== undefined || el.type === 'email' || el.type === 'tel'));
    err.textContent = msg; err.hidden = !msg;
  }

  function validateOne(el, form) { var m = message(el, form); setState(el, m, form); return !m; }

  function focusTarget(el) { return el.tagName === 'FIELDSET' ? (qs('input:checked', el) || qs('input', el)) : el; }

  function formData(form) {
    var o = {};
    qsa('input, select, textarea', form).forEach(function (el) {
      if (!el.name || el.disabled) return;
      if ((el.type === 'radio' || el.type === 'checkbox') && !el.checked) return;
      o[el.name] = el.value;
    });
    return o;
  }

  function prefill(form) {
    if (form.dataset.prefill === 'off') return;
    var p;
    try { p = new URLSearchParams(window.location.search).get('drum'); } catch (e) { p = null; }
    if (!p || !DRUM[p]) return;
    var r = qs('input[type="radio"][name="drum"][value="' + p + '"]', form);
    if (r) { r.checked = true; r.dispatchEvent(new Event('change', { bubbles: true })); }
  }

  function showSuccess(form) {
    var wrap = form.closest('.form-wrap') || form.parentNode;
    var ok = qs('[data-success]', wrap);
    if (!ok) return;
    form.hidden = true; ok.hidden = false;
    ok.focus({ preventScroll: false });
  }

  function initForm(form) {
    form.setAttribute('novalidate', '');
    var status = qs('.form__status', form);
    var btn = qs('[type="submit"]', form);
    var busy = false, touched = false;
    prefill(form);

    // live validation: after blur (or after first failed submit) re-check on input/change
    form.addEventListener('focusout', function (e) {
      var t = e.target; if (!t.matches || !t.matches('input, select, textarea')) return;
      if (t.type === 'radio') return;
      if (t.type === 'checkbox' && !touched) return;
      if (t.value !== '' || touched || t.dataset.dirty) validateOne(t, form);
    });
    form.addEventListener('input', function (e) { var t = e.target; if (t.matches('input, textarea, select')) { t.dataset.dirty = '1'; if (t.getAttribute('aria-invalid') === 'true') validateOne(t, form); } });
    form.addEventListener('change', function (e) {
      var t = e.target;
      if (t.type === 'radio') {
        var g = t.closest('fieldset[data-group]'); if (g && g.getAttribute('aria-invalid') === 'true') validateOne(g, form);
        // contact preference can make phone mandatory
        var dep = qs('[data-required-if]', form); if (dep && touched) validateOne(dep, form);
      } else if (t.matches('select, input[type="checkbox"]') && (touched || t.dataset.dirty)) validateOne(t, form);
    });

    function setBusy(pending, label) {
      busy = pending;
      if (!btn) return;
      var text = qs('.btn__label', btn);
      if (label && text) text.textContent = label;
      btn.classList.toggle('is-loading', pending);
      if (pending) {
        btn.setAttribute('aria-busy', 'true');
        btn.setAttribute('aria-disabled', 'true');
      } else {
        btn.removeAttribute('aria-busy');
        btn.removeAttribute('aria-disabled');
      }
    }

    form.addEventListener('submit', async function (e) {
      if (busy) { e.preventDefault(); return; }
      touched = true;
      var bad = controlsOf(form).filter(function (el) { return !validateOne(el, form); });
      if (bad.length) {
        e.preventDefault();
        if (status) { status.textContent = RO.status(bad.length); status.classList.add('is-error'); }
        var t = focusTarget(bad[0]); t.focus();
        try { t.scrollIntoView({ block: 'center', behavior: 'smooth' }); } catch (x) {}
        return;
      }
      if (status) { status.textContent = ''; status.classList.remove('is-error'); }

      var detail = { data: formData(form) };
      var submit = new CustomEvent('conversion:submit', { bubbles: true, cancelable: true, detail: detail });
      if (!form.dispatchEvent(submit)) { e.preventDefault(); return; }
      if (form.hasAttribute('data-async-submit') && !detail.submit) return;

      e.preventDefault();
      var label = btn && qs('.btn__label', btn);
      var defaultLabel = label && label.textContent;
      setBusy(true, detail.pendingLabel);
      if (!detail.submit) {
        window.setTimeout(function () {
          setBusy(false);
          showSuccess(form);
        }, 900);
        return;
      }

      try {
        var result = await detail.submit();
        if (result && result.redirect) {
          showSuccess(form);
          window.location.assign(result.redirect);
        }
      } catch (error) {
        if (status) {
          status.textContent = error.message;
          status.classList.add('is-error');
          status.focus();
        }
      } finally {
        setBusy(false, defaultLabel);
      }
    });

    // "send another" / reset
    var wrap = form.closest('.form-wrap') || form.parentNode;
    qsa('[data-form-reset]', wrap).forEach(function (b) {
      b.addEventListener('click', function () {
        form.reset(); touched = false;
        qsa('.field', form).forEach(function (f) { f.classList.remove('is-invalid', 'is-valid'); });
        qsa('[aria-invalid]', form).forEach(function (el) { el.removeAttribute('aria-invalid'); });
        qsa('.field__error', form).forEach(function (el) { el.hidden = true; el.textContent = ''; });
        qsa('[data-dirty]', form).forEach(function (el) { delete el.dataset.dirty; });
        if (status) { status.textContent = ''; status.classList.remove('is-error'); }
        var ok = qs('[data-success]', wrap); if (ok) ok.hidden = true;
        form.hidden = false; prefill(form);
        var first = qs('input:not([type="hidden"]), select, textarea', form); if (first) first.focus();
      });
    });
  }

  /* -------------------------------------------------------------------- FAQ */
  function initFaq(box) {
    if (box.hasAttribute('data-single') === false) return;
    var items = qsa('details', box);
    items.forEach(function (d) {
      d.addEventListener('toggle', function () {
        if (d.open) items.forEach(function (o) { if (o !== d) o.open = false; });
      });
    });
  }

  /* ----------------------------------------------------------------- COOKIES */
  var CK = 'cookie-consent';
  function readConsent() { var r = store('get', CK); try { return r ? JSON.parse(r) : null; } catch (e) { return null; } }
  function saveConsent(banner, analytics, marketing) {
    var c = { v: 1, necessary: true, analytics: !!analytics, marketing: !!marketing, ts: new Date().toISOString() };
    store('set', CK, JSON.stringify(c));
    banner.hidden = true;
    document.documentElement.style.removeProperty('--cookie-open');
    document.dispatchEvent(new CustomEvent('cookie-consent', { detail: c }));
  }
  function initCookie(banner) {
    var settings = qs('.cookie__settings', banner), toggle = qs('[data-cookie-settings]', banner);
    var an = qs('[name="cookie-analytics"]', banner), mk = qs('[name="cookie-marketing"]', banner);
    function openSettings(open) {
      if (!settings || !toggle) return;
      settings.hidden = !open; toggle.setAttribute('aria-expanded', String(open));
      toggle.textContent = open ? 'Salvează alegerile' : 'Setări';
      toggle.dataset.mode = open ? 'save' : 'open';
    }
    function show() { banner.hidden = false; openSettings(false); }
    qsa('[data-cookie-accept]', banner).forEach(function (b) { b.addEventListener('click', function () { saveConsent(banner, true, true); }); });
    qsa('[data-cookie-refuse]', banner).forEach(function (b) { b.addEventListener('click', function () { saveConsent(banner, false, false); }); });
    if (toggle) toggle.addEventListener('click', function () {
      if (toggle.dataset.mode === 'save') saveConsent(banner, an && an.checked, mk && mk.checked);
      else { openSettings(true); if (an) an.focus(); }
    });
    banner.addEventListener('keydown', function (e) { if (e.key === 'Escape' && settings && !settings.hidden) { openSettings(false); toggle.focus(); } });
    // reopen from anywhere: <button data-cookie-open>
    qsa('[data-cookie-open]').forEach(function (b) { b.addEventListener('click', function () { show(); var f = qs('button', banner); if (f) f.focus(); }); });
    qsa('[data-cookie-reset]').forEach(function (b) { b.addEventListener('click', function () { store('remove', CK); show(); }); });
    if (banner.getAttribute('data-cookie-auto') !== 'false' && !readConsent()) show();
  }

  /* -------------------------------------------------------------- STICKY CTA */
  function initSticky(bar) {
    bar.setAttribute('data-enhanced', '');
    var hideEls = qsa('[data-sticky-hide], .site-footer'), hidden = 0, past = false;
    function apply() {
      var vis = past && !hidden;
      bar.classList.toggle('is-visible', vis);
      document.documentElement.style.setProperty('--cookie-bottom', vis && !window.matchMedia('(min-width:48em)').matches ? (bar.offsetHeight + 12) + 'px' : '');
    }
    function onScroll() { var p = (window.pageYOffset || document.documentElement.scrollTop) > 320; if (p !== past) { past = p; apply(); } }
    window.addEventListener('scroll', onScroll, { passive: true }); window.addEventListener('resize', apply);
    if ('IntersectionObserver' in window) {
      var io = new IntersectionObserver(function (ents) {
        ents.forEach(function (en) { en.target.__v = en.isIntersecting; });
        hidden = hideEls.some(function (x) { return x.__v; }) ? 1 : 0; apply();
      });
      hideEls.forEach(function (x) { io.observe(x); });
    }
    onScroll(); apply();
  }

  function init() {
    qsa('form[data-form]').forEach(initForm);
    qsa('[data-faq]').forEach(initFaq);
    qsa('[data-cookie]').forEach(initCookie);
    qsa('[data-sticky-cta]').forEach(initSticky);
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init); else init();
})();
