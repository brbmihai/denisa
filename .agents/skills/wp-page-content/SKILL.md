---
name: wp-page-content
description: >-
  Finds and updates visitor-facing copy on the Denisa Dragomir WordPress site
  (wp/, Secure Custom Fields). Use before editing a page, the homepage, plans,
  contact, community, about, 404, the journal, the menu, the header button,
  footer details, a meta title, or any CMS/SCF/ACF field — including Romanian
  requests such as „schimbă textul”, „modifică pagina”, „actualizează
  conținutul”, „pune textul în CMS”. Use it before changing theme PHP for a
  wording change, before editing site-nou or markdown, and before calling
  update_field() by field name.
---

# Conținutul paginilor

Textul pe care îl vede vizitatorul stă în baza de date, nu în `site-nou/` și, pe paginile de design, nu în editorul de blocuri. Șabloanele doar citesc câmpul. WP-CLI este `.scripts/wpn`, din rădăcina repo-ului. Nu tipări `.docs/.env`, cheia Turnstile sau ID-ul GTM.

## Găsește propoziția

```bash
.scripts/wpn eval-file .agents/skills/wp-page-content/scripts/find-copy.php 'fragment din text'
```

Coloana `source` spune unde se scrie:

| source | Unde se schimbă |
|---|---|
| `postmeta` | valoarea SCF a paginii `id`, cheia `key` |
| `option` | Date generale sau 404. Cheia este deja `academia_options_…` |
| `pressidium` | bannerul de cookie-uri. Calea e în coloana `key` |
| `post` / `page` | titlu, extras sau corp de articol (Jurnal) |
| `menu` | eticheta dintr-un meniu (principal sau subsol) |
| `php` | text scris în șablon. Doar acolo editezi fișierul |

Dacă aceeași propoziție apare și la `php` (un `default_value` din `inc/fields/`) și la `postmeta`, valoarea live este `postmeta`. Șablonul care face `academia_text()`, `academia_rich()`, `academia_field()` sau `academia_global_field()` nu conține textul afișat.

ID-urile de mai jos sunt cele din baza locală. Înainte de o scriere, confirmă-le cu `.scripts/wpn post list --post_type=page --fields=ID,post_name --format=table`.

| Pagină | slug | ID | Șablon | Câmpuri |
|---|---|---|---|---|
| Acasă (`/`) | `acasa` | 5 | `front-page.php` | `inc/fields/home.php` |
| Planuri | `planuri-de-antrenament` | 7 | `page-planuri-de-antrenament.php` | `inc/fields/planuri.php` |
| Începători | `alergare-pentru-incepatori` | 8 | `page-alergare-pentru-incepatori.php` | `inc/fields/incepatori.php` |
| Trail | `trail-si-ultra` | 9 | `page-trail-si-ultra.php` | `inc/fields/trail.php` |
| Comunitate | `comunitate` | 10 | `page-comunitate.php` | `inc/fields/comunitate.php` |
| Despre | `despre-denisa` | 11 | `page-despre-denisa.php` | `inc/fields/despre.php` |
| Contact | `contact` | 12 | `page-contact.php` | `inc/fields/contact.php` |
| Mulțumim | `multumim` | 13 | `page-multumim.php` | `inc/fields/utilitare.php` |
| Jurnal | `blog` | 6 | `home.php` | articole, nu SCF |
| 404 | — | opțiuni | `404.php` | `academia_options_404_*` |
| Politică | `politica-de-confidentialitate` | 3 | `page.php` | blocuri, în editorul paginii |
| Termeni | `termeni-si-conditii` | 23107 | `page.php` | blocuri, în editorul paginii |
| Cookie-uri (URL vechi) | `politica-de-cookie-uri` | 23106 | redirect 301 către politica, `#cookie-uri` | — |

Titlul din tab și descrierea Google, pe paginile de design, sunt meta `meta_title` și `meta_description` pe același post. Titlul din tab la 404 este în `academia_seo_404_defaults()` din `inc/seo.php`; H1-ul din pagină este opțiunea `404_title`.

## Scrie o valoare SCF deja salvată

Pune textul exact într-un fișier (ghilimele românești „ ” și diacriticele rămân întregi). Scriptul taie un singur newline de la final și nu atinge cheia de referință `_camp`.

```bash
.scripts/wpn eval-file .agents/skills/wp-page-content/scripts/write-field.php post 5 hero_lead /path/valoare.txt
.scripts/wpn eval-file .agents/skills/wp-page-content/scripts/write-field.php option header_cta /path/valoare.txt
```

La opțiuni dă numele câmpului (`header_cta`, `email`, `phone`, `phone_href`, `instagram`, `facebook`, `academia_instagram`, `academia_facebook`) sau cheia întreagă `academia_options_header_cta`. Pentru o celulă de repeater, cheia este `{repeater}_{index}_{subcamp}`, de exemplu `members_0_name` pe postarea 10. Indexul se verifică înainte, nu se ghicește:

```bash
.scripts/wpn db query "SELECT meta_key, meta_value FROM wpa_postmeta WHERE post_id=10 AND meta_key LIKE 'members\_%\_name'"
```

`steps` și `faq` există pe mai multe pagini. `update_field( 'steps', … )` leagă numele de primul grup încărcat și scrie rândurile cu sub-câmpurile altei pagini: în bază par pline, pe site ies goale. Scriptul refuză aceste două nume. O celulă existentă (`steps_0_title`) se scrie normal. Un repeater întreg se înlocuiește doar cu cheia câmpului:

```bash
.scripts/wpn eval 'echo academia_field_key( "steps", 7 );'
```

apoi `update_field( 'field_…', $rows, $post_id )` — cheia `field_…`, nu numele.

Înainte de un lot de texte, exportă baza:

```bash
.scripts/wpn db export .docs/Backups/pre-continut-$(date +%F-%H%M).sql
```

## Ce fel de text primește câmpul

Uită-te în șablon la apel. `academia_text()` face `esc_html`: un `<br>` apare ca text. `academia_rich()` lasă `strong`, `em`, `br`, `span class`, `small`, `a`. Bifa de consimțământ salvează în `contact_consent_text` doar cuvintele dinaintea linkului; linkul către politică este în `page-contact.php`.

Un comutator `section_{cheie}_on` pus pe `0` ascunde secțiunea și lasă textele în bază. Lipsă sau gol înseamnă secțiune vizibilă.

O fotografie SCF goală păstrează crop-ul din temă. Valoarea salvată este ID-ul atașamentului. Textul alternativ este câmpul de lângă ea. Nu pune originalul în `assets/img/`.

## Alte suprafețe

**Jurnal.** Titlul este `post_title`, rândul de sub el și extrasul cardului sunt `post_excerpt`, corpul este `post_content` în blocuri Gutenberg. Înlocuiește propoziția în blocurile existente; un text simplu pus peste tot conținutul strică galeriile.

```bash
.scripts/wpn post update 22312 --post_title='Titlu nou'
.scripts/wpn post update 22312 --post_excerpt='Extrasul nou'
```

Eticheta românească de pe card (Alergare, Recuperare, Povești, Personal) nu este numele termenului din WordPress (Running, Recovery, Stories, Personal). Harta este în `academia_jurnal_category_label()` din `inc/jurnal.php`. O schimbare de etichetă se face doar acolo.

**Meniul din header** este meniul „Principal”. Eticheta se schimbă cu `.scripts/wpn menu item update DB_ID --title='Text'`. `DB_ID` este coloana `id` de la `source=menu` din căutare.

**Linkurile din subsol** sunt trei meniuri WordPress, pe locațiile `footer_programs`, `footer_academia` și `footer_legal`. Eticheta se schimbă la fel ca la meniul din header; numele meniului este și eticheta de accesibilitate a listei.

**Paginile legale** (politica, ID 3; termenii, ID 23107) sunt conținut de blocuri și se editează în editorul paginii (`post_content`). Tabelul de cookie-uri din politică se ține identic cu lista din Pressidium.

**Bannerul de cookie-uri** este opțiunea serializată `pressidium_cookie_consent_settings`, limba `ro`. Titlul și descrierea bannerului sunt `languages.ro.consent_modal.title` și `.description`; butoanele, la fel, sub `consent_modal` și `settings_modal`. Categoriile sunt `languages.ro.settings_modal.blocks.{n}.title` și `.description`. Citește opțiunea, schimbă doar calea găsită, scrie înapoi cu `update_option`. Opțiunile `academia_options_cookie_text` și `academia_options_cookie_title` nu sunt afișate.

## Nu se rescriu

Citatele membrilor rămân verbatim, cu greșelile și fără diacritice unde așa sunt salvate: `members_{n}_quote` pe Comunitate, `stories_{n}_quote` pe Acasă, `story_quote` pe Planuri și pe Trail, `story_p1` / `story_p2` / `story_p3` pe Începători.

## Verifică

```bash
curl -sk 'https://wp.denisadragomir.ro/planuri-de-antrenament/' | grep -F 'fragmentul nou'
```

Acasă este `https://wp.denisadragomir.ro/`. 404 nu are URL propriu; textează un drum inexistent. După o schimbare de meniu, deschide header-ul. După o etichetă de categorie, verifică lista de jurnal și un articol.
