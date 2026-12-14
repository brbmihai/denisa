# Checklist — audit de conținut (texte)

11 decembrie 2026. Toate paginile publice: Acasă, Începători, Planuri, Trail, Comunitate, Despre, Contact, Mulțumim, 404, Jurnal (șabloane), pagini legale, banner cookie. Articolele din Jurnal nu intră.

Ținta: texte care sună natural în română, fără formule mecanice, fără conținut care nu își are locul, fără placeholdere vizibile.

---

## Cum se folosește

**Validare (Mihai):** fiecare punct are `Acum` și `Propus`.

- `[ ]` → propus, nevalidat. Agentul **nu** îl aplică.
- `[x]` → aprobat. Agentul aplică `Propus` exact cum e scris.
- Dacă vrei alt text, rescrie linia `Propus` și bifează `[x]`.
- `[-]` → respins. Agentul nu face nimic.
- `💬` → textul a fost stabilit în chat pe baza feedbackului tău. Tot trebuie bifat `[x]` ca să fie aplicat.
- `❓` → așteaptă un răspuns (vezi „Întrebări deschise” la final). Agentul nu îl aplică până nu are răspuns scris în fișier și `[x]`.

**Aplicare (agent):**

1. Backup înainte: `.scripts/wpn db export .docs/Backups/pre-continut-$(date +%F-%H%M).sql`.
2. Aplică **doar** punctele `[x]`, în ordinea din fișier.
3. Cum scrii, după tipul sursei:
   - `post N meta KEY` → `.scripts/wpn post meta update N KEY 'text'`. Cheia `_KEY` există deja; nu o atinge. Nu folosi `update_field()` după nume: repeaterele `steps`/`faq` au nume duplicate între grupuri (vezi `.agents/skills/wp-page-content/SKILL.md`).
   - `option KEY` → `.scripts/wpn option update KEY 'text'` (opțiunile „Date generale” au prefixul `academia_options_`).
   - `post N excerpt` → `.scripts/wpn post update N --post_excerpt='text'`.
   - `template FIȘIER` → editează fișierul din `wp/wp-content/themes/academia/`.
   - `pressidium` → opțiunea serializată `pressidium_cookie_consent_settings`; citește cu `wp eval`, modifică doar calea indicată, scrie înapoi cu `update_option`.
   - `toggle` → `.scripts/wpn post meta update N section_KEY_on 0` (ascunde) — textele rămân în DB.
4. Păstrează markup-ul permis (`<a>`, `<span class="hand-underline">`, `<br>`) unde `Propus` îl conține. Ghilimele românești „…”. Diacritice cu virgulă (ș, ț).
5. **Nu modifica** testimonialele comunității (cele nouă citate `members_N_quote` de pe Comunitate și copiile lor: `story_*` pe Începători, Planuri și Trail, `stories_N_quote` pe Acasă). Rămân verbatim, cu greșelile și fără diacritice unde e cazul. Excepție: C018, dacă e aprobat.
6. După fiecare pagină: `curl -sk URL | grep -F 'fragment din textul nou'`. Bifează în fișier cu `✅ aplicat AAAA-LL-ZZ`.
7. Punctele marcate **[cod]** sunt modificări de șablon, nu de text. Fă-le doar dacă sunt `[x]`.

---

## Constatări generale (se aplică pe tot site-ul)

Acestea explică de ce apar multe dintre punctele de mai jos. Nu se aplică direct.

- **G1 — „nu X, ci Y” / „…, nu invers”.** Formula apare de peste 15 ori și de multe ori nu are sens („îți recomandăm planul potrivit, nu invers”). Am păstrat-o doar unde contrastul spune ceva concret.
- **G2 — Asigurarea repetată.** „Prima discuție e gratuită și nu te obligă la nimic” apare aproape identic în hero pe 4 pagini, plus „Fără angajament”, „fără obligații”, „Fără riscuri”, „Nu cumperi nimic pe loc”, „Poți spune nu”. Rămâne în hero și lângă CTA-ul principal; dispare din locurile unde e umplutură.
- **G3 — Eticheta repetă titlul.** „Prețuri clare” / „Prețuri clare, fără surprize”, „Fără riscuri” / „Fără riscuri în primul pas”, „Ce se schimbă” / „Ce se schimbă, nu doar cât alergi”. Eticheta trebuie să spună altceva sau să fie mai scurtă.
- **G4 — Numele mărcii.** Corect: „Academia de alergare” (a mic). Pe site apare și „Academia de Alergare”. Testimonialele rămân cum sunt.
- **G5 — Același răspuns în mai multe locuri.** „Planul pornește de la ce poți face azi” apare de 4 ori, „Oricine merită un ghid” de 2 ori, intro-ul de la „Ce primești” repetă nota de deasupra cardurilor de preț.
- **G7 — Fără „Denisa face X” în textele de ofertă.** Nu scriem „Denisa îl ajustează”, „Denisa vede”, „vorbești cu Denisa”. Formulările sunt neutre: „Analiza activităților”, „ajustat pentru tine”, „feedback”, „urmărire mai atentă”. Numele rămâne în titlurile SEO, la Despre și în testimoniale.
- **G8 — Fără alergare împreună.** Nu se aleargă regulat împreună, deci dispar „alergăm împreună”, „aleargă alături de tine/cu tine” și ieșirile de grup. Comunitatea înseamnă sprijin. În textele despre comunitate scriem „o comunitate”, fără WhatsApp. „Stabilim împreună” / „lucrăm împreună” rămân, pentru că nu vorbesc despre alergat. Alt-urile fotografiilor de grup („alergând împreună”) descriu poza și rămân.
- **G9 — „Montan” doar pentru curse.** Alergarea din Academie nu e doar la munte: multe antrenamente sunt pe asfalt, pe plat, pe bandă. „Montan” / „de munte” rămâne doar când e vorba de o cursă anume, de un titlu (campioană mondială la alergare montană), de pagina Trail (care e despre curse de trail) sau de ce se vede într-o fotografie (alt). Nu descrie alergarea în general și nici activitatea Denisei ca antrenoare.
- **G6 — Fapte care trebuie să fie la fel peste tot:** frecvența la PRO („zilnic” / „aproape zilnic” / „în fiecare zi”), „prima lună gratuită”, numele lui Marius/Vlasa, grupul de alergare de sâmbătă. Vezi întrebările.

---

## Acasă (post 5, `/`)

- [x] **C001** ✅ aplicat 2026-12-11 · `post 5 meta hero_lead`
  - Acum: Un plan de alergare făcut pentru tine, nu pentru toată lumea. Cu îndrumare, ajustări și o comunitate care aleargă alături de tine.
  - Propus: Un plan de alergare ajustat pentru tine, nu copiat de pe internet. Și o comunitate care te susține.
  - De ce: „nu pentru toată lumea” se citește ca „nu e pentru oricine”, adică exact opusul mesajului. „Aleargă alături de tine” promite alergare împreună (G8).

- [x] **C001b** 💬 ✅ aplicat 2026-12-11 · `post 5 meta meta_description`
  - Acum: Plan de alergare personalizat, urmărire săptămânală și o comunitate care aleargă cu tine. Prima discuție este gratuită.
  - Propus: Plan de alergare ajustat pentru tine, urmărire săptămânală și o comunitate care te susține. Prima discuție este gratuită.
  - De ce: G8.

- [x] **C002** ✅ aplicat 2026-12-11 · `post 5 meta numbers_label` (gol → se afișează `<p class="section-label">` gol)
  - Acum: *(gol)*
  - Propus: Pe scurt
  - Alternativă **[cod]**: în `front-page.php` nu se afișează eticheta dacă e goală (cum face deja `page-contact.php` pentru `contact_hero_label`).

- [x] **C002b** 💬 ✅ aplicat 2026-12-11 · `post 5 meta stats_2_label` (G9)
  - Acum: de alergare montană (cifra: 16 ani)
  - Propus: de curse montane
  - De ce: cifra rămâne despre cursele ei, nu despre ce fel de alergare face Academia.

- [x] **C003** ✅ aplicat 2026-12-11 · `post 5 meta goal_label`
  - Acum: Fiecare alergător are propriul obiectiv
  - Propus: Obiectivul tău
  - De ce: eticheta e o propoziție întreagă și concurează cu titlul.

- [x] **C004** ✅ aplicat 2026-12-11 · `post 5 meta goal_title`
  - Acum: Vrei să progresezi. Îți lipsește un plan adaptat la nivelul tău.
  - Propus: Vrei să progresezi, dar nu știi cum să-ți organizezi antrenamentele.
  - De ce: varianta actuală îi spune cititorului ce îi lipsește. Cea propusă descrie situația lui.

- [x] **C005** ✅ aplicat 2026-12-11 · `post 5 meta goal_intro`
  - Acum: Poate ai încercat deja. Un plan luat de pe internet, dar fără rezultate.
  - Propus: Poate ai încercat deja un plan de pe internet și n-a mers. De obicei, nu era făcut pentru nivelul și programul tău.
  - De ce: a doua propoziție era un fragment fără verb.

- [x] **C006** ✅ aplicat 2026-12-11 · `post 5 meta goal_items_1_text`
  - Acum: Experiență, feedback și susținere pe parcursul antrenamentelor.
  - Propus: Afli ce a mers după fiecare antrenament și ai cui să pui întrebări.
  - De ce: o listă de substantive generice; varianta propusă spune ce se întâmplă de fapt.

- [x] **C006b** 💬 ✅ aplicat 2026-12-11 · `post 5 meta hero_title` (H1)
  - Acum: Alergăm împreună. Progresăm fiecare în ritmul lui.
  - Propus: Alergi în ritmul tău. Cu un plan ajustat pentru tine.
  - De ce: G8. Exemplul de markup din `CLAUDE.md` (`<h1>Alergăm împreună.</h1>`) e doar ilustrativ; se poate schimba la C081.

- [x] **C007** 💬 ✅ aplicat 2026-12-11 · `post 5 meta goal_items_2_text` (Q1: fără ieșiri de grup)
  - Acum: Oameni cu care să împărtășești bucuria alergării și a progresului.
  - Propus: O comunitate de oameni care aleargă ca tine și se bucură când reușești.

- [x] **C008** ✅ aplicat 2026-12-11 · `post 5 meta paths_0_cta_label`
  - Acum: Vezi drumul tău
  - Propus: Vezi cum începi

- [x] **C009** ✅ aplicat 2026-12-11 · `post 5 meta paths_1_text`
  - Acum: Un obiectiv, un timp, o distanță sau o cursă. Planul ține cont de situția ta, nu invers.
  - Propus: Vrei să alergi mai repede, mai mult sau să termini o anumită cursă. Planul pornește de la ce poți acum.
  - De ce: greșeala „situția” și „nu invers” fără sens.

- [x] **C010** 💬 ✅ aplicat 2026-12-11 · `post 5 meta paths_2_text`
  - Acum: Ai un obiectiv și vrei sa fi sigur ca il atingi.
  - Propus: Ai o cursă în calendar și vrei să ajungi la start pregătit.
  - De ce: fără diacritice, „să fi” în loc de „să fii” și se suprapune cu drumul 2 („obiectiv”).

- [x] **C011** 💬 ✅ aplicat 2026-12-11 · `post 5 meta paths_2_cta_label`
  - Acum: Pregătește-te
  - Propus: Vezi cum te pregătești

- [x] **C012** ✅ aplicat 2026-12-11 · `post 5 meta coach_label`
  - Acum: Ghidul tău
  - Propus: Antrenoarea
  - De ce: „Ghidul tău” + „Cine te ghidează” spun același lucru de două ori.

- [x] **C013** ✅ aplicat 2026-12-11 · `post 5 meta coaches_0_line`
  - Acum: Oricine merită un ghid, nu doar sportivii de performantă
  - Propus: Oricine merită un antrenor, nu doar sportivii de performanță.
  - De ce: diacritică lipsă („performantă” = alt cuvânt) și „ghid” repetat de 3 ori în secțiune.

- [x] **C013b** 💬 ✅ aplicat 2026-12-11 · `post 5 meta coaches_0_bio` (G9)
  - Acum: Antrenez alergători de la primul kilometru până la curse de munte, cu un singur principiu: fiecare progresează în ritmul lui, nu în ritmul altcuiva.
  - Propus: Antrenez alergători de la primul kilometru până la maraton, trail sau ultra, cu un singur principiu: fiecare progresează în ritmul lui, nu în ritmul altcuiva.

- [x] **C014** 💬 ✅ aplicat 2026-12-11 · `post 5 meta coaches_0_credentials_0_text` / `_2_text`
  - Acum: peste 10 ani de coaching / peste 100 sportivi antrenați
  - Propus: Peste 10 ani de antrenamente / Peste 100 de sportivi antrenați
  - De ce: majusculă la fel ca la al doilea reper și „de” lipsă.

- [x] **C015** ✅ aplicat 2026-12-11 · `post 5 meta steps_1_text`
  - Acum: Alegem împreună direcția potrivită pentru tine, în funcție de nivelul și ambițiile tale.
  - Propus: Stabilim împreună ce vrei să obții și până când, după nivelul tău de acum.
  - De ce: „Alegem” apare în titlu și în text, iar „direcția potrivită” e vag.

- [-] **C016** · (respins: rămâne textul inițial) · `post 5 meta steps_3_text`
  - Acum: Urmărim evoluția ta, îți oferim feedback și adaptăm antrenamentele pe parcurs.
  - Propus: Ne uităm la ce ai alergat, îți spunem ce a mers și schimbăm antrenamentele când e nevoie.

- [x] **C017** 💬 ✅ aplicat 2026-12-11 · `post 5 meta stories_1_name` (Q2: Marius Vlasa)
  - Acum: Marius V.
  - Propus: Marius Vlasa

- [-] **C018** · (Q2b: lăsăm cum e) · `post 5 meta stories_2_quote` (Simona, scurtat față de original)
  - Acum: versiune scurtată (lipsesc frazele despre podium și „😊”).
  - Propus: *(după răspuns: textul integral, ca pe Comunitate, sau fragmentul păstrat cu „[…]” unde s-a tăiat)*

- [x] **C019** ✅ aplicat 2026-12-11 · `post 5 meta stories_title`
  - Acum: Alergători ca tine, cu rezultate ale lor
  - Propus: Au început ca tine
  - De ce: „cu rezultate ale lor” nu se spune așa în română.

- [-] **C020** · `post 5 meta community_title`
  - Acum: Ne unește pasiunea pentru alergare
  - Propus: Ai cu cine să vorbești despre alergare
  - De ce: clișeu; varianta propusă spune ce primește cititorul fără să promită alergare împreună (G8).

- [x] **C021** 💬 ✅ aplicat 2026-12-11 · `post 5 meta community_text` (Q1: fără ieșiri de grup)
  - Acum: În Academia de Alergare întâlnești oameni care împărtășesc aceeași pasiune. Ne susținem reciproc, schimbăm experiențe, alergăm împreună și ne bucurăm de reușitele fiecăruia.
  - Propus: În Academia de alergare faci parte dintr-o comunitate de alergători. Își împărtășesc experiențele, îți răspund la întrebări și se bucură împreună de reușite.
  - De ce: text generic, care s-ar potrivi oricărui club; „alergăm împreună” sugerează ieșiri de grup care nu există; marca e scrisă cu A mare (G4).

- [x] **C022** ✅ aplicat 2026-12-11 · `post 5 meta community_alt`
  - Acum: …din Academia de Alergare…
  - Propus: Grup de alergători din Academia de alergare zâmbind împreună, selfie de grup la munte

- [x] **C023** ✅ aplicat 2026-12-11 · `post 5 meta price_label`
  - Acum: Prețuri clare
  - Propus: Prețuri
  - De ce: G3, titlul începe la fel.

- [x] **C024** ✅ aplicat 2026-12-11 · `post 5 meta price_from`
  - Acum: *la plata în avans pe 12 luni
  - Propus: *la plata în avans pe 12 luni. Plătit lunar: 350 lei.
  - De ce: suma mare de 280 fără „de la” și fără prețul lunar lângă ea poate fi citită ca preț standard. Dacă nu încape în design, cel puțin „*la plata în avans pe 12 luni. Plătit lunar: 350 lei.”

- [x] **C025** ✅ aplicat 2026-12-11 · `post 5 meta faq_0_answer`
  - Acum: Nu. Planul pornește de la ce poți face azi, iar în Academie contează că vii, nu cât de repede alergi.
  - Propus: Nu. Planul pornește de la ce poți face azi.
  - De ce: „contează că vii” e greșit gramatical.

- [x] **C026** ✅ aplicat 2026-12-11 · `post 5 meta faq_3_answer`
  - Acum: …pe `<a href="planuri-de-antrenament.html">pagina de planuri</a>`.
  - Propus: Planurile pornesc de la 350 lei pe lună, plătite lunar, sau 280 lei pe lună la plata în avans pe 12 luni. Vezi ce include fiecare pe `<a href="/planuri-de-antrenament/">pagina de planuri</a>`.
  - De ce: linkul `.html` a rămas de la site-ul static.

- [x] **C027** ✅ aplicat 2026-12-11 · `post 5 meta final_lead`
  - Acum: Peste câteva luni te ridici dimineața știind exact ce ai de făcut azi. Începe cu o discuție: spui unde ești acum și unde vrei să ajungi, fără presiune.
  - Propus: Peste câteva luni știi dimineața ce ai de alergat în ziua aceea. Începe cu o discuție: spui unde ești acum și unde vrei să ajungi.
  - De ce: „te ridici dimineața știind exact ce ai de făcut azi” se repetă pe pagina Începători; „fără presiune” e G2.

- [-] **C028** · (Q6: rămâne ascunsă, nu se face nimic) · Secțiunea ascunsă „Ce primești + plan exemplu” (`section_offer_on = 0`)
  - Acum: ascunsă, cu text salvat. Exemplul de plan are greșeli de conținut: „nivel de început · 3 alergări”, dar are 4 zile cu alergare și 6 zile de activitate, plus „Luni — Alergare ușoară — 55 min” la săptămâna 3 de început (pagina Începători spune „2-3 ieșiri scurte”).
  - Propus: rămâne ascunsă. Dacă o publicăm, se refac rândurile `plan_rows_*` după Q6, iar „Sâmbătă — Alergare de grup” (`plan_rows_5_activity`) devine „Alergare ușoară” (Q1: fără ieșiri de grup).

- [x] **C029** 💬 ✅ aplicat 2026-12-11 · secțiunea ascunsă „Ce primești” (`post 5 meta offer_*`) — formulări neutre (G7), ca să fie gata dacă se publică vreodată
  - `offer_title` — Acum: Ce primești când te antrenezi cu Denisa → Propus: Ce primești în Academie
  - `offer_items_1_text` — Acum: îți încarci antrenamentele acolo, iar Denisa le analizează → Propus: îți încarci antrenamentele acolo și primești analiza lor
  - `offer_items_2_title` — Acum: Un răspuns de la Denisa → Propus: Analiza activităților
  - `offer_items_2_text` — Acum: analiza antrenamentelor tale, cu frecvența din planul ales → Propus: feedback, cu frecvența din planul ales

---

## Alergare pentru începători (post 8, `/alergare-pentru-incepatori/`)

- [x] **C030** 💬 ✅ aplicat 2026-12-11 · `post 8 meta meta_description`
  - Acum: Faci primul pas spre alergare, fără presiune și fără experiență anterioară. Programează o discuție gratuită cu Denisa.
  - Propus: Începi să alergi de la zero, cu un plan pe nivelul tău și cu cineva care îți răspunde la întrebări. Prima discuție e gratuită.

- [x] **C031** ✅ aplicat 2026-12-11 · `post 8 meta fears_title`
  - Acum: Fricile pe care le ai sunt normale
  - Propus: E normal să ai emoții la început
  - De ce: „Fricile pe care le ai” sună ca o traducere.

- [x] **C032** ✅ aplicat 2026-12-11 · `post 8 meta fears_4_quote`
  - Acum: „Sunt prea lent sau prea lentă ca să merit un antrenor.”
  - Propus: „Alerg prea încet ca să am nevoie de antrenor.”
  - De ce: nimeni nu spune „lent sau prea lentă” în aceeași frază; „să merit” e forțat.

- [x] **C033** ✅ aplicat 2026-12-11 · `post 8 meta fears_4_answer`
  - Acum: Oricine merită un ghid, nu doar cei care aleargă repede. Planul pornește de la ce poți face azi.
  - Propus: La început ritmul nu contează. Contează să ieși constant, iar asta e mai ușor când cineva urmărește ce faci.
  - De ce: G5, ambele fraze se repetă în altă parte (C013 și răspunsul la frica 1).

- [x] **C034** ✅ aplicat 2026-12-11 · `post 8 meta steps_0_text`
  - Acum: Gratuită. Spui de unde pornești, fără să te justifici pentru nimic.
  - Propus: E gratuită. Spui de unde pornești, fără să dai explicații.

- [x] **C035** ✅ aplicat 2026-12-11 · `post 8 meta change_title`
  - Acum: Ce se schimbă, nu doar cât alergi
  - Propus: Se schimbă mai mult decât kilometrii
  - De ce: titlul actual nu are sens gramatical.

- [x] **C036** ✅ aplicat 2026-12-11 · `post 8 meta change_label`
  - Acum: Ce se schimbă
  - Propus: După primele luni

- [x] **C037** 💬 ✅ aplicat 2026-12-11 · `post 8 meta change_text` (Q1: fără ieșiri de grup)
  - Acum: Nu e vorba doar despre kilometri. E despre să te ridici dimineața știind exact ce ai de făcut azi, despre un grup care te așteaptă sâmbăta, și despre momentul în care nu te mai gândești „sunt prea lent/ă” înainte să pornești.
  - Propus: Dimineața știi ce ai de alergat în ziua aceea. Când ai o întrebare, ai cui s-o pui. Și, la un moment dat, nu-ți mai spui „sunt prea încet” înainte să pornești.
  - De ce: „E despre să…” e un calc din engleză („it's about”); „grupul de sâmbătă” nu există.

- [x] **C038** ✅ șters: întrebarea despre echipament a fost scoasă (faq 6 → 5) 2026-12-11 · `post 8 meta faq_2_answer` — **PLACEHOLDER vizibil**
  - Acum: [recomandări concrete de echipament pentru începători — de confirmat cu Denisa]
  - Propus (schiță de confirmat): La început îți trebuie o pereche de pantofi de alergare în care te simți bine și haine în care te miști ușor. Un ceas cu GPS ajută, dar nu e obligatoriu: poți înregistra alergările și cu telefonul. La prima discuție îți spunem ce merită luat și ce nu.

- [x] **C039** ✅ aplicat 2026-12-11 · `post 8 meta faq_3_answer`
  - Acum: Spui asta în planul tău, nu doar în gând. Dacă un antrenament e prea greu, îl ajustăm, nu te lăsăm să renunți la tot.
  - Propus: Spune-ne. Dacă un antrenament e prea greu, îl ajustăm, ca să nu renunți la tot.
  - De ce: „Spui asta în planul tău, nu doar în gând” nu înseamnă nimic.

- [x] **C040** ✅ aplicat 2026-12-11 · `post 8 meta faq_4_answer`
  - Acum: Planul se construiește după ce ne spui programul tău real, nu invers.
  - Propus: Planul pornește de la programul tău: câte zile ai libere și cât timp ai în fiecare.

- [x] **C041** 💬 ✅ aplicat 2026-12-11 · `post 8 meta goals_2_item` (G7)
  - Acum: Un obiectiv ales împreună cu Denisa, după ce povestești unde ești acum
  - Propus: Un obiectiv ales împreună, după ce povestești unde ești acum

- [x] **C042** 💬 ✅ aplicat 2026-12-11 · `post 8 meta faq_5_question` (G7)
  - Acum: Trebuie să alerg deja o anumită distanță înainte să vorbesc cu Denisa?
  - Propus: Trebuie să alerg deja o anumită distanță înainte de prima discuție?

---

## Planuri de antrenament (post 7, `/planuri-de-antrenament/`)

- [x] **C050** ✅ aplicat 2026-12-11 · `post 7 meta hero_title`
  - Acum: Alege planul care se potrivește cu locul în care ești acum.
  - Propus: Alege planul care se potrivește.

- [x] **C051** ✅ aplicat 2026-12-11 · `post 7 meta hero_lead`
  - Acum: Trei niveluri de implicare, aceeași promisiune: un plan personalizat, urmărit și ajustat de Denisa, nu lăsat singur într-un folder.
  - Propus: Trei niveluri de implicare, aceeași promisiune: un plan personalizat și ajustat.
  - De ce: „nu lăsat singur într-un folder” e o imagine ciudată; G7.

- [x] **C052** ✅ aplicat 2026-12-11 · `post 7 meta pricing_note_1`
  - Acum: …Cardurile de mai jos arată doar diferențele, iar `<a href="#ce-include">lista completă</a>` e mai jos în pagină.
  - Propus: 

PRO, după Q4: comunicare regulată, oricând e nevoie, **nu** „zilnic”. Regula: nu mai apare „zilnic”, „în fiecare zi” sau „permanent” la PRO.

- [x] **C053a** 💬 ✅ aplicat 2026-12-11 · `post 7 meta pricing_note_2`
  - Acum: …La PRO, aproape zilnic, plus nutriție și un apel video în fiecare lună.
  - Propus: Pe scurt: la BASIC primești feedback o dată pe săptămână. La ADVANCED, de două ori pe săptămână, cu ajustări și un plan pentru ziua cursei. La PRO, feedback oricând e nevoie și o urmărire mai atentă, plus nutriție și un apel video în fiecare lună.

- [x] **C053e** 💬 ✅ aplicat 2026-12-11 · `post 7 meta plans_0_plan_features_0_feature_text` (BASIC, G7)
  - Acum: Analiza activităților la sfârșitul săptămânii, cu un răspuns de la Denisa
  - Propus: Analiza activităților la sfârșitul săptămânii, cu feedback

- [x] **C053f** 💬 ✅ aplicat 2026-12-11 · `post 7 meta plans_1_plan_features_0_feature_text` (ADVANCED, G7)
  - Acum: Analiza activităților de 2 ori pe săptămână, cu un răspuns de la Denisa
  - Propus: Analiza activităților de 2 ori pe săptămână, cu feedback

- [x] **C053b** 💬 ✅ aplicat 2026-12-11 · `post 7 meta plans_2_plan_for`
  - Acum: Vrei un răspuns aproape în fiecare zi, nutriție și hidratare, și un apel video lunar.
  - Propus: Vrei feedback des și o urmărire mai atentă, plus nutriție, hidratare și un apel video lunar.

- [x] **C053c** 💬 ✅ aplicat 2026-12-11 · `post 7 meta plans_2_plan_features_0_feature_text`
  - Acum: Analiza activităților permanent, cu un răspuns de la Denisa în fiecare zi
  - Propus: Analiza activităților și feedback ori de câte ori e nevoie

- [x] **C053d** 💬 ✅ aplicat 2026-12-11 · `post 7 meta faq_0_faq_answer`
  - Acum: …(săptămânal în BASIC, de 2 ori pe săptămână în ADVANCED, zilnic în PRO)…
  - Propus: Toate trei includ plan personalizat, monitorizare pe TrainingPeaks și grup de WhatsApp. Diferă cât de des îți analizăm activitățile (o dată pe săptămână la BASIC, de două ori pe săptămână la ADVANCED, oricând e nevoie la PRO) și cât de aproape te însoțim spre o competiție (antrenament de forță și consiliere de cursă de la ADVANCED în sus).

Luna gratuită, după Q5: se scoate de peste tot. Va fi o promoție separată.

- [x] **C054a** 💬 ✅ aplicat 2026-12-11 · `post 7 meta plans_0_plan_note`, `plans_1_plan_note`, `plans_2_plan_note`
  - Acum: la plata în avans pe 12 luni (−20%) · prima lună gratuită
  - Propus: la plata în avans pe 12 luni (−20%)

- [x] **C054b** 💬 ✅ aplicat 2026-12-11 · `post 7 meta pricing_6_label`
  - Acum: 6 luni în avans (−10%) · prima lună gratuită
  - Propus: 6 luni în avans (−10%)

- [x] **C054c** 💬 ✅ aplicat 2026-12-11 · `post 7 meta faq_1_faq_answer`
  - Acum: …Cu plata în avans pe 12 luni (−20%): 280, 360 și 480 lei pe lună. La plata pe 6 sau 12 luni, prima lună e gratuită.
  - Propus: Plătit lunar: BASIC 350 lei, ADVANCED 450 lei, PRO 600 lei pe lună. Cu plata în avans pe 6 luni (−10%): 315, 405 și 540 lei pe lună. Cu plata în avans pe 12 luni (−20%): 280, 360 și 480 lei pe lună.

- [x] **C054d** 💬 ✅ aplicat 2026-12-11 · `post 7 meta faq_2_faq_answer`
  - Acum: …În ambele cazuri, prima lună e gratuită.
  - Propus: Poți plăti lunar, fără plată în avans. Plata în avans pe 6 luni aduce o reducere de 10%, iar pe 12 luni de 20%, la toate planurile.

- [x] **C055** ✅ aplicat 2026-12-11 · `post 7 meta plans_0_plan_pref_note`, `plans_1_…`, `plans_2_…`
  - Acum: Notăm BASIC ca preferință. O putem schimba la discuție.
  - Propus: Nu e o comandă. Planul îl stabilim la discuție.
  - De ce: „Notăm … ca preferință” sună administrativ și se repetă de trei ori.

- [x] **C056** ✅ aplicat 2026-12-11 · `post 7 meta included_intro`
  - Acum: Toate planurile pornesc de la aceeași bază: o discuție în care stabilim obiectivul, un plan construit pentru tine, nu luat dintr-un șablon, și comunicare constantă prin grupul de WhatsApp. Diferența dintre BASIC, ADVANCED și PRO e cât de des analizăm activitatea ta și cât de aproape te însoțim spre o competiție.
  - Propus: Orice plan alegi, primești asta:
  - De ce: G5, repetă `pricing_note_1`, `pricing_note_2` și FAQ 1.

- [x] **C057** ✅ aplicat 2026-12-11 · `post 7 meta steps_3_step_text`
  - Acum: La intervalul inclus în planul tău, verificăm ce a mers și schimbăm ce nu s-a potrivit.
  - Propus: Săptămânal sau mai des, după planul ales, ne uităm ce a mers și schimbăm ce nu s-a potrivit.

- [x] **C058** 💬 ✅ aplicat 2026-12-11 · (Q6: se ascunde) · Secțiunea „Garanție” (`garantie_label`, `garantie_title`, `garantie_text`)
  - Acum: Fără riscuri / Fără riscuri în primul pas / Prima discuție nu te costă nimic și nu te obligă la niciun plan.
  - Propus: `toggle post 7 section_garantie_on 0`. Secțiunea spune a cincea oară pe pagină că discuția e gratuită (G2), iar „garanție” promite ceva ce nu există.

- [x] **C059** ✅ șters: placeholderul de la final a fost scos, restul răspunsului rămâne 2026-12-11 · `post 7 meta faq_3_faq_answer` — **PLACEHOLDER vizibil la final**
  - Acum: …`[ce se întâmplă cu lunile neînceput la plata în avans pe 6 sau 12 luni — de confirmat]`
  - Propus: se înlocuiește placeholderul cu răspunsul de la Q7.

- [x] **C060** 💬 ✅ aplicat 2026-12-11 · `post 7 meta faq_4_faq_answer`
  - Acum: Prin grupul de WhatsApp, disponibil pe toată durata colaborării, plus analizele periodice incluse în planul tău (telefon, video sau zilnic, în funcție de pachet).
  - Propus: Prin grupul de WhatsApp, cât timp lucrăm împreună. În plus, primești analizele incluse în planul tău (la PRO, oricând e nevoie), iar o dată la 3 luni (la PRO, lunar) vorbim la telefon sau pe video.
  - De ce: „telefon, video sau zilnic” amestecă canalul cu frecvența.

- [x] **C061** ✅ aplicat 2026-12-11 · `post 7 meta faq_7_faq_answer`
  - Acum: Programează o discuție gratuită. Stabilim împreună obiectivul și îți recomandăm planul potrivit, nu invers.
  - Propus: Programează o discuție gratuită. Stabilim împreună obiectivul și apoi îți spunem ce plan are sens.

- [x] **C062** ✅ șters: întrebarea despre trecerea între planuri a fost scoasă (faq 10 → 9) 2026-12-11 · `post 7 meta faq_8_faq_answer` — **PLACEHOLDER vizibil, răspuns întreg**
  - Acum: [trecerea de la un plan la altul pe parcurs — de confirmat]
  - Propus: se completează cu răspunsul de la Q7. Dacă răspunsul întârzie, ascundem întrebarea (scoatem rândul 9 din repeater).

---

## Trail și ultra (post 9, `/trail-si-ultra/`)

- [x] **C070** 💬 ✅ aplicat 2026-12-11 · `post 9 meta hero_title`
  - Acum: Ai o cursă de munte. Antrenamentul încă nu te duce spre ea.
  - Propus: Ai ales o cursă de trail. Acum îți trebuie un antrenament făcut pentru ea.
  - De ce: „nu te duce spre ea” sună forțat; nu orice trail e la munte (G9).

- [x] **C071** ✅ aplicat 2026-12-11 · `post 9 meta goals_title`
  - Acum: De unde pornești
  - Propus: Pentru ce te pregătești
  - De ce: punctele de sub titlu sunt obiective, nu puncte de plecare.

- [x] **C072** ✅ aplicat 2026-12-11 · `post 9 meta demands_intro`
  - Acum: Pe munte nu se schimbă doar dificultatea. Se schimbă efortul, tehnica și felul în care îți împarți cursa — iar antrenamentul trebuie să țină cont de toate cinci.
  - Propus: Pe munte nu se schimbă doar dificultatea. Se schimbă efortul, tehnica și felul în care îți împarți cursa. Pe toate le lucrăm în plan.
  - De ce: „toate cinci” numără ceva ce cititorul nu a văzut încă.

- [x] **C073** ✅ aplicat 2026-12-11 · `post 9 meta demands_3_text`
  - Acum: Pe munte, ritmul plat nu există; strategia contează la fel de mult ca forma fizică.
  - Propus: Pe munte nu poți ține același ritm de la start la sosire. Strategia contează la fel de mult ca forma fizică.
  - De ce: „ritmul plat” e un calc din engleză („flat pace”).

- [x] **C074** ✅ aplicat 2026-12-11 · `post 9 meta steps_1_text`
  - Acum: Urcare, coborâre, distanță și denivelare, nu doar kilometri plați.
  - Propus: Urcare, coborâre, distanță și diferență de nivel, nu doar kilometri pe teren plat.

- [x] **C075** ✅ aplicat 2026-12-11 · `post 9 meta steps_cta_note`
  - Acum: Vorbim despre cursa ta.
  - Propus: *(gol)* — repetă hero_trust.

- [x] **C075b** 💬 ✅ aplicat 2026-12-11 · `post 9 meta story_caption` (G9)
  - Acum: Alergător de munte, din comunitatea Academiei
  - Propus: Aleargă trail, din comunitatea Academiei
  - De ce: îl descrie după cursele pe care le face, nu ca „alergător de munte”.

- [x] **C076** ✅ șters: întrebarea despre durata pregătirii a fost scoasă (faq 6 → 5) 2026-12-11 · `post 9 meta faq_2_answer` — **PLACEHOLDER vizibil**
  - Acum: [durata tipică de pregătire, pe distanțe — de confirmat cu Denisa]
  - Propus: după Q3. Schiță de confirmat: „Depinde de unde pornești și de cursă. Ca reper: pentru un trail scurt (sub 25 km) cam [X] luni, pentru 40–60 km cam [Y] luni, pentru ultra cam [Z] luni. La prima discuție îți spunem ce e realist pentru tine.”

- [x] **C077** ✅ aplicat 2026-12-11 · `post 9 meta faq_3_answer`
  - Acum: Depinde de cât de des ai nevoie să vorbim despre antrenamentele tale și de cât de aproape ești de competiție. Discutăm asta gratuit, la prima discuție.
  - Propus: Depinde de cât de des vrei să vorbim despre antrenamente și de cât timp mai ai până la cursă. Stabilim asta la prima discuție.
  - De ce: „Discutăm … la prima discuție”.

- [x] **C078** ✅ aplicat 2026-12-11 · `post 9 meta final_title`
  - Acum: Programează o discuție despre obiectivul tău.
  - Propus: Spune-ne ce cursă ai în plan.
  - De ce: titlul repetă exact butonul de sub el.

- [x] **C079** 💬 ✅ aplicat 2026-12-11 · `post 9 meta faq_5_answer` (G7)
  - Acum: Da. Calendarul competițional se construiește și se actualizează împreună cu Denisa pe tot parcursul colaborării.
  - Propus: Da. Calendarul de curse îl construim și îl actualizăm împreună pe tot parcursul colaborării.

---

## Comunitate (post 10, `/comunitate/`)

Textele sunt naturale. Citatele nu se ating.

Pe pagină sunt **9** membri, nu 7. Ordinea din DB: 0 Vlasa, 1 Lore, 2 Adina, 3 Andrada, 4 Laurențiu, 5 Simona, 6 Vlad, 7 Paraschiva, 8 Bianca. Agentul verifică indexul cu `.scripts/wpn db query "SELECT meta_key, meta_value FROM wpa_postmeta WHERE post_id=10 AND meta_key LIKE 'members\_%\_name'"` înainte să scrie.

- [x] **C080** 💬 ✅ aplicat 2026-12-11 · `post 10 meta members_0_name` (Q2: Marius Vlasa)
  - Acum: Vlasa
  - Propus: Marius Vlasa
  - Notă: `members_0_slug` (`vlasa`) și `members_0_photo_slug` rămân. Sunt ancore și nume de fișier.

- [x] **C080b** 💬 ✅ aplicat 2026-12-11 · `post 10 meta members_0_alt`
  - Acum: Vlasa, alergător în Academia de alergare, în timpul unei alergări
  - Propus: Marius Vlasa, alergător în Academia de alergare, în timpul unei alergări

- [x] **C081** ✅ aplicat 2026-12-11 · Regula din `CLAUDE.md` („The seven community testimonials stay verbatim”)
  - Acum: pe site sunt nouă testimoniale (s-au adăugat Vlad și Paraschiva).
  - Propus: în `CLAUDE.md`, „seven” devine „nine” (sau „all”), ca regula să le acopere și pe cele noi.

---

## Despre Denisa (post 11, `/despre-denisa/`)

- [x] **C089** 💬 ✅ aplicat 2026-12-11 · `post 11 meta meta_description` + **[cod]** fallback identic în `inc/seo.php:54` (G9)
  - Acum: Antrenoarea Academiei de alergare: cine este Denisa și cum lucrează cu alergătorii, de la primii pași până la curse de munte.
  - Propus: Antrenoarea Academiei de alergare: cine este Denisa și cum lucrează cu alergătorii, de la primii pași până la maraton, trail sau ultra.

- [x] **C090** ✅ aplicat 2026-12-11 · `post 11 meta hero_lead`
  - Acum: Sunt campioană mondială la skyrunning și la alergare montană, 2022. Am antrenat peste 100 de alergători, de la primul kilometru. După o pauză lungă am reluat și eu de la alergări scurte.
  - Propus: În 2022 am devenit campioană mondială la skyrunning și la alergare montană. Am antrenat peste 100 de alergători, unii de la primul kilometru. Și eu a trebuit să o iau de la capăt după o pauză lungă.
  - De ce: „, 2022” lipit la final sună ca o fișă de CV.

- [x] **C091** ✅ aplicat 2026-12-11 · `post 11 meta origin_quote`
  - Acum: „La acea vârstă nu eu am fost cea care am ales alergarea, ci ea m-a ales pe mine.”
  - Propus: „La vârsta aceea nu eu am ales alergarea, ci ea m-a ales pe mine.”
  - Notă: dacă e citat verbatim dintr-un interviu, respinge (`[-]`).

- [x] **C092** ✅ aplicat 2026-12-11 · `post 11 meta results_list_3_text`
  - Acum: …32 km, aproximativ 2900 m, 3:59:34…
  - Propus: …32 km, aproximativ 2900 m diferență de nivel, 3:59:34…

- [-] **C093** · (Q8: toți actuali, rândul rămâne) · `post 11 meta results_list_5_text`
  - Acum: Sportivă Red Bull, Merrell, Compressport și Cébé.
  - Propus: după Q8 (sponsori actuali sau la timpul trecut: „A concurat pentru Red Bull, …”).

- [x] **C094** ✅ aplicat 2026-12-11 · `post 11 meta return_text_2`
  - Acum: …Știu din interior ce înseamnă să nu te simți pregătit și să începi oricum…
  - Propus: …Știu pe pielea mea ce înseamnă să nu te simți pregătit și să începi oricum…
  - De ce: „din interior” e un calc.

- [x] **C095** ✅ aplicat 2026-12-11 · `post 11 meta cta_lead`
  - Acum: …Restul construim împreună.
  - Propus: …Restul îl construim împreună.

---

## Contact (post 12, `/contact/`)

- [-] **C100** · `post 12 meta contact_hero_lead`
  - Acum: Alege planul de antrenament potrivit pentru tine și programează o primă discuție gratuită.
  - Propus: Spune-ne de unde pornești și ce vrei să obții. Te contactăm pentru o primă discuție, gratuită.
  - De ce: „Alege planul” contrazice formularul, unde planul e opțional și se alege la discuție.

- [x] **C101** ✅ aplicat 2026-12-11 · `post 12 meta contact_msg_required`
  - Acum: Acest câmp e necesar ca să te putem contacta.
  - Propus: Completează câmpul ca să te putem contacta.
  - Notă: același mesaj apare și la bifa de politică și la alegerea „De unde pornești”. E acceptabil.

- [x] **C102** ✅ aplicat 2026-12-11 · `post 12 meta contact_goal_help`
  - Acum: Spune pe scurt ce vrei să obții — chiar dacă nu ești sigur/ă încă de termen.
  - Propus: Spune pe scurt ce vrei să obții, chiar dacă nu știi încă până când.

- [x] **C103** ✅ aplicat 2026-12-11 · `post 12 meta contact_steps_0_text`
  - Acum: Mesajul tău a ajuns la Denisa.
  - Propus: Te contactăm curând.
  - De ce: textul nu se potrivește cu titlul („Îți scriem sau te sunăm”).

- [x] **C104** ✅ aplicat 2026-12-11 · **[cod]** `page-contact.php:132,137,138` — **eroare de afișare, confirmată**
  - Acum: în blocul „Sau scrie-ne direct”, emailul apare gol (`href="mailto:"`), iar Instagram și Facebook au `href=""`. Șablonul citește `academia_field('email'|'instagram'|'facebook')` de pe pagină, nu din Date generale.
  - Propus: `academia_global_field('email')`, `academia_global_field('instagram')`, `academia_global_field('facebook')`.

- [x] **C105** ✅ aplicat 2026-12-11 · **[cod]** `assets/js/conversion.js` → `RO.consent`
  - Acum: Pentru a trimite mesajul, trebuie să accepți prelucrarea datelor.
  - Propus: Bifează că ai citit si esti de acord cu politica de confidențialitate.
  - De ce: contrazice politica, unde bifa înseamnă „am citit”, nu acord (vezi `CHECKLIST-pagini-legale.md`). Pe /contact/ se vede `contact_msg_required`, dar textul rămâne fallback în alte formulare.

- [x] **C106** ✅ aplicat 2026-12-11 · `post 12 meta contact_consent_placeholder` (câmp orfan, nu se afișează)
  - Acum: [link către politica de confidențialitate — de confirmat]
  - Propus: `.scripts/wpn post meta delete 12 contact_consent_placeholder` și `_contact_consent_placeholder`. **[cod]** scoate câmpul din `inc/fields/contact.php:314-320`.

---

## Mulțumim (post 13, `/multumim/`)

- [x] **C110** ✅ aplicat 2026-12-11 · `post 13 meta hero_lead`
  - Acum: Am primit mesajul tău. Denisa îți răspunde.
  - Propus: Am primit mesajul tău și revenim cât mai curând.
  - De ce: „Denisa îți răspunde” sună ca o fișă incompletă. Decizia din 8 decembrie a fost să nu spunem cine răspunde și cât durează.

- [x] **C111** ✅ aplicat 2026-12-11 ca „Mulțumim — Academia de alergare” (modelul din C150) · `post 13 meta meta_title`
  - Acum: Mulțumim! — Denisa Dragomir
  - Propus: Mulțumim — Academia de alergare by Denisa Dragomir
  - Vezi și C150.

---

## 404 (Date generale → Pagina 404)

- [x] **C120** ✅ aplicat 2026-12-11 · **[cod]** `404.php` — **eroare de afișare, confirmată: toată pagina 404 e goală**
  - Acum: toate apelurile `academia_field('404_…')` și `academia_rows('404_links')` (liniile 24–43) nu primesc `$academia_404_opt`, deci citesc dintr-o postare care nu există. H1-ul afișat e gol.
  - Propus: se adaugă `$academia_404_opt` ca al doilea argument la fiecare apel. Textele din DB sunt bune și rămân așa.

---

## Jurnal și articole (șabloane)

- [x] **C130** ✅ aplicat 2026-12-11 · `option blogdescription` (folosit ca meta description pe /blog/)
  - Acum: Antrenament de alergare montană cu Denisa Dragomir
  - Propus: Articole despre alergare, antrenament și recuperare, scrise de Denisa Dragomir.
  - Notă: `blogdescription` e și sloganul site-ului. Verifică cu `grep -rn "bloginfo( 'description'\|get_bloginfo('description')" wp/wp-content/themes/academia` că nu mai apare în altă parte.

- [x] **C131** 💬 ✅ aplicat 2026-12-11 · **[cod]** `single.php:314` (caseta autorului)
  - Acum: Alergătoare montană, antrenor și fondatoarea Academiei de alergare.
  - Propus: Campioană mondială la skyrunning, antrenoare și fondatoarea Academiei de alergare.
  - De ce: „antrenor” → „antrenoare”; „alergătoare montană” o încadrează doar la munte (G9). Titlul e concret.

- [x] **C132** 💬 ✅ aplicat 2026-12-11 · **[cod]** `home.php:200` (lead Jurnal) (G9)
  - Acum: Alergare montană, recuperare și câteva povești personale, scrise pe măsură ce s-au întâmplat.
  - Propus: Alergare, antrenament, recuperare și câteva povești personale, scrise pe măsură ce s-au întâmplat.

---

## Header, subsol, setări globale

- [x] **C140** ✅ aplicat 2026-12-11 · **[cod]** `inc/helpers.php:443` (aria-label la logo)
  - Acum: Academia de alergare — by Denisa Dragomir, acasă
  - Propus: Academia de alergare by Denisa Dragomir — pagina principală

- [x] **C141** ✅ aplicat 2026-12-11 · `option academia_options_legal` (câmp mort; subsolul are copyrightul scris direct în șablon)
  - Acum: © 2026 Academia de alergare — by Denisa Dragomir. World Skyrunning and Mountain Running Champ.
  - Propus: **[cod]** scoate câmpul `legal` din `inc/fields.php` și șterge opțiunea. Textul în engleză nu trebuie să ajungă pe site.

- [x] **C142** ✅ aplicat 2026-12-11 · meniul WP „Subsol” (locația `footer`, 8 elemente) nu se afișează nicăieri. `footer.php` are linkurile scrise direct.
  - Propus: șterge meniul („Aspect → Meniuri”) ca să nu creadă cineva că îl editează degeaba. Alternativ **[cod]**: `footer.php` folosește meniul.

- [x] **C143** ✅ aplicat 2026-12-11 · **[cod]** `footer.php:41` — grupul de navigare „Programe” conține „Comunitate”
  - Propus: mută „Comunitate” în grupul „Academia”.

- [x] **C144** ✅ aplicat 2026-12-11 · `option academia_options_test` = `x` (rest de test)
  - Propus: `.scripts/wpn option delete academia_options_test`.

---

## SEO — titluri și descrieri

- [x] **C150** ✅ aplicat 2026-12-11 · Sufixul din titlu e diferit pe aproape fiecare pagină: „— Denisa Dragomir”, „— Academia de alergare by Denisa Dragomir”, „— pregătire cu Denisa Dragomir”, „– Academia de alergare — by Denisa Dragomir” (paginile legale și Jurnal, implicit WP).
  - Propus: model unic „{Titlu} — Academia de alergare”. Excepție: Acasă rămâne „Academia de alergare cu Denisa Dragomir”.
  - De aplicat pe: `post 9 meta meta_title` → „Trail și ultra — Academia de alergare”; `post 8` → „Alergare pentru începători — Academia de alergare”; `post 7` → „Planuri de antrenament — Academia de alergare”; `post 11` → „Despre Denisa Dragomir — Academia de alergare”; `post 12` → „Programează o discuție — Academia de alergare”; `post 13` → „Mulțumim — Academia de alergare”; `post 10` rămâne „Comunitatea Academiei de alergare”. **[cod]** `inc/seo.php`: separatorul implicit „ – ” devine „ — ” și numele site-ului devine „Academia de alergare” pentru paginile legale și Jurnal.

---

## Pagini legale și banner cookie

Fondul juridic e în `.docs/CHECKLIST-pagini-legale.md`. Aici sunt doar textele care nu se potrivesc cu el.

- [-] **C160** · `post 23107 excerpt` (meta description la Termeni)
  - Acum: Prețurile planurilor, cum se încheie contractul, cele 14 zile de retragere și formularul de retragere.
  - Propus: Cine oferă planurile Academiei de alergare, ce face site-ul, cum stabilim prețul și dreptul de retragere în 14 zile.
  - De ce: pagina nu are formular de retragere și nici prețuri.

- [-] **C161** · (Q9: tabelul rămâne) · `template page-politica-de-confidentialitate.php:21-27` (tabelul de cookie-uri cu `_ga`, `_gid`, `_gcl_au`, `IDE`, `_fbp` și durate). Notă 2026-12-14: șablonul a fost scos; tabelul e acum în pagina din editor (ID 3)
  - Acum: tabelul are numele și duratele cookie-urilor Google și Meta. `CHECKLIST-pagini-legale.md` (punct bifat) spune: „Fără listă de nume de cookie-uri, fără ID de container, fără durate pentru cookie-urile Google sau Meta.”
  - Propus: tabelul rămâne în politică. În `.docs/CHECKLIST-pagini-legale.md`, din bulletul „Analiză: doar cu acord…” se scoate fraza „Fără listă de nume de cookie-uri, fără ID de container, fără durate pentru cookie-urile Google sau Meta.” și se adaugă: „Tabelul cu cookie-urile (nume, furnizor, scop, durată) rămâne în politică; se actualizează când se schimbă tagurile din GTM.”

- [x] **C162** ✅ aplicat 2026-12-11 · `pressidium` → `languages.ro.settings_modal.blocks[5].description`
  - Acum: Detaliile sunt în `<a href="https://wp.denisadragomir.ro/politica-de-cookie-uri/">politica de cookie-uri</a>`.
  - Propus: Detaliile sunt în `<a href="/politica-de-confidentialitate/#cookie-uri">politica de confidențialitate</a>`.
  - De ce: adresa veche face redirect 301, iar URL-ul absolut e cel local (`wp.`), deci se strică la lansare.

---

## Întrebări deschise

Răspunsurile se scriu aici. Agentul completează apoi punctele `❓` cu ele.

- **Q1 — Ieșiri de grup.** Afectează C007, C021, C037 și C028.
  - Răspuns: Nu există. Se șterg toate referirile la ieșiri de grup. ✔ aplicat în propuneri.
- **Q2 — „Marius V.” vs „Vlasa”.** (C017, C080)
  - Răspuns: „Marius Vlasa” peste tot. ✔ aplicat în propuneri.
- **Q2b — Citatul Simonei de pe Acasă e scurtat.** (C018)
  - Răspuns: Rămâne cum e. ✔
- **Q3 — Răspunsuri de la Denisa:** echipamentul pentru începători (C038) și durata de pregătire pentru trail, pe distanțe (C076).
  - Răspuns: Se șterg ambele întrebări. ✔ aplicat.
- **Q4 — Frecvența la PRO.** (C053a–d, C060)
  - Răspuns: Oricând e nevoie, nu zilnic. Trebuie să transmită comunicare regulată. ✔ aplicat în propuneri.
- **Q5 — „Prima lună gratuită”.** (C054a–d)
  - Răspuns: Se scoate de peste tot. Va fi o promoție separată. ✔ aplicat în propuneri.
- **Q6 — Secțiuni de umplutură:** „Garanție” pe Planuri (C058) și „Ce primești + plan exemplu” pe Acasă (C028).
  - Răspuns: „Garanție” se ascunde; „Ce primești” rămâne ascunsă. ✔
- **Q7 — Reguli comerciale:** lunile neîncepute la plata în avans (C059) și trecerea de la un plan la altul (C062).
  - Răspuns: Se șterg (placeholderul din C059, întrebarea întreagă din C062). ✔ aplicat.
- **Q8 — Sponsori.** (C093)
  - Răspuns: Toți sunt actuali; rândul rămâne. ✔
- **Q9 — Tabelul de cookie-uri din politica de confidențialitate.** (C161)
  - Răspuns: Tabelul rămâne; se actualizează checklistul legal. ✔
