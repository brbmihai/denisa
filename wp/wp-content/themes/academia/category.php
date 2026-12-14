<?php
/**
 * Jurnal - arhivă de categorie (`/category/<slug>/`).
 *
 * Reutilizează exact cardul din home.php (vezi comentariul de acolo pentru
 * motivul categoriei „primare”). Aici nu mai e nevoie de alegere: pagina
 * arată DOAR articole din categoria răsfoită, așa că fiecare card primește
 * explicit categoria curentă pe flag - nu „primara” lui calculată automat,
 * ca să nu apară, de exemplu, flag-ul „Alergare” pe un articol deschis din
 * `/category/personal/`.
 *
 * Fără `.journal-filter`: pagina însăși E filtrul (categoria din URL).
 * Toate articolele categoriei într-o singură pagină, fără paginare - nicio
 * categorie nu trece de 11 articole din cele 14 migrate, deci nu există
 * prag real la care paginarea ar ajuta (vezi și nota din home.php).
 *
 * @package academia
 */

if ( ! function_exists( 'academia_jurnal_category_label' ) ) :
	/** Eticheta românească a unei categorii (vezi home.php pentru detalii). */
	function academia_jurnal_category_label( $slug ) {
		$labels = array(
			'running'  => 'Alergare',
			'recovery' => 'Recuperare',
			'stories'  => 'Povești',
			'personal' => 'Personal',
		);

		return isset( $labels[ $slug ] ) ? $labels[ $slug ] : ucfirst( $slug );
	}

	/** Categoria primară a unui articol (vezi home.php pentru detalii). */
	function academia_jurnal_primary_category( $post_id ) {
		$priority = array( 'stories', 'recovery', 'running', 'personal' );
		$terms    = get_the_terms( $post_id, 'category' );

		if ( ! $terms || is_wp_error( $terms ) ) {
			return '';
		}

		$slugs = wp_list_pluck( $terms, 'slug' );

		foreach ( $priority as $slug ) {
			if ( in_array( $slug, $slugs, true ) ) {
				return $slug;
			}
		}

		return (string) reset( $slugs );
	}

	/** Timp de citire estimat (vezi home.php pentru detalii). */
	function academia_jurnal_reading_time( $post_id ) {
		$text = trim( wp_strip_all_tags( get_post_field( 'post_content', $post_id ) ) );

		if ( '' === $text ) {
			return 1;
		}

		$words = preg_split( '/\s+/u', $text );

		return max( 1, (int) round( count( $words ) / 200 ) );
	}

	/** Iconițele mici din jurnal/articol (calendar, ceas, zoom). */
	function academia_jurnal_icon( $name ) {
		$icons = array(
			'calendar' => array( '0 0 24 24', '<rect x="3.5" y="5" width="17" height="15" rx="2"/><path d="M8 3v4M16 3v4M3.5 10h17M9 14h6"/>' ),
			'clock'    => array( '0 0 24 24', '<circle cx="12" cy="12" r="8.5"/><path d="M12 7v5l3 2"/>' ),
			'zoom'     => array( '0 0 24 24', '<circle cx="11" cy="11" r="6"/><path d="m20 20-4.5-4.5M11 8.5v5M8.5 11h5"/>' ),
		);

		if ( ! isset( $icons[ $name ] ) ) {
			return;
		}

		printf(
			'<svg class="icon" aria-hidden="true" viewBox="%s">%s</svg>',
			esc_attr( $icons[ $name ][0] ),
			$icons[ $name ][1] // phpcs:ignore WordPress.Security.EscapeOutput -- SVG static, din tabelul de mai sus.
		);
	}

	/** Un card de jurnal, identic pe toate cele 4 șabloane-listă. */
	function academia_jurnal_card( $featured = false, $category_slug = '' ) {
		$cat_slug = '' !== $category_slug ? $category_slug : academia_jurnal_primary_category( get_the_ID() );
		$cat_name = $cat_slug ? academia_jurnal_category_label( $cat_slug ) : '';
		?>
<article class="journal-card<?php echo $featured ? ' journal-card--featured' : ' journal-card--compact'; ?>"<?php echo $cat_slug ? ' data-category="' . esc_attr( $cat_slug ) . '"' : ''; ?>>
  <div class="journal-card__media">
	<?php
	if ( has_post_thumbnail() ) {
		the_post_thumbnail(
			$featured ? 'large' : 'academia-card-lg',
			array(
				'loading' => 'lazy',
				'sizes'   => $featured ? '(min-width: 48em) 62vw, 92vw' : '(min-width: 64em) 360px, (min-width: 40em) 46vw, 90vw',
			)
		);
	}
	?>
  </div>
  <div class="journal-card__body">
	<?php if ( $cat_name ) : ?><span class="tag"><?php echo esc_html( $cat_name ); ?></span><?php endif; ?>
    <h2><a class="stretched" href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
    <p class="journal-card__excerpt"><?php echo esc_html( get_the_excerpt() ); ?></p>
    <p class="meta-line">
      <span><?php academia_jurnal_icon( 'calendar' ); ?><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'j M Y' ) ); ?></time></span>
      <span><?php academia_jurnal_icon( 'clock' ); ?><?php echo (int) academia_jurnal_reading_time( get_the_ID() ); ?> min de citit</span>
    </p>
  </div>
</article>
		<?php
	}
endif;

get_header();

$academia_cat_term = get_queried_object();
$academia_cat_slug = ( $academia_cat_term instanceof WP_Term ) ? $academia_cat_term->slug : '';
$academia_cat_name = $academia_cat_slug ? academia_jurnal_category_label( $academia_cat_slug ) : get_the_archive_title();

$academia_cat_query = new WP_Query(
	array(
		'post_type'      => 'post',
		'post_status'    => 'publish',
		'cat'            => ( $academia_cat_term instanceof WP_Term ) ? $academia_cat_term->term_id : 0,
		'posts_per_page' => -1,
		'orderby'        => 'date',
		'order'          => 'DESC',
		'no_found_rows'  => true,
	)
);
?>

<section class="section bg-paper" aria-labelledby="cat-h">
  <div class="container container--narrow">
    <nav class="breadcrumbs" aria-label="Breadcrumb">
      <ol>
        <li><a href="<?php echo esc_url( academia_page_url( 'home' ) ); ?>">Acasă</a></li>
        <li><a href="<?php echo esc_url( academia_page_url( 'blog' ) ); ?>">Jurnal</a></li>
        <li aria-current="page"><?php echo esc_html( $academia_cat_name ); ?></li>
      </ol>
    </nav>
    <div class="section__head">
      <p class="section-label">Jurnal</p>
      <h1 id="cat-h"><?php echo esc_html( $academia_cat_name ); ?></h1>
    </div>
  </div>
</section>

<section class="section bg-paper" aria-label="Articole din această categorie">
  <div class="container">
    <div class="journal-grid">
	<?php
	if ( $academia_cat_query->have_posts() ) :
		$academia_cat_i = 0;
		while ( $academia_cat_query->have_posts() ) :
			$academia_cat_query->the_post();
			academia_jurnal_card( 0 === $academia_cat_i, $academia_cat_slug );
			++$academia_cat_i;
		endwhile;
		wp_reset_postdata();
	endif;
	?>
    </div>
	<?php if ( 0 === $academia_cat_query->post_count ) : ?>
    <p class="journal-empty">Niciun articol în această categorie momentan.</p>
	<?php endif; ?>
  </div>
</section>

<?php
get_footer();
