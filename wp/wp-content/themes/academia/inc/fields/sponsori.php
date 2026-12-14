<?php
/**
 * Câmpurile editabile ale paginii „Sponsori".
 *
 * Pagina vechiului site (/sponsori/) avea patru logo-uri. Pe noul site rămâne
 * doar Red Bull (decizie Mihai, 2026-12-12). Textele stau în baza de date.
 *
 * @package academia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'acf_add_local_field_group' ) ) {
	return;
}

$academia_sponsori_page = get_page_by_path( 'sponsori' );
$academia_sponsori_id   = $academia_sponsori_page ? $academia_sponsori_page->ID : 0;

acf_add_local_field_group(
	array(
		'key'      => 'group_academia_sponsori',
		'title'    => __( 'Pagina: Sponsori', 'academia' ),
		'location' => array(
			array(
				array(
					'param'    => 'page',
					'operator' => '==',
					'value'    => $academia_sponsori_id,
				),
			),
		),
		'menu_order' => 0,
		'position'   => 'normal',
		'style'      => 'default',
		'fields'     => array(

			// 1. HERO.
			array(
				'key'       => 'field_academia_sponsori_tab_hero',
				'label'     => __( '1. Hero', 'academia' ),
				'type'      => 'tab',
				'name'      => '',
				'placement' => 'top',
			),
			array(
				'key'           => 'field_academia_sponsori_section_hero_on',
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
				'key'          => 'field_academia_sponsori_hero_eyebrow',
				'label'        => __( 'Hero - etichetă mică', 'academia' ),
				'name'         => 'hero_eyebrow',
				'type'         => 'text',
				'instructions' => __( 'Textul scris de mână, portocaliu, peste titlu.', 'academia' ),
			),
			array(
				'key'          => 'field_academia_sponsori_hero_title',
				'label'        => __( 'Hero - titlu', 'academia' ),
				'name'         => 'hero_title',
				'type'         => 'text',
				'instructions' => __( 'Titlul principal (H1) al paginii.', 'academia' ),
			),
			array(
				'key'          => 'field_academia_sponsori_hero_lead',
				'label'        => __( 'Hero - paragraf introductiv', 'academia' ),
				'name'         => 'hero_lead',
				'type'         => 'textarea',
				'rows'         => 3,
				'instructions' => __( 'Paragraful mare de sub titlu.', 'academia' ),
			),
			array(
				'key'          => 'field_academia_sponsori_hero_alt',
				'label'        => __( 'Fotografie de fundal - text alternativ', 'academia' ),
				'name'         => 'hero_alt',
				'type'         => 'text',
				'instructions' => __( 'Descrie fotografia de fundal din hero, pentru cititoarele de ecran. Rescrie-o când schimbi fotografia.', 'academia' ),
			),
			array(
				'key'           => 'field_academia_sponsori_hero_photo',
				'label'         => __( 'Fotografie de fundal - înlocuire', 'academia' ),
				'name'          => 'hero_photo',
				'type'          => 'image',
				'instructions'  => __( 'Opțional. Las-o goală ca să rămână fotografia aprobată. Orizontală, de cel puțin 1600px lățime.', 'academia' ),
				'return_format' => 'id',
				'preview_size'  => 'medium',
				'library'       => 'all',
			),

			// 2. RED BULL.
			array(
				'key'       => 'field_academia_sponsori_tab_sponsor',
				'label'     => __( '2. Red Bull', 'academia' ),
				'type'      => 'tab',
				'name'      => '',
				'placement' => 'top',
			),
			array(
				'key'           => 'field_academia_sponsori_section_sponsor_on',
				'label'         => __( 'Afișează secțiunea', 'academia' ),
				'name'          => 'section_sponsor_on',
				'type'          => 'true_false',
				'instructions'  => __( 'Oprit = secțiunea nu apare pe site. Textele rămân salvate.', 'academia' ),
				'ui'            => 1,
				'ui_on_text'    => __( 'Publicată', 'academia' ),
				'ui_off_text'   => __( 'Ascunsă', 'academia' ),
				'default_value' => 1,
			),
			array(
				'key'          => 'field_academia_sponsori_sponsor_label',
				'label'        => __( 'Etichetă', 'academia' ),
				'name'         => 'sponsor_label',
				'type'         => 'text',
				'instructions' => __( 'Eticheta mică de deasupra numelui.', 'academia' ),
			),
			array(
				'key'          => 'field_academia_sponsori_sponsor_name',
				'label'        => __( 'Numele sponsorului', 'academia' ),
				'name'         => 'sponsor_name',
				'type'         => 'text',
				'instructions' => __( 'Titlul secțiunii (H2). Este și textul alternativ al logo-ului.', 'academia' ),
			),
			array(
				'key'          => 'field_academia_sponsori_sponsor_text',
				'label'        => __( 'Text', 'academia' ),
				'name'         => 'sponsor_text',
				'type'         => 'textarea',
				'rows'         => 4,
				'instructions' => __( 'Câteva rânduri despre colaborare. Gol = paragraful nu apare.', 'academia' ),
			),
			array(
				'key'          => 'field_academia_sponsori_sponsor_url',
				'label'        => __( 'Link site sponsor', 'academia' ),
				'name'         => 'sponsor_url',
				'type'         => 'url',
				'instructions' => __( 'Logo-ul și linkul de sub text duc aici. Se deschid într-o filă nouă.', 'academia' ),
			),
			array(
				'key'          => 'field_academia_sponsori_sponsor_link_text',
				'label'        => __( 'Text link', 'academia' ),
				'name'         => 'sponsor_link_text',
				'type'         => 'text',
			),
			array(
				'key'           => 'field_academia_sponsori_sponsor_logo',
				'label'         => __( 'Logo - înlocuire', 'academia' ),
				'name'          => 'sponsor_logo',
				'type'          => 'image',
				'instructions'  => __( 'Opțional. Las-o goală ca să rămână logo-ul din temă.', 'academia' ),
				'return_format' => 'id',
				'preview_size'  => 'medium',
				'library'       => 'all',
			),
			array(
				'key'          => 'field_academia_sponsori_sponsor_alt',
				'label'        => __( 'Fotografie - text alternativ', 'academia' ),
				'name'         => 'sponsor_alt',
				'type'         => 'text',
				'instructions' => __( 'Descrie fotografia, pentru cititoarele de ecran.', 'academia' ),
			),
			array(
				'key'           => 'field_academia_sponsori_sponsor_photo',
				'label'         => __( 'Fotografie - înlocuire', 'academia' ),
				'name'          => 'sponsor_photo',
				'type'          => 'image',
				'instructions'  => __( 'Opțional. Las-o goală ca să rămână fotografia aprobată. Verticală, 4:5, de cel puțin 840px lățime.', 'academia' ),
				'return_format' => 'id',
				'preview_size'  => 'medium',
				'library'       => 'all',
			),
		),
	)
);
