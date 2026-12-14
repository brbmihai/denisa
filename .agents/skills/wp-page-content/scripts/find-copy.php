<?php
/**
 * Where a visitor-facing string is stored.
 *
 * From the repo root:
 *   .scripts/wpn eval-file .agents/skills/wp-page-content/scripts/find-copy.php 'fragment'
 *
 * Read-only. Skips SCF reference keys (they start with _) and does not print
 * Turnstile, GTM or other secret options.
 *
 * @package academia
 */

if ( ! isset( $args[0] ) || '' === trim( (string) $args[0] ) ) {
	fwrite( STDERR, "Usage: .scripts/wpn eval-file .agents/skills/wp-page-content/scripts/find-copy.php 'fragment'\n" );
	exit( 1 );
}

$needle = (string) $args[0];

/**
 * One line, collapsed, cut around the match.
 *
 * @param string $value  Stored text.
 * @param string $needle Search fragment.
 * @return string
 */
function academia_find_copy_snippet( $value, $needle ) {
	$value = preg_replace( '/\s+/u', ' ', wp_strip_all_tags( (string) $value ) );
	$pos   = mb_stripos( $value, $needle );
	if ( false === $pos ) {
		$pos = 0;
	}
	$start = max( 0, $pos - 40 );
	$slice = mb_substr( $value, $start, 140 );
	if ( $start > 0 ) {
		$slice = '…' . $slice;
	}
	if ( mb_strlen( $value ) > $start + 140 ) {
		$slice .= '…';
	}
	return $slice;
}

/**
 * @param string $name Option or meta name.
 * @return bool
 */
function academia_find_copy_is_secret( $name ) {
	return (bool) preg_match( '/secret|turnstile|password|gtm_|ga_measurement/i', $name );
}

global $wpdb;

$like = '%' . $wpdb->esc_like( $needle ) . '%';
$hits = 0;

echo "source\tid\tkey\tsnippet\n";

$meta_rows = $wpdb->get_results(
	$wpdb->prepare(
		"SELECT post_id, meta_key, meta_value FROM {$wpdb->postmeta}
		 WHERE meta_value LIKE %s AND meta_key NOT LIKE %s
		 ORDER BY post_id, meta_key
		 LIMIT 40",
		$like,
		$wpdb->esc_like( '_' ) . '%'
	)
);

foreach ( $meta_rows as $row ) {
	if ( academia_find_copy_is_secret( $row->meta_key ) ) {
		continue;
	}
	$hits++;
	echo "postmeta\t{$row->post_id}\t{$row->meta_key}\t" . academia_find_copy_snippet( $row->meta_value, $needle ) . "\n";
}

$option_rows = $wpdb->get_results(
	$wpdb->prepare(
		"SELECT option_name, option_value FROM {$wpdb->options}
		 WHERE option_name LIKE %s AND option_name NOT LIKE %s AND option_value LIKE %s
		 ORDER BY option_name
		 LIMIT 40",
		'academia_options_%',
		$wpdb->esc_like( '_' ) . '%',
		$like
	)
);

foreach ( $option_rows as $row ) {
	if ( academia_find_copy_is_secret( $row->option_name ) ) {
		echo "option\t\t{$row->option_name}\t[value withheld]\n";
		$hits++;
		continue;
	}
	$hits++;
	echo "option\t\t{$row->option_name}\t" . academia_find_copy_snippet( $row->option_value, $needle ) . "\n";
}

$pressidium = get_option( 'pressidium_cookie_consent_settings' );
if ( is_array( $pressidium ) ) {
	$walk = static function ( $node, $path ) use ( &$walk, $needle, &$hits ) {
		if ( $hits > 80 ) {
			return;
		}
		if ( is_string( $node ) && false !== mb_stripos( $node, $needle ) ) {
			$hits++;
			echo "pressidium\t\t{$path}\t" . academia_find_copy_snippet( $node, $needle ) . "\n";
			return;
		}
		if ( ! is_array( $node ) ) {
			return;
		}
		foreach ( $node as $key => $value ) {
			$walk( $value, '' === $path ? (string) $key : $path . '.' . $key );
		}
	};
	$walk( $pressidium['languages']['ro'] ?? array(), 'languages.ro' );
}

$post_rows = $wpdb->get_results(
	$wpdb->prepare(
		"SELECT ID, post_type, post_name, post_title, post_excerpt, post_content
		 FROM {$wpdb->posts}
		 WHERE post_status IN ('publish','draft','private')
		   AND post_type IN ('post','page','nav_menu_item')
		   AND (post_title LIKE %s OR post_excerpt LIKE %s OR post_content LIKE %s)
		 ORDER BY ID
		 LIMIT 40",
		$like,
		$like,
		$like
	)
);

foreach ( $post_rows as $row ) {
	foreach ( array( 'post_title', 'post_excerpt', 'post_content' ) as $col ) {
		if ( false === mb_stripos( (string) $row->$col, $needle ) ) {
			continue;
		}
		$hits++;
		$label = 'nav_menu_item' === $row->post_type ? 'menu' : $row->post_type;
		echo "{$label}\t{$row->ID}\t{$col}\t" . academia_find_copy_snippet( $row->$col, $needle ) . "\n";
	}
}

$root = __DIR__;
for ( $up = 0; $up < 8 && ! is_file( $root . '/.scripts/wpn' ); $up++ ) {
	$parent = dirname( $root );
	if ( $parent === $root ) {
		break;
	}
	$root = $parent;
}
$theme = $root . '/wp/wp-content/themes/academia';
if ( is_dir( $theme ) ) {
	$iterator = new RecursiveIteratorIterator(
		new RecursiveDirectoryIterator( $theme, FilesystemIterator::SKIP_DOTS )
	);
	$shown = 0;
	foreach ( $iterator as $file ) {
		if ( $shown >= 25 || 'php' !== $file->getExtension() ) {
			continue;
		}
		$rel   = 'wp/wp-content/themes/academia/' . substr( $file->getPathname(), strlen( $theme ) + 1 );
		$lines = file( $file->getPathname() );
		if ( ! is_array( $lines ) ) {
			continue;
		}
		foreach ( $lines as $number => $line ) {
			if ( false === mb_stripos( $line, $needle ) ) {
				continue;
			}
			$hits++;
			$shown++;
			echo "php\t\t{$rel}:" . ( $number + 1 ) . "\t" . academia_find_copy_snippet( $line, $needle ) . "\n";
			if ( $shown >= 25 ) {
				break;
			}
		}
	}
}

if ( 0 === $hits ) {
	fwrite( STDERR, "No match. The string may be split across fields, or it is not on the site.\n" );
	exit( 2 );
}
