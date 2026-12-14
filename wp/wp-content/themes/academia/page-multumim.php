<?php
/**
 * Mulțumim.
 *
 * Portat verbatim din site-nou/htdocs/multumim.html. header.php și footer.php
 * deschid/închid deja <main id="main">; acest șablon conține doar secțiunile,
 * copii direcți ai lui <main> (cerință reveal.js).
 *
 * Decizie client (PAGE-CONTRACT.md §10, 2026-12-08): nu se publică logistica
 * primei discuții - fără durată, fără format, fără cine răspunde, fără timp de
 * răspuns. Vezi raportul agentului „utilitare" pentru textele din static care
 * ating această regulă și au fost portate totuși, verbatim, din decizia
 * orchestratorului.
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
    <h2 id="tty-next" class="h2--sm util-next__title"><?php academia_text('next_title'); ?></h2>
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
<section class="section bg-paper-alt" aria-labelledby="tty-read">
  <div class="container">
    <h2 id="tty-read" class="h2--sm"><?php academia_text('read_title'); ?></h2>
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
