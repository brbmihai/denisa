import sys, os; sys.path.insert(0, os.path.dirname(os.path.abspath(__file__)))
from gen_common import *

# ---- 404
p = head('Pagina nu a fost găsită — Denisa Dragomir','Pagina căutată nu există sau a fost mutată. Continuă spre pagina principală, jurnal sau contact.', noindex=True)
p += header() + f'''<main id="main">
<section class="util-hero bg-dark" aria-labelledby="t404">
  <div class="container">
    <p class="section-label">Eroare 404</p>
    <span class="util-hero__num" aria-hidden="true">404</span>
    <h1 id="t404">Am ieșit de pe traseu.</h1>
    <p class="lead">Pagina pe care o cauți nu mai există sau și-a schimbat adresa. Nu-i nimic, ne întoarcem împreună pe potecă.</p>
    <p class="hand hand--light hand--orange" style="--rot:-3deg">se întâmplă și celor mai buni <span class="hand-underline">orienteriști</span></p>
    <div class="util-hero__actions">
      <a class="btn btn--primary" href="index.html">Înapoi acasă</a>
      <a class="btn btn--outline-light" href="components-content.html#jurnal">Citește jurnalul</a>
    </div>
  </div>
</section>
<section class="section bg-paper torn-top" aria-labelledby="t404-links">
  <div class="container">
    <p class="section-label">Poate cauți</p>
    <h2 id="t404-links" class="h2--sm" style="margin: var(--space-3) 0 var(--space-6)">Câteva locuri bune de pornire</h2>
    <div class="link-list">
      <a href="community.html">Academia de alergare {ico('arrow-long')}</a>
      <a href="beginner-running.html">Alergare pentru începători {ico('arrow-long')}</a>
      <a href="ultra-running.html">Trail și competiții {ico('arrow-long')}</a>
      <a href="components-content.html#povesti">Poveștile alergătorilor {ico('arrow-long')}</a>
      <a href="components-content.html#evenimente">Alergări și evenimente {ico('arrow-long')}</a>
      <a href="about.html">Despre Denisa {ico('arrow-long')}</a>
    </div>
  </div>
</section>
</main>
''' + footer()
(ROOT/'404.html').write_text(p)

# ---- multumim
p = head('Mulțumim! — Denisa Dragomir','Mesajul tău a fost trimis. Te contactăm în curând.', noindex=True)
p += header() + f'''<main id="main">
<section class="util-hero bg-dark" aria-labelledby="tty">
  <div class="container">
    <span class="util-hero__check">{ico('check')}</span>
    <h1 id="tty" tabindex="-1">Mulțumim! Te contactăm în curând.</h1>
    <p class="lead">Am primit mesajul tău. Denisa sau cineva din echipă îți răspunde, de regulă în două zile lucrătoare. [interval — de confirmat]</p>
    <p class="hand hand--light" style="--rot:-3deg">între timp, <span class="hand-underline">încalță-te și ieși puțin afară</span></p>
    <div class="util-hero__actions">
      <a class="btn btn--primary" href="index.html">Înapoi acasă</a>
      <a class="btn btn--outline-light" href="community.html">Descoperă Academia</a>
    </div>
  </div>
</section>
<section class="section bg-paper torn-top" aria-labelledby="tty-next">
  <div class="container">
    <p class="section-label">Ce urmează</p>
    <h2 id="tty-next" class="h2--sm" style="margin: var(--space-3) 0 var(--space-7)">Trei pași până la prima discuție</h2>
    <ol class="steps-next">
      <li><h3>Citim mesajul</h3><p>Ne uităm cu atenție la ce ne-ai scris despre experiența ta și despre obiectiv.</p></li>
      <li><h3>Îți răspundem</h3><p>Primești un mesaj cu câteva întrebări sau cu propunerea unui moment de discuție.</p></li>
      <li><h3>Vorbim despre alergare</h3><p>Fără presiune și fără obligații. Hotărăști apoi dacă și cum continuăm.</p></li>
    </ol>
  </div>
</section>
<section class="section bg-paper-alt" aria-labelledby="tty-read">
  <div class="container">
    <div class="related__head"><h2 id="tty-read" class="h2--sm">Până atunci, citește</h2><a class="link-arrow" href="components-content.html#jurnal">Tot jurnalul {ARROW}</a></div>
    <div class="journal-grid" style="grid-template-columns: repeat(auto-fit, minmax(260px, 1fr))">
{journal_card(*ARTICLES[0], variant='compact')}
{journal_card(*ARTICLES[1], variant='compact')}
{journal_card(*ARTICLES[4], variant='compact')}
    </div>
  </div>
</section>
</main>
''' + footer()
(ROOT/'multumim.html').write_text(p)
