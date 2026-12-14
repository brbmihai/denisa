<?php
/**
 * Jurnal - arhivă de categorie (`/category/<slug>/`).
 *
 * Pagina însăși e filtrul, deci fără `.journal-filter`. Fiecare card poartă
 * categoria răsfoită, nu categoria lui primară.
 *
 * @package academia
 */

get_header();

$academia_cat_term = get_queried_object();
$academia_cat_slug = $academia_cat_term instanceof WP_Term ? $academia_cat_term->slug : '';
$academia_cat_name = single_cat_title( '', false );
$academia_cat_has  = have_posts();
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
	<?php academia_jurnal_cards( $academia_cat_slug ); ?>
    </div>
	<?php if ( ! $academia_cat_has ) : ?>
    <p class="journal-empty">Niciun articol în această categorie momentan.</p>
	<?php endif; ?>
  </div>
</section>

<?php
get_footer();
