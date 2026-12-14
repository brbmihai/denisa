<?php
/**
 * Pagina: Ghid de stil (styleguide viu).
 *
 * Nu e o pagină de marketing: n-are câmpuri SCF, n-are fallback de text -
 * conținutul ei E documentația. Fiecare swatch, fiecare rând de tipografie și
 * fiecare componentă de mai jos e elementul real din tema, cu clasa reală din
 * base.css / conversion.css / content.css, nu o imagine a lui. Regula de bază
 * a portării (site-nou/WP-CONTRACT.md §1): „dacă ai nevoie de o regulă CSS
 * nouă, nu ai înțeles încă designul - reia secțiunea". Pagina asta e locul
 * unde se verifică exact asta, înainte de a scrie o clasă nouă pe o pagină
 * reală. Orice wrapper necesar ca să arătăm o componentă e prefixat `sg-`
 * (site-nou/WP-CONTRACT.md §1, proprietatea agentului „styleguide") și
 * stilizat doar în assets/css/pages/styleguide.css - niciodată o regulă nouă
 * pe o clasă din sistemul de design.
 *
 * De ce secțiunile de mai jos poartă și clasa `sg-hero-exempt`: reveal.js
 * ascută `main > section` și animă fiecare bloc la scroll; sare doar peste
 * secțiunile a căror clasă conține „hero" (fotografia lor e LCP și nu se
 * ascunde niciodată - vezi reveal.js, SKIP_SECTION). Pe o pagină de referință
 * în care cineva sare direct la o ancoră (#formulare, #iconite), ascunderea
 * inițială ar fi un neajuns, nu un beneficiu: substantivul "hero" din clasa
 * de mai jos e un no-op vizual, folosit STRICT ca să intre sub acel regex și
 * să scoată toate specimenele din animație. Fiecare componentă e vizibilă
 * imediat, din prima randare.
 *
 * get_header() a deschis deja <main id="main">; get_footer() îl închide.
 *
 * Proprietate: agent „styleguide" (site-nou/WP-CONTRACT.md §1).
 *
 * @package academia
 */

get_header();

$sg_colors = array(
	'coal'            => 'Coal - fundalul cel mai închis',
	'basalt'          => 'Basalt - suprafață închisă',
	'forest-night'    => 'Forest Night - verde-negru',
	'stone'           => 'Stone - hârtie principală',
	'sand'            => 'Sand - hârtie secundară',
	'clay'            => 'Clay - accent cald',
	'burnt-orange'    => 'Burnt Orange - accentul sistemului',
	'alpine-moss'     => 'Alpine Moss - verde estompat',
	'glacier-fog'     => 'Glacier Fog - gri rece',
	'paper-deep'      => 'Paper Deep - secțiunea de citat',
	'paper-sand'      => 'Paper Sand - bandă „programe"',
	'ink-body'        => 'Ink Body - corp de text pe hârtie',
	'ink-muted'       => 'Ink Muted - legende pe hârtie',
	'panel-dark'      => 'Panel Dark - casetă de statistici',
	'white'           => 'White - doar etichetă pe butonul portocaliu',
	'paper-card'      => 'Paper Card - polaroid, note, carduri',
	'paper-note'      => 'Paper Note - notă adezivă',
	'paper-tex'       => 'Paper Tex - swatch de textură',
	'paper-cool'      => 'Paper Cool - bandă alternativă de styleguide',
	'ink-graphic'     => 'Ink Graphic - cerneală grafică',
	'notebook'        => 'Notebook - foaia din „callout"',
	'notebook-line'   => 'Notebook Line - liniatura caietului',
	'coil'            => 'Coil - spirala caietului',
	'paper-shade'     => 'Paper Shade - hârtie „la trecut" (evenimente)',
	'accent-on-light'   => 'Accent on Light - text portocaliu mic pe hârtie (AA)',
	'accent-fill'       => 'Accent Fill - fundal .btn--primary + alb la 12px',
	'accent-fill-hover' => 'Accent Fill Hover - hover pe butonul primary',
	'accent-hover'      => 'Accent Hover - linkuri / accente pe fundal închis',
);

$sg_surfaces = array(
	array(
		'class'  => 'bg-paper',
		'label'  => 'bg-paper - hârtie principală',
		'muted'  => true,
		'fail'   => true,
		'faint'  => false,
		'misuse' => false,
	),
	array(
		'class'  => 'bg-paper-alt',
		'label'  => 'bg-paper-alt - hârtie alternativă',
		'muted'  => true,
		'fail'   => true,
		'faint'  => false,
		'misuse' => false,
	),
	array(
		'class'  => 'bg-coal',
		'label'  => 'bg-coal - cel mai închis fundal',
		'muted'  => false,
		'fail'   => false,
		'faint'  => true,
		'misuse' => true,
	),
	array(
		'class'  => 'bg-dark',
		'label'  => 'bg-dark - bandă întunecată (basalt)',
		'muted'  => false,
		'fail'   => false,
		'faint'  => true,
		'misuse' => false,
	),
	array(
		'class'  => 'bg-forest',
		'label'  => 'bg-forest - verde-negru',
		'muted'  => false,
		'fail'   => false,
		'faint'  => true,
		'misuse' => false,
	),
);

$sg_icons = array(
	'menu'          => 'meniu',
	'close'         => 'închide',
	'chevron-down'  => 'chevron jos',
	'chevron-right' => 'chevron dreapta',
	'arrow-long'    => 'săgeată lungă',
	'instagram'     => 'Instagram',
	'facebook'      => 'Facebook',
);
?>

<!-- 0. INTRO -->
<section class="section bg-coal sg-hero-exempt" aria-labelledby="sg-intro-h">
  <div class="container container--narrow">
    <p class="section-label">Ghid de stil</p>
    <h1 id="sg-intro-h">Ghidul viu al Academiei de alergare.</h1>
    <p class="lead">Pagina asta nu descrie sistemul de design - îl randează. Fiecare bucată de mai jos e elementul real, cu clasa reală din <code>base.css</code>, <code>conversion.css</code> și <code>content.css</code>. Dacă o schimbăm acolo, se schimbă și aici, fără să fie nevoie să actualizăm o captură de ecran.</p>
    <div class="callout callout--plain sg-intro__meta">
      <p class="callout__title">O singură regulă</p>
      <p>„Dacă ai nevoie de o regulă CSS nouă, nu ai înțeles încă designul - reia secțiunea." O clasă nouă e ultima soluție, nu prima. Înainte să scrii una, caută-o mai jos.</p>
    </div>
    <ul class="link-list sg-intro__meta">
      <li><a href="#sg-paleta"><span>Paleta</span><?php academia_icon( 'chevron-right' ); ?></a></li>
      <li><a href="#sg-tipografie"><span>Tipografie</span><?php academia_icon( 'chevron-right' ); ?></a></li>
      <li><a href="#sg-spatiere"><span>Spațiere</span><?php academia_icon( 'chevron-right' ); ?></a></li>
      <li><a href="#sg-butoane"><span>Butoane</span><?php academia_icon( 'chevron-right' ); ?></a></li>
      <li><a href="#sg-componente"><span>Componente</span><?php academia_icon( 'chevron-right' ); ?></a></li>
      <li><a href="#sg-formulare"><span>Formulare</span><?php academia_icon( 'chevron-right' ); ?></a></li>
      <li><a href="#sg-separatoare"><span>Separatoare și texturi</span><?php academia_icon( 'chevron-right' ); ?></a></li>
      <li><a href="#sg-iconite"><span>Iconițe</span><?php academia_icon( 'chevron-right' ); ?></a></li>
    </ul>
  </div>
</section>

<!-- 1a. PALETA - SWATCHES -->
<section class="section bg-paper torn-top sg-hero-exempt" id="sg-paleta" aria-labelledby="sg-paleta-h">
  <div class="container">
    <div class="section__head">
      <p class="section-label">Paleta</p>
      <h2 id="sg-paleta-h">Tokenii de culoare</h2>
      <p>Fiecare pătrat citește, în JS, <code>background-color</code> randat al elementului real și scoate hex-ul rezultat - nu o valoare scrisă de mână. Bordurile și overlay-urile (<code>--border-*</code>, <code>--overlay-*</code>, <code>--scrim</code>) sunt valori alfa peste culorile astea, nu culori noi, și nu apar ca swatch separat.</p>
    </div>
    <div class="sg-grid sg-grid--swatches">
      <?php foreach ( $sg_colors as $sg_token => $sg_label ) : ?>
      <figure class="sg-swatch">
        <span class="sg-swatch__fill" data-token="<?php echo esc_attr( $sg_token ); ?>" data-sg-swatch></span>
        <figcaption class="sg-swatch__meta">
          <span class="sg-swatch__name">--<?php echo esc_html( $sg_token ); ?></span>
          <span><?php echo esc_html( $sg_label ); ?></span>
          <code class="sg-swatch__hex" data-sg-hex>…</code>
        </figcaption>
      </figure>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- 1b. PALETA - SUPRAFEȚE + CONTRAST -->
<section class="section bg-paper-alt torn-top sg-hero-exempt" aria-labelledby="sg-contrast-h">
  <div class="container">
    <div class="section__head">
      <p class="section-label">Contrast real</p>
      <h2 id="sg-contrast-h">Text pe fiecare suprafață</h2>
      <p>Pentru fiecare rând, scriptul citește <code>color</code> randat al textului și <code>background-color</code> randat al suprafeței, calculează raportul de contrast WCAG și îl verifică față de 4,5:1 (text obișnuit) sau 3:1 (text mare - ≥24px, sau ≥18,66px și gros). Ce e sub prag e marcat „SUB PRAG".</p>
    </div>
    <div class="sg-surfaces">
      <?php foreach ( $sg_surfaces as $sg_s ) : ?>
      <article class="sg-surface <?php echo esc_attr( $sg_s['class'] ); ?>" data-sg-surface>
        <p class="label sg-surface__name"><?php echo esc_html( $sg_s['label'] ); ?></p>
        <div class="sg-row"><h3 data-sg-sample>Titlu de probă</h3><b class="sg-ratio" data-sg-ratio>…</b></div>
        <div class="sg-row"><p class="lead" data-sg-sample>Rândul „.lead" de probă.</p><b class="sg-ratio" data-sg-ratio>…</b></div>
        <div class="sg-row"><p data-sg-sample>Paragraf obișnuit de corp de text.</p><b class="sg-ratio" data-sg-ratio>…</b></div>
        <?php if ( $sg_s['muted'] ) : ?>
        <div class="sg-row"><p class="muted" data-sg-sample>Text estompat (.muted), pentru legende.</p><b class="sg-ratio" data-sg-ratio>…</b></div>
        <?php endif; ?>
        <?php if ( $sg_s['faint'] ) : ?>
        <div class="sg-row"><p class="small sg-faint" data-sg-sample>Text foarte estompat (--text-on-dark-faint), pentru detalii minore.</p><b class="sg-ratio" data-sg-ratio>…</b></div>
        <?php endif; ?>
        <div class="sg-row"><p class="section-label" data-sg-sample>Etichetă .section-label</p><b class="sg-ratio" data-sg-ratio>…</b></div>
        <?php if ( $sg_s['fail'] ) : ?>
        <div class="sg-row"><p class="sg-fail-demo" data-sg-sample>Accent plin pe text mic - interzis pe hârtie</p><b class="sg-ratio" data-sg-ratio>…</b></div>
        <?php endif; ?>
        <?php if ( $sg_s['misuse'] ) : ?>
        <div class="sg-row"><p class="small muted sg-misuse-demo" data-sg-sample>.muted aplicat (greșit) pe fundal întunecat - nu există azi în pagini, dar nimic nu-l oprește</p><b class="sg-ratio" data-sg-ratio>…</b></div>
        <?php endif; ?>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- 2a. TIPOGRAFIE - SCARA -->
<section class="section bg-paper torn-top sg-hero-exempt" id="sg-tipografie" aria-labelledby="sg-tipo-h">
  <div class="container container--narrow">
    <div class="section__head">
      <p class="section-label">Tipografie</p>
      <h2 id="sg-tipo-h">Scara de aur, în trepte reale</h2>
      <p>Raportul r = √φ = 1,2720 nu se schimbă niciodată; fiecare rând e randat la mărimea lui reală, iar scriptul citește <code>font-size</code> și <code>font-family</code> randate la lățimea curentă a ecranului.</p>
    </div>
    <div class="sg-fs-rows">
      <div class="sg-fs-row"><p class="h1-home" data-sg-sample-fs>Alergăm împreună.</p><span class="sg-fs-meta"><span class="sg-fs-meta__token">--fs-h1-home</span><span data-sg-fs-meta>…</span></span></div>
      <div class="sg-fs-row"><p class="h1" data-sg-sample-fs>Titlu h1 de probă.</p><span class="sg-fs-meta"><span class="sg-fs-meta__token">--fs-h1</span><span data-sg-fs-meta>…</span></span></div>
      <div class="sg-fs-row"><p class="h2" data-sg-sample-fs>Titlu h2 de probă.</p><span class="sg-fs-meta"><span class="sg-fs-meta__token">--fs-h2</span><span data-sg-fs-meta>…</span></span></div>
      <div class="sg-fs-row"><p class="h2 h2--sm" data-sg-sample-fs>Titlu h2--sm de probă.</p><span class="sg-fs-meta"><span class="sg-fs-meta__token">--fs-h2-sm</span><span data-sg-fs-meta>…</span></span></div>
      <div class="sg-fs-row"><p class="h3" data-sg-sample-fs>Titlu h3 de probă.</p><span class="sg-fs-meta"><span class="sg-fs-meta__token">--fs-h3</span><span data-sg-fs-meta>…</span></span></div>
      <div class="sg-fs-row"><p class="h4" data-sg-sample-fs>Titlu h4 de probă.</p><span class="sg-fs-meta"><span class="sg-fs-meta__token">--fs-h4</span><span data-sg-fs-meta>…</span></span></div>
      <div class="sg-fs-row"><p class="lead" data-sg-sample-fs>Rândul lead, aceeași treaptă ca h4, dar în Inter.</p><span class="sg-fs-meta"><span class="sg-fs-meta__token">--fs-lead</span><span data-sg-fs-meta>…</span></span></div>
      <div class="sg-fs-row"><blockquote class="quote-block" data-sg-sample-fs><p>Citat de probă, cu fs-quote.</p></blockquote><span class="sg-fs-meta"><span class="sg-fs-meta__token">--fs-quote</span><span data-sg-fs-meta>…</span></span></div>
      <div class="sg-fs-row"><span class="stat-num" data-sg-sample-fs>128</span><span class="sg-fs-meta"><span class="sg-fs-meta__token">--fs-stat</span><span data-sg-fs-meta>…</span></span></div>
      <div class="sg-fs-row"><p data-sg-sample-fs>Corpul de text obișnuit al paginii.</p><span class="sg-fs-meta"><span class="sg-fs-meta__token">--fs-base / --fs-body</span><span data-sg-fs-meta>…</span></span></div>
      <div class="sg-fs-row"><p class="small" data-sg-sample-fs>Text „.small" de probă.</p><span class="sg-fs-meta"><span class="sg-fs-meta__token">--fs-small</span><span data-sg-fs-meta>…</span></span></div>
      <div class="sg-fs-row"><p class="sg-fs-sample" data-fs="xs" data-sg-sample-fs>Text „xs" de probă, cromul interfeței.</p><span class="sg-fs-meta"><span class="sg-fs-meta__token">--fs-xs</span><span data-sg-fs-meta>…</span></span></div>
      <div class="sg-fs-row"><p class="label" data-sg-sample-fs>Etichetă .section-label</p><span class="sg-fs-meta"><span class="sg-fs-meta__token">--fs-label</span><span data-sg-fs-meta>…</span></span></div>
      <div class="sg-fs-row"><p class="sg-fs-sample" data-fs="label-lg" data-sg-sample-fs>Etichetă label-lg</p><span class="sg-fs-meta"><span class="sg-fs-meta__token">--fs-label-lg</span><span data-sg-fs-meta>…</span></span></div>
      <div class="sg-fs-row"><span class="tag" data-sg-sample-fs>Etichetă</span><span class="sg-fs-meta"><span class="sg-fs-meta__token">--fs-tag</span><span data-sg-fs-meta>…</span></span></div>
      <div class="sg-fs-row"><p class="hand" data-sg-sample-fs>Notă de mână, scrisă pe margine.</p><span class="sg-fs-meta"><span class="sg-fs-meta__token">--fs-hand-sm</span><span data-sg-fs-meta>…</span></span></div>
      <div class="sg-fs-row"><p class="hand hand--lg" data-sg-sample-fs>Notă de mână mai mare.</p><span class="sg-fs-meta"><span class="sg-fs-meta__token">--fs-hand-lg</span><span data-sg-fs-meta>…</span></span></div>
      <div class="sg-fs-row"><span class="sg-fs-sample" data-fs="display-num" data-sg-sample-fs>01</span><span class="sg-fs-meta"><span class="sg-fs-meta__token">--fs-display-num</span><span data-sg-fs-meta>…</span></span></div>
    </div>
    <p class="sg-note">Vollkorn pe titluri (h1–h4, citat, numeral de poveste), Inter pe corp, etichete și lead, Caveat doar pe notele de mână - niciodată pe paragrafe.</p>
  </div>
</section>

<!-- 3. SPAȚIERE -->
<section class="section bg-paper-alt torn-top sg-hero-exempt" id="sg-spatiere" aria-labelledby="sg-space-h">
  <div class="container container--narrow">
    <div class="section__head">
      <p class="section-label">Spațiere</p>
      <h2 id="sg-space-h">Ritmul vertical, la scară</h2>
      <p>Bara fiecărui rând e lată exact cât tokenul; eticheta din dreapta e lățimea randată, citită cu <code>getBoundingClientRect()</code> la lățimea curentă a ecranului - tokenii fluizi (<code>clamp()</code>) se văd schimbându-se dacă redimensionezi fereastra.</p>
    </div>
    <div class="sg-space-rows">
      <div class="sg-space-row"><span class="sg-space-row__meta">--stack-heading</span><span class="sg-space-bar" data-space="stack-heading" data-sg-space></span><span class="sg-space-row__meta" data-sg-space-meta>…</span></div>
      <div class="sg-space-row"><span class="sg-space-row__meta">--stack-text</span><span class="sg-space-bar" data-space="stack-text" data-sg-space></span><span class="sg-space-row__meta" data-sg-space-meta>…</span></div>
      <div class="sg-space-row"><span class="sg-space-row__meta">--stack-cta</span><span class="sg-space-bar" data-space="stack-cta" data-sg-space></span><span class="sg-space-row__meta" data-sg-space-meta>…</span></div>
      <div class="sg-space-row"><span class="sg-space-row__meta">--stack-block</span><span class="sg-space-bar" data-space="stack-block" data-sg-space></span><span class="sg-space-row__meta" data-sg-space-meta>…</span></div>
      <div class="sg-space-row"><span class="sg-space-row__meta">--card-pad</span><span class="sg-space-bar" data-space="card-pad" data-sg-space></span><span class="sg-space-row__meta" data-sg-space-meta>…</span></div>
      <div class="sg-space-row"><span class="sg-space-row__meta">--card-pad-lg</span><span class="sg-space-bar" data-space="card-pad-lg" data-sg-space></span><span class="sg-space-row__meta" data-sg-space-meta>…</span></div>
      <div class="sg-space-row"><span class="sg-space-row__meta">--card-gap</span><span class="sg-space-bar" data-space="card-gap" data-sg-space></span><span class="sg-space-row__meta" data-sg-space-meta>…</span></div>
      <div class="sg-space-row"><span class="sg-space-row__meta">--grid-gap-lg</span><span class="sg-space-bar" data-space="grid-gap-lg" data-sg-space></span><span class="sg-space-row__meta" data-sg-space-meta>…</span></div>
      <div class="sg-space-row"><span class="sg-space-row__meta">--gutter</span><span class="sg-space-bar" data-space="gutter" data-sg-space></span><span class="sg-space-row__meta" data-sg-space-meta>…</span></div>
      <div class="sg-space-row"><span class="sg-space-row__meta">--section-y-sm</span><span class="sg-space-bar" data-space="section-y-sm" data-sg-space></span><span class="sg-space-row__meta" data-sg-space-meta>…</span></div>
      <div class="sg-space-row"><span class="sg-space-row__meta">--section-y</span><span class="sg-space-bar" data-space="section-y" data-sg-space></span><span class="sg-space-row__meta" data-sg-space-meta>…</span></div>
      <div class="sg-space-row"><span class="sg-space-row__meta">--section-y-lg</span><span class="sg-space-bar" data-space="section-y-lg" data-sg-space></span><span class="sg-space-row__meta" data-sg-space-meta>…</span></div>
    </div>
  </div>
</section>

<!-- 4. BUTOANE -->
<section class="section bg-paper torn-top sg-hero-exempt" id="sg-butoane" aria-labelledby="sg-btn-h">
  <div class="container">
    <div class="section__head">
      <p class="section-label">Butoane</p>
      <h2 id="sg-btn-h">.btn și modificatorii lui</h2>
      <p>Inelul de focus e CSS real (<code>:focus-visible</code>), nu o imagine - apasă <kbd>Tab</kbd> de la linkul anterior din pagină ca să ajungi pe primul buton de mai jos și să-l vezi.</p>
    </div>
    <div class="sg-demo-block">
      <p class="label">Pe hârtie</p>
      <div class="sg-btn-row">
        <a class="btn btn--primary" href="#sg-butoane">Buton principal</a>
        <a class="btn btn--primary btn--arrow" href="#sg-butoane"><span class="btn__label">Cu săgeată</span><?php academia_icon( 'arrow-long' ); ?></a>
        <a class="btn btn--secondary" href="#sg-butoane">Secundar (contur)</a>
      </div>
    </div>
    <div class="sg-demo-block bg-coal sg-surface">
      <p class="label">Pe fundal întunecat</p>
      <div class="sg-btn-row">
        <a class="btn btn--primary" href="#sg-butoane">Buton principal</a>
        <a class="btn btn--outline-light" href="#sg-butoane">Outline light</a>
        <button class="btn btn--primary btn--block" type="button">Btn--block (lățime 100%)</button>
      </div>
    </div>
  </div>
</section>

<!-- 5a. COMPONENTE - SECȚIUNE + CARDURI DE PREȚ -->
<section class="section bg-paper-alt torn-top sg-hero-exempt" id="sg-componente" aria-labelledby="sg-comp-h">
  <div class="container">
    <div class="section__head">
      <p class="section-label">Componente</p>
      <h2 id="sg-comp-h">.section + .section__head + .section-label</h2>
      <p>Chiar blocul pe care-l citești acum e un <code>.section</code> cu <code>.section__head</code> și un <code>.section-label</code> - nu există un specimen separat pentru pattern, pentru că întreaga pagină îl folosește.</p>
    </div>
    <p class="section-label">Carduri de preț</p>
    <div class="pricing">
      <article class="price-card">
        <h3 class="price-card__name">BASIC</h3>
        <p class="price-card__for">Exemplu de card, preț real din tabelul de fapte confirmate.</p>
        <p class="price-card__price"><span class="price-card__amount">350</span><span class="price-card__unit">lei / lună</span></p>
        <ul class="price-card__list"><li>Analiza activităților săptămânal</li><li>Monitorizare pe TrainingPeaks</li></ul>
        <a class="btn btn--primary" href="#sg-componente">Programează o discuție</a>
      </article>
      <article class="price-card price-card--featured">
        <span class="price-card__badge">Recomandat</span>
        <h3 class="price-card__name">ADVANCED</h3>
        <p class="price-card__for">Varianta „--featured", cu suprafață proprie (--cv-surface).</p>
        <p class="price-card__price"><span class="price-card__amount">450</span><span class="price-card__unit">lei / lună</span></p>
        <ul class="price-card__list"><li>Analiza activităților de 2 ori pe săptămână</li><li>Antrenament de forță</li></ul>
        <a class="btn btn--primary" href="#sg-componente">Programează o discuție</a>
      </article>
    </div>
    <p class="sg-note">Setul complet de 3 planuri e pe pagina „Planuri de antrenament" - aici sunt doar 2, cât să se vadă diferența dintre varianta implicită și „--featured".</p>
  </div>
</section>

<!-- 5b. STATISTICI + PAȘI -->
<section class="section bg-dark torn-top sg-hero-exempt" aria-labelledby="sg-stats-h">
  <div class="container">
    <div class="section__head">
      <p class="section-label">Componente</p>
      <h2 id="sg-stats-h">.stat și .step</h2>
    </div>
    <div class="stats stats--ruled">
      <div class="stat"><span class="stat__value">128</span><span class="stat__label">sportivi antrenați</span></div>
      <div class="stat"><span class="stat__value">10<small>ani</small></span><span class="stat__label">de coaching</span></div>
      <div class="stat"><span class="stat__value">7</span><span class="stat__label">povești în comunitate</span></div>
    </div>
    <ol class="steps">
      <li class="step"><span class="step__num" aria-hidden="true">1</span><h3 class="step__title">Prima discuție</h3><p class="step__text">Gratuită, fără obligații.</p></li>
      <li class="step"><span class="step__num" aria-hidden="true">2</span><h3 class="step__title">Alegem planul</h3><p class="step__text">BASIC, ADVANCED sau PRO.</p></li>
      <li class="step"><span class="step__num" aria-hidden="true">3</span><h3 class="step__title">Primești planul</h3><p class="step__text">Săptămânal, pe TrainingPeaks.</p></li>
    </ol>
  </div>
</section>

<!-- 5c. BENEFICII + CITAT -->
<section class="section bg-paper torn-top sg-hero-exempt" aria-labelledby="sg-benefit-h">
  <div class="container">
    <div class="section__head">
      <p class="section-label">Componente</p>
      <h2 id="sg-benefit-h">.benefit și .quote-card</h2>
    </div>
    <div class="benefits">
      <div class="benefit"><h3>Plan 100% personalizat</h3><p>Fiecare „.benefit" e doar un titlu, deliberat - fără pictogramă decorativă.</p></div>
      <div class="benefit"><h3>Monitorizare pe TrainingPeaks</h3><p>Al doilea exemplu din grila „.benefits".</p></div>
      <div class="benefit"><h3>Comunicare prin WhatsApp</h3><p>Al treilea, ca grila să se vadă completă.</p></div>
    </div>
    <figure class="quote-card">
      <blockquote class="quote-card__quote">
        <p>Acesta e un citat de machetă pentru componentă, nu un testimonial real. Testimonialele reale sunt citate verbatim, din comunitate - vezi pagina Comunitate.</p>
      </blockquote>
      <figcaption class="quote-card__cite">
        <?php
		academia_picture(
			array(
				'slug'      => 'atmosfera-munte-acasa',
				'alt'       => '',
				'sizes'     => '64px',
				'width'     => 720,
				'height'    => 405,
				'widths'    => array( 720 ),
				'src_width' => 720,
				'class'     => 'quote-card__avatar',
			)
		);
		?>
        <span class="quote-card__who"><span class="quote-card__name">Exemplu</span><span class="quote-card__caption">avatar de probă - nu e o persoană, e o fotografie de atmosferă decupată rotund</span></span>
      </figcaption>
    </figure>
  </div>
</section>

<!-- 5d. POLAROID + FAQ -->
<section class="section bg-paper-alt torn-top sg-hero-exempt" aria-labelledby="sg-polaroid-h">
  <div class="container">
    <div class="section__head">
      <p class="section-label">Componente</p>
      <h2 id="sg-polaroid-h">.polaroid + .tape, și .faq</h2>
    </div>
    <figure class="polaroid sg-polaroid">
      <span class="tape" aria-hidden="true"></span>
      <?php academia_img( 'club-group.jpg', '', array( 'width' => 320, 'height' => 320 ) ); ?>
      <figcaption class="polaroid__cap">probă</figcaption>
    </figure>
    <div class="faq" data-faq data-single>
      <details class="faq__item" open>
        <summary class="faq__q">De ce „data-faq" și „data-single"?</summary>
        <div class="faq__a"><p>Pentru că asta e exact structura pe care o citește conversion.js: un wrapper cu <code>data-faq</code>, și <code>data-single</code> ca să se închidă celelalte întrebări când deschizi una. Apasă pe întrebarea asta sau pe cea de mai jos, viu - nu e o ilustrație.</p></div>
      </details>
      <details class="faq__item">
        <summary class="faq__q">Se închide singură cealaltă întrebare?</summary>
        <div class="faq__a"><p>Da - încearcă. <code>data-single</code> ține câte un <code>&lt;details&gt;</code> deschis la un moment dat.</p></div>
      </details>
    </div>
  </div>
</section>

<!-- 5e. JURNAL + BREADCRUMBS + GALERIE -->
<section class="section bg-paper torn-top sg-hero-exempt" aria-labelledby="sg-journal-h">
  <div class="container">
    <div class="section__head">
      <p class="section-label">Componente</p>
      <h2 id="sg-journal-h">.journal-card, .breadcrumbs și .gallery</h2>
    </div>
    <nav class="breadcrumbs" aria-label="Breadcrumb">
      <ol>
        <li><a href="<?php echo esc_url( academia_page_url( 'home' ) ); ?>">Acasă</a></li>
        <li><a href="<?php echo esc_url( academia_page_url( 'styleguide' ) ); ?>">Ghid de stil</a></li>
        <li aria-current="page">Componente</li>
      </ol>
    </nav>
    <div class="journal-grid">
      <article class="journal-card">
        <div class="journal-card__media">
          <?php academia_picture(
				array(
					'slug'      => 'atmosfera-munte-acasa',
					'alt'       => '',
					'sizes'     => '(min-width: 40em) 480px, 100vw',
					'width'     => 1040,
					'height'    => 585,
					'widths'    => array( 720, 1040 ),
					'src_width' => 720,
				)
			); ?>
        </div>
        <div class="journal-card__body">
          <span class="tag">Exemplu</span>
          <h3><a class="stretched" href="#sg-journal-h">Titlu de probă pentru articol</a></h3>
          <p class="journal-card__excerpt">Text de completare care arată cum se comportă acest component, nu un articol real.</p>
          <p class="meta-line"><span>8 dec 2026</span><span>4 min citire</span></p>
        </div>
      </article>
      <article class="journal-card journal-card--compact">
        <div class="journal-card__media">
          <?php academia_img( 'about-sketch-mountains.jpg', '', array( 'width' => 480, 'height' => 300 ) ); ?>
        </div>
        <div class="journal-card__body">
          <span class="tag">--compact</span>
          <h3><a class="stretched" href="#sg-journal-h">Varianta compactă</a></h3>
          <p class="journal-card__excerpt">Aceeași componentă, cu modificatorul „--compact".</p>
          <p class="meta-line"><span>3 dec 2026</span><span>2 min citire</span></p>
        </div>
      </article>
    </div>
    <ul class="gallery">
      <?php
		$sg_gallery = array( 'adina', 'bianca', 'lore', 'simona' );
		foreach ( $sg_gallery as $sg_name ) :
		?>
      <li class="gallery__cell">
        <a class="gallery__item" href="<?php echo esc_url( academia_asset( "img/comunitate-{$sg_name}-480.jpg" ) ); ?>" data-caption="Fotografie de probă pentru componenta galerie." aria-label="Fotografie de probă pentru componenta galerie.">
          <?php academia_img( "comunitate-{$sg_name}-240.jpg", '', array( 'width' => 240, 'height' => 240 ) ); ?>
          <span class="gallery__zoom" aria-hidden="true"><svg class="icon icon--sm" viewBox="0 0 24 24"><circle cx="11" cy="11" r="6.5"/><path d="M20 20l-4.3-4.3M11 8v6M8 11h6"/></svg></span>
        </a>
      </li>
      <?php endforeach; ?>
    </ul>
    <p class="sg-note">Lightbox-ul de mai sus e cel real din content.js (<code>.gallery__item</code> → <code>&lt;dialog&gt;</code>), nu o simulare - click pe o fotografie ca să-l vezi.</p>
  </div>
</section>

<!-- 6. FORMULARE -->
<section class="section bg-paper-alt torn-top sg-hero-exempt" id="sg-formulare" aria-labelledby="sg-form-h">
  <div class="container container--narrow">
    <div class="section__head">
      <p class="section-label">Formulare</p>
      <h2 id="sg-form-h">.field, .input, .radio-card, .choice--consent</h2>
      <p>Mai întâi, cele două stări statice ale unui câmp - randate direct cu clasele reale <code>.is-invalid</code> și <code>.is-valid</code>, ca referință vizuală. Mai jos e formularul viu.</p>
    </div>
    <div class="form__grid">
      <div class="field is-invalid">
        <label class="field__label" for="sg-static-err">Câmp invalid (stare statică)<span class="req" aria-hidden="true">*</span></label>
        <input class="input" id="sg-static-err" value="" aria-invalid="true" readonly aria-describedby="sg-static-err-msg">
        <p class="field__error" id="sg-static-err-msg">Acest câmp e necesar ca să te putem contacta.</p>
      </div>
      <div class="field is-valid">
        <label class="field__label" for="sg-static-ok">Câmp valid (stare statică)</label>
        <input class="input" id="sg-static-ok" value="Maria Ionescu" readonly>
        <p class="field__success">Perfect, am reținut numele tău.</p>
      </div>
    </div>
    <div class="field sg-demo-block">
      <p class="field__legend">Exemplu de .radio-card</p>
    </div>
    <div class="radio-cards">
      <label class="radio-card"><input type="radio" name="sg-drum" value="a"><span class="radio-card__body"><span class="radio-card__title">Varianta A</span><span class="radio-card__desc">Descriere scurtă a primei variante.</span></span></label>
      <label class="radio-card"><input type="radio" name="sg-drum" value="b"><span class="radio-card__body"><span class="radio-card__title">Varianta B</span><span class="radio-card__desc">A doua variantă, pentru contrast vizual.</span></span></label>
    </div>

    <div class="form-wrap sg-demo-block">
      <p class="label">Formular viu - trimite-l gol</p>
      <form class="form" data-form="sg-demo" novalidate aria-labelledby="sg-form-live-h">
        <h3 id="sg-form-live-h" class="form__title">Formular de probă</h3>
        <p class="form__intro">Acesta e validat de conversion.js, real. Trimite-l gol ca să vezi eroarea; completează-l și trimite-l ca să vezi starea de succes.</p>
        <div class="form__grid">
          <div class="field">
            <label class="field__label" for="sg-f-name">Nume <span class="req" aria-hidden="true">*</span></label>
            <input class="input" id="sg-f-name" name="name" type="text" required autocomplete="name" aria-describedby="sg-f-name-err">
            <p class="field__error" id="sg-f-name-err" hidden></p>
          </div>
          <div class="field">
            <label class="field__label" for="sg-f-email">Email <span class="req" aria-hidden="true">*</span></label>
            <input class="input" id="sg-f-email" name="email" type="email" required autocomplete="email" aria-describedby="sg-f-email-err">
            <p class="field__error" id="sg-f-email-err" hidden></p>
          </div>
        </div>
        <div class="field">
          <label class="field__label" for="sg-f-plan">Select .select <span class="opt">(opțional)</span></label>
          <div class="select"><select class="input" id="sg-f-plan" name="plan"><option value="">Alege o opțiune</option><option value="a">Opțiunea A</option><option value="b">Opțiunea B</option></select><?php academia_icon( 'chevron-down' ); ?></div>
        </div>
        <div class="field">
          <label class="field__label" for="sg-f-msg">Textarea .textarea <span class="opt">(opțional)</span></label>
          <textarea class="textarea input" id="sg-f-msg" name="message" rows="3"></textarea>
        </div>
        <div class="field field--consent">
          <label class="choice choice--consent" for="sg-f-consent"><input type="checkbox" id="sg-f-consent" name="consent" value="da" required aria-describedby="sg-f-consent-err"><span>Sunt de acord cu acest formular de probă. <span class="req" aria-hidden="true">*</span></span></label>
          <p class="field__error" id="sg-f-consent-err" hidden></p>
        </div>
        <div class="form__actions">
          <button class="btn btn--primary" type="submit"><span class="btn__label">Trimite (demonstrativ)</span></button>
          <button class="btn btn--secondary" type="button" data-form-reset>Resetează</button>
        </div>
        <p class="form__status" role="status" aria-live="polite"></p>
      </form>
      <div class="form-success" data-success hidden tabindex="-1" role="status">
        <h3>Mulțumim - formular demonstrativ.</h3>
        <p>Nimic nu s-a trimis cu adevărat; e simularea din conversion.js.</p>
      </div>
    </div>
  </div>
</section>

<!-- 7. SEPARATOARE ȘI TEXTURI -->
<section class="section bg-dark torn-top sg-hero-exempt" id="sg-separatoare" aria-labelledby="sg-torn-h">
  <div class="container">
    <div class="section__head">
      <p class="section-label">Separatoare și texturi</p>
      <h2 id="sg-torn-h">.torn-top, .torn-bottom și variantele lor</h2>
      <p>Textura de hârtie și liniile de nivel sunt deja sub fiecare suprafață <code>.bg-paper</code> / <code>.bg-dark</code> din paginile de mai sus (§ Paleta); aici e doar marginea ruptă, cu cele 3 forme de mască.</p>
    </div>
    <div class="sg-torn-row">
      <div class="sg-torn-chip bg-paper torn-top"><span class="label">mască a (implicit)</span></div>
      <div class="sg-torn-chip bg-paper torn-top torn--b"><span class="label">torn--b</span></div>
      <div class="sg-torn-chip bg-paper torn-top torn--c"><span class="label">torn--c</span></div>
    </div>
    <div class="sg-torn-row">
      <div class="sg-torn-chip bg-paper-alt torn-bottom"><span class="label">torn-bottom, pe hârtie</span></div>
      <div class="sg-torn-chip bg-forest torn-top torn-bottom torn--b"><span class="label">top + bottom, torn--b</span></div>
    </div>
  </div>
</section>

<!-- 8. ICONIȚE -->
<section class="section bg-paper torn-top sg-hero-exempt" id="sg-iconite" aria-labelledby="sg-icons-h">
  <div class="container">
    <div class="section__head">
      <p class="section-label">Iconițe</p>
      <h2 id="sg-icons-h">Tabelul din academia_icon()</h2>
      <p>Fiecare iconiță de mai jos vine din apelul real <code>academia_icon( 'nume' )</code> definit în <code>inc/helpers.php</code> - nu există a opta, în afara acestui tabel, fără acordul orchestratorului.</p>
    </div>
    <div class="sg-grid sg-grid--icons">
      <?php foreach ( $sg_icons as $sg_icon => $sg_icon_label ) : ?>
      <div class="sg-icon-cell">
        <div class="sg-icon-cell__sizes">
          <?php academia_icon( $sg_icon ); ?>
          <?php academia_icon( $sg_icon, 'icon icon--sm' ); ?>
        </div>
        <span class="sg-icon-cell__name">i-<?php echo esc_html( $sg_icon ); ?> - <?php echo esc_html( $sg_icon_label ); ?></span>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<script>
(function () {
  "use strict";

  function parseColor( str ) {
    if ( ! str ) { return null; }
    var m = str.match( /rgba?\(([^)]+)\)/ );
    if ( ! m ) { return null; }
    var p = m[ 1 ].split( ',' ).map( function ( s ) { return parseFloat( s ); } );
    if ( p.length < 3 ) { return null; }
    return { r: p[ 0 ], g: p[ 1 ], b: p[ 2 ], a: p.length > 3 ? p[ 3 ] : 1 };
  }

  function composite( fg, bg ) {
    if ( ! fg ) { return bg; }
    if ( fg.a >= 1 ) { return fg; }
    var a = fg.a;
    return {
      r: fg.r * a + bg.r * ( 1 - a ),
      g: fg.g * a + bg.g * ( 1 - a ),
      b: fg.b * a + bg.b * ( 1 - a ),
      a: 1
    };
  }

  function channel( c ) {
    c = c / 255;
    return c <= 0.03928 ? c / 12.92 : Math.pow( ( c + 0.055 ) / 1.055, 2.4 );
  }

  function luminance( c ) {
    return 0.2126 * channel( c.r ) + 0.7152 * channel( c.g ) + 0.0722 * channel( c.b );
  }

  function contrastRatio( c1, c2 ) {
    var l1 = luminance( c1 ), l2 = luminance( c2 );
    var lighter = Math.max( l1, l2 ), darker = Math.min( l1, l2 );
    return ( lighter + 0.05 ) / ( darker + 0.05 );
  }

  function hex2( n ) {
    var h = Math.round( Math.max( 0, Math.min( 255, n ) ) ).toString( 16 );
    return h.length < 2 ? '0' + h : h;
  }

  function toHex( c ) {
    return '#' + hex2( c.r ) + hex2( c.g ) + hex2( c.b );
  }

  /* 1. Swatch hex readout - read the real resolved background-color. */
  var swatches = document.querySelectorAll( '[data-sg-swatch]' );
  for ( var i = 0; i < swatches.length; i++ ) {
    var sw = swatches[ i ];
    var bg = parseColor( getComputedStyle( sw ).backgroundColor );
    var out = sw.parentElement.querySelector( '[data-sg-hex]' );
    if ( bg && out ) { out.textContent = toHex( bg ).toUpperCase(); }
  }

  /* 2. Surface + contrast matrix. */
  var surfaces = document.querySelectorAll( '[data-sg-surface]' );
  for ( var s = 0; s < surfaces.length; s++ ) {
    var surface = surfaces[ s ];
    var surfaceBg = parseColor( getComputedStyle( surface ).backgroundColor ) || { r: 255, g: 255, b: 255, a: 1 };
    surfaceBg = composite( surfaceBg, { r: 255, g: 255, b: 255, a: 1 } );
    var samples = surface.querySelectorAll( '[data-sg-sample]' );
    for ( var j = 0; j < samples.length; j++ ) {
      var sample = samples[ j ];
      var cs = getComputedStyle( sample );
      var fg = parseColor( cs.color );
      if ( ! fg ) { continue; }
      fg = composite( fg, surfaceBg );
      var ratio = contrastRatio( fg, surfaceBg );
      var size = parseFloat( cs.fontSize );
      var weight = parseInt( cs.fontWeight, 10 ) || 400;
      var large = size >= 24 || ( size >= 18.66 && weight >= 700 );
      var threshold = large ? 3 : 4.5;
      var pass = ratio >= threshold - 0.004;
      var badge = sample.parentElement.querySelector( '[data-sg-ratio]' );
      if ( badge ) {
        badge.textContent = ratio.toFixed( 2 ) + ':1 · prag ' + threshold.toFixed( 1 ) + ':1 · ' + ( pass ? 'OK' : 'SUB PRAG' );
        badge.classList.toggle( 'sg-ratio--ok', pass );
        badge.classList.toggle( 'sg-ratio--fail', ! pass );
      }
    }
  }

  /* 3. Typography: real computed size + family at the current viewport. */
  var fsSamples = document.querySelectorAll( '[data-sg-sample-fs]' );
  for ( var k = 0; k < fsSamples.length; k++ ) {
    var el = fsSamples[ k ];
    var csf = getComputedStyle( el );
    var row = el.closest( '.sg-fs-row' );
    var meta = row ? row.querySelector( '[data-sg-fs-meta]' ) : null;
    if ( meta ) {
      var family = csf.fontFamily.split( ',' )[ 0 ].replace( /["']/g, '' );
      meta.textContent = Math.round( parseFloat( csf.fontSize ) * 100 ) / 100 + 'px · ' + family;
    }
  }

  /* 4. Spacing: real rendered width of each bar. */
  var spaceBars = document.querySelectorAll( '[data-sg-space]' );
  for ( var m = 0; m < spaceBars.length; m++ ) {
    var bar = spaceBars[ m ];
    var row = bar.closest( '.sg-space-row' );
    var metaEl = row ? row.querySelector( '[data-sg-space-meta]' ) : null;
    if ( metaEl ) {
      metaEl.textContent = Math.round( bar.getBoundingClientRect().width ) + 'px';
    }
  }
})();
</script>

<?php
get_footer();
