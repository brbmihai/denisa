<?php
/**
 * Fallback general. Șabloanele reale vin per pagină (page-{slug}.php).
 *
 * @package academia
 */

get_header();

if ( have_posts() ) {
	while ( have_posts() ) {
		the_post();
		echo "<section class=\"section bg-paper\"><div class=\"container\">";
		the_content();
		echo "</div></section>";
	}
}

get_footer();
