<?php
/**
 * Titluri, meta description, câmpurile SCF pentru ele și harta de redirecturi
 * de pe vechiul site.
 *
 * SEO minimal: titlu și meta description. Fără JSON-LD și fără Open Graph.
 *
 * @package academia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* -------------------------------------------------------------------------
 * 1. Câmpurile SCF meta_title / meta_description, pe paginile de design.
 * ---------------------------------------------------------------------- */

/**
 * Paginile cu titlu și descriere proprii, editabile în admin.
 *
 * @return string[] Slug-urile paginilor.
 */
function academia_seo_pages() {
	return array(
		'acasa',
		'planuri-de-antrenament',
		'alergare-pentru-incepatori',
		'trail-si-ultra',
		'alergare-pe-asfalt',
		'comunitate',
		'despre-denisa',
		'sponsori',
		'contact',
		'multumim',
	);
}

/**
 * Un grup SEO pe fiecare pagină de design, legat după slug ca să supraviețuiască
 * unui reimport.
 */
function academia_register_seo_fields() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	$ids = array();
	foreach ( academia_seo_pages() as $slug ) {
		$page = get_page_by_path( $slug );
		if ( $page ) {
			$ids[] = array(
				array(
					'param'    => 'page',
					'operator' => '==',
					'value'    => $page->ID,
				),
			);
		}
	}

	acf_add_local_field_group(
		array(
			'key'        => 'group_academia_seo',
			'title'      => __( 'SEO', 'academia' ),
			'location'   => $ids,
			'position'   => 'side',
			'menu_order' => 99,
			'fields'     => array(
				array(
					'key'          => 'field_academia_seo_title',
					'label'        => __( 'Titlul paginii (tab browser, Google)', 'academia' ),
					'name'         => 'meta_title',
					'type'         => 'text',
					'instructions' => __( 'Apare în tab-ul browserului și ca titlu în rezultatele Google.', 'academia' ),
				),
				array(
					'key'          => 'field_academia_seo_desc',
					'label'        => __( 'Descriere pentru Google', 'academia' ),
					'name'         => 'meta_description',
					'type'         => 'textarea',
					'rows'         => 3,
					'instructions' => __( 'Rândul de sub titlu în rezultatele Google. Ideal 120–160 de caractere. Gol = extrasul paginii.', 'academia' ),
				),
			),
		)
	);
}
add_action( 'acf/init', 'academia_register_seo_fields' );

/* -------------------------------------------------------------------------
 * 2. Titlul <title>. Paginile de design și 404 au titlul întreg din câmp;
 *    restul primesc „{Titlu} - {sufix din Date generale}”.
 * ---------------------------------------------------------------------- */

/**
 * @param string $title Titlul calculat deja de alți filtre (de obicei gol).
 * @return string
 */
function academia_pre_get_document_title( $title ) {
	if ( is_404() ) {
		return (string) academia_global_field( '404_meta_title' );
	}

	if ( is_singular( 'page' ) && in_array( get_post_field( 'post_name', get_queried_object_id() ), academia_seo_pages(), true ) ) {
		return (string) academia_field( 'meta_title' );
	}

	return $title;
}
add_filter( 'pre_get_document_title', 'academia_pre_get_document_title' );

// Titlurile SEO folosesc cratima simplă; wptexturize ar face din ea „–”.
remove_filter( 'document_title', 'wptexturize' );

add_filter(
	'document_title_separator',
	static function () {
		return '-';
	}
);
add_filter(
	'document_title_parts',
	static function ( $parts ) {
		if ( isset( $parts['site'] ) ) {
			$parts['site'] = academia_global_field( 'seo_title_suffix' );
		}
		return $parts;
	}
);

/* -------------------------------------------------------------------------
 * 3. Meta description: câmpul paginii, altfel extrasul; 404 din Date generale.
 * ---------------------------------------------------------------------- */

function academia_meta_description() {
	$description = '';

	if ( is_404() ) {
		$description = (string) academia_global_field( '404_meta_description' );
	} elseif ( is_singular() ) {
		$description = is_page() ? (string) academia_field( 'meta_description' ) : '';

		if ( '' === $description ) {
			$description = get_the_excerpt();
		}
	} elseif ( is_home() ) {
		$description = get_bloginfo( 'description' );
	}

	if ( '' === $description ) {
		return;
	}

	printf(
		'<meta name="description" content="%s">' . "\n",
		esc_attr( wp_strip_all_tags( $description ) )
	);
}
add_action( 'wp_head', 'academia_meta_description', 3 );

/**
 * Pagina de mulțumire nu se indexează și nu intră în sitemap.
 *
 * @param array $robots Directivele robots.
 * @return array
 */
function academia_noindex_utility_pages( $robots ) {
	if ( is_page( 'multumim' ) ) {
		$robots['noindex'] = true;
		$robots['follow']  = true;
	}

	return $robots;
}
add_filter( 'wp_robots', 'academia_noindex_utility_pages' );

add_filter(
	'wp_sitemaps_posts_query_args',
	static function ( $args, $post_type ) {
		if ( 'page' === $post_type ) {
			$page = get_page_by_path( 'multumim' );
			if ( $page ) {
				$args['post__not_in'] = array_merge( $args['post__not_in'] ?? array(), array( $page->ID ) );
			}
		}
		return $args;
	},
	10,
	2
);

/* -------------------------------------------------------------------------
 * 4. Harta de 301 a URL-urilor vechi.
 *
 * Inventar făcut pe vechiul site (.scripts/wpo, read-only):
 * - `post list --post_type=page`: 14 pagini. `blog`, `contact`,
 *   `planuri-de-antrenament`, `politica-de-confidentialitate` și `sponsori`
 *   au EXACT același slug pe noul site - nu se redirectează (cerința §3 din brief).
 *   `home` era pagina-frunte veche; vechiul WP o redirecta deja singur spre
 *   „/" (301, cod propriu de front-page) - o păstrăm aici pentru că pe noul
 *   site nu există nicio pagină cu slug „home" care să mai facă asta.
 * - `post list --post_type=post`: 14 articole publicate, cu slug IDENTIC pe
 *   noul site (verificat cu .scripts/wpn) - exact cum spune §0 din brief, nu
 *   se redirectează NICIUNUL. Singura excepție e sufixul
 *   „__trashed" rămas pe un slug din WP (post ID 22589): pe noul site
 *   postarea are slug-ul curat, deci acel URL vechi chiar trebuie redirectat.
 * - `post list --post_type=ohio_portfolio`: 6 concursuri, bază de rewrite
 *   „/concurs/" (verificat cu wp eval). Nu există echivalent 1:1 pe noul
 *   site - sunt pagini despre competiții la care a participat Denisa, deci
 *   conținutul lor e azi absorbit în palmaresul de pe despre-denisa (§10 din
 *   tabelul „Realizări" de pe Wikipedia). Alegem 301 spre
 *   despre-denisa, nu 410: e același raționament ca la /rezultate/,
 *   /aparitii-media/ - un 410 ar arunca o
 *   valoare SEO reală pentru niște URL-uri despre rezultatele ei sportive.
 * - Categoriile de articole (`term list category`) au ACELAȘI slug pe
 *   ambele site-uri (verificat: /category/running/ răspunde 200 pe
 *   amândouă) - nu se redirectează, sunt identice ca la articole.
 * - Etichetele (`term list post_tag`) existau pe vechiul site cu conținut
 *   real (8 din 12 au articole), dar pe noul site taxonomia de etichete nu
 *   mai există (/tag/running/ dă 404) - le trimitem spre /blog/, singura
 *   destinație rezonabilă fără echivalent 1:1. Cele 4 etichete fără niciun
 *   articol (creative, portfolio, theme, wordpress) nu au conținut de
 *   recuperat și nu le includem.
 * - Arhivele de autor dau deja 404 pe vechiul site; nimic de redirectat.
 * ---------------------------------------------------------------------- */

/**
 * Cheia e calea veche (fără slash la început/sfârșit); valoarea e slug-ul
 * noii pagini (opțional cu #ancoră), sau '' pentru rădăcină.
 *
 * @return array<string, string>
 */
function academia_legacy_redirect_map() {
	return array(
		// --- Pagini vechi redenumite 1:1 ------------------------------------
		'despre-mine'  => 'despre-denisa',
		'testimoniale' => 'comunitate',
		'home'         => '',

		// Politica de cookie-uri stă în politica de confidențialitate.
		'politica-de-cookie-uri' => 'politica-de-confidentialitate#cookie-uri',

		// --- Paginile de plan nu mai există. Adresa de la rădăcină și cea
		// ierarhică ajung amândouă la listă, într-o singură săritură.
		'plan-beginners'                      => 'planuri-de-antrenament',
		'plan-basic'                          => 'planuri-de-antrenament',
		'plan-advanced'                       => 'planuri-de-antrenament',
		'plan-pro'                            => 'planuri-de-antrenament',
		'planuri-de-antrenament/plan-basic'    => 'planuri-de-antrenament',
		'planuri-de-antrenament/plan-advanced' => 'planuri-de-antrenament',
		'planuri-de-antrenament/plan-pro'      => 'planuri-de-antrenament',

		// --- Conținut absorbit în palmaresul de pe despre-denisa -----------
		'rezultate'      => 'despre-denisa',
		'aparitii-media' => 'despre-denisa',

		// --- Taxonomii portofoliu Ohio (fără echivalent pe noul site) -------
		'portfolio-category/alergare-montana' => 'despre-denisa',
		'portfolio-category/skyrunning'       => 'despre-denisa',
		'portfolio-category/skyrace'          => 'despre-denisa',

		// --- 6 concursuri (CPT ohio_portfolio, bază „/concurs/") ------------
		'concurs/cupa-mondiala-skyrunning'             => 'despre-denisa',
		'concurs/zacup-skyrace'                         => 'despre-denisa',
		'concurs/campionatul-mondial-de-ultramarathon'  => 'despre-denisa',
		'concurs/campionatul-european-skyrunning'       => 'despre-denisa',
		'concurs/limone-extreme-skyrunning'              => 'despre-denisa',
		'concurs/giir-di-mont'                           => 'despre-denisa',

		// --- Articol cu sufix de coș de gunoi, curățat la portare -----------
		'cum-imi-pot-imbunatati-coborarile__trashed' => 'cum-imi-pot-imbunatati-coborarile',

		// Formatul quote, pus pe toate articolele la import. Arhiva e jurnalul.
		'type/quote' => 'blog',

		// --- Etichete (taxonomia tag), absente pe noul site -----------------
		'tag/all-about-running'     => 'blog',
		'tag/blog'                  => 'blog',
		'tag/despre-mine'           => 'blog',
		'tag/improve-your-recovery' => 'blog',
		'tag/personal'              => 'blog',
		'tag/recovery'              => 'blog',
		'tag/running'               => 'blog',
		'tag/running-world'         => 'blog',
	);
}

/**
 * Redirecturile 301, verificate explicit - nu un plugin, nu o regulă opacă.
 */
function academia_legacy_redirects() {
	if ( is_admin() ) {
		return;
	}

	$path = isset( $_SERVER['REQUEST_URI'] ) ? wp_parse_url( $_SERVER['REQUEST_URI'], PHP_URL_PATH ) : '';
	$path = trim( (string) $path, '/' );

	if ( '' === $path ) {
		return;
	}

	$map = academia_legacy_redirect_map();

	if ( ! array_key_exists( $path, $map ) ) {
		return;
	}

	list( $target, $fragment ) = array_pad( explode( '#', $map[ $path ], 2 ), 2, '' );

	$url = ( '' === $target ) ? home_url( '/' ) : academia_page_url( $target );
	if ( '' !== $fragment ) {
		$url .= '#' . $fragment;
	}

	wp_safe_redirect( $url, 301 );
	exit;
}
add_action( 'template_redirect', 'academia_legacy_redirects', 1 );

/**
 * Paginile utilitare nu intră în llms.txt. Filtrul pluginului poate doar
 * închide o pagină, nu o redeschide.
 *
 * @param bool $readable Pagina e publică pentru un vizitator anonim.
 * @param int  $post_id  ID-ul paginii sau al articolului.
 * @return bool
 */
function academia_llms_txt_is_public( $readable, $post_id ) {
	$slug = (string) get_post_field( 'post_name', (int) $post_id );

	if ( in_array( $slug, array( 'styleguide', 'multumim' ), true ) ) {
		return false;
	}

	return $readable;
}
add_filter( 'llms_post_is_publicly_readable', 'academia_llms_txt_is_public', 10, 2 );
