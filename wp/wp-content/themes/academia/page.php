<?php
/**
 * Pagina generică.
 *
 * Există ca să NU se folosească page.php din Astra: ierarhia de șabloane
 * preferă `page.php` din părinte în locul lui `index.php` din copil, iar
 * șablonul Astra deschide un al doilea <main id="main"> peste al nostru și
 * adaugă clase `ast-*` în markup.
 *
 * Paginile din design au fiecare `page-{slug}.php`. Acesta randează paginile
 * legale și orice pagină nouă creată din admin, din editorul de blocuri.
 *
 * @package academia
 */

get_header();
?>

<section class="section bg-paper" aria-labelledby="page-title">
  <div class="container container--narrow">
    <div class="section__head">
      <h1 id="page-title"><?php the_title(); ?></h1>
    </div>
    <div class="article-body">
      <?php the_content(); ?>
    </div>
  </div>
</section>

<?php
get_footer();
