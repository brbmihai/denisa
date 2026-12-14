<?php
/**
 * Titluri, meta description, câmpurile SCF pentru ele și harta de redirecturi
 * de pe vechiul site.
 *
 * PROPRIETAR: agentul „forms-seo" (Val 2).
 *
 * PAGE-CONTRACT.md §7 / WP-CONTRACT.md: SEO minimal pentru acest pas - titlu
 * și meta description, nimic altceva. Fără JSON-LD, fără sitemap, fără
 * Open Graph; nu le adăugăm aici.
 *
 * @package academia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* -------------------------------------------------------------------------
 * 1. Textul static, pagină cu pagină - unica sursă de adevăr pentru fallback
 *    și pentru default_value-urile câmpurilor SCF. Copiat exact din
 *    <head>-ul fiecărui fișier din site-nou/htdocs/.
 * ---------------------------------------------------------------------- */

/**
 * Titlul și meta description exacte din static, cheie = slug-ul paginii.
 *
 * @return array<string, array{title: string, description: string}>
 */
function academia_seo_page_defaults() {
	return array(
		'acasa'                      => array(
			'title'       => 'Academia de alergare cu Denisa Dragomir',
			'description' => 'Plan de alergare ajustat pentru tine, urmărire săptămânală și o comunitate care te susține. Prima discuție este gratuită.',
		),
		'planuri-de-antrenament'     => array(
			'title'       => 'Planuri de antrenament - Academia de alergare',
			'description' => 'Planuri de antrenament personalizate: Basic, Advanced și Pro. Plan săptămânal adaptat ție, urmărire în TrainingPeaks și sprijin constant.',
		),
		'alergare-pentru-incepatori' => array(
			'title'       => 'Alergare pentru începători - Academia de alergare',
			'description' => 'Începi să alergi de la zero, cu un plan pe nivelul tău și cu cineva care îți răspunde la întrebări. Prima discuție e gratuită.',
		),
		'trail-si-ultra'             => array(
			'title'       => 'Trail și ultra - Academia de alergare',
			'description' => 'Pregătire pentru trail, ultra și competiții montane: urcări, coborâri, teren tehnic și strategie de cursă.',
		),
		'alergare-pe-asfalt'         => array(
			'title'       => 'Alergare pe asfalt - Academia de alergare',
			'description' => 'Pregătire pentru 5 km, 10 km, semimaraton și maraton, cu antrenamente adaptate nivelului tău, timpului disponibil și cursei tale.',
		),
		'comunitate'                 => array(
			'title'       => 'Comunitatea Academiei de alergare',
			'description' => 'Alergătorii care se antrenează cu Denisa Dragomir, în cuvintele lor. Povești reale despre progres, răbdare și încredere.',
		),
		'despre-denisa'              => array(
			'title'       => 'Despre Denisa Dragomir - Academia de alergare',
			'description' => 'Antrenoarea Academiei de alergare: cine este Denisa și cum lucrează cu alergătorii, de la primii pași până la maraton, trail sau ultra.',
		),
		'sponsori'                   => array(
			'title'       => 'Sponsori - Denisa Dragomir',
			'description' => 'Denisa Dragomir aleargă pe munte ca sportivă Red Bull.',
		),
		'contact'                    => array(
			'title'       => 'Programează o discuție - Academia de alergare',
			'description' => 'Programează o discuție gratuită cu Denisa Dragomir. Vorbim despre obiectivul tău și despre planul care ți se potrivește.',
		),
		'multumim'                   => array(
			'title'       => 'Mulțumim - Academia de alergare',
			'description' => 'Mesajul tău a fost trimis.',
		),
	);
}

/** Titlul și descrierea paginii 404, din site-nou/htdocs/404.html. */
function academia_seo_404_defaults() {
	return array(
		'title'       => 'Pagina nu a fost găsită - Academia de alergare',
		'description' => 'Pagina căutată nu există sau a fost mutată. Continuă spre pagina principală sau spre o discuție.',
	);
}

/* -------------------------------------------------------------------------
 * 2. Câmpurile SCF: meta_title / meta_description, editabile, cu
 *    default_value = textul static de mai sus. Un grup mic per pagină, ca
 *    fiecare să aibă propriul default_value (ACF nu permite default_value
 *    diferit per pagină într-un singur grup cu locații multiple).
 * ---------------------------------------------------------------------- */

/**
 * Înregistrează câte un grup de câmpuri SEO pentru fiecare dintre cele 9
 * pagini statice. Rezolvăm ID-ul după slug, ca să funcționeze și după un
 * reimport (WP-CONTRACT.md §4).
 */
function academia_register_seo_fields() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	foreach ( academia_seo_page_defaults() as $slug => $defaults ) {
		$page = academia_get_page( $slug );
		$id   = $page ? $page->ID : 0;

		acf_add_local_field_group(
			array(
				'key'        => 'group_academia_seo_' . $slug,
				'title'      => sprintf( __( 'SEO - %s', 'academia' ), $defaults['title'] ),
				'location'   => array(
					array(
						array(
							'param'    => 'page',
							'operator' => '==',
							'value'    => $id,
						),
					),
				),
				'position'   => 'side',
				'menu_order' => 99,
				'fields'     => array(
					array(
						'key'           => 'field_academia_seo_title_' . $slug,
						'label'         => __( 'Titlul paginii (tab browser, Google)', 'academia' ),
						'name'          => 'meta_title',
						'type'          => 'text',
						'instructions'  => __( 'Apare în tab-ul browserului și ca titlu în rezultatele Google. Dacă îl lași gol, rămâne textul de mai jos.', 'academia' ),
						
					),
					array(
						'key'           => 'field_academia_seo_desc_' . $slug,
						'label'         => __( 'Descriere pentru Google', 'academia' ),
						'name'          => 'meta_description',
						'type'          => 'textarea',
						'rows'          => 3,
						'instructions'  => __( 'Rândul de sub titlu în rezultatele Google. Ideal 120–160 de caractere. Dacă îl lași gol, rămâne textul de mai jos.', 'academia' ),
						
					),
				),
			)
		);
	}
}
add_action( 'acf/init', 'academia_register_seo_fields' );

/* -------------------------------------------------------------------------
 * 3. Titlul <title>, prin pre_get_document_title - ocolește asamblarea
 *    implicită (nu vrem „Titlu - Nume site", staticul nu are sufixul ăsta).
 *    add_theme_support('title-tag') e deja activ (functions.php).
 * ---------------------------------------------------------------------- */

/**
 * @param string $title Titlul calculat deja de alți filtre (de obicei gol).
 * @return string
 */
function academia_pre_get_document_title( $title ) {
	if ( is_404() ) {
		return academia_seo_404_defaults()['title'];
	}

	if ( is_singular( 'page' ) ) {
		$slug     = get_post_field( 'post_name', get_queried_object_id() );
		$defaults = academia_seo_page_defaults();

		if ( isset( $defaults[ $slug ] ) ) {
			return (string) academia_field('meta_title');
		}
	}

	return $title;
}
add_filter( 'pre_get_document_title', 'academia_pre_get_document_title' );

/**
 * Titlurile asamblate de WordPress (pagini legale, Jurnal, articole):
 * „{Titlu} - Academia de alergare”, ca la paginile cu titlu din SCF.
 */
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
			$parts['site'] = 'Academia de alergare';
		}
		return $parts;
	}
);

/* -------------------------------------------------------------------------
 * 4. Meta description.
 * ---------------------------------------------------------------------- */

/**
 * Meta description per pagină, din câmpul SCF `meta_description`, cu fallback
 * la textul exact din static. Pentru cele 14 articole de blog, cădem pe
 * extras (PAGE-CONTRACT.md §7 / instrucțiunile acestui val).
 */
function academia_meta_description() {
	$description = '';

	if ( is_404() ) {
		$description = academia_seo_404_defaults()['description'];
	} elseif ( is_singular( 'page' ) ) {
		$description = (string) academia_field( 'meta_description' );

		if ( '' === $description ) {
			$description = get_the_excerpt();
		}
	} elseif ( is_singular() ) {
		// Cele 14 articole de blog: nu au un text static de carat - extrasul.
		$description = (string) academia_field('meta_description');

		if ( '' === $description ) {
			$description = get_the_excerpt();
		}
	} elseif ( is_home() || is_front_page() ) {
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

/* -------------------------------------------------------------------------
 * 5. Harta de 301 a URL-urilor vechi.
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
 *   PAGE-CONTRACT.md, tabelul „Realizări" de pe Wikipedia). Alegem 301 spre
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
 * noii pagini, sau '' pentru rădăcină.
 *
 * @return array<string, string>
 */
function academia_legacy_redirect_map() {
	return array(
		// --- Pagini vechi redenumite 1:1 ------------------------------------
		'despre-mine'  => 'despre-denisa',
		'testimoniale' => 'comunitate',
		'home'         => '',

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

	$target = $map[ $path ];
	$url    = ( '' === $target ) ? home_url( '/' ) : academia_page_url( $target );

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
