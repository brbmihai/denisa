/* Reveal la scroll pentru secțiunile din <main>.
   Se încarcă NEDEFERIT, în <head>: clasa .reveal-on ajunge pe <html> înainte de
   prima randare, deci nu există licărire. Dacă scriptul nu rulează, clasa lipsește
   și CSS-ul nu ascunde nimic - pagina rămâne întreagă.

   Marcarea se face din JS, pe selectori structurali, ca să nu avem atribute de
   animație în cele 9 pagini de markup. Hero-urile sunt excluse: sunt deasupra
   pliului, iar fotografia de hero e elementul LCP și nu se ascunde niciodată. */
(function () {
  var root = document.documentElement;
  var reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (reduced || !('IntersectionObserver' in window)) return;
  root.classList.add('reveal-on');

  var STEP = 80;        // decalaj între frații dintr-un grup
  var MAX_STEPS = 4;    // peste 4 pași cascada devine așteptare, nu ritm
  var GROUP = /(grid|list|cards|paths|stats|steps|benefits|masonry|faq)\b/;
  // Hero-urile sunt deasupra pliului: fotografia lor e LCP și nu se ascunde.
  var SKIP_SECTION = /hero/;
  // Straturi decorative: fundaluri absolute, bandă adezivă, spirala caietului, traseul punctat.
  var SKIP_CHILD = /__img|__shade|__coil|visually-hidden|skip-link|(^|\s)(tape|trail)(\s|$)/;

  function isGroup(el) {
    var t = el.tagName;
    if (t === 'UL' || t === 'OL') return el.childElementCount > 1;
    return GROUP.test(el.className || '') && el.childElementCount > 1;
  }

  function kind(el) {
    if (el.classList.contains('hand')) return 'hand';
    if (el.tagName === 'FIGURE' || el.querySelector(':scope > picture, :scope > img')) return 'media';
    return '';
  }

  function mark(el, i, out) {
    if (!el || el.hasAttribute('data-reveal')) return;
    if (SKIP_CHILD.test(el.className || '')) return;
    el.setAttribute('data-reveal', kind(el));
    el.setAttribute('data-reveal-i', String(Math.min(i, MAX_STEPS)));
    out.push(el);
  }

  function collect() {
    var units = [];
    var sections = document.querySelectorAll('main > section, main > div > section');
    Array.prototype.forEach.call(sections, function (section) {
      if (SKIP_SECTION.test(section.className || '')) return;
      var holder = section.querySelector(':scope > .container') || section;
      var i = 0;
      Array.prototype.forEach.call(holder.children, function (child) {
        if (SKIP_CHILD.test(child.className || '')) return;
        if (isGroup(child)) {
          var j = 0;
          Array.prototype.forEach.call(child.children, function (item) { mark(item, j++, units); });
          i = 0; // grupul își ține propria cascadă; blocul următor pornește curat
        } else {
          mark(child, i++, units);
        }
      });
    });
    return units;
  }

  function start() {
    var units = collect();
    if (!units.length) { root.classList.remove('reveal-on'); return; }

    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (!entry.isIntersecting) return;
        var el = entry.target;
        io.unobserve(el);
        var delay = parseInt(el.getAttribute('data-reveal-i'), 10) * STEP;
        if (delay > 0) setTimeout(function () { el.classList.add('is-in'); }, delay);
        else el.classList.add('is-in');
      });
    }, { rootMargin: '0px 0px -8% 0px', threshold: 0.06 });

    units.forEach(function (el) { io.observe(el); });

    // Plasă de siguranță: dacă observatorul nu livrează (extensii, bug de browser),
    // după 5s se arată ce e deja în dreptul ecranului. Ce e mai jos rămâne în sistem.
    setTimeout(function () {
      units.forEach(function (el) {
        if (el.classList.contains('is-in')) return;
        if (el.getBoundingClientRect().top < window.innerHeight) el.classList.add('is-in');
      });
    }, 5000);
  }

  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', start);
  else start();
})();
