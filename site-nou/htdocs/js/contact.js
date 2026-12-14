/* contact.js — contact.html only, does not touch js/conversion.js.
   PAGE-CONTRACT.md §8 requires the discussion form to redirect to multumim.html
   on success. js/conversion.js validates, dispatches "conversion:submit" and
   then (after a simulated 900ms round-trip) shows an inline .form-success
   block instead of redirecting. This listener redirects on the same timing;
   the inline success block stays in the markup as a no-JS / fallback state.
   Backend hook: replace this redirect with a real POST once the WordPress
   endpoint exists (see the TODO comment on the form in contact.html). */
(function () {
  'use strict';

  /* ?plan= prefill. js/conversion.js only knows ?drum=; the plan carries the
     package chosen on planuri-de-antrenament.html. Allow-list only — an unknown
     value leaves the select on "Nu știu încă". */
  var PLAN = { basic: 1, advanced: 1, pro: 1 };
  function prefillPlan() {
    var sel = document.getElementById('c-plan');
    if (!sel) return;
    var v;
    try { v = new URLSearchParams(window.location.search).get('plan'); } catch (err) { return; }
    if (!v) return;
    v = v.toLowerCase();
    if (!PLAN[v]) return;
    sel.value = v;
    sel.dispatchEvent(new Event('change', { bubbles: true }));
  }
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', prefillPlan);
  } else {
    prefillPlan();
  }

  document.addEventListener('conversion:submit', function (e) {
    var form = e.target;
    if (!form || !form.matches || !form.matches('[data-form="discussion"]')) return;
    window.setTimeout(function () {
      /* Pe staticul plat pagina de mulțumire e un fișier vecin; sub WordPress
         e /multumim/, iar o cale relativă ar rezolva la /contact/multumim.html.
         Tema expune URL-ul real prin academiaContact.thanksUrl (inc/enqueue.php);
         în lipsa lui rămâne comportamentul staticului. */
      var thanks = (window.academiaContact && window.academiaContact.thanksUrl) || 'multumim.html';
      window.location.href = thanks;
    }, 900);
  });
})();
