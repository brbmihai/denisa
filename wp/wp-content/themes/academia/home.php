<?php
/**
 * Jurnal - lista de articole (pagina „Jurnal", slug `blog`, ID 6).
 *
 * Nu există `jurnal.html` în site-nou/htdocs: componentele erau deja
 * desenate, neutilizate, în assets/css/components/content.css (secțiunile
 * „CHIPS”, „8 JURNAL”) și documentate cu markup exact în
 * academia-de-alergare/htdocs/components-content.html (#jurnal, #articol) -
 * singura referință de markup pentru .journal-filter/.journal-card/.gallery
 * existentă înainte de acest fișier. Acest șablon reproduce acel markup.
 *
 * Contractul JS (content.js, vezi WP-CONTRACT.md §2):
 *   [data-filter] (id-ul grilei) > [data-cat] (butoane) + [data-filter-status]
 *   .journal-grid#<id> > [data-category] (cardurile)
 *   [data-filter-empty], frate cu grila, înăuntrul aceluiași părinte.
 * Fără JS, `.journal-filter` rămâne `hidden` (css + js îl arată), deci toate
 * articolele sunt vizibile - exact comportamentul pentru care e scris content.js.
 *
 * De ce „toate" și nu paginare: 14 articole încap lejer într-o singură
 * pagină; content.js e construit explicit pentru acest caz (filtrare fără
 * reîncărcare), deci interogarea de mai jos ignoră `posts_per_page` din
 * Reading (10) și cere toate articolele. Vezi raportul agentului pentru
 * motivul identic din archive.php/category.php/search.php.
 *
 * @package academia
 */

get_header();

if ( ! function_exists( 'academia_jurnal_category_label' ) ) :
	/**
	 * Eticheta românească a unei categorii. Termenii din WordPress au nume
	 * englezești (Running / Personal / Recovery / Stories), moștenite din
	 * importul istoric - front-end-ul e românesc, deci nu le afișăm brut.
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
	 * Categoria PRIMARĂ a unui articol.
	 *
	 * Toate cele 14 articole au exact două categorii reale (ex. running+personal,
	 * recovery+running, personal+stories - „Personal” e o etichetă încrucișată,
	 * aplicată aproape peste tot). content.js compară o singură valoare
	 * (`data-category === cat`), deci fiecare card are nevoie de o categorie
	 * unică pentru flag și pentru filtru. O alegem după specificitate: o
	 * poveste rămâne poveste, o recuperare rămâne recuperare, altfel e
	 * alergare; „personal” nu câștigă niciodată dacă există altceva mai
	 * specific - de-asta chip-ul „Personal” nu apare mai jos (ar fi gol).
	 *
	 * @param int $post_id ID-ul articolului.
	 * @return string Slug-ul categoriei primare, sau '' dacă nu are categorii.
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
	 * `str_word_count` nu recunoaște ă/â/î/ș/ț, deci numărăm cuvintele cu o
	 * expresie regulată UTF-8 în loc să subestimăm textul românesc.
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
	 * Un card de jurnal, identic pentru jurnal, arhivă, categorie și căutare.
	 *
	 * @param bool   $featured      True pentru cardul mare (primul, cel mai nou).
	 * @param string $category_slug Categoria de afișat pe flag; '' = categoria
	 *                              primară a articolului (calculată automat).
	 *                              category.php trimite categoria curentă
	 *                              explicit, ca orice card de pe acea pagină
	 *                              să afișeze categoria răsfoită, nu alta.
	 */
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

// Toate articolele publicate, cea mai nouă primele - ignorăm intenționat
// `posts_per_page` din Reading (10 < 14). Vezi nota din capul fișierului.
$academia_jurnal_query = new WP_Query(
	array(
		'post_type'      => 'post',
		'post_status'    => 'publish',
		'posts_per_page' => -1,
		'orderby'        => 'date',
		'order'          => 'DESC',
		'no_found_rows'  => true,
	)
);

// Categoriile prezente printre articole, în ordinea fixă running → recovery
// → stories → personal, doar cele care chiar au cel puțin un articol primar
// (vezi comentariul de la academia_jurnal_primary_category).
$academia_jurnal_cat_order = array( 'running', 'recovery', 'stories', 'personal' );
$academia_jurnal_counts    = array();

if ( $academia_jurnal_query->have_posts() ) {
	foreach ( $academia_jurnal_query->posts as $academia_jurnal_p ) {
		$slug = academia_jurnal_primary_category( $academia_jurnal_p->ID );

		if ( $slug ) {
			$academia_jurnal_counts[ $slug ] = isset( $academia_jurnal_counts[ $slug ] ) ? $academia_jurnal_counts[ $slug ] + 1 : 1;
		}
	}
}
?>

<section class="section bg-paper" aria-labelledby="jurnal-h">
  <div class="container container--narrow">
    <div class="section__head">
      <p class="section-label">Jurnal</p>
      <h1 id="jurnal-h">Notițe din antrenamente, din curse și din zilele dintre ele</h1>
      <p class="lead">Experiențe din antrenamente și competiții, sfaturi pentru alergători și povești din cariera Denisei Dragomir.</p>
    </div>
  </div>
</section>

<section class="section bg-paper" aria-label="Lista articolelor">
  <div class="container">
    <div class="journal-filter" data-filter="jurnal-grid" hidden>
      <div class="chips" role="group" aria-label="Filtrează după categorie">
        <button type="button" class="tag" data-cat="toate" aria-pressed="true">Toate</button>
		<?php foreach ( $academia_jurnal_cat_order as $academia_jurnal_slug ) : ?>
			<?php if ( ! empty( $academia_jurnal_counts[ $academia_jurnal_slug ] ) ) : ?>
        <button type="button" class="tag" data-cat="<?php echo esc_attr( $academia_jurnal_slug ); ?>" aria-pressed="false"><?php echo esc_html( academia_jurnal_category_label( $academia_jurnal_slug ) ); ?></button>
			<?php endif; ?>
		<?php endforeach; ?>
      </div>
      <p class="journal-filter__status" role="status" aria-live="polite" data-filter-status></p>
    </div>
    <div class="journal-grid" id="jurnal-grid">
	<?php
	if ( $academia_jurnal_query->have_posts() ) :
		$academia_jurnal_i = 0;
		while ( $academia_jurnal_query->have_posts() ) :
			$academia_jurnal_query->the_post();
			academia_jurnal_card( 0 === $academia_jurnal_i );
			++$academia_jurnal_i;
		endwhile;
		wp_reset_postdata();
	endif;
	?>
    </div>
    <p class="journal-empty" data-filter-empty<?php echo $academia_jurnal_query->have_posts() ? ' hidden' : ''; ?>>Niciun articol în această categorie momentan.</p>
  </div>
</section>

<?php
get_footer();
