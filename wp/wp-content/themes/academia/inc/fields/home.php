<?php
/**
 * Câmpurile paginii Acasă (front-page.php).
 *
 * Fiecare `tab` corespunde unei secțiuni din site-nou/htdocs/index.html, în
 * ordinea din pagină, numit după comentariul HTML al secțiunii. Fiecare câmp
 * are `default_value` egal cu textul exact din static - vezi fallback-urile
 * din front-page.php, care trebuie să rămână identice.
 *
 * @package academia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function academia_register_home_fields() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	$page    = get_page_by_path( 'acasa' );
	$page_id = $page ? $page->ID : 0;

	acf_add_local_field_group(
		array(
			'key'      => 'group_academia_home',
			'title'    => __( 'Pagina: Acasă', 'academia' ),
			'location' => array(
				array(
					array(
						'param'    => 'page',
						'operator' => '==',
						'value'    => $page_id,
					),
				),
			),
			'menu_order' => 0,
			'position'   => 'normal',
			'style'      => 'default',
			'fields'     => array(

				/* ---------------------------------------------------------
				 * 1. HERO
				 * ------------------------------------------------------- */
				array(
					'key'       => 'field_academia_home_tab_hero',
					'label'     => __( '1. Hero', 'academia' ),
					'type'      => 'tab',
					'name'      => '',
					'placement' => 'top',
				),
				array(
					'key'           => 'field_academia_home_section_hero_on',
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
					'key'          => 'field_academia_home_hero_eyebrow',
					'label'        => __( 'Eyebrow (text mic, de mână)', 'academia' ),
					'name'         => 'hero_eyebrow',
					'type'         => 'text',
					'instructions' => __( 'Apare deasupra titlului principal, cu scris de mână portocaliu.', 'academia' ),
					
				),
				array(
					'key'          => 'field_academia_home_hero_title',
					'label'        => __( 'Titlu principal (H1)', 'academia' ),
					'name'         => 'hero_title',
					'type'         => 'text',
					'instructions' => __( 'Singurul H1 al paginii. Ține-l scurt, e primul lucru citit.', 'academia' ),
					
				),
				array(
					'key'          => 'field_academia_home_hero_lead',
					'label'        => __( 'Text sub titlu', 'academia' ),
					'name'         => 'hero_lead',
					'type'         => 'textarea',
					'rows'         => 2,
					
				),
				array(
					'key'          => 'field_academia_home_hero_cta',
					'label'        => __( 'Text buton CTA', 'academia' ),
					'name'         => 'hero_cta',
					'type'         => 'text',
					'instructions' => __( 'Butonul principal din hero, duce la pagina de contact.', 'academia' ),
					
				),
				array(
					'key'          => 'field_academia_home_hero_trust',
					'label'        => __( 'Linie de încredere, sub buton', 'academia' ),
					'name'         => 'hero_trust',
					'type'         => 'text',
					
				),
				array(
					'key'          => 'field_academia_home_hero_alt',
					'label'        => __( 'Fotografie - text alternativ', 'academia' ),
					'name'         => 'hero_alt',
					'type'         => 'text',
					'instructions' => __( 'Descrierea fotografiei de fundal, pentru cititoarele de ecran.', 'academia' ),
					
				),
				array(
					'key'           => 'field_academia_home_hero_photo',
					'label'         => __( 'Fotografie - înlocuire', 'academia' ),
					'name'          => 'hero_photo',
					'type'          => 'image',
					'instructions'  => __( 'Opțional. Dacă încarci o fotografie, ea înlocuiește fotografia implicită de temă. Las-o goală ca să rămână fotografia aprobată.', 'academia' ),
					'return_format' => 'id',
					'preview_size'  => 'medium',
				),

				/* ---------------------------------------------------------
				 * 2. CIFRE / DOVEZI RAPIDE
				 * ------------------------------------------------------- */
				array(
					'key'       => 'field_academia_home_tab_numbers',
					'label'     => __( '2. Cifre', 'academia' ),
					'type'      => 'tab',
					'name'      => '',
					'placement' => 'top',
				),
				array(
					'key'           => 'field_academia_home_section_numbers_on',
					'label'         => __( 'Afișează secțiunea', 'academia' ),
					'name'          => 'section_numbers_on',
					'type'          => 'true_false',
					'instructions'  => __( 'Oprit = secțiunea nu apare pe site. Textele rămân salvate.', 'academia' ),
					'ui'            => 1,
					'ui_on_text'    => __( 'Publicată', 'academia' ),
					'ui_off_text'   => __( 'Ascunsă', 'academia' ),
					'default_value' => 1,
				),
				array(
					'key'          => 'field_academia_home_numbers_label',
					'label'        => __( 'Etichetă secțiune', 'academia' ),
					'name'         => 'numbers_label',
					'type'         => 'text',
					
				),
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
						array(
							'key'          => 'field_academia_home_stat_value',
							'label'        => __( 'Valoare', 'academia' ),
							'name'         => 'value',
							'type'         => 'text',
							'instructions' => __( 'Ex.: 100+ sau 10<small>ani</small>.', 'academia' ),
						),
						array(
							'key'   => 'field_academia_home_stat_label',
							'label' => __( 'Etichetă', 'academia' ),
							'name'  => 'label',
							'type'  => 'text',
						),
					),
					
				),

				/* ---------------------------------------------------------
				 * 3. OBIECTIVUL TĂU
				 * ------------------------------------------------------- */
				array(
					'key'       => 'field_academia_home_tab_goal',
					'label'     => __( '3. Obiectivul tău', 'academia' ),
					'type'      => 'tab',
					'name'      => '',
					'placement' => 'top',
				),
				array(
					'key'           => 'field_academia_home_section_goal_on',
					'label'         => __( 'Afișează secțiunea', 'academia' ),
					'name'          => 'section_goal_on',
					'type'          => 'true_false',
					'instructions'  => __( 'Oprit = secțiunea nu apare pe site. Textele rămân salvate.', 'academia' ),
					'ui'            => 1,
					'ui_on_text'    => __( 'Publicată', 'academia' ),
					'ui_off_text'   => __( 'Ascunsă', 'academia' ),
					'default_value' => 1,
				),
				array(
					'key'          => 'field_academia_home_goal_label',
					'label'        => __( 'Etichetă secțiune', 'academia' ),
					'name'         => 'goal_label',
					'type'         => 'text',
					
				),
				array(
					'key'          => 'field_academia_home_goal_title',
					'label'        => __( 'Titlu (H2)', 'academia' ),
					'name'         => 'goal_title',
					'type'         => 'text',
					
				),
				array(
					'key'          => 'field_academia_home_goal_intro',
					'label'        => __( 'Paragraf introductiv', 'academia' ),
					'name'         => 'goal_intro',
					'type'         => 'textarea',
					'rows'         => 2,
					
				),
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
						array(
							'key'   => 'field_academia_home_goal_item_title',
							'label' => __( 'Titlu (bold)', 'academia' ),
							'name'  => 'title',
							'type'  => 'text',
						),
						array(
							'key'   => 'field_academia_home_goal_item_text',
							'label' => __( 'Text', 'academia' ),
							'name'  => 'text',
							'type'  => 'text',
						),
					),
					
				),
				array(
					'key'          => 'field_academia_home_goal_hand',
					'label'        => __( 'Notă de mână', 'academia' ),
					'name'         => 'goal_hand',
					'type'         => 'text',
					
				),
				array(
					'key'          => 'field_academia_home_goal_alt',
					'label'        => __( 'Fotografie - text alternativ', 'academia' ),
					'name'         => 'goal_alt',
					'type'         => 'text',
					
				),
				array(
					'key'           => 'field_academia_home_goal_photo',
					'label'         => __( 'Fotografie - înlocuire', 'academia' ),
					'name'          => 'goal_photo',
					'type'          => 'image',
					'instructions'  => __( 'Opțional. Las-o goală ca să rămână fotografia aprobată.', 'academia' ),
					'return_format' => 'id',
					'preview_size'  => 'medium',
				),

				/* ---------------------------------------------------------
				 * 4. ALEGE-ȚI DRUMUL
				 * ------------------------------------------------------- */
				array(
					'key'       => 'field_academia_home_tab_paths',
					'label'     => __( '4. Alege-ți drumul', 'academia' ),
					'type'      => 'tab',
					'name'      => '',
					'placement' => 'top',
				),
				array(
					'key'           => 'field_academia_home_section_paths_on',
					'label'         => __( 'Afișează secțiunea', 'academia' ),
					'name'          => 'section_paths_on',
					'type'          => 'true_false',
					'instructions'  => __( 'Oprit = secțiunea nu apare pe site. Textele rămân salvate.', 'academia' ),
					'ui'            => 1,
					'ui_on_text'    => __( 'Publicată', 'academia' ),
					'ui_off_text'   => __( 'Ascunsă', 'academia' ),
					'default_value' => 1,
				),
				array(
					'key'          => 'field_academia_home_paths_label',
					'label'        => __( 'Etichetă secțiune', 'academia' ),
					'name'         => 'paths_label',
					'type'         => 'text',
					
				),
				array(
					'key'          => 'field_academia_home_paths_title',
					'label'        => __( 'Titlu (H2)', 'academia' ),
					'name'         => 'paths_title',
					'type'         => 'text',
					
				),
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
						array(
							'key'   => 'field_academia_home_path_title',
							'label' => __( 'Titlu', 'academia' ),
							'name'  => 'title',
							'type'  => 'text',
						),
						array(
							'key'   => 'field_academia_home_path_text',
							'label' => __( 'Descriere', 'academia' ),
							'name'  => 'text',
							'type'  => 'text',
						),
						array(
							'key'   => 'field_academia_home_path_cta_label',
							'label' => __( 'Text link', 'academia' ),
							'name'  => 'cta_label',
							'type'  => 'text',
						),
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
				array(
					'key'       => 'field_academia_home_tab_coach',
					'label'     => __( '5. Antrenoarea', 'academia' ),
					'type'      => 'tab',
					'name'      => '',
					'placement' => 'top',
				),
				array(
					'key'           => 'field_academia_home_section_coach_on',
					'label'         => __( 'Afișează secțiunea', 'academia' ),
					'name'          => 'section_coach_on',
					'type'          => 'true_false',
					'instructions'  => __( 'Oprit = secțiunea nu apare pe site. Textele rămân salvate.', 'academia' ),
					'ui'            => 1,
					'ui_on_text'    => __( 'Publicată', 'academia' ),
					'ui_off_text'   => __( 'Ascunsă', 'academia' ),
					'default_value' => 1,
				),
				array(
					'key'          => 'field_academia_home_coach_label',
					'label'        => __( 'Etichetă secțiune', 'academia' ),
					'name'         => 'coach_label',
					'type'         => 'text',
					
				),
				array(
					'key'          => 'field_academia_home_coach_title',
					'label'        => __( 'Titlu (H2)', 'academia' ),
					'name'         => 'coach_title',
					'type'         => 'text',
					
				),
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
						array(
							'key'           => 'field_academia_home_coach_photo',
							'label'         => __( 'Fotografie - înlocuire', 'academia' ),
							'name'          => 'photo',
							'type'          => 'image',
							'instructions'  => __( 'Opțional pentru primul rând (rămâne fotografia aprobată a Denisei). Obligatorie pentru orice rând nou.', 'academia' ),
							'return_format' => 'id',
							'preview_size'  => 'medium',
						),
						array(
							'key'   => 'field_academia_home_coach_photo_alt',
							'label' => __( 'Fotografie - text alternativ', 'academia' ),
							'name'  => 'photo_alt',
							'type'  => 'text',
						),
						array(
							'key'   => 'field_academia_home_coach_name',
							'label' => __( 'Nume', 'academia' ),
							'name'  => 'name',
							'type'  => 'text',
						),
						array(
							'key'   => 'field_academia_home_coach_line',
							'label' => __( 'Linie scurtă, sub nume', 'academia' ),
							'name'  => 'line',
							'type'  => 'text',
						),
						array(
							'key'   => 'field_academia_home_coach_bio',
							'label' => __( 'Bio', 'academia' ),
							'name'  => 'bio',
							'type'  => 'textarea',
							'rows'  => 3,
						),
						array(
							'key'          => 'field_academia_home_coach_credentials',
							'label'        => __( 'Repere (acreditări)', 'academia' ),
							'name'         => 'credentials',
							'type'         => 'repeater',
							'layout'       => 'table',
							'button_label' => __( 'Adaugă un reper', 'academia' ),
							'min'          => 1,
							'sub_fields'   => array(
								array(
									'key'   => 'field_academia_home_coach_credential_text',
									'label' => __( 'Text', 'academia' ),
									'name'  => 'text',
									'type'  => 'text',
								),
							),
						),
						array(
							'key'   => 'field_academia_home_coach_link_label',
							'label' => __( 'Text link', 'academia' ),
							'name'  => 'link_label',
							'type'  => 'text',
						),
						array(
							'key'          => 'field_academia_home_coach_link_target',
							'label'        => __( 'Pagina spre care duce linkul', 'academia' ),
							'name'         => 'link_target',
							'type'         => 'select',
							'choices'      => array(
								'despre-denisa' => __( 'Despre Denisa', 'academia' ),
							),
						),
					),
					
				),

				/* ---------------------------------------------------------
				 * 6. CUM FUNCȚIONEAZĂ
				 * ------------------------------------------------------- */
				array(
					'key'       => 'field_academia_home_tab_steps',
					'label'     => __( '6. Cum funcționează', 'academia' ),
					'type'      => 'tab',
					'name'      => '',
					'placement' => 'top',
				),
				array(
					'key'           => 'field_academia_home_section_steps_on',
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
					'key'          => 'field_academia_home_steps_label',
					'label'        => __( 'Etichetă secțiune', 'academia' ),
					'name'         => 'steps_label',
					'type'         => 'text',
					
				),
				array(
					'key'          => 'field_academia_home_steps_title',
					'label'        => __( 'Titlu (H2)', 'academia' ),
					'name'         => 'steps_title',
					'type'         => 'text',
					
				),
				array(
					'key'          => 'field_academia_home_steps_intro',
					'label'        => __( 'Paragraf introductiv', 'academia' ),
					'name'         => 'steps_intro',
					'type'         => 'text',
					
				),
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
						array(
							'key'   => 'field_academia_home_step_title',
							'label' => __( 'Titlu', 'academia' ),
							'name'  => 'title',
							'type'  => 'text',
						),
						array(
							'key'   => 'field_academia_home_step_text',
							'label' => __( 'Text', 'academia' ),
							'name'  => 'text',
							'type'  => 'text',
						),
					),
					
				),
				array(
					'key'          => 'field_academia_home_steps_cta',
					'label'        => __( 'Text buton CTA', 'academia' ),
					'name'         => 'steps_cta',
					'type'         => 'text',
					
				),
				array(
					'key'          => 'field_academia_home_steps_note',
					'label'        => __( 'Text mic, lângă buton', 'academia' ),
					'name'         => 'steps_note',
					'type'         => 'text',
					
				),

				/* ---------------------------------------------------------
				 * 7. CE PRIMEȘTI + PLAN EXEMPLU
				 * ------------------------------------------------------- */
				array(
					'key'       => 'field_academia_home_tab_offer',
					'label'     => __( '7. Ce primești + plan exemplu', 'academia' ),
					'type'      => 'tab',
					'name'      => '',
					'placement' => 'top',
				),
				array(
					'key'           => 'field_academia_home_section_offer_on',
					'label'         => __( 'Afișează secțiunea', 'academia' ),
					'name'          => 'section_offer_on',
					'type'          => 'true_false',
					'instructions'  => __( 'Oprit = secțiunea nu apare pe site. Textele rămân salvate.', 'academia' ),
					'ui'            => 1,
					'ui_on_text'    => __( 'Publicată', 'academia' ),
					'ui_off_text'   => __( 'Ascunsă', 'academia' ),
					'default_value' => 1,
				),
				array(
					'key'          => 'field_academia_home_offer_label',
					'label'        => __( 'Etichetă secțiune', 'academia' ),
					'name'         => 'offer_label',
					'type'         => 'text',
					
				),
				array(
					'key'          => 'field_academia_home_offer_title',
					'label'        => __( 'Titlu (H2)', 'academia' ),
					'name'         => 'offer_title',
					'type'         => 'text',
					
				),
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
						array(
							'key'   => 'field_academia_home_offer_item_title',
							'label' => __( 'Titlu', 'academia' ),
							'name'  => 'title',
							'type'  => 'text',
						),
						array(
							'key'   => 'field_academia_home_offer_item_text',
							'label' => __( 'Explicație, text mic', 'academia' ),
							'name'  => 'text',
							'type'  => 'text',
						),
					),
					
				),
				array(
					'key'          => 'field_academia_home_offer_cta',
					'label'        => __( 'Text buton CTA', 'academia' ),
					'name'         => 'offer_cta',
					'type'         => 'text',
					
				),
				array(
					'key'          => 'field_academia_home_plan_badge',
					'label'        => __( 'Fișa planului - insignă', 'academia' ),
					'name'         => 'plan_badge',
					'type'         => 'text',
					
				),
				array(
					'key'          => 'field_academia_home_plan_title',
					'label'        => __( 'Fișa planului - titlu', 'academia' ),
					'name'         => 'plan_title',
					'type'         => 'text',
					
				),
				array(
					'key'          => 'field_academia_home_plan_meta',
					'label'        => __( 'Fișa planului - rândul de sub titlu', 'academia' ),
					'name'         => 'plan_meta',
					'type'         => 'text',
					
				),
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
						array(
							'key'   => 'field_academia_home_plan_row_day',
							'label' => __( 'Zi', 'academia' ),
							'name'  => 'day',
							'type'  => 'text',
						),
						array(
							'key'   => 'field_academia_home_plan_row_activity',
							'label' => __( 'Activitate', 'academia' ),
							'name'  => 'activity',
							'type'  => 'text',
						),
						array(
							'key'   => 'field_academia_home_plan_row_duration',
							'label' => __( 'Durată', 'academia' ),
							'name'  => 'duration',
							'type'  => 'text',
						),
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
				array(
					'key'          => 'field_academia_home_plan_note',
					'label'        => __( 'Fișa planului - notă', 'academia' ),
					'name'         => 'plan_note',
					'type'         => 'textarea',
					'rows'         => 2,
					'instructions' => __( 'DE COMPLETAT ÎNAINTE DE LANSARE: locul marcat [...] trebuie înlocuit cu un plan real, anonimizat. Nu șterge placeholderul.', 'academia' ),
					
				),

				/* ---------------------------------------------------------
				 * 8. POVEȘTILE ALERGĂTORILOR
				 * ------------------------------------------------------- */
				array(
					'key'       => 'field_academia_home_tab_stories',
					'label'     => __( '8. Poveștile alergătorilor', 'academia' ),
					'type'      => 'tab',
					'name'      => '',
					'placement' => 'top',
				),
				array(
					'key'           => 'field_academia_home_section_stories_on',
					'label'         => __( 'Afișează secțiunea', 'academia' ),
					'name'          => 'section_stories_on',
					'type'          => 'true_false',
					'instructions'  => __( 'Oprit = secțiunea nu apare pe site. Textele rămân salvate.', 'academia' ),
					'ui'            => 1,
					'ui_on_text'    => __( 'Publicată', 'academia' ),
					'ui_off_text'   => __( 'Ascunsă', 'academia' ),
					'default_value' => 1,
				),
				array(
					'key'          => 'field_academia_home_stories_label',
					'label'        => __( 'Etichetă secțiune', 'academia' ),
					'name'         => 'stories_label',
					'type'         => 'text',
					
				),
				array(
					'key'          => 'field_academia_home_stories_title',
					'label'        => __( 'Titlu (H2)', 'academia' ),
					'name'         => 'stories_title',
					'type'         => 'text',
					
				),
				array(
					'key'          => 'field_academia_home_stories_intro',
					'label'        => __( 'Paragraf introductiv', 'academia' ),
					'name'         => 'stories_intro',
					'type'         => 'text',
					
				),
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
						array(
							'key'   => 'field_academia_home_story_quote',
							'label' => __( 'Citat (verbatim)', 'academia' ),
							'name'  => 'quote',
							'type'  => 'textarea',
							'rows'  => 4,
						),
						array(
							'key'   => 'field_academia_home_story_name',
							'label' => __( 'Nume', 'academia' ),
							'name'  => 'name',
							'type'  => 'text',
						),
					),
					
				),
				array(
					'key'          => 'field_academia_home_stories_cta',
					'label'        => __( 'Text buton CTA', 'academia' ),
					'name'         => 'stories_cta',
					'type'         => 'text',
					
				),
				array(
					'key'          => 'field_academia_home_stories_link_label',
					'label'        => __( 'Text link spre comunitate', 'academia' ),
					'name'         => 'stories_link_label',
					'type'         => 'text',
					
				),

				/* ---------------------------------------------------------
				 * 9. COMUNITATEA
				 * ------------------------------------------------------- */
				array(
					'key'       => 'field_academia_home_tab_community',
					'label'     => __( '9. Comunitatea', 'academia' ),
					'type'      => 'tab',
					'name'      => '',
					'placement' => 'top',
				),
				array(
					'key'           => 'field_academia_home_section_community_on',
					'label'         => __( 'Afișează secțiunea', 'academia' ),
					'name'          => 'section_community_on',
					'type'          => 'true_false',
					'instructions'  => __( 'Oprit = secțiunea nu apare pe site. Textele rămân salvate.', 'academia' ),
					'ui'            => 1,
					'ui_on_text'    => __( 'Publicată', 'academia' ),
					'ui_off_text'   => __( 'Ascunsă', 'academia' ),
					'default_value' => 1,
				),
				array(
					'key'          => 'field_academia_home_community_label',
					'label'        => __( 'Etichetă secțiune', 'academia' ),
					'name'         => 'community_label',
					'type'         => 'text',
					
				),
				array(
					'key'          => 'field_academia_home_community_title',
					'label'        => __( 'Titlu (H2)', 'academia' ),
					'name'         => 'community_title',
					'type'         => 'text',
					
				),
				array(
					'key'          => 'field_academia_home_community_text',
					'label'        => __( 'Paragraf', 'academia' ),
					'name'         => 'community_text',
					'type'         => 'textarea',
					'rows'         => 2,
					'instructions' => __( 'Câteva propoziții despre comunitate. Fără ieșiri de grup programate și fără WhatsApp.', 'academia' ),
					
				),
				array(
					'key'          => 'field_academia_home_community_alt',
					'label'        => __( 'Banner - text alternativ', 'academia' ),
					'name'         => 'community_alt',
					'type'         => 'text',
					
				),
				array(
					'key'           => 'field_academia_home_community_photo',
					'label'         => __( 'Banner - fotografie, înlocuire', 'academia' ),
					'name'          => 'community_photo',
					'type'          => 'image',
					'instructions'  => __( 'Opțional. Las-o goală ca să rămână fotografia aprobată.', 'academia' ),
					'return_format' => 'id',
					'preview_size'  => 'medium',
				),
				array(
					'key'          => 'field_academia_home_community_link_label',
					'label'        => __( 'Text link spre comunitate', 'academia' ),
					'name'         => 'community_link_label',
					'type'         => 'text',
					
				),

				/* ---------------------------------------------------------
				 * 10. PREȚ ȘI GARANȚIE
				 * ------------------------------------------------------- */
				array(
					'key'       => 'field_academia_home_tab_price',
					'label'     => __( '10. Preț și garanție', 'academia' ),
					'type'      => 'tab',
					'name'      => '',
					'placement' => 'top',
				),
				array(
					'key'           => 'field_academia_home_section_price_on',
					'label'         => __( 'Afișează secțiunea', 'academia' ),
					'name'          => 'section_price_on',
					'type'          => 'true_false',
					'instructions'  => __( 'Oprit = secțiunea nu apare pe site. Textele rămân salvate.', 'academia' ),
					'ui'            => 1,
					'ui_on_text'    => __( 'Publicată', 'academia' ),
					'ui_off_text'   => __( 'Ascunsă', 'academia' ),
					'default_value' => 1,
				),
				array(
					'key'          => 'field_academia_home_price_label',
					'label'        => __( 'Etichetă secțiune', 'academia' ),
					'name'         => 'price_label',
					'type'         => 'text',
					
				),
				array(
					'key'          => 'field_academia_home_price_title',
					'label'        => __( 'Titlu (H2)', 'academia' ),
					'name'         => 'price_title',
					'type'         => 'text',
					
				),
				array(
					'key'          => 'field_academia_home_price_intro',
					'label'        => __( 'Paragraf', 'academia' ),
					'name'         => 'price_intro',
					'type'         => 'text',
					
				),
				array(
					'key'          => 'field_academia_home_price_from',
					'label'        => __( 'Notă sub preț', 'academia' ),
					'name'         => 'price_from',
					'type'         => 'text',
					'instructions' => __( 'Opțional. Ex.: *la plata în avans pe 12 luni', 'academia' ),
				),
				array(
					'key'          => 'field_academia_home_price_lead',
					'label'        => __( 'Înaintea sumei', 'academia' ),
					'name'         => 'price_lead',
					'type'         => 'text',
					'instructions' => __( 'Opțional. Apare înaintea cifrei, la aceeași mărime cu unitatea. Ex.: De la', 'academia' ),
				),
				array(
					'key'          => 'field_academia_home_price_amount',
					'label'        => __( 'Preț - sumă', 'academia' ),
					'name'         => 'price_amount',
					'type'         => 'text',
					'instructions' => __( 'Doar cifra afișată lângă unitate.', 'academia' ),
					
				),
				array(
					'key'          => 'field_academia_home_price_unit',
					'label'        => __( 'Preț - unitate', 'academia' ),
					'name'         => 'price_unit',
					'type'         => 'text',
					
				),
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
						array(
							'key'   => 'field_academia_home_price_item_text',
							'label' => __( 'Text', 'academia' ),
							'name'  => 'text',
							'type'  => 'text',
						),
					),
					
				),
				array(
					'key'          => 'field_academia_home_price_cta',
					'label'        => __( 'Text buton principal (planuri)', 'academia' ),
					'name'         => 'price_cta',
					'type'         => 'text',
					
				),
				array(
					'key'          => 'field_academia_home_price_more_label',
					'label'        => __( 'Text link alternativ (contact)', 'academia' ),
					'name'         => 'price_more_label',
					'type'         => 'text',
					
				),

				/* ---------------------------------------------------------
				 * 11. FAQ
				 * ------------------------------------------------------- */
				array(
					'key'       => 'field_academia_home_tab_faq',
					'label'     => __( '11. FAQ', 'academia' ),
					'type'      => 'tab',
					'name'      => '',
					'placement' => 'top',
				),
				array(
					'key'           => 'field_academia_home_section_faq_on',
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
					'key'          => 'field_academia_home_faq_label',
					'label'        => __( 'Etichetă secțiune', 'academia' ),
					'name'         => 'faq_label',
					'type'         => 'text',
					
				),
				array(
					'key'          => 'field_academia_home_faq_title',
					'label'        => __( 'Titlu (H2)', 'academia' ),
					'name'         => 'faq_title',
					'type'         => 'text',
					
				),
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
						array(
							'key'   => 'field_academia_home_faq_question',
							'label' => __( 'Întrebare', 'academia' ),
							'name'  => 'question',
							'type'  => 'text',
						),
						array(
							'key'          => 'field_academia_home_faq_answer',
							'label'        => __( 'Răspuns', 'academia' ),
							'name'         => 'answer',
							'type'         => 'textarea',
							'rows'         => 3,
							'instructions' => __( 'Poți folosi "planuri-de-antrenament.html" ca text de link către pagina de planuri - e înlocuit automat cu adresa reală.', 'academia' ),
						),
					),
					
				),

				/* ---------------------------------------------------------
				 * 12. CTA FINAL
				 * ------------------------------------------------------- */
				array(
					'key'       => 'field_academia_home_tab_final',
					'label'     => __( '12. CTA final', 'academia' ),
					'type'      => 'tab',
					'name'      => '',
					'placement' => 'top',
				),
				array(
					'key'           => 'field_academia_home_section_final_on',
					'label'         => __( 'Afișează secțiunea', 'academia' ),
					'name'          => 'section_final_on',
					'type'          => 'true_false',
					'instructions'  => __( 'Oprit = secțiunea nu apare pe site. Textele rămân salvate.', 'academia' ),
					'ui'            => 1,
					'ui_on_text'    => __( 'Publicată', 'academia' ),
					'ui_off_text'   => __( 'Ascunsă', 'academia' ),
					'default_value' => 1,
				),
				array(
					'key'          => 'field_academia_home_final_label',
					'label'        => __( 'Etichetă secțiune', 'academia' ),
					'name'         => 'final_label',
					'type'         => 'text',
					
				),
				array(
					'key'          => 'field_academia_home_final_title',
					'label'        => __( 'Titlu (H2)', 'academia' ),
					'name'         => 'final_title',
					'type'         => 'text',
					
				),
				array(
					'key'          => 'field_academia_home_final_lead',
					'label'        => __( 'Text sub titlu', 'academia' ),
					'name'         => 'final_lead',
					'type'         => 'textarea',
					'rows'         => 2,
					
				),
				array(
					'key'          => 'field_academia_home_final_cta',
					'label'        => __( 'Text buton CTA', 'academia' ),
					'name'         => 'final_cta',
					'type'         => 'text',
					
				),
				array(
					'key'          => 'field_academia_home_final_hand',
					'label'        => __( 'Notă de mână, lângă buton', 'academia' ),
					'name'         => 'final_hand',
					'type'         => 'text',
					
				),
			),
		)
	);
}
add_action( 'acf/init', 'academia_register_home_fields' );
