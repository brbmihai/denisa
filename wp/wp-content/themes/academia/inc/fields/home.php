<?php
/**
 * Câmpurile paginii Acasă (front-page.php).
 *
 * Fiecare `tab` corespunde unei secțiuni din pagină, în ordinea în care apar.
 *
 * @package academia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Înregistrează grupul de câmpuri al paginii Acasă.
 */
function academia_register_home_fields() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	acf_add_local_field_group(
		array(
			'key'        => 'group_academia_home',
			'title'      => __( 'Pagina: Acasă', 'academia' ),
			'location'   => academia_field_page_location( 'acasa' ),
			'menu_order' => 0,
			'position'   => 'normal',
			'style'      => 'default',
			'fields'     => array(

				/* ---------------------------------------------------------
				 * 1. HERO
				 * ------------------------------------------------------- */
				...academia_field_section( 'home', 'hero', __( '1. Hero', 'academia' ) ),
				academia_field_text( 'home', 'hero_eyebrow', __( 'Eyebrow (text mic, de mână)', 'academia' ), __( 'Apare deasupra titlului principal, cu scris de mână portocaliu.', 'academia' ) ),
				academia_field_text( 'home', 'hero_title', __( 'Titlu principal (H1)', 'academia' ), __( 'Singurul H1 al paginii. Ține-l scurt, e primul lucru citit.', 'academia' ) ),
				academia_field_textarea( 'home', 'hero_lead', __( 'Text sub titlu', 'academia' ), 2 ),
				academia_field_text( 'home', 'hero_cta', __( 'Text buton CTA', 'academia' ), __( 'Butonul principal din hero, duce la pagina de contact.', 'academia' ) ),
				academia_field_text( 'home', 'hero_trust', __( 'Linie de încredere, sub buton', 'academia' ) ),
				academia_field_text( 'home', 'hero_alt', __( 'Fotografie - text alternativ', 'academia' ), __( 'Descrierea fotografiei de fundal, pentru cititoarele de ecran.', 'academia' ) ),
				academia_field_image( 'home', 'hero_photo', __( 'Fotografie - înlocuire', 'academia' ), __( 'Opțional. Dacă încarci o fotografie, ea înlocuiește fotografia implicită de temă. Las-o goală ca să rămână fotografia aprobată.', 'academia' ), array( 'library' => null ) ),

				/* ---------------------------------------------------------
				 * 2. CIFRE / DOVEZI RAPIDE
				 * ------------------------------------------------------- */
				...academia_field_section( 'home', 'numbers', __( '2. Cifre', 'academia' ) ),
				academia_field_text( 'home', 'numbers_label', __( 'Etichetă secțiune', 'academia' ) ),
				array(
					'key'           => 'field_academia_home_stats',
					'label'         => __( 'Cifre', 'academia' ),
					'name'          => 'stats',
					'type'          => 'repeater',
					'layout'        => 'block',
					'button_label'  => __( 'Adaugă o cifră', 'academia' ),
					'min'           => 3,
					'max'           => 3,
					'instructions'  => __( 'Exact 3 cifre, afișate pe un rând. Valoarea poate conține "<small>…</small>" pentru sufixul mic (ex. "ani").', 'academia' ),
					'sub_fields'    => array(
						academia_field_text( 'home_stat', 'value', __( 'Valoare', 'academia' ), __( 'Ex.: 100+ sau 10<small>ani</small>.', 'academia' ) ),
						academia_field_text( 'home_stat', 'label', __( 'Etichetă', 'academia' ) ),
					),
				),

				/* ---------------------------------------------------------
				 * 3. OBIECTIVUL TĂU
				 * ------------------------------------------------------- */
				...academia_field_section( 'home', 'goal', __( '3. Obiectivul tău', 'academia' ) ),
				academia_field_text( 'home', 'goal_label', __( 'Etichetă secțiune', 'academia' ) ),
				academia_field_text( 'home', 'goal_title', __( 'Titlu (H2)', 'academia' ) ),
				academia_field_textarea( 'home', 'goal_intro', __( 'Paragraf introductiv', 'academia' ), 2 ),
				array(
					'key'          => 'field_academia_home_goal_items',
					'label'        => __( 'Motive (listă)', 'academia' ),
					'name'         => 'goal_items',
					'type'         => 'repeater',
					'layout'       => 'block',
					'button_label' => __( 'Adaugă un motiv', 'academia' ),
					'min'          => 3,
					'max'          => 3,
					'sub_fields'   => array(
						academia_field_text( 'home_goal_item', 'title', __( 'Titlu (bold)', 'academia' ) ),
						academia_field_text( 'home_goal_item', 'text', __( 'Text', 'academia' ) ),
					),
				),
				academia_field_text( 'home', 'goal_hand', __( 'Notă de mână', 'academia' ) ),
				academia_field_text( 'home', 'goal_alt', __( 'Fotografie - text alternativ', 'academia' ) ),
				academia_field_image( 'home', 'goal_photo', __( 'Fotografie - înlocuire', 'academia' ), __( 'Opțional. Las-o goală ca să rămână fotografia aprobată.', 'academia' ), array( 'library' => null ) ),

				/* ---------------------------------------------------------
				 * 4. ALEGE-ȚI DRUMUL
				 * ------------------------------------------------------- */
				...academia_field_section( 'home', 'paths', __( '4. Alege-ți drumul', 'academia' ) ),
				academia_field_text( 'home', 'paths_label', __( 'Etichetă secțiune', 'academia' ) ),
				academia_field_text( 'home', 'paths_title', __( 'Titlu (H2)', 'academia' ) ),
				array(
					'key'          => 'field_academia_home_paths',
					'label'        => __( 'Cele 3 drumuri', 'academia' ),
					'name'         => 'paths',
					'type'         => 'repeater',
					'layout'       => 'block',
					'button_label' => __( 'Adaugă un drum', 'academia' ),
					'min'          => 3,
					'max'          => 3,
					'sub_fields'   => array(
						academia_field_text( 'home_path', 'title', __( 'Titlu', 'academia' ) ),
						academia_field_text( 'home_path', 'text', __( 'Descriere', 'academia' ) ),
						academia_field_text( 'home_path', 'cta_label', __( 'Text link', 'academia' ) ),
						array(
							'key'          => 'field_academia_home_path_target',
							'label'        => __( 'Pagina spre care duce linkul', 'academia' ),
							'name'         => 'target',
							'type'         => 'select',
							'instructions' => __( 'Nu pune URL - alege pagina, ca linkul să rămână valid dacă se schimbă adresa.', 'academia' ),
							'choices'      => array(
								'alergare-pentru-incepatori' => __( 'Alergare pentru începători', 'academia' ),
								'alergare-pe-asfalt'         => __( 'Alergare pe asfalt', 'academia' ),
								'planuri-de-antrenament'     => __( 'Planuri de antrenament', 'academia' ),
								'trail-si-ultra'             => __( 'Trail și ultra', 'academia' ),
							),
						),
					),
				),

				/* ---------------------------------------------------------
				 * 5. ANTRENOAREA
				 * ------------------------------------------------------- */
				...academia_field_section( 'home', 'coach', __( '5. Antrenoarea', 'academia' ) ),
				academia_field_text( 'home', 'coach_label', __( 'Etichetă secțiune', 'academia' ) ),
				academia_field_text( 'home', 'coach_title', __( 'Titlu (H2)', 'academia' ) ),
				array(
					'key'          => 'field_academia_home_coaches',
					'label'        => __( 'Antrenori', 'academia' ),
					'name'         => 'coaches',
					'type'         => 'repeater',
					'layout'       => 'block',
					'button_label' => __( 'Adaugă un antrenor', 'academia' ),
					'min'          => 1,
					'instructions' => __( 'Azi e un singur card (Denisa). Gridul suportă oricâți - adaugă altul doar dacă echipa crește.', 'academia' ),
					'sub_fields'   => array(
						academia_field_image( 'home_coach', 'photo', __( 'Fotografie - înlocuire', 'academia' ), __( 'Opțional pentru primul rând (rămâne fotografia aprobată a Denisei). Obligatorie pentru orice rând nou.', 'academia' ), array( 'library' => null ) ),
						academia_field_text( 'home_coach', 'photo_alt', __( 'Fotografie - text alternativ', 'academia' ) ),
						academia_field_text( 'home_coach', 'name', __( 'Nume', 'academia' ) ),
						academia_field_text( 'home_coach', 'line', __( 'Linie scurtă, sub nume', 'academia' ) ),
						academia_field_textarea( 'home_coach', 'bio', __( 'Bio', 'academia' ), 3 ),
						array(
							'key'          => 'field_academia_home_coach_credentials',
							'label'        => __( 'Repere (acreditări)', 'academia' ),
							'name'         => 'credentials',
							'type'         => 'repeater',
							'layout'       => 'table',
							'button_label' => __( 'Adaugă un reper', 'academia' ),
							'min'          => 1,
							'sub_fields'   => array(
								academia_field_text( 'home_coach_credential', 'text', __( 'Text', 'academia' ) ),
							),
						),
						academia_field_text( 'home_coach', 'link_label', __( 'Text link', 'academia' ) ),
					),
				),

				/* ---------------------------------------------------------
				 * 6. CUM FUNCȚIONEAZĂ
				 * ------------------------------------------------------- */
				...academia_field_section( 'home', 'steps', __( '6. Cum funcționează', 'academia' ) ),
				academia_field_text( 'home', 'steps_label', __( 'Etichetă secțiune', 'academia' ) ),
				academia_field_text( 'home', 'steps_title', __( 'Titlu (H2)', 'academia' ) ),
				academia_field_text( 'home', 'steps_intro', __( 'Paragraf introductiv', 'academia' ) ),
				array(
					'key'          => 'field_academia_home_steps',
					'label'        => __( 'Pași', 'academia' ),
					'name'         => 'steps',
					'type'         => 'repeater',
					'layout'       => 'block',
					'button_label' => __( 'Adaugă un pas', 'academia' ),
					'min'          => 4,
					'max'          => 4,
					'instructions' => __( 'Numărul (01, 02…) e generat automat din poziție, nu e un câmp.', 'academia' ),
					'sub_fields'   => array(
						academia_field_text( 'home_step', 'title', __( 'Titlu', 'academia' ) ),
						academia_field_text( 'home_step', 'text', __( 'Text', 'academia' ) ),
					),
				),
				academia_field_text( 'home', 'steps_cta', __( 'Text buton CTA', 'academia' ) ),
				academia_field_text( 'home', 'steps_note', __( 'Text mic, lângă buton', 'academia' ) ),

				/* ---------------------------------------------------------
				 * 7. CE PRIMEȘTI + PLAN EXEMPLU
				 * ------------------------------------------------------- */
				...academia_field_section( 'home', 'offer', __( '7. Ce primești + plan exemplu', 'academia' ) ),
				academia_field_text( 'home', 'offer_label', __( 'Etichetă secțiune', 'academia' ) ),
				academia_field_text( 'home', 'offer_title', __( 'Titlu (H2)', 'academia' ) ),
				array(
					'key'          => 'field_academia_home_offer_items',
					'label'        => __( 'Ce include (listă)', 'academia' ),
					'name'         => 'offer_items',
					'type'         => 'repeater',
					'layout'       => 'block',
					'button_label' => __( 'Adaugă un item', 'academia' ),
					'min'          => 4,
					'max'          => 4,
					'sub_fields'   => array(
						academia_field_text( 'home_offer_item', 'title', __( 'Titlu', 'academia' ) ),
						academia_field_text( 'home_offer_item', 'text', __( 'Explicație, text mic', 'academia' ) ),
					),
				),
				academia_field_text( 'home', 'offer_cta', __( 'Text buton CTA', 'academia' ) ),
				academia_field_text( 'home', 'plan_badge', __( 'Fișa planului - insignă', 'academia' ) ),
				academia_field_text( 'home', 'plan_title', __( 'Fișa planului - titlu', 'academia' ) ),
				academia_field_text( 'home', 'plan_meta', __( 'Fișa planului - rândul de sub titlu', 'academia' ) ),
				array(
					'key'          => 'field_academia_home_plan_rows',
					'label'        => __( 'Fișa planului - zilele săptămânii', 'academia' ),
					'name'         => 'plan_rows',
					'type'         => 'repeater',
					'layout'       => 'table',
					'button_label' => __( 'Adaugă o zi', 'academia' ),
					'min'          => 7,
					'max'          => 7,
					'instructions' => __( 'Exact 7 rânduri, Luni–Duminică, în ordine. Nu adăuga sau șterge zile.', 'academia' ),
					'sub_fields'   => array(
						academia_field_text( 'home_plan_row', 'day', __( 'Zi', 'academia' ) ),
						academia_field_text( 'home_plan_row', 'activity', __( 'Activitate', 'academia' ) ),
						academia_field_text( 'home_plan_row', 'duration', __( 'Durată', 'academia' ) ),
						array(
							'key'          => 'field_academia_home_plan_row_rest',
							'label'        => __( 'Zi de odihnă?', 'academia' ),
							'name'         => 'is_rest',
							'type'         => 'true_false',
							'ui'           => 1,
							'instructions' => __( 'Marchează doar ziua de odihnă - are stil vizual diferit.', 'academia' ),
						),
					),
				),
				academia_field_textarea( 'home', 'plan_note', __( 'Fișa planului - notă', 'academia' ), 2, __( 'DE COMPLETAT ÎNAINTE DE LANSARE: locul marcat [...] trebuie înlocuit cu un plan real, anonimizat. Nu șterge placeholderul.', 'academia' ) ),

				/* ---------------------------------------------------------
				 * 8. POVEȘTILE ALERGĂTORILOR
				 * ------------------------------------------------------- */
				...academia_field_section( 'home', 'stories', __( '8. Poveștile alergătorilor', 'academia' ) ),
				academia_field_text( 'home', 'stories_label', __( 'Etichetă secțiune', 'academia' ) ),
				academia_field_text( 'home', 'stories_title', __( 'Titlu (H2)', 'academia' ) ),
				academia_field_text( 'home', 'stories_intro', __( 'Paragraf introductiv', 'academia' ) ),
				array(
					'key'          => 'field_academia_home_stories',
					'label'        => __( 'Mărturii', 'academia' ),
					'name'         => 'stories',
					'type'         => 'repeater',
					'layout'       => 'block',
					'button_label' => __( 'Adaugă o mărturie', 'academia' ),
					'min'          => 3,
					'max'          => 3,
					'instructions' => __( 'CITATE VERBATIM - sursa: academia-de-alergare/comunitate-alergatori/*.txt. Nu corecta greșeli, nu adaugă diacritice, nu scurta, nu scoate emoji. Sunt cuvintele unor oameni reali.', 'academia' ),
					'sub_fields'   => array(
						academia_field_textarea( 'home_story', 'quote', __( 'Citat (verbatim)', 'academia' ), 4 ),
						academia_field_text( 'home_story', 'name', __( 'Nume', 'academia' ) ),
					),
				),
				academia_field_text( 'home', 'stories_cta', __( 'Text buton CTA', 'academia' ) ),
				academia_field_text( 'home', 'stories_link_label', __( 'Text link spre comunitate', 'academia' ) ),

				/* ---------------------------------------------------------
				 * 9. COMUNITATEA
				 * ------------------------------------------------------- */
				...academia_field_section( 'home', 'community', __( '9. Comunitatea', 'academia' ) ),
				academia_field_text( 'home', 'community_label', __( 'Etichetă secțiune', 'academia' ) ),
				academia_field_text( 'home', 'community_title', __( 'Titlu (H2)', 'academia' ) ),
				academia_field_textarea( 'home', 'community_text', __( 'Paragraf', 'academia' ), 2, __( 'Câteva propoziții despre comunitate. Fără ieșiri de grup programate și fără WhatsApp.', 'academia' ) ),
				academia_field_text( 'home', 'community_alt', __( 'Banner - text alternativ', 'academia' ) ),
				academia_field_image( 'home', 'community_photo', __( 'Banner - fotografie, înlocuire', 'academia' ), __( 'Opțional. Las-o goală ca să rămână fotografia aprobată.', 'academia' ), array( 'library' => null ) ),
				academia_field_text( 'home', 'community_link_label', __( 'Text link spre comunitate', 'academia' ) ),

				/* ---------------------------------------------------------
				 * 10. PREȚ ȘI GARANȚIE
				 * ------------------------------------------------------- */
				...academia_field_section( 'home', 'price', __( '10. Preț și garanție', 'academia' ) ),
				academia_field_text( 'home', 'price_label', __( 'Etichetă secțiune', 'academia' ) ),
				academia_field_text( 'home', 'price_title', __( 'Titlu (H2)', 'academia' ) ),
				academia_field_text( 'home', 'price_intro', __( 'Paragraf', 'academia' ) ),
				academia_field_text( 'home', 'price_from', __( 'Notă sub preț', 'academia' ), __( 'Opțional. Ex.: *la plata în avans pe 12 luni', 'academia' ) ),
				academia_field_text( 'home', 'price_lead', __( 'Înaintea sumei', 'academia' ), __( 'Opțional. Apare înaintea cifrei, la aceeași mărime cu unitatea. Ex.: De la', 'academia' ) ),
				academia_field_text( 'home', 'price_amount', __( 'Preț - sumă', 'academia' ), __( 'Doar cifra afișată lângă unitate.', 'academia' ) ),
				academia_field_text( 'home', 'price_unit', __( 'Preț - unitate', 'academia' ) ),
				array(
					'key'          => 'field_academia_home_price_items',
					'label'        => __( 'Ce include (listă)', 'academia' ),
					'name'         => 'price_items',
					'type'         => 'repeater',
					'layout'       => 'table',
					'button_label' => __( 'Adaugă un item', 'academia' ),
					'min'          => 3,
					'max'          => 3,
					'sub_fields'   => array(
						academia_field_text( 'home_price_item', 'text', __( 'Text', 'academia' ) ),
					),
				),
				academia_field_text( 'home', 'price_cta', __( 'Text buton principal (planuri)', 'academia' ) ),
				academia_field_text( 'home', 'price_more_label', __( 'Text link alternativ (contact)', 'academia' ) ),

				/* ---------------------------------------------------------
				 * 11. FAQ
				 * ------------------------------------------------------- */
				...academia_field_section( 'home', 'faq', __( '11. FAQ', 'academia' ) ),
				academia_field_text( 'home', 'faq_label', __( 'Etichetă secțiune', 'academia' ) ),
				academia_field_text( 'home', 'faq_title', __( 'Titlu (H2)', 'academia' ) ),
				array(
					'key'          => 'field_academia_home_faq',
					'label'        => __( 'Întrebări și răspunsuri', 'academia' ),
					'name'         => 'faq',
					'type'         => 'repeater',
					'layout'       => 'block',
					'button_label' => __( 'Adaugă o întrebare', 'academia' ),
					'min'          => 6,
					'max'          => 6,
					'instructions' => __( 'Prima întrebare rămâne deschisă implicit pe pagină. Nu publica logistica primei discuții (durată, format, cine răspunde) - decizie client, 2026-12-08.', 'academia' ),
					'sub_fields'   => array(
						academia_field_text( 'home_faq', 'question', __( 'Întrebare', 'academia' ) ),
						academia_field_textarea( 'home_faq', 'answer', __( 'Răspuns', 'academia' ), 3, __( 'Pentru un link către pagina de planuri scrie <a href="/planuri-de-antrenament/">…</a>.', 'academia' ) ),
					),
				),

				/* ---------------------------------------------------------
				 * 12. CTA FINAL
				 * ------------------------------------------------------- */
				...academia_field_section( 'home', 'final', __( '12. CTA final', 'academia' ) ),
				academia_field_text( 'home', 'final_label', __( 'Etichetă secțiune', 'academia' ) ),
				academia_field_text( 'home', 'final_title', __( 'Titlu (H2)', 'academia' ) ),
				academia_field_textarea( 'home', 'final_lead', __( 'Text sub titlu', 'academia' ), 2 ),
				academia_field_text( 'home', 'final_cta', __( 'Text buton CTA', 'academia' ) ),
				academia_field_text( 'home', 'final_hand', __( 'Notă de mână, lângă buton', 'academia' ) ),
			),
		)
	);
}
add_action( 'acf/init', 'academia_register_home_fields' );
