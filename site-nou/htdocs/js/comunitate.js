/* Comunitate — story popups. The popups are CSS :target, so they open and close without JS.
   This only adds what CSS cannot: Esc closes, focus moves into the popup, page behind stays put. */
(function () {
  'use strict';
  function current() {
    var id = location.hash.slice(1);
    var el = id && document.getElementById(id);
    return el && el.classList.contains('story') ? el : null;
  }
  function sync() {
    var open = current();
    document.documentElement.classList.toggle('story-open', !!open);
    if (open) open.focus();
  }
  window.addEventListener('hashchange', sync);
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && current()) { e.preventDefault(); history.back(); }
  });
  sync();
})();
