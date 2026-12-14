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
 * Înregistrează grupul de câmpuri al paginii „alergare-pe-asfalt".
 */
function academia_register_asfalt_fields() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	$fields = array(
		// 1. HERO.
		...academia_field_section( 'asfalt', 'hero', __( '1. Hero', 'academia' ) ),
		academia_field_text( 'asfalt', 'hero_label', __( 'Hero - etichetă', 'academia' ), __( 'Rândul mic de deasupra titlului.', 'academia' ) ),
		academia_field_text( 'asfalt', 'hero_title', __( 'Hero - titlu', 'academia' ), __( 'Titlul principal (H1).', 'academia' ) ),
		academia_field_textarea( 'asfalt', 'hero_lead', __( 'Hero - text introductiv', 'academia' ), 2, __( 'Paragraful de sub titlu.', 'academia' ) ),
		academia_field_text( 'asfalt', 'hero_cta', __( 'Hero - text buton', 'academia' ), __( 'Duce spre contact, cu „Am un obiectiv personal" presetat.', 'academia' ) ),
		academia_field_text( 'asfalt', 'hero_trust', __( 'Hero - rând de încredere', 'academia' ), __( 'Rândul mic de sub buton.', 'academia' ) ),

		// 2. DISTANȚELE.
		...academia_field_section( 'asfalt', 'distances', __( '2. Distanțe', 'academia' ) ),
		academia_field_text( 'asfalt', 'distances_label', __( 'Etichetă secțiune', 'academia' ), '' ),
		academia_field_text( 'asfalt', 'distances_title', __( 'Titlu secțiune', 'academia' ), '' ),
		academia_field_textarea( 'asfalt', 'distances_intro', __( 'Paragraf introductiv', 'academia' ), 2, __( 'Opțional.', 'academia' ) ),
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
				academia_field_text( 'asfalt_distances_item', 'title', __( 'Distanța', 'academia' ) ),
				academia_field_textarea( 'asfalt_distances_item', 'text', __( 'Descriere', 'academia' ), 2 ),
			),
		),

		// 3. EXEMPLE REALE.
		...academia_field_section( 'asfalt', 'examples', __( '3. Exemple reale', 'academia' ) ),
		academia_field_text( 'asfalt', 'examples_label', __( 'Etichetă secțiune', 'academia' ), '' ),
		academia_field_text( 'asfalt', 'examples_title', __( 'Titlu secțiune', 'academia' ), '' ),
		academia_field_textarea( 'asfalt', 'examples_intro', __( 'Paragraf introductiv', 'academia' ), 2, __( 'Opțional.', 'academia' ) ),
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
				academia_field_text( 'asfalt_examples_item', 'name', __( 'Nume (ca în Comunitate)', 'academia' ) ),
			),
		),
		academia_field_text( 'asfalt', 'examples_link', __( 'Text link spre Comunitate', 'academia' ), __( 'Gol = fără link.', 'academia' ) ),

		// 4. PROCESUL.
		...academia_field_section( 'asfalt', 'steps', __( '4. Proces', 'academia' ) ),
		academia_field_text( 'asfalt', 'steps_label', __( 'Etichetă secțiune', 'academia' ), '' ),
		academia_field_text( 'asfalt', 'steps_title', __( 'Titlu secțiune', 'academia' ), '' ),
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
				academia_field_text( 'asfalt_steps_item', 'title', __( 'Titlu pas', 'academia' ) ),
				academia_field_textarea( 'asfalt_steps_item', 'text', __( 'Descriere', 'academia' ), 2 ),
			),
		),
		academia_field_text( 'asfalt', 'steps_cta', __( 'Text buton', 'academia' ), '' ),

		// 5. PLANURI.
		...academia_field_section( 'asfalt', 'plans', __( '5. Planuri', 'academia' ) ),
		academia_field_text( 'asfalt', 'plans_label', __( 'Etichetă secțiune', 'academia' ), '' ),
		academia_field_text( 'asfalt', 'plans_title', __( 'Titlu secțiune', 'academia' ), '' ),
		academia_field_textarea( 'asfalt', 'plans_intro', __( 'Recomandare deasupra CTA-ului', 'academia' ), 2, __( 'Apare imediat deasupra CTA-ului final, nu deasupra cardurilor. Gol = blocul nu apare.', 'academia' ) ),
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
		academia_field_text( 'asfalt', 'plans_link', __( 'Link deasupra CTA-ului', 'academia' ), __( 'Stă sub recomandare, deasupra CTA-ului final, și duce la pagina de planuri. Gol = fără link.', 'academia' ) ),

		// 6. FAQ.
		...academia_field_section( 'asfalt', 'faq', __( '6. Întrebări frecvente', 'academia' ) ),
		academia_field_text( 'asfalt', 'faq_label', __( 'Etichetă secțiune', 'academia' ), '' ),
		academia_field_text( 'asfalt', 'faq_title', __( 'Titlu secțiune', 'academia' ), '' ),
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
				academia_field_text( 'asfalt_faq_item', 'question', __( 'Întrebare', 'academia' ) ),
				academia_field_textarea( 'asfalt_faq_item', 'answer', __( 'Răspuns', 'academia' ), 2, __( 'Poate conține un link (<a href="…">) sau <span class="ph">…</span> pentru un text neconfirmat.', 'academia' ), array( 'new_lines' => '' ) ),
			),
		),

		// 7. CTA FINAL.
		...academia_field_section( 'asfalt', 'final', __( '7. CTA final', 'academia' ) ),
		academia_field_text( 'asfalt', 'final_label', __( 'Etichetă', 'academia' ), '' ),
		academia_field_text( 'asfalt', 'final_title', __( 'Titlu', 'academia' ), '' ),
		academia_field_text( 'asfalt', 'final_cta', __( 'Text buton', 'academia' ), '' ),
	);

	acf_add_local_field_group(
		array(
			'key'        => 'group_academia_asfalt',
			'title'      => __( 'Pagina: Alergare pe asfalt', 'academia' ),
			'location'   => academia_field_page_location( 'alergare-pe-asfalt' ),
			'menu_order' => 0,
			'position'   => 'normal',
			'style'      => 'default',
			'fields'     => $fields,
		)
	);
}
add_action( 'acf/init', 'academia_register_asfalt_fields' );
