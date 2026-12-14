# De urcat

Jurnalul fișierelor din site pe care un agent le-a creat, modificat sau șters și care nu sunt încă pe server. La deploy, urcă căile din **De urcat**, apoi mută rândurile în **Urcat**.

Intră aici doar ce pleacă cu site-ul: `wp/wp-content/themes/academia/` (PHP, șabloane, `assets/css/`, `assets/js/`, `assets/img/`, `inc/`) și orice alt fișier sub `wp/` pe care agentul l-a schimbat ca să ajungă pe server. Nu intra modificările doar din `.docs/`, `.cursor/` sau markdown.

Un fișier are un singur rând în **De urcat**. Dacă se mai schimbă înainte de urcare, actualizează data și textul, nu adăuga un rând nou. La ștergere, scrie `șters` în coloana Schimbare.

## De urcat

| Data | Cale | Schimbare |
|------|------|-----------|

## Urcat

| Data urcare | Cale | Schimbare |
|-------------|------|-----------|
