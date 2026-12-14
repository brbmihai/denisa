<?php
/**
 * Straturile de CSS și JS.
 *
 * Două reguli care nu se negociază:
 *  1. `reveal.js` se încarcă BLOCANT în <head> (nu defer, nu footer), ca
 *     `html.reveal-on` să existe înainte de prima pictură; altfel secțiunile
 *     apar o clipă vizibile și abia apoi se ascund.
 *  2. Ordinea stylesheet-urilor e tokens → base → reveal → componente → pagină.
 *     E o cascadă reală, nu o convenție.
 *
 * @package academia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Astra nu trebuie să își încarce niciun asset de front-end: designul e integral
 * al nostru, iar CSS-ul ei ar rescrie tokenii. Golim lista de assets la sursă…
 */
add_filter( 'astra_theme_assets', '__return_empty_array' );
add_filter( 'astra_dynamic_theme_css', '__return_empty_string' );
add_filter( 'astra_enable_default_fonts', '__return_false' );

/**
 * …și facem o trecere de curățenie la final, pentru handle-urile pe care Astra
 * sau un modul al ei le-ar putea adăuga pe alt drum.
 */
function academia_dequeue_astra_assets() {
	foreach ( array( wp_styles(), wp_scripts() ) as $registry ) {
		foreach ( $registry->queue as $handle ) {
			if ( 0 === strpos( $handle, 'astra' ) ) {
				$registry->dequeue( $handle );
			}
		}
	}
}
add_action( 'wp_enqueue_scripts', 'academia_dequeue_astra_assets', 999 );

/**
 * Pe cele 9 pagini de design nu există conținut de blocuri, deci CSS-ul de
 * blocuri și `global-styles` nu au ce stiliza - și adaugă reguli care mișcă
 * spațierea. Pe jurnal le păstrăm, dar înaintea lui content.css.
 */
function academia_dequeue_block_styles() {
	if ( is_singular( 'post' ) || is_home() || is_archive() || is_search() ) {
		return;
	}

	wp_dequeue_style( 'wp-block-library' );
	wp_dequeue_style( 'wp-block-library-theme' );
	wp_dequeue_style( 'classic-theme-styles' );
	wp_dequeue_style( 'global-styles' );

	// `global-styles` se re-pune singur: WordPress îl agață și pe `wp_footer`,
	// iar presetările din theme.json-ul Astra ajung în <head> chiar după un
	// dequeue. Scoatem direct acțiunea care îl generează.
	remove_action( 'wp_enqueue_scripts', 'wp_enqueue_global_styles' );
	remove_action( 'wp_footer', 'wp_enqueue_global_styles', 1 );
	remove_action( 'wp_body_open', 'wp_global_styles_render_svg_filters' );
	remove_action( 'in_admin_header', 'wp_global_styles_render_svg_filters' );
}
add_action( 'wp_enqueue_scripts', 'academia_dequeue_block_styles', 100 );

/**
 * Preconnect către Google Fonts.
 *
 * @param array  $urls          URL-urile pentru tipul cerut.
 * @param string $relation_type Tipul de resource hint.
 * @return array
 */
function academia_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' === $relation_type ) {
		$urls[] = array( 'href' => 'https://fonts.googleapis.com' );
		$urls[] = array(
			'href'        => 'https://fonts.gstatic.com',
			'crossorigin' => 'anonymous',
		);
	}

	return $urls;
}
add_filter( 'wp_resource_hints', 'academia_resource_hints', 10, 2 );

/**
 * Favicon: SVG pentru browserele moderne, ICO ca rezervă, apple-touch-icon pentru iOS
 * și manifest cu iconițe 192/512 pentru Android. PNG-urile sunt generate din
 * `assets/logo.svg` pe fundal `--stone`.
 */
function academia_favicon() {
	$icons = ACADEMIA_URI . '/assets/icons';
	printf( '<link rel="icon" href="%s" sizes="48x48">' . "\n", esc_url( $icons . '/favicon.ico' ) );
	printf( '<link rel="icon" href="%s" type="image/svg+xml">' . "\n", esc_url( ACADEMIA_URI . '/assets/logo.svg' ) );
	printf( '<link rel="apple-touch-icon" href="%s">' . "\n", esc_url( $icons . '/apple-touch-icon.png' ) );
	printf( '<link rel="manifest" href="%s">' . "\n", esc_url( $icons . '/site.webmanifest' ) );
	echo '<meta name="theme-color" content="#171714">' . "\n";
}
add_action( 'wp_head', 'academia_favicon', 2 );

/**
 * `/favicon.ico` de la rădăcină: fără Site Icon setat, WordPress redirecționează la
 * logo-ul WordPress. Trimitem la ICO-ul temei.
 */
function academia_favicon_ico() {
	wp_safe_redirect( ACADEMIA_URI . '/assets/icons/favicon.ico', 301 );
	exit;
}
add_action( 'do_faviconico', 'academia_favicon_ico' );

/**
 * Versiunea unui asset = data ultimei modificări, ca browserul să ia fișierul
 * nou după fiecare urcare, fără un număr de versiune bătut de mână.
 *
 * @param string $path Calea relativă la assets/.
 * @return string|null
 */
function academia_asset_version( $path ) {
	$file = ACADEMIA_DIR . '/assets/' . $path;

	return file_exists( $file ) ? (string) filemtime( $file ) : null;
}

/**
 * Încărcarea pe straturi, după profilul paginii curente.
 */
function academia_enqueue_assets() {
	$profile = academia_current_profile();
	$css     = ACADEMIA_URI . '/assets/css/';
	$js      = ACADEMIA_URI . '/assets/js/';

	// --- Fonturi. ---
	wp_enqueue_style(
		'academia-fonts',
		'https://fonts.googleapis.com/css2?family=Caveat:wght@400..700&family=Inter:wght@300;400;500;600&family=Vollkorn:ital,wght@0,400..700;1,400..700&display=swap',
		array(),
		null // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion -- Google Fonts își versionează singur.
	);

	// --- Cascada: tokens → base → reveal → componente → pagină. ---
	wp_enqueue_style( 'academia-tokens', $css . 'tokens.css', array( 'academia-fonts' ), academia_asset_version( 'css/tokens.css' ) );
	wp_enqueue_style( 'academia-base', $css . 'base.css', array( 'academia-tokens' ), academia_asset_version( 'css/base.css' ) );
	wp_enqueue_style( 'academia-reveal', $css . 'components/reveal.css', array( 'academia-base' ), academia_asset_version( 'css/components/reveal.css' ) );

	$previous = 'academia-reveal';

	foreach ( (array) $profile['components'] as $component ) {
		$handle = 'academia-' . $component;
		wp_enqueue_style( $handle, $css . 'components/' . $component . '.css', array( $previous ), academia_asset_version( 'css/components/' . $component . '.css' ) );
		$previous = $handle;
	}

	if ( ! empty( $profile['page_css'] ) ) {
		$path = 'css/pages/' . $profile['page_css'] . '.css';
		$ver  = academia_asset_version( $path );

		if ( $ver ) {
			wp_enqueue_style( 'academia-page-' . $profile['page_css'], ACADEMIA_URI . '/assets/' . $path, array( $previous ), $ver );
		}
	}

	// --- reveal.js: blocant, în <head>. Vezi nota din capul fișierului. ---
	wp_enqueue_script( 'academia-reveal-js', $js . 'reveal.js', array(), academia_asset_version( 'js/reveal.js' ), false );

	// --- Restul scripturilor: defer, în <head>, în ordinea din profil. ---
	foreach ( (array) $profile['js'] as $script ) {
		$ver = academia_asset_version( 'js/' . $script . '.js' );

		if ( ! $ver ) {
			continue;
		}

		wp_enqueue_script(
			'academia-' . $script . '-js',
			$js . $script . '.js',
			array(),
			$ver,
			array(
				'in_footer' => false,
				'strategy'  => 'defer',
			)
		);
	}

	if ( wp_script_is( 'academia-contact-js', 'enqueued' ) ) {
		wp_localize_script(
			'academia-contact-js',
			'academiaContact',
			array(
				'sending'          => __( 'Se trimite…', 'academia' ),
				'sendError'        => academia_discussion_message( 'trimitere' ),
				'checking'         => __( 'Verificarea anti-spam este în curs.', 'academia' ),
				'checkSlow'        => __( 'Verificarea anti-spam durează mai mult decât de obicei.', 'academia' ),
				'completeCheck'    => __( 'Finalizează verificarea anti-spam, apoi trimite cererea.', 'academia' ),
				'checkError'       => academia_discussion_message( 'turnstile' ),
			)
		);
	}

	/* Bannerul Pressidium e pe fiecare pagină. Variabilele lui (--cc-*) sunt
	   rescrise aici, după CSS-ul paginii, ca să ia tokenii din tokens.css. */
	wp_enqueue_style( 'academia-cookie', $css . 'components/cookie.css', array( 'academia-base' ), academia_asset_version( 'css/components/cookie.css' ) );
}
add_action( 'wp_enqueue_scripts', 'academia_enqueue_assets', 5 );

/**
 * Stilurile din editorul de blocuri, ca previzualizarea unui articol să arate
 * ca pagina reală.
 */
function academia_editor_styles() {
	add_editor_style(
		array(
			'assets/css/tokens.css',
			'assets/css/base.css',
			'assets/css/components/content.css',
		)
	);
}
add_action( 'after_setup_theme', 'academia_editor_styles', 20 );
