/* Content components - progressive enhancement. Load with <script src="js/content.js" defer>.
   Without JS: tabs show every panel, slider is a scrollable snap row, filter chips stay hidden
   (all articles visible), gallery links open the image, counters show their final value. */
(function () {
  'use strict';
  var $ = function (s, r) { return (r || document).querySelector(s); };
  var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };
  var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var ICON = {
    prev: '<svg class="icon" aria-hidden="true" viewBox="0 0 24 24"><path d="m15 5-7 7 7 7"/></svg>',
    next: '<svg class="icon" aria-hidden="true" viewBox="0 0 24 24"><path d="m9 5 7 7-7 7"/></svg>'
  };

  /* ---------- Tabs: .event-tabs (role=tablist / tab / tabpanel) ---------- */
  $$('[data-tabs]').forEach(function (root, n) {
    var list = $('[role="tablist"]', root);
    var tabs = $$('[role="tab"]', list);
    var panels = tabs.map(function (t) { return document.getElementById(t.getAttribute('aria-controls')); });
    if (!list || !tabs.length) return;
    function select(i, focus) {
      tabs.forEach(function (t, j) {
        var on = i === j;
        t.setAttribute('aria-selected', String(on));
        t.tabIndex = on ? 0 : -1;
        if (panels[j]) panels[j].hidden = !on;
      });
      if (focus) tabs[i].focus();
    }
    tabs.forEach(function (t, i) {
      t.addEventListener('click', function () { select(i); });
      t.addEventListener('keydown', function (e) {
        var k = e.key, j = null;
        if (k === 'ArrowRight' || k === 'ArrowDown') j = (i + 1) % tabs.length;
        else if (k === 'ArrowLeft' || k === 'ArrowUp') j = (i - 1 + tabs.length) % tabs.length;
        else if (k === 'Home') j = 0;
        else if (k === 'End') j = tabs.length - 1;
        if (j !== null) { e.preventDefault(); select(j, true); }
      });
    });
    var start = tabs.findIndex(function (t) { return t.getAttribute('aria-selected') === 'true'; });
    select(start < 0 ? 0 : start);
  });

  /* ---------- Slider: .t-slider (scroll-snap row + buttons + live status) ---------- */
  $$('.t-slider').forEach(function (root) {
    var vp = $('.t-slider__viewport', root);
    var slides = $$('.t-slider__slide', root);
    var controls = $('.t-slider__controls', root);
    if (!vp || slides.length < 2 || !controls) return;
    var prev = $('[data-prev]', controls), next = $('[data-next]', controls), status = $('.t-slider__status', controls);
    var dotsBox = $('.t-slider__dots', controls);
    var dots = [];
    controls.hidden = false;
    slides.forEach(function (s, i) {
      s.setAttribute('role', 'group');
      s.setAttribute('aria-roledescription', 'slide');
      s.setAttribute('aria-label', (i + 1) + ' din ' + slides.length);
      if (dotsBox) {
        var b = document.createElement('button');
        b.type = 'button'; b.className = 't-slider__dot';
        b.setAttribute('aria-label', 'Mergi la mărturia ' + (i + 1));
        b.addEventListener('click', function () { go(i); });
        dotsBox.appendChild(b); dots.push(b);
      }
    });
    var current = 0;
    function go(i) {
      i = Math.max(0, Math.min(slides.length - 1, i));
      vp.scrollTo({ left: slides[i].offsetLeft - slides[0].offsetLeft, behavior: reduce ? 'auto' : 'smooth' });
    }
    function update() {
      var x = vp.scrollLeft, best = 0, d = Infinity;
      slides.forEach(function (s, i) { var dd = Math.abs(s.offsetLeft - slides[0].offsetLeft - x); if (dd < d) { d = dd; best = i; } });
      if (vp.scrollLeft + vp.clientWidth >= vp.scrollWidth - 4) best = slides.length - 1;
      current = best;
      if (status) status.textContent = 'Mărturia ' + (best + 1) + ' din ' + slides.length;
      if (prev) prev.disabled = best === 0;
      if (next) next.disabled = best === slides.length - 1;
      dots.forEach(function (b, i) { if (i === best) b.setAttribute('aria-current', 'true'); else b.removeAttribute('aria-current'); });
    }
    var raf;
    vp.addEventListener('scroll', function () { cancelAnimationFrame(raf); raf = requestAnimationFrame(update); }, { passive: true });
    window.addEventListener('resize', update);
    if (prev) prev.addEventListener('click', function () { go(current - 1); });
    if (next) next.addEventListener('click', function () { go(current + 1); });
    vp.addEventListener('keydown', function (e) {
      if (e.key === 'ArrowRight') { e.preventDefault(); go(current + 1); }
      if (e.key === 'ArrowLeft') { e.preventDefault(); go(current - 1); }
    });
    update();
  });

  /* ---------- Journal filter: [data-filter] chips + [data-filter-target] grid ---------- */
  $$('[data-filter]').forEach(function (root) {
    var grid = document.getElementById(root.getAttribute('data-filter'));
    if (!grid) return;
    var chips = $$('[data-cat]', root);
    var status = $('[data-filter-status]', root);
    var cards = $$('.journal-card', grid);
    var empty = $('[data-filter-empty]', grid.parentNode);
    root.hidden = false;
    function apply(cat) {
      var shown = 0;
      cards.forEach(function (c) {
        var ok = cat === 'toate' || c.getAttribute('data-category') === cat;
        c.hidden = !ok;
        if (ok) shown++;
      });
      chips.forEach(function (c) { c.setAttribute('aria-pressed', String(c.getAttribute('data-cat') === cat)); });
      if (empty) empty.hidden = shown > 0;
      if (status) status.textContent = shown === 1 ? '1 articol afișat' : shown + ' articole afișate';
    }
    chips.forEach(function (c) { c.addEventListener('click', function () { apply(c.getAttribute('data-cat')); }); });
    apply('toate');
  });

  /* ---------- Counters: [data-count] ---------- */
  var counters = $$('[data-count]');
  function fmt(n) { return n.toLocaleString('ro-RO'); }
  function run(el) {
    var end = parseFloat(el.getAttribute('data-count')), pre = el.getAttribute('data-prefix') || '', suf = el.getAttribute('data-suffix') || '';
    if (isNaN(end)) return;
    if (reduce) { el.textContent = pre + fmt(end) + suf; return; }
    var t0 = null, dur = 1400;
    function tick(t) {
      if (t0 === null) t0 = t;
      var p = Math.min(1, (t - t0) / dur), e = 1 - Math.pow(1 - p, 3);
      el.textContent = pre + fmt(Math.round(end * e)) + suf;
      if (p < 1) requestAnimationFrame(tick);
    }
    requestAnimationFrame(tick);
  }
  if (counters.length && 'IntersectionObserver' in window) {
    var io = new IntersectionObserver(function (es) {
      es.forEach(function (e) { if (e.isIntersecting) { run(e.target); io.unobserve(e.target); } });
    }, { threshold: .4 });
    counters.forEach(function (c) { io.observe(c); });
  }

  /* ---------- Share: copy link ---------- */
  $$('[data-copy-link]').forEach(function (b) {
    b.addEventListener('click', function () {
      var url = b.getAttribute('data-copy-link') || location.href;
      var done = function () {
        var lab = $('[data-label]', b), old = lab ? lab.textContent : '';
        b.setAttribute('data-copied', 'true'); if (lab) lab.textContent = 'Link copiat';
        setTimeout(function () { b.removeAttribute('data-copied'); if (lab) lab.textContent = old; }, 2000);
      };
      if (navigator.clipboard && navigator.clipboard.writeText) navigator.clipboard.writeText(url).then(done, function () {});
      else done();
    });
  });

  /* ---------- Lightbox: .gallery with <dialog> ---------- */
  var galleries = $$('.gallery');
  if (galleries.length && typeof HTMLDialogElement === 'function') {
    var dlg = document.createElement('dialog');
    dlg.className = 'lightbox';
    dlg.setAttribute('aria-label', 'Galerie foto');
    dlg.innerHTML =
      '<button type="button" class="lightbox__btn lightbox__close" aria-label="Închide galeria"><svg class="icon" aria-hidden="true" viewBox="0 0 24 24"><path d="m5 5 14 14M19 5 5 19"/></svg></button>' +
      '<button type="button" class="lightbox__btn lightbox__prev" aria-label="Fotografia anterioară">' + ICON.prev + '</button>' +
      '<button type="button" class="lightbox__btn lightbox__next" aria-label="Fotografia următoare">' + ICON.next + '</button>' +
      '<figure class="lightbox__fig"><img class="lightbox__img" alt=""><figcaption class="lightbox__cap"></figcaption></figure>' +
      '<div class="lightbox__bar"><span class="lightbox__count" aria-live="polite"></span></div>';
    document.body.appendChild(dlg);
    var img = $('.lightbox__img', dlg), cap = $('.lightbox__cap', dlg), count = $('.lightbox__count', dlg);
    var items = [], idx = 0, opener = null;

    function show(i) {
      idx = (i + items.length) % items.length;
      var a = items[idx], th = $('img', a);
      img.src = a.getAttribute('href');
      img.alt = th ? th.alt : '';
      cap.textContent = a.getAttribute('data-caption') || (th ? th.alt : '');
      count.textContent = (idx + 1) + ' / ' + items.length;
    }
    function open(group, i, trigger) {
      items = $$('.gallery__item', group); opener = trigger;
      show(i);
      dlg.showModal();
      document.body.style.overflow = 'hidden';
      $('.lightbox__close', dlg).focus();
    }
    function close() { if (dlg.open) dlg.close(); }
    dlg.addEventListener('close', function () {
      document.body.style.overflow = '';
      if (opener && document.contains(opener)) opener.focus();
    });
    $('.lightbox__close', dlg).addEventListener('click', close);
    $('.lightbox__prev', dlg).addEventListener('click', function () { show(idx - 1); });
    $('.lightbox__next', dlg).addEventListener('click', function () { show(idx + 1); });
    dlg.addEventListener('click', function (e) { if (e.target === dlg) close(); });  /* click on backdrop; Esc is native */
    dlg.addEventListener('keydown', function (e) {
      if (e.key === 'ArrowLeft') { e.preventDefault(); show(idx - 1); }
      else if (e.key === 'ArrowRight') { e.preventDefault(); show(idx + 1); }
    });
    var sx = null;
    dlg.addEventListener('touchstart', function (e) { sx = e.touches[0].clientX; }, { passive: true });
    dlg.addEventListener('touchend', function (e) {
      if (sx === null) return;
      var dx = e.changedTouches[0].clientX - sx; sx = null;
      if (Math.abs(dx) > 50) show(idx + (dx < 0 ? 1 : -1));
    });
    galleries.forEach(function (g) {
      $$('.gallery__item', g).forEach(function (a, i) {
        a.setAttribute('aria-haspopup', 'dialog');
        a.addEventListener('click', function (e) {
          if (e.metaKey || e.ctrlKey || e.shiftKey) return;
          e.preventDefault(); open(g, i, a);
        });
      });
    });
  }
})();
