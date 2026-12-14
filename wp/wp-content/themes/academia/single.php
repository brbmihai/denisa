<?php
/**
 * Jurnal - un articol.
 *
 * Markup conform `assets/css/components/content.css` secțiunea 9 („Article
 * template”) și referinței de markup din
 * academia-de-alergare/htdocs/components-content.html (#articol, #galerie) -
 * singura sursă existentă a formei exacte pentru aceste componente înainte de
 * acest fișier (nu există `articol.html` în site-nou/htdocs).
 *
 * Comentariile sunt închise pe tot site-ul (`functions.php`, filtrul
 * `comments_open` → false), deci acest șablon nu afișează niciun formular și
 * nici lista de comentarii - cele 6 comentarii importate rămân în bază, dar
 * nu se arată: pe un site de o singură persoană, fără moderare activă, 6
 * comentarii vechi din WordPress.com nu adaugă încredere, adaugă zgomot.
 * Dacă se dorește reafișarea lor, e o decizie de conținut, nu de temă.
 *
 * @package academia
 */

if ( ! has_filter( 'render_block_core/gallery', 'academia_bridge_gallery_block' ) ) {
	/**
	 * Bridge: `wp:gallery` (nativ) → markup `.gallery` cerut de content.js.
	 *
	 * Blocul nativ randează `<figure class="wp-block-gallery">` cu câte un
	 * `<figure class="wp-block-image">` imbricat per imagine. content.js
	 * caută `.gallery` > `a.gallery__item[href][data-caption]` > `img[alt]`
	 * (vezi WP-CONTRACT.md §2 și assets/js/content.js, secțiunea Lightbox).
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
}

if ( ! function_exists( 'academia_jurnal_category_label' ) ) :
	/**
	 * Eticheta românească a unei categorii. Termenii din WordPress au nume
	 * englezești (Running / Personal / Recovery / Stories), moștenite din
	 * importul istoric - front-end-ul e românesc, deci nu le afișăm brut.
	 * Duplicat identic în home.php/archive.php/category.php/search.php: cele
	 * 5 șabloane se încarcă fiecare separat, niciodată împreună, iar
	 * fișierele partajate (inc/*.php) nu sunt ale agentului de blog - vezi
	 * WP-CONTRACT.md §1.
	 *
	 * @param string $slug Slug-ul categoriei.
	 * @return string
	 */
	function academia_jurnal_category_label( $slug ) {
		$labels = array(
			'running'  => 'Alergare',
			'recovery' => 'Recuperare',
			'stories'  => 'Povești',
			'personal' => 'Personal',
		);

		return isset( $labels[ $slug ] ) ? $labels[ $slug ] : ucfirst( $slug );
	}

	/**
	 * Categoria PRIMARĂ a unui articol (vezi explicația completă în home.php).
	 *
	 * @param int $post_id ID-ul articolului.
	 * @return string
	 */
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

	/**
	 * Timp de citire estimat (~200 cuvinte/minut), minimum 1 minut.
	 *
	 * @param int $post_id ID-ul articolului.
	 * @return int
	 */
	function academia_jurnal_reading_time( $post_id ) {
		$text = trim( wp_strip_all_tags( get_post_field( 'post_content', $post_id ) ) );

		if ( '' === $text ) {
			return 1;
		}

		$words = preg_split( '/\s+/u', $text );

		return max( 1, (int) round( count( $words ) / 200 ) );
	}

	/** Iconițele mici folosite doar în jurnal/articol (calendar, ceas, zoom). */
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

	/**
	 * Un card de jurnal, identic pentru jurnal, arhivă, categorie și căutare
	 * (vezi explicația completă în home.php).
	 *
	 * @param bool   $featured      True pentru cardul mare.
	 * @param string $category_slug Categoria de afișat pe flag; '' = cea primară.
	 */
	function academia_jurnal_card( $featured = false, $category_slug = '', $title_level = 'h3' ) {
		$cat_slug = '' !== $category_slug ? $category_slug : academia_jurnal_primary_category( get_the_ID() );
		$cat_name = $cat_slug ? academia_jurnal_category_label( $cat_slug ) : '';
		$title_el = 'h2' === $title_level ? 'h2' : 'h3';
		?>
<article class="journal-card<?php echo $featured ? ' journal-card--featured' : ' journal-card--compact'; ?>"<?php echo $cat_slug ? ' data-category="' . esc_attr( $cat_slug ) . '"' : ''; ?>>
  <div class="journal-card__media">
	<?php
	if ( has_post_thumbnail() ) {
		the_post_thumbnail(
			$featured ? 'large' : 'academia-card-lg',
			array(
				'loading' => 'lazy',
				'sizes'   => '(min-width: 48em) 260px, 90vw',
			)
		);
	}
	?>
  </div>
  <div class="journal-card__body">
	<?php if ( $cat_name ) : ?><span class="tag"><?php echo esc_html( $cat_name ); ?></span><?php endif; ?>
		<?php
		printf(
			'<%1$s><a class="stretched" href="%2$s">%3$s</a></%1$s>',
			$title_el,
			esc_url( get_permalink() ),
			esc_html( get_the_title() )
		);
		?>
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

while ( have_posts() ) :
	the_post();

	$academia_single_cat_slug = academia_jurnal_primary_category( get_the_ID() );
	$academia_single_cat_name = $academia_single_cat_slug ? academia_jurnal_category_label( $academia_single_cat_slug ) : '';
	$academia_single_cat_term = $academia_single_cat_slug ? get_term_by( 'slug', $academia_single_cat_slug, 'category' ) : false;
	$academia_single_words    = academia_jurnal_reading_time( get_the_ID() );
	?>

<section class="section bg-paper">
  <div class="container container--narrow">
    <header class="article-head">
      <nav class="breadcrumbs" aria-label="Breadcrumb">
        <ol>
          <li><a href="<?php echo esc_url( academia_page_url( 'home' ) ); ?>">Acasă</a></li>
          <li><a href="<?php echo esc_url( academia_page_url( 'blog' ) ); ?>">Jurnal</a></li>
		<?php if ( $academia_single_cat_term && ! is_wp_error( $academia_single_cat_term ) ) : ?>
          <li><a href="<?php echo esc_url( get_term_link( $academia_single_cat_term ) ); ?>"><?php echo esc_html( $academia_single_cat_name ); ?></a></li>
		<?php endif; ?>
          <li aria-current="page"><?php the_title(); ?></li>
        </ol>
      </nav>
	<?php if ( $academia_single_cat_name ) : ?>
      <span class="tag"><?php echo esc_html( $academia_single_cat_name ); ?></span>
	<?php endif; ?>
      <h1><?php the_title(); ?></h1>
      <div class="article-meta">
        <span class="article-meta__author">
		<?php
		academia_picture(
			array(
				'slug'      => 'denisa-portret-acasa',
				'alt'       => '',
				'sizes'     => '36px',
				'width'     => 72,
				'height'    => 72,
				'widths'    => array( 72 ),
				'src_width' => 72,
			)
		);
		?>
		<?php the_author(); ?>
        </span>
        <span><?php academia_jurnal_icon( 'calendar' ); ?><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php the_date(); ?></time></span>
        <span><?php academia_jurnal_icon( 'clock' ); ?><?php echo (int) $academia_single_words; ?> min de citit</span>
      </div>
	<?php if ( has_excerpt() ) : ?>
      <p class="lead"><?php echo esc_html( get_the_excerpt() ); ?></p>
	<?php endif; ?>
    </header>
	<?php if ( has_post_thumbnail() ) : ?>
    <div class="article-cover"><?php the_post_thumbnail( 'large', array( 'sizes' => '(min-width: 48em) 1100px, 92vw' ) ); ?></div>
	<?php endif; ?>
    <div class="article-body">
	<?php the_content(); ?>
    </div>
    <div class="share">
      <span class="share__label">Distribuie</span>
      <a class="share__link" href="https://www.facebook.com/sharer/sharer.php?u=<?php echo rawurlencode( get_permalink() ); ?>" target="_blank" rel="noopener" aria-label="Distribuie pe Facebook"><svg class="icon" aria-hidden="true" viewBox="0 0 24 24"><path d="M14 8.5h2.5V5H14a3 3 0 0 0-3 3v2H8.5v3H11v6h3v-6h2.5l.5-3h-3z"/></svg></a>
      <a class="share__link" href="https://wa.me/?text=<?php echo rawurlencode( get_the_title() . ' - ' . get_permalink() ); ?>" target="_blank" rel="noopener" aria-label="Distribuie pe WhatsApp"><svg class="icon" aria-hidden="true" viewBox="0 0 24 24"><path d="M4 20l1.3-4A8 8 0 1 1 8 18.7z"/></svg></a>
      <a class="share__link" href="mailto:?subject=<?php echo rawurlencode( get_the_title() ); ?>&amp;body=<?php echo rawurlencode( get_permalink() ); ?>" aria-label="Trimite prin e-mail"><svg class="icon" aria-hidden="true" viewBox="0 0 24 24"><rect x="3.5" y="5.5" width="17" height="13" rx="2"/><path d="m4 7 8 6 8-6"/></svg></a>
      <button type="button" class="share__link" data-copy-link="<?php echo esc_url( get_permalink() ); ?>"><svg class="icon" aria-hidden="true" viewBox="0 0 24 24"><path d="M10 14a4 4 0 0 0 5.7 0l3-3a4 4 0 0 0-5.7-5.7l-1 1M14 10a4 4 0 0 0-5.7 0l-3 3a4 4 0 0 0 5.7 5.7l1-1"/></svg><span data-label>Copiază linkul</span></button>
    </div>
  </div>
</section>

<section class="section bg-paper-alt torn-top">
  <div class="container container--narrow">
    <aside class="author-box" aria-label="Despre autor">
	<?php
	academia_picture(
		array(
			'slug'      => 'denisa-portret-acasa',
			'alt'       => '',
			'class'     => 'author-box__photo',
			'sizes'     => '(min-width: 40em) 112px, 88px',
			'width'     => 160,
			'height'    => 160,
			'widths'    => array( 96, 128, 160 ),
			'src_width' => 128,
		)
	);
	?>
      <div>
        <p class="label">Scris de</p>
        <h2><?php the_author(); ?></h2>
        <p>Campioană mondială la skyrunning, antrenoare și fondatoarea Academiei de alergare.</p>
        <a class="link-arrow" href="<?php echo esc_url( academia_page_url( 'despre-denisa' ) ); ?>">Despre Denisa <?php academia_icon( 'arrow-long' ); ?></a>
      </div>
    </aside>
	<?php
	$academia_related_args = array(
		'post_type'      => 'post',
		'post_status'    => 'publish',
		'posts_per_page' => 3,
		'post__not_in'   => array( get_the_ID() ),
		'orderby'        => 'date',
		'order'          => 'DESC',
		'no_found_rows'  => true,
	);

	if ( $academia_single_cat_slug ) {
		$academia_related_args['category_name'] = $academia_single_cat_slug;
	}

	$academia_related = new WP_Query( $academia_related_args );

	// Dacă n-are destule articole în aceeași categorie primară, completăm cu
	// cele mai recente, ca „Citește și” să nu rămână cu mai puțin de 3 carduri.
	if ( $academia_related->post_count < 3 ) {
		$academia_related_args['category_name'] = null;
		unset( $academia_related_args['category_name'] );
		$academia_related = new WP_Query( $academia_related_args );
	}

	if ( $academia_related->have_posts() ) :
		?>
    <div class="related">
      <div class="related__head">
        <h2 class="h2--sm">Citește și</h2>
        <a class="link-arrow" href="<?php echo esc_url( academia_page_url( 'blog' ) ); ?>">Toate articolele <?php academia_icon( 'arrow-long' ); ?></a>
      </div>
      <div class="journal-grid">
		<?php
		while ( $academia_related->have_posts() ) :
			$academia_related->the_post();
			academia_jurnal_card( false );
		endwhile;
		wp_reset_postdata();
		?>
      </div>
    </div>
		<?php
	endif;
	?>
  </div>
</section>

	<?php
endwhile;

get_footer();
