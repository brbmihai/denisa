# Documentație - site-ul WordPress `wp/`

Regulile pentru agenți: `.cursor/rules/project.mdc`.

| Fișier | Rol |
|--------|-----|
| [RUNBOOK-wp.md](RUNBOOK-wp.md) | Cum e construită tema, câmpurile, blogul, ce mai lipsește înainte de lansare |
| [SITE-INTEGRATIONS.md](SITE-INTEGRATIONS.md) | Pressidium Cookie Consent, GTM `GTM-WCG5CJR2`, Turnstile pe contact |
| [deploy.md](deploy.md) | Fișiere de temă / `wp/` modificate și încă neurcate |
| [redirects.md](redirects.md) | Redirecturile 301 de la URL-urile vechi |
| [CHECKLIST-continut.md](CHECKLIST-continut.md) | Revizia textelor de pe site, cu stadiul fiecărei propuneri |
| [CHECKLIST-pagini-legale.md](CHECKLIST-pagini-legale.md) | Deciziile pentru politica de confidențialitate și termeni |
| [marketing/](marketing/) | Brand, ton, public, fapte verificate, decizii, conversie |
| [handoff-design-academia.md](handoff-design-academia.md) | Predarea auditului vizual și a demo-urilor din `prototip-design-alergare/` și `prototip-fundal-comunitate/` |
| [wp-integrations.env.example](wp-integrations.env.example) | Șablon pentru cheile Turnstile și ID-ul GTM (copia reală, `wp-integrations.env`, nu se comite) |
| [.env.example](.env.example), [live-import.env.example](live-import.env.example) | Șabloane pentru baza de date și constante. Copiile reale nu se comit și nu se tipăresc |

`Backups/` (dump-uri SQL) și `wp-config.dev-reference.php` sunt locale și ignorate de git.
