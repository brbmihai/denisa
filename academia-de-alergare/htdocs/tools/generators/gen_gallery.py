import sys, os; sys.path.insert(0, os.path.dirname(os.path.abspath(__file__)))
from gen_common import *

CSS = '''  <style>
    body { background: var(--paper-cool); }
    .cg-hero { padding: calc(var(--header-h) + 72px) 0 80px; }
    .cg-hero h1 { margin: var(--space-3) 0 var(--space-4); color: var(--text-on-dark); }
    .cg-hero .lead { max-width: 62ch; }
    .cg-toc { padding-block: var(--space-8); background: var(--paper-cool); color: var(--text-body); --heading-color: var(--text-on-light); border-bottom: 1px solid var(--border-light); }
    .cg-toc ol { counter-reset: t; display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 0 var(--space-6); margin-top: var(--space-5); }
    .cg-toc li { counter-increment: t; border-bottom: 1px solid var(--border-light); }
    .cg-toc a { display: flex; gap: var(--space-3); padding: 14px 0; font-size: 15px; color: var(--text-on-light); }
    .cg-toc a::before { content: counter(t, decimal-leading-zero); font-size: 11px; letter-spacing: .12em; color: var(--accent-on-light); padding-top: 4px; font-weight: 600; }
    .cg-toc a:hover { color: var(--accent-on-light); }
    .cg-head { padding-block: var(--space-8) var(--space-6); background: var(--paper-cool); color: var(--text-body); --heading-color: var(--text-on-light); scroll-margin-top: 0; border-top: 6px solid var(--coal); }
    .cg-head h2 { margin-bottom: var(--space-3); }
    .cg-head p { max-width: 74ch; font-size: 15px; }
    .cg-head code, .cg-classes { font-family: ui-monospace, Menlo, monospace; font-size: 12px; line-height: 1.8; color: var(--ink-body); }
    .cg-classes { display: block; margin-top: var(--space-3); padding: 10px 14px; background: var(--paper-card); border-left: 3px solid var(--accent); max-width: 100%; overflow-wrap: anywhere; }
    .cg-demo { position: relative; padding-block: var(--space-8) var(--space-8); }
    .cg-demo__tag { position: absolute; top: 14px; left: var(--gutter); font-size: 10px; letter-spacing: .18em; text-transform: uppercase; font-weight: 600; opacity: .6; }
    .cg-demo .story-hero { padding-top: var(--space-8); }
    .cg-demo .article-head .breadcrumbs { margin-bottom: var(--space-5); }
    .cg-sub { margin: var(--space-7) 0 var(--space-4); font-size: 11px; letter-spacing: .16em; text-transform: uppercase; font-weight: 600; opacity: .7; }
    .cg-sub:first-child { margin-top: 0; }
    .cg-narrow { max-width: 420px; }
    .cg-two { display: grid; grid-template-columns: minmax(0,1fr) 420px; gap: var(--space-7); align-items: start; }
    @media (max-width: 900px) { .cg-two { grid-template-columns: 1fr; } }
    .cg-note { font-size: 13px; opacity: .75; margin-top: var(--space-4); max-width: 70ch; }
  </style>
'''

def section(id, n, title, usage, classes, fn, only=None, tag_paper='Pe hârtie', tag_dark='Pe fundal închis'):
    o = f'''<section id="{id}" class="cg-head" aria-labelledby="{id}-t">
  <div class="container">
    <p class="section-label">{n:02d} · Componentă</p>
    <h2 id="{id}-t">{title}</h2>
    <p>{usage}</p>
    <code class="cg-classes">{classes}</code>
  </div>
</section>
'''
    if only != 'dark':
        o += f'<div class="cg-demo bg-paper"><span class="cg-demo__tag">{tag_paper}</span><div class="container">\n{fn("p")}\n</div></div>\n'
    if only != 'paper':
        o += f'<div class="cg-demo bg-dark"><span class="cg-demo__tag">{tag_dark}</span><div class="container">\n{fn("d")}\n</div></div>\n'
    return o

# ---------- data ----------
def ba(frm, to, unit, label):
    return f'<p class="ba"><span class="ba__from">{frm}</span><span class="visually-hidden"> la </span>{ico("arrow-long","icon ba__arrow")}<span class="ba__to">{to}<small>{unit}</small></span><span class="ba__label">{label}</span></p>'
KIND = {'start':'Început','goal':'Obiectiv personal','trail':'Trail'}
def story_card(name, age, kind, quote, b, img, variant='', cap='', rot='-2deg', featured=False, flag=False):
    cls = 'story-card' + (' story-card--polaroid' if 'pol' in variant else '') + (' story-card--featured' if featured else '')
    photo_attr = f' data-cap="{cap}" style="--rot:{rot}"' if 'pol' in variant else ''
    fl = '<span class="story-card__flag hand hand--orange" style="--rot:4deg">povestea lunii</span>' if flag else ''
    return f'''<article class="{cls}">{fl}
  <figure class="story-card__photo"{photo_attr}><img src="{IMG}{img}" alt="Portretul lui {name}" loading="lazy"></figure>
  <div class="story-card__body">
    <p class="story-card__meta"><span class="tag tag--dot" data-kind="{kind}">{KIND[kind]}</span><span>{name}, {age} de ani</span></p>
    <h3><a class="stretched" href="#">{name}</a></h3>
    <blockquote class="story-card__quote"><p>{quote}</p></blockquote>
    {ba(*b)}
    <span class="link-arrow">Citește povestea {ARROW}</span>
  </div>
</article>'''
STORIES = [
 ('Maria',42,'start','Nu credeam că pot alerga 30 de minute. Acum aștept alergarea de sâmbătă.',('0','5','km','alergați fără pauză'),'member-maria.jpg'),
 ('Andrei',35,'goal','Voiam să-mi cunosc limita. Am coborât sub două ore la semimaraton.',('2:25','1:52','h','timp la semimaraton'),'member-andrei.jpg'),
 ('Elena',51,'trail','Prima cursă de munte, la 51 de ani. Am terminat zâmbind.',('0','21','km','primul trail'),'member-elena.jpg'),
]
def stories_grid(s, pol=False, featured=True):
    out=[]
    if featured:
        out.append(story_card('Sonia',38,'goal','Am învățat că nu trebuie să alerg mai repede ca să progresez, ci mai constant.',('10','42','km','de la 10 km la primul maraton'),'member-sonia.jpg','pol' if pol else '', 'Sonia, 2026','-1.5deg',True,True))
    for i,st in enumerate(STORIES):
        out.append(story_card(*st, variant='pol' if pol else '', cap=st[0], rot=['-2deg','1.5deg','-1deg'][i]))
    return '<div class="story-grid">\n'+'\n'.join(out)+'\n</div>'

def f_stories(s): return '<p class="cg-sub">Grilă · variantă blob + card evidențiat</p>' + stories_grid(s) + '<p class="cg-sub">Variantă polaroid</p>' + stories_grid(s, pol=True, featured=False)

# story detail
def f_story_hero(s):
    return f'''<div class="story-hero bg-dark" style="margin-inline: calc(-1 * var(--gutter)); padding-inline: var(--gutter)">
  <nav class="breadcrumbs" aria-label="Breadcrumb" style="margin-bottom: var(--space-6)"><ol><li><a href="#">Acasă</a></li><li><a href="#">Poveștile alergătorilor</a></li><li aria-current="page">Maria</li></ol></nav>
  <div class="story-hero__inner">
    <div>
      <div class="tag-list"><span class="tag tag--dot" data-kind="start">Început</span><span class="tag">Membră din 2025</span></div>
      <h1>Maria</h1>
      <p class="story-hero__meta">42 de ani<span>·</span>Cluj-Napoca<span>·</span>Contabilă</p>
      <p class="lead">„Nu credeam că pot alerga 30 de minute fără oprire. Astăzi alerg 5 kilometri și îmi caut singură traseele noi.”</p>
    </div>
    <div class="story-hero__photo"><img src="{IMG}about-photo-2.jpg" alt="Maria, la finalul unei alergări de grup">
      <p class="hand hand--light story-hero__hand" style="--rot:-5deg">primii 5 km!</p></div>
  </div>
</div>'''

def f_story_body(s):
    return f'''<div class="story-steps">
  <section class="story-section"><div class="story-section__head"><span class="story-section__num">01</span><h2 class="story-section__title">De unde am pornit</h2></div>
    <div class="story-section__body"><p>Lucram opt ore pe zi la birou, urcam două etaje și rămâneam fără aer. Încercasem de trei ori să încep să alerg și de fiecare dată renunțam după o săptămână: mă dureau gambele, mă simțeam ridicolă.</p><p>Text exemplu — de înlocuit cu povestea reală, scrisă împreună cu membrul și aprobată de acesta.</p></div></section>
  <section class="story-section"><div class="story-section__head"><span class="story-section__num">02</span><h2 class="story-section__title">Obiectivul</h2></div>
    <div class="story-section__body"><p>Mi-am propus ceva mic și concret: să alerg 30 de minute fără să mă opresc, până la ziua mea de naștere. Denisa m-a întrebat ce înseamnă pentru mine „mic” și am construit planul de acolo.</p></div></section>
  <section class="story-section"><div class="story-section__head"><span class="story-section__num">03</span><h2 class="story-section__title">Drumul</h2></div>
    <div class="story-section__body"><p>Am început cu minute de alergare alternate cu mers, de trei ori pe săptămână. Au fost săptămâni în care am sărit antrenamente și săptămâni în care am alergat mai mult decât planul. Planul s-a ajustat de fiecare dată, fără reproșuri.</p><ul class="cg-flow" style="list-style: disc; padding-left: 1.2em"><li>Săptămânile 1–4: alternanță mers / alergare</li><li>Săptămânile 5–8: blocuri de 10 minute</li><li>Săptămânile 9–12: 30 de minute continuu</li></ul></div></section>
  <section class="story-section"><div class="story-section__head"><span class="story-section__num">04</span><h2 class="story-section__title">Rezultatul</h2></div>
    <div class="story-section__body"><p>Am alergat 30 de minute în săptămâna a zecea. Mai important: am găsit un grup cu care ies sâmbăta dimineața și un obicei care nu mai depinde de motivație.</p></div></section>
</div>
<div class="stats stats--ruled" style="max-width: 1000px; margin: var(--space-8) auto">
  <div class="stat"><span class="stat__value"><span data-count="12">12</span><small>săpt.</small></span><span class="stat__label">de la prima alergare</span></div>
  <div class="stat"><span class="stat__value"><span data-count="5">5</span><small>km</small></span><span class="stat__label">cea mai lungă alergare</span></div>
  <div class="stat"><span class="stat__value"><span data-count="3">3</span><small>/ săpt.</small></span><span class="stat__label">antrenamente</span></div>
</div>
<blockquote class="pullquote"><p>Nu am devenit alt om. Am devenit omul care iese la alergat și atât.</p><cite>Maria, 42 de ani</cite></blockquote>
<div class="photo-pair" style="margin-block: var(--space-8)">
  <figure class="polaroid polaroid--thick" style="--rot:0deg"><span class="tape"></span><img src="{IMG}life-photo-3.jpg" alt="Maria, la prima alergare, în ianuarie"><figcaption>ianuarie, prima ieșire</figcaption></figure>
  <figure class="polaroid polaroid--thick" style="--rot:0deg"><span class="tape" style="--tape-x:60%;--tape-r:-5deg"></span><img src="{IMG}beginner-prog-2.jpg" alt="Maria, după 5 kilometri, în aprilie"><figcaption>aprilie, 5 km</figcaption></figure>
</div>
<p class="consent-note">{ico('lock')}<span>Povestea, fotografiile și rezultatele sunt publicate cu acordul scris al Mariei. Poți cere oricând modificarea sau eliminarea lor, scriind la <a href="#">[adresă de e-mail — de confirmat]</a>. <a href="#">Politica de confidențialitate</a>.</span></p>'''

# testimonials
TEST = [
 ('Am venit cu emoții și cu un plan făcut de mine, care nu mergea. Denisa m-a ascultat mai întâi. Abia apoi a început să-mi scrie antrenamentele.','Maria','42 de ani, membră din 2025','member-maria.jpg'),
 ('Nu m-am simțit niciodată „prea lent”. Aici contează că vii, nu cât de repede alergi.','Andrei','35 de ani, semimaraton','member-andrei.jpg'),
 ('Planul se schimbă când viața se schimbă. Asta a făcut diferența pentru mine, ca mamă.','Sonia','38 de ani, 42 km','member-sonia.jpg'),
 ('Prima mea cursă de munte, la 51 de ani. Nu aș fi ajuns la start fără grup.','Elena','51 de ani, trail','member-elena.jpg'),
 ('Sâmbăta dimineața este cea mai bună parte a săptămânii mele.','Luca','29 de ani, grup de sâmbătă','member-luca.jpg'),
]
def tcard(q,n,d,img,lg=False):
    return f'<figure class="testimonial{" testimonial--lg" if lg else ""}"><blockquote><p>{q}</p></blockquote><figcaption class="testimonial__who"><img class="testimonial__avatar" src="{IMG}{img}" alt="" loading="lazy"><span><strong>{n}</strong>{d}</span></figcaption></figure>'
def f_testi(s):
    slides = '\n'.join(f'<li class="t-slider__slide">{tcard(*t)}</li>' for t in TEST)
    return f'''<p class="cg-sub">Card pentru mărturie</p>
<div class="grid" style="grid-template-columns: repeat(auto-fit, minmax(300px, 1fr))">{tcard(*TEST[0])}{tcard(*TEST[1])}</div>
<p class="cg-sub">Slider compact</p>
<section class="t-slider" aria-roledescription="carousel" aria-label="Mărturii ale membrilor">
  <div class="t-slider__viewport" tabindex="0" role="group" aria-label="Mărturii, derulează orizontal"><ul class="t-slider__track">
{slides}
  </ul></div>
  <div class="t-slider__controls" hidden>
    <button type="button" class="t-slider__btn" data-prev aria-label="Mărturia anterioară">{ico('prev')}</button>
    <button type="button" class="t-slider__btn" data-next aria-label="Mărturia următoare">{ico('next')}</button>
    <span class="t-slider__status" role="status" aria-live="polite">Mărturia 1 din {len(TEST)}</span>
    <span class="t-slider__dots"></span>
  </div>
</section>
<p class="cg-note">Mărturiile se publică doar cu acordul persoanei (vezi <code>.consent-note</code>).</p>'''

# events
LEVEL = {1:'Ușor',2:'Mediu',3:'Dificil'}
def event_card(day, mon, year, kind, kindlbl, title, place, dist=None, elev=None, level=None, past=False, cta=None):
    meta = f'<span>{ico("pin")}{place}</span>'
    if dist: meta += f'<span>{ico("route")}{dist}</span>'
    if elev: meta += f'<span>{ico("mountains")}{elev}</span>'
    if level: meta += f'<span class="level" data-level="{level}"><i></i><i></i><i></i><span class="level__txt">{LEVEL[level]}</span></span>'
    if past: right = f'<span class="event-card__status">Eveniment încheiat</span><a class="link-arrow" href="#">Vezi galeria {ARROW}</a>'
    else: right = f'<a class="link-arrow" href="#">{cta or "Detalii și înscriere"} {ARROW}</a>'
    return f'''<article class="event-card{' is-past' if past else ''}">
  <div class="event-card__date"><span class="event-card__day">{day}</span><span class="event-card__month">{mon}</span><span class="event-card__year">{year}</span></div>
  <div class="event-card__body"><span class="tag tag--dot" data-kind="{kind}">{kindlbl}</span><h3><a class="stretched" href="#">{title}</a></h3><p class="meta-line">{meta}</p></div>
  <div class="event-card__cta">{right}</div>
</article>'''
UP = [
 ('14','Dec','2026','group','Alergare de grup','Alergare de duminică în Pădurea Băneasa','București',"8 km","+60 m",1),
 ('20','Dec','2026','online','Întâlnire online','Q&amp;A cu Denisa: planul pentru primul semimaraton','Online',"60 min",None,None),
 ('17','Ian','2027','race','Concurs','Cross de iarnă, Cluj-Napoca','Cluj-Napoca',"10 km","+120 m",2),
 ('06','Mar','2027','camp','Tabără','Tabăra de trail din Bucegi (3 nopți)','Bucegi',"18 km / zi","+900 m",3),
]
PAST = [
 ('12','Oct','2026','race','Concurs','Semimaratonul Brașovului — membrii Academiei','Brașov',"21 km","+180 m",2),
 ('28','Sep','2026','group','Alergare de grup','Prima ieșire în Postăvarul','Poiana Brașov',"12 km","+450 m",3),
 ('05','Sep','2026','online','Întâlnire online','Cum alegi pantofii de alergare','Online',"45 min",None,None),
]
def f_events(s):
    up = '\n'.join(event_card(*e) for e in UP)
    pa = '\n'.join(event_card(*e, past=True) for e in PAST)
    return f'''<p class="cg-sub">Card — viitor și trecut</p>
<div class="event-list-stack">{event_card(*UP[0])}{event_card(*UP[1])}{event_card(*PAST[0], past=True)}</div>
<p class="cg-sub">Listă cu taburi (role=tablist, săgeți / Home / End)</p>
<div class="event-tabs" data-tabs>
  <div class="event-tabs__list" role="tablist" aria-label="Alergări și evenimente">
    <button type="button" role="tab" id="tab-up-{s}" class="event-tabs__tab" aria-selected="true" aria-controls="panel-up-{s}">Următoarele<span class="event-tabs__count">{len(UP)}</span></button>
    <button type="button" role="tab" id="tab-past-{s}" class="event-tabs__tab" aria-selected="false" aria-controls="panel-past-{s}" tabindex="-1">Trecute<span class="event-tabs__count">{len(PAST)}</span></button>
  </div>
  <div role="tabpanel" id="panel-up-{s}" class="event-tabs__panel" aria-labelledby="tab-up-{s}" tabindex="0"><div class="event-list-stack">{up}</div></div>
  <div role="tabpanel" id="panel-past-{s}" class="event-tabs__panel" aria-labelledby="tab-past-{s}" tabindex="0"><div class="event-list-stack">{pa}</div></div>
</div>'''

def f_summary(s):
    return f'''<div class="cg-two"><aside class="event-summary" aria-labelledby="es-{s}">
  <div class="event-summary__head"><p class="label">Alergare de grup</p><h3 id="es-{s}">Duminică în Pădurea Băneasa</h3></div>
  <dl class="event-summary__list">
    <div class="event-summary__row">{ico('calendar')}<dt>Data și ora</dt><dd>Duminică, 14 decembrie 2026, 09:30</dd></div>
    <div class="event-summary__row">{ico('pin')}<dt>Locul</dt><dd>Pădurea Băneasa, București</dd></div>
    <div class="event-summary__row">{ico('flag')}<dt>Punct de întâlnire</dt><dd>[Intrarea dinspre lac — de confirmat]</dd></div>
    <div class="event-summary__row">{ico('route')}<dt>Distanță</dt><dd>8 km, în ritm de conversație</dd></div>
    <div class="event-summary__row">{ico('mountains')}<dt>Diferență de nivel</dt><dd>+60 m</dd></div>
    <div class="event-summary__row">{ico('runner')}<dt>Nivel</dt><dd><span class="level" data-level="1"><i></i><i></i><i></i><span class="level__txt">Ușor — pentru oricine alergă 30 de minute</span></span></dd></div>
    <div class="event-summary__row">{ico('bag')}<dt>Ce să aduci</dt><dd><ul><li>încălțări de alergare</li><li>apă (0,5 l)</li><li>haine în straturi</li></ul></dd></div>
  </dl>
  <div class="event-summary__cta"><a class="btn btn--primary" href="#">Mă înscriu</a><p>Locurile sunt limitate. Primești confirmarea pe e-mail.</p></div>
</aside>
<div class="stack"><h3 class="h3">Cum folosești caseta</h3><p>Caseta rezumă datele practice ale unui eveniment, lângă descrierea lui. Pe pagina de eveniment se așază în coloana din dreapta; sub 900 px trece sub titlu. Rândurile sunt o listă de definiții (<code>dl</code>), deci cititoarele de ecran citesc perechile etichetă–valoare.</p><p class="small" style="opacity:.7">Câmpurile marcate cu paranteze pătrate se completează la publicare.</p></div></div>'''

# journal
def f_journal(s):
    chips = ''.join(f'<button type="button" class="tag" data-cat="{k}" aria-pressed="false">{v}</button>' for k,v in CATS.items())
    n = 7 if s=='p' else 4
    return f'''<div data-filter="jg-{s}" class="journal-filter" hidden>
  <div class="chips" role="group" aria-label="Filtrează după categorie"><button type="button" class="tag" data-cat="toate" aria-pressed="true">Toate</button>{chips}</div>
  <p class="journal-filter__status" role="status" aria-live="polite" data-filter-status></p>
</div>
<div>
<div class="journal-grid" id="jg-{s}">
{articles_html(n)}
</div>
<p class="journal-empty" data-filter-empty hidden>Nu există încă articole în această categorie.</p>
</div>
<p class="cg-note">Chips-urile sunt ascunse fără JavaScript (toate articolele rămân vizibile). În producție pot fi linkuri către pagini de categorie.</p>'''

def f_card_variants(s):
    return f'''<div class="grid grid--3">
{journal_card(*ARTICLES[2], flag='Nou')}
{journal_card(*ARTICLES[3])}
{journal_card(*ARTICLES[4], variant='compact')}
</div>'''

# article
def f_article(s):
    return f'''<header class="article-head">
  <nav class="breadcrumbs" aria-label="Breadcrumb"><ol><li><a href="#">Acasă</a></li><li><a href="#">Jurnal</a></li><li><a href="#">Antrenamente</a></li><li aria-current="page">De ce ritmul ușor este cea mai importantă alergare</li></ol></nav>
  <span class="tag">Antrenamente</span>
  <h1>De ce ritmul ușor este cea mai importantă alergare a săptămânii</h1>
  <div class="article-meta">
    <span class="article-meta__author"><img src="{IMG}about-portrait-cutout.jpg" alt="">Denisa Dragomir</span>
    <span>{ico('calendar')}<time datetime="2026-11-01">1 noiembrie 2026</time></span>
    <span>{ico('clock')}6 min de citit</span>
  </div>
  <p class="lead">Dacă poți vorbi în timp ce alergi, ești unde trebuie. Iată de ce majoritatea alergărilor tale ar trebui să se simtă aproape prea ușoare.</p>
</header>
<div class="article-cover"><img src="{IMG}community-hero-clean.jpg" alt="Patru alergători pe o creastă, la apus"></div>
<div class="article-body" style="margin-top: var(--space-8)">
  <p>Când am început să antrenez, cea mai frecventă greșeală pe care o vedeam nu era lipsa de efort, ci prea mult efort. Aproape toți alergătorii noi aleargă toate antrenamentele la același ritm: nici lent, nici rapid, ci „destul de obositor”.</p>
  <h2>Ce înseamnă, de fapt, ritm ușor</h2>
  <p>Ritmul ușor este cel la care poți ține o conversație în propoziții întregi. Nu e un ritm de plimbare și nu e rușinos. E ritmul la care corpul tău construiește baza pe care se sprijină tot restul.</p>
  <ul><li>Poți vorbi fără să gâfâi între cuvinte.</li><li>La final, simți că ai fi putut continua încă 10 minute.</li><li>A doua zi, picioarele sunt obosite, dar nu dureroase.</li></ul>
  <aside class="callout"><p class="callout__title">Sfatul Denisei</p><p>Dacă ai îndoieli, încetinește. Nimeni nu a ratat o cursă pentru că a alergat prea încet la antrenament.</p></aside>
  <h3>Cum îl găsești fără ceas</h3>
  <p>Testul vorbirii funcționează la fel de bine ca orice pulsometru. Recită cu voce tare o strofă dintr-o poezie pe care o știi. Dacă nu reușești, ești prea repede.</p>
  <figure><img src="{IMG}about-photo-2.jpg" alt="Denisa alergând pe o potecă de munte"><figcaption>Ritmul ușor arată așa: privirea sus, umerii relaxați, respirația liniștită.</figcaption></figure>
  <blockquote><p>Mai întâi construiești consecvența. Viteza vine singură, mai târziu.</p><cite>Denisa Dragomir</cite></blockquote>
  <h3>Un plan simplu pentru prima lună</h3>
  <ol><li>Alergi ușor de trei ori pe săptămână, 20–30 de minute.</li><li>Adaugi 5 minute la una dintre alergări în fiecare săptămână.</li><li>În săptămâna a patra, reduci volumul și te odihnești.</li></ol>
  <div class="inline-cta"><div><h3>Vrei un plan făcut pentru tine?</h3><p>Hai să vorbim despre obiectivul tău. Prima discuție este fără obligații.</p></div><a class="btn btn--primary" href="#">Programează o discuție</a></div>
  <p>Data viitoare când ieși la alergat, lasă ceasul în buzunar și ascultă-ți respirația.</p>
</div>
<div style="max-width: var(--measure); margin: var(--space-7) auto"><div class="share"><span class="share__label">Distribuie</span>
  <a class="share__link" href="#" aria-label="Distribuie pe Facebook">{ico('facebook')}</a>
  <a class="share__link" href="#" aria-label="Distribuie pe WhatsApp">{ico('chat')}</a>
  <a class="share__link" href="#" aria-label="Trimite prin e-mail">{ico('mail')}</a>
  <button type="button" class="share__link" data-copy-link="">{ico('link')}<span data-label>Copiază linkul</span></button></div></div>
<aside class="author-box" aria-label="Despre autor"><img class="author-box__photo" src="{IMG}about-portrait-cutout.jpg" alt="Denisa Dragomir">
  <div><p class="label">Scris de</p><h3>Denisa Dragomir</h3><p>Alergătoare, antrenor și mamă. Conduce Academia de alergare și crede că oricine poate progresa în ritmul lui. [Biografie scurtă — de confirmat]</p><a class="link-arrow" href="about.html">Despre Denisa {ARROW}</a></div></aside>
<div class="related" style="margin-top: var(--space-9)"><div class="related__head"><h2 class="h2--sm">Citește și</h2><a class="link-arrow" href="#">Toate articolele {ARROW}</a></div>
<div class="journal-grid">{journal_card(*ARTICLES[0], variant='compact')}{journal_card(*ARTICLES[5], variant='compact')}{journal_card(*ARTICLES[2], variant='compact')}</div></div>'''

def f_article_blocks(s):
    return f'''<div class="article-body" style="color: var(--text-on-dark-muted); --heading-color: var(--text-on-dark)">
<aside class="callout"><p class="callout__title">Sfatul Denisei</p><p>Notebook-ul se poate așeza pe orice fundal.</p></aside>
<div class="inline-cta"><div><h3>Hai să vorbim despre obiectivul tău</h3><p>Prima discuție este fără obligații.</p></div><a class="btn btn--primary" href="#">Programează o discuție</a></div>
<div class="share"><span class="share__label">Distribuie</span><a class="share__link" href="#" aria-label="Facebook">{ico('facebook')}</a><a class="share__link" href="#" aria-label="WhatsApp">{ico('chat')}</a><a class="share__link" href="#" aria-label="E-mail">{ico('mail')}</a><button type="button" class="share__link" data-copy-link="">{ico('link')}<span data-label>Copiază linkul</span></button></div>
</div>'''

# partners
def plogo(i): return f'<li><div class="partner-logo"><svg viewBox="0 0 200 80" role="img" aria-label="Logo partener {i}, înlocuiește cu logo real"><rect x="1" y="1" width="198" height="78" rx="4"/><text x="100" y="45" text-anchor="middle">[Logo partener]</text></svg></div></li>'
def f_partners(s):
    return f'''<ul class="partner-strip" aria-label="Parteneri">{''.join(plogo(i) for i in range(1,6))}</ul>
<p class="cg-sub">Beneficii pentru parteneri</p>
<div class="benefits">
  <div class="benefit">{ico('community')}<h3>Vizibilitate în comunitate</h3><p>Logo-ul tău în fața unei comunități active, la evenimente și în jurnal.</p></div>
  <div class="benefit">{ico('events')}<h3>Evenimente împreună</h3><p>Alergări de grup și întâlniri online găzduite sau sprijinite de brandul tău.</p></div>
  <div class="benefit">{ico('heart')}<h3>Sănătate la locul de muncă</h3><p>Programe de alergare pentru echipe, potrivite oricărui nivel.</p></div>
  <div class="benefit">{ico('mountains')}<h3>Impact local</h3><p>Sprijini oameni care încep să se miște și povești care inspiră. [de confirmat]</p></div>
</div>'''

# gallery
GAL = [('community-hero-clean.jpg','Întâlnirea membrilor, la apus','wide'),('life-photo-1.jpg','Pe poteca din Postăvarul',''),('beginner-prog-1.jpg','Alergare de dimineață','tall'),('life-photo-2.jpg','Pauză după urcare',''),('about-photo-1.jpg','Denisa, la start',''),('life-photo-3.jpg','După alergarea de sâmbătă',''),('about-photo-2.jpg','Coborâre pe potecă','wide'),('beginner-prog-3.jpg','Primii kilometri',''),('beginner-prog-2.jpg','Ritm ușor','')]
def f_gallery(s):
    items=''.join(f'<li class="gallery__cell{(" gallery__cell--"+c) if c else ""}"><a class="gallery__item" href="{IMG}{im}" data-caption="{cp}"><img src="{IMG}{im}" alt="{cp}" loading="lazy"><span class="gallery__zoom">{ico("zoom")}</span></a></li>' for im,cp,c in GAL)
    return f'<ul class="gallery" aria-label="Galerie foto">{items}</ul><p class="cg-note">Click / Enter deschide lightbox-ul: Esc închide, săgețile stânga / dreapta navighează, focusul revine pe miniatura de la care ai pornit. Pe telefon: swipe.</p>'

# creds
def f_creds(s):
    items = [('trophy','[an]','Clasare pe podium la [competiție]'),('medal','[an]','Finalistă la [cursă], [distanță]'),('mountains','[an]','Rezultat în clasamentul general, [serie de curse]'),('cert','[an]','Certificare de antrenor, [organizație]'),('runner','[ani]','Ani de experiență în coaching, [număr] alergători'),('community','[an]','Fondatoarea Academiei de alergare')]
    li=''.join(f'<li class="cred">{ico(i)}<span class="cred__year">{y}</span><span class="cred__title">{t}</span><span class="cred__note placeholder-mark">[de confirmat]</span></li>' for i,y,t in items)
    return f'<ul class="creds">{li}</ul><p class="cg-note">Doar rezultate verificate și aprobate de Denisa. Fiecare câmp marcat „[de confirmat]” se înlocuiește înainte de publicare.</p>'

# stats
def stat(v,u,l,icon=None,suffix=''):
    ic=f'<span class="stat__icon">{ico(icon)}</span>' if icon else ''
    return f'<div class="stat">{ic}<span class="stat__value"><span data-count="{v.replace(".","")}" data-suffix="{suffix}">{v}{suffix}</span><small>{u}</small></span><span class="stat__label">{l}</span></div>'
def f_stats(s):
    S = lambda cls='': f'''<div class="stats {cls}">{stat('120','','membri în Academie','community','+')}{stat('18.400','km','alergați împreună în 2026','route')}{stat('48','','alergări de grup pe an','events')}{stat('24','','povești publicate','heart')}</div>'''
    return f'<p class="cg-sub">Linii (ruled)</p>{S("stats--ruled")}<p class="cg-sub">Cutii (boxed, ca .stat-box)</p>{S("stats--boxed")}<p class="cg-sub">Centrat, fără decor</p>{S("stats--center")}<p class="cg-note">Cifre exemplu. Numerele cresc o singură dată la scroll; fără JS sau cu „reduce motion” apare direct valoarea finală.</p>'

# breadcrumbs
def f_bc(s):
    return '''<div class="cg-flow">
<nav class="breadcrumbs" aria-label="Breadcrumb"><ol><li><a href="#">Acasă</a></li><li aria-current="page">Jurnal</li></ol></nav>
<nav class="breadcrumbs" aria-label="Breadcrumb (nivel 3)"><ol><li><a href="#">Acasă</a></li><li><a href="#">Poveștile alergătorilor</a></li><li aria-current="page">Maria</li></ol></nav>
<nav class="breadcrumbs" aria-label="Breadcrumb (nivel 4)"><ol><li><a href="#">Acasă</a></li><li><a href="#">Jurnal</a></li><li><a href="#">Antrenamente</a></li><li aria-current="page">De ce ritmul ușor este cea mai importantă alergare a săptămânii</li></ol></nav></div>'''

TOC = [('povesti','Cardul poveștilor alergătorilor'),('poveste-detaliu','Pagina unei povești (blocuri)'),('marturii','Mărturii și slider'),('evenimente','Evenimente: card, listă, taburi'),('eveniment-sumar','Caseta de rezumat a evenimentului'),('jurnal','Jurnal: listă și filtre'),('jurnal-card','Cardul de articol: variante'),('articol','Șablon de articol'),('articol-blocuri','Blocuri de articol pe fundal închis'),('parteneri','Parteneri și beneficii'),('galerie','Galerie și lightbox'),('credentiale','Realizări și credențiale'),('statistici','Statistici'),('breadcrumbs','Breadcrumbs'),('pagini','Pagini 404 și mulțumire')]

out = head('Componente de conținut — Denisa Dragomir','Galeria componentelor de conținut: povești, evenimente, jurnal, articol, mărturii, parteneri, galerie, statistici.', CSS, noindex=True) + header('povesti').replace(' aria-current="page"','') + '<main id="main">\n'
out += f'''<section class="cg-hero bg-dark"><div class="container"><p class="section-label">Sistem de design · Conținut</p><h1 class="h1-home">Componente de conținut</h1>
<p class="lead">Poveștile alergătorilor, evenimente, jurnal și articol, mărturii, parteneri, galerie, credențiale și statistici. Fiecare componentă apare pe hârtie și pe fundal închis. Textele sunt exemple, de înlocuit cu conținut real.</p></div></section>
<nav class="cg-toc" aria-label="Cuprins"><div class="container"><p class="section-label section-label--ink">Cuprins</p><ol>{''.join(f'<li><a href="#{i}">{t}</a></li>' for i,t in TOC)}</ol></div></nav>
'''
n=0
def S(*a, **k):
    global n; n+=1; return section(a[0], n, *a[1:], **k)
out += S('povesti','Cardul poveștilor alergătorilor','Fotografie (blob sau polaroid), nume, vârstă, etichetă de traseu (Început / Obiectiv personal / Trail), citat scurt, cifre înainte → după și link. Întregul card este clicabil prin linkul din titlu. Varianta evidențiată ocupă tot rândul grilei.','.story-grid > .story-card [--polaroid | --featured] · __photo __body __meta __quote __flag · .ba (__from __arrow __to __label) · .tag.tag--dot[data-kind=start|goal|trail]', f_stories)
out += S('poveste-detaliu','Pagina unei povești: blocuri','Hero de poveste, patru secțiuni numerotate („De unde am pornit / Obiectivul / Drumul / Rezultatul”), rând de cifre, citat evidențiat, pereche de fotografii și nota de consimțământ cu text mic. Blocurile se pot reordona sau omite.','.story-hero (__inner __photo __meta __hand) · .story-steps > .story-section (__head __num __title __body) · .stats · .pullquote · .photo-pair · .consent-note', lambda s: f_story_hero(s) if s=='d' else '', only='dark')
out += f'<div class="cg-demo bg-paper"><span class="cg-demo__tag">Pe hârtie</span><div class="container">{f_story_body("p")}</div></div>\n<div class="cg-demo bg-dark"><span class="cg-demo__tag">Pe fundal închis</span><div class="container">{f_story_body("d").replace("data-count","data-x")}</div></div>\n'
out += S('marturii','Mărturii și slider','Cardul de mărturie funcționează singur sau în slider. Sliderul este un rând derulabil cu snap, funcțional și fără JavaScript. Cu JS apar butoanele, punctele și starea anunțată de cititoarele de ecran (aria-live).','.testimonial (__who __avatar, --lg) · .t-slider (__viewport __track __slide __controls __btn __status __dots)', f_testi)
out += S('evenimente','Alergări și evenimente','Card cu bloc de dată, tip (alergare de grup / întâlnire online / concurs / tabără), locație, distanță, diferență de nivel și dificultate. Starea „trecut” este estompată și trimite la galerie. Taburile „Următoarele / Trecute” sunt accesibile (săgeți, Home, End); fără JS se văd ambele liste.','.event-card [.is-past] (__date __day __month __year __body __cta __status) · .level[data-level=1|2|3] · .tag--dot[data-kind=group|online|race|camp] · .event-tabs[data-tabs] (__list __tab __count __panel)', f_events)
out += S('eveniment-sumar','Caseta de rezumat a evenimentului','Datele practice într-un loc: dată, loc, punct de întâlnire, distanță, diferență de nivel, nivel, ce să aduci, apel la acțiune „Mă înscriu”.','.event-summary (__head __list __row __cta)', f_summary)
out += S('jurnal','Jurnal: listă și filtre','Articol recomandat pe tot rândul, grilă de carduri și filtre pe cele cinci categorii. Filtrarea este anunțată (aria-live) și se face fără reîncărcare.','.journal-filter[data-filter] > .chips > .tag[data-cat][aria-pressed] · .journal-grid > .journal-card[data-category] · .journal-card--featured', f_journal)
out += S('jurnal-card','Cardul de articol: variante','Etichetă de categorie, titlu, rezumat (maxim 3 rânduri), dată și timp de citit, imagine 4:3. Variantă compactă pentru „Citește și”, cu etichetă de steag pentru articole noi.','.journal-card (__media __body __excerpt __flag, --featured, --compact) · .meta-line', f_card_variants)
out += S('articol','Șablon de articol','Breadcrumbs, titlu, meta (autor, dată, timp de citit), introducere, copertă, corp de text (h2/h3, liste, citat, figură cu legendă), casetă de sfat în stil de caiet, CTA în text, distribuire, caseta autorului și articole similare.','.article-head · .article-meta · .article-cover · .article-body (h2 h3 ul ol blockquote figure figcaption) · .callout · .inline-cta · .share (__link) · .author-box · .related', f_article, only='paper')
out += S('articol-blocuri','Blocuri de articol pe fundal închis','Caseta de caiet, CTA-ul din text și linkurile de distribuire se adaptează pe fundal închis.','.callout · .inline-cta · .share', f_article_blocks, only='dark')
out += S('parteneri','Parteneri și beneficii','Bandă de logo-uri (aici sigle de substituție, SVG text „[Logo partener]”) și blocul de beneficii pentru parteneri noi.','.partner-strip > li > .partner-logo (svg) · .benefits > .benefit', f_partners)
out += S('galerie','Galerie și lightbox','Grilă cu celule late sau înalte. Lightbox-ul folosește elementul dialog: focus prins în fereastră, Esc, săgeți, swipe, anunț „n / total” și întoarcerea focusului pe miniatură. Fără JS linkurile deschid imaginea.','.gallery > .gallery__cell[--wide|--tall] > a.gallery__item[data-caption] · .lightbox (__fig __img __cap __btn __close __prev __next __count)', f_gallery)
out += S('credentiale','Realizări și credențiale (Denisa)','Fâșie de realizări cu marcaje „[de confirmat]” până la verificarea datelor.','.creds > .cred (__year __title __note) · .placeholder-mark', f_creds)
out += S('statistici','Statistici','Componentă unică ce înlocuiește .stats din v1 și .stat-box din v2: pictogramă opțională, valoare, unitate și etichetă; variante ruled, boxed și centrată.','.stats [--ruled | --boxed | --center] > .stat (__icon __value __label) · [data-count][data-suffix][data-prefix]', f_stats)
out += S('breadcrumbs','Breadcrumbs','Listă ordonată în nav cu aria-label, pagina curentă marcată cu aria-current. Titlurile lungi se taie cu puncte de suspensie.','nav.breadcrumbs > ol > li > a · li[aria-current=page]', f_bc)
out += f'''<section id="pagini" class="cg-head" aria-labelledby="pagini-t"><div class="container"><p class="section-label">{n+1:02d} · Pagini complete</p><h2 id="pagini-t">Pagini 404 și mulțumire</h2><p>Pagini întregi, construite din componentele sistemului: <a href="404.html" style="text-decoration: underline">404.html</a> și <a href="multumim.html" style="text-decoration: underline">multumim.html</a> (confirmarea după trimiterea unui formular).</p><code class="cg-classes">.util-hero (__num __check __actions) · .steps-next · .link-list</code></div></section>
</main>
'''
out += footer()
(ROOT/'components-content.html').write_text(out)
print(len(out))
