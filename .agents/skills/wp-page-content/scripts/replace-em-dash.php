<?php
/**
 * Înlocuiește liniuța lungă (—) în textele site-ului din baza de date.
 * Rulează: .scripts/wpn eval-file .agents/skills/wp-page-content/scripts/replace-em-dash.php
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit( 1 );
}

/**
 * @param string $text
 * @param bool   $prose Dacă true, ultimele „ — ” devin virgulă; altfel cratimă.
 */
function academia_replace_em_dash_text( string $text, bool $prose = true ): string {
	$em = "\u{2014}";
	if ( ! str_contains( $text, $em ) ) {
		return $text;
	}

	$rules = array(
		' — de confirmat]' => ', de confirmat]',
		' — Academia de alergare by Denisa Dragomir' => ' - Academia de alergare by Denisa Dragomir',
		' — Academia de alergare'                   => ' - Academia de alergare',
		' — by Denisa Dragomir'                      => ' - by Denisa Dragomir',
		' — Denisa Dragomir'                         => ' - Denisa Dragomir',
		'BASIC — '                                   => 'BASIC - ',
		'ADVANCED — '                                => 'ADVANCED - ',
		'PRO — '                                     => 'PRO - ',
		'Academia de alergare — by'                  => 'Academia de alergare - by',
		'politica de cookie-uri — de confirmat'      => 'politica de cookie-uri, de confirmat',
		'confidențialitate — de confirmat'           => 'confidențialitate, de confirmat',
	);

	foreach ( $rules as $from => $to ) {
		$text = str_replace( $from, $to, $text );
	}

	$tail = $prose ? ', ' : ' - ';
	$text = str_replace( ' — ', $tail, $text );
	$text = str_replace( $em, '-', $text );

	return $text;
}

global $wpdb;

$updated = 0;

// postmeta (SCF).
$rows = $wpdb->get_results(
	"SELECT meta_id, meta_value FROM {$wpdb->postmeta} WHERE meta_value LIKE '%—%'",
	ARRAY_A
);
foreach ( $rows as $row ) {
	$new = academia_replace_em_dash_text( (string) $row['meta_value'], true );
	if ( $new !== $row['meta_value'] ) {
		$wpdb->update( $wpdb->postmeta, array( 'meta_value' => $new ), array( 'meta_id' => $row['meta_id'] ) );
		++$updated;
	}
}

// options (Date generale, cookie academia_options_*, serializate gestionate mai jos pentru pressidium).
$rows = $wpdb->get_results(
	$wpdb->prepare(
		"SELECT option_id, option_name, option_value FROM {$wpdb->options} WHERE option_value LIKE %s AND option_name NOT LIKE %s",
		'%' . $wpdb->esc_like( '—' ) . '%',
		$wpdb->esc_like( '_transient_' ) . '%'
	),
	ARRAY_A
);
foreach ( $rows as $row ) {
	$name = $row['option_name'];
	if ( str_starts_with( $name, '_site_transient_' ) || str_starts_with( $name, 'cron' ) ) {
		continue;
	}
	$raw  = $row['option_value'];
	$new  = academia_replace_em_dash_text( $raw, true );
	if ( $name === 'pressidium_cookie_consent_settings' ) {
		$decoded = maybe_unserialize( $raw );
		if ( is_array( $decoded ) ) {
			array_walk_recursive(
				$decoded,
				static function ( &$v ) {
					if ( is_string( $v ) ) {
						$v = academia_replace_em_dash_text( $v, true );
					}
				}
			);
			$new = maybe_serialize( $decoded );
		}
	}
	if ( $name === 'wp_mail_smtp' ) {
		$decoded = maybe_unserialize( $raw );
		if ( is_array( $decoded ) ) {
			array_walk_recursive(
				$decoded,
				static function ( &$v ) {
					if ( is_string( $v ) ) {
						$v = academia_replace_em_dash_text( $v, true );
					}
				}
			);
			$new = maybe_serialize( $decoded );
		}
	}
	if ( $new !== $raw ) {
		$wpdb->update( $wpdb->options, array( 'option_value' => $new ), array( 'option_id' => $row['option_id'] ) );
		++$updated;
	}
}

// posts: titluri, extrase, conținut articole.
$posts = $wpdb->get_results(
	"SELECT ID, post_title, post_excerpt, post_content FROM {$wpdb->posts}
	 WHERE post_title LIKE '%—%' OR post_excerpt LIKE '%—%' OR post_content LIKE '%—%'",
	ARRAY_A
);
foreach ( $posts as $post ) {
	$data  = array();
	$title = academia_replace_em_dash_text( (string) $post['post_title'], true );
	if ( $title !== $post['post_title'] ) {
		$data['post_title'] = $title;
	}
	$excerpt = academia_replace_em_dash_text( (string) $post['post_excerpt'], true );
	if ( $excerpt !== $post['post_excerpt'] ) {
		$data['post_excerpt'] = $excerpt;
	}
	$content = academia_replace_em_dash_text( (string) $post['post_content'], true );
	if ( $content !== $post['post_content'] ) {
		$data['post_content'] = $content;
	}
	if ( $data ) {
		$wpdb->update( $wpdb->posts, $data, array( 'ID' => $post['ID'] ) );
		++$updated;
	}
}

// meniu.
$terms = $wpdb->get_results(
	"SELECT term_id, name FROM {$wpdb->terms} WHERE name LIKE '%—%'",
	ARRAY_A
);
foreach ( $terms as $term ) {
	$new = academia_replace_em_dash_text( (string) $term['name'], true );
	if ( $new !== $term['name'] ) {
		$wpdb->update( $wpdb->terms, array( 'name' => $new ), array( 'term_id' => $term['term_id'] ) );
		++$updated;
	}
}

WP_CLI::success( "Actualizate {$updated} înregistrări cu liniuța lungă înlocuită." );