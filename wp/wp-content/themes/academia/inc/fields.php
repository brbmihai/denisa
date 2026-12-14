<?php
/**
 * Stratul Secure Custom Fields.
 *
 * Toate grupurile de câmpuri sunt înregistrate din PHP, prin
 * acf_add_local_field_group(). Consecința e intenționată: structura e versionată
 * în git și NU poate fi modificată din admin. Clientul schimbă conținut, nu
 * layout - exact cerința „componente editabile pentru texte, per pagină".
 *
 * Fiecare câmp are `instructions` în română, pentru ca panoul de editare să fie
 * de fapt folosibil de cineva care nu a văzut niciodată codul.
 *
 * @package academia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * ID-ul „postării" pentru câmpurile globale (header, subsol, tag-uri).
 *
 * @return string
 */
function academia_options_id() {
	return 'academia_options';
}

/**
 * Pagina de opțiuni globale din admin.
 */
function academia_register_options_page() {
	if ( ! function_exists( 'acf_add_options_page' ) ) {
		return;
	}

	acf_add_options_page(
		array(
			'page_title' => __( 'Academia - date generale', 'academia' ),
			'menu_title' => __( 'Date generale', 'academia' ),
			'menu_slug'  => 'academia-options',
			'capability' => 'edit_theme_options',
			'position'   => 3,
			'icon_url'   => 'dashicons-palmtree',
			'post_id'    => academia_options_id(),
			'redirect'   => false,
			'updated_message' => __( 'Datele generale au fost salvate.', 'academia' ),
		)
	);
}
add_action( 'acf/init', 'academia_register_options_page' );

/**
 * Grupul de câmpuri globale: tot ce apare în header și în subsol, pe fiecare
 * pagină.
 */
function academia_register_global_fields() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	acf_add_local_field_group(
		array(
			'key'      => 'group_academia_global',
			'title'    => __( 'Date generale - header, subsol, tag-uri', 'academia' ),
			'location' => array(
				array(
					array(
						'param'    => 'options_page',
						'operator' => '==',
						'value'    => 'academia-options',
					),
				),
			),
			'menu_order' => 0,
			'position'   => 'normal',
			'style'      => 'default',
			'fields'     => array(
				array(
					'key'          => 'field_academia_header_cta',
					'label'        => __( 'Text buton principal', 'academia' ),
					'name'         => 'header_cta',
					'type'         => 'text',
					'instructions' => __( 'Apare în header, pe butonul lipicios de pe mobil și în CTA-urile principale. Ține-l scurt - trebuie să încapă pe un ecran de telefon.', 'academia' ),
				),
				array(
					'key'          => 'field_academia_tab_contact',
					'label'        => __( 'Contact', 'academia' ),
					'type'         => 'tab',
					'name'         => '',
					'placement'    => 'top',
				),
				array(
					'key'          => 'field_academia_email',
					'label'        => __( 'Email', 'academia' ),
					'name'         => 'email',
					'type'         => 'email',
					'instructions' => __( 'Afișat în subsol și pe pagina de contact. Aici ajung și mesajele din formular.', 'academia' ),
				),
				array(
					'key'          => 'field_academia_phone',
					'label'        => __( 'Telefon, afișat', 'academia' ),
					'name'         => 'phone',
					'type'         => 'text',
					'instructions' => __( 'Cum se vede numărul pe site (ex.: 0762 605 372). Linkul de apel folosește câmpul de mai jos.', 'academia' ),
				),
				array(
					'key'          => 'field_academia_phone_href',
					'label'        => __( 'Telefon, pentru apelare', 'academia' ),
					'name'         => 'phone_href',
					'type'         => 'text',
					'instructions' => __( 'Același număr, dar lipit și cu prefix internațional - ca să funcționeze apelarea de pe telefon. Ex.: +40762605372', 'academia' ),
				),
				array(
					'key'          => 'field_academia_city',
					'label'        => __( 'Oraș', 'academia' ),
					'name'         => 'city',
					'type'         => 'text',
				),
				array(
					'key'          => 'field_academia_tab_social',
					'label'        => __( 'Social media', 'academia' ),
					'type'         => 'tab',
					'name'         => '',
					'placement'    => 'top',
				),
				array(
					'key'          => 'field_academia_instagram',
					'label'        => __( 'Instagram - Denisa Dragomir', 'academia' ),
					'name'         => 'instagram',
					'type'         => 'url',
					'instructions' => __( 'Profilul personal. Apare în subsol, primul grup de linkuri.', 'academia' ),
				),
				array(
					'key'          => 'field_academia_facebook',
					'label'        => __( 'Facebook - Denisa Dragomir', 'academia' ),
					'name'         => 'facebook',
					'type'         => 'url',
					'instructions' => __( 'Pagina personală. Apare în subsol, primul grup de linkuri.', 'academia' ),
				),
				array(
					'key'           => 'field_academia_brand_instagram',
					'label'         => __( 'Instagram - Academia de alergare', 'academia' ),
					'name'          => 'academia_instagram',
					'type'          => 'url',
					'instructions'  => __( 'Contul Academiei. Al doilea grup din subsol.', 'academia' ),
				),
				array(
					'key'           => 'field_academia_brand_facebook',
					'label'         => __( 'Facebook - Academia de alergare', 'academia' ),
					'name'          => 'academia_facebook',
					'type'          => 'url',
					'instructions'  => __( 'Pagina Academiei. Al doilea grup din subsol.', 'academia' ),
				),
				array(
					'key'       => 'field_academia_tab_legal',
					'label'     => __( 'Subsol', 'academia' ),
					'type'      => 'tab',
					'name'      => '',
					'placement' => 'top',
				),
				array(
					'key'          => 'field_academia_footer_personal_title',
					'label'        => __( 'Titlu - primul grup de rețele', 'academia' ),
					'name'         => 'footer_personal_title',
					'type'         => 'text',
					'instructions' => __( 'Deasupra linkurilor personale (Instagram și Facebook ale Denisei).', 'academia' ),
				),
				array(
					'key'          => 'field_academia_footer_brand_title',
					'label'        => __( 'Titlu - al doilea grup de rețele', 'academia' ),
					'name'         => 'footer_brand_title',
					'type'         => 'text',
					'instructions' => __( 'Deasupra linkurilor Academiei.', 'academia' ),
				),
				array(
					'key'          => 'field_academia_footer_copyright',
					'label'        => __( 'Rândul de copyright', 'academia' ),
					'name'         => 'footer_copyright',
					'type'         => 'text',
					'instructions' => __( 'Semnul © și anul curent se adaugă automat în față.', 'academia' ),
				),
				array(
					'key'          => 'field_academia_footer_sal_alt',
					'label'        => __( 'Logo ANPC - text alternativ', 'academia' ),
					'name'         => 'footer_sal_alt',
					'type'         => 'text',
					'instructions' => __( 'Descrierea logo-ului ANPC din subsol, pentru cititoarele de ecran. Linkurile din subsol se editează în Aspect → Meniuri.', 'academia' ),
				),
				array(
					'key'       => 'field_academia_tab_seo',
					'label'     => __( 'SEO', 'academia' ),
					'type'      => 'tab',
					'name'      => '',
					'placement' => 'top',
				),
				array(
					'key'          => 'field_academia_seo_title_suffix',
					'label'        => __( 'Sufixul titlurilor', 'academia' ),
					'name'         => 'seo_title_suffix',
					'type'         => 'text',
					'instructions' => __( 'Se adaugă după „ - ” în titlul paginilor fără titlu SEO propriu: articole, Jurnal, paginile legale.', 'academia' ),
				),
				array(
					'key'          => 'field_academia_tab_analytics',
					'label'        => __( 'Tag-uri (GTM)', 'academia' ),
					'type'         => 'tab',
					'name'         => '',
					'placement'    => 'top',
				),
				array(
					'key'          => 'field_academia_gtm_container_id',
					'label'        => __( 'Google Tag Manager - Container ID', 'academia' ),
					'name'         => 'gtm_container_id',
					'type'         => 'text',
					'instructions' => __( 'Format GTM-XXXXXXX. Tag-urile (GA4, Ads, Meta) se pun în container. Consimțământul îl gestionează pluginul Pressidium.', 'academia' ),
					'placeholder'  => 'GTM-XXXXXXX',
				),
				array(
					'key'       => 'field_academia_tab_turnstile',
					'label'     => __( 'Formular contact (Turnstile)', 'academia' ),
					'type'      => 'tab',
					'name'      => '',
					'placement' => 'top',
				),
				array(
					'key'          => 'field_academia_turnstile_site_key',
					'label'        => __( 'Cloudflare Turnstile - Site Key', 'academia' ),
					'name'         => 'turnstile_site_key',
					'type'         => 'text',
					'instructions' => __( 'Din Cloudflare → Turnstile → widget (Managed). Ambele chei trebuie completate ca verificarea să fie activă.', 'academia' ),
				),
				array(
					'key'          => 'field_academia_turnstile_secret_key',
					'label'        => __( 'Cloudflare Turnstile - Secret Key', 'academia' ),
					'name'         => 'turnstile_secret_key',
					'type'         => 'password',
					'instructions' => __( 'Cheia secretă a aceluiași widget. Nu se afișează în front-end.', 'academia' ),
				),
			),
		)
	);
}
add_action( 'acf/init', 'academia_register_global_fields' );

/**
 * Încarcă toate grupurile de câmpuri per pagină din inc/fields/.
 *
 * Fiecare fișier definește grupul unei pagini.
 */
function academia_load_field_groups() {
	require_once ACADEMIA_DIR . '/inc/fields/_helpers.php';
	foreach ( (array) glob( ACADEMIA_DIR . '/inc/fields/*.php' ) as $file ) {
		require_once $file;
	}
}
add_action( 'acf/init', 'academia_load_field_groups', 5 );

/**
 * Ascunde editorul de conținut pe paginile construite din câmpuri.
 *
 * Conținutul lor nu trece prin `the_content()`: tot ce se vede în pagină vine
 * din câmpuri. Un editor Gutenberg gol lângă ele e o capcană - clientul scrie
 * acolo un paragraf, salvează, și nu apare nicăieri.
 *
 * Trebuie rulat pe `admin_init`: pe `admin_head` editorul de blocuri e deja
 * inițializat și `remove_post_type_support()` nu mai are efect.
 */
function academia_hide_editor() {
	$id = 0;

	if ( isset( $_GET['post'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- doar citim ce pagină se editează.
		$id = (int) $_GET['post']; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	} elseif ( isset( $_POST['post_ID'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
		$id = (int) $_POST['post_ID']; // phpcs:ignore WordPress.Security.NonceVerification.Missing
	}

	if ( ! $id || 'page' !== get_post_type( $id ) ) {
		return;
	}

	$slug     = get_post_field( 'post_name', $id );
	$profiles = academia_page_profiles();

	// Paginile de design, plus prima pagină și cea de 404/styleguide.
	$built_from_fields = isset( $profiles[ $slug ] )
		|| (int) get_option( 'page_on_front' ) === $id
		|| 'styleguide' === $slug;

	if ( $built_from_fields ) {
		remove_post_type_support( 'page', 'editor' );
	}
}
add_action( 'admin_init', 'academia_hide_editor' );
