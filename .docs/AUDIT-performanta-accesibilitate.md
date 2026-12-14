# Audit performanță și accesibilitate — denisadragomir.ro (local)

**Data:** 2026-12-12  
**Mediu:** `https://wp.denisadragomir.ro` (lab, Lighthouse 13.x)  
**Pagini testate:** 28 URL-uri unice (pagini + articole jurnal; rularea inițială „home” e exclusă — duplicat rădăcină vs. /acasa/, primul run cu TBT mare din cache rece)

## Metodologie

| Aspect | Detaliu |
|--------|---------|
| Instrument | [Lighthouse](https://developer.chrome.com/docs/lighthouse) CLI (Chrome headless), categorii **Performance** și **Accessibility** |
| Dispozitiv | Emulare **mobile** (implicit Lighthouse; aliniat cu evaluarea Google pentru CWV) |
| Core Web Vitals | **LCP**, **CLS**, **INP** — praguri [web.dev/vitals](https://web.dev/articles/vitals): LCP ≤2,5 s, CLS ≤0,1, INP ≤200 ms = „bun”. Date **de laborator** (nu înlocuiesc CrUX / field data din producție). |
| INP în lab | Dacă `experimental-interaction-to-next-paint` lipsește, se raportează **Max Potential FID** ca proxy (etichetat). |
| WCAG | Lighthouse folosește **axe-core**; acoperă în principal **WCAG 2.1 Level A/AA** (reguli automate). Nu înlocuiește un audit manual **WCAG 2.2** (criterii noi precum 2.4.11, 2.5.7, 3.2.6 necesită verificare umană). |
| Rețea | Local, fără throttling suplimentar față de presetul Lighthouse mobile |

## Rezumat

| Metrică site (mediană) | Valoare |
|------------------------|---------|
| Scor Performance (0–100) | 97 |
| Scor Accessibility (0–100) | 98 |
| LCP (mediană lab) | 1.9 s |
| CLS (mediană lab) | 0.000 |

**Observații rapide:** 0 URL-uri cu scor Performance < 90; 16 URL-uri cu scor Accessibility < 100; 0 URL-uri cu LCP „slab”; 0 URL-uri cu CLS „slab”.

## Accesibilitate — probleme recurente (axe / WCAG 2.1 A–AA automat)

| Audit Lighthouse | Pagini afectate | Notă |
|------------------|-----------------|------|
| `heading-order` — Heading elements are not in a sequentially-descending order | 15 | blog, acidul-lactic, alimentul-campion-in-refacerea-post-antrenament, atunci-cand-rezultatul-te-ia-prin-surprindere, avantajele-masajului-cu-foam-roller, cum-imi-pot-imbunatati-coborarile, cum-imi-pot-imbunatati-urcarile-daca-locuiesc-intr-o-zona-de-campie, cum-iti-poate-influenta-alimentatia-progresul, cum-sa-iti-alegi-corect-pantofii-de-alergare, dezechilibrul-electrolitic-si-impactul-asupra-organismului, importanta-unui-antrenor, pistolul-de-masaj-un-nou-gadget-eficient-pentru-sportivi, primii-pasi-in-alergare, skyrunning-ul-disciplina-care-mi-a-oferit-o-noua-sansa, tu-cum-te-antrenezi-in-aceasta-perioada |
| `link-name` — Links do not have a discernible name | 2 | styleguide, atunci-cand-rezultatul-te-ia-prin-surprindere |

**WCAG 2.2:** criteriile noi din 2.2 (ex. focus not obscured 2.4.11, target size 2.5.8) nu sunt acoperite complet de Lighthouse; recomandare verificare manuală pe Contact, banner cookie Pressidium și navigare tastatură.

**Redirect / URL:** la rularea Lighthouse, `/politica-de-cookie-uri/` a fost înregistrat cu `finalUrl` către `/politica-de-confidentialitate/` (posibil canonical sau redirect doar în contextul auditului) — de verificat înainte de go-live.

## Tabel comparativ

| Pagină | URL final | Perf | A11y | LCP | CLS | INP / MPFID | TBT | CWV LCP | CWV CLS |
|--------|-----------|------|------|-----|-----|-------------|-----|---------|---------|
| Acasă | https://wp.denisadragomir.ro/ (cerut: https://wp.denisadragomir.ro/acasa/) | 97 | 100 | 2.0 s | 0.000 | 124 ms | 111 ms | bun | bun |
| Alergare pe asfalt | https://wp.denisadragomir.ro/alergare-pe-asfalt/ | 96 | 100 | 1.7 s | 0.000 | 240 ms | 194 ms | bun | bun |
| Alergare pentru începători | https://wp.denisadragomir.ro/alergare-pentru-incepatori/ | 97 | 100 | 2.4 s | 0.000 | 137 ms | 86 ms | bun | bun |
| Jurnal | https://wp.denisadragomir.ro/blog/ | 98 | 98 | 2.1 s | 0.005 | 129 ms | 81 ms | bun | bun |
| Comunitate | https://wp.denisadragomir.ro/comunitate/ | 97 | 100 | 2.1 s | 0.000 | 164 ms | 123 ms | bun | bun |
| Contact | https://wp.denisadragomir.ro/contact/ | 99 | 100 | 1.7 s | 0.000 | 133 ms | 85 ms | bun | bun |
| Despre Denisa | https://wp.denisadragomir.ro/despre-denisa/ | 98 | 100 | 2.0 s | 0.000 | 130 ms | 77 ms | bun | bun |
| Mulțumim | https://wp.denisadragomir.ro/multumim/ | 96 | 100 | 1.6 s | 0.000 | 149 ms | 178 ms | bun | bun |
| Planuri de antrenament | https://wp.denisadragomir.ro/planuri-de-antrenament/ | 97 | 100 | 1.7 s | 0.000 | 128 ms | 169 ms | bun | bun |
| Politica de confidențialitate | https://wp.denisadragomir.ro/politica-de-confidentialitate/ | 97 | 100 | 1.6 s | 0.000 | 139 ms | 161 ms | bun | bun |
| Politica de cookie-uri | https://wp.denisadragomir.ro/politica-de-confidentialitate/ (cerut: https://wp.denisadragomir.ro/politica-de-cookie-uri/) | 96 | 100 | 1.8 s | 0.000 | 146 ms | 188 ms | bun | bun |
| Styleguide | https://wp.denisadragomir.ro/styleguide/ | 97 | 96 | 1.8 s | 0.000 | 137 ms | 153 ms | bun | bun |
| Termeni și condiții | https://wp.denisadragomir.ro/termeni-si-conditii/ | 97 | 100 | 1.6 s | 0.000 | 126 ms | 153 ms | bun | bun |
| Trail și ultra | https://wp.denisadragomir.ro/trail-si-ultra/ | 96 | 100 | 2.3 s | 0.000 | 155 ms | 126 ms | bun | bun |
| Jurnal: Acidul lactic | https://wp.denisadragomir.ro/acidul-lactic/ | 96 | 98 | 2.0 s | 0.000 | 128 ms | 175 ms | bun | bun |
| Jurnal: Alimentul campion în refacerea post-antrenament! | https://wp.denisadragomir.ro/alimentul-campion-in-refacerea-post-antrenament/ | 98 | 98 | 1.8 s | 0.000 | 141 ms | 84 ms | bun | bun |
| Jurnal: Atunci când rezultatul te ia prin surprindere! | https://wp.denisadragomir.ro/atunci-cand-rezultatul-te-ia-prin-surprindere/ | 98 | 94 | 1.8 s | 0.000 | 134 ms | 79 ms | bun | bun |
| Jurnal: Avantajele masajului cu foam roller! | https://wp.denisadragomir.ro/avantajele-masajului-cu-foam-roller/ | 98 | 98 | 2.0 s | 0.000 | 126 ms | 71 ms | bun | bun |
| Jurnal: Cum îmi pot îmbunătăți coborârile? | https://wp.denisadragomir.ro/cum-imi-pot-imbunatati-coborarile/ | 97 | 98 | 2.3 s | 0.000 | 124 ms | 70 ms | bun | bun |
| Jurnal: Cum îmi pot îmbunătăți urcările dacă locuiesc într-o zonă de câmpie? | https://wp.denisadragomir.ro/cum-imi-pot-imbunatati-urcarile-daca-locuiesc-intr-o-zona-de-campie/ | 98 | 98 | 1.8 s | 0.000 | 151 ms | 130 ms | bun | bun |
| Jurnal: Cum îți poate influența alimentația progresul! | https://wp.denisadragomir.ro/cum-iti-poate-influenta-alimentatia-progresul/ | 98 | 98 | 2.0 s | 0.000 | 137 ms | 76 ms | bun | bun |
| Jurnal: Cum să îți alegi corect pantofii de alergare | https://wp.denisadragomir.ro/cum-sa-iti-alegi-corect-pantofii-de-alergare/ | 97 | 98 | 2.3 s | 0.000 | 139 ms | 121 ms | bun | bun |
| Jurnal: Dezechilibrul electrolitic - simptome și prevenție | https://wp.denisadragomir.ro/dezechilibrul-electrolitic-si-impactul-asupra-organismului/ | 98 | 98 | 1.8 s | 0.000 | 133 ms | 78 ms | bun | bun |
| Jurnal: Importanța unui antrenor! | https://wp.denisadragomir.ro/importanta-unui-antrenor/ | 97 | 98 | 2.3 s | 0.000 | 128 ms | 79 ms | bun | bun |
| Jurnal: Pistolul de masaj, un nou gadget eficient pentru sportivi! | https://wp.denisadragomir.ro/pistolul-de-masaj-un-nou-gadget-eficient-pentru-sportivi/ | 96 | 98 | 1.8 s | 0.000 | 145 ms | 169 ms | bun | bun |
| Jurnal: Primii pași în alergare! | https://wp.denisadragomir.ro/primii-pasi-in-alergare/ | 98 | 98 | 2.1 s | 0.000 | 128 ms | 73 ms | bun | bun |
| Jurnal: Skyrunning-ul, disciplina care mi-a oferit o nouă șansă! | https://wp.denisadragomir.ro/skyrunning-ul-disciplina-care-mi-a-oferit-o-noua-sansa/ | 98 | 98 | 1.8 s | 0.000 | 145 ms | 86 ms | bun | bun |
| Jurnal: Tu cum te antrenezi în această perioadă? | https://wp.denisadragomir.ro/tu-cum-te-antrenezi-in-aceasta-perioada/ | 98 | 98 | 2.0 s | 0.000 | 135 ms | 92 ms | bun | bun |

## Detalii per pagină

### Acasă

- **URL:** https://wp.denisadragomir.ro/ (solicitat: https://wp.denisadragomir.ro/acasa/)
- **Performance:** 97/100 — FCP 1.8 s, Speed Index 2.3 s, TBT 111 ms
- **Core Web Vitals (lab):** LCP 2.0 s (bun), CLS 0.000 (bun), INP/MPFID 124 ms (bun)
- **Accessibility:** 100/100 (WCAG 2.1 A/AA automat)
- **Probleme axe raportate:** niciuna (scor 100)

### Alergare pe asfalt

- **URL:** https://wp.denisadragomir.ro/alergare-pe-asfalt/
- **Performance:** 96/100 — FCP 1.7 s, Speed Index 1.8 s, TBT 194 ms
- **Core Web Vitals (lab):** LCP 1.7 s (bun), CLS 0.000 (bun), INP/MPFID 240 ms (necesită îmbunătățire)
- **Accessibility:** 100/100 (WCAG 2.1 A/AA automat)
- **Probleme axe raportate:** niciuna (scor 100)

### Alergare pentru începători

- **URL:** https://wp.denisadragomir.ro/alergare-pentru-incepatori/
- **Performance:** 97/100 — FCP 1.7 s, Speed Index 1.7 s, TBT 86 ms
- **Core Web Vitals (lab):** LCP 2.4 s (bun), CLS 0.000 (bun), INP/MPFID 137 ms (bun)
- **Accessibility:** 100/100 (WCAG 2.1 A/AA automat)
- **Probleme axe raportate:** niciuna (scor 100)

### Jurnal

- **URL:** https://wp.denisadragomir.ro/blog/
- **Performance:** 98/100 — FCP 1.8 s, Speed Index 1.8 s, TBT 81 ms
- **Core Web Vitals (lab):** LCP 2.1 s (bun), CLS 0.005 (bun), INP/MPFID 129 ms (bun)
- **Accessibility:** 98/100 (WCAG 2.1 A/AA automat)
- **Probleme axe raportate:**
  - **Heading elements are not in a sequentially-descending order** (`heading-order`, scor 0)

### Comunitate

- **URL:** https://wp.denisadragomir.ro/comunitate/
- **Performance:** 97/100 — FCP 1.8 s, Speed Index 1.8 s, TBT 123 ms
- **Core Web Vitals (lab):** LCP 2.1 s (bun), CLS 0.000 (bun), INP/MPFID 164 ms (bun)
- **Accessibility:** 100/100 (WCAG 2.1 A/AA automat)
- **Probleme axe raportate:** niciuna (scor 100)

### Contact

- **URL:** https://wp.denisadragomir.ro/contact/
- **Performance:** 99/100 — FCP 1.7 s, Speed Index 2.2 s, TBT 85 ms
- **Core Web Vitals (lab):** LCP 1.7 s (bun), CLS 0.000 (bun), INP/MPFID 133 ms (bun)
- **Accessibility:** 100/100 (WCAG 2.1 A/AA automat)
- **Probleme axe raportate:** niciuna (scor 100)

### Despre Denisa

- **URL:** https://wp.denisadragomir.ro/despre-denisa/
- **Performance:** 98/100 — FCP 1.7 s, Speed Index 2.1 s, TBT 77 ms
- **Core Web Vitals (lab):** LCP 2.0 s (bun), CLS 0.000 (bun), INP/MPFID 130 ms (bun)
- **Accessibility:** 100/100 (WCAG 2.1 A/AA automat)
- **Probleme axe raportate:** niciuna (scor 100)

### Mulțumim

- **URL:** https://wp.denisadragomir.ro/multumim/
- **Performance:** 96/100 — FCP 1.6 s, Speed Index 3.1 s, TBT 178 ms
- **Core Web Vitals (lab):** LCP 1.6 s (bun), CLS 0.000 (bun), INP/MPFID 149 ms (bun)
- **Accessibility:** 100/100 (WCAG 2.1 A/AA automat)
- **Probleme axe raportate:** niciuna (scor 100)

### Planuri de antrenament

- **URL:** https://wp.denisadragomir.ro/planuri-de-antrenament/
- **Performance:** 97/100 — FCP 1.7 s, Speed Index 1.7 s, TBT 169 ms
- **Core Web Vitals (lab):** LCP 1.7 s (bun), CLS 0.000 (bun), INP/MPFID 128 ms (bun)
- **Accessibility:** 100/100 (WCAG 2.1 A/AA automat)
- **Probleme axe raportate:** niciuna (scor 100)

### Politica de confidențialitate

- **URL:** https://wp.denisadragomir.ro/politica-de-confidentialitate/
- **Performance:** 97/100 — FCP 1.6 s, Speed Index 1.9 s, TBT 161 ms
- **Core Web Vitals (lab):** LCP 1.6 s (bun), CLS 0.000 (bun), INP/MPFID 139 ms (bun)
- **Accessibility:** 100/100 (WCAG 2.1 A/AA automat)
- **Probleme axe raportate:** niciuna (scor 100)

### Politica de cookie-uri

- **URL:** https://wp.denisadragomir.ro/politica-de-confidentialitate/ (solicitat: https://wp.denisadragomir.ro/politica-de-cookie-uri/)
- **Performance:** 96/100 — FCP 1.8 s, Speed Index 1.8 s, TBT 188 ms
- **Core Web Vitals (lab):** LCP 1.8 s (bun), CLS 0.000 (bun), INP/MPFID 146 ms (bun)
- **Accessibility:** 100/100 (WCAG 2.1 A/AA automat)
- **Probleme axe raportate:** niciuna (scor 100)

### Styleguide

- **URL:** https://wp.denisadragomir.ro/styleguide/
- **Performance:** 97/100 — FCP 1.8 s, Speed Index 1.9 s, TBT 153 ms
- **Core Web Vitals (lab):** LCP 1.8 s (bun), CLS 0.000 (bun), INP/MPFID 137 ms (bun)
- **Accessibility:** 96/100 (WCAG 2.1 A/AA automat)
- **Probleme axe raportate:**
  - **Links do not have a discernible name** (`link-name`, scor 0)

### Termeni și condiții

- **URL:** https://wp.denisadragomir.ro/termeni-si-conditii/
- **Performance:** 97/100 — FCP 1.6 s, Speed Index 1.6 s, TBT 153 ms
- **Core Web Vitals (lab):** LCP 1.6 s (bun), CLS 0.000 (bun), INP/MPFID 126 ms (bun)
- **Accessibility:** 100/100 (WCAG 2.1 A/AA automat)
- **Probleme axe raportate:** niciuna (scor 100)

### Trail și ultra

- **URL:** https://wp.denisadragomir.ro/trail-si-ultra/
- **Performance:** 96/100 — FCP 1.8 s, Speed Index 1.8 s, TBT 126 ms
- **Core Web Vitals (lab):** LCP 2.3 s (bun), CLS 0.000 (bun), INP/MPFID 155 ms (bun)
- **Accessibility:** 100/100 (WCAG 2.1 A/AA automat)
- **Probleme axe raportate:** niciuna (scor 100)

### Jurnal: Acidul lactic

- **URL:** https://wp.denisadragomir.ro/acidul-lactic/
- **Performance:** 96/100 — FCP 1.8 s, Speed Index 1.8 s, TBT 175 ms
- **Core Web Vitals (lab):** LCP 2.0 s (bun), CLS 0.000 (bun), INP/MPFID 128 ms (bun)
- **Accessibility:** 98/100 (WCAG 2.1 A/AA automat)
- **Probleme axe raportate:**
  - **Heading elements are not in a sequentially-descending order** (`heading-order`, scor 0)

### Jurnal: Alimentul campion în refacerea post-antrenament!

- **URL:** https://wp.denisadragomir.ro/alimentul-campion-in-refacerea-post-antrenament/
- **Performance:** 98/100 — FCP 1.8 s, Speed Index 1.8 s, TBT 84 ms
- **Core Web Vitals (lab):** LCP 1.8 s (bun), CLS 0.000 (bun), INP/MPFID 141 ms (bun)
- **Accessibility:** 98/100 (WCAG 2.1 A/AA automat)
- **Probleme axe raportate:**
  - **Heading elements are not in a sequentially-descending order** (`heading-order`, scor 0)

### Jurnal: Atunci când rezultatul te ia prin surprindere!

- **URL:** https://wp.denisadragomir.ro/atunci-cand-rezultatul-te-ia-prin-surprindere/
- **Performance:** 98/100 — FCP 1.8 s, Speed Index 1.8 s, TBT 79 ms
- **Core Web Vitals (lab):** LCP 1.8 s (bun), CLS 0.000 (bun), INP/MPFID 134 ms (bun)
- **Accessibility:** 94/100 (WCAG 2.1 A/AA automat)
- **Probleme axe raportate:**
  - **Heading elements are not in a sequentially-descending order** (`heading-order`, scor 0)
  - **Links do not have a discernible name** (`link-name`, scor 0)

### Jurnal: Avantajele masajului cu foam roller!

- **URL:** https://wp.denisadragomir.ro/avantajele-masajului-cu-foam-roller/
- **Performance:** 98/100 — FCP 1.8 s, Speed Index 1.8 s, TBT 71 ms
- **Core Web Vitals (lab):** LCP 2.0 s (bun), CLS 0.000 (bun), INP/MPFID 126 ms (bun)
- **Accessibility:** 98/100 (WCAG 2.1 A/AA automat)
- **Probleme axe raportate:**
  - **Heading elements are not in a sequentially-descending order** (`heading-order`, scor 0)

### Jurnal: Cum îmi pot îmbunătăți coborârile?

- **URL:** https://wp.denisadragomir.ro/cum-imi-pot-imbunatati-coborarile/
- **Performance:** 97/100 — FCP 1.8 s, Speed Index 1.8 s, TBT 70 ms
- **Core Web Vitals (lab):** LCP 2.3 s (bun), CLS 0.000 (bun), INP/MPFID 124 ms (bun)
- **Accessibility:** 98/100 (WCAG 2.1 A/AA automat)
- **Probleme axe raportate:**
  - **Heading elements are not in a sequentially-descending order** (`heading-order`, scor 0)

### Jurnal: Cum îmi pot îmbunătăți urcările dacă locuiesc într-o zonă de câmpie?

- **URL:** https://wp.denisadragomir.ro/cum-imi-pot-imbunatati-urcarile-daca-locuiesc-intr-o-zona-de-campie/
- **Performance:** 98/100 — FCP 1.8 s, Speed Index 1.8 s, TBT 130 ms
- **Core Web Vitals (lab):** LCP 1.8 s (bun), CLS 0.000 (bun), INP/MPFID 151 ms (bun)
- **Accessibility:** 98/100 (WCAG 2.1 A/AA automat)
- **Probleme axe raportate:**
  - **Heading elements are not in a sequentially-descending order** (`heading-order`, scor 0)

### Jurnal: Cum îți poate influența alimentația progresul!

- **URL:** https://wp.denisadragomir.ro/cum-iti-poate-influenta-alimentatia-progresul/
- **Performance:** 98/100 — FCP 1.8 s, Speed Index 1.8 s, TBT 76 ms
- **Core Web Vitals (lab):** LCP 2.0 s (bun), CLS 0.000 (bun), INP/MPFID 137 ms (bun)
- **Accessibility:** 98/100 (WCAG 2.1 A/AA automat)
- **Probleme axe raportate:**
  - **Heading elements are not in a sequentially-descending order** (`heading-order`, scor 0)

### Jurnal: Cum să îți alegi corect pantofii de alergare

- **URL:** https://wp.denisadragomir.ro/cum-sa-iti-alegi-corect-pantofii-de-alergare/
- **Performance:** 97/100 — FCP 1.8 s, Speed Index 1.8 s, TBT 121 ms
- **Core Web Vitals (lab):** LCP 2.3 s (bun), CLS 0.000 (bun), INP/MPFID 139 ms (bun)
- **Accessibility:** 98/100 (WCAG 2.1 A/AA automat)
- **Probleme axe raportate:**
  - **Heading elements are not in a sequentially-descending order** (`heading-order`, scor 0)

### Jurnal: Dezechilibrul electrolitic - simptome și prevenție

- **URL:** https://wp.denisadragomir.ro/dezechilibrul-electrolitic-si-impactul-asupra-organismului/
- **Performance:** 98/100 — FCP 1.8 s, Speed Index 1.8 s, TBT 78 ms
- **Core Web Vitals (lab):** LCP 1.8 s (bun), CLS 0.000 (bun), INP/MPFID 133 ms (bun)
- **Accessibility:** 98/100 (WCAG 2.1 A/AA automat)
- **Probleme axe raportate:**
  - **Heading elements are not in a sequentially-descending order** (`heading-order`, scor 0)

### Jurnal: Importanța unui antrenor!

- **URL:** https://wp.denisadragomir.ro/importanta-unui-antrenor/
- **Performance:** 97/100 — FCP 1.8 s, Speed Index 1.8 s, TBT 79 ms
- **Core Web Vitals (lab):** LCP 2.3 s (bun), CLS 0.000 (bun), INP/MPFID 128 ms (bun)
- **Accessibility:** 98/100 (WCAG 2.1 A/AA automat)
- **Probleme axe raportate:**
  - **Heading elements are not in a sequentially-descending order** (`heading-order`, scor 0)

### Jurnal: Pistolul de masaj, un nou gadget eficient pentru sportivi!

- **URL:** https://wp.denisadragomir.ro/pistolul-de-masaj-un-nou-gadget-eficient-pentru-sportivi/
- **Performance:** 96/100 — FCP 1.8 s, Speed Index 1.8 s, TBT 169 ms
- **Core Web Vitals (lab):** LCP 1.8 s (bun), CLS 0.000 (bun), INP/MPFID 145 ms (bun)
- **Accessibility:** 98/100 (WCAG 2.1 A/AA automat)
- **Probleme axe raportate:**
  - **Heading elements are not in a sequentially-descending order** (`heading-order`, scor 0)

### Jurnal: Primii pași în alergare!

- **URL:** https://wp.denisadragomir.ro/primii-pasi-in-alergare/
- **Performance:** 98/100 — FCP 1.8 s, Speed Index 1.8 s, TBT 73 ms
- **Core Web Vitals (lab):** LCP 2.1 s (bun), CLS 0.000 (bun), INP/MPFID 128 ms (bun)
- **Accessibility:** 98/100 (WCAG 2.1 A/AA automat)
- **Probleme axe raportate:**
  - **Heading elements are not in a sequentially-descending order** (`heading-order`, scor 0)

### Jurnal: Skyrunning-ul, disciplina care mi-a oferit o nouă șansă!

- **URL:** https://wp.denisadragomir.ro/skyrunning-ul-disciplina-care-mi-a-oferit-o-noua-sansa/
- **Performance:** 98/100 — FCP 1.8 s, Speed Index 1.8 s, TBT 86 ms
- **Core Web Vitals (lab):** LCP 1.8 s (bun), CLS 0.000 (bun), INP/MPFID 145 ms (bun)
- **Accessibility:** 98/100 (WCAG 2.1 A/AA automat)
- **Probleme axe raportate:**
  - **Heading elements are not in a sequentially-descending order** (`heading-order`, scor 0)

### Jurnal: Tu cum te antrenezi în această perioadă?

- **URL:** https://wp.denisadragomir.ro/tu-cum-te-antrenezi-in-aceasta-perioada/
- **Performance:** 98/100 — FCP 1.8 s, Speed Index 1.8 s, TBT 92 ms
- **Core Web Vitals (lab):** LCP 2.0 s (bun), CLS 0.000 (bun), INP/MPFID 135 ms (bun)
- **Accessibility:** 98/100 (WCAG 2.1 A/AA automat)
- **Probleme axe raportate:**
  - **Heading elements are not in a sequentially-descending order** (`heading-order`, scor 0)

## Limitări și pași recomandați

1. **Field data:** după go-live, monitorizare în Search Console / CrUX pentru CWV reale (INP, LCP, CLS).
2. **WCAG 2.2:** testare manuală (tastatură, focus, zoom 200%, screen reader) pe fluxuri critice: contact, cookie consent, planuri.
3. **Performance:** prioritizare pe paginile comerciale (Acasă, Planuri, Contact) dacă TBT/LCP depășesc pragurile „bune”.
4. **Reproducere:** `.docs/audit-lighthouse-tmp/run-all.sh` + `node .docs/audit-lighthouse-tmp/build-report.mjs`

---
*Generat automat; JSON brute în `.docs/audit-lighthouse-tmp/json/`.*
