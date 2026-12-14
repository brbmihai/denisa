<?php
/**
 * 404.
 *
 * Portat verbatim din site-nou/htdocs/404.html. header.php și footer.php
 * deschid/închid deja <main id="main">; acest șablon conține doar secțiunile,
 * copii direcți ai lui <main> (cerință reveal.js).
 *
 * Nu există o postare pentru 404, deci textele vin din grupul de câmpuri
 * „Pagina 404" de pe pagina de opțiuni (`academia_options_id()`), nu dintr-o
 * locație de tip pagină. Vezi inc/fields/utilitare.php.
 *
 * @package academia
 */

get_header();

$academia_404_opt = academia_options_id();
?>

<?php if ( academia_section_on( '404_hero', $academia_404_opt ) ) : ?>
<section class="util-hero bg-dark" aria-labelledby="t404">
  <div class="container">
    <p class="section-label"><?php echo esc_html( academia_field( '404_label', $academia_404_opt ) ); ?></p>
    <span class="util-hero__num" aria-hidden="true"><?php echo esc_html( academia_field( '404_num', $academia_404_opt ) ); ?></span>
    <h1 id="t404"><?php echo esc_html( academia_field( '404_title', $academia_404_opt ) ); ?></h1>
    <p class="lead"><?php echo esc_html( academia_field( '404_lead', $academia_404_opt ) ); ?></p>
    <p class="hand hand--light hand--orange"><?php echo wp_kses( academia_field( '404_hand', $academia_404_opt ), array( 'span' => array( 'class' => array() ) ) ); ?></p>
    <div class="util-hero__actions">
      <a class="btn btn--primary" href="<?php echo esc_url( academia_page_url( 'home' ) ); ?>"><?php echo esc_html( academia_field( '404_cta1', $academia_404_opt ) ); ?></a>
      <a class="btn btn--outline-light" href="<?php echo esc_url( academia_page_url( 'comunitate' ) ); ?>"><?php echo esc_html( academia_field( '404_cta2', $academia_404_opt ) ); ?></a>
    </div>
  </div>
</section>
<?php endif; ?>
<?php if ( academia_section_on( '404_links', $academia_404_opt ) ) : ?>
<section class="section bg-paper torn-top" aria-labelledby="t404-links">
  <div class="container">
    <p class="section-label"><?php echo esc_html( academia_field( '404_links_label', $academia_404_opt ) ); ?></p>
    <h2 id="t404-links" class="h2--sm util-next__title"><?php echo esc_html( academia_field( '404_links_title', $academia_404_opt ) ); ?></h2>
    <div class="link-list">
      <?php
		foreach ( academia_rows( '404_links', $academia_404_opt ) as $link
		) :
		?>
      <a href="<?php echo esc_url( academia_page_url( $link['target'] ) ); ?>"><?php echo esc_html( $link['text'] ); ?> <?php academia_icon( 'arrow-long' ); ?></a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php
get_footer();
