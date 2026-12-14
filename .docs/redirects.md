# Redirecturi 301 — migrația denisadragomir.ro

Inventarul URL-urilor vechi (site live cu tema Ohio) și cum ajung pe structura din `wp/` (tema `academia`). Actualizat din codul temei; sursa de adevăr pentru harta explicită este `wp/wp-content/themes/academia/inc/seo.php` (`academia_legacy_redirect_map`).

## Unde rulează redirecturile

| Mecanism | Fișier | Când |
|----------|--------|------|
| **Hartă explicită** | `inc/seo.php` → `academia_legacy_redirects` pe `template_redirect` (prioritate 1) | URL-uri vechi fără conținut pe noul site, inclusiv fostele pagini de plan |

La go-live: poți muta harta explicită în **Apache `.htaccess`** sau **Nginx** (mai rapid, înainte de PHP). **Nu** dubla aceleași reguli în server și în PHP — alege un singur strat pentru cele **31** de URL-uri din hartă.

## Ce nu se redirectează

Aceleași slug-uri pe vechiul și noul site (conținut portat):

- `/`, `/contact/`, `/blog/`, `/planuri-de-antrenament/`, `/politica-de-confidentialitate/`, **`/sponsori/`** (pagină dedicată, `page-sponsori.php`)
- Cele **14** articole din jurnal (ex. `/primii-pasi-in-alergare/`)
- Categoriile `/category/running/`, `/category/personal/`, `/category/recovery/`, `/category/stories/`

Pagini noi fără URL vechi (nu intră în hartă): `/alergare-pentru-incepatori/`, `/trail-si-ultra/`, `/comunitate/`, `/despre-denisa/`, `/politica-de-cookie-uri/`, `/termeni-si-conditii/`, `/multumim/`.

Etichete fără articole pe vechiul site (nu le includem): `tag/creative`, `tag/portfolio`, `tag/theme`, `tag/wordpress`.

Arhive autor: deja 404 pe live; nimic de mapat.

## Harta explicită (31 reguli)

Cheia = cale fără slash la capete. Valoarea = slug pagină țintă, `''` = rădăcina site-ului, sau slug articol (fallback `home_url('/slug/')`).

| # | URL vechi | Destinație |
|---|-----------|------------|
| 1 | `/despre-mine/` | `/despre-denisa/` |
| 2 | `/testimoniale/` | `/comunitate/` |
| 3 | `/home/` | `/` |
| 4 | `/plan-beginners/` | `/planuri-de-antrenament/` |
| 5 | `/plan-basic/` | `/planuri-de-antrenament/` |
| 6 | `/plan-advanced/` | `/planuri-de-antrenament/` |
| 7 | `/plan-pro/` | `/planuri-de-antrenament/` |
| 8 | `/planuri-de-antrenament/plan-basic/` | `/planuri-de-antrenament/` |
| 9 | `/planuri-de-antrenament/plan-advanced/` | `/planuri-de-antrenament/` |
| 10 | `/planuri-de-antrenament/plan-pro/` | `/planuri-de-antrenament/` |
| 11 | `/rezultate/` | `/despre-denisa/` |
| 12 | `/aparitii-media/` | `/despre-denisa/` |
| 13 | `/portfolio-category/alergare-montana/` | `/despre-denisa/` |
| 14 | `/portfolio-category/skyrunning/` | `/despre-denisa/` |
| 15 | `/portfolio-category/skyrace/` | `/despre-denisa/` |
| 16 | `/concurs/cupa-mondiala-skyrunning/` | `/despre-denisa/` |
| 17 | `/concurs/zacup-skyrace/` | `/despre-denisa/` |
| 18 | `/concurs/campionatul-mondial-de-ultramarathon/` | `/despre-denisa/` |
| 19 | `/concurs/campionatul-european-skyrunning/` | `/despre-denisa/` |
| 20 | `/concurs/limone-extreme-skyrunning/` | `/despre-denisa/` |
| 21 | `/concurs/giir-di-mont/` | `/despre-denisa/` |
| 22 | `/cum-imi-pot-imbunatati-coborarile__trashed/` | `/cum-imi-pot-imbunatati-coborarile/` |
| 23 | `/type/quote/` | `/blog/` |
| 24 | `/tag/all-about-running/` | `/blog/` |
| 25 | `/tag/blog/` | `/blog/` |
| 26 | `/tag/despre-mine/` | `/blog/` |
| 27 | `/tag/improve-your-recovery/` | `/blog/` |
| 28 | `/tag/personal/` | `/blog/` |
| 29 | `/tag/recovery/` | `/blog/` |
| 30 | `/tag/running/` | `/blog/` |
| 31 | `/tag/running-world/` | `/blog/` |

**Notă:** Pe live, `/cum-imi-pot-imbunatati-coborarile/` poate încă redirecționa către slug-ul `__trashed`. Pe noul site slug-ul curat e canonic; harta acoperă doar varianta `__trashed`.

## Apache — `.htaccess`

Pune blocul **deasupra** `# BEGIN WordPress`. Destinații relative (funcționează pe `wp.denisadragomir.ro` și pe producție).

```apache
# BEGIN Academia legacy 301
<IfModule mod_rewrite.c>
RewriteEngine On
RewriteBase /

RewriteRule ^despre-mine/?$ /despre-denisa/ [R=301,L,NC]
RewriteRule ^testimoniale/?$ /comunitate/ [R=301,L,NC]
RewriteRule ^home/?$ / [R=301,L,NC]

RewriteRule ^plan-beginners/?$ /planuri-de-antrenament/ [R=301,L,NC]
RewriteRule ^plan-basic/?$ /planuri-de-antrenament/ [R=301,L,NC]
RewriteRule ^plan-advanced/?$ /planuri-de-antrenament/ [R=301,L,NC]
RewriteRule ^plan-pro/?$ /planuri-de-antrenament/ [R=301,L,NC]
RewriteRule ^planuri-de-antrenament/plan-basic/?$ /planuri-de-antrenament/ [R=301,L,NC]
RewriteRule ^planuri-de-antrenament/plan-advanced/?$ /planuri-de-antrenament/ [R=301,L,NC]
RewriteRule ^planuri-de-antrenament/plan-pro/?$ /planuri-de-antrenament/ [R=301,L,NC]

RewriteRule ^rezultate/?$ /despre-denisa/ [R=301,L,NC]
RewriteRule ^aparitii-media/?$ /despre-denisa/ [R=301,L,NC]

RewriteRule ^portfolio-category/alergare-montana/?$ /despre-denisa/ [R=301,L,NC]
RewriteRule ^portfolio-category/skyrunning/?$ /despre-denisa/ [R=301,L,NC]
RewriteRule ^portfolio-category/skyrace/?$ /despre-denisa/ [R=301,L,NC]

RewriteRule ^concurs/cupa-mondiala-skyrunning/?$ /despre-denisa/ [R=301,L,NC]
RewriteRule ^concurs/zacup-skyrace/?$ /despre-denisa/ [R=301,L,NC]
RewriteRule ^concurs/campionatul-mondial-de-ultramarathon/?$ /despre-denisa/ [R=301,L,NC]
RewriteRule ^concurs/campionatul-european-skyrunning/?$ /despre-denisa/ [R=301,L,NC]
RewriteRule ^concurs/limone-extreme-skyrunning/?$ /despre-denisa/ [R=301,L,NC]
RewriteRule ^concurs/giir-di-mont/?$ /despre-denisa/ [R=301,L,NC]

RewriteRule ^cum-imi-pot-imbunatati-coborarile__trashed/?$ /cum-imi-pot-imbunatati-coborarile/ [R=301,L,NC]

RewriteRule ^type/quote/?$ /blog/ [R=301,L,NC]

RewriteRule ^tag/all-about-running/?$ /blog/ [R=301,L,NC]
RewriteRule ^tag/blog/?$ /blog/ [R=301,L,NC]
RewriteRule ^tag/despre-mine/?$ /blog/ [R=301,L,NC]
RewriteRule ^tag/improve-your-recovery/?$ /blog/ [R=301,L,NC]
RewriteRule ^tag/personal/?$ /blog/ [R=301,L,NC]
RewriteRule ^tag/recovery/?$ /blog/ [R=301,L,NC]
RewriteRule ^tag/running/?$ /blog/ [R=301,L,NC]
RewriteRule ^tag/running-world/?$ /blog/ [R=301,L,NC]

</IfModule>
# END Academia legacy 301
```

Variantă `RedirectMatch` (fără `RewriteEngine` suplimentar dacă WP îl setează deja):

```apache
RedirectMatch 301 ^/despre-mine/?$ /despre-denisa/
RedirectMatch 301 ^/testimoniale/?$ /comunitate/
RedirectMatch 301 ^/home/?$ /
RedirectMatch 301 ^/plan-beginners/?$ /planuri-de-antrenament/
RedirectMatch 301 ^/plan-basic/?$ /planuri-de-antrenament/
RedirectMatch 301 ^/plan-advanced/?$ /planuri-de-antrenament/
RedirectMatch 301 ^/plan-pro/?$ /planuri-de-antrenament/
RedirectMatch 301 ^/planuri-de-antrenament/plan-basic/?$ /planuri-de-antrenament/
RedirectMatch 301 ^/planuri-de-antrenament/plan-advanced/?$ /planuri-de-antrenament/
RedirectMatch 301 ^/planuri-de-antrenament/plan-pro/?$ /planuri-de-antrenament/
RedirectMatch 301 ^/rezultate/?$ /despre-denisa/
RedirectMatch 301 ^/aparitii-media/?$ /despre-denisa/
RedirectMatch 301 ^/portfolio-category/alergare-montana/?$ /despre-denisa/
RedirectMatch 301 ^/portfolio-category/skyrunning/?$ /despre-denisa/
RedirectMatch 301 ^/portfolio-category/skyrace/?$ /despre-denisa/
RedirectMatch 301 ^/concurs/cupa-mondiala-skyrunning/?$ /despre-denisa/
RedirectMatch 301 ^/concurs/zacup-skyrace/?$ /despre-denisa/
RedirectMatch 301 ^/concurs/campionatul-mondial-de-ultramarathon/?$ /despre-denisa/
RedirectMatch 301 ^/concurs/campionatul-european-skyrunning/?$ /despre-denisa/
RedirectMatch 301 ^/concurs/limone-extreme-skyrunning/?$ /despre-denisa/
RedirectMatch 301 ^/concurs/giir-di-mont/?$ /despre-denisa/
RedirectMatch 301 ^/cum-imi-pot-imbunatati-coborarile__trashed/?$ /cum-imi-pot-imbunatati-coborarile/
RedirectMatch 301 ^/type/quote/?$ /blog/
RedirectMatch 301 ^/tag/all-about-running/?$ /blog/
RedirectMatch 301 ^/tag/blog/?$ /blog/
RedirectMatch 301 ^/tag/despre-mine/?$ /blog/
RedirectMatch 301 ^/tag/improve-your-recovery/?$ /blog/
RedirectMatch 301 ^/tag/personal/?$ /blog/
RedirectMatch 301 ^/tag/recovery/?$ /blog/
RedirectMatch 301 ^/tag/running/?$ /blog/
RedirectMatch 301 ^/tag/running-world/?$ /blog/
```

## Nginx (schiță)

În `server { }`, înainte de `location /` care trece la PHP:

```nginx
rewrite ^/despre-mine/?$ /despre-denisa/ permanent;
rewrite ^/testimoniale/?$ /comunitate/ permanent;
rewrite ^/home/?$ / permanent;
rewrite ^/plan-beginners/?$ /planuri-de-antrenament/ permanent;
rewrite ^/plan-basic/?$ /planuri-de-antrenament/ permanent;
rewrite ^/plan-advanced/?$ /planuri-de-antrenament/ permanent;
rewrite ^/plan-pro/?$ /planuri-de-antrenament/ permanent;
rewrite ^/planuri-de-antrenament/plan-basic/?$ /planuri-de-antrenament/ permanent;
rewrite ^/planuri-de-antrenament/plan-advanced/?$ /planuri-de-antrenament/ permanent;
rewrite ^/planuri-de-antrenament/plan-pro/?$ /planuri-de-antrenament/ permanent;
rewrite ^/rezultate/?$ /despre-denisa/ permanent;
rewrite ^/aparitii-media/?$ /despre-denisa/ permanent;
rewrite ^/portfolio-category/alergare-montana/?$ /despre-denisa/ permanent;
rewrite ^/portfolio-category/skyrunning/?$ /despre-denisa/ permanent;
rewrite ^/portfolio-category/skyrace/?$ /despre-denisa/ permanent;
rewrite ^/concurs/cupa-mondiala-skyrunning/?$ /despre-denisa/ permanent;
rewrite ^/concurs/zacup-skyrace/?$ /despre-denisa/ permanent;
rewrite ^/concurs/campionatul-mondial-de-ultramarathon/?$ /despre-denisa/ permanent;
rewrite ^/concurs/campionatul-european-skyrunning/?$ /despre-denisa/ permanent;
rewrite ^/concurs/limone-extreme-skyrunning/?$ /despre-denisa/ permanent;
rewrite ^/concurs/giir-di-mont/?$ /despre-denisa/ permanent;
rewrite ^/cum-imi-pot-imbunatati-coborarile__trashed/?$ /cum-imi-pot-imbunatati-coborarile/ permanent;
rewrite ^/type/quote/?$ /blog/ permanent;
rewrite ^/tag/all-about-running/?$ /blog/ permanent;
rewrite ^/tag/blog/?$ /blog/ permanent;
rewrite ^/tag/despre-mine/?$ /blog/ permanent;
rewrite ^/tag/improve-your-recovery/?$ /blog/ permanent;
rewrite ^/tag/personal/?$ /blog/ permanent;
rewrite ^/tag/recovery/?$ /blog/ permanent;
rewrite ^/tag/running/?$ /blog/ permanent;
rewrite ^/tag/running-world/?$ /blog/ permanent;
```

## Modificarea hărții

1. Actualizează `academia_legacy_redirect_map()` în `inc/seo.php` (comentariul de inventar de deasupra funcției).
2. Actualizează acest fișier și regulile din server la deploy.
3. Test local: `curl -sI "https://wp.denisadragomir.ro/despre-mine/" | grep -i '^HTTP\|^location'`

## După go-live

1. Trimite sitemap-ul nou în Google Search Console.
2. Zilnic 1–2 săptămâni: raportul **Pagini** / 404; adaugă reguli doar pentru URL-uri vechi uitate, nu redirect în masă la homepage.
3. Verifică lanțuri: o singură săritură 301, fără 302.