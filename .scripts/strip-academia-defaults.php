#!/usr/bin/env php
<?php
/**
 * Elimină fallback-urile din apelurile academia_* și cheile default_value din inc/fields.
 *
 * Usage: php .scripts/strip-academia-defaults.php [--dry-run]
 */

$dry_run = in_array( '--dry-run', $argv, true );
$root    = dirname( __DIR__ );
$theme   = $root . '/wp/wp-content/themes/academia';

$files = array_merge(
	glob( $theme . '/*.php' ) ?: array(),
	glob( $theme . '/inc/*.php' ) ?: array(),
	array( $theme . '/inc/seo.php' )
);

foreach ( glob( $theme . '/inc/fields/*.php' ) ?: array() as $f ) {
	$files[] = $f;
}

$files = array_unique( $files );

foreach ( $files as $file ) {
	if ( str_ends_with( $file, '/inc/helpers.php' ) ) {
		continue;
	}

	$src = file_get_contents( $file );
	$out = strip_file( $src, $file );

	if ( $out !== $src ) {
		if ( $dry_run ) {
			echo "would change: $file\n";
		} else {
			file_put_contents( $file, $out );
			echo "updated: $file\n";
		}
	}
}

/**
 * @param string $code
 * @param string $file
 * @return string
 */
function strip_file( $code, $file ) {
	$code = strip_template_fallback_vars( $code );
	$code = strip_academia_calls( $code );

	if ( str_contains( $file, '/inc/fields/' ) || str_contains( $file, '/inc/seo.php' ) ) {
		$code = strip_default_value_keys( $code );
	}

	return $code;
}

/**
 * Elimină $academia_*_fallback = array( ... ); din șabloane.
 */
function strip_template_fallback_vars( $code ) {
	$code = preg_replace(
		'/^\$academia_\w+_fallback\s*=\s*array\s*\(.*?\);\s*\n/ms',
		'',
		$code
	);

	$code = preg_replace(
		'/^\$comunitate_members\s*=\s*academia_rows\s*\(\s*\'members\'\s*,\s*array\s*\(.*?\)\s*\)\s*;\s*\n/ms',
		"\$comunitate_members = academia_rows( 'members' );\n",
		$code
	);

	return $code;
}

/**
 * Elimină al doilea argument din academia_field|text|rich|rows.
 */
function strip_academia_calls( $code ) {
	$funcs = array( 'academia_field', 'academia_text', 'academia_rich', 'academia_rows' );
	$len   = strlen( $code );
	$out   = '';
	$i     = 0;

	while ( $i < $len ) {
		$matched = false;

		foreach ( $funcs as $fn ) {
			if ( substr( $code, $i, strlen( $fn ) ) === $fn ) {
				$j = $i + strlen( $fn );
				while ( $j < $len && ctype_space( $code[ $j ] ) ) {
					++$j;
				}
				if ( $j >= $len || $code[ $j ] !== '(' ) {
					break;
				}
				$args_start = $j + 1;
				$end        = find_matching_paren( $code, $j );
				if ( false === $end ) {
					break;
				}
				$args_str = substr( $code, $args_start, $end - $args_start );
				$new_args = strip_args_for_func( $fn, $args_str );
				$out     .= $fn . '(' . $new_args . ')';
				$i        = $end + 1;
				$matched  = true;
				break;
			}
		}

		if ( ! $matched ) {
			$out .= $code[ $i ];
			++$i;
		}
	}

	return $out;
}

/**
 * @param string $code
 * @param int    $open_pos
 * @return int|false
 */
function find_matching_paren( $code, $open_pos ) {
	$depth    = 0;
	$len      = strlen( $code );
	$in_str   = false;
	$str_quote = '';

	for ( $i = $open_pos; $i < $len; ++$i ) {
		$c = $code[ $i ];

		if ( $in_str ) {
			if ( '\\' === $c ) {
				++$i;
				continue;
			}
			if ( $c === $str_quote ) {
				$in_str = false;
			}
			continue;
		}

		if ( '"' === $c || "'" === $c ) {
			$in_str    = true;
			$str_quote = $c;
			continue;
		}

		if ( '(' === $c ) {
			++$depth;
		} elseif ( ')' === $c ) {
			--$depth;
			if ( 0 === $depth ) {
				return $i;
			}
		}
	}

	return false;
}

/**
 * @param string $fn
 * @param string $args
 * @return string
 */
function strip_args_for_func( $fn, $args ) {
	$parts = split_top_level_args( $args );

	if ( count( $parts ) <= 1 ) {
		return trim( $args );
	}

	if ( 'academia_field' === $fn && count( $parts ) >= 3 ) {
		return trim( $parts[0] ) . ', ' . trim( $parts[  count( $parts ) - 1 ] );
	}

	return trim( $parts[0] );
}

/**
 * @param string $args
 * @return string[]
 */
function split_top_level_args( $args ) {
	$len     = strlen( $args );
	$depth   = 0;
	$in_str  = false;
	$quote   = '';
	$buf     = '';
	$parts   = array();

	for ( $i = 0; $i < $len; ++$i ) {
		$c = $args[ $i ];

		if ( $in_str ) {
			$buf .= $c;
			if ( '\\' === $c && $i + 1 < $len ) {
				$buf .= $args[ ++$i ];
				continue;
			}
			if ( $c === $quote ) {
				$in_str = false;
			}
			continue;
		}

		if ( '"' === $c || "'" === $c ) {
			$in_str = true;
			$quote  = $c;
			$buf   .= $c;
			continue;
		}

		if ( '(' === $c || '[' === $c ) {
			++$depth;
			$buf .= $c;
			continue;
		}
		if ( ')' === $c || ']' === $c ) {
			--$depth;
			$buf .= $c;
			continue;
		}

		if ( ',' === $c && 0 === $depth ) {
			$parts[] = $buf;
			$buf     = '';
			continue;
		}

		$buf .= $c;
	}

	if ( '' !== $buf ) {
		$parts[] = $buf;
	}

	return $parts;
}

/**
 * Elimină intrările 'default_value' => … din definițiile de câmpuri.
 */
function strip_default_value_keys( $code ) {
	$needle = "'default_value'";
	$out    = '';
	$len    = strlen( $code );
	$i      = 0;

	while ( ( $pos = strpos( $code, $needle, $i ) ) !== false ) {
		$out .= substr( $code, $i, $pos - $i );
		$j    = $pos + strlen( $needle );
		while ( $j < $len && ctype_space( $code[ $j ] ) ) {
			++$j;
		}
		if ( $j + 1 < $len && '=>' === substr( $code, $j, 2 ) ) {
			$j += 2;
			while ( $j < $len && ctype_space( $code[ $j ] ) ) {
				++$j;
			}
			$value_end = find_php_value_end( $code, $j );
			$j         = $value_end;
			while ( $j < $len && ctype_space( $code[ $j ] ) ) {
				++$j;
			}
			if ( $j < $len && ',' === $code[ $j ] ) {
				++$j;
			}
			$i = $j;
			continue;
		}
		$out .= $needle;
		$i    = $pos + strlen( $needle );
	}

	$out .= substr( $code, $i );

	return $out;
}

/**
 * @param string $code
 * @param int    $start
 * @return int
 */
function find_php_value_end( $code, $start ) {
	$len = strlen( $code );
	$c   = $code[ $start ] ?? '';

	if ( "'" === $c || '"' === $c ) {
		$quote = $c;
		for ( $i = $start + 1; $i < $len; ++$i ) {
			if ( '\\' === $code[ $i ] ) {
				++$i;
				continue;
			}
			if ( $code[ $i ] === $quote ) {
				return $i + 1;
			}
		}
		return $len;
	}

	if ( 'a' === $c && str_starts_with( substr( $code, $start ), 'array' ) ) {
		$open = strpos( $code, '(', $start );
		if ( false === $open ) {
			return $start + 1;
		}

		return find_matching_paren( $code, $open ) + 1;
	}

	// Numere, true/false/null, constante simple.
	for ( $i = $start; $i < $len; ++$i ) {
		if ( in_array( $code[ $i ], array( ',', ')', "\n" ), true ) ) {
			return $i;
		}
	}

	return $len;
}