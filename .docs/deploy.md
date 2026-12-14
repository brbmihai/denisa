# De urcat

Jurnalul fișierelor din site pe care un agent le-a creat, modificat sau șters și care nu sunt încă pe server. La deploy, urcă căile din **De urcat**, apoi mută rândurile în **Urcat**.

Intră aici doar ce pleacă cu site-ul: `wp/wp-content/themes/academia/` (PHP, șabloane, `assets/css/`, `assets/js/`, `assets/img/`, `inc/`) și orice alt fișier sub `wp/` pe care agentul l-a schimbat ca să ajungă pe server. Nu intra modificările doar din `.docs/`, `.cursor/` sau markdown.

Un fișier are un singur rând în **De urcat**. Dacă se mai schimbă înainte de urcare, actualizează data și textul, nu adăuga un rând nou. La ștergere, scrie `șters` în coloana Schimbare.

## De urcat

| Data | Cale | Schimbare |
|------|------|-----------|
| 2026-12-14 | `wp/wp-content/themes/academia/inc/fields/_helpers.php` | nou: constructori comuni pentru câmpurile SCF (tab + comutator, text, textarea, imagine, locație pe pagină) |
| 2026-12-14 | `wp/wp-content/themes/academia/inc/fields.php` | încarcă inc/fields/_helpers.php; câmpurile de subsol și SEO în Date generale; câmpurile GA4 direct și Oraș scoase |
| 2026-12-14 | `wp/wp-content/themes/academia/inc/fields/asfalt.php` | câmpuri rescrise cu constructorii din _helpers.php, registrul de câmpuri neschimbat |
| 2026-12-14 | `wp/wp-content/themes/academia/inc/fields/comunitate.php` | câmpuri rescrise cu constructorii din _helpers.php, registrul de câmpuri neschimbat; instrucțiuni fără căi din repo |
| 2026-12-14 | `wp/wp-content/themes/academia/inc/fields/contact.php` | câmpuri rescrise cu constructorii din _helpers.php; instrucțiunea nu mai pomenește orașul |
| 2026-12-14 | `wp/wp-content/themes/academia/inc/fields/despre.php` | câmpuri rescrise cu constructorii din _helpers.php, registrul de câmpuri neschimbat; instrucțiune fără „orchestrator” |
| 2026-12-14 | `wp/wp-content/themes/academia/inc/fields/home.php` | câmpuri rescrise cu constructorii din _helpers.php, registrul de câmpuri neschimbat; instrucțiunea răspunsului FAQ arată acum linkul /planuri-de-antrenament/; instrucțiuni fără căi din repo |
| 2026-12-14 | `wp/wp-content/themes/academia/inc/fields/incepatori.php` | câmpuri rescrise cu constructorii din _helpers.php, registrul de câmpuri neschimbat; instrucțiunea răspunsului FAQ folosește href="/planuri-de-antrenament/" |
| 2026-12-14 | `wp/wp-content/themes/academia/inc/fields/jurnal.php` | nou: titlul și introducerea paginii Jurnal |
| 2026-12-14 | `wp/wp-content/themes/academia/inc/fields/planuri.php` | câmpuri rescrise cu constructorii din _helpers.php, registrul de câmpuri neschimbat; instrucțiuni fără căi din repo; exemplu de link /alergare-pentru-incepatori/ |
| 2026-12-14 | `wp/wp-content/themes/academia/inc/fields/sponsori.php` | câmpuri rescrise cu constructorii din _helpers.php, registrul de câmpuri neschimbat |
| 2026-12-14 | `wp/wp-content/themes/academia/inc/fields/trail.php` | câmpuri rescrise cu constructorii din _helpers.php, registrul de câmpuri neschimbat |
| 2026-12-14 | `wp/wp-content/themes/academia/inc/fields/utilitare.php` | câmpuri rescrise cu constructorii din _helpers.php, registrul de câmpuri neschimbat |
| 2026-12-14 | `wp/wp-content/themes/academia/assets/css/tokens.css` | scos tokenii nefolosiți (--space-10, --bp-*, --form-success-bg, --dot-*, --bg-card-dark, --mask-torn-right, --fs-h1-home) și blocurile .on-paper/.on-dark; tokeni noi --coal-glass, --tape și tokenii de context --text-strong, --text-faint, --border, --accent-text; scos --lh-tight; comentariu logo corectat |
| 2026-12-14 | `wp/wp-content/themes/academia/assets/css/base.css` | scos CSS mort (.icon--lg/xl, .stack/.cluster/.grid, .btn--outline-accent, .tab, .stat-box, .feature/.belief, .program-card, .polaroid--thick, .event-row, .torn-edge-right, .h1-.h4/.h1-home); .section-label pe --accent-text; fără randare schimbată; scos .tag.is-active; comentarii fără referințe la schița statică |
| 2026-12-14 | `wp/wp-content/themes/academia/assets/css/components/content.css` | scos componente nefolosite (evenimente, story detail, t-slider, credențiale, parteneri, tag--dot, ba, journal-card__flag, figure.wide, journal-grid--trio); variantele întunecate pliate pe tokenii de context; comentarii actualizate |
| 2026-12-14 | `wp/wp-content/themes/academia/assets/css/components/conversion.css` | scos vechiul banner .cookie, .newsletter, .lang-switch, .switch, .field-set, .choice-group și alte clase nefolosite; focus .btn duplicat; regula de CTA din .plans-hero mutată aici din asfalt.css; comentariu sticky actualizat |
| 2026-12-14 | `wp/wp-content/themes/academia/assets/css/components/cookie.css` | media query mobile-first (min-width 43em în loc de max-width 42.9em), comentariu actualizat, contururile de focus duplicate scoase |
| 2026-12-14 | `wp/wp-content/themes/academia/assets/css/pages/asfalt.css` | regulile de hero mutate în conversion.css, dubluri .quote-card scoase |
| 2026-12-14 | `wp/wp-content/themes/academia/assets/css/pages/despre.css` | scos culoarea h2 redundantă din .about-return__inner |
| 2026-12-14 | `wp/wp-content/themes/academia/assets/css/pages/home.css` | scos .coach-card__role, .home-community__sub, .price-band__from, .price-band__guarantee, .fit* |
| 2026-12-14 | `wp/wp-content/themes/academia/assets/css/pages/jurnal.css` | bordura .related pe tokenul --border, fără regula separată pentru fundal întunecat; antet actualizat |
| 2026-12-14 | `wp/wp-content/themes/academia/assets/js/content.js` | scos taburi, slider și contoare nefolosite; comentariu de încărcare actualizat |
| 2026-12-14 | `wp/wp-content/themes/academia/assets/js/conversion.js` | scos logica vechiului banner de cookie (localStorage cookie-consent), data-required-if, data-cookie-open/reset și linia dublată; scos msgType și [data-sticky-hide]; comentariu de încărcare actualizat |
| 2026-12-14 | `wp/wp-content/themes/academia/page-styleguide.php` | mostrele de tipografie folosesc h1-h4 reale în loc de .h1-.h4; rândul .h1-home scos; comentariile de secțiune nu mai ajung în HTML |
| 2026-12-14 | `wp/wp-content/themes/academia/404.php` | titlul secțiunii de linkuri fără .h2--sm; antet de fișier actualizat |
| 2026-12-14 | `wp/wp-content/themes/academia/archive.php` | folosește cardurile din inc/jurnal.php; fără copia locală a helperilor |
| 2026-12-14 | `wp/wp-content/themes/academia/category.php` | interogarea principală + inc/jurnal.php; numele categoriei din WordPress |
| 2026-12-14 | `wp/wp-content/themes/academia/search.php` | interogarea principală (doar articole, toate pe o pagină) + inc/jurnal.php |
| 2026-12-14 | `wp/wp-content/themes/academia/home.php` | Jurnal: titlul și introducerea din câmpurile paginii; carduri din inc/jurnal.php |
| 2026-12-14 | `wp/wp-content/themes/academia/single.php` | helperii și galeria mutate în inc/jurnal.php; biografia autorului din profilul utilizatorului |
| 2026-12-14 | `wp/wp-content/themes/academia/footer.php` | linkurile din meniuri WordPress, titluri și copyright din Date generale; scriptul inline mutat în main.js |
| 2026-12-14 | `wp/wp-content/themes/academia/front-page.php` | FAQ și banda finală prin template-parts; câmpul link_target scos; comentariile de secțiune nu mai ajung în HTML |
| 2026-12-14 | `wp/wp-content/themes/academia/functions.php` | fără seed, plans, textdomain și dubluri; locații de meniu pentru subsol; încarcă inc/jurnal.php; curăță și scriptul IE al Astrei (wp_print_footer_scripts); scos blocul post-format și filtrul scroll-to-top redundant |
| 2026-12-14 | `wp/wp-content/themes/academia/inc/enqueue.php` | versiunea CSS/JS = data modificării fișierului (academia_asset_version) |
| 2026-12-14 | `wp/wp-content/themes/academia/inc/form-handler.php` | cheile Turnstile într-un singur getter; /contact/ exclus din LiteSpeed Cache |
| 2026-12-14 | `wp/wp-content/themes/academia/inc/gtm-consent.php` | scos GA4 direct și o ramură moartă |
| 2026-12-14 | `wp/wp-content/themes/academia/inc/helpers.php` | scoase academia_field_is_saved și fallback-urile de telefon; comentarii actualizate |
| 2026-12-14 | `wp/wp-content/themes/academia/inc/jurnal-a11y.php` | titlurile din articole urcă păstrând ierarhia |
| 2026-12-14 | `wp/wp-content/themes/academia/inc/nav-walker.php` | academia_footer_nav() pe locații de meniu, academia_menu_name(); comentarii actualizate |
| 2026-12-14 | `wp/wp-content/themes/academia/inc/profiles.php` | content.js doar pe jurnal, articol, stil și pagini noi; cheia source scoasă; content.js scos din profilul implicit; comentarii actualizate |
| 2026-12-14 | `wp/wp-content/themes/academia/inc/seo.php` | un singur grup SEO; 404 și sufixul din Date generale; noindex pe /multumim/; 301 pentru politica de cookie-uri; cratimă în titluri |
| 2026-12-14 | `wp/wp-content/themes/academia/page-alergare-pe-asfalt.php` | FAQ și banda finală prin template-parts; comentariile de secțiune nu mai ajung în HTML |
| 2026-12-14 | `wp/wp-content/themes/academia/page-alergare-pentru-incepatori.php` | FAQ, banda finală și semnătura citatului prin template-parts; srcset 420/640/800; comentariile de secțiune nu mai ajung în HTML |
| 2026-12-14 | `wp/wp-content/themes/academia/page-planuri-de-antrenament.php` | FAQ, banda finală și semnătura citatului prin template-parts; comentariile de secțiune nu mai ajung în HTML |
| 2026-12-14 | `wp/wp-content/themes/academia/page-trail-si-ultra.php` | FAQ, banda finală și semnătura citatului prin template-parts; srcset 400/640/800; comentariile de secțiune nu mai ajung în HTML |
| 2026-12-14 | `wp/wp-content/themes/academia/page-comunitate.php` | antet de fișier actualizat; comentariile de secțiune nu mai ajung în HTML |
| 2026-12-14 | `wp/wp-content/themes/academia/page-contact.php` | telefonul direct din Date generale; cheia Turnstile din academia_turnstile_keys(); iconița mail prin academia_icon(); comentariile de secțiune nu mai ajung în HTML |
| 2026-12-14 | `wp/wp-content/themes/academia/page-despre-denisa.php` | textul alternativ al fotografiei doar din câmp; comentariile de secțiune nu mai ajung în HTML |
| 2026-12-14 | `wp/wp-content/themes/academia/page-multumim.php` | titluri fără .h2--sm |
| 2026-12-14 | `wp/wp-content/themes/academia/page.php` | comentariu: randează și paginile legale |
| 2026-12-14 | `wp/wp-content/themes/academia/style.css` | descriere actualizată |
| 2026-12-14 | `wp/wp-content/themes/academia/assets/js/main.js` | primește scriptul de cookie și înapoi-sus din footer.php |
| 2026-12-14 | `wp/wp-content/themes/academia/inc/jurnal.php` | nou: interogări, card, iconițe și galeria jurnalului, într-un singur loc |
| 2026-12-14 | `wp/wp-content/themes/academia/template-parts/cta-band.php` | nou: banda finală comună |
| 2026-12-14 | `wp/wp-content/themes/academia/template-parts/faq.php` | nou: secțiunea FAQ comună |
| 2026-12-14 | `wp/wp-content/themes/academia/template-parts/quote-cite.php` | nou: semnătura citatului de membru |
| 2026-12-14 | `wp/wp-content/themes/academia/assets/world-map.svg` | șters |
| 2026-12-14 | `wp/wp-content/themes/academia/inc/analytics-consent.php` | șters |
| 2026-12-14 | `wp/wp-content/themes/academia/inc/plans.php` | șters |
| 2026-12-14 | `wp/wp-content/themes/academia/inc/seed.php` | șters |
| 2026-12-14 | `wp/wp-content/themes/academia/page-politica-de-confidentialitate.php` | șters |
| 2026-12-14 | `wp/wp-content/themes/academia/page-politica-de-cookie-uri.php` | șters |
| 2026-12-14 | `wp/wp-content/themes/academia/page-termeni-si-conditii.php` | șters |
| 2026-12-14 | `wp/wp-content/themes/academia/singular.php` | șters |
| 2026-12-14 | `wp/wp-content/themes/academia/assets/img/incepatori-suport-grup-{440,520,628,680}` (.jpg/.webp) | șters, nefolosit |
| 2026-12-14 | `wp/wp-content/themes/academia/assets/img/incepatori-suport-incurajare-{440,520,628,680}` (.jpg/.webp) | șters, nefolosit |
| 2026-12-14 | `wp/wp-content/themes/academia/assets/img/trail-suport-urcare-{480,600}` (.jpg/.webp) | șters, nefolosit |
| 2026-12-14 | `wp/wp-content/themes/academia/assets/img/trail-suport-coborare-{480,600}` (.jpg/.webp) | șters, nefolosit |
| 2026-12-14 | `wp/wp-content/themes/academia/assets/img/denisa-portret-mare-{480,800}` (.jpg/.webp) | șters, nefolosit |
| 2026-12-14 | `wp/wp-content/themes/academia/assets/img/contact-portret-cald-400` (.jpg/.webp) | șters, nefolosit |
| 2026-12-14 | `wp/wp-content/themes/academia/assets/img/despre-poveste-antrenament-440` (.jpg/.webp) | șters, nefolosit |
| 2026-12-14 | `wp/wp-content/themes/academia/assets/img/beginner-card-1..4, beginner-prog-1..4, life-photo-1..3, about-photo-1..2, polaroid-1` (.jpg/.webp) | șters, nefolosit |
| 2026-12-14 | `wp/wp-content/themes/ipsum/` | șters, temă inactivă |
| 2026-12-14 | `wp/wp-content/themes/twentytwentythree/` | șters, temă inactivă |
| 2026-12-14 | `wp/wp-content/themes/twentytwentyfour/` | șters, temă inactivă |
| 2026-12-14 | `wp/wp-content/themes/academia/assets/img/trail-suport-cursa-ploaie-{320,400,640,800}` (.jpg/.webp) | șters, nefolosit |
| 2026-12-14 | `wp/wp-content/themes/academia/assets/img/trail-suport-bucurie-{480,800}` (.jpg/.webp) | șters, nefolosit |
| 2026-12-14 | `wp/wp-content/themes/academia/assets/img/comunitate-suport-creasta-{480,800}` (.jpg/.webp) | șters, nefolosit |
| 2026-12-14 | `wp/wp-content/themes/academia/header.php` | scos menu_class fără efect |
| 2026-12-14 | `wp/wp-content/themes/academia/assets/css/pages/comunitate.css` | antet actualizat |
| 2026-12-14 | `wp/wp-content/themes/academia/assets/css/pages/contact.css` | antet actualizat |
| 2026-12-14 | `wp/wp-content/themes/academia/assets/css/pages/trail.css` | antet actualizat |
| 2026-12-14 | `wp/wp-includes/php-ai-client/` | reinstalat din WordPress 7.2 ro_RO (fișiere lipsă și nume trunchiate); urcă tot dosarul |
| 2026-12-14 | `wp/wp-content/.htaccess` | șters, regula debug.log e deja în wp/.htaccess |
| 2026-12-14 | `wp/.htaccess` | comentariu fără em dash (doar text) |
| 2026-12-14 | `wp/wp-content/uploads/.llms.txt` | șters, copie veche |
| 2026-12-14 | `wp/wp-content/languages/plugins/akismet-ro_RO.mo` (.po) | șters, Akismet nu e instalat |

## Urcat

| Data urcare | Cale | Schimbare |
|-------------|------|-----------|
