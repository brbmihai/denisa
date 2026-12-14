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
 * Decizie client (PAGE-CONTRACT.md §10 / WP-CONTRACT.md §5, 2026-12-08): nu se
 * publică logistica primei discuții - fără durată, fără format, fără cine
 * răspunde, fără timp de răspuns, nici ca placeholder. Câmpurile `hero_lead`
 * și al doilea pas din `steps`, mai jos, conțin text din staticul aprobat care
 * atinge această regulă (vezi raportul agentului „utilitare").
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

	$page = get_page_by_path( 'multumim' );
	$id   = $page ? $page->ID : 0;

	acf_add_local_field_group(
		array(
			'key'      => 'group_academia_multumim',
			'title'    => __( 'Pagina: Mulțumim', 'academia' ),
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
					'key'       => 'field_academia_mult_tab_hero',
					'label'     => __( 'Hero', 'academia' ),
					'type'      => 'tab',
					'name'      => '',
					'placement' => 'top',
				),
				array(
					'key'           => 'field_academia_mult_section_hero_on',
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
					'key'          => 'field_academia_mult_hero_title',
					'label'        => __( 'Titlu', 'academia' ),
					'name'         => 'hero_title',
					'type'         => 'text',
					'instructions' => __( 'Titlul principal (H1) al paginii de mulțumire.', 'academia' ),
					
				),
				array(
					'key'          => 'field_academia_mult_hero_lead',
					'label'        => __( 'Text sub titlu', 'academia' ),
					'name'         => 'hero_lead',
					'type'         => 'text',
					'instructions' => __( 'Confirmă doar că mesajul a fost primit. Nu adăuga durată, format (telefon, video, email) sau cine răspunde - decizie client din 2026-12-08.', 'academia' ),
					
				),
				array(
					'key'          => 'field_academia_mult_hero_hand',
					'label'        => __( 'Nota scrisă de mână', 'academia' ),
					'name'         => 'hero_hand',
					'type'         => 'text',
					'instructions' => __( 'Rândul scris cu fontul de mână, sub text. Poate conține <span class="hand-underline">…</span> pentru sublinierea desenată.', 'academia' ),
					
				),
				array(
					'key'          => 'field_academia_mult_hero_cta1',
					'label'        => __( 'Buton 1 - text', 'academia' ),
					'name'         => 'hero_cta1',
					'type'         => 'text',
					'instructions' => __( 'Butonul principal; duce mereu la prima pagină.', 'academia' ),
					
				),
				array(
					'key'          => 'field_academia_mult_hero_cta2',
					'label'        => __( 'Buton 2 - text', 'academia' ),
					'name'         => 'hero_cta2',
					'type'         => 'text',
					'instructions' => __( 'Al doilea buton; duce mereu la pagina Comunitate.', 'academia' ),
					
				),
				array(
					'key'       => 'field_academia_mult_tab_next',
					'label'     => __( 'Ce urmează', 'academia' ),
					'type'      => 'tab',
					'name'      => '',
					'placement' => 'top',
				),
				array(
					'key'           => 'field_academia_mult_section_next_on',
					'label'         => __( 'Afișează secțiunea', 'academia' ),
					'name'          => 'section_next_on',
					'type'          => 'true_false',
					'instructions'  => __( 'Oprit = secțiunea nu apare pe site. Textele rămân salvate.', 'academia' ),
					'ui'            => 1,
					'ui_on_text'    => __( 'Publicată', 'academia' ),
					'ui_off_text'   => __( 'Ascunsă', 'academia' ),
					'default_value' => 1,
				),
				array(
					'key'          => 'field_academia_mult_next_label',
					'label'        => __( 'Eticheta secțiunii', 'academia' ),
					'name'         => 'next_label',
					'type'         => 'text',
					
				),
				array(
					'key'          => 'field_academia_mult_next_title',
					'label'        => __( 'Titlu secțiune', 'academia' ),
					'name'         => 'next_title',
					'type'         => 'text',
					
				),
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
						array(
							'key'           => 'field_academia_mult_step_title',
							'label'         => __( 'Titlu pas', 'academia' ),
							'name'          => 'title',
							'type'          => 'text',
							
						),
						array(
							'key'           => 'field_academia_mult_step_text',
							'label'         => __( 'Text pas', 'academia' ),
							'name'          => 'text',
							'type'          => 'textarea',
							'rows'          => 2,
							
						),
					),
					
				),
				array(
					'key'       => 'field_academia_mult_tab_read',
					'label'     => __( 'Până atunci', 'academia' ),
					'type'      => 'tab',
					'name'      => '',
					'placement' => 'top',
				),
				array(
					'key'           => 'field_academia_mult_section_read_on',
					'label'         => __( 'Afișează secțiunea', 'academia' ),
					'name'          => 'section_read_on',
					'type'          => 'true_false',
					'instructions'  => __( 'Oprit = secțiunea nu apare pe site. Textele rămân salvate.', 'academia' ),
					'ui'            => 1,
					'ui_on_text'    => __( 'Publicată', 'academia' ),
					'ui_off_text'   => __( 'Ascunsă', 'academia' ),
					'default_value' => 1,
				),
				array(
					'key'          => 'field_academia_mult_read_title',
					'label'        => __( 'Titlu secțiune', 'academia' ),
					'name'         => 'read_title',
					'type'         => 'text',
					
				),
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
						array(
							'key'           => 'field_academia_mult_link_text',
							'label'         => __( 'Text', 'academia' ),
							'name'          => 'text',
							'type'          => 'text',
							
						),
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
			'key'      => 'group_academia_404',
			'title'    => __( 'Pagina 404', 'academia' ),
			'location' => array(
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
				array(
					'key'       => 'field_academia_404_tab_hero',
					'label'     => __( 'Hero', 'academia' ),
					'type'      => 'tab',
					'name'      => '',
					'placement' => 'top',
				),
				array(
					'key'           => 'field_academia_404_section_hero_on',
					'label'         => __( 'Afișează secțiunea', 'academia' ),
					'name'          => 'section_404_hero_on',
					'type'          => 'true_false',
					'instructions'  => __( 'Oprit = secțiunea nu apare pe site. Textele rămân salvate.', 'academia' ),
					'ui'            => 1,
					'ui_on_text'    => __( 'Publicată', 'academia' ),
					'ui_off_text'   => __( 'Ascunsă', 'academia' ),
					'default_value' => 1,
				),
				array(
					'key'          => 'field_academia_404_label',
					'label'        => __( 'Eticheta de sus', 'academia' ),
					'name'         => '404_label',
					'type'         => 'text',
					
				),
				array(
					'key'          => 'field_academia_404_num',
					'label'        => __( 'Cifra „404"', 'academia' ),
					'name'         => '404_num',
					'type'         => 'text',
					'instructions' => __( 'Numeralul mare, decorativ, din fundal.', 'academia' ),
					
				),
				array(
					'key'          => 'field_academia_404_title',
					'label'        => __( 'Titlu', 'academia' ),
					'name'         => '404_title',
					'type'         => 'text',
					
				),
				array(
					'key'          => 'field_academia_404_lead',
					'label'        => __( 'Text sub titlu', 'academia' ),
					'name'         => '404_lead',
					'type'         => 'text',
					
				),
				array(
					'key'          => 'field_academia_404_hand',
					'label'        => __( 'Nota scrisă de mână', 'academia' ),
					'name'         => '404_hand',
					'type'         => 'text',
					'instructions' => __( 'Rândul scris cu fontul de mână, sub text. Poate conține <span class="hand-underline">…</span> pentru sublinierea desenată.', 'academia' ),
					
				),
				array(
					'key'          => 'field_academia_404_cta1',
					'label'        => __( 'Buton 1 - text', 'academia' ),
					'name'         => '404_cta1',
					'type'         => 'text',
					'instructions' => __( 'Butonul principal; duce mereu la prima pagină.', 'academia' ),
					
				),
				array(
					'key'          => 'field_academia_404_cta2',
					'label'        => __( 'Buton 2 - text', 'academia' ),
					'name'         => '404_cta2',
					'type'         => 'text',
					'instructions' => __( 'Al doilea buton; duce mereu la pagina Comunitate.', 'academia' ),
					
				),
				array(
					'key'       => 'field_academia_404_tab_links',
					'label'     => __( 'Poate cauți', 'academia' ),
					'type'      => 'tab',
					'name'      => '',
					'placement' => 'top',
				),
				array(
					'key'           => 'field_academia_404_section_links_on',
					'label'         => __( 'Afișează secțiunea', 'academia' ),
					'name'          => 'section_404_links_on',
					'type'          => 'true_false',
					'instructions'  => __( 'Oprit = secțiunea nu apare pe site. Textele rămân salvate.', 'academia' ),
					'ui'            => 1,
					'ui_on_text'    => __( 'Publicată', 'academia' ),
					'ui_off_text'   => __( 'Ascunsă', 'academia' ),
					'default_value' => 1,
				),
				array(
					'key'          => 'field_academia_404_links_label',
					'label'        => __( 'Eticheta secțiunii', 'academia' ),
					'name'         => '404_links_label',
					'type'         => 'text',
					
				),
				array(
					'key'          => 'field_academia_404_links_title',
					'label'        => __( 'Titlu secțiune', 'academia' ),
					'name'         => '404_links_title',
					'type'         => 'text',
					
				),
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
						array(
							'key'           => 'field_academia_404_link_text',
							'label'         => __( 'Text', 'academia' ),
							'name'          => 'text',
							'type'          => 'text',
							
						),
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
