# Integrări site — `wp/` (Academia)

Document unic pentru consimțământ cookie, **Google Tag Manager**, GA4/Ads/Meta în container, și Cloudflare Turnstile pe formularul de contact. Site-ul activ este **`wp/`**; tema `wp/wp-content/themes/academia/`.

## Container GTM (activ)

| | |
|---|---|
| **Container ID** | `GTM-WCG5CJR2` |
| **Consimțământ** | Plugin **Pressidium Cookie Consent** (banner, jurnal, Consent Mode v2) |
| **Snippet** | `inc/gtm-consent.php`, după consimțământul implicit refuzat |

## Fișier de configurare (chei)

Valorile reale stau în **`.docs/wp-integrations.env`** (gitignored). Șablon fără secrete: **`.docs/wp-integrations.env.example`**.

După ce modifici acel fișier, copiază cheile în WordPress:

**Administrare → Date generale** (tab-urile *Tag-uri (GTM)* și *Formular contact*), sau rulează:

```bash
cd /media/mihai/data/www/denisadragomir
set -a && source .docs/wp-integrations.env && set +a
.scripts/wpn eval "
if ( function_exists( 'update_field' ) ) {
  update_field( 'turnstile_site_key', getenv( 'TURNSTILE_SITE_KEY' ) ?: '', 'academia_options' );
  update_field( 'turnstile_secret_key', getenv( 'TURNSTILE_SECRET_KEY' ) ?: '', 'academia_options' );
  if ( getenv( 'GTM_CONTAINER_ID' ) ) {
    update_field( 'gtm_container_id', getenv( 'GTM_CONTAINER_ID' ), 'academia_options' );
  }
  if ( getenv( 'GA4_MEASUREMENT_ID' ) ) {
    update_field( 'ga_measurement_id', getenv( 'GA4_MEASUREMENT_ID' ), 'academia_options' );
  }
  echo 'ok';
}
"
```

Nu comite `.docs/wp-integrations.env` și nu pune chei secrete în acest fișier Markdown.

---

## 1. Consimțământ cookie (GDPR / UE)

| Ce | Unde |
|----|------|
| Banner, setări, jurnal | **Pressidium Cookie Consent** — Administrare → Cookie Consent |
| Redeschedere | Butonul **Setări cookie** din subsol (`data-pressidium-settings`) |
| Cookie de alegere | `pressidium_cookie_consent`, 182 de zile |
| Jurnal | Tabel `wpa_pressidium_cookie_consents` (IP anonimizat, user agent) |

Comportament:

- Banner în română pe **toate paginile**. **Acceptă tot** și **Doar necesare** sunt pe banner. **Refuză tot** e în setări.
- Categorii: Necesare (blocate), Analiză, Marketing. Preferințele rămân goale și ascunse.
- Consent Mode v2, implementare `gtag`: implicit totul **denied**, apoi `update` la alegere. `ads_data_redaction` și `url_passthrough` sunt pornite.
- Butonul flotant al pluginului e oprit. Nu repune bannerul vechi din temă (`data-cookie`, `localStorage` `cookie-consent`).

Politica de confidențialitate (inclusiv cookie-uri) e în șablonul temei; consimțământul pe contact trimite la aceeași pagină.

---

## 2. Google Tag Manager (GA4, Google Ads, Meta)

| Ce | Unde |
|----|------|
| Container | **Date generale** → *Tag-uri (GTM)* → `GTM-XXXXXXX` sau `GTM_CONTAINER_ID` în `.docs/wp-integrations.env` |
| Cod | `inc/gtm-consent.php` (snippet), Pressidium (consent default + update) |

### Pe site

1. Pressidium scrie în `<head>` **Consent Mode v2** cu toate stările **denied**, înainte de container.
2. Tema tipărește snippet-ul `gtm.js` la finalul `<head>` (fără iframe `noscript`).
3. După alegere, Pressidium apelează `gtag('consent', 'update', …)`. Tag-urile din container pornesc doar pentru categoriile acceptate.

Câmpul **GA4 direct** (`G-…`) nu se încarcă din temă. În producție: doar GTM, GA4/Ads/Meta configurate în [tagmanager.google.com](https://tagmanager.google.com/).

### În containerul GTM (tu / agenție)

1. **Admin → Container Settings** — activează suport **Consent Mode** (GTM + GA4).
2. Tag **Google Analytics: GA4 Configuration** — trigger All Pages (sau consent-aware); consimțământ: tip **Analytics**.
3. **Google Ads** (conversion / remarketing) — consimțământ: **Ad storage** / Marketing (bannerul „Marketing”).
4. **Meta Pixel** — de obicei Custom HTML sau template comunitar; trigger după Marketing; respectă `ad_storage` / politica Meta + UE.

Mapare banner site → Consent Mode:

| Categorie Pressidium | Consent Mode |
|--------|----------------|
| Analiză | `analytics_storage` |
| Marketing (targeting) | `ad_storage`, `ad_user_data`, `ad_personalization` |

Evenimente în `dataLayer`: `pressidium-cookie-consent-accepted` și `pressidium-cookie-consent-changed`.

---

## 3. Cloudflare Turnstile (formular contact)

| Ce | Unde |
|----|------|
| Chei | **Date generale** → *Formular contact (Turnstile)* sau `TURNSTILE_*` în `.docs/wp-integrations.env` |
| Widget + verificare | `inc/form-handler.php` |

### Cloudflare (o singură dată)

1. [dash.cloudflare.com](https://dash.cloudflare.com/) → **Turnstile** → **Add widget**.
2. **Widget mode:** Managed (recomandat).
3. **Hostnames:** domeniul de producție și, pentru dev local, `wp.denisadragomir.ro` (dacă folosești widget-ul acolo).
4. Copiază **Site Key** și **Secret Key** în `.docs/wp-integrations.env` și în Date generale.

### Comportament pe site

- Widget injectat pe `/contact/` deasupra butonului „Trimite mesajul” (buffer HTML, fără Contact Form 7).
- Client: blocare submit dacă lipsește tokenul; `fetch()` trimite `cf-turnstile-response`.
- Server: POST la `https://challenges.cloudflare.com/turnstile/v0/siteverify` înainte de salvarea cererii.
- Ambele chei trebuie completate; altfel Turnstile rămâne dezactivat (util pe local fără chei).

Turnstile este **anti-spam**, nu marketing — nu depinde de bannerul de cookie.

Erori utilizator: `?eroare=turnstile` pe contact (mesaj în română).

---

## Fișiere temă (referință)

| Integrare | Fișiere |
|-----------|---------|
| Cookie | Plugin `pressidium-cookie-consent`; redeschidere în `footer.php` |
| GTM | `inc/gtm-consent.php` |
| Formular + Turnstile | `inc/form-handler.php`, `page-contact.php` (markup de bază) |
| Reguli proiect | `.cursor/rules/project.mdc`, `.docs/RUNBOOK-wp.md` |

---

## Verificare rapidă

```bash
# Contact randează cu Turnstile (când cheile sunt setate)
curl -sk 'https://wp.denisadragomir.ro/contact/' | grep -o 'cf-turnstile'

# Paritate text contact (fără widget în static — așteptat diff structural dacă compari HTML complet)
.scripts/parity-text.py contact/ site-nou/htdocs/contact.html
```

Test manual: trimite formularul pe `/contact/` după ce challenge-ul Turnstile e trecut; verifică **Cereri de discuție** în admin.