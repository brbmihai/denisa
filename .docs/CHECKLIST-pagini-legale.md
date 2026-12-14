# Checklist — pagini legale

11 decembrie 2026. Site de prezentare: nu se încheie contract și nu se încasează plată pe site. Cererea de contact este o invitație la discuție.

## Termeni — nu se modifică pagina

- [x] Identificare firmă, rolul site-ului, formular fără obligație de cumpărare, plan, trimitere la prețuri, oferta se poate schimba, sesizări și ANPC — suficiente.
- [x] Nu se adaugă prețuri, formular de retragere, rambursare sau pași de comandă.
- [ ] TVA — nu în termeni. Dacă firma este plătitoare de TVA, prețul de pe pagina de planuri este prețul cu TVA și se marchează acolo. Dacă nu este plătitoare, nu se scrie nimic despre TVA.
- [ ] Contract prin telefon — în discuția de înscriere, nu pe site. Oferta se trimite pe email sau pe alt suport durabil; persoana este ținută de ea după acceptarea scrisă. Nu este un email automat de ofertă trimis de site.

## Politica — de implementat

Data de sus rămâne **11 decembrie 2026**.

- [x] Formular: temeiul este cererea persoanei de a fi contactată despre un plan, înainte de contract. Dispare „prin bifă ne dai acordul”. „Nu este comandă” rămâne.
- [x] Bifa rămâne obligatorie. Textul public, împreună cu linkul deja din șablon, este „Am citit politica de confidențialitate”. În câmpul `contact_consent_text` se salvează doar `Am citit` (șablonul adaugă linkul).
- [x] Dovada bifei înseamnă că a citit politica, nu că și-a dat acordul pentru prelucrare. Mesajul, bifa și `consent_at` se păstrează în continuare. IP-ul din formular nu se păstrează.
- [x] Dacă începe colaborarea, cererea de pe site nu devine dosarul de client. Se păstrează tot aproximativ un an, apoi se șterge și de aici.
- [x] Turnstile: blochează mesajele automate, pe interesul de a proteja formularul. Opoziția se exercită la emailul de contact. Opoziția nu se adaugă la cererea de contact.
- [x] Cookie-ul de alegere: 6 luni, nu „câteva luni”.
- [x] Analiză: doar cu acord, ca Google să măsoare vizitele. Marketing: doar cu acord, ca Google și Meta să folosească datele pentru reclame. Fără listă de nume de cookie-uri, fără ID de container, fără durate pentru cookie-urile Google sau Meta.
- [x] La cookie-uri: retragerea acordului nu anulează măsurarea făcută cât timp acordul era dat.
- [x] Transferuri: Google LLC, Meta Platforms, Inc. și Cloudflare, Inc., pe decizia de adecvare (Cadrul de confidențialitate a datelor UE–SUA), listă pe dataprivacyframework.gov. Namebox rămâne în România.
- [x] La drepturi se adaugă portabilitatea. Retragerea acordului din lista de drepturi se referă la cookie-uri.

### Text de pus, verbatim

Notă 2026-12-14: șablonul `page-politica-de-confidentialitate.php` a fost scos. Politica este acum conținut de blocuri în pagina din editor (ID 3), deci `<?php echo esc_html( $email ); ?>` din fragmentele de mai jos se scrie ca adresa de email propriu-zisă.

În pagina din editor (ID 3), paragraful de la `#formular` care începe cu „Prin bifă”:

```html
<p>Trimițând formularul ne ceri să te contactăm despre un plan și, dacă e cazul, să continuăm discuția. Nu este comandă. Câmpurile obligatorii trebuie completate; altfel mesajul nu pleacă. Bifa arată că ai citit politica de confidențialitate.</p>
```

Paragraful „Păstrăm mesajul”:

```html
<p>Păstrăm mesajul și faptul că ai bifat că ai citit politica; o copie ajunge la <?php echo esc_html( $email ); ?>. Nu păstrăm IP-ul din formular. Te rugăm să nu incluzi informații medicale în textul liber.</p>
```

`#durata`:

```html
<p>Cererile de contact le păstrăm aproximativ un an, apoi le ștergem. Dacă începe o colaborare, cererea de pe site nu devine dosarul de client: o păstrăm tot aproximativ un an, apoi o ștergem și de aici.</p>
```

`#destinatari`:

```html
<p>La trimiterea formularului: <strong>NAMEBOX S.R.L.</strong> (găzduire și email de notificare, în România) și <strong>Cloudflare Turnstile</strong>. Turnstile blochează mesajele automate, pe interesul de a proteja formularul; te poți opune la <?php echo esc_html( $email ); ?>. Cookie-uri de analiză sau marketing doar dacă accepți — la <a href="#cookie-uri">cookie-uri</a>. Nu vindem listele de contact.</p>
```

Primul paragraf de la `#cookie-uri`, doar durata:

```html
<p>Ținem minte alegerea ta într-un cookie de preferințe, timp de 6 luni. Analiza și marketingul sunt oprite din start. Le pornești cu <strong>Acceptă tot</strong> sau din <strong>Setări</strong>. <strong>Doar necesare</strong> le lasă oprite. <strong>Setări cookie</strong> din subsol redeschide panoul.</p>
```

Al doilea paragraf de la `#cookie-uri`:

```html
<p><strong>Necesare</strong> — preferințele tale și protecția formularului. <strong>Analiză</strong> — doar cu acordul tău, ca Google să măsoare vizitele. <strong>Marketing</strong> — doar cu acordul tău, ca Google și Meta să folosească datele pentru reclame. Fără acord, rămân oprite. Retragerea acordului nu anulează măsurarea făcută cât timp acordul era dat.</p>
```

`#transfer`:

```html
<p><strong>Google LLC</strong>, <strong>Meta Platforms, Inc.</strong> și <strong>Cloudflare, Inc.</strong> pot prelucra date în Statele Unite. Transferul se bazează pe decizia de adecvare a Comisiei Europene (Cadrul de confidențialitate a datelor UE–SUA). Lista firmelor certificate este publică pe <a href="https://www.dataprivacyframework.gov/list" rel="noopener">dataprivacyframework.gov</a>. Namebox prelucrează datele în România.</p>
```

`#drepturi`:

```html
<p>Ne poți scrie la <?php echo esc_html( $email ); ?> pentru acces, rectificare, ștergere, restricționare, portabilitate sau retragerea acordului pentru cookie-uri (din <strong>Setări cookie</strong>). Răspundem în cel mult o lună. Plângere: <a href="https://www.dataprotection.ro/" rel="noopener">dataprotection.ro</a>.</p>
```

Bifa, valoarea din WordPress pentru `contact_consent_text` pe pagina Contact: `Am citit`

În `inc/fields/contact.php`, instrucțiunea câmpului spune că textul este începutul bifei, fără link, și că în șablon urmează linkul „politica de confidențialitate”.

În `inc/form-handler.php`, comentariul care numește bifa „acord pentru prelucrare” se aliniază: bifa înseamnă că a citit politica. Câmpurile `consent` și `consent_at` rămân. Checkbox-ul rămâne `required`, valoarea rămâne `da`.

## Înainte de publicare — nu e text de pagină

- [ ] După „Doar necesare”, în browser nu rămân cookie-uri de analiză sau marketing.
- [ ] Containerul GTM se încarcă cu acordul refuzat din start. Tag-urile de analiză și marketing pornesc doar după „Acceptă tot” sau din Setări.
- [ ] Cererile mai vechi de un an se șterg manual din WordPress. Nu există ștergere automată.
- [ ] În politică rămân doar Namebox, Turnstile, Google și Meta. TrainingPeaks și WhatsApp nu se adaugă.
