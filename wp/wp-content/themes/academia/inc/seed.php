<?php
/**
 * Însămânțarea unică a listelor repetabile.
 *
 * `wp academia seed` scrie în baza de date câmpurile care încă au `default_value`
 * în definiția PHP (numai dacă lipsesc din DB). După migrarea la conținut
 * doar în DB, refacerea unui mediu nou se face din backup SQL (vezi
 * `.docs/backups/`) sau reactivarea temporară a `default_value` în cod.
 *
 * Nu suprascrie câmpuri deja salvate (referință SCF = cheia câmpului).
 *
 * @package academia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Suntem în faza de însămânțare?
 *
 * @return bool
 */
function academia_seeding() {
	static $on = null;

	if ( null === $on ) {
		$on = (bool) get_option( 'academia_seed_pending', false );
	}

	return $on;
}

/**
 * Scrie în baza de date lista din șablon, dacă repeaterul nu a fost salvat.
 *
 * Apelat din `academia_rows()`. Nu suprascrie nimic: dacă există deja rânduri,
 * `academia_rows()` nici nu ajunge aici.
 *
 * @param string $name     Numele repeaterului.
 * @param array  $fallback Lista din șablon.
 * @param int    $post_id  Postarea.
 * @return void
 */
function academia_seed_rows( $name, array $fallback, $post_id ) {
	if ( ! academia_seeding() || empty( $fallback ) || ! function_exists( 'update_field' ) ) {
		return;
	}

	// Doar dacă nu există deja o valoare salvată - inclusiv una golită
	// intenționat de client, caz în care meta există și e un array gol.
	if ( metadata_exists( 'post', $post_id, $name ) ) {
		return;
	}

	// Scriem după CHEIE, nu după nume. Cinci grupuri definesc câte un repeater
	// numit `steps` și patru câte unul numit `faq`; `update_field( 'steps', … )`
	// rezolvă numele pe primul grup încărcat, nu pe cel al paginii, și ar scrie
	// rândurile cu sub-câmpurile altei pagini. Rândurile ar arăta corecte în
	// baza de date și ar randa goale în pagină.
	$key = academia_field_key( $name, $post_id );

	if ( ! $key ) {
		return;
	}

	update_field( $key, $fallback, $post_id );
}

/**
 * Cheia unui câmp, căutată doar printre grupurile care se aplică paginii date.
 *
 * @param string $name    Numele câmpului.
 * @param int    $post_id Pagina.
 * @return string Cheia, sau '' dacă nu există.
 */
function academia_field_key( $name, $post_id ) {
	if ( ! function_exists( 'acf_get_field_groups' ) ) {
		return '';
	}

	$groups = acf_get_field_groups(
		array(
			'post_id'   => $post_id,
			'post_type' => get_post_type( $post_id ),
		)
	);

	foreach ( $groups as $group ) {
		foreach ( (array) acf_get_fields( $group['key'] ) as $field ) {
			$found = academia_find_field( $field, $name );

			if ( $found ) {
				return $found;
			}
		}
	}

	return '';
}

/**
 * Caută recursiv un câmp după nume, inclusiv în sub-câmpuri.
 *
 * @param array  $field Definiția câmpului.
 * @param string $name  Numele căutat.
 * @return string Cheia, sau '' .
 */
function academia_find_field( array $field, $name ) {
	if ( isset( $field['name'] ) && $field['name'] === $name ) {
		return $field['key'];
	}

	foreach ( (array) ( $field['sub_fields'] ?? array() ) as $sub ) {
		$found = academia_find_field( $sub, $name );

		if ( $found ) {
			return $found;
		}
	}

	return '';
}

/**
 * Paginile și opțiunile care primesc însămânțare din `default_value`.
 *
 * @return array<string, int|string> slug sau cheie → post ID / options id.
 */
function academia_seed_targets() {
	$targets = array();

	$front = (int) get_option( 'page_on_front' );
	if ( $front ) {
		$targets['acasa'] = $front;
	}

	foreach (
		array(
			'planuri-de-antrenament',
			'alergare-pentru-incepatori',
			'alergare-pe-asfalt',
			'trail-si-ultra',
			'comunitate',
			'despre-denisa',
			'contact',
			'multumim',
		) as $slug
	) {
		$page = get_page_by_path( $slug );

		if ( $page ) {
			$targets[ $slug ] = (int) $page->ID;
		}
	}

	$targets['date-generale'] = academia_options_id();

	return $targets;
}

/**
 * Tipuri de câmpuri de container - nu se scriu în baza de date.
 *
 * @param string $type Tipul SCF.
 * @return bool
 */
function academia_seed_is_layout_field( $type ) {
	return in_array( $type, array( 'tab', 'message', 'accordion' ), true );
}

/**
 * Curăță o valoare de însămânțat: fără câmpuri imagine, recursiv în repeatere.
 *
 * @param mixed $value Valoarea.
 * @param array $field Definiția câmpului.
 * @return mixed
 */
function academia_seed_prepare_value( $value, array $field ) {
	$type = $field['type'] ?? '';

	if ( 'image' === $type ) {
		return null;
	}

	if ( 'repeater' !== $type || ! is_array( $value ) ) {
		return $value;
	}

	$image_names = academia_seed_image_subfield_names( $field );
	$out         = array();

	foreach ( $value as $row ) {
		if ( ! is_array( $row ) ) {
			continue;
		}

		$clean = array();

		foreach ( $row as $sub_name => $sub_val ) {
			if ( in_array( $sub_name, $image_names, true ) ) {
				continue;
			}

			$sub_field = academia_seed_subfield_by_name( $field, $sub_name );

			if ( $sub_field ) {
				$prepared = academia_seed_prepare_value( $sub_val, $sub_field );

				if ( null !== $prepared ) {
					$clean[ $sub_name ] = $prepared;
				}
			} else {
				$clean[ $sub_name ] = $sub_val;
			}
		}

		$out[] = $clean;
	}

	return $out;
}

/**
 * Numele sub-câmpurilor de tip imagine dintr-un repeater.
 *
 * @param array $field Repeater.
 * @return string[]
 */
function academia_seed_image_subfield_names( array $field ) {
	$names = array();

	foreach ( (array) ( $field['sub_fields'] ?? array() ) as $sub ) {
		if ( ( $sub['type'] ?? '' ) === 'image' && ! empty( $sub['name'] ) ) {
			$names[] = $sub['name'];
		}
	}

	return $names;
}

/**
 * Găsește un sub-câmp după nume (un nivel).
 *
 * @param array  $field Repeater sau grup.
 * @param string $name  Numele.
 * @return array|null
 */
function academia_seed_subfield_by_name( array $field, $name ) {
	foreach ( (array) ( $field['sub_fields'] ?? array() ) as $sub ) {
		if ( isset( $sub['name'] ) && $sub['name'] === $name ) {
			return $sub;
		}
	}

	return null;
}

/**
 * Scrie în baza de date valorile `default_value` din grupurile înregistrate.
 *
 * @param array{dry_run?: bool} $args Opțiuni.
 * @return array{write: int, skip: int, errors: string[]}
 */
function academia_seed_from_field_defaults( array $args = array() ) {
	$dry_run = ! empty( $args['dry_run'] );
	$stats   = array(
		'write'  => 0,
		'skip'   => 0,
		'errors' => array(),
	);

	if ( ! function_exists( 'acf_get_field_groups' ) || ! function_exists( 'update_field' ) ) {
		$stats['errors'][] = 'SCF/ACF nu este disponibil.';

		return $stats;
	}

	foreach ( academia_seed_targets() as $label => $post_id ) {
		if ( 'date-generale' === $label ) {
			$groups = acf_get_field_groups(
				array(
					'options_page' => 'academia-options',
				)
			);
		} else {
			$groups = acf_get_field_groups(
				array(
					'post_id' => $post_id,
				)
			);
		}

		foreach ( $groups as $group ) {
			$fields = acf_get_fields( $group['key'] );

			if ( ! is_array( $fields ) ) {
				continue;
			}

			academia_seed_walk_fields( $fields, $post_id, $dry_run, $stats, $label );
		}
	}

	return $stats;
}

/**
 * Parcurge câmpurile de nivel superior ale unui grup.
 *
 * @param array      $fields  Lista de câmpuri.
 * @param int|string $post_id Postarea sau ID opțiuni.
 * @param bool       $dry_run Doar raportează.
 * @param array      $stats   Contoare (modificat prin referință).
 * @param string     $label   Etichetă pentru log.
 * @return void
 */
function academia_seed_walk_fields( array $fields, $post_id, $dry_run, array &$stats, $label ) {
	foreach ( $fields as $field ) {
		$type = $field['type'] ?? '';

		if ( academia_seed_is_layout_field( $type ) ) {
			continue;
		}

		if ( 'image' === $type ) {
			continue;
		}

		$name = $field['name'] ?? '';

		if ( '' === $name ) {
			continue;
		}

		$ref = acf_get_reference( $name, $post_id );

		if ( $ref === ( $field['key'] ?? '' ) ) {
			++$stats['skip'];
			continue;
		}

		if ( $ref && $ref !== ( $field['key'] ?? '' ) ) {
			$stats['errors'][] = sprintf(
				'%s (%s): referință greșită pentru „%s" - salvat %s, așteptat %s.',
				$label,
				$post_id,
				$name,
				$ref,
				$field['key']
			);
			continue;
		}

		if ( ! array_key_exists( 'default_value', $field ) ) {
			continue;
		}

		$value = academia_seed_prepare_value( $field['default_value'], $field );

		if ( null === $value ) {
			continue;
		}

		if ( 'repeater' === $type && ( ! is_array( $value ) || empty( $value ) ) ) {
			continue;
		}

		if ( $dry_run ) {
			academia_seed_log( "write\t{$label}\t{$name}" );
		} else {
			update_field( $field['key'], $value, $post_id );
		}

		++$stats['write'];
	}
}

/**
 * Log pentru WP-CLI sau error_log.
 *
 * @param string $message Mesaj.
 * @return void
 */
function academia_seed_log( $message ) {
	if ( defined( 'WP_CLI' ) && WP_CLI && class_exists( 'WP_CLI' ) ) {
		WP_CLI::log( $message );
	}
}

if ( defined( 'WP_CLI' ) && WP_CLI ) {
	/**
	 * Însămânțează câmpurile SCF din `default_value` înregistrat în PHP.
	 */
	class Academia_Seed_CLI_Command {

		/**
		 * Scrie în baza de date valorile implicite ale câmpurilor (doar lipsă).
		 *
		 * ## OPTIONS
		 *
		 * [--dry-run]
		 * : Listează câmpurile care ar fi scrise, fără update.
		 *
		 * ## EXAMPLES
		 *
		 *     wp academia seed
		 *     wp academia seed --dry-run
		 *
		 * @param array $args       Poziționale.
		 * @param array $assoc_args Opțiuni.
		 */
		public function __invoke( $args, $assoc_args ) {
			$dry_run = isset( $assoc_args['dry-run'] );
			$stats   = academia_seed_from_field_defaults( array( 'dry_run' => $dry_run ) );

			foreach ( $stats['errors'] as $err ) {
				WP_CLI::warning( $err );
			}

			WP_CLI::success(
				sprintf(
					'%s: %d scrise, %d sărite, %d erori.',
					$dry_run ? 'Dry-run' : 'Seed',
					$stats['write'],
					$stats['skip'],
					count( $stats['errors'] )
				)
			);

			if ( ! empty( $stats['errors'] ) ) {
				exit( 1 );
			}
		}
	}

	WP_CLI::add_command( 'academia seed', 'Academia_Seed_CLI_Command' );
}
