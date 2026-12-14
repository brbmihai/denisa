<?php
/**
 * Helperii folosiți de toate șabloanele.
 *
 * Conținutul editabil vine din baza de date (SCF). După `wp academia seed`,
 * nu mai există text de rezervă în șabloane. Câmpul gol salvat în admin
 * rămâne gol la randare.
 *
 * @package academia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Câmpul a fost salvat cel puțin o dată în SCF (inclusiv gol, la salvare).
 *
 * @param string       $name    Numele câmpului.
 * @param int|string|null $post_id Postarea, ID opțiuni sau null = curentă.
 * @return bool
 */
function academia_field_is_saved( $name, $post_id = null ) {
	if ( ! function_exists( 'acf_get_reference' ) ) {
		return false;
	}

	if ( null === $post_id ) {
		$post_id = get_the_ID();
	}

	return (bool) acf_get_reference( $name, $post_id );
}

/**
 * Valoarea unui câmp SCF.
 *
 * @param string       $name     Numele câmpului.
 * @param int|string|null $post_id Postarea sau ID opțiuni; implicit cea curentă.
 * @return mixed
 */
function academia_field( $name, $post_id = null ) {
	if ( ! function_exists( 'get_field' ) ) {
		return '';
	}

	$value = get_field( $name, $post_id );

	return false === $value ? '' : $value;
}

/**
 * Câmp din **Date generale** (header, subsol, GTM).
 *
 * @param string $name Numele câmpului.
 * @return mixed
 */
function academia_global_field( $name ) {
	return academia_field( $name, academia_options_id() );
}

/**
 * Telefon afișat și link de apelare (Date generale), cu fallback.
 *
 * @return string
 */
function academia_phone_display() {
	$phone = academia_global_field( 'phone' );
	return ( is_string( $phone ) && '' !== $phone ) ? $phone : '0762 605 372';
}

/**
 * @return string
 */
function academia_phone_tel_href() {
	$href = academia_global_field( 'phone_href' );
	return ( is_string( $href ) && '' !== $href ) ? $href : '+40762605372';
}

/**
 * Secțiunea e publicată? Comutatorul „Afișează secțiunea" din tabul ei
 * (câmp `section_{$key}_on`). Netrecut prin admin = publicată.
 *
 * @param string          $key     Cheia secțiunii (ex.: offer).
 * @param int|string|null $post_id Postarea; implicit cea curentă.
 * @return bool
 */
function academia_section_on( $key, $post_id = null ) {
	if ( ! function_exists( 'get_field' ) ) {
		return true;
	}

	$value = get_field( 'section_' . $key . '_on', $post_id );

	return null === $value || '' === $value ? true : (bool) $value;
}

/**
 * Rândurile unui repeater SCF.
 *
 * @param string       $name    Numele repeater-ului.
 * @param int|string|null $post_id Postarea; implicit cea curentă.
 * @return array
 */
function academia_rows( $name, $post_id = null ) {
	$rows = academia_field( $name, $post_id );

	return is_array( $rows ) ? $rows : array();
}

/**
 * Scoate un text editabil, escapat pentru conținut HTML.
 *
 * @param string $name Numele câmpului.
 * @return void
 */
function academia_text( $name, $post_id = null ) {
	echo esc_html( (string) academia_field( $name, $post_id ) );
}

/**
 * Scoate un text editabil care poate conține markup inline permis
 * (<strong>, <em>, <a>, <br>, <span class="ph">…).
 *
 * @param string       $name    Numele câmpului.
 * @param int|string|null $post_id Postarea sau ID opțiuni; implicit cea curentă.
 * @return void
 */
function academia_rich( $name, $post_id = null ) {
	echo wp_kses(
		(string) academia_field( $name, $post_id ),
		array(
			'strong' => array(),
			'b'      => array(),
			'em'     => array(),
			'i'      => array(),
			'br'     => array(),
			'span'   => array( 'class' => array() ),
			'small'  => array(),
			'a'      => array(
				'href'   => array(),
				'rel'    => array(),
				'target' => array(),
				'class'  => array(),
			),
		)
	);
}

/**
 * URL-ul unei pagini după slug. Înlocuiește legăturile relative din static
 * (`contact.html` → `/contact/`), inclusiv parametrii de query pe care îi
 * citesc conversion.js și contact.js.
 *
 * @param string $slug  Slug-ul paginii, sau 'home' pentru prima pagină.
 * @param array  $query Parametri de query (drum, plan).
 * @return string
 */
function academia_page_url( $slug, array $query = array() ) {
	static $cache = array();

	if ( 'home' === $slug || '' === $slug ) {
		$url = home_url( '/' );
	} elseif ( isset( $cache[ $slug ] ) ) {
		$url = $cache[ $slug ];
	} else {
		$page = get_page_by_path( $slug );
		$url  = $page ? get_permalink( $page ) : home_url( '/' . $slug . '/' );

		$cache[ $slug ] = $url;
	}

	if ( ! empty( $query ) ) {
		$url = add_query_arg( $query, $url );
	}

	return $url;
}

/**
 * Membrul comunității cu acest nume, din repeaterul `members` al paginii
 * Comunitate. Fotografia unui alergător se ține într-un singur loc.
 *
 * @param string $name Numele, exact ca în cardul de pe Comunitate.
 * @return array|null Rândul membrului sau null.
 */
function academia_community_member( $name ) {
	static $members = null;

	if ( null === $members ) {
		$page    = get_page_by_path( 'comunitate' );
		$members = $page ? academia_rows( 'members', $page->ID ) : array();
	}

	foreach ( $members as $member ) {
		if ( isset( $member['name'] ) && $member['name'] === $name ) {
			return $member;
		}
	}

	return null;
}

/**
 * URL-ul unui asset de temă (fotografie de brand, SVG decorativ).
 *
 * Fotografiile de brand (160 de derivate) rămân assets de temă, nu intră în
 * biblioteca media: sunt fixe, iar `srcset`-ul lor e scris de mână în șabloane
 * ca să fie byte-identic cu staticul. Doar media de jurnal trece prin WordPress.
 *
 * @param string $path Calea relativă la assets/, ex. 'img/hero-home-1200.jpg'.
 * @return string
 */
function academia_asset( $path ) {
	return ACADEMIA_URI . '/assets/' . ltrim( $path, '/' );
}

/**
 * ID-ul unui atașament, dintr-un câmp SCF de tip imagine.
 *
 * Câmpul poate întoarce un ID, un array cu datele atașamentului sau un URL,
 * în funcție de `return_format`. Acceptăm toate trei, ca un șablon să nu
 * depindă de cum a fost configurat câmpul.
 *
 * @param mixed $value Valoarea câmpului.
 * @return int ID-ul, sau 0.
 */
function academia_attachment_id( $value ) {
	if ( empty( $value ) ) {
		return 0;
	}

	if ( is_array( $value ) ) {
		return (int) ( $value['ID'] ?? $value['id'] ?? 0 );
	}

	if ( is_numeric( $value ) ) {
		return (int) $value;
	}

	if ( is_string( $value ) ) {
		return (int) attachment_url_to_postid( $value );
	}

	return 0;
}

/**
 * Un `<picture>` cu WebP + fallback JPG și srcset la 800/1200/1600, exact în
 * forma din static.
 *
 * @param array $args {
 *     @type string $slug          Baza numelui, ex. 'hero-home'. Obligatoriu.
 *     @type string $alt           Textul alternativ în română. Obligatoriu.
 *     @type string $sizes         Atributul sizes. Implicit '100vw'.
 *     @type int    $width         Implicit 1600.
 *     @type int    $height        Implicit 900.
 *     @type string $class         Clasa pe <img>.
 *     @type bool   $lcp           true → fetchpriority=high, fără lazy.
 *     @type array  $widths        Lățimile din srcset. Implicit 800/1200/1600.
 *     @type int    $src_width     Lățimea folosită pentru `src`. Implicit 1200.
 *     @type mixed  $override      ID de atașament din SCF care înlocuiește asset-ul.
 * }
 * @return void
 */
function academia_picture( array $args ) {
	$args = wp_parse_args(
		$args,
		array(
			'slug'      => '',
			'alt'       => '',
			'sizes'     => '100vw',
			'width'     => 1600,
			'height'    => 900,
			'class'     => '',
			'lcp'       => false,
			'widths'    => array( 800, 1200, 1600 ),
			'src_width' => 1200,
			'override'  => null,
		)
	);

	// Dacă clientul a încărcat o fotografie proprie din admin, o folosim pe ea
	// prin pipeline-ul WordPress; altfel rămâne asset-ul de temă.
	if ( ! empty( $args['override'] ) ) {
		$id = academia_attachment_id( $args['override'] );

		if ( $id ) {
			$markup = wp_get_attachment_image(
				$id,
				'full',
				false,
				array(
					'class'          => $args['class'],
					'alt'            => $args['alt'],
					'sizes'          => $args['sizes'],
					'width'          => $args['width'],
					'height'         => $args['height'],
					'loading'        => $args['lcp'] ? 'eager' : 'lazy',
					'fetchpriority'  => $args['lcp'] ? 'high' : false,
				)
			);

			// Dacă atașamentul a fost între timp șters din bibliotecă, rezultatul
			// e gol. Nu ne oprim aici: lăsăm să cadă pe fotografia din design.
			// Altfel ștergerea unei imagini din Media face să dispară poza din
			// pagină, fără niciun semn în admin.
			if ( '' !== $markup ) {
				echo $markup; // phpcs:ignore WordPress.Security.EscapeOutput -- wp_get_attachment_image() escapează.

				return;
			}
		}
	}

	if ( '' === $args['slug'] ) {
		return;
	}

	$webp = array();
	$jpg  = array();

	foreach ( $args['widths'] as $w ) {
		$webp[] = academia_asset( "img/{$args['slug']}-{$w}.webp" ) . " {$w}w";
		$jpg[]  = academia_asset( "img/{$args['slug']}-{$w}.jpg" ) . " {$w}w";
	}

	$attrs = array(
		'src'    => academia_asset( "img/{$args['slug']}-{$args['src_width']}.jpg" ),
		'srcset' => implode( ', ', $jpg ),
		'sizes'  => $args['sizes'],
		'width'  => (string) $args['width'],
		'height' => (string) $args['height'],
		'alt'    => $args['alt'],
	);

	if ( '' !== $args['class'] ) {
		$attrs = array( 'class' => $args['class'] ) + $attrs;
	}

	if ( $args['lcp'] ) {
		$attrs['fetchpriority'] = 'high';
	} else {
		$attrs['loading'] = 'lazy';
	}

	$out = '';

	foreach ( $attrs as $key => $value ) {
		$out .= sprintf( ' %s="%s"', $key, esc_attr( $value ) );
	}

	printf(
		'<picture><source type="image/webp" srcset="%s" sizes="%s"><img%s></picture>',
		esc_attr( implode( ', ', $webp ) ),
		esc_attr( $args['sizes'] ),
		$out // phpcs:ignore WordPress.Security.EscapeOutput -- fiecare valoare e deja escapată mai sus.
	);
}

/**
 * Un `<img>` simplu pentru fotografiile fără derivate (decorative, polaroid).
 *
 * @param string $file   Numele fișierului din assets/img/.
 * @param string $alt    Textul alternativ; '' pentru decorativ.
 * @param array  $attrs  Atribute suplimentare (class, width, height, loading…).
 * @return void
 */
function academia_img( $file, $alt = '', array $attrs = array(), $override = null ) {
	// Dacă clientul a încărcat o fotografie proprie din admin, o folosim pe ea.
	// Păstrăm clasa și dimensiunile din markup-ul original, ca layoutul să nu
	// se miște: CSS-ul se bazează pe ele.
	$id = academia_attachment_id( $override );

	if ( $id ) {
		$src = wp_get_attachment_image_url( $id, 'full' );

		if ( $src ) {
			$attrs['src'] = $src;

			$custom_alt = trim( (string) get_post_meta( $id, '_wp_attachment_image_alt', true ) );

			if ( '' !== $custom_alt ) {
				$alt = $custom_alt;
			}
		}
	}

	$attrs = array_merge(
		array(
			'src'     => academia_asset( 'img/' . $file ),
			'alt'     => $alt,
			'loading' => 'lazy',
		),
		$attrs
	);

	$out = '';

	foreach ( $attrs as $key => $value ) {
		if ( false === $value || null === $value ) {
			continue;
		}

		$out .= true === $value
			? ' ' . $key
			: sprintf( ' %s="%s"', $key, esc_attr( $value ) );
	}

	echo '<img' . $out . '>'; // phpcs:ignore WordPress.Security.EscapeOutput -- valorile sunt escapate mai sus.
}

/**
 * O iconiță inline din setul staticului.
 *
 * Staticul scrie SVG-urile inline, nu prin <use>, pentru că `currentColor` și
 * dimensiunile vin din CSS. Le ținem într-un tabel ca să nu se abată niciun
 * șablon de la forma exactă.
 *
 * @param string $name  Numele iconiței (fără prefixul `i-`).
 * @param string $class Clasa pe <svg>. Implicit 'icon'.
 * @return void
 */
function academia_icon( $name, $class = 'icon' ) {
	$icons = array(
		'menu'          => array( '0 0 24 24', '<path d="M3 7h18M3 12h18M3 17h18"/>' ),
		'close'         => array( '0 0 24 24', '<path d="M6 6l12 12M18 6L6 18"/>' ),
		'chevron-down'  => array( '0 0 24 24', '<path d="m6 9 6 6 6-6"/>' ),
		'chevron-right' => array( '0 0 24 24', '<path d="m9 6 6 6-6 6"/>' ),
		'arrow-long'    => array( '0 0 28 10', '<path d="M1 5h25M22 1l4 4-4 4"/>' ),
		'instagram'     => array( '0 0 24 24', '<rect x="4" y="4" width="16" height="16" rx="4.5"/><circle cx="12" cy="12" r="3.5"/><path d="M16.8 7.2h.01"/>' ),
		'facebook'      => array( '0 0 24 24', '<path d="M14.5 8.5h2.2V5.6h-2.4c-2.2 0-3.6 1.4-3.6 3.6v1.6H8.5v2.9h2.2V21h3v-7.3h2.3l.4-2.9h-2.7V9.6c0-.7.3-1.1.8-1.1z"/>' ),
		'phone'         => array( '0 0 24 24', '<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"/>' ),
		'mail'          => array( '0 0 24 24', '<rect x="3.5" y="5.5" width="17" height="13" rx="2"/><path d="m4 7 8 6 8-6"/>' ),
	);

	if ( ! isset( $icons[ $name ] ) ) {
		return;
	}

	printf(
		'<svg class="%s" aria-hidden="true" data-icon="i-%s" viewBox="%s">%s</svg>',
		esc_attr( $class ),
		esc_attr( $name ),
		esc_attr( $icons[ $name ][0] ),
		$icons[ $name ][1] // phpcs:ignore WordPress.Security.EscapeOutput -- SVG static, din tabelul de mai sus.
	);
}

/**
 * Logo-ul: marca SVG plus numele. Identic în header și în footer, deci stă într-un
 * singur loc. Path-urile sunt lungi, așa că vin din assets/logo-mark.svg.
 *
 * @return void
 */
function academia_logo() {
	static $mark = null;

	if ( null === $mark ) {
		$file = ACADEMIA_DIR . '/assets/logo-mark.svg';
		$mark = file_exists( $file ) ? trim( (string) file_get_contents( $file ) ) : ''; // phpcs:ignore WordPress.WP.AlternativeFunctions -- fișier local de temă.
	}

	printf(
		'<a class="logo" href="%s" aria-label="%s">%s<span class="logo__name">Academia de alergare</span><span class="logo__sub">by Denisa Dragomir</span></a>',
		esc_url( home_url( '/' ) ),
		esc_attr__( 'Academia de alergare by Denisa Dragomir - pagina principală', 'academia' ),
		$mark // phpcs:ignore WordPress.Security.EscapeOutput -- SVG static de temă.
	);
}
