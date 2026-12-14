# Predare design Academia de Alergare

## Stadiu

Utilizatorul a cerut un audit vizual al site-ului local WordPress, zece SVG-uri originale și un demo HTML pentru evaluare înainte de implementare. Apoi a cerut variante de fundal raster inspirate de mockup, în special pentru citatul din Comunitate. Auditul și demo-urile sunt gata. Nu există o alegere aprobată pentru implementare. WordPress, baza de date și tema activă nu au fost modificate în aceste etape. Existau deja modificări locale în proiect.

## Materiale de evaluat

- [Demo SVG și cele patru exemple în pagini](prototip-design-alergare/index.html). Planșa are zece desene disponibile individual și compară suprafețe deschise și închise. Exemplele acoperă Acasă, Trail, Asfalt și Începători. [Arhiva cu demo-ul și SVG-urile](prototip-design-alergare.zip).
- [Demo pentru fundalul citatului din Comunitate](prototip-fundal-comunitate/index.html). Include schița găsită în arhivă, un munte nou generat cu ImageGen, o panoramă întunecată de test și o aproximare a variantei WordPress. Are comutator pentru mobil, linkuri de descărcare și promptul de generare.
- [Mockupul de referință](<../academia-de-alergare/source/mockups/Mountain-inspired website design mockup.png>) este un PNG aplatizat. [Directorul cu grafica separată](../academia-de-alergare/denisa_separate_background_assets/) conține deja [o schiță montană transparentă de 1165 × 407 px](<../academia-de-alergare/denisa_separate_background_assets/6d5ba2e0-2b24-4d5c-b23b-afb71e3d3246 (copy 1).png>). [WebP-ul de evaluare](prototip-fundal-comunitate/media/schita-arhiva.webp) este derivat din acel fișier. [Varianta generată](prototip-fundal-comunitate/media/munte-creion.webp) este o alternativă pentru un desen mai amplu. Fotografia întunecată din arhivă are 375 × 247 px și servește ca mostră pentru direcția fotografică.

## Recomandarea rămasă de validat

Pentru Comunitate, prima alegere propusă este schița transparentă din arhivă pe hârtie caldă. Pe desktop, schița poate ocupa stânga citatului. Pe mobil, citatul vine primul, cu desenul dedesubt. Citatul trebuie păstrat ca text HTML, în forma din WordPress. Secțiunea cu povești folosește deja traseu punctat, munți și portrete organice. Tratarea discretă a fundalului citatului separă vizual poveștile de invitația finală.

Pentru restul site-ului, recomandarea auditului a fost granulație ca bază, curbe de nivel localizate și separatoare de hârtie ruptă la schimbările mari de ton. Cardurile de obiectiv de pe Acasă sunt primul loc potrivit pentru pictograme. Trail poate folosi creasta, iar Asfalt curba de pistă. În zonele cu prețuri, formulare și întrebări, păstrează o suprafață cu puține detalii. Academia se adresează începătorilor și alergătorilor de asfalt, precum și celor de trail. [Contextul de brand](../.agents/product-marketing.md) și [audiențele](../docs/marketing/target-audience.md) documentează poziționarea.

## Dacă utilizatorul aprobă o variantă

1. Verifică instrucțiunile din [AGENTS.md](../AGENTS.md), [regulile proiectului](../.cursor/rules/project.mdc) și [runbook](RUNBOOK-wp.md). Site-ul local este [wp.denisadragomir.ro](https://wp.denisadragomir.ro/comunitate/).
2. Pentru citat, punctele de integrare sunt [șablonul Comunitate](../wp/wp-content/themes/academia/page-comunitate.php#L169) și [stilurile secțiunii](../wp/wp-content/themes/academia/assets/css/pages/comunitate.css#L73). Varianta activă încarcă `community-sketch-clean-335.webp` prin `academia_picture()`. Verifică dimensiunea maximă de afișare înainte să pregătești variantele de imagine. Păstrează decorația accesibilă ca imagine cu `alt=""`.
3. Folosește [stilurile de fundal existente](../wp/wp-content/themes/academia/assets/css/base.css#L201) dacă extinzi schimbarea și la alte pagini. Variantele topografice deschisă și închisă au aceeași geometrie și altă culoare. Cărbunele și verdele închis folosesc granulație.
4. Cele două demo-uri au fost verificate în Chrome la 1440, 390 și 320 px. După integrare, verifică pagina WordPress reală la aceleași lățimi, inclusiv trecerea de la povești la citat și de la citat la CTA. Demo-ul Comunitate reproduce secțiunea aproximativ.

## Skill-uri sugerate

- `Frontend CSS Standards` pentru stilurile responsive și reutilizarea tokenurilor temei.
- `chrome-browser` pentru verificarea paginii locale în browser.
- `wp-page-content` dacă utilizatorul cere schimbarea textului afișat. Sursa pe paginile de design este Secure Custom Fields.
- `imagegen` dacă direcția aleasă cere alte ilustrații raster.
