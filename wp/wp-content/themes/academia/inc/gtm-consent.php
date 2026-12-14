<?php
/**
 * Containerul Google Tag Manager.
 *
 * Bannerul, jurnalul și Consent Mode v2 sunt ale pluginului Pressidium Cookie Consent.
 * Acest fișier doar tipărește snippet-ul containerului, târziu în <head>, după
 * consimțământul implicit „denied” al pluginului. Fără iframe noscript: ar măsura
 * vizita fără JavaScript și fără alegere.
 *
 * @package academia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Container public - și fallback dacă Date generale e gol. */
const ACADEMIA_GTM_CONTAINER_DEFAULT = 'GTM-WCG5CJR2';

/**
 * Container GTM din Date generale.
 *
 * @return string Gol dacă nu e valid.
 */
function academia_gtm_container_id() {
	$id = academia_field( 'gtm_container_id', academia_options_id() );
	$id = is_string( $id ) ? strtoupper( trim( $id ) ) : '';

	if ( '' === $id ) {
		$id = ACADEMIA_GTM_CONTAINER_DEFAULT;
	}

	if ( '' === $id ) {
		return '';
	}

	if ( ! preg_match( '/^GTM-[A-Z0-9]+$/', $id ) ) {
		return '';
	}

	return $id;
}

/**
 * GA4 direct - rezervă dacă nu există GTM. Nu se încarcă din temă:
 * măsurarea trece prin container, iar consimțământul prin Pressidium.
 *
 * @return string
 */
function academia_ga_measurement_id() {
	$id = academia_field( 'ga_measurement_id', academia_options_id() );
	$id = is_string( $id ) ? strtoupper( trim( $id ) ) : '';

	if ( '' === $id ) {
		return '';
	}

	if ( ! preg_match( '/^G-[A-Z0-9]+$/', $id ) ) {
		return '';
	}

	return $id;
}

/**
 * Snippet GTM, după scripturile din <head> (inclusiv consent default).
 */
function academia_print_gtm_container() {
	if ( is_admin() ) {
		return;
	}

	$id = academia_gtm_container_id();

	if ( '' === $id ) {
		return;
	}

	printf(
		"<script id=\"academia-gtm\">%s</script>\n",
		"(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer',"
		. wp_json_encode( $id )
		. ');'
	);
}
add_action( 'wp_head', 'academia_print_gtm_container', 99 );
