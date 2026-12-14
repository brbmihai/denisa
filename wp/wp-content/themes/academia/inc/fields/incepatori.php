<?php
/**
 * Câmpurile editabile ale paginii „Alergare pentru începători".
 *
 * Fiecare tab corespunde unei secțiuni din site-nou/htdocs/alergare-pentru-incepatori.html,
 * în ordinea din pagină. `default_value` e textul exact din static; șablonul
 * (page-alergare-pentru-incepatori.php) repetă aceleași valori ca fallback, ca
 * pagina să randeze identic și cu baza de date golită sau SCF dezactivat.
 *
 * Cele 4 fotografii de conținut (hero, lângă obiective, lângă „ce se schimbă",
 * portretul din poveste) sunt editabile prin câmpuri `image`, cu fallback pe
 * asset-ul de temă fix când rămân goale (vezi inc/helpers.php, academia_picture()
 * și convenția `override`). Fiecare are și un câmp de text alternativ, cu
 * valoarea implicită exact din static.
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

	$page = get_page_by_path( 'alergare-pentru-incepatori' );
	$id   = $page ? $page->ID : 0;

	acf_add_local_field_group( array(
		'key'      => 'group_academia_incepatori',
		'title'    => __( 'Pagina: Alergare pentru începători', 'academia' ),
		'location' => array(
			array(
				array(
					'param'    => 'page',
					'operator' => '==',
					'value'    => $id,
				),
			),
		),
		'menu_order' => 0,
		'position'   => 'normal',
		'style'      => 'default',
		'fields'     => array(
			array(
				'key'       => 'field_academia_incepatori_tab_hero',
				'label'     => __( 'HERO', 'academia' ),
				'type'      => 'tab',
				'name'      => '',
				'placement' => 'top',
			),
			array(
				'key'           => 'field_academia_incepatori_section_hero_on',
				'label'         => __( 'Afișează secțiunea', 'academia' ),
				'name'          => 'section_hero_on',
				'type'          => 'true_false',
				'instructions'  => __( 'Oprit = secțiunea nu apare pe site. Textele rămân salvate.', 'academia' ),
				'ui'            => 1,
				'ui_on_text'    => __( 'Publicată', 'academia' ),
				'ui_off_text'   => __( 'Ascunsă', 'academia' ),
				'default_value' => 1,
			),
			array(
				'key'           => 'field_academia_incepatori_hero_eyebrow',
				'label'         => __( 'Eticheta de deasupra titlului', 'academia' ),
				'name'          => 'hero_eyebrow',
				'type'          => 'text',
				'instructions'  => __( 'Apare în portocaliu, scris de mână, peste titlul principal din hero.', 'academia' ),
				
			),
			array(
				'key'           => 'field_academia_incepatori_hero_title',
				'label'         => __( 'Titlu principal (H1)', 'academia' ),
				'name'          => 'hero_title',
				'type'          => 'text',
				'instructions'  => __( 'Titlul H1 al paginii, pe imaginea din hero. Trebuie să încapă pe 2-3 rânduri pe mobil.', 'academia' ),
				
			),
			array(
				'key'           => 'field_academia_incepatori_hero_lead',
				'label'         => __( 'Intro sub titlu', 'academia' ),
				'name'          => 'hero_lead',
				'type'          => 'textarea',
				'instructions'  => __( 'Paragraful de sub H1, în hero. 1-2 fraze scurte.', 'academia' ),
				'rows'          => 3,
				'new_lines'     => '',
				
			),
			array(
				'key'           => 'field_academia_incepatori_hero_cta_label',
				'label'         => __( 'Text buton principal (hero)', 'academia' ),
				'name'          => 'hero_cta_label',
				'type'          => 'text',
				'instructions'  => __( 'Textul de pe butonul din hero. Duce automat la pagina de contact cu drumul „începător" presetat.', 'academia' ),
				
			),
			array(
				'key'           => 'field_academia_incepatori_hero_trust',
				'label'         => __( 'Mesaj de încredere sub buton', 'academia' ),
				'name'          => 'hero_trust',
				'type'          => 'text',
				'instructions'  => __( 'Rândul mic de sub butonul din hero, care liniștește că discuția e gratuită.', 'academia' ),
				
			),
			array(
				'key'           => 'field_academia_incepatori_hero_alt',
				'label'         => __( 'Fotografie de fundal - text alternativ', 'academia' ),
				'name'          => 'hero_alt',
				'type'          => 'text',
				'instructions'  => __( 'Descrie fotografia de fundal din hero, pentru cititoarele de ecran. Rescrie-o când schimbi fotografia - descrierea veche nu mai e corectă.', 'academia' ),
				
			),
			array(
				'key'           => 'field_academia_incepatori_hero_photo',
				'label'         => __( 'Fotografie de fundal - înlocuire', 'academia' ),
				'name'          => 'hero_photo',
				'type'          => 'image',
				'instructions'  => __( 'Opțional. Dacă încarci o fotografie, ea înlocuiește fotografia implicită de temă din fundalul hero-ului. Las-o goală ca să rămână fotografia aprobată. Orizontală, de cel puțin 1600px lățime, altfel se va decupa.', 'academia' ),
				'return_format' => 'id',
				'preview_size'  => 'medium',
				'library'       => 'all',
			),
			array(
				'key'       => 'field_academia_incepatori_tab_fears',
				'label'     => __( 'FRICILE TALE SUNT NORMALE', 'academia' ),
				'type'      => 'tab',
				'name'      => '',
				'placement' => 'top',
			),
			array(
				'key'           => 'field_academia_incepatori_section_fears_on',
				'label'         => __( 'Afișează secțiunea', 'academia' ),
				'name'          => 'section_fears_on',
				'type'          => 'true_false',
				'instructions'  => __( 'Oprit = secțiunea nu apare pe site. Textele rămân salvate.', 'academia' ),
				'ui'            => 1,
				'ui_on_text'    => __( 'Publicată', 'academia' ),
				'ui_off_text'   => __( 'Ascunsă', 'academia' ),
				'default_value' => 1,
			),
			array(
				'key'           => 'field_academia_incepatori_fears_label',
				'label'         => __( 'Etichetă secțiune', 'academia' ),
				'name'          => 'fears_label',
				'type'          => 'text',
				'instructions'  => __( 'Eticheta mică de deasupra titlului secțiunii cu fricile.', 'academia' ),
				
			),
			array(
				'key'           => 'field_academia_incepatori_fears_title',
				'label'         => __( 'Titlu secțiune (H2)', 'academia' ),
				'name'          => 'fears_title',
				'type'          => 'text',
				'instructions'  => __( 'Titlul secțiunii cu fricile.', 'academia' ),
				
			),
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
					array(
						'key'          => 'field_academia_incepatori_fear_quote',
						'label'        => __( 'Frica (citat)', 'academia' ),
						'name'         => 'quote',
						'type'         => 'text',
						'instructions' => __( 'Scrisă la persoana I, între ghilimele românești „ ”.', 'academia' ),
					),
					array(
						'key'          => 'field_academia_incepatori_fear_answer',
						'label'        => __( 'Răspunsul lui Denisa', 'academia' ),
						'name'         => 'answer',
						'type'         => 'textarea',
						'rows'         => 2,
						'new_lines'    => '',
						'instructions' => __( '1-2 fraze care liniștesc fără să minimizeze frica.', 'academia' ),
					),
				),
				
			),
			array(
				'key'       => 'field_academia_incepatori_tab_goals',
				'label'     => __( 'OBIECTIVE POSIBILE', 'academia' ),
				'type'      => 'tab',
				'name'      => '',
				'placement' => 'top',
			),
			array(
				'key'           => 'field_academia_incepatori_section_goals_on',
				'label'         => __( 'Afișează secțiunea', 'academia' ),
				'name'          => 'section_goals_on',
				'type'          => 'true_false',
				'instructions'  => __( 'Oprit = secțiunea nu apare pe site. Textele rămân salvate.', 'academia' ),
				'ui'            => 1,
				'ui_on_text'    => __( 'Publicată', 'academia' ),
				'ui_off_text'   => __( 'Ascunsă', 'academia' ),
				'default_value' => 1,
			),
			array(
				'key'           => 'field_academia_incepatori_goals_label',
				'label'         => __( 'Etichetă secțiune', 'academia' ),
				'name'          => 'goals_label',
				'type'          => 'text',
				'instructions'  => __( 'Eticheta mică de deasupra titlului secțiunii cu obiectivele.', 'academia' ),
				
			),
			array(
				'key'           => 'field_academia_incepatori_goals_title',
				'label'         => __( 'Titlu secțiune (H2)', 'academia' ),
				'name'          => 'goals_title',
				'type'          => 'text',
				'instructions'  => __( 'Titlul secțiunii cu obiectivele posibile.', 'academia' ),
				
			),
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
					array(
						'key'          => 'field_academia_incepatori_goal_item',
						'label'        => __( 'Obiectiv', 'academia' ),
						'name'         => 'item',
						'type'         => 'text',
						'instructions' => __( 'Un obiectiv concret, fără cifre inventate.', 'academia' ),
					),
				),
				
			),
			array(
				'key'           => 'field_academia_incepatori_goals_alt',
				'label'         => __( 'Fotografie - text alternativ', 'academia' ),
				'name'          => 'goals_alt',
				'type'          => 'text',
				'instructions'  => __( 'Descrie fotografia de lângă lista de obiective, pentru cititoarele de ecran. Rescrie-o când schimbi fotografia - descrierea veche nu mai e corectă.', 'academia' ),
				
			),
			array(
				'key'           => 'field_academia_incepatori_goals_photo',
				'label'         => __( 'Fotografie - înlocuire', 'academia' ),
				'name'          => 'goals_photo',
				'type'          => 'image',
				'instructions'  => __( 'Opțional. Dacă încarci o fotografie, ea înlocuiește fotografia implicită de temă de lângă lista de obiective. Las-o goală ca să rămână fotografia aprobată. Portret, apropiat de proporția 4:5, altfel se va decupa.', 'academia' ),
				'return_format' => 'id',
				'preview_size'  => 'medium',
				'library'       => 'all',
			),
			array(
				'key'       => 'field_academia_incepatori_tab_steps',
				'label'     => __( 'PRIMII PAȘI', 'academia' ),
				'type'      => 'tab',
				'name'      => '',
				'placement' => 'top',
			),
			array(
				'key'           => 'field_academia_incepatori_section_steps_on',
				'label'         => __( 'Afișează secțiunea', 'academia' ),
				'name'          => 'section_steps_on',
				'type'          => 'true_false',
				'instructions'  => __( 'Oprit = secțiunea nu apare pe site. Textele rămân salvate.', 'academia' ),
				'ui'            => 1,
				'ui_on_text'    => __( 'Publicată', 'academia' ),
				'ui_off_text'   => __( 'Ascunsă', 'academia' ),
				'default_value' => 1,
			),
			array(
				'key'           => 'field_academia_incepatori_steps_label',
				'label'         => __( 'Etichetă secțiune', 'academia' ),
				'name'          => 'steps_label',
				'type'          => 'text',
				'instructions'  => __( 'Eticheta mică de deasupra titlului secțiunii cu pașii.', 'academia' ),
				
			),
			array(
				'key'           => 'field_academia_incepatori_steps_title',
				'label'         => __( 'Titlu secțiune (H2)', 'academia' ),
				'name'          => 'steps_title',
				'type'          => 'text',
				'instructions'  => __( 'Titlul secțiunii cu primii pași.', 'academia' ),
				
			),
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
					array(
						'key'          => 'field_academia_incepatori_step_title',
						'label'        => __( 'Titlul pasului', 'academia' ),
						'name'         => 'title',
						'type'         => 'text',
						'instructions' => __( 'Scurt, 2-4 cuvinte.', 'academia' ),
					),
					array(
						'key'          => 'field_academia_incepatori_step_text',
						'label'        => __( 'Descrierea pasului', 'academia' ),
						'name'         => 'text',
						'type'         => 'textarea',
						'rows'         => 2,
						'new_lines'    => '',
						'instructions' => __( 'O frază, fără durate sau detalii de logistică a discuției inițiale (interzis, decizie client 2026-12-08).', 'academia' ),
					),
				),
				
			),
			array(
				'key'           => 'field_academia_incepatori_steps_cta_label',
				'label'         => __( 'Text buton (sub pași)', 'academia' ),
				'name'          => 'steps_cta_label',
				'type'          => 'text',
				'instructions'  => __( 'Textul butonului de sub lista de pași. Duce automat la pagina de contact cu drumul „începător" presetat.', 'academia' ),
				
			),
			array(
				'key'       => 'field_academia_incepatori_tab_change',
				'label'     => __( 'CE SE SCHIMBĂ', 'academia' ),
				'type'      => 'tab',
				'name'      => '',
				'placement' => 'top',
			),
			array(
				'key'           => 'field_academia_incepatori_section_change_on',
				'label'         => __( 'Afișează secțiunea', 'academia' ),
				'name'          => 'section_change_on',
				'type'          => 'true_false',
				'instructions'  => __( 'Oprit = secțiunea nu apare pe site. Textele rămân salvate.', 'academia' ),
				'ui'            => 1,
				'ui_on_text'    => __( 'Publicată', 'academia' ),
				'ui_off_text'   => __( 'Ascunsă', 'academia' ),
				'default_value' => 1,
			),
			array(
				'key'           => 'field_academia_incepatori_change_label',
				'label'         => __( 'Etichetă secțiune', 'academia' ),
				'name'          => 'change_label',
				'type'          => 'text',
				'instructions'  => __( 'Eticheta mică de deasupra titlului secțiunii.', 'academia' ),
				
			),
			array(
				'key'           => 'field_academia_incepatori_change_title',
				'label'         => __( 'Titlu secțiune (H2)', 'academia' ),
				'name'          => 'change_title',
				'type'          => 'text',
				'instructions'  => __( 'Titlul secțiunii „ce se schimbă".', 'academia' ),
				
			),
			array(
				'key'           => 'field_academia_incepatori_change_text',
				'label'         => __( 'Text', 'academia' ),
				'name'          => 'change_text',
				'type'          => 'textarea',
				'instructions'  => __( 'Paragraful care descrie schimbarea, dincolo de kilometri. Poate conține ghilimele românești „ ”.', 'academia' ),
				'rows'          => 4,
				'new_lines'     => '',
				
			),
			array(
				'key'           => 'field_academia_incepatori_change_alt',
				'label'         => __( 'Fotografie - text alternativ', 'academia' ),
				'name'          => 'change_alt',
				'type'          => 'text',
				'instructions'  => __( 'Descrie fotografia de lângă acest text, pentru cititoarele de ecran. Rescrie-o când schimbi fotografia - descrierea veche nu mai e corectă.', 'academia' ),
				
			),
			array(
				'key'           => 'field_academia_incepatori_change_photo',
				'label'         => __( 'Fotografie - înlocuire', 'academia' ),
				'name'          => 'change_photo',
				'type'          => 'image',
				'instructions'  => __( 'Opțional. Dacă încarci o fotografie, ea înlocuiește fotografia implicită de temă din această secțiune. Las-o goală ca să rămână fotografia aprobată. Portret, apropiat de proporția 4:5, altfel se va decupa.', 'academia' ),
				'return_format' => 'id',
				'preview_size'  => 'medium',
				'library'       => 'all',
			),
			array(
				'key'       => 'field_academia_incepatori_tab_story',
				'label'     => __( 'O POVESTE REALĂ', 'academia' ),
				'type'      => 'tab',
				'name'      => '',
				'placement' => 'top',
			),
			array(
				'key'           => 'field_academia_incepatori_section_story_on',
				'label'         => __( 'Afișează secțiunea', 'academia' ),
				'name'          => 'section_story_on',
				'type'          => 'true_false',
				'instructions'  => __( 'Oprit = secțiunea nu apare pe site. Textele rămân salvate.', 'academia' ),
				'ui'            => 1,
				'ui_on_text'    => __( 'Publicată', 'academia' ),
				'ui_off_text'   => __( 'Ascunsă', 'academia' ),
				'default_value' => 1,
			),
			array(
				'key'           => 'field_academia_incepatori_story_label',
				'label'         => __( 'Etichetă secțiune', 'academia' ),
				'name'          => 'story_label',
				'type'          => 'text',
				'instructions'  => __( 'Eticheta mică de deasupra titlului secțiunii cu povestea.', 'academia' ),
				
			),
			array(
				'key'           => 'field_academia_incepatori_story_title',
				'label'         => __( 'Titlu secțiune (H2)', 'academia' ),
				'name'          => 'story_title',
				'type'          => 'text',
				'instructions'  => __( 'Titlul secțiunii cu povestea reală - numele membrului și rezumatul ei.', 'academia' ),
				
			),
			array(
				'key'           => 'field_academia_incepatori_story_p1',
				'label'         => __( 'Citat - paragraful 1', 'academia' ),
				'name'          => 'story_p1',
				'type'          => 'textarea',
				'instructions'  => __( 'VERBATIM - cuvintele exacte ale membrului. Nu corecta greșeli, nu restaura diacritice, nu scurta, nu scoate emoji.', 'academia' ),
				'rows'          => 3,
				'new_lines'     => '',
				
			),
			array(
				'key'           => 'field_academia_incepatori_story_p2',
				'label'         => __( 'Citat - paragraful 2', 'academia' ),
				'name'          => 'story_p2',
				'type'          => 'textarea',
				'instructions'  => __( 'VERBATIM - cuvintele exacte ale membrului. Nu corecta greșeli, nu restaura diacritice, nu scurta, nu scoate emoji.', 'academia' ),
				'rows'          => 3,
				'new_lines'     => '',
				
			),
			array(
				'key'           => 'field_academia_incepatori_story_p3',
				'label'         => __( 'Citat - paragraful 3', 'academia' ),
				'name'          => 'story_p3',
				'type'          => 'textarea',
				'instructions'  => __( 'VERBATIM - cuvintele exacte ale membrului. Nu corecta greșeli, nu restaura diacritice, nu scurta, nu scoate emoji.', 'academia' ),
				'rows'          => 3,
				'new_lines'     => '',
				
			),
			array(
				'key'           => 'field_academia_incepatori_story_name',
				'label'         => __( 'Numele membrului', 'academia' ),
				'name'          => 'story_name',
				'type'          => 'text',
				'instructions'  => __( 'Apare sub citat, lângă poză.', 'academia' ),
				
			),
			array(
				'key'           => 'field_academia_incepatori_story_caption',
				'label'         => __( 'Descrierea membrului', 'academia' ),
				'name'          => 'story_caption',
				'type'          => 'text',
				'instructions'  => __( 'Rândul mic de sub nume (de exemplu, vechimea în Academie).', 'academia' ),
				
			),
			array(
				'key'           => 'field_academia_incepatori_story_avatar_alt',
				'label'         => __( 'Portret - text alternativ', 'academia' ),
				'name'          => 'story_avatar_alt',
				'type'          => 'text',
				'instructions'  => __( 'Descrie portretul de lângă citat, pentru cititoarele de ecran. Rescrie-l când schimbi fotografia - descrierea veche nu mai e corectă.', 'academia' ),
				
			),
			array(
				'key'           => 'field_academia_incepatori_story_avatar_img',
				'label'         => __( 'Portret - înlocuire', 'academia' ),
				'name'          => 'story_avatar_img',
				'type'          => 'image',
				'instructions'  => __( 'Opțional. Dacă rămâne gol, apare portretul implicit al Adinei din temă. Încarcă o fotografie doar dacă schimbi persoana din citat - și actualizează și numele, descrierea și textul citatului.', 'academia' ),
				'return_format' => 'id',
				'preview_size'  => 'medium',
				'library'       => 'all',
			),
			array(
				'key'       => 'field_academia_incepatori_tab_faq',
				'label'     => __( 'FAQ', 'academia' ),
				'type'      => 'tab',
				'name'      => '',
				'placement' => 'top',
			),
			array(
				'key'           => 'field_academia_incepatori_section_faq_on',
				'label'         => __( 'Afișează secțiunea', 'academia' ),
				'name'          => 'section_faq_on',
				'type'          => 'true_false',
				'instructions'  => __( 'Oprit = secțiunea nu apare pe site. Textele rămân salvate.', 'academia' ),
				'ui'            => 1,
				'ui_on_text'    => __( 'Publicată', 'academia' ),
				'ui_off_text'   => __( 'Ascunsă', 'academia' ),
				'default_value' => 1,
			),
			array(
				'key'           => 'field_academia_incepatori_faq_label',
				'label'         => __( 'Etichetă secțiune', 'academia' ),
				'name'          => 'faq_label',
				'type'          => 'text',
				'instructions'  => __( 'Eticheta mică de deasupra titlului secțiunii de întrebări.', 'academia' ),
				
			),
			array(
				'key'           => 'field_academia_incepatori_faq_title',
				'label'         => __( 'Titlu secțiune (H2)', 'academia' ),
				'name'          => 'faq_title',
				'type'          => 'text',
				'instructions'  => __( 'Titlul secțiunii de întrebări frecvente.', 'academia' ),
				
			),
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
					array(
						'key'          => 'field_academia_incepatori_faq_question',
						'label'        => __( 'Întrebarea', 'academia' ),
						'name'         => 'question',
						'type'         => 'text',
						'instructions' => __( 'Apare pe rândul clicabil din acordeon.', 'academia' ),
					),
					array(
						'key'          => 'field_academia_incepatori_faq_answer',
						'label'        => __( 'Răspunsul', 'academia' ),
						'name'         => 'answer',
						'type'         => 'textarea',
						'rows'         => 2,
						'new_lines'    => '',
						'instructions' => __( 'Apare sub întrebare, când se deschide acordeonul. Pentru linkul către planuri folosește href="planuri-de-antrenament.html": șablonul îl înlocuiește cu adresa reală. Nu completa cu informație neconfirmată de Denisa.', 'academia' ),
					),
				),
				
			),
			array(
				'key'       => 'field_academia_incepatori_tab_cta',
				'label'     => __( 'CTA FINAL', 'academia' ),
				'type'      => 'tab',
				'name'      => '',
				'placement' => 'top',
			),
			array(
				'key'           => 'field_academia_incepatori_section_cta_on',
				'label'         => __( 'Afișează secțiunea', 'academia' ),
				'name'          => 'section_cta_on',
				'type'          => 'true_false',
				'instructions'  => __( 'Oprit = secțiunea nu apare pe site. Textele rămân salvate.', 'academia' ),
				'ui'            => 1,
				'ui_on_text'    => __( 'Publicată', 'academia' ),
				'ui_off_text'   => __( 'Ascunsă', 'academia' ),
				'default_value' => 1,
			),
			array(
				'key'           => 'field_academia_incepatori_cta_label',
				'label'         => __( 'Etichetă secțiune', 'academia' ),
				'name'          => 'cta_label',
				'type'          => 'text',
				'instructions'  => __( 'Eticheta mică de deasupra titlului din banda finală.', 'academia' ),
				
			),
			array(
				'key'           => 'field_academia_incepatori_cta_title',
				'label'         => __( 'Titlu (H2)', 'academia' ),
				'name'          => 'cta_title',
				'type'          => 'text',
				'instructions'  => __( 'Titlul din banda finală de CTA.', 'academia' ),
				
			),
			array(
				'key'           => 'field_academia_incepatori_cta_button_label',
				'label'         => __( 'Text buton final', 'academia' ),
				'name'          => 'cta_button_label',
				'type'          => 'text',
				'instructions'  => __( 'Textul butonului din banda finală. Duce automat la pagina de contact cu drumul „începător" presetat.', 'academia' ),
				
			),
		),
	) );
}
add_action( 'acf/init', 'academia_register_incepatori_fields' );
