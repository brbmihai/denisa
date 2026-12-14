<?php
/**
 * Jurnalul: interogările listelor, cardul de articol și galeria din articole.
 *
 * Folosite de home.php (Jurnal), category.php, archive.php, search.php și
 * single.php („Citește și”).
 *
 * @package academia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Jurnalul, categoriile și căutarea arată toate articolele pe o singură pagină:
 * filtrul din content.js lucrează fără reîncărcare. Căutarea arată doar
 * articole. Arhivele de dată și autor rămân paginate.
 *
 * @param WP_Query $query Interogarea principală.
 */
function academia_jurnal_query( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}

	if ( $query->is_home() || $query->is_category() || $query->is_search() ) {
		$query->set( 'posts_per_page', -1 );
		$query->set( 'no_found_rows', true );
	}

	if ( $query->is_search() ) {
		$query->set( 'post_type', 'post' );
	}
}
add_action( 'pre_get_posts', 'academia_jurnal_query' );

/**
 * Categoria primară a unui articol.
 *
 * Articolele au de regulă două categorii, iar „Personal” e pusă aproape peste
 * tot. Filtrul din content.js compară o singură valoare pe card, deci alegem
 * după specificitate: o poveste rămâne poveste, o recuperare rămâne
 * recuperare, altfel e alergare.
 *
 * @param int $post_id ID-ul articolului.
 * @return string Slug-ul categoriei primare, sau '' dacă nu are categorii.
 */
function academia_jurnal_primary_category( $post_id ) {
	$terms = get_the_terms( $post_id, 'category' );

	if ( ! $terms || is_wp_error( $terms ) ) {
		return '';
	}

	$slugs = wp_list_pluck( $terms, 'slug' );

	foreach ( academia_jurnal_category_order() as $slug ) {
		if ( in_array( $slug, $slugs, true ) ) {
			return $slug;
		}
	}

	return (string) reset( $slugs );
}

/**
 * Ordinea categoriilor, de la cea mai specifică.
 *
 * @return string[]
 */
function academia_jurnal_category_order() {
	return array( 'stories', 'recovery', 'running', 'personal' );
}

/**
 * Numele afișat al unei categorii (numele termenului din WordPress).
 *
 * @param string $slug Slug-ul categoriei.
 * @return string
 */
function academia_jurnal_category_label( $slug ) {
	$term = get_category_by_slug( $slug );

	return $term ? $term->name : '';
}

/**
 * Timp de citire estimat (~200 cuvinte/minut), minimum 1 minut.
 * `str_word_count` nu recunoaște ă/â/î/ș/ț, deci numărăm cu o expresie UTF-8.
 *
 * @param int $post_id ID-ul articolului.
 * @return int
 */
function academia_jurnal_reading_time( $post_id ) {
	$text = trim( wp_strip_all_tags( get_post_field( 'post_content', $post_id ) ) );

	if ( '' === $text ) {
		return 1;
	}

	return max( 1, (int) round( count( preg_split( '/\s+/u', $text ) ) / 200 ) );
}

/**
 * Iconițele mici din jurnal și articol.
 *
 * @param string $name calendar | clock.
 */
function academia_jurnal_icon( $name ) {
	$icons = array(
		'calendar' => '<rect x="3.5" y="5" width="17" height="15" rx="2"/><path d="M8 3v4M16 3v4M3.5 10h17M9 14h6"/>',
		'clock'    => '<circle cx="12" cy="12" r="8.5"/><path d="M12 7v5l3 2"/>',
	);

	if ( isset( $icons[ $name ] ) ) {
		echo '<svg class="icon" aria-hidden="true" viewBox="0 0 24 24">' . $icons[ $name ] . '</svg>'; // phpcs:ignore WordPress.Security.EscapeOutput -- SVG static.
	}
}

/**
 * Un card de jurnal, pentru articolul curent din buclă.
 *
 * @param array $args {
 *     @type bool   $featured Cardul mare (primul, cel mai nou).
 *     @type string $category Categoria de pe etichetă; '' = cea primară.
 *                            category.php trimite categoria răsfoită.
 *     @type string $heading  h2 în liste, h3 în „Citește și”.
 *     @type string $sizes    Atributul sizes al imaginii, dacă diferă.
 * }
 */
function academia_jurnal_card( array $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'featured' => false,
			'category' => '',
			'heading'  => 'h2',
			'sizes'    => '',
		)
	);

	$featured = (bool) $args['featured'];
	$cat_slug = '' !== $args['category'] ? $args['category'] : academia_jurnal_primary_category( get_the_ID() );
	$cat_name = $cat_slug ? academia_jurnal_category_label( $cat_slug ) : '';
	$heading  = 'h3' === $args['heading'] ? 'h3' : 'h2';
	$sizes    = $args['sizes'] ? $args['sizes'] : ( $featured ? '(min-width: 48em) 62vw, 92vw' : '(min-width: 64em) 360px, (min-width: 40em) 46vw, 90vw' );
	?>
<article class="journal-card<?php echo $featured ? ' journal-card--featured' : ' journal-card--compact'; ?>"<?php echo $cat_slug ? ' data-category="' . esc_attr( $cat_slug ) . '"' : ''; ?>>
  <div class="journal-card__media">
	<?php
	if ( has_post_thumbnail() ) {
		the_post_thumbnail(
			$featured ? 'large' : 'academia-card-lg',
			array(
				'loading' => 'lazy',
				'sizes'   => $sizes,
			)
		);
	}
	?>
  </div>
  <div class="journal-card__body">
	<?php if ( $cat_name ) : ?><span class="tag"><?php echo esc_html( $cat_name ); ?></span><?php endif; ?>
    <<?php echo $heading; ?>><a class="stretched" href="<?php the_permalink(); ?>"><?php the_title(); ?></a></<?php echo $heading; ?>>
    <p class="journal-card__excerpt"><?php echo esc_html( get_the_excerpt() ); ?></p>
    <p class="meta-line">
      <span><?php academia_jurnal_icon( 'calendar' ); ?><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'j M Y' ) ); ?></time></span>
      <span><?php academia_jurnal_icon( 'clock' ); ?><?php echo (int) academia_jurnal_reading_time( get_the_ID() ); ?> min de citit</span>
    </p>
  </div>
</article>
	<?php
}

/**
 * Cardurile interogării principale; primul e cardul mare.
 *
 * @param string $category Categoria de pe etichetă, pentru toate cardurile.
 */
function academia_jurnal_cards( $category = '' ) {
	$featured = true;

	while ( have_posts() ) {
		the_post();
		academia_jurnal_card(
			array(
				'featured' => $featured,
				'category' => $category,
			)
		);
		$featured = false;
	}
}

/**
 * Bridge: `wp:gallery` (nativ) → markup `.gallery` cerut de content.js.
 *
 * Blocul nativ randează `<figure class="wp-block-gallery">` cu câte un
 * `<figure class="wp-block-image">` imbricat per imagine. content.js
 * caută `.gallery` > `a.gallery__item[href][data-caption]` > `img[alt]`
 * (assets/js/content.js, secțiunea Lightbox).
 * Reconstruim DOAR markup-ul; imaginile rămân cele din bibliotecă.
 *
 * Cele 5 blocuri `wp:gallery` din cele 14 articole conțin de fapt o
 * singură imagine fiecare (o moștenire a importului din WP.com) - filtrul
 * tratează totuși N imagini generic, ca să funcționeze și dacă un editor
 * adaugă vreodată o galerie reală cu mai multe fotografii.
 *
 * @param string $block_content HTML-ul deja randat de blocul nativ.
 * @param array  $block         Blocul parsat, cu `innerBlocks`.
 * @return string
 */
function academia_bridge_gallery_block( $block_content, $block ) {
	if ( empty( $block['innerBlocks'] ) ) {
		return $block_content;
	}

	$cells = array();

	foreach ( $block['innerBlocks'] as $inner ) {
		if ( 'core/image' !== $inner['blockName'] || empty( $inner['attrs']['id'] ) ) {
			continue;
		}

		$id   = (int) $inner['attrs']['id'];
		$full = wp_get_attachment_image_src( $id, 'full' );

		if ( ! $full ) {
			continue;
		}

		$caption = wp_get_attachment_caption( $id );
		$alt     = trim( (string) get_post_meta( $id, '_wp_attachment_image_alt', true ) );
		$thumb   = wp_get_attachment_image(
			$id,
			'large',
			false,
			array( 'loading' => 'lazy' )
		);

		$link_label = $caption ? $caption : ( $alt ? $alt : __( 'Deschide fotografia din galerie', 'academia' ) );
		$cells[]    = sprintf(
			'<a class="gallery__item" href="%1$s" data-caption="%2$s" aria-label="%4$s">%3$s<span class="gallery__zoom"><svg class="icon" aria-hidden="true" viewBox="0 0 24 24"><circle cx="11" cy="11" r="6"/><path d="m20 20-4.5-4.5M11 8.5v5M8.5 11h5"/></svg></span></a>',
			esc_url( $full[0] ),
			esc_attr( $caption ? $caption : $alt ),
			$thumb, // phpcs:ignore WordPress.Security.EscapeOutput -- wp_get_attachment_image() escapează deja.
			esc_attr( $link_label )
		);
	}

	if ( ! $cells ) {
		return $block_content;
	}

	// O singură fotografie (cazul tuturor celor 5 „galerii" de azi - o
	// moștenire a importului, nu o alegere editorială) ocupă o celulă
	// lată, ca să nu rămână un pătrat mic și singur într-o grilă de 2-4
	// coloane: `.gallery__cell--wide` există deja în content.css.
	$wide = 1 === count( $cells );
	$li   = '<li class="gallery__cell' . ( $wide ? ' gallery__cell--wide' : '' ) . '">%s</li>';
	$items = implode(
		'',
		array_map(
			static function ( $cell ) use ( $li ) {
				return sprintf( $li, $cell );
			},
			$cells
		)
	);

	return sprintf( '<ul class="gallery" aria-label="Galerie foto">%s</ul>', $items );
}
add_filter( 'render_block_core/gallery', 'academia_bridge_gallery_block', 10, 2 );
