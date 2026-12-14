<?php
/**
 * Câmpurile editabile ale paginii „Alergare pentru începători".
 *
 * Fiecare tab corespunde unei secțiuni din pagină
 * (page-alergare-pentru-incepatori.php), în ordinea în care apar.
 *
 * Cele 4 fotografii de conținut (hero, lângă obiective, lângă „ce se schimbă",
 * portretul din poveste) sunt editabile prin câmpuri `image`, cu fallback pe
 * asset-ul de temă fix când rămân goale (vezi inc/helpers.php, academia_picture()
 * și convenția `override`). Fiecare are și un câmp de text alternativ.
 *
 * Tariful vechi BEGINNERS (250 lei) rămâne în afara site-ului. Nu adăuga un
 * câmp de preț: tariful de pornire, 350 lei/lună cu plata lunară, stă în
 * răspunsul FAQ și leagă pagina de planuri.
 *
 * @package academia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Grupul de câmpuri al paginii „Alergare pentru începători".
 */
function academia_register_incepatori_fields() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	acf_add_local_field_group( array(
		'key'        => 'group_academia_incepatori',
		'title'      => __( 'Pagina: Alergare pentru începători', 'academia' ),
		'location'   => academia_field_page_location( 'alergare-pentru-incepatori' ),
		'menu_order' => 0,
		'position'   => 'normal',
		'style'      => 'default',
		'fields'     => array(
			...academia_field_section( 'incepatori', 'hero', __( 'HERO', 'academia' ) ),
			academia_field_text( 'incepatori', 'hero_eyebrow', __( 'Eticheta de deasupra titlului', 'academia' ), __( 'Apare în portocaliu, scris de mână, peste titlul principal din hero.', 'academia' ) ),
			academia_field_text( 'incepatori', 'hero_title', __( 'Titlu principal (H1)', 'academia' ), __( 'Titlul H1 al paginii, pe imaginea din hero. Trebuie să încapă pe 2-3 rânduri pe mobil.', 'academia' ) ),
			academia_field_textarea( 'incepatori', 'hero_lead', __( 'Intro sub titlu', 'academia' ), 3, __( 'Paragraful de sub H1, în hero. 1-2 fraze scurte.', 'academia' ), array( 'new_lines' => '' ) ),
			academia_field_text( 'incepatori', 'hero_cta_label', __( 'Text buton principal (hero)', 'academia' ), __( 'Textul de pe butonul din hero. Duce automat la pagina de contact cu drumul „începător" presetat.', 'academia' ) ),
			academia_field_text( 'incepatori', 'hero_trust', __( 'Mesaj de încredere sub buton', 'academia' ), __( 'Rândul mic de sub butonul din hero, care liniștește că discuția e gratuită.', 'academia' ) ),
			academia_field_text( 'incepatori', 'hero_alt', __( 'Fotografie de fundal - text alternativ', 'academia' ), __( 'Descrie fotografia de fundal din hero, pentru cititoarele de ecran. Rescrie-o când schimbi fotografia - descrierea veche nu mai e corectă.', 'academia' ) ),
			academia_field_image( 'incepatori', 'hero_photo', __( 'Fotografie de fundal - înlocuire', 'academia' ), __( 'Opțional. Dacă încarci o fotografie, ea înlocuiește fotografia implicită de temă din fundalul hero-ului. Las-o goală ca să rămână fotografia aprobată. Orizontală, de cel puțin 1600px lățime, altfel se va decupa.', 'academia' ) ),
			...academia_field_section( 'incepatori', 'fears', __( 'FRICILE TALE SUNT NORMALE', 'academia' ) ),
			academia_field_text( 'incepatori', 'fears_label', __( 'Etichetă secțiune', 'academia' ), __( 'Eticheta mică de deasupra titlului secțiunii cu fricile.', 'academia' ) ),
			academia_field_text( 'incepatori', 'fears_title', __( 'Titlu secțiune (H2)', 'academia' ), __( 'Titlul secțiunii cu fricile.', 'academia' ) ),
			array(
				'key'          => 'field_academia_incepatori_fears',
				'label'        => __( 'Frici și răspunsuri', 'academia' ),
				'name'         => 'fears',
				'type'         => 'repeater',
				'instructions' => __( 'Exact 5 rânduri: o frică (citat, între ghilimele românești „ ") și răspunsul lui Denisa la ea. Nu adăuga și nu șterge rânduri - layoutul e construit pentru 5.', 'academia' ),
				'min'          => 5,
				'max'          => 5,
				'layout'       => 'block',
				'button_label' => __( 'Adaugă frică', 'academia' ),
				'sub_fields'   => array(
					academia_field_text( 'incepatori_fear', 'quote', __( 'Frica (citat)', 'academia' ), __( 'Scrisă la persoana I, între ghilimele românești „ ”.', 'academia' ) ),
					academia_field_textarea( 'incepatori_fear', 'answer', __( 'Răspunsul lui Denisa', 'academia' ), 2, __( '1-2 fraze care liniștesc fără să minimizeze frica.', 'academia' ), array( 'new_lines' => '' ) ),
				),
			),
			...academia_field_section( 'incepatori', 'goals', __( 'OBIECTIVE POSIBILE', 'academia' ) ),
			academia_field_text( 'incepatori', 'goals_label', __( 'Etichetă secțiune', 'academia' ), __( 'Eticheta mică de deasupra titlului secțiunii cu obiectivele.', 'academia' ) ),
			academia_field_text( 'incepatori', 'goals_title', __( 'Titlu secțiune (H2)', 'academia' ), __( 'Titlul secțiunii cu obiectivele posibile.', 'academia' ) ),
			array(
				'key'          => 'field_academia_incepatori_goals',
				'label'        => __( 'Lista de obiective', 'academia' ),
				'name'         => 'goals',
				'type'         => 'repeater',
				'instructions' => __( 'Exact 3 rânduri - lista cu obiective posibile pentru un începător. Nu adăuga și nu șterge rânduri.', 'academia' ),
				'min'          => 3,
				'max'          => 3,
				'layout'       => 'table',
				'button_label' => __( 'Adaugă obiectiv', 'academia' ),
				'sub_fields'   => array(
					academia_field_text( 'incepatori_goal', 'item', __( 'Obiectiv', 'academia' ), __( 'Un obiectiv concret, fără cifre inventate.', 'academia' ) ),
				),
			),
			academia_field_text( 'incepatori', 'goals_alt', __( 'Fotografie - text alternativ', 'academia' ), __( 'Descrie fotografia de lângă lista de obiective, pentru cititoarele de ecran. Rescrie-o când schimbi fotografia - descrierea veche nu mai e corectă.', 'academia' ) ),
			academia_field_image( 'incepatori', 'goals_photo', __( 'Fotografie - înlocuire', 'academia' ), __( 'Opțional. Dacă încarci o fotografie, ea înlocuiește fotografia implicită de temă de lângă lista de obiective. Las-o goală ca să rămână fotografia aprobată. Portret, apropiat de proporția 4:5, altfel se va decupa.', 'academia' ) ),
			...academia_field_section( 'incepatori', 'steps', __( 'PRIMII PAȘI', 'academia' ) ),
			academia_field_text( 'incepatori', 'steps_label', __( 'Etichetă secțiune', 'academia' ), __( 'Eticheta mică de deasupra titlului secțiunii cu pașii.', 'academia' ) ),
			academia_field_text( 'incepatori', 'steps_title', __( 'Titlu secțiune (H2)', 'academia' ), __( 'Titlul secțiunii cu primii pași.', 'academia' ) ),
			array(
				'key'          => 'field_academia_incepatori_steps',
				'label'        => __( 'Pașii', 'academia' ),
				'name'         => 'steps',
				'type'         => 'repeater',
				'instructions' => __( 'Exact 4 pași, numerotați automat de șablon (1, 2, 3, 4). Nu adăuga și nu șterge rânduri.', 'academia' ),
				'min'          => 4,
				'max'          => 4,
				'layout'       => 'block',
				'button_label' => __( 'Adaugă pas', 'academia' ),
				'sub_fields'   => array(
					academia_field_text( 'incepatori_step', 'title', __( 'Titlul pasului', 'academia' ), __( 'Scurt, 2-4 cuvinte.', 'academia' ) ),
					academia_field_textarea( 'incepatori_step', 'text', __( 'Descrierea pasului', 'academia' ), 2, __( 'O frază, fără durate sau detalii de logistică a discuției inițiale (interzis, decizie client 2026-12-08).', 'academia' ), array( 'new_lines' => '' ) ),
				),
			),
			academia_field_text( 'incepatori', 'steps_cta_label', __( 'Text buton (sub pași)', 'academia' ), __( 'Textul butonului de sub lista de pași. Duce automat la pagina de contact cu drumul „începător" presetat.', 'academia' ) ),
			...academia_field_section( 'incepatori', 'change', __( 'CE SE SCHIMBĂ', 'academia' ) ),
			academia_field_text( 'incepatori', 'change_label', __( 'Etichetă secțiune', 'academia' ), __( 'Eticheta mică de deasupra titlului secțiunii.', 'academia' ) ),
			academia_field_text( 'incepatori', 'change_title', __( 'Titlu secțiune (H2)', 'academia' ), __( 'Titlul secțiunii „ce se schimbă".', 'academia' ) ),
			academia_field_textarea( 'incepatori', 'change_text', __( 'Text', 'academia' ), 4, __( 'Paragraful care descrie schimbarea, dincolo de kilometri. Poate conține ghilimele românești „ ”.', 'academia' ), array( 'new_lines' => '' ) ),
			academia_field_text( 'incepatori', 'change_alt', __( 'Fotografie - text alternativ', 'academia' ), __( 'Descrie fotografia de lângă acest text, pentru cititoarele de ecran. Rescrie-o când schimbi fotografia - descrierea veche nu mai e corectă.', 'academia' ) ),
			academia_field_image( 'incepatori', 'change_photo', __( 'Fotografie - înlocuire', 'academia' ), __( 'Opțional. Dacă încarci o fotografie, ea înlocuiește fotografia implicită de temă din această secțiune. Las-o goală ca să rămână fotografia aprobată. Portret, apropiat de proporția 4:5, altfel se va decupa.', 'academia' ) ),
			...academia_field_section( 'incepatori', 'story', __( 'O POVESTE REALĂ', 'academia' ) ),
			academia_field_text( 'incepatori', 'story_label', __( 'Etichetă secțiune', 'academia' ), __( 'Eticheta mică de deasupra titlului secțiunii cu povestea.', 'academia' ) ),
			academia_field_text( 'incepatori', 'story_title', __( 'Titlu secțiune (H2)', 'academia' ), __( 'Titlul secțiunii cu povestea reală - numele membrului și rezumatul ei.', 'academia' ) ),
			academia_field_textarea( 'incepatori', 'story_p1', __( 'Citat - paragraful 1', 'academia' ), 3, __( 'VERBATIM - cuvintele exacte ale membrului. Nu corecta greșeli, nu restaura diacritice, nu scurta, nu scoate emoji.', 'academia' ), array( 'new_lines' => '' ) ),
			academia_field_textarea( 'incepatori', 'story_p2', __( 'Citat - paragraful 2', 'academia' ), 3, __( 'VERBATIM - cuvintele exacte ale membrului. Nu corecta greșeli, nu restaura diacritice, nu scurta, nu scoate emoji.', 'academia' ), array( 'new_lines' => '' ) ),
			academia_field_textarea( 'incepatori', 'story_p3', __( 'Citat - paragraful 3', 'academia' ), 3, __( 'VERBATIM - cuvintele exacte ale membrului. Nu corecta greșeli, nu restaura diacritice, nu scurta, nu scoate emoji.', 'academia' ), array( 'new_lines' => '' ) ),
			academia_field_text( 'incepatori', 'story_name', __( 'Numele membrului', 'academia' ), __( 'Apare sub citat, lângă poză.', 'academia' ) ),
			academia_field_text( 'incepatori', 'story_caption', __( 'Descrierea membrului', 'academia' ), __( 'Rândul mic de sub nume (de exemplu, vechimea în Academie).', 'academia' ) ),
			academia_field_text( 'incepatori', 'story_avatar_alt', __( 'Portret - text alternativ', 'academia' ), __( 'Descrie portretul de lângă citat, pentru cititoarele de ecran. Rescrie-l când schimbi fotografia - descrierea veche nu mai e corectă.', 'academia' ) ),
			academia_field_image( 'incepatori', 'story_avatar_img', __( 'Portret - înlocuire', 'academia' ), __( 'Opțional. Dacă rămâne gol, apare portretul implicit al Adinei din temă. Încarcă o fotografie doar dacă schimbi persoana din citat - și actualizează și numele, descrierea și textul citatului.', 'academia' ) ),
			...academia_field_section( 'incepatori', 'faq', __( 'FAQ', 'academia' ) ),
			academia_field_text( 'incepatori', 'faq_label', __( 'Etichetă secțiune', 'academia' ), __( 'Eticheta mică de deasupra titlului secțiunii de întrebări.', 'academia' ) ),
			academia_field_text( 'incepatori', 'faq_title', __( 'Titlu secțiune (H2)', 'academia' ), __( 'Titlul secțiunii de întrebări frecvente.', 'academia' ) ),
			array(
				'key'          => 'field_academia_incepatori_faq',
				'label'        => __( 'Întrebări și răspunsuri', 'academia' ),
				'name'         => 'faq',
				'type'         => 'repeater',
				'instructions' => __( 'Exact 4 întrebări.', 'academia' ),
				'min'          => 4,
				'max'          => 4,
				'layout'       => 'block',
				'button_label' => __( 'Adaugă întrebare', 'academia' ),
				'sub_fields'   => array(
					academia_field_text( 'incepatori_faq', 'question', __( 'Întrebarea', 'academia' ), __( 'Apare pe rândul clicabil din acordeon.', 'academia' ) ),
					academia_field_textarea( 'incepatori_faq', 'answer', __( 'Răspunsul', 'academia' ), 2, __( 'Apare sub întrebare, când se deschide acordeonul. Pentru linkul către planuri folosește href="/planuri-de-antrenament/". Nu completa cu informație neconfirmată de Denisa.', 'academia' ), array( 'new_lines' => '' ) ),
				),
			),
			...academia_field_section( 'incepatori', 'cta', __( 'CTA FINAL', 'academia' ) ),
			academia_field_text( 'incepatori', 'cta_label', __( 'Etichetă secțiune', 'academia' ), __( 'Eticheta mică de deasupra titlului din banda finală.', 'academia' ) ),
			academia_field_text( 'incepatori', 'cta_title', __( 'Titlu (H2)', 'academia' ), __( 'Titlul din banda finală de CTA.', 'academia' ) ),
			academia_field_text( 'incepatori', 'cta_button_label', __( 'Text buton final', 'academia' ), __( 'Textul butonului din banda finală. Duce automat la pagina de contact cu drumul „începător" presetat.', 'academia' ) ),
		),
	) );
}
add_action( 'acf/init', 'academia_register_incepatori_fields' );
