<?php
/**
 * Accesibilitate jurnal: titluri în corpul articolului și imagini linkuite.
 *
 * @package academia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * După h1-ul articolului, titlurile din Gutenberg nu trebuie să sară la h4+.
 *
 * @param string $block_content HTML randat.
 * @param array  $block         Blocul parsat.
 * @return string
 */
function academia_a11y_post_heading_block( $block_content, $block ) {
	if ( ! is_singular( 'post' ) || 'core/heading' !== $block['blockName'] ) {
		return $block_content;
	}

	$level = isset( $block['attrs']['level'] ) ? (int) $block['attrs']['level'] : 2;

	if ( $level <= 2 ) {
		return $block_content;
	}

	$out = preg_replace( '/<h' . $level . '(\s|>)/', '<h2$1', $block_content, 1 );
	$out = preg_replace( '/<\/h' . $level . '>/', '</h2>', $out, 1 );

	return $out ? $out : $block_content;
}
add_filter( 'render_block', 'academia_a11y_post_heading_block', 10, 2 );

/**
 * Link pe imagine fără alt: nume accesibil pe ancora (WCAG link-name).
 *
 * @param string $block_content HTML randat.
 * @param array  $block         Blocul parsat.
 * @return string
 */
function academia_a11y_linked_image_block( $block_content, $block ) {
	if ( ! is_singular( 'post' ) || 'core/image' !== $block['blockName'] ) {
		return $block_content;
	}

	if ( false === strpos( $block_content, '<a ' ) ) {
		return $block_content;
	}

	if ( preg_match( '/\balt=["\'][^"\']+["\']/', $block_content ) && ! preg_match( '/\balt=["\'][\s]*["\']/', $block_content ) ) {
		return $block_content;
	}

	if ( preg_match( '/<a\s[^>]*\baria-label=/', $block_content ) ) {
		return $block_content;
	}

	$label = __( 'Deschide imaginea la dimensiune mare', 'academia' );

	return preg_replace( '/<a\s/', '<a aria-label="' . esc_attr( $label ) . '" ', $block_content, 1 );
}
add_filter( 'render_block', 'academia_a11y_linked_image_block', 10, 2 );