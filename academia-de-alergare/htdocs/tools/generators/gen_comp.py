import re, pathlib
site = pathlib.Path(__file__).resolve().parents[2]
idx = (site/'index.html').read_text()
header = re.search(r'<header class="site-header">.*?</header>', idx, re.S).group(0)
header = header.replace('<header class="site-header">', '<header class="site-header site-header--light">')
header = header.replace(' aria-current="page"', '')
header = header.replace('btn--outline-light site-header__cta', 'btn--secondary site-header__cta')
header = header.replace('<a class="btn btn--secondary site-header__cta"', '<div class="lang-switch lang-switch--globe" role="group" aria-label="Limba"><a href="components-conversion.html" lang="ro" hreflang="ro" aria-current="true">RO</a><span aria-hidden="true">/</span><a href="components-conversion.html" lang="en" hreflang="en">EN</a></div>\n      <a class="btn btn--secondary site-header__cta"')
footer = re.search(r'<footer class="site-footer bg-coal">.*?</footer>', idx, re.S).group(0)

def ic(name, cls='icon'):
    return f'<svg class="{cls}" aria-hidden="true"><use href="assets/icons.svg#{name}"/></svg>'
CHECK = '<svg class="icon" aria-hidden="true" viewBox="0 0 24 24"><path d="m5 12.5 4.5 4.5L19 7.5"/></svg>'

def field(id, label, ctrl, help=None, req=False, opt=False, err=None, extra='', hidelabel=False):
    r = ' <span class="req" aria-hidden="true">*</span>' if req else ''
    o = ' <span class="opt">(opțional)</span>' if opt else ''
    d = f' aria-describedby="{id}-help"' if help else ''
    h = f'\n    <p class="field__help" id="{id}-help">{help}</p>' if help else ''
    e = f'\n    <p class="field__error" id="{id}-err">{err}</p>' if err else '\n    <p class="field__error" id="%s-err" hidden></p>' % id
    return (f'<div class="field{extra}">\n    <label class="field__label{" visually-hidden" if hidelabel else ""}" for="{id}">{label}{r}{o}</label>\n    {ctrl.replace("@D", d)}{h}{e}\n  </div>')

def inp(id, name, type='text', ph='', req=False, ac='', extra='', d=True):
    return f'<input class="input" id="{id}" name="{name}" type="{type}"' + (f' placeholder="{ph}"' if ph else '') + (' required' if req else '') + (f' autocomplete="{ac}"' if ac else '') + extra + ' @D>'

def select(id, name, opts, req=False):
    o = ''.join(f'<option value="{v}">{t}</option>' for v, t in opts)
    return f'<div class="select"><select class="input" id="{id}" name="{name}"' + (' required' if req else '') + ' @D>' + o + '</select>' + ic('i-chevron-down') + '</div>'

LEVELS = [('', 'Alege nivelul'), ('zero', 'Nu alerg încă'), ('ocazional', 'Alerg ocazional'), ('regulat', 'Alerg regulat, 1-2 ori pe săptămână'), ('intens', 'Alerg de 3 ori pe săptămână sau mai mult'), ('concurs', 'Am experiență în concursuri')]

def radio_cards(s, name='drum', req=True, err=None):
    cards = [('incepator', 'i-shoe', 'Sunt la început', 'Vreau să încep să alerg fără presiune și fără frica de a rămâne în urmă.'),
             ('obiectiv', 'i-route', 'Am un obiectiv personal', 'Am o distanță, un timp sau o schimbare pe care vreau să o ating.'),
             ('trail', 'i-mountains', 'Mă pregătesc pentru trail sau concurs', 'Urcări, coborâri, ritm și strategie pentru o cursă anume.')]
    out = f'<fieldset class="field" data-group data-required aria-describedby="rc{s}-help">\n    <legend class="field__legend">Ce drum ți se potrivește? <span class="req" aria-hidden="true">*</span></legend>\n    <p class="field__help" id="rc{s}-help">Alege varianta cea mai apropiată. O putem schimba împreună la prima discuție.</p>\n    <div class="radio-cards">\n'
    for v, i, t, d in cards:
        out += f'      <label class="radio-card"><input type="radio" name="{name}" value="{v}"' + (' required' if req else '') + f'><span class="radio-card__body">{ic(i)}<span class="radio-card__title">{t}</span><span class="radio-card__desc">{d}</span></span></label>\n'
    out += f'    </div>\n    <p class="field__error" id="rc{s}-err"' + (f'>{err}</p>' if err else ' hidden></p>') + '\n  </fieldset>'
    return out

def consent(s, text=None, id=None):
    id = id or f'consent{s}'
    text = text or 'Sunt de acord ca datele mele să fie prelucrate pentru a primi un răspuns de la Denisa, conform <a href="#">Politicii de confidențialitate</a>. Pot retrage acordul oricând.'
    return f'<div class="field field--consent">\n    <label class="choice choice--consent" for="{id}"><input type="checkbox" id="{id}" name="consent" value="da" required aria-describedby="{id}-err"><span>{text} <span class="req" aria-hidden="true">*</span></span></label>\n    <p class="field__error" id="{id}-err" hidden data-for></p>\n  </div>'

def submit(label='Trimite mesajul', cls='btn btn--primary btn--arrow'):
    return f'<button class="{cls}" type="submit"><span class="btn__label">{label}</span>{ic("i-arrow-long")}</button>'

def success(title, text, compact=False, reset=True):
    c = ' form-success--compact' if compact else ''
    r = '<button class="btn btn--secondary" type="button" data-form-reset><span class="btn__label">Trimite alt mesaj</span></button>' if reset else ''
    return f'<div class="form-success{c}" data-success hidden tabindex="-1" role="status">\n    <span class="form-success__icon">{CHECK}</span>\n    <h3>{title}</h3>\n    <p>{text}</p>\n    {r}\n  </div>'

def discussion(s, dark=False):
    return f'''<div class="form-wrap">
<form class="form form--card" data-form="discussion" novalidate aria-labelledby="disc-title{s}">
  <span class="tape" aria-hidden="true"></span>
  <div>
    <h3 class="form__title" id="disc-title{s}">Programează o discuție inițială</h3>
    <p class="form__intro">Câteva rânduri despre tine ajung direct la Denisa. Îți răspunde personal, de regulă în 1-2 zile lucrătoare, și stabiliți împreună ce are sens pentru tine. Câmpurile marcate cu <span class="req" aria-hidden="true">*</span> sunt obligatorii.</p>
  </div>
  {radio_cards(s)}
  <div class="form__section">
    <h4 class="form__section-title">Despre tine</h4>
    <div class="form__grid">
      {field(f"d-name{s}", "Nume și prenume", inp(f"d-name{s}", "name", ac="name", req=True, ph="Ana Popescu"), req=True)}
      {field(f"d-email{s}", "Email", inp(f"d-email{s}", "email", "email", ac="email", req=True, ph="nume@domeniu.ro"), req=True, help="Aici îți trimitem răspunsul.")}
      {field(f"d-tel{s}", "Telefon", inp(f"d-tel{s}", "phone", "tel", ac="tel", ph="0712 345 678", extra=' data-required-if="contact=telefon,whatsapp"'), opt=True, help="Doar dacă preferi să fii sunat sau contactat pe WhatsApp.")}
      {field(f"d-level{s}", "Nivelul tău actual", select(f"d-level{s}", "level", LEVELS, req=True), req=True)}
      {field(f"d-goal{s}", "Obiectivul tău", inp(f"d-goal{s}", "goal", ph="ex: primii 5 km, un semimaraton, un trail de 30 km"), opt=True, extra=' form__full')}
      {field(f"d-msg{s}", "Mesajul tău", f'<textarea class="textarea input" id="d-msg{s}" name="message" rows="5" minlength="10" placeholder="Spune-ne pe scurt de unde pornești și ce îți dorești să schimbi." @D></textarea>', opt=True, extra=' form__full')}
    </div>
  </div>
  <fieldset class="field" data-group>
    <legend class="field__legend">Cum preferi să te contactăm? <span class="opt">(opțional)</span></legend>
    <div class="choice-group">
      <label class="choice"><input type="radio" name="contact" value="email" checked><span>Email</span></label>
      <label class="choice"><input type="radio" name="contact" value="telefon"><span>Telefon</span></label>
      <label class="choice"><input type="radio" name="contact" value="whatsapp"><span>WhatsApp</span></label>
    </div>
  </fieldset>
  {consent(s)}
  <div class="form__actions">
    {submit("Trimite cererea")}
    <p class="form__note">Fără obligații. O discuție nu înseamnă un abonament.</p>
  </div>
  <p class="form__status" role="status" aria-live="polite"></p>
</form>
{success("Mulțumim, am primit mesajul tău.", "Denisa îți răspunde personal în 1-2 zile lucrătoare, pe canalul ales. Până atunci, poți arunca o privire la întrebările frecvente.")}
</div>'''

PARTNER_TYPES = [('', 'Alege tipul de colaborare'), ('sponsor', 'Sponsorizare evenimente și alergări'), ('echipament', 'Echipament sau produse pentru membri'), ('corporate', 'Program pentru echipa companiei'), ('media', 'Colaborare de conținut'), ('altele', 'Altceva')]
def partner(s):
    return f'''<div class="form-wrap">
<form class="form form--card" data-form="partner" novalidate aria-labelledby="part-title{s}">
  <span class="tape" aria-hidden="true"></span>
  <div>
    <h3 class="form__title" id="part-title{s}">Parteneri și sponsorizare</h3>
    <p class="form__intro">Spune-ne câteva lucruri despre compania ta și despre ce ai în minte. Revenim cu o propunere de discuție.</p>
  </div>
  <div class="form__grid">
    {field(f"p-company{s}", "Companie", inp(f"p-company{s}", "company", ac="organization", req=True), req=True)}
    {field(f"p-person{s}", "Persoană de contact", inp(f"p-person{s}", "name", ac="name", req=True), req=True)}
    {field(f"p-email{s}", "Email", inp(f"p-email{s}", "email", "email", ac="email", req=True, ph="contact@companie.ro"), req=True)}
    {field(f"p-tel{s}", "Telefon", inp(f"p-tel{s}", "phone", "tel", ac="tel", ph="0712 345 678"), opt=True)}
    {field(f"p-type{s}", "Tipul de parteneriat", select(f"p-type{s}", "type", PARTNER_TYPES, req=True), req=True, extra=' form__full')}
    {field(f"p-msg{s}", "Mesaj", f'<textarea class="textarea input" id="p-msg{s}" name="message" rows="5" minlength="10" required placeholder="Ce vă dorește compania să construiți împreună cu Academia?" @D></textarea>', req=True, extra=' form__full')}
  </div>
  {consent(s, "Sunt de acord ca datele de contact să fie folosite pentru a răspunde acestei solicitări, conform <a href='#'>Politicii de confidențialitate</a>.", f"pconsent{s}")}
  <div class="form__actions">{submit("Trimite solicitarea")}</div>
  <p class="form__status" role="status" aria-live="polite"></p>
</form>
{success("Mulțumim pentru interes.", "Am primit solicitarea companiei tale. Revenim cu un răspuns în câteva zile lucrătoare.")}
</div>'''

def paths(dark=False):
    items = [('i-shoe', 'Sunt la început', 'Pornești de la zero, în ritmul tău, cu pași mici și o comunitate care te așteaptă.', 'alergare-pentru-incepatori.html', 'Începe de aici'),
             ('i-route', 'Am un obiectiv personal', 'O distanță, un timp sau un obicei nou. Construim un plan care ține cont de viața ta.', 'obiectiv.html', 'Vezi cum lucrăm'),
             ('i-mountains', 'Mă pregătesc pentru trail sau concurs', 'Urcări, coborâri, ritm și strategie pentru ziua cursei tale.', 'trail-si-competitii.html', 'Pregătește-te')]
    out = '<div class="paths">\n'
    for i, t, d, h, c in items:
        out += f'  <article class="path-card"><span class="path-card__icon">{ic(i)}</span><h3>{t}</h3><p>{d}</p><a class="path-card__cta" href="{h}">{c} {ic("i-arrow-long")}</a></article>\n'
    out += '</div>\n<p class="paths__more">Ești o companie sau vrei să sprijini Academia? <a href="parteneri.html">Companii și parteneri ' + ic('i-arrow-long','icon icon--sm') + '</a></p>'
    return out

def steps(current=None):
    items = [('Prima discuție', 'Povestești de unde pornești și ce îți dorești. Fără formulare lungi.'), ('Stabilirea obiectivului', 'Alegem împreună un obiectiv realist și data la care vrei să ajungi la el.'), ('Primești planul', 'Un plan personalizat, pe înțelesul tău, adaptat programului tău.'), ('Urmărire și ajustare', 'Vorbim constant, vedem cum merge și schimbăm planul când viața o cere.')]
    out = '<ol class="steps">\n'
    for n, (t, d) in enumerate(items, 1):
        out += f'  <li class="step"><span class="step__num" aria-hidden="true">{n}</span><h3 class="step__title">{t}</h3><p class="step__text">{d}</p></li>\n'
    return out + '</ol>'

def offer():
    items = [('Plan personalizat', 'construit după obiectivul și timpul tău'), ('Grup online privat', 'un loc sigur pentru întrebări și motivație'), ('Sesiuni Q&amp;A cu Denisa', 'răspunsuri directe, nu generale'), ('Alergări de grup', 'ca să nu alergi singur/singură'), ('Întâlniri online', 'discuții, povești și învățat împreună')]
    li = ''.join(f'<li class="offer__item"><span class="offer__check">{CHECK}</span><span>{t}<small>{s}</small></span></li>' for t, s in items)
    return f'''<div class="offer">
  <span class="tape" aria-hidden="true"></span>
  <p class="section-label">În Academie</p>
  <h3 class="offer__title">Ce primești</h3>
  <ul class="offer__list">{li}</ul>
  <a class="btn btn--primary btn--arrow" href="#discutie-initiala"><span class="btn__label">Programează o discuție</span>{ic("i-arrow-long")}</a>
  <span class="hand hand--orange offer__hand" aria-hidden="true">în ritmul tău!</span>
</div>'''

def pricing():
    tiers = [('Start', 'Pentru cine abia începe sau revine după o pauză lungă.', ['Plan personalizat, 3 alergări pe săptămână', 'Grup online privat', 'Întâlniri online lunare'], False),
             ('Progres', 'Pentru cine are un obiectiv clar și vrea îndrumare constantă.', ['Tot ce include Start', 'Ajustări săptămânale ale planului', 'Sesiuni Q&amp;A cu Denisa', 'Alergări de grup'], True),
             ('Performanță', 'Pentru trail, concursuri și ținte ambițioase.', ['Tot ce include Progres', 'Strategie de cursă și ritm', 'Analiză după fiecare concurs'], False)]
    out = '<div class="pricing">\n'
    for n, f, l, feat in tiers:
        out += '<article class="price-card' + (' price-card--featured' if feat else '') + '">' + ('<span class="price-card__badge">Cel mai ales</span>' if feat else '')
        out += f'<h3 class="price-card__name">{n}</h3><p class="price-card__for">{f}</p><p class="price-card__price"><span class="price-card__amount ph">[preț]</span><span class="price-card__unit">lei / lună</span></p><p class="price-card__note">Plată lunară, o poți opri oricând.</p><ul class="price-card__list">' + ''.join(f'<li>{x}</li>' for x in l) + '</ul><a class="btn btn--primary" href="#discutie-initiala"><span class="btn__label">Programează o discuție</span></a></article>\n'
    out += '</div>\n<p class="pricing__guarantee">' + ic('i-safety') + '<span class="ph">[garanție — de confirmat]</span></p>\n<p class="pricing__note">Prețurile și pachetele sunt provizorii și se confirmă după discuția inițială.</p>'
    return out

def news_inline(s):
    return f'''<div class="form-wrap newsletter newsletter--inline">
<form data-form="newsletter" novalidate aria-labelledby="nl-title{s}">
  <p class="newsletter__magnet">{ic("i-plan")}Primele 4 săptămâni — plan gratuit</p>
  <h3 class="newsletter__title" id="nl-title{s}">Primește planul pe email</h3>
  <p class="small">Scriu rar și doar ce merită: idei de antrenament, povești din Academie și evenimente.</p>
  <div class="newsletter__row" style="margin-top:var(--space-4)">
    {field(f"n-email{s}", 'Adresa ta de email', inp(f"n-email{s}", "email", "email", ac="email", req=True, ph="Adresa ta de email"), hidelabel=True)}
    <button class="btn btn--primary" type="submit"><span class="btn__label">Vreau planul</span></button>
  </div>
  <label class="choice" for="n-consent{s}"><input type="checkbox" id="n-consent{s}" name="consent" value="da" required data-msg-required="Bifează acordul pentru a te abona."><span>Sunt de acord să primesc emailuri de la Denisa. Mă pot dezabona oricând. <a href="#">Confidențialitate</a>.</span></label>
  <p class="form__status" role="status" aria-live="polite"></p>
</form>
{success("Ți-am trimis planul.", "Verifică-ți inboxul (și folderul Promoții).", compact=True, reset=True).replace('Trimite alt mesaj','Folosește alt email')}
</div>'''

def news_band(s):
    return f'''<section class="newsletter newsletter--band bg-dark" aria-labelledby="nl-band-title{s}">
  <div class="container newsletter__inner">
    <div>
      <p class="section-label">Newsletter</p>
      <h2 id="nl-band-title{s}">Primele 4 săptămâni, pe înțelesul tău</h2>
      <p class="lead">Lasă-ne adresa ta și îți trimitem un plan gratuit de început: patru săptămâni, trei alergări pe săptămână, fără presiune.</p>
      <span class="hand hand--orange" style="--rot:-3deg">începe cu un singur pas</span>
    </div>
    <div class="form-wrap newsletter__panel">
      <form data-form="newsletter" novalidate>
        <p class="newsletter__magnet">{ic("i-plan")}Primele 4 săptămâni — plan gratuit</p>
        <div class="newsletter__row" style="margin-top:var(--space-4)">
          {field(f"nb-email{s}", "Email", inp(f"nb-email{s}", "email", "email", ac="email", req=True, ph="nume@domeniu.ro"), req=True)}
          <button class="btn btn--primary btn--arrow" type="submit"><span class="btn__label">Trimite-mi planul</span>{ic("i-arrow-long")}</button>
        </div>
        <label class="choice" for="nb-consent{s}"><input type="checkbox" id="nb-consent{s}" name="consent" value="da" required data-msg-required="Bifează acordul pentru a te abona."><span>Sunt de acord să primesc emailuri de la Denisa. Mă pot dezabona oricând. <a href="#">Confidențialitate</a>.</span></label>
        <p class="form__status" role="status" aria-live="polite"></p>
      </form>
      {success("Ți-am trimis planul.", "Verifică-ți inboxul. Dacă nu apare în câteva minute, uită-te în folderul Promoții.").replace('Trimite alt mesaj','Folosește alt email')}
    </div>
  </div>
</section>'''

FAQS = [('Am nevoie de experiență ca să încep?', 'Nu. Mulți dintre membrii Academiei au început de la zero. Primul plan pornește de la ce poți face azi, nu de la ce crezi că ar trebui să faci.'),
        ('Cât timp pe săptămână trebuie să am?', 'De obicei 3 alergări scurte pe săptămână sunt suficiente la început. Planul se adaptează programului tău, nu invers.'),
        ('Cum comunicăm între antrenamente?', 'Prin grupul online privat și prin sesiunile Q&amp;A cu Denisa. Poți pune întrebări oricând și primești răspunsuri clare.'),
        ('Cât costă și pot renunța?', 'Prețul se stabilește după ce discutăm. [de confirmat] Nu există contract pe termen lung.')]
def faq(s, single=True):
    out = '<div class="faq" data-faq' + (' data-single' if single else '') + '>\n'
    for n, (q, a) in enumerate(FAQS):
        out += f'  <details class="faq__item"' + (' open' if n == 0 else '') + f'><summary class="faq__q">{q}</summary><div class="faq__a"><p>{a}</p></div></details>\n'
    return out + '</div>'

def cookie(id, static=True, auto=False):
    return f'''<div class="cookie{" cookie--static" if static else ""}" role="dialog" aria-modal="false" aria-labelledby="ck-title{id}"{"" if static else " data-cookie data-cookie-auto=false hidden"}>
  <h3 class="cookie__title" id="ck-title{id}">Cookie-uri, pe scurt</h3>
  <p class="cookie__text">Folosim cookie-uri necesare pentru ca site-ul să funcționeze. Cu acordul tău, folosim și cookie-uri de analiză, ca să înțelegem ce îți este util. Citește mai multe în <a href="#">Politica de cookie-uri</a>.</p>
  <div class="cookie__settings" hidden>
    <div class="cookie__row"><label class="switch"><input type="checkbox" role="switch" checked disabled><span class="switch__track"></span>Necesare</label><p>Fac site-ul să funcționeze. Nu pot fi oprite.</p></div>
    <div class="cookie__row"><label class="switch"><input type="checkbox" role="switch" name="cookie-analytics"><span class="switch__track"></span>Analiză</label><p>Statistici anonime despre cum este folosit site-ul.</p></div>
    <div class="cookie__row"><label class="switch"><input type="checkbox" role="switch" name="cookie-marketing"><span class="switch__track"></span>Marketing</label><p>Măsurarea campaniilor și reclame relevante.</p></div>
  </div>
  <div class="cookie__actions">
    <button class="btn btn--primary" type="button" data-cookie-accept>Acceptă tot</button>
    <button class="btn btn--secondary" type="button" data-cookie-refuse>Refuz</button>
    <button class="cookie__link" type="button" data-cookie-settings aria-expanded="false">Setări</button>
  </div>
</div>'''

def kit(s):
    return f'''<div class="form">
  <div class="form__grid">
    {field(f"k-text{s}", "Text", inp(f"k-text{s}", "text", ph="Nume și prenume", req=True, ac="name"), req=True, help="Text de ajutor sub câmp.")}
    {field(f"k-email{s}", "Email", inp(f"k-email{s}", "email", "email", ph="nume@domeniu.ro", ac="email"), opt=True)}
    {field(f"k-tel{s}", "Telefon", inp(f"k-tel{s}", "tel", "tel", ph="0712 345 678", ac="tel"), opt=True)}
    {field(f"k-sel{s}", "Select", select(f"k-sel{s}", "sel", LEVELS))}
    {field(f"k-ta{s}", "Textarea", f'<textarea class="textarea input" id="k-ta{s}" rows="4" placeholder="Mesajul tău"></textarea>', extra=" form__full")}
  </div>
  <div class="form__grid">
    <div class="field is-invalid">
      <label class="field__label" for="k-err{s}">Stare: eroare <span class="req" aria-hidden="true">*</span></label>
      <input class="input" id="k-err{s}" type="email" value="ana@" aria-invalid="true" aria-describedby="k-err{s}-e">
      <p class="field__error" id="k-err{s}-e">Introdu o adresă de email validă.</p>
    </div>
    <div class="field is-valid">
      <label class="field__label" for="k-ok{s}">Stare: valid</label>
      <input class="input" id="k-ok{s}" type="email" value="ana@domeniu.ro" aria-describedby="k-ok{s}-s">
      <p class="field__success" id="k-ok{s}-s">Arată bine.</p>
    </div>
    <div class="field is-disabled">
      <label class="field__label" for="k-dis{s}">Stare: dezactivat</label>
      <input class="input" id="k-dis{s}" type="text" value="Nu poate fi editat" disabled>
    </div>
    <div class="field">
      <label class="field__label" for="k-ro{s}">Stare: doar citire</label>
      <input class="input" id="k-ro{s}" type="text" value="Valoare fixă" readonly>
    </div>
  </div>
  <fieldset class="field"><legend class="field__legend">Casete și variante</legend>
    <div class="choice-group">
      <label class="choice"><input type="checkbox"><span>Casetă bifabilă</span></label>
      <label class="choice"><input type="checkbox" checked><span>Bifată</span></label>
      <label class="choice"><input type="checkbox" disabled><span>Dezactivată</span></label>
      <label class="choice"><input type="radio" name="kr{s}"><span>Radio</span></label>
      <label class="choice"><input type="radio" name="kr{s}" checked><span>Selectat</span></label>
    </div>
  </fieldset>
  {consent(s + "k", None, f"k-consent{s}").replace(' required', '').replace('<span class="req" aria-hidden="true">*</span>', '')}
  <div class="form__actions">
    <button class="btn btn--primary btn--arrow" type="button"><span class="btn__label">Trimite</span>{ic("i-arrow-long")}</button>
    <button class="btn btn--primary is-loading" type="button" aria-busy="true"><span class="btn__label">Se trimite…</span></button>
    <button class="btn btn--primary" type="button" disabled>Dezactivat</button>
  </div>
</div>'''

def radio_demo(s, err=False):
    return radio_cards(s + 'x', name=f'rd{s}', req=False, err='Alege o variantă pentru a continua.' if err else None)

CSS_INLINE = '''
body { background: var(--bg-paper); }
.cg-hero { padding: calc(var(--header-h) + 64px) 0 56px; }
.cg-hero h1 { font-size: clamp(44px, 5vw, 68px); color: var(--text-on-light); margin: var(--space-3) 0 var(--space-4); }
.cg-hero .lead { max-width: 62ch; }
.cg-toc { display: grid; grid-template-columns: repeat(auto-fill, minmax(230px, 1fr)); gap: 0 var(--space-6); margin: var(--space-7) 0 0; padding: 0; list-style: none; counter-reset: toc; border-top: 1px solid var(--border-light); }
.cg-toc li { counter-increment: toc; border-bottom: 1px solid var(--border-light); }
.cg-toc a { display: flex; gap: 14px; align-items: baseline; padding: 14px 0; font-size: 12px; font-weight: 600; letter-spacing: .12em; text-transform: uppercase; color: var(--text-on-light); }
.cg-toc a::before { content: counter(toc, decimal-leading-zero); color: var(--accent-on-light); font-weight: 500; }
.cg-toc a:hover { color: var(--accent-on-light); }
.cg-section { padding-block: clamp(56px, 7vw, 96px); scroll-margin-top: 20px; }
.cg-head { max-width: 760px; margin-bottom: var(--space-7); }
.cg-head h2 { margin: var(--space-2) 0 var(--space-3); }
.cg-head p { margin: 0; }
.cg-head code, .cg-note code { font-size: .86em; padding: 1px 6px; border-radius: 2px; background: rgba(13,13,11,.08); color: inherit; }
.bg-dark .cg-head code, .bg-coal .cg-head code, .cg-panel.bg-dark code { background: rgba(233,226,213,.12); }
.cg-variant { margin: var(--space-7) 0 var(--space-4); font-size: 11px; font-weight: 600; letter-spacing: .18em; text-transform: uppercase; color: var(--text-muted); display: flex; align-items: center; gap: 12px; }
.cg-variant::after { content: ""; flex: 1; height: 1px; background: currentColor; opacity: .25; }
.cg-section.bg-dark .cg-variant, .cg-section.bg-coal .cg-variant, .cg-panel.bg-dark .cg-variant { color: var(--text-on-dark-muted); }
.cg-panel { padding: clamp(24px, 4vw, 48px); border-radius: var(--radius-card); margin-top: var(--space-6); }
.cg-panel > .cg-variant:first-child { margin-top: 0; }
.cg-cols { display: grid; grid-template-columns: repeat(2, minmax(0,1fr)); gap: var(--space-7); align-items: start; }
.cg-note { font-size: 13px; color: var(--text-muted); margin-top: var(--space-4); }
.cg-header-demo { display: flex; align-items: center; justify-content: space-between; padding: 0 var(--space-5); height: 72px; border-radius: 4px; }
.cg-phone { width: 390px; max-width: 100%; border: 1px solid var(--border-dark); border-radius: 28px; overflow: hidden; background: var(--bg-paper); }
.cg-phone__body { padding: 28px 20px 40px; color: var(--text-body); font-size: 14px; }
.cg-chip { display: inline-flex; gap: 8px; align-items: center; margin-top: var(--space-4); }
@media (max-width: 900px) { .cg-cols { grid-template-columns: 1fr; gap: var(--space-6); } }
'''

def sec(id, num, title, note, body, bg='bg-paper', torn=True, extra=''):
    t = ' torn-top' if torn else ''
    return f'''<section class="cg-section {bg}{t}" id="{id}" aria-labelledby="{id}-h">
  <div class="container">
    <div class="cg-head">
      <p class="section-label">{num:02d} · Componentă</p>
      <h2 id="{id}-h">{title}</h2>
      <p>{note}</p>
    </div>
{body}
  </div>
</section>
'''

def dark_panel(inner, label='Variantă pe fundal închis'):
    return f'<div class="cg-panel bg-dark"><p class="cg-variant">{label}</p>\n{inner}\n</div>'
def var(label): return f'<p class="cg-variant">{label}</p>'

toc = [('formulare', 'Kit de formulare'), ('discutie-initiala', 'Discuție inițială'), ('parteneri', 'Parteneri și sponsorizare'), ('alegere-drum', 'Alegerea drumului'), ('proces', 'Procesul în 4 pași'), ('oferta', 'Ce primești'), ('preturi', 'Prețuri'), ('newsletter', 'Newsletter'), ('faq', 'Întrebări frecvente'), ('cookie', 'Banner cookie'), ('limba', 'Selector de limbă'), ('cta-sticky', 'CTA fix pe mobil'), ('cta-band', 'Bandă CTA')]

secs = []
secs.append(sec('formulare', 1, 'Kit de formulare', 'Câmpuri, selecturi, casete, carduri radio, stări (ajutor, eroare, valid, dezactivat), buton cu stare de încărcare. Clase: <code>.field .field__label .req .input .textarea .select .choice .choice--consent .radio-card .btn.is-loading</code>. Pe fundal închis (<code>.bg-dark</code> sau <code>.on-dark</code>) totul se adaptează automat.',
    var('Fundal hârtie') + kit('p') + var('Carduri radio, stare de eroare') + radio_demo('p', err=True)
    + dark_panel(kit('d') + '\n' + var('Carduri radio') + radio_demo('d')), torn=False))
secs.append(sec('discutie-initiala', 2, 'Formularul „Programează o discuție inițială”', 'Validare în browser (<code>conversion.js</code>), erori accesibile (<code>aria-invalid</code> + <code>aria-describedby</code>), focus pe primul câmp greșit, stare de succes fără backend. Atribut: <code>data-form="discussion"</code>. Preselectare din URL: <a href="?drum=incepator#discutie-initiala">?drum=incepator</a>, <a href="?drum=obiectiv#discutie-initiala">?drum=obiectiv</a>, <a href="?drum=trail#discutie-initiala">?drum=trail</a>. Telefonul devine obligatoriu dacă alegi contact prin telefon sau WhatsApp.',
    '<div style="max-width:980px">' + discussion('') + '</div>', bg='bg-paper-alt'))
secs.append(sec('parteneri', 3, 'Formularul „Parteneri și sponsorizare”', 'Aceeași mecanică, <code>data-form="partner"</code>. Aici pe fundal închis, cu foaia de hârtie (<code>.form--card</code> rămâne hârtie datorită <code>.on-paper</code>).',
    '<div style="max-width:980px" class="on-dark-wrap">' + partner('').replace('<form class="form form--card"', '<form class="form form--card on-paper"').replace('<div class="form-success"', '<div class="form-success on-paper"') + '</div>', bg='bg-dark'))
secs.append(sec('alegere-drum', 4, 'Selectorul de drum (public)', 'Trei carduri mari, tot cardul este link (<code>::after</code> pe CTA), plus legătura discretă „Companii și parteneri”. Clase: <code>.paths .path-card .path-card__icon .path-card__cta .paths__more</code>. Țintele: <code>alergare-pentru-incepatori</code>, <code>obiectiv</code>, <code>trail-si-competitii</code>.',
    var('Fundal hârtie') + paths() + dark_panel(paths()), bg='bg-paper'))
secs.append(sec('proces', 5, 'Procesul în 4 pași', 'Orizontal pe desktop, cu o potecă punctată între pași, vertical sub 760px. Clase: <code>.steps .step .step__num .step__title .step__text</code> (listă ordonată <code>&lt;ol&gt;</code>).',
    var('Fundal hârtie') + steps() + dark_panel(steps()), bg='bg-paper-alt'))
secs.append(sec('oferta', 6, 'Cardul „Ce primești”', 'Listă cu bife, bandă adezivă și un strop de scris de mână. Clase: <code>.offer .offer__title .offer__list .offer__item .offer__check .offer__hand</code>.',
    '<div class="cg-cols"><div>' + var('Fundal hârtie') + offer() + '</div><div class="cg-panel bg-dark" style="margin-top:0">' + var('Fundal închis') + offer() + '</div></div>', bg='bg-paper'))
secs.append(sec('preturi', 7, 'Carduri de preț', 'Trei pachete, unul recomandat (<code>.price-card--featured</code>). Prețurile sunt <span class="ph">[marcatori de poziție]</span>, de înlocuit. Clase: <code>.pricing .price-card .price-card__badge .price-card__price .price-card__list .pricing__guarantee .ph</code>.',
    var('Fundal hârtie') + pricing() + dark_panel(pricing()), bg='bg-paper-alt'))
secs.append(sec('newsletter', 8, 'Newsletter', 'Variantă în rând (<code>.newsletter--inline</code>) și variantă bandă (<code>.newsletter--band</code>), cu magnetul de lead „Primele 4 săptămâni — plan gratuit” (text provizoriu). Atribut: <code>data-form="newsletter"</code>.',
    '<div class="cg-cols"><div>' + var('Inline, hârtie') + news_inline('a') + '</div><div class="cg-panel bg-dark" style="margin-top:0">' + var('Inline, fundal închis') + news_inline('b') + '</div></div>', bg='bg-paper') )
secs.append(news_band('a').replace('<section class="newsletter newsletter--band bg-dark"', '<section class="newsletter newsletter--band bg-dark torn-top" id="newsletter-banda"').replace('aria-labelledby="nl-band-title"', 'aria-labelledby="nl-band-title"'))
secs.append(sec('faq', 9, 'Întrebări frecvente', '<code>&lt;details&gt;/&lt;summary&gt;</code> stilizat, funcționează fără JS. Cu <code>data-faq data-single</code> JS lasă un singur răspuns deschis. Clase: <code>.faq .faq__item .faq__q .faq__a</code>.',
    var('Fundal hârtie') + faq('p') + dark_panel(faq('d', single=False)), bg='bg-paper'))
secs.append(sec('cookie', 10, 'Banner de consimțământ cookie', 'Acceptă / Refuz / Setări. Alegerea se salvează în <code>localStorage</code> (cheia <code>cookie-consent</code>, cu try/catch) și emite evenimentul <code>cookie-consent</code>. Pe site, se montează o singură dată înainte de <code>&lt;/body&gt;</code>; aici este afișat static, iar butonul de mai jos pornește bannerul real.',
    var('Aspect (static)') + '<div style="max-width:760px">' + cookie('s') + '</div>' + '<div class="cluster" style="margin-top:var(--space-5)"><button class="btn btn--secondary" type="button" data-cookie-reset>Afișează bannerul real</button><span class="cg-note" style="margin:0">Se afișează în josul ecranului. <code>data-cookie-open</code> îl redeschide, de exemplu din subsol.</span></div>', bg='bg-paper-alt') + cookie('live', static=False))
secs.append(sec('limba', 11, 'Selector de limbă RO / EN', 'Minimal, moștenește culoarea din antet. Clase: <code>.lang-switch</code> (+ <code>.lang-switch--globe</code>), <code>aria-current</code> pe limba activă, <code>lang</code> și <code>hreflang</code> pe linkuri. Este montat deja în antetul acestei pagini.',
    '<div class="cg-cols"><div><p class="cg-variant" style="margin-top:0">Antet deschis</p><div class="cg-header-demo" style="background:var(--stone);border:1px solid var(--border-light);color:var(--text-on-light)"><span class="label">Denisa Dragomir</span><div class="lang-switch lang-switch--globe" role="group" aria-label="Limba"><a href="#" lang="ro" hreflang="ro" aria-current="true">RO</a><span aria-hidden="true">/</span><a href="#" lang="en" hreflang="en">EN</a></div></div></div>'
    '<div><p class="cg-variant" style="margin-top:0">Antet închis</p><div class="cg-header-demo bg-coal" style="color:var(--text-on-dark)"><span class="label" style="color:var(--text-on-dark)">Denisa Dragomir</span><div class="lang-switch" role="group" aria-label="Limba"><a href="#" lang="ro" hreflang="ro">RO</a><span aria-hidden="true">/</span><a href="#" lang="en" hreflang="en" aria-current="true">EN</a></div></div></div></div>', bg='bg-paper'))
secs.append(sec('cta-sticky', 12, 'CTA fix pe mobil', 'Bară fixă în josul ecranului, vizibilă doar sub 700px. Cu JS apare după derulare și dispare lângă subsol. Clase: <code>.sticky-cta</code>, atribut <code>data-sticky-cta</code>. Mai jos, aspectul (<code>.sticky-cta--static</code>); pe un ecran îngust, bara reală apare în josul acestei pagini.',
    '<div class="cg-phone"><div class="cg-phone__body"><p class="label" style="color:var(--accent-on-light)">Conținutul paginii</p><p>Text din pagină…</p></div><div class="sticky-cta sticky-cta--static"><a class="btn btn--primary btn--block" href="#discutie-initiala"><span class="btn__label">Programează o discuție</span></a></div></div>', bg='bg-paper-alt'))
cta = '''<section class="cta-band bg-coal torn-top" id="cta-band" aria-labelledby="cta-band-h">
  <div class="container cta-band__inner">
    <div>
      <p class="section-label">Hai să vorbim</p>
      <h2 id="cta-band-h">Discutăm despre antrenamente</h2>
      <p class="lead">O discuție scurtă, fără obligații. Ne spui unde ești acum și unde vrei să ajungi.</p>
    </div>
    <div class="cta-band__actions"><a class="btn btn--primary btn--arrow" href="#discutie-initiala"><span class="btn__label">Programează o discuție</span>''' + ic('i-arrow-long') + '''</a><span class="hand hand--orange" aria-hidden="true">te așteptăm!</span></div>
  </div>
</section>'''
secs.append(sec('cta-band-doc', 13, 'Bandă CTA', 'Închidere de pagină: titlu + buton. Clase: <code>.cta-band .cta-band__inner .cta-band__actions</code>, pe <code>.bg-coal</code>, <code>.bg-dark</code> sau <code>.bg-paper</code>. Exemplu live imediat sub această secțiune.', '', bg='bg-paper', torn=False).replace('<div class="cg-head">','<div class="cg-head" style="margin-bottom:0">'))
secs.append(cta)
secs.append('''<section class="cta-band bg-paper-alt torn-top" aria-labelledby="cta-band-h2"><div class="container cta-band__inner"><div><h2 id="cta-band-h2">Discutăm despre antrenamente</h2><p class="lead">Variantă pe hârtie.</p></div><div class="cta-band__actions"><a class="btn btn--primary btn--arrow" href="#discutie-initiala"><span class="btn__label">Programează o discuție</span>''' + ic('i-arrow-long') + '''</a></div></div></section>''')

tocl = ''.join(f'<li><a href="#{i}">{t}</a></li>' for i, t in toc)
page = f'''<!doctype html>
<html lang="ro">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Componente de conversie — Academia de alergare</title>
  <meta name="robots" content="noindex">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Caveat:wght@400;500&family=Cormorant+Garamond:wght@300;400;500;600&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/tokens.css">
  <link rel="stylesheet" href="css/base.css">
  <link rel="stylesheet" href="css/components/conversion.css">
  <style>{CSS_INLINE}</style>
  <script src="js/main.js" defer></script>
  <script src="js/conversion.js" defer></script>
</head>
<body>
<a class="skip-link" href="#main">Sari la conținut</a>

{header}

<main id="main">
<section class="cg-hero bg-paper">
  <div class="container">
    <p class="section-label">Sistem de design · Conversie</p>
    <h1>Componente de conversie</h1>
    <p class="lead">Formulare, selectorul de drum, procesul în pași, oferta, prețurile, newsletterul, întrebările frecvente, cookie-urile, limba și apelurile la acțiune. Fiecare apare pe fundal hârtie și pe fundal închis. Încearcă formularele: validarea este reală, trimiterea este simulată.</p>
    <nav aria-label="Cuprins"><ol class="cg-toc">{tocl}</ol></nav>
  </div>
</section>

{"".join(secs)}
</main>

<div class="sticky-cta" data-sticky-cta><a class="btn btn--primary btn--block" href="#discutie-initiala"><span class="btn__label">Programează o discuție</span></a></div>

{footer}
</body>
</html>
'''
(site/'components-conversion.html').write_text(page)
print(len(page))
