<?php
/**
 * Câmpurile editabile ale paginii „Despre Denisa".
 *
 * Proprietate: agent „despre" - vezi site-nou/WP-CONTRACT.md §1.
 * Fiecare `default_value` e textul exact din site-nou/htdocs/despre-denisa.html;
 * șablonul (page-despre-denisa.php) are același text ca fallback, ca pagina să
 * randeze identic și cu baza de date golită.
 *
 * @package academia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'acf_add_local_field_group' ) ) {
	return;
}

$academia_despre_page = get_page_by_path( 'despre-denisa' );
$academia_despre_id   = $academia_despre_page ? $academia_despre_page->ID : 0;

acf_add_local_field_group(
	array(
		'key'      => 'group_academia_despre',
		'title'    => __( 'Pagina: Despre Denisa', 'academia' ),
		'location' => array(
			array(
				array(
					'param'    => 'page',
					'operator' => '==',
					'value'    => $academia_despre_id,
				),
			),
		),
		'menu_order' => 0,
		'position'   => 'normal',
		'style'      => 'default',
		'fields'     => array(

			// 1. HERO.
			array(
				'key'       => 'field_academia_despre_tab_hero',
				'label'     => __( '1. Hero', 'academia' ),
				'type'      => 'tab',
				'name'      => '',
				'placement' => 'top',
			),
			array(
				'key'           => 'field_academia_despre_section_hero_on',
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
				'key'          => 'field_academia_despre_hero_eyebrow',
				'label'        => __( 'Hero - etichetă mică', 'academia' ),
				'name'         => 'hero_eyebrow',
				'type'         => 'text',
				'instructions' => __( 'Textul scris de mână, portocaliu, peste titlu.', 'academia' ),
				
			),
			array(
				'key'          => 'field_academia_despre_hero_title',
				'label'        => __( 'Hero - titlu', 'academia' ),
				'name'         => 'hero_title',
				'type'         => 'text',
				'instructions' => __( 'Titlul principal (H1) al paginii.', 'academia' ),
				
			),
			array(
				'key'          => 'field_academia_despre_hero_lead',
				'label'        => __( 'Hero - paragraf introductiv', 'academia' ),
				'name'         => 'hero_lead',
				'type'         => 'textarea',
				'rows'         => 3,
				'instructions' => __( 'Paragraful mare de sub titlu. Poate conține titlul confirmat „campioană mondială" - nu inventa alte titluri.', 'academia' ),
				
			),
			array(
				'key'          => 'field_academia_despre_hero_cta',
				'label'        => __( 'Hero - text buton', 'academia' ),
				'name'         => 'hero_cta',
				'type'         => 'text',
				'instructions' => __( 'Textul de pe butonul principal din hero.', 'academia' ),
				
			),
			array(
				'key'          => 'field_academia_despre_hero_trust',
				'label'        => __( 'Hero - rând de încredere', 'academia' ),
				'name'         => 'hero_trust',
				'type'         => 'text',
				'instructions' => __( 'Rândul mic de sub buton, lângă CTA.', 'academia' ),
				
			),
			array(
				'key'           => 'field_academia_despre_hero_alt',
				'label'         => __( 'Fotografie de fundal - text alternativ', 'academia' ),
				'name'          => 'hero_alt',
				'type'          => 'text',
				'instructions'  => __( 'Descrie fotografia de fundal din hero, pentru cititoarele de ecran. Rescrie-o când schimbi fotografia - descrierea veche nu mai e corectă.', 'academia' ),
				
			),
			array(
				'key'           => 'field_academia_despre_hero_photo',
				'label'         => __( 'Fotografie de fundal - înlocuire', 'academia' ),
				'name'          => 'hero_photo',
				'type'          => 'image',
				'instructions'  => __( 'Opțional. Dacă încarci o fotografie, ea înlocuiește fotografia implicită de temă din fundalul hero-ului. Las-o goală ca să rămână fotografia aprobată. Orizontală, de cel puțin 1600px lățime, altfel se va decupa.', 'academia' ),
				'return_format' => 'id',
				'preview_size'  => 'medium',
				'library'       => 'all',
			),

			// 2. DE UNDE PORNESC EU.
			array(
				'key'       => 'field_academia_despre_tab_origin',
				'label'     => __( '2. De unde pornesc eu', 'academia' ),
				'type'      => 'tab',
				'name'      => '',
				'placement' => 'top',
			),
			array(
				'key'           => 'field_academia_despre_section_origin_on',
				'label'         => __( 'Afișează secțiunea', 'academia' ),
				'name'          => 'section_origin_on',
				'type'          => 'true_false',
				'instructions'  => __( 'Oprit = secțiunea nu apare pe site. Textele rămân salvate.', 'academia' ),
				'ui'            => 1,
				'ui_on_text'    => __( 'Publicată', 'academia' ),
				'ui_off_text'   => __( 'Ascunsă', 'academia' ),
				'default_value' => 1,
			),
			array(
				'key'          => 'field_academia_despre_origin_label',
				'label'        => __( 'Etichetă secțiune', 'academia' ),
				'name'         => 'origin_label',
				'type'         => 'text',
				
			),
			array(
				'key'          => 'field_academia_despre_origin_title',
				'label'        => __( 'Titlu secțiune', 'academia' ),
				'name'         => 'origin_title',
				'type'         => 'text',
				
			),
			array(
				'key'          => 'field_academia_despre_origin_text',
				'label'        => __( 'Text', 'academia' ),
				'name'         => 'origin_text',
				'type'         => 'textarea',
				'rows'         => 5,
				'instructions' => __( 'Paragraful de poveste personală (origine, juniorat, mutarea la Brașov). Nu inventa date sau localități.', 'academia' ),
				
			),
			array(
				'key'          => 'field_academia_despre_origin_quote',
				'label'        => __( 'Citat manuscris', 'academia' ),
				'name'         => 'origin_quote',
				'type'         => 'text',
				'instructions' => __( 'Citatul scris de mână, cu ghilimele românești „…”. Un citat între ghilimele trebuie să fie cuvânt cu cuvânt din sursă - nu reformula.', 'academia' ),
				
			),

			// 3. CE SPUN REZULTATELE.
			array(
				'key'       => 'field_academia_despre_tab_results',
				'label'     => __( '3. Ce spun rezultatele', 'academia' ),
				'type'      => 'tab',
				'name'      => '',
				'placement' => 'top',
			),
			array(
				'key'           => 'field_academia_despre_section_results_on',
				'label'         => __( 'Afișează secțiunea', 'academia' ),
				'name'          => 'section_results_on',
				'type'          => 'true_false',
				'instructions'  => __( 'Oprit = secțiunea nu apare pe site. Textele rămân salvate.', 'academia' ),
				'ui'            => 1,
				'ui_on_text'    => __( 'Publicată', 'academia' ),
				'ui_off_text'   => __( 'Ascunsă', 'academia' ),
				'default_value' => 1,
			),
			array(
				'key'          => 'field_academia_despre_results_label',
				'label'        => __( 'Etichetă secțiune', 'academia' ),
				'name'         => 'results_label',
				'type'         => 'text',
				
			),
			array(
				'key'          => 'field_academia_despre_results_title',
				'label'        => __( 'Titlu secțiune', 'academia' ),
				'name'         => 'results_title',
				'type'         => 'text',
				
			),
			array(
				'key'          => 'field_academia_despre_results_intro',
				'label'        => __( 'Intro', 'academia' ),
				'name'         => 'results_intro',
				'type'         => 'text',
				
			),
			array(
				'key'          => 'field_academia_despre_results_list',
				'label'        => __( 'Palmares - lista de rezultate', 'academia' ),
				'name'         => 'results_list',
				'type'         => 'repeater',
				'layout'       => 'table',
				'min'          => 6,
				'max'          => 6,
				'button_label' => __( 'Adaugă rezultat', 'academia' ),
				'instructions' => __( 'Sursa unică: tabelul „Realizări” de pe ro.wikipedia.org/wiki/Denisa_Dragomir. Copiază medaliile și locurile exact ca acolo - nu inventa, nu adăuga și nu elimina rezultate (de exemplu, Skyrunner World Series 2021 nu apare în tabelul Wikipedia și nu trebuie adăugat). Sunt exact 6 rânduri, în ordinea din static.', 'academia' ),
				'sub_fields'   => array(
					array(
						'key'   => 'field_academia_despre_results_list_text',
						'label' => __( 'Rezultat', 'academia' ),
						'name'  => 'text',
						'type'  => 'text',
					),
				),
				
			),
			array(
				'key'           => 'field_academia_despre_results_inima_alt',
				'label'         => __( 'Fotografie 1 (gest de inimă) - text alternativ', 'academia' ),
				'name'          => 'results_inima_alt',
				'type'          => 'text',
				'instructions'  => __( 'Descrie prima fotografie din palmares, pentru cititoarele de ecran. Rescrie-o când schimbi fotografia - descrierea veche nu mai e corectă.', 'academia' ),
				
			),
			array(
				'key'           => 'field_academia_despre_results_inima_photo',
				'label'         => __( 'Fotografie 1 (gest de inimă) - înlocuire', 'academia' ),
				'name'          => 'results_inima_photo',
				'type'          => 'image',
				'instructions'  => __( 'Opțional. Dacă încarci o fotografie, ea înlocuiește prima fotografie implicită de temă din această secțiune. Las-o goală ca să rămână fotografia aprobată. Portret, apropiat de proporția 4:5, altfel se va decupa.', 'academia' ),
				'return_format' => 'id',
				'preview_size'  => 'medium',
				'library'       => 'all',
			),
			array(
				'key'           => 'field_academia_despre_results_sosire_alt',
				'label'         => __( 'Fotografie 2 (linia de sosire) - text alternativ', 'academia' ),
				'name'          => 'results_sosire_alt',
				'type'          => 'text',
				'instructions'  => __( 'Descrie a doua fotografie din palmares, pentru cititoarele de ecran. Rescrie-o când schimbi fotografia - descrierea veche nu mai e corectă.', 'academia' ),
				
			),
			array(
				'key'           => 'field_academia_despre_results_sosire_photo',
				'label'         => __( 'Fotografie 2 (linia de sosire) - înlocuire', 'academia' ),
				'name'          => 'results_sosire_photo',
				'type'          => 'image',
				'instructions'  => __( 'Opțional. Dacă încarci o fotografie, ea înlocuiește a doua fotografie implicită de temă din această secțiune. Las-o goală ca să rămână fotografia aprobată. Portret, apropiat de proporția 4:5, altfel se va decupa.', 'academia' ),
				'return_format' => 'id',
				'preview_size'  => 'medium',
				'library'       => 'all',
			),

			// 4. REVENIREA.
			array(
				'key'       => 'field_academia_despre_tab_return',
				'label'     => __( '4. Revenirea', 'academia' ),
				'type'      => 'tab',
				'name'      => '',
				'placement' => 'top',
			),
			array(
				'key'           => 'field_academia_despre_section_return_on',
				'label'         => __( 'Afișează secțiunea', 'academia' ),
				'name'          => 'section_return_on',
				'type'          => 'true_false',
				'instructions'  => __( 'Oprit = secțiunea nu apare pe site. Textele rămân salvate.', 'academia' ),
				'ui'            => 1,
				'ui_on_text'    => __( 'Publicată', 'academia' ),
				'ui_off_text'   => __( 'Ascunsă', 'academia' ),
				'default_value' => 1,
			),
			array(
				'key'          => 'field_academia_despre_return_label',
				'label'        => __( 'Etichetă secțiune', 'academia' ),
				'name'         => 'return_label',
				'type'         => 'text',
				
			),
			array(
				'key'          => 'field_academia_despre_return_title',
				'label'        => __( 'Titlu secțiune', 'academia' ),
				'name'         => 'return_title',
				'type'         => 'text',
				
			),
			array(
				'key'          => 'field_academia_despre_return_text_1',
				'label'        => __( 'Paragraf 1', 'academia' ),
				'name'         => 'return_text_1',
				'type'         => 'textarea',
				'rows'         => 4,
				'instructions' => __( 'Decizia clientului (2026-12-07): secțiunea publică povestea maternității, inclusiv numele fiicei, Ana Maria. Nu scoate numele.', 'academia' ),
				
			),
			array(
				'key'          => 'field_academia_despre_return_quote',
				'label'        => __( 'Citat pe fond întunecat', 'academia' ),
				'name'         => 'return_quote',
				'type'         => 'textarea',
				'rows'         => 3,
				'instructions' => __( 'Citat verbatim, verificat de orchestrator în sursă (sport.ro, 25 iunie 2025). E între ghilimele în pagină - nu modifica formularea; orice altă variantă despre maternitate rămâne NECONFIRMATĂ și nu se citează.', 'academia' ),
				
			),
			array(
				'key'          => 'field_academia_despre_return_text_2',
				'label'        => __( 'Paragraf 2', 'academia' ),
				'name'         => 'return_text_2',
				'type'         => 'textarea',
				'rows'         => 4,
				
			),
			array(
				'key'           => 'field_academia_despre_return_photo_alt',
				'label'         => __( 'Fotografie - text alternativ', 'academia' ),
				'name'          => 'return_photo_alt',
				'type'          => 'text',
				'instructions'  => __( 'Descrie fotografia de lângă acest text, pentru cititoarele de ecran. Rescrie-o când schimbi fotografia - descrierea veche nu mai e corectă.', 'academia' ),
				'default_value' => 'Denisa Dragomir, în siluetă, cu capul aplecat, luminată din spate într-o încăpere',
			),
			array(
				'key'           => 'field_academia_despre_return_photo',
				'label'         => __( 'Fotografie - înlocuire', 'academia' ),
				'name'          => 'return_photo',
				'type'          => 'image',
				'instructions'  => __( 'Opțional. Dacă încarci o fotografie, ea înlocuiește fotografia implicită de temă din această secțiune. Las-o goală ca să rămână fotografia aprobată. Portret, proporția 4:5, altfel se va decupa.', 'academia' ),
				'return_format' => 'id',
				'preview_size'  => 'medium',
				'library'       => 'all',
			),

			// 5. CUM ANTRENEZ.
			array(
				'key'       => 'field_academia_despre_tab_practice',
				'label'     => __( '5. Cum antrenez', 'academia' ),
				'type'      => 'tab',
				'name'      => '',
				'placement' => 'top',
			),
			array(
				'key'           => 'field_academia_despre_section_practice_on',
				'label'         => __( 'Afișează secțiunea', 'academia' ),
				'name'          => 'section_practice_on',
				'type'          => 'true_false',
				'instructions'  => __( 'Oprit = secțiunea nu apare pe site. Textele rămân salvate.', 'academia' ),
				'ui'            => 1,
				'ui_on_text'    => __( 'Publicată', 'academia' ),
				'ui_off_text'   => __( 'Ascunsă', 'academia' ),
				'default_value' => 1,
			),
			array(
				'key'          => 'field_academia_despre_practice_label',
				'label'        => __( 'Etichetă secțiune', 'academia' ),
				'name'         => 'practice_label',
				'type'         => 'text',
				
			),
			array(
				'key'          => 'field_academia_despre_practice_title',
				'label'        => __( 'Titlu secțiune', 'academia' ),
				'name'         => 'practice_title',
				'type'         => 'text',
				
			),
			array(
				'key'          => 'field_academia_despre_practice_text',
				'label'        => __( 'Text', 'academia' ),
				'name'         => 'practice_text',
				'type'         => 'textarea',
				'rows'         => 3,
				
			),
			array(
				'key'          => 'field_academia_despre_practice_quote',
				'label'        => __( 'Citat (chenar)', 'academia' ),
				'name'         => 'practice_quote',
				'type'         => 'textarea',
				'rows'         => 3,
				'instructions' => __( 'Citat adaptat ușor din verbatim (denisadragomir.ro/despre-mine). Păstrează grafia „dobîndite" exact așa - nu corecta ortografia unui citat.', 'academia' ),
				
			),
			array(
				'key'          => 'field_academia_despre_practice_note',
				'label'        => __( 'Notă manuscrisă', 'academia' ),
				'name'         => 'practice_note',
				'type'         => 'text',
				'instructions' => __( 'Textul scris de mână, portocaliu, de sub citat.', 'academia' ),
				
			),
			array(
				'key'           => 'field_academia_despre_practice_photo_alt',
				'label'         => __( 'Fotografie - text alternativ', 'academia' ),
				'name'          => 'practice_photo_alt',
				'type'          => 'text',
				'instructions'  => __( 'Descrie fotografia de lângă acest text, pentru cititoarele de ecran. Rescrie-o când schimbi fotografia - descrierea veche nu mai e corectă.', 'academia' ),
				
			),
			array(
				'key'           => 'field_academia_despre_practice_photo',
				'label'         => __( 'Fotografie - înlocuire', 'academia' ),
				'name'          => 'practice_photo',
				'type'          => 'image',
				'instructions'  => __( 'Opțional. Dacă încarci o fotografie, ea înlocuiește fotografia implicită de temă din această secțiune. Las-o goală ca să rămână fotografia aprobată. Portret, apropiat de proporția 4:5, altfel se va decupa.', 'academia' ),
				'return_format' => 'id',
				'preview_size'  => 'medium',
				'library'       => 'all',
			),

			// 6. CTA FINAL.
			array(
				'key'       => 'field_academia_despre_tab_cta',
				'label'     => __( '6. CTA final', 'academia' ),
				'type'      => 'tab',
				'name'      => '',
				'placement' => 'top',
			),
			array(
				'key'           => 'field_academia_despre_section_cta_on',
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
				'key'          => 'field_academia_despre_cta_label',
				'label'        => __( 'Etichetă secțiune', 'academia' ),
				'name'         => 'cta_label',
				'type'         => 'text',
				
			),
			array(
				'key'          => 'field_academia_despre_cta_title',
				'label'        => __( 'Titlu secțiune', 'academia' ),
				'name'         => 'cta_title',
				'type'         => 'text',
				
			),
			array(
				'key'          => 'field_academia_despre_cta_lead',
				'label'        => __( 'Paragraf', 'academia' ),
				'name'         => 'cta_lead',
				'type'         => 'textarea',
				'rows'         => 3,
				'instructions' => __( 'Nu publica aici durata, formatul sau cine răspunde la prima discuție - decizie client, 2026-12-08.', 'academia' ),
				
			),
			array(
				'key'          => 'field_academia_despre_cta_button',
				'label'        => __( 'Text buton', 'academia' ),
				'name'         => 'cta_button',
				'type'         => 'text',
				
			),
		),
	)
);
