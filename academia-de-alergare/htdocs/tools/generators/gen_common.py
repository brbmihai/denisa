import re, pathlib
ROOT = pathlib.Path(__file__).resolve().parents[2]
sprite = (ROOT/'assets/icons.svg').read_text()
SYMS = {m.group(1): (m.group(2), m.group(3)) for m in re.finditer(r'<symbol id="([^"]+)" viewBox="([^"]+)">(.*?)</symbol>', sprite, re.S)}
EXTRA = {
 'i-clock': '<circle cx="12" cy="12" r="8.5"/><path d="M12 7v5l3 2"/>',
 'i-check': '<path d="m5 12.5 4.5 4.5L19 7.5"/>',
 'i-share': '<circle cx="6" cy="12" r="2.5"/><circle cx="18" cy="6" r="2.5"/><circle cx="18" cy="18" r="2.5"/><path d="m8.2 10.8 7.6-3.6M8.2 13.2l7.6 3.6"/>',
 'i-link': '<path d="M10 14a4 4 0 0 0 5.700 0l3-3a4 4 0 0 0-5.700-5.700l-1 1M14 10a4 4 0 0 0-5.700 0l-3 3a4 4 0 0 0 5.700 5.700l1-1"/>',
 'i-mail': '<rect x="3.5" y="5.5" width="17" height="13" rx="2"/><path d="m4 7 8 6 8-6"/>',
 'i-chat': '<path d="M4 20l1.300-4A8 8 0 1 1 8 18.700z"/>',
 'i-facebook': '<path d="M14 8.500h2.500V5H14a3 3 0 0 0-3 3v2H8.500v3H11v6h3v-6h2.500l.5-3h-3z"/>',
 'i-trophy': '<path d="M8 4h8v5a4 4 0 0 1-8 0zM8 6H5v1a3 3 0 0 0 3 3M16 6h3v1a3 3 0 0 1-3 3M12 13v4M8.500 20h7M10 17h4"/>',
 'i-medal': '<circle cx="12" cy="15" r="4.500"/><path d="m8.500 3 3.500 6.500L15.500 3M12 12.500v5"/>',
 'i-cert': '<rect x="3.500" y="5" width="17" height="11" rx="1.500"/><path d="M7 9h10M7 12h6M9 16l-1 4 3-1.500 3 1.500-1-4"/>',
 'i-zoom': '<circle cx="11" cy="11" r="6"/><path d="m20 20-4.500-4.500M11 8.500v5M8.500 11h5"/>',
 'i-lock': '<rect x="5" y="10.500" width="14" height="9.500" rx="2"/><path d="M8 10.500V8a4 4 0 0 1 8 0v2.500"/>',
 'i-prev': '<path d="m15 5-7 7 7 7"/>',
 'i-next': '<path d="m9 5 7 7-7 7"/>',
 'i-flag': '<path d="M5 21V4M5 5h12l-2 3.500L17 12H5"/>',
 'i-bag': '<path d="M7 8h10l1 12H6zM9.500 8V6.500a2.500 2.500 0 0 1 5 0V8"/>',
}
for k,v in EXTRA.items(): SYMS[k] = ('0 0 24 24', v)
def ico(name, cls='icon', extra=''):
    vb, body = SYMS['i-'+name] if 'i-'+name in SYMS else SYMS[name]
    return f'<svg class="{cls}" aria-hidden="true" data-icon="i-{name}" viewBox="{vb}"{extra}>{body}</svg>'
ARROW = ico('arrow-long','icon link-arrow__icon')

def head(title, desc, extra_css='', body_class='', noindex=False, extra_head=''):
    return f'''<!doctype html>
<html lang="ro">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{title}</title>
  <meta name="description" content="{desc}">
  {'<meta name="robots" content="noindex">' if noindex else ''}
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Caveat:wght@400;500&family=Cormorant+Garamond:wght@300;400;500;600&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/tokens.css">
  <link rel="stylesheet" href="css/base.css">
  <link rel="stylesheet" href="css/components/content.css">
{extra_css}  <script src="js/main.js" defer></script>
  <script src="js/content.js" defer></script>
</head>
<body{(' class="'+body_class+'"') if body_class else ''}>
<a class="skip-link" href="#main">Sari la conținut</a>
'''

def header(active=None):
    cur = lambda k: ' aria-current="page"' if active==k else ''
    return f'''<header class="site-header">
  <div class="site-header__inner">
    <a class="logo" href="index.html" aria-label="Denisa Dragomir — acasă">
      {ico('mark','icon logo__mark')}
      <span class="logo__name">Denisa</span><span class="logo__sub">Dragomir</span>
    </a>
    <button class="nav-toggle" aria-expanded="false" aria-controls="primary-nav" aria-label="Meniu">{ico('menu')}</button>
    <nav class="site-nav" id="primary-nav" aria-label="Principal">
      <ul class="site-nav__list">
        <li><a class="site-nav__link" href="index.html">Acasă</a></li>
        <li><a class="site-nav__link" href="community.html">Academia</a></li>
        <li class="has-dropdown">
          <button class="site-nav__link site-nav__trigger" aria-expanded="false" aria-haspopup="true">Antrenamente {ico('chevron-down','icon icon--sm')}</button>
          <ul class="site-nav__dropdown">
            <li><a href="beginner-running.html">Alergare pentru începători</a></li>
            <li><a href="ultra-running.html">Trail și competiții</a></li>
          </ul>
        </li>
        <li><a class="site-nav__link" href="components-content.html#povesti"{cur('povesti')}>Povești</a></li>
        <li><a class="site-nav__link" href="about.html">Despre Denisa</a></li>
        <li><a class="site-nav__link" href="components-content.html#jurnal"{cur('jurnal')}>Jurnal</a></li>
        <li><a class="site-nav__link" href="#">Contact</a></li>
      </ul>
      <a class="btn btn--outline-light site-header__cta" href="#">Programează o discuție</a>
    </nav>
  </div>
</header>
'''

def footer():
    return f'''<footer class="site-footer bg-coal">
  <div class="container site-footer__inner">
    <a class="logo" href="index.html" aria-label="Denisa Dragomir — acasă">
      {ico('mark','icon logo__mark')}
      <span class="logo__name">Denisa</span><span class="logo__sub">Dragomir</span>
    </a>
    <nav class="site-footer__nav" aria-label="Subsol">
      <a href="index.html">Acasă</a><a href="community.html">Academia</a><a href="beginner-running.html">Începători</a><a href="ultra-running.html">Trail</a><a href="components-content.html#povesti">Povești</a><a href="about.html">Despre Denisa</a><a href="components-content.html#jurnal">Jurnal</a><a href="#">Contact</a>
    </nav>
    <div class="site-footer__social">
      <a href="#" aria-label="Instagram">{ico('instagram')}</a>
      <a href="#" aria-label="YouTube">{ico('youtube')}</a>
      <a href="#" aria-label="Strava">{ico('strava')}</a>
    </div>
  </div>
  <p class="site-footer__legal">&copy; 2026 Denisa Dragomir. Alergăm împreună. Progresăm fiecare în ritmul lui.</p>
</footer>
</body>
</html>
'''

IMG = 'assets/img/'
def journal_card(title, cat, excerpt, date, mins, img, variant='', flag=None, href='#'):
    flagh = f'<span class="journal-card__flag">{flag}</span>' if flag else ''
    return f'''<article class="journal-card{(' journal-card--'+variant) if variant else ''}" data-category="{cat}">
  <div class="journal-card__media"><img src="{IMG}{img}" alt="" loading="lazy">{flagh}</div>
  <div class="journal-card__body">
    <span class="tag">{CATS[cat]}</span>
    <h3><a class="stretched" href="{href}">{title}</a></h3>
    <p class="journal-card__excerpt">{excerpt}</p>
    <p class="meta-line"><span>{ico('calendar')}<time datetime="{date[0]}">{date[1]}</time></span><span>{ico('clock')}{mins} min de citit</span></p>
  </div>
</article>'''
CATS = {'inceput':'Începutul alergării','antrenamente':'Antrenamente','trail':'Trail','competitii':'Competiții','povesti':'Poveștile membrilor'}
ARTICLES = [
 ('Primii 30 de minute: cum începi să alergi fără să te chinui','inceput','Alternezi mersul cu alergarea, respiri pe nas și lași ceasul acasă. Iată planul simplu cu care au pornit cei mai mulți dintre noi, fără dureri și fără rușine.',('2026-11-08','8 nov. 2026'),7,'beginner-prog-1.jpg'),
 ('De ce ritmul ușor este cea mai importantă alergare a săptămânii','antrenamente','Dacă poți vorbi în timp ce alergi, ești unde trebuie. Despre răbdare, bază aerobă și motivul pentru care mulți aleargă prea tare.',('2026-11-01','1 nov. 2026'),6,'about-photo-2.jpg'),
 ('Cum te pregătești pentru prima coborâre tehnică','trail','Pași scurți, privirea înainte, genunchii moi. Câteva exerciții pe care le poți face și pe o potecă obișnuită de lângă oraș.',('2026-10-24','24 oct. 2026'),9,'life-photo-2.jpg'),
 ('Ziua cursei: ce mănânci, ce porți, ce lași acasă','competitii','O listă practică pentru dimineața dinaintea startului, ca să te concentrezi pe cursă și nu pe detalii.',('2026-10-15','15 oct. 2026'),5,'life-photo-1.jpg'),
 ('Povestea Elenei: prima cursă de munte, la 51 de ani','povesti','De la plimbări de duminică la o linie de sosire în Postăvarul. Elena ne povestește ce a mers, ce nu și ce ar face altfel.',('2026-10-05','5 oct. 2026'),8,'about-photo-1.jpg'),
 ('Forță pentru alergători: trei exerciții de zece minute','antrenamente','Nu ai nevoie de sală. Ai nevoie de zece minute, o saltea și constanță — de două ori pe săptămână.',('2026-09-27','27 sept. 2026'),6,'beginner-prog-3.jpg'),

 ('Semimaratonul Brașovului: ce am învățat alături de membrii Academiei','competitii','Zece alergători, un singur start. Ce a mers bine, ce am schimba și ce am luat acasă de la prima noastră cursă împreună.',('2026-09-18','18 sept. 2026'),8,'life-photo-1.jpg'),
]
def articles_html(n=6, featured=True, ids=''):
    out=[]
    for i,a in enumerate(ARTICLES[:n]):
        if i==0 and featured: out.append(journal_card(*a, variant='featured', flag='Articolul lunii'))
        else: out.append(journal_card(*a))
    return '\n'.join(out)
