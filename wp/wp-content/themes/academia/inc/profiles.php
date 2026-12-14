<?php
/**
 * Profilul fiecărei pagini: clasa de pe <body>, straturile de CSS și scripturile.
 *
 * Ordinea din tabelul de mai jos reproduce exact ordinea din <head>-ul fișierelor
 * statice. Nu o schimba fără să compari din nou cu site-nou/htdocs - paritatea
 * vizuală depinde de ea (cascada CSS) și animațiile depind de `reveal.js` care
 * trebuie să ruleze NEDEFERIT, în <head>, înaintea randării.
 *
 * @package academia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Tabelul de profiluri, cheie = slug-ul paginii sau o cheie specială.
 *
 * - `body_class`  clasa pe care o cere CSS-ul paginii
 * - `page_css`    fișierul din assets/css/pages/ (fără extensie), sau null
 * - `components`  componentele din assets/css/components/, în ordine
 * - `js`          scripturile din assets/js/, în ordine, fără `reveal` (global)
 * - `source`      fișierul static corespondent, pentru verificarea de paritate
 * - `hero`        secțiunea SCF a hero-ului întunecat de sub header (cheia din
 *                 academia_section_on()), `true` dacă e mereu acolo, sau null
 *                 dacă pagina începe pe hârtie; vezi academia_header_is_light()
 *
 * @return array<string, array<string, mixed>>
 */
function academia_page_profiles() {
	static $profiles = null;

	if ( null !== $profiles ) {
		return $profiles;
	}

	$profiles = array(
		'__front' => array(
			'body_class' => 'page-home',
			'page_css'   => 'home',
			'components' => array( 'conversion', 'content' ),
			'js'         => array( 'main', 'conversion', 'content' ),
			'source'     => 'index.html',
			'hero'       => 'hero',
		),
		'planuri-de-antrenament' => array(
			'body_class' => 'page-planuri',
			'page_css'   => 'planuri',
			'components' => array( 'conversion', 'content' ),
			'js'         => array( 'main', 'conversion', 'content' ),
			'source'     => 'planuri-de-antrenament.html',
			'hero'       => 'hero',
		),
		'alergare-pentru-incepatori' => array(
			'body_class' => 'page-incepatori',
			'page_css'   => 'incepatori',
			'components' => array( 'conversion', 'content' ),
			'js'         => array( 'main', 'conversion', 'content' ),
			'source'     => 'alergare-pentru-incepatori.html',
			'hero'       => 'hero',
		),
		'trail-si-ultra' => array(
			'body_class' => 'page-trail',
			'page_css'   => 'trail',
			'components' => array( 'conversion', 'content' ),
			'js'         => array( 'main', 'conversion', 'content' ),
			'source'     => 'trail-si-ultra.html',
			'hero'       => 'hero',
		),
		'alergare-pe-asfalt' => array(
			'body_class' => 'page-asfalt',
			'page_css'   => 'asfalt',
			'components' => array( 'conversion', 'content' ),
			'js'         => array( 'main', 'conversion', 'content' ),
			'source'     => null,
			'hero'       => 'hero',
		),
		'comunitate' => array(
			'body_class' => 'page-comunitate',
			'page_css'   => 'comunitate',
			'components' => array( 'content' ),
			'js'         => array( 'main', 'comunitate' ),
			'source'     => 'comunitate.html',
			'hero'       => 'hero',
		),
		'despre-denisa' => array(
			'body_class' => 'page-about',
			'page_css'   => 'despre',
			'components' => array(),
			'js'         => array( 'main' ),
			'source'     => 'despre-denisa.html',
			'hero'       => 'hero',
		),
		'sponsori' => array(
			'body_class' => 'page-sponsori',
			'page_css'   => 'sponsori',
			'components' => array(),
			'js'         => array( 'main' ),
			'source'     => null,
			'hero'       => 'hero',
		),
		'contact' => array(
			'body_class' => 'page-contact',
			'page_css'   => 'contact',
			'components' => array( 'conversion', 'content' ),
			'js'         => array( 'main', 'conversion', 'content', 'contact' ),
			'source'     => 'contact.html',
			'hero'       => 'hero',
		),
		'multumim' => array(
			'body_class' => '',
			'page_css'   => null,
			'components' => array( 'content' ),
			'js'         => array( 'main', 'content' ),
			'source'     => 'multumim.html',
			'hero'       => 'hero',
		),
		'__404' => array(
			'body_class' => '',
			'page_css'   => null,
			'components' => array( 'content' ),
			'js'         => array( 'main', 'content' ),
			'source'     => '404.html',
			'hero'       => '404_hero',
		),
		// Jurnalul nu există în static; folosește componentele deja desenate
		// din content.css (.journal-*, .article-*) plus filtrul și lightbox-ul
		// din content.js.
		'__blog' => array(
			'body_class' => 'page-jurnal',
			'page_css'   => 'jurnal',
			'components' => array( 'content' ),
			'js'         => array( 'main', 'content' ),
			'source'     => null,
			'hero'       => null,
		),
		'__single' => array(
			'body_class' => 'page-articol',
			'page_css'   => 'jurnal',
			'components' => array( 'content' ),
			'js'         => array( 'main', 'content' ),
			'source'     => null,
			'hero'       => null,
		),
		'__styleguide' => array(
			'body_class' => 'page-styleguide',
			'page_css'   => 'styleguide',
			'components' => array( 'conversion', 'content' ),
			'js'         => array( 'main', 'conversion', 'content' ),
			'source'     => null,
			'hero'       => true,
		),
	);

	return $profiles;
}

/**
 * Profilul cererii curente. Cade pe un profil minim (doar base + main.js)
 * pentru orice șablon neprevăzut, ca o pagină nouă creată de client să nu
 * rămână fără stiluri.
 *
 * @return array<string, mixed>
 */
function academia_current_profile() {
	static $cache = null;

	if ( null !== $cache ) {
		return $cache;
	}

	$profiles = academia_page_profiles();
	$key      = null;

	if ( is_404() ) {
		$key = '__404';
	} elseif ( is_front_page() ) {
		$key = '__front';
	} elseif ( is_singular( 'post' ) ) {
		$key = '__single';
	} elseif ( is_home() || is_archive() || is_search() ) {
		$key = '__blog';
	} elseif ( is_page() ) {
		$slug = get_post_field( 'post_name', get_queried_object_id() );
		$key  = isset( $profiles[ $slug ] ) ? $slug : null;

		if ( null === $key && 'styleguide' === $slug ) {
			$key = '__styleguide';
		}
	}

	$cache = null !== $key && isset( $profiles[ $key ] )
		? $profiles[ $key ]
		: array(
			'body_class' => '',
			'page_css'   => null,
			'components' => array( 'content' ),
			'js'         => array( 'main', 'content' ),
			'source'     => null,
			'hero'       => null,
		);

	$cache['key'] = $key;

	return $cache;
}

/**
 * Header-ul stă absolut peste prima secțiune. Pe un hero întunecat rămâne
 * deschis la culoare; oriunde pagina începe pe hârtie (Jurnal, articole,
 * paginile legale, o pagină nouă din admin, sau un hero ascuns din editor)
 * primește varianta `site-header--light`.
 *
 * @return bool
 */
function academia_header_is_light() {
	$profile = academia_current_profile();
	$hero    = $profile['hero'] ?? null;

	if ( true === $hero ) {
		return false;
	}

	if ( empty( $hero ) ) {
		return true;
	}

	$post_id = '__404' === $profile['key'] ? academia_options_id() : null;

	return ! academia_section_on( $hero, $post_id );
}
