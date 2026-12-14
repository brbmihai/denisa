# Denisa Dragomir site — shared layer (read before building a page)

Static site, no build step. Open `site/*.html` directly (works over file://).

## Files
- `css/tokens.css` — ALL design tokens (CSS custom properties). Never hard-code colours/sizes in components; add a token if needed.
- `css/base.css` — reset, typography, layout helpers and every shared component (each documented with its markup in a comment).
- `css/pages/<page>.css` — page-specific layout only (see `home.css`, `styleguide.css`).
- `js/main.js` — mobile nav toggle + dropdown keyboard/touch. Load with `<script src="js/main.js" defer>`.
- `assets/icons.svg` — icon sprite (source of truth). `assets/img/` — photos (soft 3x upscales of the mockup; swap for real >=1600px photos using the same filenames). `assets/world-map.svg`.
- `css/components/conversion.css` + `js/conversion.js`, `css/components/content.css` + `js/content.js` — opt-in component sets (see below).
- `tools/inline-icons.py`, `tools/gen-textures.py` — see below. `tools/generators/` — reference-only scripts that drafted the galleries (do not re-run; see its README).
- `styleguide.html` — living reference of everything. `index.html` — Home, copy its `<head>`, header and footer for new pages.

## Mobile-first, breakpoints, rhythm (read first)
**Approach.** Base rules are mobile (320-639px). Enhance with `min-width` queries only; `max-width` queries are not used anywhere. Write em literals (custom properties do not work in `@media`).

| Name | Query | Use |
|---|---|---|
| base | none | single column, burger menu, full-width buttons |
| sm | `min-width: 40em` (640) | 2-col card grids, inline buttons/forms |
| md | `min-width: 48em` (768) | tablet, 2-col editorial splits, sticky CTA hides |
| lg | `min-width: 64em` (1024) | 3/4-col grids, absolute art |
| nav | `min-width: 75em` (1200) | **documented exception**: inline header nav (7 Romanian labels + CTA need ~1020px). 1024-1199 keeps the burger. 75-80em uses 12px tracked labels and a compact CTA |
| xl | `min-width: 80em` (1280) | full-size nav type, 3-column footer row |

The nav breakpoint lives in `base.css` (`@media (min-width: 75em)`), `main.js` (`DESKTOP`) and `tokens.css` (`--bp-nav`); change all three together.

**Section rhythm.** Never hard-code section padding. `.section` = `--section-y` (72/98/142px at 375/768/1440), `.section--sm` = `--section-y-sm` (48/66/96; closers, CTA bands, dense strips, footers), `.section--lg` = `--section-y-lg` (97/131/176; hero-adjacent statements, big editorial moments). `.torn-top` adds half the torn height automatically (also with `--sm/--lg`). `.section__head` = heading block (grid gap + bottom margin).

**Stack and card tokens.** heading to text `--stack-heading` (16/20/28), text to text `--stack-text` (16/19/23), text to CTA `--stack-cta` (28/37/52), block to block `--stack-block` (40/53/74); `.stack`, `.stack--heading`, `.prose`, `.cta-row` opt in. Cards: padding `--card-pad` (24/30/41) or `--card-pad-lg`, gap `--card-gap` (20/26/37), large grid gap `--grid-gap-lg`.

**Type floors.** Labels/tags/buttons >= `--fs-label` (12px; 13px from 48em via `--fs-label-lg`); running copy >= `--fs-xs` (14px), prefer `--fs-small` (15px) and `--fs-body` (16-18px). No raw 9-13px literals. Tap targets >= `--tap` (44px). Tracking via `--ls-label` / `--ls-label-tight`.

**Romanian nav markup (identical on every page; only `aria-current` and `--light` change).**
```html
<header class="site-header">
  <div class="site-header__inner">
    <a class="logo" href="index.html" aria-label="Denisa Dragomir — acasă">…</a>
    <button class="nav-toggle" aria-expanded="false" aria-controls="primary-nav" aria-label="Meniu">…</button>
    <nav class="site-nav" id="primary-nav" aria-label="Principal">
      <ul class="site-nav__list">
        <li><a class="site-nav__link" href="index.html" aria-current="page">Acasă</a></li>
        <li><a class="site-nav__link" href="index.html#academia">Academia</a></li>
        <li class="has-dropdown"><button class="site-nav__link site-nav__trigger" aria-expanded="false" aria-haspopup="true">Antrenamente …</button>
          <ul class="site-nav__dropdown"><li><a href="beginner-running.html">…</a></li><li><a href="ultra-running.html">…</a></li></ul></li>
        <li><a class="site-nav__link" href="community.html">Povești</a></li>
        <li><a class="site-nav__link" href="about.html">Despre Denisa</a></li>
        <li><a class="site-nav__link" href="components-content.html#jurnal">Jurnal</a></li>
        <li><a class="site-nav__link" href="components-conversion.html#discutie-initiala">Contact</a></li>
      </ul>
      <a class="btn btn--outline-light site-header__cta" href="components-conversion.html#discutie-initiala">Programează o discuție</a>
    </nav>
  </div>
</header>
```
Footer: logo, `.site-footer__nav` (`aria-label="Subsol"`), `.site-footer__social`. Layout: stacked on mobile, logo + social row with nav below from 48em, one row (logo, nav, social) from 80em. Path cards (`.paths`): 1 col, 2 cols from 40em (last odd card spans both), 3 cols from 64em.

## Page skeleton
Copy `<head>` from index.html (Google Fonts link: Cormorant Garamond 300-600, Inter 300-600, Caveat; tokens.css; base.css; optional pages/x.css; main.js defer). Body: `.skip-link`, `<header class="site-header">`, `<main id="main">`, `<footer class="site-footer bg-coal">`. Header/footer markup is identical on every page; only the active state changes.
- Active nav: `aria-current="page"` on the matching `.site-nav__link`. For Coaching child pages put `aria-current="true"` on the `.site-nav__trigger` button and `aria-current="page"` on the matching dropdown link.
- Header over paper (About, Journal): `<header class="site-header site-header--light">` (dark text). Header is absolutely positioned: the first section must start at the top of the page (add `padding-top: var(--header-h)` on light pages).
- Nav targets: see the Romanian nav snippet above.

## Tokens (summary)
Colours: `--coal --basalt --forest-night --stone --sand --clay --burnt-orange --alpine-moss --glacier-fog` (+ `--paper-deep --paper-sand --ink-body --ink-muted --panel-dark`). Semantic: `--bg-dark --bg-paper --text-on-dark(-muted/-faint) --text-on-light --text-body --text-muted --accent --accent-hover --border-light --border-dark`. Type: `--font-display --font-body --font-hand`, `--fs-h1-home --fs-h1 --fs-h2 --fs-h2-sm (all fluid) --fs-h3 --fs-lead --fs-body --fs-label`, `--fw-*`, `--lh-*`, `--ls-label` (tracked caps .16em). Space `--space-1..10`, `--section-pad`, radii `--radius-*`, shadows `--shadow-paper/-soft/-torn`, layout `--container --gutter --header-gutter --header-h`, `--z-*`, `--t-fast/base/slow`. Textures: `--tex-paper-grain --tex-dark-grain --tex-topo-light --tex-topo-dark --mask-torn-a|b|c --mask-torn-right`.

## Components (class names)
- Backgrounds: `.bg-paper .bg-paper-alt .bg-dark .bg-coal .bg-forest` (set heading/text colours + `--torn-bg`).
- Layout: `.container (.container--wide) .section .stack .cluster .grid .grid--3 .grid--4 .center .visually-hidden`.
- Type: `h1 h2 h3 h4`, `.h1-home .h2--sm .lead .small .muted .label .stat-num`.
- Header: `.site-header(--light) .site-header__inner .logo(__mark __name __sub) .nav-toggle .site-nav .site-nav__list .site-nav__link .site-nav__trigger .has-dropdown .site-nav__dropdown .site-header__cta`.
- Buttons: `.btn` + `.btn--primary | --secondary | --outline-light | --outline-accent`, `.btn--arrow`. Links: `.link-arrow` (+ `--light`, `--accent`) with `.link-arrow__icon`.
- `.tag` / `.tag.is-active`, `.tab(.is-active)`, `.stat-box(__value __label)`, `.section-label(--ink)`.
- Torn paper: `.torn-top`, `.torn-bottom` on a section that already has a `.bg-*` (+ `.torn--b/.torn--c` shapes); `.torn-edge-right` mask.
- Handwriting: `.hand (--light --orange --lg)` + `style="--rot:-4deg"`, `.hand-underline`.
- `.feature-row > .feature(.icon + .feature__caption)`, `.feature-row--inline`, `.belief-list > .belief(__label __sub)`.
- `.program-card(__body __chip)` (+ `--forest`), `.polaroid(--thick, __cap)` + `.tape`, `.quote-block`, `.event-list > .event-row(__date __name __place)`, `.site-footer(__inner __nav __social __legal)`, `.hero(__bg __shade __inner)`.
Page-specific (home.css): `.stat-card .elevation .story .world .join`.

## Icons
`<svg class="icon [icon--sm|--lg|--xl]" aria-hidden="true"><use href="assets/icons.svg#i-heart"/></svg>`, 1.5px stroke, `currentColor`. External sprite `<use>` fails over file://, so author with `<use>` then run `python3 tools/inline-icons.py *.html` from `site/` — it replaces each with an inline `<svg data-icon="i-heart" viewBox=...>` (idempotent; re-run after editing icons.svg). Arrow in links/buttons: `i-arrow-long` (28x10). Add new icons as `<symbol id="i-name" viewBox="0 0 24 24">` in icons.svg.

## Notes
- Hero images: `assets/img/hero-home.jpg` had mockup UI baked in; it was blurred out locally. Other crops (e.g. `card-*.jpg`, `ridge-strip.jpg`) may still contain baked mockup text — retouch or replace.
- Fonts load from Google Fonts (needs network); fallbacks are Georgia / system-ui.

## Component sets (opt-in, keep base pages lean)
`base.css` stays the minimum. A page that needs a set adds, after `base.css`:
```html
<link rel="stylesheet" href="css/components/conversion.css">   <!-- forms, paths, pricing, FAQ, cookie, CTA ... -->
<link rel="stylesheet" href="css/components/content.css">      <!-- stories, events, journal, article, gallery ... -->
<script src="js/conversion.js" defer></script>                 <!-- after main.js -->
<script src="js/content.js" defer></script>
```
Both sets only use tokens from `tokens.css` and work together on one page (the cookie banner and discussion form are needed on every page in production, so `conversion.css/js` will end up site-wide). Every component works without JS except where noted.
Galleries (Romanian copy, live demos + usage notes): `components-conversion.html`, `components-content.html`; utility pages `404.html`, `multumim.html`. All linked from `styleguide.html` (section "Component library").

### Conversion components (`conversion.css` / `conversion.js`)
- Form kit: `.form .field(__label __help __error) .input .textarea .select .req`, `.choice(--consent) .choice-group`, `.switch`, `.radio-cards > .radio-card(__title __desc)` (+ `--stack`), `.form__grid .form__full .form__actions .form__status .form-success(--compact)`, loading state `.btn.is-loading`. Layouts: initial-discussion form and partner form (`.form--card`).
- Path selector `.paths > .path-card(__icon __cta)` + `.paths__more`; process `.steps > .step(__num __title __text)`; offer `.offer(__list __item __check __hand)`; pricing `.pricing > .price-card(--featured __price __list ...)` (placeholder prices); newsletter `.newsletter(--inline --band)`; FAQ `.faq > details.faq__item`; cookie `.cookie`; language `.lang-switch(--globe)`; sticky mobile CTA `.sticky-cta`; `.cta-band`.
- Context: light by default. Inside `.bg-dark/.bg-coal/.bg-forest` or `.on-dark` the `--form-*` / `--cv-*` tokens flip automatically; `.on-paper` forces paper inside a dark section.
- JS hooks (data-attributes): `form[data-form]` (validation, `aria-invalid`, focus on first error, `?drum=incepator|obiectiv|trail` prefills the `drum` radio group), `fieldset[data-group]` (radio groups), `data-required-if`, `data-success` (success panel to reveal), `data-form-reset`; `[data-faq][data-single]` (one `<details>` open at a time); `[data-cookie]` (+ `data-cookie-auto="false"`, buttons `data-cookie-accept|refuse|settings|open|reset`); `[data-sticky-cta]` (+ `data-sticky-hide`).
- Events: `conversion:submit` fires on the form (bubbles, `detail.data` = field values). There is NO backend: wire the real endpoint (or CF7/Formspree etc.) by listening to it. `cookie-consent` fires on `document` (`detail` = saved choice: necessary/analytics/marketing); choice stored in `localStorage["cookie-consent"]`. Load analytics/marketing scripts only after that event says yes.
- No JS: forms submit natively with HTML5 `required`/`type` validation (set a real `action` in production); FAQ `<details>` open/close natively; cookie banner stays hidden (add `.cookie--static` to show it inline); sticky CTA is not shown.

### Content components (`content.css` / `content.js`)
- Cards (self-contained paper cards, work on any bg): `.story-card(--featured --polaroid; __photo __body __meta __quote __flag)`, `.event-card(__date __body __cta __status)`, `.journal-card(--featured --compact; __media __body __excerpt __flag)`, `.testimonial(--lg)`, `.event-summary`, `.author-box`. Whole-card link: `<a class="stretched">` in the title.
- Open components (adapt to `.bg-*` ancestors): `.breadcrumbs`, `.stats(--boxed --center --ruled) > .stat(__icon __value __label)`, `.chips`, `.event-tabs`, `.creds > .cred`, `.partner-strip > .partner-logo`, `.article-body` (+ `.callout .pullquote .ba .level .share .related .inline-cta .steps-next`), story detail `.story-hero .story-section .story-steps`, `.gallery > .gallery__item`, `.lightbox`, `.util-hero` (404 / mulțumim). Helpers: `.tag--dot[data-kind]`, `.meta-line`, `.tag-list`, `.placeholder-mark` (flags placeholder copy), `.cg-flow`.
- JS hooks: `[data-tabs]` (ARIA tabs, arrow keys), `.t-slider` (testimonials, `data-prev/next` buttons), `.journal-filter` with `[data-filter]` chips targeting `[data-filter-target]` items with `data-cat` / `data-category` (+ `data-filter-status`, `data-filter-empty`), `[data-count]` counters (`data-prefix/suffix`), `[data-copy-link]` (`data-copied`), gallery links -> native `<dialog class="lightbox">` (`data-caption`).
- No JS: tabs show every panel, slider is a scroll-snap row, filter chips stay hidden (all articles visible), gallery links open the image file, counters show their final value. Honours `prefers-reduced-motion`.

### Merged tokens (now in `tokens.css`)
Moved from the component files (no renames, no collisions with existing tokens; `--form-ring` is intentionally an alias of `--accent-soft`):
- Primitives: `--notebook --notebook-line --coil --paper-shade`. Semantic: `--scrim`, kind dots `--dot-start --dot-goal --dot-trail --dot-online --dot-race --dot-camp`.
- Type `--fs-display-num`; shadow `--shadow-popover`; layout `--measure`; z-index `--z-cookie` (menu+5), `--z-sticky-cta` (menu-5).
- Section 12: `--form-*` (bg, border, text, label, placeholder, help, req, focus, ring, error, success, radius, h, check-size) and `--cv-*` (surface, border, text, muted, accent-text, line, shadow). Section 13: dark (`.bg-dark/.bg-coal/.bg-forest/.on-dark`) and `.on-paper` overrides of those tokens. Components that set `--cv-*` locally (e.g. featured price card) still win because they load later.

## Icons added to the sprite
`i-check i-clock i-lock i-prev i-next i-flag i-bag i-facebook i-chat i-mail i-link i-zoom i-trophy i-medal i-cert` (paths copied verbatim from the gallery inlines). Not in the sprite: the lightbox close icon and prev/next arrows injected by `js/content.js` are inline strings (`i-prev`/`i-next` match the sprite paths).

## Pages in this gallery

`index.html` · `about.html` · `ultra-running.html` · `beginner-running.html` · `community.html` · `styleguide.html` · `components-conversion.html` · `components-content.html` · `404.html` · `multumim.html`. The previous homepage is `home-old.html` (noindex).

## Component status

Status of the components in this gallery. Copy on the pages is placeholder.

| Component | Status in this gallery | Intended page |
|---|---|---|
| Form kit, buttons loading, form status | ready (no backend) | all forms |
| Initial-discussion form | ready; needs endpoint + real privacy link | `/contact`, home, `/antrenamente` |
| Partner form | ready; needs endpoint | `/parteneri` |
| Path selector | ready | `/` (home) |
| Process steps | placeholder content | `/`, `/academia`, `/antrenamente` |
| Offer card | placeholder content | `/antrenamente`, `/academia` |
| Pricing | placeholder prices ([DE CONFIRMAT]) | `/antrenamente` |
| Newsletter | ready; needs ESP + lead magnet | `/`, `/jurnal`, footer |
| FAQ accordion | placeholder content | `/intrebari-frecvente`, `/antrenamente` |
| Cookie banner | ready; needs real policy + script gating | all pages |
| Language switch | ready; needs `/en/` pages + hreflang | header, all pages |
| Sticky mobile CTA | ready | all pages |
| CTA band | ready | all pages |
| Breadcrumbs, stats | ready | inner pages, `/despre-denisa`, `/academia` |
| Story card + detail blocks | placeholder content; needs real photos | `/povesti`, `/povesti/[nume]`, home |
| Testimonials slider | placeholder content; needs real quotes + consent | home, `/academia` |
| Event cards / tabs / summary | placeholder content | `/evenimente`, home |
| Journal card / filters | placeholder content; needs CMS feed | `/jurnal`, home |
| Article template | placeholder content; needs real cover/author | `/jurnal/[slug]` |
| Partner logos | needs real assets (logos) | `/parteneri`, home |
| Gallery + lightbox | needs real assets (photos, captions) | `/academia`, `/povesti/[nume]` |
| Credentials | placeholder; accreditations [DE CONFIRMAT] | `/despre-denisa`, `/antrenamente` |
| 404, mulțumim | ready | `/404`, `/multumim` |

## Homepage (v3, Academia de alergare) — `index.html` + `css/pages/home.css`
Romanian only. Previous homepage archived as `home-old.html` (+ `css/pages/home-old.css`, noindex).
Sections: 1 hero (academie, CTA "Programează o discuție inițială") · 2 cifre `.stats` · 3 problema `.home-pains` · 4 alege-ți drumul `.paths` (`?drum=obiectiv`) · 5 antrenoarea `.coach-grid > .coach-card` · 6 cum funcționează `.steps` · 7 ce primești `.offer` + `.plan-sheet` (`#ce-primesti`) · 8 povești `.story-card` x3 + `.testimonial` · 9 comunitate + `.event-card` x2 · 10 `.price-band` + `.fit` · 11 FAQ · 12 CTA band + newsletter. Sticky CTA + cookie banner included.
New homepage-only components (documented in home.css): `.home-hero`, `.home-pains`, `.coach-card` (repeatable: duplicate the `<article>` to add coaches), `.plan-sheet` (notebook-style SAMPLE weekly plan), `.price-band` (anchor price + guarantee), `.fit` (pentru cine este / nu este).
Every placeholder is marked `<span class="ph">[… — de confirmat]</span>`; each image has an HTML comment with the photo-shoot brief.
