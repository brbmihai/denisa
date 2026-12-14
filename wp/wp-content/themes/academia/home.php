<?php
/**
 * Jurnal - lista de articole (pagina „Jurnal", slug `blog`).
 *
 * Contractul cu content.js:
 *   [data-filter] (id-ul grilei) > [data-cat] (butoane) + [data-filter-status]
 *   .journal-grid#<id> > [data-category] (cardurile)
 *   [data-filter-empty], frate cu grila.
 * Fără JS, `.journal-filter` rămâne `hidden` și toate articolele sunt vizibile.
 *
 * @package academia
 */

get_header();

$academia_jurnal_page = (int) get_option( 'page_for_posts' );
$academia_jurnal_has  = have_posts();

// Butoanele de filtru: doar categoriile care sunt primare pentru cel puțin un articol.
$academia_jurnal_counts = array();
foreach ( $wp_query->posts as $academia_jurnal_post ) {
	$academia_jurnal_slug = academia_jurnal_primary_category( $academia_jurnal_post->ID );
	if ( $academia_jurnal_slug ) {
		$academia_jurnal_counts[ $academia_jurnal_slug ] = true;
	}
}
?>

<section class="section bg-paper" aria-labelledby="jurnal-h">
  <div class="container container--narrow">
    <div class="section__head">
      <p class="section-label"><?php echo esc_html( get_the_title( $academia_jurnal_page ) ); ?></p>
      <h1 id="jurnal-h"><?php echo esc_html( academia_field( 'hero_title', $academia_jurnal_page ) ); ?></h1>
      <p class="lead"><?php echo esc_html( academia_field( 'hero_lead', $academia_jurnal_page ) ); ?></p>
    </div>
  </div>
</section>

<section class="section bg-paper" aria-label="Lista articolelor">
  <div class="container">
    <div class="journal-filter" data-filter="jurnal-grid" hidden>
      <div class="chips" role="group" aria-label="Filtrează după categorie">
        <button type="button" class="tag" data-cat="toate" aria-pressed="true">Toate</button>
		<?php foreach ( array( 'running', 'recovery', 'stories', 'personal' ) as $academia_jurnal_slug ) : ?>
			<?php if ( isset( $academia_jurnal_counts[ $academia_jurnal_slug ] ) ) : ?>
        <button type="button" class="tag" data-cat="<?php echo esc_attr( $academia_jurnal_slug ); ?>" aria-pressed="false"><?php echo esc_html( academia_jurnal_category_label( $academia_jurnal_slug ) ); ?></button>
			<?php endif; ?>
		<?php endforeach; ?>
      </div>
      <p class="journal-filter__status" role="status" aria-live="polite" data-filter-status></p>
    </div>
    <div class="journal-grid" id="jurnal-grid">
	<?php academia_jurnal_cards(); ?>
    </div>
    <p class="journal-empty" data-filter-empty<?php echo $academia_jurnal_has ? ' hidden' : ''; ?>>Niciun articol în această categorie momentan.</p>
  </div>
</section>

<?php
get_footer();
