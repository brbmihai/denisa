<?php
/**
 * Constructori mici pentru câmpurile SCF ale paginilor.
 *
 * Fiecare funcție întoarce exact array-ul pe care l-ar scrie cineva de mână;
 * nu adaugă setări în plus. Cheia câmpului se formează din prefix și nume
 * (vezi academia_field_key()), deci cheile, de care depind valorile salvate în
 * baza de date, rămân cele vechi.
 *
 * Fișierul e încărcat explicit din academia_load_field_groups() (inc/fields.php),
 * înaintea celorlalte: despre.php și sponsori.php își înregistrează grupul chiar
 * la încărcare, nu pe un hook.
 *
 * Funcțiile care întorc două câmpuri (tab + comutator) se desfac în lista de
 * câmpuri cu `...`.
 *
 * @package academia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Locația unui grup: pagina cu slug-ul dat. Slug-ul e rezolvat la ID, ca grupul
 * să rămână legat de pagină și după un reimport.
 *
 * @param string $slug Slug-ul paginii.
 * @return array
 */
function academia_field_page_location( $slug ) {
	$page = get_page_by_path( $slug );

	return array(
		array(
			array(
				'param'    => 'page',
				'operator' => '==',
				'value'    => $page ? $page->ID : 0,
			),
		),
	);
}

/**
 * Cheia unui câmp: `field_academia_{$prefix}_{$name}`. Cu prefix gol cheia e
 * `field_academia_{$name}`: la Contact și 404 numele câmpului conține deja
 * pagina (`contact_hero_label`, `404_title`).
 *
 * @param string $prefix Prefixul cheii (de obicei pagina: „home", „trail").
 * @param string $name   Numele câmpului.
 * @return string
 */
function academia_field_key( $prefix, $name ) {
	return 'field_academia_' . ( '' === $prefix ? '' : $prefix . '_' ) . $name;
}

/**
 * Elimină setările `null`: așa un apel poate scoate o setare implicită a
 * constructorului (de ex. `array( 'library' => null )`).
 *
 * @param array $field Câmpul.
 * @return array
 */
function academia_field_clean( $field ) {
	return array_filter(
		$field,
		static function ( $value ) {
			return null !== $value;
		}
	);
}

/**
 * Un tab din editorul paginii.
 *
 * @param string $prefix Prefixul cheii (de obicei pagina: „home", „trail").
 * @param string $key    Cheia secțiunii; cheia câmpului e ..._tab_{$key}.
 * @param string $label  Eticheta tabului.
 * @return array
 */
function academia_field_tab( $prefix, $key, $label ) {
	return array(
		'key'       => academia_field_key( $prefix, 'tab_' . $key ),
		'label'     => $label,
		'type'      => 'tab',
		'name'      => '',
		'placement' => 'top',
	);
}

/**
 * Tabul unei secțiuni și comutatorul ei „Afișează secțiunea"
 * (`section_{$key}_on`, pornit implicit). Se folosește cu `...`.
 *
 * @param string $prefix Prefixul cheii.
 * @param string $key    Cheia secțiunii.
 * @param string $label  Eticheta tabului.
 * @param array  $toggle Setări care înlocuiesc pe cele ale comutatorului
 *                       (de ex. `default_value` sau `instructions`).
 * @return array[]
 */
function academia_field_section( $prefix, $key, $label, $toggle = array() ) {
	return array(
		academia_field_tab( $prefix, $key, $label ),
		array_merge(
			array(
				'key'           => academia_field_key( $prefix, 'section_' . $key . '_on' ),
				'label'         => __( 'Afișează secțiunea', 'academia' ),
				'name'          => 'section_' . $key . '_on',
				'type'          => 'true_false',
				'instructions'  => __( 'Oprit = secțiunea nu apare pe site. Textele rămân salvate.', 'academia' ),
				'ui'            => 1,
				'ui_on_text'    => __( 'Publicată', 'academia' ),
				'ui_off_text'   => __( 'Ascunsă', 'academia' ),
				'default_value' => 1,
			),
			$toggle
		),
	);
}

/**
 * Un câmp simplu: `text`, `url`, `email` etc.
 *
 * @param string      $prefix       Prefixul cheii; gol = cheia e field_academia_{$name}.
 * @param string      $name         Numele câmpului (meta).
 * @param string      $label        Eticheta din admin.
 * @param string|null $instructions Explicația de sub etichetă; null = fără.
 * @param array       $extra        Alte setări (de ex. `type`, `placeholder`).
 * @return array
 */
function academia_field_text( $prefix, $name, $label, $instructions = null, $extra = array() ) {
	return academia_field_clean(
		array_merge(
			array(
				'key'          => academia_field_key( $prefix, $name ),
				'label'        => $label,
				'name'         => $name,
				'type'         => 'text',
				'instructions' => $instructions,
			),
			$extra
		)
	);
}

/**
 * Un câmp `textarea`.
 *
 * @param string      $prefix       Prefixul cheii.
 * @param string      $name         Numele câmpului.
 * @param string      $label        Eticheta din admin.
 * @param int         $rows         Înălțimea în rânduri.
 * @param string|null $instructions Explicația de sub etichetă; null = fără.
 * @param array       $extra        Alte setări (de ex. `new_lines`).
 * @return array
 */
function academia_field_textarea( $prefix, $name, $label, $rows = 2, $instructions = null, $extra = array() ) {
	return academia_field_text(
		$prefix,
		$name,
		$label,
		$instructions,
		array_merge(
			array(
				'type' => 'textarea',
				'rows' => $rows,
			),
			$extra
		)
	);
}

/**
 * Un câmp `image` care întoarce ID-ul atașamentului. Gol = rămâne fotografia
 * din temă (vezi academia_picture()).
 *
 * @param string      $prefix       Prefixul cheii.
 * @param string      $name         Numele câmpului.
 * @param string      $label        Eticheta din admin.
 * @param string|null $instructions Explicația de sub etichetă; null = fără.
 * @param array       $extra        Alte setări; `null` scoate o setare implicită.
 * @return array
 */
function academia_field_image( $prefix, $name, $label, $instructions = null, $extra = array() ) {
	return academia_field_text(
		$prefix,
		$name,
		$label,
		$instructions,
		array_merge(
			array(
				'type'          => 'image',
				'return_format' => 'id',
				'preview_size'  => 'medium',
				'library'       => 'all',
			),
			$extra
		)
	);
}
