<?php
/**
 * Walker-ul meniului principal, cu markup-ul pe care îl cere main.js.
 *
 * Contractul pe care se agață main.js (dacă se abate, nav-ul mobil și dropdown-ul
 * nu mai fac nimic, FĂRĂ eroare în consolă):
 *
 *   <ul class="site-nav__list">
 *     <li><a class="site-nav__link" href="…" aria-current="page">…</a></li>
 *     <li class="has-dropdown">
 *       <a class="site-nav__link site-nav__trigger" href="…"
 *          aria-expanded="false" aria-haspopup="true">… <svg …chevron-down…></a>
 *       <ul class="site-nav__dropdown">
 *         <li><a href="…">…</a></li>
 *       </ul>
 *     </li>
 *   </ul>
 *
 * Nicio clasă WordPress (`menu-item`, `current-menu-item`, …) nu se scurge în
 * markup: CSS-ul nu le cunoaște, iar prezența lor ar schimba diff-ul de DOM.
 *
 * @package academia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Walker pentru meniul principal.
 */
class Academia_Nav_Walker extends Walker_Nav_Menu {

	/**
	 * Deschide nivelul 2 - lista de dropdown.
	 *
	 * @param string   $output Markup-ul acumulat.
	 * @param int      $depth  Nivelul.
	 * @param stdClass $args   Argumentele de wp_nav_menu.
	 */
	public function start_lvl( &$output, $depth = 0, $args = null ) {
		$output .= "\n" . str_repeat( '  ', $depth + 4 ) . '<ul class="site-nav__dropdown">' . "\n";
	}

	/**
	 * Închide nivelul 2.
	 *
	 * @param string   $output Markup-ul acumulat.
	 * @param int      $depth  Nivelul.
	 * @param stdClass $args   Argumentele de wp_nav_menu.
	 */
	public function end_lvl( &$output, $depth = 0, $args = null ) {
		$output .= str_repeat( '  ', $depth + 4 ) . '</ul>' . "\n";
	}

	/**
	 * Un element de meniu.
	 *
	 * @param string   $output Markup-ul acumulat.
	 * @param WP_Post  $item   Elementul de meniu.
	 * @param int      $depth  Nivelul.
	 * @param stdClass $args   Argumentele de wp_nav_menu.
	 * @param int      $id     ID-ul elementului.
	 */
	public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
		$classes     = (array) $item->classes;
		$has_children = in_array( 'menu-item-has-children', $classes, true );

		// Pe 404 și pe căutare nu există o „pagină curentă". WordPress marchează
		// totuși pagina de articole cu `current_page_parent` acolo, ceea ce ar
		// aprinde „Jurnal" în meniu pe o pagină de eroare - staticul nu are
		// niciun `aria-current` pe 404.
		$no_current = is_404() || is_search();

		// Elementul curent, sau părintele unui element curent.
		$is_current = ! $no_current && (
			in_array( 'current-menu-item', $classes, true )
			|| in_array( 'current_page_item', $classes, true )
		);
		$has_current_child = ! $no_current && (
			in_array( 'current-menu-parent', $classes, true )
			|| in_array( 'current-menu-ancestor', $classes, true )
			|| in_array( 'current_page_parent', $classes, true )
			|| in_array( 'current_page_ancestor', $classes, true )
		);

		$indent = str_repeat( '  ', $depth + 4 );

		if ( $depth > 0 ) {
			// Nivelul 2: <li> curat, <a> fără clasă, exact ca în static.
			$output .= sprintf(
				'%s<li><a href="%s"%s>%s</a></li>' . "\n",
				$indent,
				esc_url( $item->url ),
				$is_current ? ' aria-current="page"' : '',
				esc_html( $item->title )
			);

			return;
		}

		// Nivelul 1.
		$output .= $indent . '<li' . ( $has_children ? ' class="has-dropdown"' : '' ) . '>' . "\n";

		$link_class = 'site-nav__link';
		$attrs      = '';

		if ( $has_children ) {
			$link_class .= ' site-nav__trigger';
			$attrs      .= ' aria-expanded="false" aria-haspopup="true"';
		}

		if ( $is_current ) {
			$attrs .= ' aria-current="page"';
		} elseif ( $has_current_child ) {
			// Staticul marchează părintele cu aria-current="true" când e activ
			// un copil: nu e pagina curentă, dar e ramura curentă.
			$attrs .= ' aria-current="true"';
		}

		$chevron = '';

		if ( $has_children ) {
			ob_start();
			academia_icon( 'chevron-down', 'icon icon--sm' );
			$chevron = ' ' . ob_get_clean();
		}

		$output .= sprintf(
			'%s  <a class="%s" href="%s"%s>%s%s</a>',
			$indent,
			esc_attr( $link_class ),
			esc_url( $item->url ),
			$attrs, // phpcs:ignore WordPress.Security.EscapeOutput -- atribute fixe, construite mai sus.
			esc_html( $item->title ),
			$chevron // phpcs:ignore WordPress.Security.EscapeOutput -- SVG din academia_icon().
		);
	}

	/**
	 * Închide un element de meniu.
	 *
	 * @param string   $output Markup-ul acumulat.
	 * @param WP_Post  $item   Elementul de meniu.
	 * @param int      $depth  Nivelul.
	 * @param stdClass $args   Argumentele de wp_nav_menu.
	 */
	public function end_el( &$output, $item, $depth = 0, $args = null ) {
		if ( $depth > 0 ) {
			return;
		}

		$output .= "\n" . str_repeat( '  ', $depth + 4 ) . '</li>' . "\n";
	}
}

/**
 * Un meniu de subsol: linkuri plate, fără clasele WordPress. Fără `$wrap`,
 * linkurile stau într-un <nav> etichetat cu numele meniului; cu `$wrap`
 * (ex. '<li>%s</li>'), fiecare link e învelit și containerul e al șablonului.
 *
 * @param string $location Locația de meniu.
 * @param string $wrap     Format sprintf pentru fiecare link.
 * @return void
 */
function academia_footer_nav( $location, $wrap = '' ) {
	$items = wp_get_nav_menu_items( academia_menu_id( $location ) );

	if ( empty( $items ) ) {
		return;
	}

	$current = ( is_404() || is_search() ) ? 0 : get_queried_object_id();
	$links   = '';

	foreach ( $items as $item ) {
		$link = sprintf(
			'<a href="%s"%s>%s</a>',
			esc_url( $item->url ),
			(int) $item->object_id === (int) $current ? ' aria-current="page"' : '',
			esc_html( $item->title )
		);

		$links .= $wrap ? sprintf( $wrap, $link ) : $link;
	}

	if ( $wrap ) {
		echo $links; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above.
		return;
	}

	printf(
		'<nav class="site-footer__nav" aria-label="%s">%s</nav>',
		esc_attr( academia_menu_name( $location ) ),
		$links // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above.
	);
}

/**
 * Numele meniului atribuit unei locații (folosit ca aria-label).
 *
 * @param string $location Locația de meniu.
 * @return string
 */
function academia_menu_name( $location ) {
	$menu = wp_get_nav_menu_object( academia_menu_id( $location ) );

	return $menu ? $menu->name : '';
}

/**
 * ID-ul meniului atribuit unei locații.
 *
 * @param string $location Locația de meniu.
 * @return int
 */
function academia_menu_id( $location ) {
	$locations = get_nav_menu_locations();

	return isset( $locations[ $location ] ) ? (int) $locations[ $location ] : 0;
}
