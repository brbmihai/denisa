<?php
/**
 * Câmpurile paginii „Jurnal" (pagina articolelor). Eticheta mică de deasupra
 * titlului e chiar titlul paginii.
 *
 * @package academia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'acf_add_local_field_group' ) ) {
	return;
}

acf_add_local_field_group(
	array(
		'key'      => 'group_academia_jurnal',
		'title'    => __( 'Pagina: Jurnal', 'academia' ),
		'location' => array(
			array(
				array(
					'param'    => 'page_type',
					'operator' => '==',
					'value'    => 'posts_page',
				),
			),
		),
		'position' => 'acf_after_title',
		'fields'   => array(
			academia_field_text( 'jurnal', 'hero_title', __( 'Titlu', 'academia' ), __( 'Titlul principal (H1) de deasupra listei de articole.', 'academia' ) ),
			academia_field_textarea( 'jurnal', 'hero_lead', __( 'Paragraf introductiv', 'academia' ), 2 ),
		),
	)
);
