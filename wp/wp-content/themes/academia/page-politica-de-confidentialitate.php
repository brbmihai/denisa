<?php
/**
 * Politica de confidențialitate.
 *
 * Pagină legală, fără echivalent în static. Textul stă în șablon, nu în
 * editorul de blocuri: un paragraf scris acolo nu apare pe site.
 * Tabelul de cookie-uri trebuie să rămână identic cu cel din Pressidium.
 *
 * @package academia
 */

$email      = academia_global_field( 'email' );
$email      = is_string( $email ) && '' !== $email ? $email : 'contact@denisadragomir.ro';
$phone      = academia_phone_display();
$phone_href = academia_phone_tel_href();

$terms   = academia_page_url( 'termeni-si-conditii' );
$contact = academia_page_url( 'contact' );

$cookies = array(
	array( 'pressidium_cookie_consent', 'Acest site', 'Ține minte ce categorii de cookie-uri ai acceptat (necesar)', '182 de zile' ),
	array( '_ga', 'Google', 'Distinge vizitatorii în Google Analytics (analiză)', '2 ani' ),
	array( '_ga_*', 'Google', 'Ține minte sesiunea în Google Analytics (analiză)', '2 ani' ),
	array( '_gid', 'Google', 'Distinge vizitatorii timp de o zi (analiză)', '24 de ore' ),
	array( '_gcl_au', 'Google', 'Măsoară conversiile din reclamele Google (marketing)', '90 de zile' ),
	array( 'IDE', 'Google', 'Măsoară și afișează reclame Google (marketing)', '1 an' ),
	array( '_fbp', 'Meta', 'Recunoaște browserul pentru reclamele Facebook și Instagram (marketing)', '90 de zile' ),
);

get_header();
?>

<section class="section bg-paper" aria-labelledby="page-title">
  <div class="container container--narrow">
    <div class="section__head">
      <h1 id="page-title">Politica de confidențialitate</h1>
    </div>
    <div class="article-body">
      <p>Ultima actualizare: 11 decembrie 2026.</p>
      <p>Această politică explică ce date colectăm când vizitezi site-ul, când accepți cookie-uri și când ne trimiți o <strong>cerere prin formular</strong>. Pe site nu închei un contract și nu plătești nimic. Despre cookie-uri afli <a href="#cookie-uri">mai jos</a>. Regulile serviciului sunt în pagina <a href="<?php echo esc_url( $terms ); ?>">Termeni și condiții</a>.</p>

      <h2 id="operator">Cine răspunde de date</h2>
      <p>Operatorul datelor tale personale este PRIMII PASI SPRE ALERGARE SRL, firma prin care Denisa Dragomir oferă planurile Academiei de alergare. CUI 50341713, înregistrată la Registrul Comerțului cu nr. J03/1482/2024, cu sediul în Str. Olteni nr. 168B, Smeura, județul Argeș, România.</p>
      <p>Ne poți scrie la <a href="<?php echo esc_url( 'mailto:' . $email ); ?>"><?php echo esc_html( $email ); ?></a>, ne poți suna la <a href="<?php echo esc_url( 'tel:' . $phone_href ); ?>"><?php echo esc_html( $phone ); ?></a> sau ne poți contacta prin <a href="<?php echo esc_url( $contact ); ?>">formularul de contact</a>. Pentru întrebări sau cereri despre datele tale, scrie-ne pe email.</p>

      <h2 id="formular">Cererea de contact</h2>
      <p>Ca să îți putem răspunde, formularul îți cere:</p>
      <ul>
        <li>numele;</li>
        <li>adresa de email;</li>
        <li>numărul de telefon;</li>
        <li>de unde pornești: început, obiectiv personal sau trail;</li>
        <li>varianta de plan care te interesează, dacă ai ales una;</li>
        <li>câteva rânduri despre obiectivul tău.</li>
      </ul>
      <p>Când trimiți formularul, ne ceri să te contactăm despre un plan. Nu plasezi o comandă. Mesajul pleacă doar dacă ai completat câmpurile obligatorii. Bifând căsuța, confirmi că ai citit această politică.</p>
      <p>Păstrăm mesajul tău și confirmarea că ai citit politica. O copie a mesajului ajunge la <?php echo esc_html( $email ); ?>. Nu păstrăm adresa IP de la formular. Te rugăm să nu scrii informații medicale în mesaj.</p>
      <p>Folosim aceste date ca să răspundem cererii tale înainte de un eventual contract (temei legal: art. 6 alin. (1) lit. b) din GDPR).</p>

      <h2 id="durata">Cât timp păstrăm datele</h2>
      <p>Păstrăm cererile de contact 12 luni de la ultimul mesaj, apoi le ștergem. Regula e aceeași și dacă începem să lucrăm împreună.</p>

      <h2 id="destinatari">Cine mai are acces la date</h2>
      <p>Când trimiți formularul, datele trec prin:</p>
      <ul>
        <li><strong>NAMEBOX S.R.L.</strong>, firma care găzduiește site-ul și trimite emailul de notificare, în România;</li>
        <li><strong>Cloudflare Turnstile</strong>, care oprește mesajele trimise automat. Îl folosim în baza interesului nostru legitim de a proteja formularul de spam. Te poți opune scriindu-ne la <?php echo esc_html( $email ); ?>.</li>
      </ul>
      <p><strong>Google</strong> și <strong>Meta</strong> primesc date despre vizită doar dacă accepți cookie-urile de analiză sau de marketing (vezi <a href="#cookie-uri">Cookie-uri</a>). Nu vindem și nu închiriem datele de contact.</p>

      <h2 id="cookie-uri">Cookie-uri</h2>
      <p>Cookie-urile sunt fișiere mici pe care site-ul le salvează în browserul tău. Folosim trei categorii:</p>
      <ul>
        <li><strong>Necesare.</strong> Țin minte alegerea ta despre cookie-uri. Fără ele, site-ul nu poate funcționa corect, așa că nu pot fi oprite.</li>
        <li><strong>Analiză.</strong> Ne arată, prin Google Analytics, ce pagini sunt citite.</li>
        <li><strong>Marketing.</strong> Măsoară dacă reclamele Google și Meta (Facebook, Instagram) aduc vizitatori.</li>
      </ul>
      <p>Cookie-urile de analiză și marketing sunt oprite până când le accepți. Le pornești cu butonul „Acceptă tot” sau le alegi una câte una din „Setări cookie”. Butonul „Doar necesare” le lasă oprite. Îți poți schimba oricând alegerea din „Setări cookie”, în subsolul paginii. Dacă îți retragi acordul, datele colectate până atunci rămân valabile.</p>
      <table>
        <thead>
          <tr>
            <th scope="col">Cookie</th>
            <th scope="col">Furnizor</th>
            <th scope="col">La ce folosește</th>
            <th scope="col">Durată</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ( $cookies as $cookie ) : ?>
          <tr>
            <td><?php echo esc_html( $cookie[0] ); ?></td>
            <td><?php echo esc_html( $cookie[1] ); ?></td>
            <td><?php echo esc_html( $cookie[2] ); ?></td>
            <td><?php echo esc_html( $cookie[3] ); ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>

      <h2 id="transfer">Transferul datelor în afara UE</h2>
      <p><strong>Google LLC</strong>, <strong>Meta Platforms, Inc.</strong> și <strong>Cloudflare, Inc.</strong> pot prelucra date în Statele Unite. Transferul se face în baza deciziei Comisiei Europene privind Cadrul de confidențialitate a datelor UE–SUA. Lista firmelor certificate este publică pe <a href="https://www.dataprivacyframework.gov/list" rel="noopener">dataprivacyframework.gov</a>. Namebox prelucrează datele în România.</p>

      <h2 id="drepturi">Drepturile tale</h2>
      <p>Ne poți cere să vezi, să corectezi, să ștergem sau să limităm folosirea datelor tale, ori să ți le trimitem într-un format pe care îl poți muta în altă parte. Scrie-ne la <?php echo esc_html( $email ); ?>. Îți răspundem în cel mult o lună.</p>
      <p>Te poți opune oricând folosirii datelor în baza interesului nostru legitim, din motive legate de situația ta, printr-un email la aceeași adresă. Acordul pentru cookie-uri îl retragi direct din „Setări cookie”.</p>
      <p>Dacă crezi că nu îți respectăm drepturile, poți depune o plângere la Autoritatea Națională de Supraveghere a Prelucrării Datelor cu Caracter Personal, pe <a href="https://www.dataprotection.ro/" rel="noopener">dataprotection.ro</a>.</p>
    </div>
  </div>
</section>

<?php
get_footer();
