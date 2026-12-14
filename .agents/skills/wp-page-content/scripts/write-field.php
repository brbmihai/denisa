<?php
/**
 * Write one SCF value that is already stored.
 *
 * From the repo root, value taken from a file so quotes and diacritics survive:
 *   .scripts/wpn eval-file .agents/skills/wp-page-content/scripts/write-field.php post 5 hero_lead /path/value.txt
 *   .scripts/wpn eval-file .agents/skills/wp-page-content/scripts/write-field.php option header_cta /path/value.txt
 *
 * Updates the value only. Does not touch the `_field` reference, and refuses
 * update_field() by the duplicate names `steps` and `faq`.
 *
 * @package academia
 */

if ( ! isset( $args[0], $args[1], $args[2] ) ) {
	fwrite( STDERR, "Usage:\n  .scripts/wpn eval-file .agents/skills/wp-page-content/scripts/write-field.php post POST_ID META_KEY /path/value.txt\n  .scripts/wpn eval-file .agents/skills/wp-page-content/scripts/write-field.php option FIELD_NAME /path/value.txt\n" );
	exit( 1 );
}

global $wpdb;

$mode = (string) $args[0];
$file = (string) $args[ count( $args ) - 1 ];

if ( 'post' === $mode && ! isset( $args[3] ) ) {
	fwrite( STDERR, "Usage: .scripts/wpn eval-file .agents/skills/wp-page-content/scripts/write-field.php post POST_ID META_KEY /path/value.txt\n" );
	exit( 1 );
}

if ( ! is_readable( $file ) ) {
	fwrite( STDERR, "Cannot read {$file}\n" );
	exit( 1 );
}

$value = file_get_contents( $file );
if ( false === $value ) {
	fwrite( STDERR, "Cannot read {$file}\n" );
	exit( 1 );
}
if ( str_ends_with( $value, "\n" ) ) {
	$value = substr( $value, 0, -1 );
}

/**
 * @param string $name Field or option name.
 * @return bool
 */
function academia_write_field_is_secret( $name ) {
	return (bool) preg_match( '/secret|turnstile|password|gtm_|ga_measurement/i', $name );
}

if ( 'post' === $mode ) {
	$post_id = (int) $args[1];
	$key     = (string) $args[2];

	if ( $post_id <= 0 || '' === $key || str_starts_with( $key, '_' ) ) {
		fwrite( STDERR, "Refusing post id or a reference key. Pass the value key (hero_lead), never _hero_lead.\n" );
		exit( 1 );
	}
	if ( in_array( $key, array( 'steps', 'faq' ), true ) ) {
		fwrite( STDERR, "Refusing update by the name \"{$key}\". Those names exist on several pages. Write one cell (steps_0_title) or update_field() with the field key from academia_field_key().\n" );
		exit( 1 );
	}
	if ( academia_write_field_is_secret( $key ) ) {
		fwrite( STDERR, "Refusing a secret field.\n" );
		exit( 1 );
	}
	if ( ! metadata_exists( 'post', $post_id, $key ) || ! metadata_exists( 'post', $post_id, '_' . $key ) ) {
		fwrite( STDERR, "No saved value or no SCF reference _{$key} on post {$post_id}. This script only replaces an existing cell.\n" );
		exit( 1 );
	}

	$before = get_post_meta( $post_id, $key, true );
	update_post_meta( $post_id, $key, $value );
	$after = get_post_meta( $post_id, $key, true );
	echo "post {$post_id} {$key}\n";
	echo "before: {$before}\n";
	echo "after:  {$after}\n";
	exit( (string) $after === (string) $value ? 0 : 1 );
}

if ( 'option' === $mode ) {
	$name = (string) $args[1];
	if ( '' === $name || str_starts_with( $name, '_' ) || academia_write_field_is_secret( $name ) ) {
		fwrite( STDERR, "Refusing that option name.\n" );
		exit( 1 );
	}
	if ( ! str_starts_with( $name, 'academia_options_' ) ) {
		$name = 'academia_options_' . $name;
	}
	$stored = $wpdb->get_var( $wpdb->prepare( "SELECT option_id FROM {$wpdb->options} WHERE option_name = %s", $name ) );
	$ref    = '_' . $name;
	$ref_id = $wpdb->get_var( $wpdb->prepare( "SELECT option_id FROM {$wpdb->options} WHERE option_name = %s", $ref ) );
	if ( ! $stored || ! $ref_id ) {
		fwrite( STDERR, "Option {$name} or its SCF reference {$ref} is missing. This script only replaces an existing value.\n" );
		exit( 1 );
	}

	$before = get_option( $name );
	update_option( $name, $value );
	$after = get_option( $name );
	echo "option {$name}\n";
	echo 'before: ' . ( is_scalar( $before ) ? $before : wp_json_encode( $before ) ) . "\n";
	echo 'after:  ' . ( is_scalar( $after ) ? $after : wp_json_encode( $after ) ) . "\n";
	exit( (string) $after === (string) $value ? 0 : 1 );
}

fwrite( STDERR, "First argument must be post or option.\n" );
exit( 1 );
