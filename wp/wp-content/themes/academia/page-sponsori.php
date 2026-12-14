<?php
/**
 * Pagina: Sponsori.
 *
 * Pe vechiul site, /sponsori/ avea patru logo-uri. Aici rămâne doar Red Bull.
 * `get_header()` deschide `<main id="main">`; secțiunile sunt copii direcți ai lui.
 *
 * @package academia
 */

get_header();

$academia_sponsor_url = academia_field( 'sponsor_url' );
?>

<?php if ( academia_section_on( 'hero' ) ) : ?>
<section class="hero hero--sponsori bg-coal" aria-labelledby="hero-h">
  <?php
	academia_picture(
		array(
			'slug'      => 'hero-sponsori',
			'alt'       => academia_field( 'hero_alt' ),
			'class'     => 'hero__bg',
			'sizes'     => '100vw',
			'width'     => 1280,
			'height'    => 720,
			'widths'    => array( 800, 1280 ),
			'src_width' => 1280,
			'lcp'       => true,
			'override'  => academia_field( 'hero_photo' ),
		)
	);
	?>
  <div class="hero__shade"></div>
  <div class="hero__inner container">
    <div class="hero__copy">
      <p class="hand hand--orange hero__eyebrow"><?php academia_text( 'hero_eyebrow' ); ?></p>
      <h1 id="hero-h"><?php academia_text( 'hero_title' ); ?></h1>
      <p class="lead"><?php academia_rich( 'hero_lead' ); ?></p>
    </div>
  </div>
</section>
<?php endif; ?>

<?php if ( academia_section_on( 'sponsor' ) ) : ?>
<section class="section bg-paper torn-top" aria-labelledby="sponsor-h">
  <div class="container sponsor">
    <figure class="sponsor__media">
      <?php
		academia_picture(
			array(
				'slug'      => 'sponsori-red-bull-portret',
				'alt'       => academia_field( 'sponsor_alt' ),
				'sizes'     => '(min-width: 48em) 420px, calc(100vw - 48px)',
				'width'     => 840,
				'height'    => 1050,
				'widths'    => array( 420, 840 ),
				'src_width' => 840,
				'override'  => academia_field( 'sponsor_photo' ),
			)
		);
		?>
    </figure>
    <div class="sponsor__body">
      <p class="section-label"><?php academia_text( 'sponsor_label' ); ?></p>
      <h2 id="sponsor-h"><?php academia_text( 'sponsor_name' ); ?></h2>
      <a class="sponsor__logo" href="<?php echo esc_url( $academia_sponsor_url ); ?>" target="_blank" rel="noopener">
        <?php
		academia_picture(
			array(
				'slug'      => 'sponsori-red-bull-logo',
				'alt'       => academia_field( 'sponsor_name' ),
				'sizes'     => '280px',
				'width'     => 280,
				'height'    => 169,
				'widths'    => array( 280, 560 ),
				'src_width' => 560,
				'override'  => academia_field( 'sponsor_logo' ),
			)
		);
		?>
      </a>
      <?php if ( '' !== trim( (string) academia_field( 'sponsor_text' ) ) ) : ?>
      <p><?php academia_rich( 'sponsor_text' ); ?></p>
      <?php endif; ?>
      <a class="link-arrow" href="<?php echo esc_url( $academia_sponsor_url ); ?>" target="_blank" rel="noopener"><?php academia_text( 'sponsor_link_text' ); ?> <?php academia_icon( 'arrow-long', 'icon link-arrow__icon' ); ?></a>
    </div>
  </div>
</section>
<?php endif; ?>

<?php
get_footer();
