<?php
/**
 * Jurnal - arhivă de dată sau de autor. Plasă de siguranță: nimic din meniu
 * nu duce aici. Rămâne pe paginarea implicită din Reading.
 *
 * @package academia
 */

get_header();
?>

<section class="section bg-paper" aria-labelledby="archive-h">
  <div class="container container--narrow">
    <nav class="breadcrumbs" aria-label="Breadcrumb">
      <ol>
        <li><a href="<?php echo esc_url( academia_page_url( 'home' ) ); ?>">Acasă</a></li>
        <li><a href="<?php echo esc_url( academia_page_url( 'blog' ) ); ?>">Jurnal</a></li>
        <li aria-current="page"><?php the_archive_title(); ?></li>
      </ol>
    </nav>
    <div class="section__head">
      <p class="section-label">Jurnal</p>
      <h1 id="archive-h"><?php the_archive_title(); ?></h1>
    </div>
  </div>
</section>

<section class="section bg-paper" aria-label="Articole">
  <div class="container">
	<?php if ( have_posts() ) : ?>
    <div class="journal-grid">
	<?php academia_jurnal_cards(); ?>
    </div>
    <?php the_posts_pagination(); ?>
	<?php else : ?>
    <p class="journal-empty">Niciun articol aici momentan.</p>
	<?php endif; ?>
  </div>
</section>

<?php
get_footer();
