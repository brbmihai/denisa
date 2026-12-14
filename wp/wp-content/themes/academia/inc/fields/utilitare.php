<?php
/**
 * Câmpurile paginii de mulțumire și ale paginii 404.
 *
 * Mulțumim (page-multumim.php) e o pagină normală - grupul se atașează după
 * slug, rezolvat la ID ca să funcționeze și după un reimport.
 *
 * 404 (404.php) nu are o postare în spate, deci grupul lui se atașează pe
 * pagina de opțiuni globale (`academia-options`), nu pe o pagină. Șablonul
 * citește cu `academia_field($name)`.
 *
 * Decizie client (2026-12-08): nu se publică logistica primei discuții - fără
 * durată, fără format, fără cine răspunde, fără timp de răspuns, nici ca
 * placeholder. Ține cont de asta la `hero_lead` și la al doilea pas din `steps`.
 *
 * @package academia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Lista paginilor interne, pentru câmpurile `select` ale link-urilor.
 *
 * @return array<string, string>
 */
function academia_utilitare_page_choices() {
	return array(
		'home'                       => 'Acasă',
		'planuri-de-antrenament'     => 'Planuri de antrenament',
		'alergare-pentru-incepatori' => 'Alergare pentru începători',
		'alergare-pe-asfalt'         => 'Alergare pe asfalt',
		'trail-si-ultra'             => 'Trail și ultra',
		'comunitate'                 => 'Comunitate',
		'despre-denisa'              => 'Despre Denisa',
		'sponsori'                   => 'Sponsori',
		'contact'                    => 'Contact',
	);
}

/**
 * Grupul „Pagina: Mulțumim".
 */
function academia_register_multumim_fields() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	acf_add_local_field_group(
		array(
			'key'        => 'group_academia_multumim',
			'title'      => __( 'Pagina: Mulțumim', 'academia' ),
			'location'   => academia_field_page_location( 'multumim' ),
			'menu_order' => 0,
			'position'   => 'normal',
			'style'      => 'default',
			'fields'     => array(
				...academia_field_section( 'mult', 'hero', __( 'Hero', 'academia' ) ),
				academia_field_text( 'mult', 'hero_title', __( 'Titlu', 'academia' ), __( 'Titlul principal (H1) al paginii de mulțumire.', 'academia' ) ),
				academia_field_text( 'mult', 'hero_lead', __( 'Text sub titlu', 'academia' ), __( 'Confirmă doar că mesajul a fost primit. Nu adăuga durată, format (telefon, video, email) sau cine răspunde - decizie client din 2026-12-08.', 'academia' ) ),
				academia_field_text( 'mult', 'hero_hand', __( 'Nota scrisă de mână', 'academia' ), __( 'Rândul scris cu fontul de mână, sub text. Poate conține <span class="hand-underline">…</span> pentru sublinierea desenată.', 'academia' ) ),
				academia_field_text( 'mult', 'hero_cta1', __( 'Buton 1 - text', 'academia' ), __( 'Butonul principal; duce mereu la prima pagină.', 'academia' ) ),
				academia_field_text( 'mult', 'hero_cta2', __( 'Buton 2 - text', 'academia' ), __( 'Al doilea buton; duce mereu la pagina Comunitate.', 'academia' ) ),
				...academia_field_section( 'mult', 'next', __( 'Ce urmează', 'academia' ) ),
				academia_field_text( 'mult', 'next_label', __( 'Eticheta secțiunii', 'academia' ) ),
				academia_field_text( 'mult', 'next_title', __( 'Titlu secțiune', 'academia' ) ),
				array(
					'key'          => 'field_academia_mult_steps',
					'label'        => __( 'Cei trei pași', 'academia' ),
					'name'         => 'steps',
					'type'         => 'repeater',
					'instructions' => __( 'Exact 3 pași, în ordine. Niciun pas nu poate preciza durata, formatul (telefon, video, email) sau cine anume răspunde - decizie client din 2026-12-08. Pasul 2 e cel mai expus la asta: verifică-l înainte de publicare.', 'academia' ),
					'min'          => 3,
					'max'          => 3,
					'layout'       => 'block',
					'button_label' => __( 'Adaugă pas', 'academia' ),
					'sub_fields'   => array(
						academia_field_text( 'mult_step', 'title', __( 'Titlu pas', 'academia' ) ),
						academia_field_textarea( 'mult_step', 'text', __( 'Text pas', 'academia' ), 2 ),
					),
				),
				...academia_field_section( 'mult', 'read', __( 'Până atunci', 'academia' ) ),
				academia_field_text( 'mult', 'read_title', __( 'Titlu secțiune', 'academia' ) ),
				array(
					'key'          => 'field_academia_mult_links',
					'label'        => __( 'Linkuri', 'academia' ),
					'name'         => 'links',
					'type'         => 'repeater',
					'instructions' => __( 'Exact 2 linkuri interne, în ordine.', 'academia' ),
					'min'          => 2,
					'max'          => 2,
					'layout'       => 'block',
					'button_label' => __( 'Adaugă link', 'academia' ),
					'sub_fields'   => array(
						academia_field_text( 'mult_link', 'text', __( 'Text', 'academia' ) ),
						array(
							'key'           => 'field_academia_mult_link_target',
							'label'         => __( 'Pagina țintă', 'academia' ),
							'name'          => 'target',
							'type'          => 'select',
							'choices'       => academia_utilitare_page_choices(),
						),
					),
				),
			),
		)
	);
}
add_action( 'acf/init', 'academia_register_multumim_fields' );

/**
 * Grupul „Pagina 404", pe pagina de opțiuni globale - nu există o postare
 * pentru pagina de eroare.
 */
function academia_register_404_fields() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	acf_add_local_field_group(
		array(
			'key'        => 'group_academia_404',
			'title'      => __( 'Pagina 404', 'academia' ),
			'location'   => array(
				array(
					array(
						'param'    => 'options_page',
						'operator' => '==',
						'value'    => 'academia-options',
					),
				),
			),
			'menu_order' => 1,
			'position'   => 'normal',
			'style'      => 'default',
			'fields'     => array(
				academia_field_tab( '404', 'seo', __( 'SEO', 'academia' ) ),
				academia_field_text( '', '404_meta_title', __( 'Titlul paginii (tab browser)', 'academia' ) ),
				academia_field_textarea( '', '404_meta_description', __( 'Descriere', 'academia' ), 3 ),
				...academia_field_section( '404', 'hero', __( 'Hero', 'academia' ), array( 'name' => 'section_404_hero_on' ) ),
				academia_field_text( '', '404_label', __( 'Eticheta de sus', 'academia' ) ),
				academia_field_text( '', '404_num', __( 'Cifra „404"', 'academia' ), __( 'Numeralul mare, decorativ, din fundal.', 'academia' ) ),
				academia_field_text( '', '404_title', __( 'Titlu', 'academia' ) ),
				academia_field_text( '', '404_lead', __( 'Text sub titlu', 'academia' ) ),
				academia_field_text( '', '404_hand', __( 'Nota scrisă de mână', 'academia' ), __( 'Rândul scris cu fontul de mână, sub text. Poate conține <span class="hand-underline">…</span> pentru sublinierea desenată.', 'academia' ) ),
				academia_field_text( '', '404_cta1', __( 'Buton 1 - text', 'academia' ), __( 'Butonul principal; duce mereu la prima pagină.', 'academia' ) ),
				academia_field_text( '', '404_cta2', __( 'Buton 2 - text', 'academia' ), __( 'Al doilea buton; duce mereu la pagina Comunitate.', 'academia' ) ),
				...academia_field_section( '404', 'links', __( 'Poate cauți', 'academia' ), array( 'name' => 'section_404_links_on' ) ),
				academia_field_text( '', '404_links_label', __( 'Eticheta secțiunii', 'academia' ) ),
				academia_field_text( '', '404_links_title', __( 'Titlu secțiune', 'academia' ) ),
				array(
					'key'          => 'field_academia_404_links',
					'label'        => __( 'Linkuri', 'academia' ),
					'name'         => '404_links',
					'type'         => 'repeater',
					'instructions' => __( 'Exact 6 linkuri interne, în ordine.', 'academia' ),
					'min'          => 6,
					'max'          => 6,
					'layout'       => 'block',
					'button_label' => __( 'Adaugă link', 'academia' ),
					'sub_fields'   => array(
						academia_field_text( '404_link', 'text', __( 'Text', 'academia' ) ),
						array(
							'key'           => 'field_academia_404_link_target',
							'label'         => __( 'Pagina țintă', 'academia' ),
							'name'          => 'target',
							'type'          => 'select',
							'choices'       => academia_utilitare_page_choices(),
						),
					),
				),
			),
		)
	);
}
add_action( 'acf/init', 'academia_register_404_fields' );
