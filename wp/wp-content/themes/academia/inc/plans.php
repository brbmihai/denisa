<?php
/**
 * Paginile de plan nu mai există.
 *
 * /plan-basic/, /plan-advanced/ și /plan-pro/, împreună cu adresele ierarhice
 * /planuri-de-antrenament/plan-basic/ (și advanced, pro), sunt 301 către
 * /planuri-de-antrenament/ în academia_legacy_redirect_map().
 *
 * @package academia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Pagina publicată după slug.
 *
 * @param string $slug Slug-ul paginii.
 * @return WP_Post|null
 */
function academia_get_page( $slug ) {
	$page = get_page_by_path( $slug );

	return $page instanceof WP_Post ? $page : null;
}
