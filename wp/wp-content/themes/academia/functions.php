<?php
/**
 * Academia de alergare - tema copil peste Astra.
 *
 * Astra rămâne doar părinte actualizabil: tot CSS-ul și JS-ul ei de front-end
 * este dezactivat în inc/enqueue.php, iar header.php/footer.php sunt proprii.
 * Sistemul de design vine verbatim din site-nou/htdocs prin assets/.
 *
 * @package academia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'ACADEMIA_VERSION', '1.0.17' );
define( 'ACADEMIA_DIR', get_stylesheet_directory() );
define( 'ACADEMIA_URI', get_stylesheet_directory_uri() );

require_once ACADEMIA_DIR . '/inc/helpers.php';
require_once ACADEMIA_DIR . '/inc/plans.php';
require_once ACADEMIA_DIR . '/inc/profiles.php';
require_once ACADEMIA_DIR . '/inc/enqueue.php';
require_once ACADEMIA_DIR . '/inc/nav-walker.php';
require_once ACADEMIA_DIR . '/inc/fields.php';
require_once ACADEMIA_DIR . '/inc/seed.php';
require_once ACADEMIA_DIR . '/inc/form-handler.php';
require_once ACADEMIA_DIR . '/inc/seo.php';
require_once ACADEMIA_DIR . '/inc/gtm-consent.php';
require_once ACADEMIA_DIR . '/inc/jurnal-a11y.php';

/**
 * Suportul de temă. Astra declară deja majoritatea; repetăm doar ce ne trebuie
 * explicit, plus meniurile noastre.
 */
function academia_setup() {
	load_child_theme_textdomain( 'academia', ACADEMIA_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	// Cardul de jurnal e 16/10. Trei decupaje: rândul îngust din articol, grila de 3, telefonul la 2×.
	add_image_size( 'academia-card-sm', 288, 180, true );
	add_image_size( 'academia-card', 368, 230, true );
	add_image_size( 'academia-card-lg', 628, 393, true );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );

	// Astra (priority 2) declară quote. La import, toate articolele au primit
	// formatul ăsta și WordPress le adună la /type/quote/.
	$formats = get_theme_support( 'post-formats' );
	if ( is_array( $formats ) && isset( $formats[0] ) && is_array( $formats[0] ) ) {
		$formats = array_values( array_diff( $formats[0], array( 'quote' ) ) );
		remove_theme_support( 'post-formats' );
		if ( $formats ) {
			add_theme_support( 'post-formats', $formats );
		}
	}

	register_nav_menus(
		array(
			'primary' => __( 'Meniu principal', 'academia' ),
			'footer'  => __( 'Meniu subsol', 'academia' ),
		)
	);
}
add_action( 'after_setup_theme', 'academia_setup' );

/**
 * Clasele de pe <body>. Staticul folosește o singură clasă per pagină
 * (page-home, page-planuri, …) și CSS-ul se agață de ea; o adăugăm pe lângă
 * clasele WordPress, care nu deranjează.
 */
function academia_body_class( $classes ) {
	$profile = academia_current_profile();

	if ( ! empty( $profile['body_class'] ) ) {
		$classes[] = $profile['body_class'];
	}

	return $classes;
}
add_filter( 'body_class', 'academia_body_class' );

/**
 * Astra adaugă clase și wrappere proprii; nu ne deranjează pe <body>, dar
 * `reveal.js` cere ca secțiunile să fie copii direcți ai <main>, deci
 * header.php/footer.php nu folosesc deloc structura Astra.
 */
function academia_remove_astra_markup() {
	// Astra își montează headerul și subsolul pe acțiunile proprii; cum
	// header.php/footer.php nu le apelează, nu se randează nimic de acolo.
	remove_action( 'wp_head', 'astra_schema_body' );

	// Dar două module Astra se agață direct de hook-urile WordPress și ajung
	// în pagină: butonul „Scroll to Top" (markup vizibil, nu există în design)
	// și scriptul inline care comută `ast-header-break-point` pe <body>
	// (servește headerul Astra, pe care nu îl folosim).
	//
	// Le scoatem după clasa callback-ului, nu după numele metodei: Astra își
	// schimbă structura internă între versiuni, iar un `remove_action` scris
	// pe un singleton inexistent aruncă fatal error. Așa supraviețuiește
	// actualizărilor temei părinte.
	academia_remove_astra_callbacks( 'wp_footer' );
	academia_remove_astra_callbacks( 'wp_body_open' );
}
add_action( 'wp_head', 'academia_remove_astra_markup', 0 );

/**
 * Scoate de pe un hook toate callback-urile care aparțin unei clase Astra.
 *
 * @param string $hook Numele hook-ului.
 * @return void
 */
function academia_remove_astra_callbacks( $hook ) {
	global $wp_filter;

	if ( ! isset( $wp_filter[ $hook ] ) ) {
		return;
	}

	foreach ( $wp_filter[ $hook ]->callbacks as $priority => $callbacks ) {
		foreach ( $callbacks as $id => $callback ) {
			$fn    = $callback['function'];
			$owner = '';

			if ( is_array( $fn ) ) {
				$owner = is_object( $fn[0] ) ? get_class( $fn[0] ) : (string) $fn[0];
			} elseif ( is_string( $fn ) ) {
				$owner = $fn;
			}

			if ( 0 === stripos( $owner, 'astra' ) ) {
				unset( $wp_filter[ $hook ]->callbacks[ $priority ][ $id ] );
			}
		}
	}
}

/** Dezactivăm modulul Astra de scroll-to-top și din setări, ca plasă de siguranță. */
add_filter( 'astra_get_option_scroll-to-top-enable', '__return_false' );

/**
 * Scoatem clasele Astra de pe <body>: CSS-ul ei e oprit, deci nu stilizează
 * nimic, iar prezența lor doar adaugă zgomot în diff-ul de paritate.
 * Păstrăm clasele WordPress - pluginurile se pot baza pe ele.
 */
function academia_strip_astra_body_classes( $classes ) {
	return array_values(
		array_filter(
			$classes,
			static function ( $class ) {
				return 0 !== strpos( $class, 'ast-' ) && 0 !== strpos( $class, 'astra-' );
			}
		)
	);
}
add_filter( 'body_class', 'academia_strip_astra_body_classes', 99 );

/**
 * Dezactivăm emoji, embed-urile oEmbed și generatorul - staticul nu le are,
 * iar <head>-ul trebuie să rămână cât mai apropiat de el.
 */
function academia_trim_head() {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );
	remove_action( 'wp_head', 'wp_oembed_add_host_js' );
	remove_action( 'wp_head', 'wp_generator' );
	remove_action( 'wp_head', 'rsd_link' );
	remove_action( 'wp_head', 'wlwmanifest_link' );
	remove_action( 'wp_head', 'feed_links_extra', 3 );
}
add_action( 'init', 'academia_trim_head' );

/**
 * WordPress transformă `:)` în emoji prin `convert_smilies`. Pe acest site e o
 * corupere de conținut, nu o îmbunătățire: cele 7 mărturii ale membrilor sunt
 * citate VERBATIM (PAGE-CONTRACT.md §5) - consimțământul acoperă ce au scris
 * oamenii, nu o versiune „înfrumusețată" de platformă.
 */
remove_filter( 'the_content', 'convert_smilies', 20 );
remove_filter( 'the_excerpt', 'convert_smilies', 20 );
remove_filter( 'comment_text', 'convert_smilies', 20 );
add_filter( 'option_use_smilies', '__return_zero' );

/** Comentariile sunt închise pe tot site-ul de prezentare. */
add_filter( 'comments_open', '__return_false', 20 );
add_filter( 'pings_open', '__return_false', 20 );

/** Lățimea de conținut cerută de WordPress pentru media. */
if ( ! isset( $content_width ) ) {
	$content_width = 720;
}
