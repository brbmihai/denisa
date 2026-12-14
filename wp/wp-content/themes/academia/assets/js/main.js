/* Mobile nav toggle (focus trap, Esc, focus return) + dropdown keyboard/touch support. */
(function () {
  var header = document.querySelector('.site-header');
  var toggle = document.querySelector('.nav-toggle');
  var nav = document.getElementById('primary-nav');
  var drops = document.querySelectorAll('.has-dropdown');
  // Desktop nav breakpoint: keep in sync with base.css (@media (min-width: 75em)).
  var DESKTOP = '(min-width:75em)';
  var FOCUSABLE = 'a[href], button:not([disabled]), input, select, textarea, [tabindex]:not([tabindex="-1"])';

  function isOpen() { return !!nav && nav.classList.contains('is-open'); }

  function setMenu(open, returnFocus) {
    if (!toggle || !nav) return;
    nav.classList.toggle('is-open', open);
    header.classList.toggle('menu-open', open);
    toggle.setAttribute('aria-expanded', String(open));
    document.body.style.overflow = open ? 'hidden' : '';
    if (open) {
      var first = nav.querySelector(FOCUSABLE);
      if (first) setTimeout(function () { first.focus(); }, 50);
    } else if (returnFocus) {
      toggle.focus();
    }
  }
  if (toggle) toggle.addEventListener('click', function () { setMenu(toggle.getAttribute('aria-expanded') !== 'true', true); });

  // Focus trap: Tab cycles within the menu + toggle while the mobile menu is open.
  document.addEventListener('keydown', function (e) {
    if (e.key !== 'Tab' || !isOpen() || window.matchMedia(DESKTOP).matches) return;
    var items = Array.prototype.slice.call(nav.querySelectorAll(FOCUSABLE)).filter(function (el) { return el.offsetParent !== null; });
    items.unshift(toggle);
    var firstEl = items[0], lastEl = items[items.length - 1];
    if (e.shiftKey && document.activeElement === firstEl) { e.preventDefault(); lastEl.focus(); }
    else if (!e.shiftKey && document.activeElement === lastEl) { e.preventDefault(); firstEl.focus(); }
    else if (!nav.contains(document.activeElement) && document.activeElement !== toggle) { e.preventDefault(); firstEl.focus(); }
  });

  // Leaving mobile layout while the menu is open: reset it.
  window.matchMedia(DESKTOP).addEventListener && window.matchMedia(DESKTOP).addEventListener('change', function (m) { if (m.matches && isOpen()) setMenu(false, false); });

  function syncExpanded() {
    var mobile = !window.matchMedia(DESKTOP).matches;
    drops.forEach(function (li) {
      var t = li.querySelector('.site-nav__trigger');
      if (t) t.setAttribute('aria-expanded', mobile ? 'true' : String(li.classList.contains('is-open')));
    });
  }

  function setDrop(li, open) {
    li.classList.toggle('is-open', open);
    var t = li.querySelector('.site-nav__trigger');
    if (t) t.setAttribute('aria-expanded', String(open));
  }
  drops.forEach(function (li) {
    var t = li.querySelector('.site-nav__trigger');
    if (!t) return;
    // Trigger-ul e link real și navighează, pe desktop (CSS deschide panoul pe hover)
    // și pe mobil (CSS ține sub-lista deschisă). Nu interceptăm clicul.
    // Doar un trigger care NU e link mai are nevoie de toggle.
    if (!(t.tagName === 'A' && t.getAttribute('href'))) {
      t.addEventListener('click', function (e) {
        e.preventDefault();
        setDrop(li, !li.classList.contains('is-open'));
      });
    }
    li.addEventListener('mouseenter', function () { if (window.matchMedia(DESKTOP).matches) t.setAttribute('aria-expanded', 'true'); });
    li.addEventListener('mouseleave', function () { if (window.matchMedia(DESKTOP).matches) t.setAttribute('aria-expanded', li.classList.contains('is-open') ? 'true' : 'false'); });
    li.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && li.classList.contains('is-open')) { e.stopPropagation(); setDrop(li, false); t.focus(); }
      if (e.key === 'ArrowDown' && document.activeElement === t) { e.preventDefault(); setDrop(li, true); var a = li.querySelector('.site-nav__dropdown a'); if (a) a.focus(); }
    });
  });
  document.addEventListener('click', function (e) {
    if (!window.matchMedia(DESKTOP).matches) return;   // pe mobil nu e nimic de închis
    drops.forEach(function (li) { if (!li.contains(e.target)) setDrop(li, false); });
  });
  document.addEventListener('keydown', function (e) {
    if (e.key !== 'Escape') return;
    var wasOpen = isOpen();
    if (wasOpen) setMenu(false, true);
    drops.forEach(function (li) { setDrop(li, false); });
  });
  syncExpanded();
  window.matchMedia(DESKTOP).addEventListener && window.matchMedia(DESKTOP).addEventListener('change', syncExpanded);
  if (nav) nav.addEventListener('click', function (e) { if (e.target.closest('a') && isOpen()) setMenu(false, false); });
})();

/* Cookie settings: footer buttons reopen Pressidium; the corner icon shows once a choice exists. */
(function () {
  var reopen = document.querySelector('[data-cookie-reopen]');

  function choiceSaved() {
    return document.cookie.indexOf('pressidium_cookie_consent=') !== -1;
  }

  function bannerOpen() {
    var box = document.querySelector('#cm');
    if (!box) {
      return false;
    }
    var style = window.getComputedStyle(box);
    return style.visibility !== 'hidden' && style.display !== 'none' && parseFloat(style.opacity) > 0.05;
  }

  function syncReopen() {
    if (!reopen) {
      return;
    }
    reopen.hidden = !choiceSaved() || bannerOpen();
  }

  document.addEventListener('click', function (event) {
    var button = event.target.closest('[data-pressidium-settings], [data-cc="c-settings"]');
    if (!button || !window.pressidiumCookieConsent || typeof window.pressidiumCookieConsent.showSettings !== 'function') {
      return;
    }
    event.preventDefault();
    window.pressidiumCookieConsent.showSettings(0);
  });

  function revealWhenReady(tries) {
    syncReopen();
    if (reopen && reopen.hidden && choiceSaved() && tries > 0) {
      window.setTimeout(function () { revealWhenReady(tries - 1); }, 150);
    }
  }

  window.addEventListener('pressidium-cookie-consent-accepted', function () {
    revealWhenReady(8);
  });
  window.addEventListener('pressidium-cookie-consent-changed', syncReopen);
  window.addEventListener('load', syncReopen);
  syncReopen();
})();

/* Back to top: the corner button appears after 320px of scroll. */
(function () {
  var top = document.querySelector('[data-back-top]');
  if (!top) {
    return;
  }
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  function sync() {
    top.hidden = (window.pageYOffset || document.documentElement.scrollTop) < 320;
  }
  top.addEventListener('click', function () {
    window.scrollTo({ top: 0, behavior: reduce ? 'auto' : 'smooth' });
  });
  window.addEventListener('scroll', sync, { passive: true });
  sync();
})();
