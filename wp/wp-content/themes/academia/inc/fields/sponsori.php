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

acf_add_local_field_group(
	array(
		'key'        => 'group_academia_sponsori',
		'title'      => __( 'Pagina: Sponsori', 'academia' ),
		'location'   => academia_field_page_location( 'sponsori' ),
		'menu_order' => 0,
		'position'   => 'normal',
		'style'      => 'default',
		'fields'     => array(

			// 1. HERO.
			...academia_field_section( 'sponsori', 'hero', __( '1. Hero', 'academia' ) ),
			academia_field_text( 'sponsori', 'hero_eyebrow', __( 'Hero - etichetă mică', 'academia' ), __( 'Textul scris de mână, portocaliu, peste titlu.', 'academia' ) ),
			academia_field_text( 'sponsori', 'hero_title', __( 'Hero - titlu', 'academia' ), __( 'Titlul principal (H1) al paginii.', 'academia' ) ),
			academia_field_textarea( 'sponsori', 'hero_lead', __( 'Hero - paragraf introductiv', 'academia' ), 3, __( 'Paragraful mare de sub titlu.', 'academia' ) ),
			academia_field_text( 'sponsori', 'hero_alt', __( 'Fotografie de fundal - text alternativ', 'academia' ), __( 'Descrie fotografia de fundal din hero, pentru cititoarele de ecran. Rescrie-o când schimbi fotografia.', 'academia' ) ),
			academia_field_image( 'sponsori', 'hero_photo', __( 'Fotografie de fundal - înlocuire', 'academia' ), __( 'Opțional. Las-o goală ca să rămână fotografia aprobată. Orizontală, de cel puțin 1600px lățime.', 'academia' ) ),

			// 2. RED BULL.
			...academia_field_section( 'sponsori', 'sponsor', __( '2. Red Bull', 'academia' ) ),
			academia_field_text( 'sponsori', 'sponsor_label', __( 'Etichetă', 'academia' ), __( 'Eticheta mică de deasupra numelui.', 'academia' ) ),
			academia_field_text( 'sponsori', 'sponsor_name', __( 'Numele sponsorului', 'academia' ), __( 'Titlul secțiunii (H2). Este și textul alternativ al logo-ului.', 'academia' ) ),
			academia_field_textarea( 'sponsori', 'sponsor_text', __( 'Text', 'academia' ), 4, __( 'Câteva rânduri despre colaborare. Gol = paragraful nu apare.', 'academia' ) ),
			academia_field_text( 'sponsori', 'sponsor_url', __( 'Link site sponsor', 'academia' ), __( 'Logo-ul și linkul de sub text duc aici. Se deschid într-o filă nouă.', 'academia' ), array( 'type' => 'url' ) ),
			academia_field_text( 'sponsori', 'sponsor_link_text', __( 'Text link', 'academia' ) ),
			academia_field_image( 'sponsori', 'sponsor_logo', __( 'Logo - înlocuire', 'academia' ), __( 'Opțional. Las-o goală ca să rămână logo-ul din temă.', 'academia' ) ),
			academia_field_text( 'sponsori', 'sponsor_alt', __( 'Fotografie - text alternativ', 'academia' ), __( 'Descrie fotografia, pentru cititoarele de ecran.', 'academia' ) ),
			academia_field_image( 'sponsori', 'sponsor_photo', __( 'Fotografie - înlocuire', 'academia' ), __( 'Opțional. Las-o goală ca să rămână fotografia aprobată. Verticală, 4:5, de cel puțin 840px lățime.', 'academia' ) ),
		),
	)
);
