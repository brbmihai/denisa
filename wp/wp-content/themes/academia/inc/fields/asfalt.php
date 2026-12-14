<?php
/**
 * Câmpurile paginii „Alergare pe asfalt" (page-alergare-pe-asfalt.php).
 *
 * Exemplele reale nu au text propriu: se aleg după nume dintre membrii paginii
 * Comunitate, ca citatul să rămână verbatim și într-un singur loc. Cardurile de
 * plan vin din pagina Planuri de antrenament; aici se alege doar care apar.
 *
 * @package academia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Tabul unei secțiuni și comutatorul ei „Afișează secțiunea".
 *
 * @param string $key   Cheia secțiunii (section_{$key}_on).
 * @param string $label Eticheta tabului.
 * @return array[]
 */
function academia_asfalt_section_fields( $key, $label ) {
	return array(
		array(
			'key'       => 'field_academia_asfalt_tab_' . $key,
			'label'     => $label,
			'type'      => 'tab',
			'name'      => '',
			'placement' => 'top',
		),
		array(
			'key'           => 'field_academia_asfalt_section_' . $key . '_on',
			'label'         => __( 'Afișează secțiunea', 'academia' ),
			'name'          => 'section_' . $key . '_on',
			'type'          => 'true_false',
			'instructions'  => __( 'Oprit = secțiunea nu apare pe site. Textele rămân salvate.', 'academia' ),
			'ui'            => 1,
			'ui_on_text'    => __( 'Publicată', 'academia' ),
			'ui_off_text'   => __( 'Ascunsă', 'academia' ),
			'default_value' => 1,
		),
	);
}

/**
 * Un câmp text simplu.
 *
 * @param string $name         Numele câmpului.
 * @param string $label        Eticheta din admin.
 * @param string $instructions Explicația de sub etichetă.
 * @param string $type         text sau textarea.
 * @return array
 */
function academia_asfalt_text_field( $name, $label, $instructions = '', $type = 'text' ) {
	$field = array(
		'key'          => 'field_academia_asfalt_' . $name,
		'label'        => $label,
		'name'         => $name,
		'type'         => $type,
		'instructions' => $instructions,
	);

	if ( 'textarea' === $type ) {
		$field['rows'] = 2;
	}

	return $field;
}

/**
 * Înregistrează grupul de câmpuri al paginii „alergare-pe-asfalt".
 */
function academia_register_asfalt_fields() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	$page = get_page_by_path( 'alergare-pe-asfalt' );
	$id   = $page ? $page->ID : 0;

	$fields = array_merge(
		// 1. HERO.
		academia_asfalt_section_fields( 'hero', __( '1. Hero', 'academia' ) ),
		array(
			academia_asfalt_text_field( 'hero_label', __( 'Hero - etichetă', 'academia' ), __( 'Rândul mic de deasupra titlului.', 'academia' ) ),
			academia_asfalt_text_field( 'hero_title', __( 'Hero - titlu', 'academia' ), __( 'Titlul principal (H1).', 'academia' ) ),
			academia_asfalt_text_field( 'hero_lead', __( 'Hero - text introductiv', 'academia' ), __( 'Paragraful de sub titlu.', 'academia' ), 'textarea' ),
			academia_asfalt_text_field( 'hero_cta', __( 'Hero - text buton', 'academia' ), __( 'Duce spre contact, cu „Am un obiectiv personal" presetat.', 'academia' ) ),
			academia_asfalt_text_field( 'hero_trust', __( 'Hero - rând de încredere', 'academia' ), __( 'Rândul mic de sub buton.', 'academia' ) ),
		),

		// 2. DISTANȚELE.
		academia_asfalt_section_fields( 'distances', __( '2. Distanțe', 'academia' ) ),
		array(
			academia_asfalt_text_field( 'distances_label', __( 'Etichetă secțiune', 'academia' ) ),
			academia_asfalt_text_field( 'distances_title', __( 'Titlu secțiune', 'academia' ) ),
			academia_asfalt_text_field( 'distances_intro', __( 'Paragraf introductiv', 'academia' ), __( 'Opțional.', 'academia' ), 'textarea' ),
			array(
				'key'          => 'field_academia_asfalt_distances',
				'label'        => __( 'Distanțele', 'academia' ),
				'name'         => 'distances',
				'type'         => 'repeater',
				'instructions' => __( 'Câte un card pe distanță: titlu și ce cere pregătirea.', 'academia' ),
				'min'          => 1,
				'max'          => 6,
				'layout'       => 'block',
				'button_label' => __( 'Adaugă distanță', 'academia' ),
				'sub_fields'   => array(
					array(
						'key'   => 'field_academia_asfalt_distances_item_title',
						'label' => __( 'Distanța', 'academia' ),
						'name'  => 'title',
						'type'  => 'text',
					),
					array(
						'key'   => 'field_academia_asfalt_distances_item_text',
						'label' => __( 'Descriere', 'academia' ),
						'name'  => 'text',
						'type'  => 'textarea',
						'rows'  => 2,
					),
				),
			),
		),

		// 3. EXEMPLE REALE.
		academia_asfalt_section_fields( 'examples', __( '3. Exemple reale', 'academia' ) ),
		array(
			academia_asfalt_text_field( 'examples_label', __( 'Etichetă secțiune', 'academia' ) ),
			academia_asfalt_text_field( 'examples_title', __( 'Titlu secțiune', 'academia' ) ),
			academia_asfalt_text_field( 'examples_intro', __( 'Paragraf introductiv', 'academia' ), __( 'Opțional.', 'academia' ), 'textarea' ),
			array(
				'key'          => 'field_academia_asfalt_examples',
				'label'        => __( 'Membrii citați', 'academia' ),
				'name'         => 'examples',
				'type'         => 'repeater',
				'instructions' => __( 'Numele exact al unui membru din pagina Comunitate (ex.: Andrada). Citatul, fotografia și descrierea se iau de acolo, neschimbate. Un nume care nu există în Comunitate nu apare. Fără niciun membru, secțiunea nu apare.', 'academia' ),
				'max'          => 3,
				'layout'       => 'table',
				'button_label' => __( 'Adaugă membru', 'academia' ),
				'sub_fields'   => array(
					array(
						'key'   => 'field_academia_asfalt_examples_item_name',
						'label' => __( 'Nume (ca în Comunitate)', 'academia' ),
						'name'  => 'name',
						'type'  => 'text',
					),
				),
			),
			academia_asfalt_text_field( 'examples_link', __( 'Text link spre Comunitate', 'academia' ), __( 'Gol = fără link.', 'academia' ) ),
		),

		// 4. PROCESUL.
		academia_asfalt_section_fields( 'steps', __( '4. Proces', 'academia' ) ),
		array(
			academia_asfalt_text_field( 'steps_label', __( 'Etichetă secțiune', 'academia' ) ),
			academia_asfalt_text_field( 'steps_title', __( 'Titlu secțiune', 'academia' ) ),
			array(
				'key'          => 'field_academia_asfalt_steps',
				'label'        => __( 'Pașii', 'academia' ),
				'name'         => 'steps',
				'type'         => 'repeater',
				'instructions' => __( 'Cei 4 pași, numerotați automat în ordinea rândurilor.', 'academia' ),
				'min'          => 4,
				'max'          => 4,
				'layout'       => 'block',
				'button_label' => __( 'Adaugă pas', 'academia' ),
				'sub_fields'   => array(
					array(
						'key'   => 'field_academia_asfalt_steps_item_title',
						'label' => __( 'Titlu pas', 'academia' ),
						'name'  => 'title',
						'type'  => 'text',
					),
					array(
						'key'   => 'field_academia_asfalt_steps_item_text',
						'label' => __( 'Descriere', 'academia' ),
						'name'  => 'text',
						'type'  => 'textarea',
						'rows'  => 2,
					),
				),
			),
			academia_asfalt_text_field( 'steps_cta', __( 'Text buton', 'academia' ) ),
		),

		// 5. PLANURI.
		academia_asfalt_section_fields( 'plans', __( '5. Planuri', 'academia' ) ),
		array(
			academia_asfalt_text_field( 'plans_label', __( 'Etichetă secțiune', 'academia' ) ),
			academia_asfalt_text_field( 'plans_title', __( 'Titlu secțiune', 'academia' ) ),
			academia_asfalt_text_field( 'plans_intro', __( 'Recomandare deasupra CTA-ului', 'academia' ), __( 'Apare imediat deasupra CTA-ului final, nu deasupra cardurilor. Gol = blocul nu apare.', 'academia' ), 'textarea' ),
			array(
				'key'           => 'field_academia_asfalt_plans_shown',
				'label'         => __( 'Planurile afișate', 'academia' ),
				'name'          => 'plans_shown',
				'type'          => 'checkbox',
				'instructions'  => __( 'Prețurile și beneficiile se iau din pagina Planuri de antrenament. Nicio bifă = toate planurile.', 'academia' ),
				'choices'       => array(
					'basic'    => 'BASIC',
					'advanced' => 'ADVANCED',
					'pro'      => 'PRO',
				),
				'layout'        => 'horizontal',
				'return_format' => 'value',
			),
			academia_asfalt_text_field( 'plans_link', __( 'Link deasupra CTA-ului', 'academia' ), __( 'Stă sub recomandare, deasupra CTA-ului final, și duce la pagina de planuri. Gol = fără link.', 'academia' ) ),
		),

		// 6. FAQ.
		academia_asfalt_section_fields( 'faq', __( '6. Întrebări frecvente', 'academia' ) ),
		array(
			academia_asfalt_text_field( 'faq_label', __( 'Etichetă secțiune', 'academia' ) ),
			academia_asfalt_text_field( 'faq_title', __( 'Titlu secțiune', 'academia' ) ),
			array(
				'key'          => 'field_academia_asfalt_faq',
				'label'        => __( 'Întrebări și răspunsuri', 'academia' ),
				'name'         => 'faq',
				'type'         => 'repeater',
				'instructions' => __( 'Prima rămâne deschisă implicit pe pagină.', 'academia' ),
				'min'          => 1,
				'layout'       => 'block',
				'button_label' => __( 'Adaugă întrebare', 'academia' ),
				'sub_fields'   => array(
					array(
						'key'   => 'field_academia_asfalt_faq_item_question',
						'label' => __( 'Întrebare', 'academia' ),
						'name'  => 'question',
						'type'  => 'text',
					),
					array(
						'key'          => 'field_academia_asfalt_faq_item_answer',
						'label'        => __( 'Răspuns', 'academia' ),
						'name'         => 'answer',
						'type'         => 'textarea',
						'rows'         => 2,
						'new_lines'    => '',
						'instructions' => __( 'Poate conține un link (<a href="…">) sau <span class="ph">…</span> pentru un text neconfirmat.', 'academia' ),
					),
				),
			),
		),

		// 7. CTA FINAL.
		academia_asfalt_section_fields( 'final', __( '7. CTA final', 'academia' ) ),
		array(
			academia_asfalt_text_field( 'final_label', __( 'Etichetă', 'academia' ) ),
			academia_asfalt_text_field( 'final_title', __( 'Titlu', 'academia' ) ),
			academia_asfalt_text_field( 'final_cta', __( 'Text buton', 'academia' ) ),
		)
	);

	acf_add_local_field_group(
		array(
			'key'        => 'group_academia_asfalt',
			'title'      => __( 'Pagina: Alergare pe asfalt', 'academia' ),
			'location'   => array(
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
			'fields'     => $fields,
		)
	);
}
add_action( 'acf/init', 'academia_register_asfalt_fields' );
