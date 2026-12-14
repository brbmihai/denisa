/* Content components - progressive enhancement. Loaded on the journal and articles (inc/profiles.php).
   Without JS: filter chips stay hidden (all articles visible), gallery links open the image. */
(function () {
  'use strict';
  var $ = function (s, r) { return (r || document).querySelector(s); };
  var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };
  var ICON = {
    prev: '<svg class="icon" aria-hidden="true" viewBox="0 0 24 24"><path d="m15 5-7 7 7 7"/></svg>',
    next: '<svg class="icon" aria-hidden="true" viewBox="0 0 24 24"><path d="m9 5 7 7-7 7"/></svg>'
  };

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
