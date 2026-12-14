# Documentație — site-ul WordPress

Site-ul este **`wp/`**. Local: `https://wp.denisadragomir.ro`. Tema: `wp/wp-content/themes/academia/`.

| Fișier | Rol |
|--------|-----|
| [RUNBOOK-wp.md](RUNBOOK-wp.md) | Cum e construită tema, câmpurile, blogul, ce mai lipsește înainte de lansare |
| [deploy.md](deploy.md) | Fișiere de temă / `wp/` modificate de agenți și încă neurcate |
| [SITE-INTEGRATIONS.md](SITE-INTEGRATIONS.md) | Banner cookie, GTM `GTM-WCG5CJR2`, Turnstile pe contact |
| [wp-integrations.env.example](wp-integrations.env.example) | Șablon pentru cheile Turnstile / GA4 (copia reală e `wp-integrations.env`, gitignored) |
| [.env.example](.env.example) | Șablon pentru baza de date și constante. `.env` nu se comite și nu se tipărește |

Regulile scurte pentru agenți: `.cursor/rules/project.mdc`.

## În afara documentației active

| Path | Ce este |
|------|---------|
| `old/` | Site-ul WordPress anterior. Conținutul necesar e deja în `wp/`. Nu se editează și nu se urcă |
| `site-nou/` | HTML generat ca idee. Nu e designul și nu e țintă de paritate |
| `academia-de-alergare/` | Trecerea de design din noiembrie. Pozele originale și cele 7 testimoniale rămân acolo. Galeria generată e descrisă în `htdocs/README-components.md` |

Scripturile `.scripts/deploy-old*` și `.scripts/wpo` sunt pentru site-ul din `old/`. Nu le îndrepta spre `wp/`.
