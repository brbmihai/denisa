<?php
/**
 * Pagina: Despre Denisa.
 *
 * Portat din site-nou/htdocs/despre-denisa.html. `get_header()` deschide deja
 * `<main id="main">`; `get_footer()` îl închide. Secțiunile de mai jos sunt
 * copii direcți ai lui <main>, în ordinea din static - vezi WP-CONTRACT.md §2
 * pentru ce cere reveal.js.
 *
 * @package academia
 */

get_header();
?>

<?php if ( academia_section_on( 'hero' ) ) : ?>
<!-- 1. HERO - același tipar ca pe index.html: bandă full-bleed, foto sub header,
     titlu jos-stânga, CTA unic jos-dreapta. -->
<section class="hero hero--despre bg-coal" aria-labelledby="hero-h">
  <?php
	academia_picture(
		array(
			'slug'      => 'hero-despre',
			'alt'       => academia_field('hero_alt'),
			'class'     => 'hero__bg',
			'sizes'     => '100vw',
			'width'     => 1280,
			'height'    => 720,
			'widths'    => array( 800, 1280 ),
			'src_width' => 1280,
			'lcp'       => true,
			'override'  => academia_field('hero_photo'),
		)
	);
	?>
  <div class="hero__shade"></div>
  <div class="hero__inner container">
    <div class="hero__copy">
      <p class="hand hand--orange hero__eyebrow"><?php academia_text('hero_eyebrow'); ?></p>
      <h1 id="hero-h"><?php academia_text('hero_title'); ?></h1>
      <p class="lead"><?php academia_rich('hero_lead'); ?></p>
    </div>
    <div class="hero__action">
      <a class="btn btn--primary btn--arrow" href="<?php echo esc_url( academia_page_url( 'contact' ) ); ?>"><span class="btn__label"><?php academia_text('hero_cta'); ?></span><?php academia_icon( 'arrow-long' ); ?></a>
      <p class="hero__trust"><span><?php academia_text('hero_trust'); ?></span></p>
    </div>
  </div>
</section>
<?php endif; ?>

<?php if ( academia_section_on( 'origin' ) ) : ?>
<!-- 2. DE UNDE PORNESC EU -->
<section class="about-origin bg-paper-alt torn-top section--sm" aria-labelledby="origin-h">
  <div class="container container--narrow about-origin__inner prose">
    <p class="section-label"><?php academia_text('origin_label'); ?></p>
    <h2 id="origin-h"><?php academia_text('origin_title'); ?></h2>
    <p><?php academia_rich('origin_text'); ?></p>
    <p class="hand hand--lg about-origin__quote"><?php academia_rich('origin_quote'); ?></p>
  </div>
</section>
<?php endif; ?>

<?php if ( academia_section_on( 'results' ) ) : ?>
<!-- 3. CE SPUN REZULTATELE (autoritate) -->
<section class="about-results bg-paper torn-top section" aria-labelledby="results-h">
  <div class="container container--wide about-results__grid">
    <div class="about-results__text">
      <p class="section-label"><?php academia_text('results_label'); ?></p>
      <h2 id="results-h"><?php academia_text('results_title'); ?></h2>
      <p><?php academia_rich('results_intro'); ?></p>
      <ul class="results-list">
        <?php
		foreach ( academia_rows('results_list') as $academia_result ) :
			?>
        <li><span><?php echo wp_kses( $academia_result['text'], array( 'strong' => array(), 'em' => array() ) ); ?></span></li>
        <?php endforeach; ?>
      </ul>
    </div>
    <div class="about-results__photos">
      <?php
		academia_picture(
			array(
				'slug'      => 'despre-poveste-inima',
				'alt'       => academia_field('results_inima_alt'),
				'sizes'     => '(min-width: 64em) 220px, (min-width: 48em) 360px, 42vw',
				'width'     => 720,
				'height'    => 900,
				'widths'    => array( 240, 320, 360, 720 ),
				'src_width' => 320,
				'override'  => academia_field('results_inima_photo'),
			)
		);
		academia_picture(
			array(
				'slug'      => 'despre-poveste-sosire',
				'alt'       => academia_field('results_sosire_alt'),
				'sizes'     => '(min-width: 64em) 220px, (min-width: 48em) 360px, 42vw',
				'width'     => 720,
				'height'    => 900,
				'widths'    => array( 240, 320, 360, 720 ),
				'src_width' => 320,
				'override'  => academia_field('results_sosire_photo'),
			)
		);
		?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php if ( academia_section_on( 'return' ) ) : ?>
<!-- 4. REVENIREA (maternitate) -->
<section class="about-return bg-coal torn-top torn-bottom torn--b" aria-labelledby="return-h">
  <div class="container container--wide about-return__grid">
    <div class="about-return__inner">
      <p class="section-label"><?php academia_text('return_label'); ?></p>
      <h2 id="return-h"><?php academia_text('return_title'); ?></h2>
      <p><?php academia_rich('return_text_1'); ?></p>
      <blockquote class="about-return__quote">
        <p><?php academia_rich('return_quote'); ?></p>
      </blockquote>
      <p><?php academia_rich('return_text_2'); ?></p>
    </div>
    <figure class="about-return__photo">
      <?php
		$academia_return_alt = trim( (string) academia_field( 'return_photo_alt' ) );
		if ( '' === $academia_return_alt ) {
			$academia_return_alt = 'Denisa Dragomir, în siluetă, cu capul aplecat, luminată din spate într-o încăpere';
		}
		academia_picture(
			array(
				'slug'      => 'despre-revenire',
				'alt'       => $academia_return_alt,
				'sizes'     => '(min-width: 90em) 500px, (min-width: 48em) 34vw, 87vw',
				'width'     => 1340,
				'height'    => 1675,
				'widths'    => array( 480, 640, 1080, 1340 ),
				'src_width' => 1080,
				'override'  => academia_field( 'return_photo' ),
			)
		);
		?>
    </figure>
  </div>
</section>
<?php endif; ?>

<?php if ( academia_section_on( 'practice' ) ) : ?>
<!-- 5. CUM ANTRENEZ (principii) -->
<section class="about-practice bg-paper-alt torn-top section" aria-labelledby="practice-h">
  <div class="container container--wide about-practice__grid">
    <div class="about-practice__text">
      <p class="section-label"><?php academia_text('practice_label'); ?></p>
      <h2 id="practice-h"><?php academia_text('practice_title'); ?></h2>
      <p><?php academia_rich('practice_text'); ?></p>
      <blockquote class="quote-block"><p><?php academia_rich('practice_quote'); ?></p></blockquote>
      <p class="hand hand--orange about-practice__note"><?php academia_text('practice_note'); ?></p>
    </div>
    <figure class="about-practice__photo">
      <?php
		academia_picture(
			array(
				'slug'      => 'despre-poveste-antrenament',
				'alt'       => academia_field('practice_photo_alt'),
				'sizes'     => '(min-width: 48em) 460px, 87vw',
				'width'     => 800,
				'height'    => 1000,
				'widths'    => array( 480, 520, 640, 680, 800 ),
				'src_width' => 640,
				'override'  => academia_field('practice_photo'),
			)
		);
		?>
    </figure>
  </div>
</section>
<?php endif; ?>

<?php if ( academia_section_on( 'cta' ) ) : ?>
<!-- 6. CTA FINAL -->
<section class="about-cta bg-dark torn-top section--sm" aria-labelledby="cta-h">
  <div class="container about-cta__inner">
    <div>
      <p class="section-label"><?php academia_text('cta_label'); ?></p>
      <h2 id="cta-h"><?php academia_text('cta_title'); ?></h2>
      <p class="lead"><?php academia_rich('cta_lead'); ?></p>
    </div>
    <div class="cta-row">
      <a class="btn btn--primary btn--arrow" href="<?php echo esc_url( academia_page_url( 'contact' ) ); ?>"><span class="btn__label"><?php academia_text('cta_button'); ?></span><?php academia_icon( 'arrow-long' ); ?></a>
    </div>
  </div>
</section>
<?php endif; ?>

<?php
get_footer();
