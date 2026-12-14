<?php
/**
 * Mulțumim.
 *
 * Textele vin din câmpurile din inc/fields/utilitare.php. header.php deschide
 * <main id="main">, footer.php îl închide; secțiunile sunt copii direcți ai
 * lui <main>, cum cere reveal.js.
 *
 * Decizie client (2026-12-08): nu se publică logistica primei discuții - fără
 * durată, fără format, fără cine răspunde, fără timp de răspuns.
 *
 * @package academia
 */

get_header();
?>

<?php if ( academia_section_on( 'hero' ) ) : ?>
<section class="util-hero bg-dark" aria-labelledby="tty">
  <div class="container">
    <h1 id="tty" tabindex="-1"><?php academia_text('hero_title'); ?></h1>
    <p class="lead"><?php academia_text('hero_lead'); ?></p>
    <p class="hand hand--light"><?php academia_rich('hero_hand'); ?></p>
    <div class="util-hero__actions">
      <a class="btn btn--primary" href="<?php echo esc_url( academia_page_url( 'home' ) ); ?>"><?php academia_text('hero_cta1'); ?></a>
      <a class="btn btn--outline-light" href="<?php echo esc_url( academia_page_url( 'comunitate' ) ); ?>"><?php academia_text('hero_cta2'); ?></a>
    </div>
  </div>
</section>
<?php endif; ?>
<?php if ( academia_section_on( 'next' ) ) : ?>
<section class="section bg-paper torn-top" aria-labelledby="tty-next">
  <div class="container">
    <p class="section-label"><?php academia_text('next_label'); ?></p>
    <h2 id="tty-next" class="util-next__title"><?php academia_text('next_title'); ?></h2>
    <ol class="steps-next">
      <?php
		foreach ( academia_rows('steps') as $step
		) :
		?>
      <li><h3><?php echo esc_html( $step['title'] ); ?></h3><p><?php echo esc_html( $step['text'] ); ?></p></li>
      <?php endforeach; ?>
    </ol>
  </div>
</section>
<?php endif; ?>
<?php if ( academia_section_on( 'read' ) ) : ?>
<section class="section bg-paper-alt util-read" aria-labelledby="tty-read">
  <div class="container">
    <h2 id="tty-read"><?php academia_text('read_title'); ?></h2>
    <div class="cta-row">
      <?php
		foreach ( academia_rows('links') as $link
		) :
		?>
      <a class="btn btn--primary" href="<?php echo esc_url( academia_page_url( $link['target'] ) ); ?>"><?php echo esc_html( $link['text'] ); ?></a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php
get_footer();
