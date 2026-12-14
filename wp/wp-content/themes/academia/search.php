<?php
/**
 * Jurnal - rezultate de căutare (`?s=…`). Doar articole, toate pe o pagină
 * (vezi academia_jurnal_query()).
 *
 * @package academia
 */

get_header();

$academia_search_q = get_search_query();
?>

<section class="section bg-paper" aria-labelledby="search-h">
  <div class="container container--narrow">
    <nav class="breadcrumbs" aria-label="Breadcrumb">
      <ol>
        <li><a href="<?php echo esc_url( academia_page_url( 'home' ) ); ?>">Acasă</a></li>
        <li><a href="<?php echo esc_url( academia_page_url( 'blog' ) ); ?>">Jurnal</a></li>
        <li aria-current="page">Căutare</li>
      </ol>
    </nav>
    <div class="section__head">
      <p class="section-label">Jurnal</p>
      <h1 id="search-h">Rezultate pentru „<?php echo esc_html( $academia_search_q ); ?>”</h1>
      <p class="lead">
	<?php
	echo 1 === $wp_query->post_count
		? '1 articol găsit.'
		: esc_html( $wp_query->post_count ) . ' articole găsite.';
	?>
      </p>
    </div>
  </div>
</section>

<section class="section bg-paper" aria-label="Articole găsite">
  <div class="container">
	<?php if ( have_posts() ) : ?>
    <div class="journal-grid">
	<?php academia_jurnal_cards(); ?>
    </div>
	<?php else : ?>
    <p class="journal-empty">Niciun articol nu corespunde acestei căutări. Încearcă alt termen sau <a href="<?php echo esc_url( academia_page_url( 'blog' ) ); ?>">răsfoiește tot jurnalul</a>.</p>
	<?php endif; ?>
  </div>
</section>

<?php
get_footer();
