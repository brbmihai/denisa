<?php
/**
 * Jurnal - un articol.
 *
 * Comentariile sunt închise pe tot site-ul (functions.php), deci șablonul nu
 * afișează formular sau listă de comentarii.
 *
 * @package academia
 */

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
        <p><?php echo esc_html( get_the_author_meta( 'description' ) ); ?></p>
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
        <h2>Citește și</h2>
        <a class="link-arrow" href="<?php echo esc_url( academia_page_url( 'blog' ) ); ?>">Toate articolele <?php academia_icon( 'arrow-long' ); ?></a>
      </div>
      <div class="journal-grid">
		<?php
		while ( $academia_related->have_posts() ) :
			$academia_related->the_post();
			academia_jurnal_card(
				array(
					'heading' => 'h3',
					'sizes'   => '(min-width: 48em) 260px, 90vw',
				)
			);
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
