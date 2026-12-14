<?php
/**
 * Termeni și condiții.
 *
 * Site-ul nu încheie contracte și nu încasează plăți - doar prezintă planurile
 * și formularul de cerere. Înscrierea și plata au loc în afara site-ului.
 *
 * @package academia
 */

$email      = academia_global_field( 'email' );
$email      = is_string( $email ) && '' !== $email ? $email : 'contact@denisadragomir.ro';
$phone      = academia_phone_display();
$phone_href = academia_phone_tel_href();

$privacy = academia_page_url( 'politica-de-confidentialitate' );
$planuri = academia_page_url( 'planuri-de-antrenament' );
$contact = academia_page_url( 'contact' );

get_header();
?>

<section class="section bg-paper" aria-labelledby="page-title">
  <div class="container container--narrow">
    <div class="section__head">
      <h1 id="page-title">Termeni și condiții</h1>
    </div>
    <div class="article-body">
      <p>Ultima actualizare: 11 decembrie 2026.</p>
      <p>Pe acest site afli ce planuri oferă Academia de alergare și ne poți trimite o <strong>cerere de contact</strong>. Aici nu închei un contract și nu plătești nimic. Cum folosim datele din formular afli în <a href="<?php echo esc_url( $privacy ); ?>">politica de confidențialitate</a>.</p>

      <h2 id="comerciant">Cine oferă serviciul</h2>
      <p>Academia de alergare este marca sub care Denisa Dragomir oferă planuri de alergare. Firma care oferă serviciul este PRIMII PASI SPRE ALERGARE SRL, CUI 50341713, înregistrată la Registrul Comerțului cu nr. J03/1482/2024, cu sediul în Str. Olteni nr. 168B, Smeura, județul Argeș, România.</p>
      <p>Ne poți scrie la <a href="<?php echo esc_url( 'mailto:' . $email ); ?>"><?php echo esc_html( $email ); ?></a> sau ne poți suna la <a href="<?php echo esc_url( 'tel:' . $phone_href ); ?>"><?php echo esc_html( $phone ); ?></a>.</p>

      <h2 id="site">Ce face acest site</h2>
      <p>Pe site citești despre planuri și ne trimiți o cerere prin <a href="<?php echo esc_url( $contact ); ?>">formularul de contact</a>. Cererea este o invitație la discuție. Nu este o comandă și nu te obligă să cumperi un plan.</p>

      <h2 id="serviciu">Ce este un plan de alergare</h2>
      <p>Oferim mai multe variante de plan, cu prețuri și beneficii diferite. Variantele actuale sunt pe <a href="<?php echo esc_url( $planuri ); ?>">pagina planurilor de antrenament</a>.</p>
      <p>Planul este un program de antrenament. Nu este consult medical, diagnostic sau tratament. Dacă ai o problemă de sănătate, discută cu medicul înainte să începi.</p>

      <h2 id="preturi">Prețuri și plată</h2>
      <p>Prețurile, beneficiile și ofertele actuale sunt pe <a href="<?php echo esc_url( $planuri ); ?>">pagina planurilor de antrenament</a>.</p>
      <p>După ce primim cererea, vorbim direct: la telefon, prin mesaje sau online. <strong>Înainte de prima plată</strong> îți spunem clar prețul total, cât durează colaborarea și cum plătești.</p>
      <p>Plătești în afara site-ului, de regulă prin transfer bancar, după ce ești de acord cu planul și cu suma. Pentru sportivii sub 18 ani este nevoie de acordul unui părinte sau al tutorelui legal. Prețurile afișate pe site se pot schimba. La înscriere contează prețul stabilit împreună.</p>

      <h2 id="retragere">Dreptul de retragere</h2>
      <p>Pentru că planul se stabilește la distanță (la telefon, prin mesaje sau online), ai la dispoziție 14 zile de la înțelegerea noastră ca să renunți, fără să ne spui motivul, conform OUG nr. 34/2014. Ne anunți printr-un email la <?php echo esc_html( $email ); ?>.</p>
      <p>Dacă ne ceri să începem planul în aceste 14 zile și apoi renunți, plătești doar partea pe care am făcut-o deja. Dacă planul a fost livrat integral în acest timp, la cererea ta, nu te mai poți retrage.</p>

      <h2 id="continut">Conținutul site-ului</h2>
      <p>Textele, fotografiile și materialele de pe site și din planuri aparțin Academiei de alergare sau sunt folosite cu acordul autorilor. Le poți citi și distribui cu link către sursă. Nu le poți copia, vinde sau publica în altă parte fără acordul nostru scris.</p>

      <h2 id="raspundere">Răspundere</h2>
      <p>Articolele de pe site sunt informații generale despre alergare, nu un plan personal. Ne străduim să fie corecte și la zi, dar nu răspundem pentru felul în care le aplici fără un plan făcut pentru tine. Linkurile către alte site-uri sunt doar informative. Nu răspundem pentru conținutul acelor site-uri.</p>

      <h2 id="modificari">Modificarea termenilor</h2>
      <p>Putem actualiza acești termeni. Data ultimei actualizări este scrisă la începutul paginii. Pentru o colaborare deja începută rămân valabile condițiile stabilite la înscriere.</p>

      <h2 id="sesizari">Sesizări</h2>
      <p>Dacă ești nemulțumit, scrie-ne la <?php echo esc_html( $email ); ?> și îți răspundem cât de repede putem. Poți face o sesizare și la Autoritatea Națională pentru Protecția Consumatorilor, pe <a href="https://anpc.ro/" rel="noopener">anpc.ro</a>.</p>
      <p>Acești termeni se supun legii române.</p>
    </div>
  </div>
</section>

<?php
get_footer();
