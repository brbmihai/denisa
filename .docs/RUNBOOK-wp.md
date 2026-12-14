# Runbook — WordPress `wp/`

Cum e construit site-ul și cum lucrezi cu el. Regulile scurte: `.cursor/rules/project.mdc`.
Integrările: `.docs/SITE-INTEGRATIONS.md`.

## Mediul local

| | |
|---|---|
| URL | `https://wp.denisadragomir.ro` (doar local, prin `/etc/hosts`) |
| Document root | `wp/`, vhost `denisadragomir.conf`, **PHP 8.1-FPM** |
| Bază de date | `academia`, prefix `wpa_`, user `admin` (credențiale în `.docs/.env`) |
| WordPress | 7.2, `ro_RO`, permalink `/%postname%/`, fus `Europe/Bucharest` |
| Admin | `/wp-admin`, user `admin` — parola în `.docs/.env`, cheia `NEW_WP_USER_admin` |
| WP-CLI | `.scripts/wpn <comandă>` |

`.htaccess` e scris de mână în `wp/.htaccess`. Dacă permalink-urile dau 404 după o schimbare de
structură, rescrie-l sau rulează `.scripts/wpn rewrite flush --hard`.

## Arhitectura temei

**Astra 4.14.4 e temă părinte și atât.** Toată munca e în tema copil `academia`:

- `inc/enqueue.php` golește lista de assets a Astrei (`astra_theme_assets` → array gol),
  șterge CSS-ul dinamic și face o trecere de curățenie peste orice handle `astra-*`.
- `functions.php` scoate de pe `wp_footer` și `wp_body_open` **orice callback al unei clase
  Astra** — asta elimină butonul „Scroll to Top" și scriptul de breakpoint, fără să depindă de
  numele intern al vreunui singleton (Astra le schimbă între versiuni; un `remove_action` scris
  pe un singleton inexistent aruncă fatal error).
- `header.php` / `footer.php` nu apelează nicio acțiune Astra, deci markup-ul ei nu se randează.
- `page.php` există ca să nu câștige `page.php` din Astra (WordPress îl preferă în locul lui
  `index.php` din copil, iar al Astrei deschide un al doilea `<main id="main">`). Randează paginile
  legale și orice pagină nouă din admin, din editorul de blocuri.
- `global-styles` (presetările din theme.json-ul Astrei, 15 KB) e dezactivat pe cele 9 pagini de
  design și păstrat pe jurnal, unde articolele chiar folosesc blocuri.

Rezultat: zero clase `ast-*`, un singur `<main>`.

### Straturile de CSS și JS

`inc/profiles.php` ține un tabel: pentru fiecare pagină, clasa de pe `<body>`, fișierul din
`css/pages/`, componentele și scripturile. Două reguli:

1. cascada e `tokens → base → reveal → componente → pagină` și nu se schimbă;
2. `reveal.js` se încarcă **blocant, în `<head>`** — nu `defer`, nu în subsol. Altfel secțiunile
   apar o clipă vizibile și abia apoi se ascund.

`assets/css/` și `assets/js/` sunt stilul și comportamentul site-ului. Au pornit din schița HTML
din `site-nou/`; de atunci tema e locul în care se schimbă.

### Conținutul editabil

Secure Custom Fields 6.9.11 (fork-ul oficial al ACF de pe wordpress.org — Repeater, Flexible
Content și Options Pages incluse gratuit). **Toate grupurile sunt înregistrate în PHP**, în
`inc/fields.php` și `inc/fields/*.php`, deci structura e versionată în git și **nu poate fi
modificată din admin**: clientul schimbă conținut, nu layout.

10 grupuri, 328 de câmpuri. Conținutul de marketing stă în baza de date (meta SCF); șabloanele
citesc doar prin `academia_field()` / `academia_text()` / `academia_rich()` / `academia_rows()`.
Câmpurile nu au text implicit în cod (doar comutatoarele de secțiune au `default_value`).
La un mediu nou: importă un dump din `.docs/Backups/`.

Câmpurile se definesc cu helperii din `inc/fields/` (secțiune + comutator, text, imagine + alt).
Cheile câmpurilor (`field_academia_…`) nu se schimbă: meta salvată le referă.

Datele comune (CTA din header, email, telefon, rețele, titlurile și rândul de copyright din
subsol, sufixul titlurilor SEO, ID-ul GTM, pagina 404 cu titlul și descrierea ei) stau pe pagina de
opțiuni **Date generale**, nu pe fiecare pagină. Textele bannerului de cookie-uri stau în
**Pressidium Cookie Consent**.

**Meniuri:** linkurile din subsol sunt trei meniuri WordPress (Aspect → Meniuri), pe locațiile
`footer_programs` („Programe”), `footer_academia` („Academia”) și `footer_legal` („Informații
legale”). Numele meniului e și eticheta de accesibilitate a listei.

**Pagini legale:** politica de confidențialitate și termenii sunt conținut de blocuri, editabil în
admin. Tabelul de cookie-uri din politică trebuie ținut identic cu lista din Pressidium.
`/politica-de-cookie-uri/` e 301 spre `#cookie-uri` din politică (harta din `inc/seo.php`).

**Jurnal:** titlul și introducerea de pe `/blog/` sunt câmpuri pe pagina Jurnal; numele categoriilor
sunt numele termenilor din WordPress; biografia din caseta de autor e descrierea utilizatorului
Denisa Dragomir. Cardul, interogările și galeria sunt în `inc/jurnal.php`.

**Versiunea fișierelor CSS/JS** e data modificării fișierului (`academia_asset_version()`), deci nu
se mai crește manual un număr de versiune.

**Consimțământ:** pluginul **Pressidium Cookie Consent** (banner, jurnal, Consent Mode v2). „Setări cookie” din subsol redeschide panoul. **GTM:** container `GTM-WCG5CJR2`, snippet în `inc/gtm-consent.php`, după consimțământul implicit refuzat.

**Turnstile (contact):** chei în **Date generale → Formular contact**; widget injectat pe `/contact/`;
verificare server în `inc/form-handler.php` (fără plugin).

**Securitate și update-uri:** **Wordfence** (firewall, limită login, scanare). Auto-update doar
pentru versiunile minore WordPress (`auto_update_core_minor = enabled`, `auto_update_core_major =
disabled`) și pentru Wordfence. Restul pluginurilor, tema Astra și versiunile majore WP se
actualizează manual, lunar, testate întâi pe `/dev`.

**Headere de securitate:** pluginul **Headers Security Advanced & HSTS WP** le scrie în blocul lui
din `.htaccess` (modul „server”, ca să nu se dubleze cu PHP): `X-Frame-Options: SAMEORIGIN`,
`X-Content-Type-Options: nosniff`, `Referrer-Policy: strict-origin-when-cross-origin`,
`Permissions-Policy: camera=(), microphone=(), geolocation=(), payment=(), usb=()`.
**HSTS și CSP sunt oprite intenționat.** HSTS se pornește în ziua lansării, după ce SSL-ul de
producție e confirmat (`hsts_mode_strict_transport_security`). CSP nu se pornește fără un test
`Report-Only`, pentru că GTM, Pressidium și Turnstile încarcă scripturi de pe alte domenii.

**Favicon:** `inc/enqueue.php` (`academia_favicon`) printează ICO, SVG, `apple-touch-icon` și
manifestul din `assets/icons/`. `/favicon.ico` redirecționează la ICO-ul temei. PNG-urile sunt
generate din `assets/logo.svg` pe fundal `--stone`. Dacă se schimbă logo-ul, le regenerezi.

### Fotografiile

Fotografiile de brand rămân assets de temă, cu `srcset` scris de mână. **Fiecare fotografie de
conținut are și un câmp de imagine în admin**:
dacă e gol, randează asset-ul din temă; dacă clientul încarcă una, se folosește a lui, prin
pipeline-ul WordPress.

| Pagină | Fotografii editabile |
|---|---|
| Acasă | 4 (hero, obiectiv, antrenoare, bandă comunitate) |
| Planuri de antrenament | 1 (avatarul din povestea reală) |
| Alergare pentru începători | 4 |
| Trail și ultra | 5 |
| Alergare pe asfalt | niciuna — hero fără fotografie; exemplele iau portretele din Comunitate |
| Comunitate | 1 hero + **7 portrete de membri** (o încărcare schimbă și cardul, și popup-ul) |
| Despre Denisa | 4 |
| Contact | 1 |
| Mulțumim, 404 | niciuna — paginile nu au fotografii |

Lângă fiecare câmp de imagine stă un câmp de **text alternativ**, cu descrierea actuală ca
valoare implicită. Când se schimbă fotografia, se rescrie și descrierea — o poză nouă cu descrierea
veche e mai rău decât nicio schimbare.

Rămân fixe, intenționat: schițele decorative (`aria-hidden`), texturile și separatoarele torn-paper.
Sunt elemente de design, nu conținut.

Dacă un atașament e șters din bibliotecă, `academia_picture()` și `academia_img()` cad înapoi pe
fotografia din temă — pagina nu rămâne fără imagine.

Doar media de jurnal trece integral prin biblioteca WordPress.

## Blogul

14 articole, aduse de pe site-ul vechi (retras, acum în `.ignore-archives/old/`). Slug-urile și ID-urile
originale sunt păstrate, deci **cele 14 URL-uri rămân aceleași** și nu au nevoie de redirect. Nu
schimba structura permalink-urilor. Nu mai exporta de pe site-ul vechi.

52 de atașamente în biblioteca media, toate cele 14 articole au imagine reprezentativă. Un singur
autor (`Denisa Dragomir`). Categorii: Running, Personal, Recovery, Stories. Tag-urile au fost
șterse — erau aplicate identic pe tot și nu segmentau nimic. Cele 6 comentarii sunt importate,
iar `comments_open` e filtrat la `false` pe tot site-ul.

Slug-ul `cum-imi-pot-imbunatati-coborarile__trashed` a fost reparat; cel vechi are 301.

## Ce NU e făcut

- **Deploy pe live.** Nu e legat. `.scripts/deploy-wp-dev.py` urcă `wp/` doar în folderul `dev/` de pe FTPS.
- **SEO dincolo de title + meta description.** Fără JSON-LD, fără Open Graph. Sitemap-ul e cel din
  WordPress (`/wp-sitemap.xml`), filtrat în `inc/seo.php`.
- **Placeholdere `[…, de confirmat]`** rămase în câmpuri (politică, membri, echipament, durate,
  reguli de plată în avans). Se completează din admin.
