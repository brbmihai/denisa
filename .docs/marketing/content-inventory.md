# Content inventory

Scope: active custom WordPress theme `wp/wp-content/themes/academia/`; `site-nou/htdocs/` is an earlier static reference and `.ignore-archives/old/` is the retired former WordPress installation. Current ACF database values may supersede source defaults. See `.docs/CHECKLIST-continut.md` for current editorial status; do not assume unchecked proposals are approved.

| Page / source | Purpose and major sections |
|---|---|
| `front-page.php` + `inc/fields/home.php` | Introduce offer, goals, coaching, example plan, proof, community, price, FAQ and final CTA. |
| `page-planuri-de-antrenament.php` + fields | Compare plans, pricing, inclusions, process, FAQ and contact. |
| `page-alergare-pentru-incepatori.php` | Address beginners and route to coaching. |
| `page-trail-si-ultra.php` | Address trail and ultra goals and route to coaching. |
| `page-comunitate.php` | Member stories, evidence and contact CTA. |
| `page-contact.php`, `inc/form-handler.php` | Collect enquiries and plan preference. |
| `home.php`, `single.php` | Article listing and individual editorial content. |
| `header.php`, `footer.php` | Global navigation; footer links are three WordPress menus (`footer_programs`, `footer_academia`, `footer_legal`). |
| Privacy (page ID 3) and terms (page ID 23107), block content in the editor, rendered by `page.php` | Legal information; verify separately. |
| `404.php`, `page-styleguide.php` | Recovery and internal style reference. |

The requested two named strategy files were not found in the repository file listing; check external storage if they exist. Audit actual published content and form behavior before making page-specific decisions.
