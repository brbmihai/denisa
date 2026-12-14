<?php
/**
 * Alergare pe asfalt - pregătire pentru 5 km, 10 km, semimaraton și maraton.
 *
 * Textele stau în câmpurile din inc/fields/asfalt.php. Exemplele reale sunt
 * citatele membrilor din pagina Comunitate (verbatim, o singură sursă), iar
 * cardurile de plan vin din pagina Planuri de antrenament. Fără mărturii sau
 * rezultate scrise aici.
 *
 * get_header() a deschis deja <main id="main">; get_footer() îl închide.
 *
 * @package academia
 */

get_header();
?>

<?php if ( academia_section_on( 'hero' ) ) : ?>
<!-- 1. HERO -->
<section class="plans-hero bg-coal" aria-labelledby="hero-h">
  <div class="container plans-hero__inner">
    <p class="section-label"><?php academia_text('hero_label'); ?></p>
    <h1 id="hero-h"><?php academia_text('hero_title'); ?></h1>
    <p class="lead"><?php academia_text('hero_lead'); ?></p>
    <div class="cta-row">
      <a class="btn btn--primary btn--arrow" href="<?php echo esc_url( academia_page_url( 'contact', array( 'drum' => 'obiectiv' ) ) ); ?>"><span class="btn__label"><?php academia_text('hero_cta'); ?></span><?php academia_icon( 'arrow-long' ); ?></a>
      <?php if ( academia_field( 'hero_trust' ) ) : ?>
      <p class="hero__trust"><span><?php academia_text('hero_trust'); ?></span></p>
      <?php endif; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php if ( academia_section_on( 'distances' ) ) : ?>
<!-- 2. DISTANȚELE -->
<section class="section bg-paper torn-top" aria-labelledby="distances-h">
  <div class="container">
    <div class="section__head">
      <p class="section-label"><?php academia_text('distances_label'); ?></p>
      <h2 id="distances-h"><?php academia_text('distances_title'); ?></h2>
      <?php if ( academia_field( 'distances_intro' ) ) : ?>
      <p><?php academia_text('distances_intro'); ?></p>
      <?php endif; ?>
    </div>
    <ul class="benefits">
      <?php foreach ( academia_rows('distances') as $academia_distance ) : ?>
      <li class="benefit"><h3><?php echo esc_html( $academia_distance['title'] ?? '' ); ?></h3><p><?php echo esc_html( $academia_distance['text'] ?? '' ); ?></p></li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>
<?php endif; ?>

<?php
$academia_examples = array();
foreach ( academia_rows('examples') as $academia_example ) {
	$academia_member = academia_community_member( $academia_example['name'] ?? '' );
	if ( $academia_member ) {
		$academia_examples[] = $academia_member;
	}
}
?>
<?php if ( $academia_examples && academia_section_on( 'examples' ) ) : ?>
<!-- 3. EXEMPLE REALE -->
<section class="asphalt-examples section bg-paper-alt torn-top" aria-labelledby="examples-h">
  <div class="container">
    <div class="section__head">
      <p class="section-label"><?php academia_text('examples_label'); ?></p>
      <h2 id="examples-h"><?php academia_text('examples_title'); ?></h2>
      <?php if ( academia_field( 'examples_intro' ) ) : ?>
      <p><?php academia_text('examples_intro'); ?></p>
      <?php endif; ?>
    </div>
    <div class="asphalt-examples__list">
      <?php foreach ( $academia_examples as $academia_member ) : ?>
      <figure class="quote-card">
        <blockquote class="quote-card__quote">
          <?php echo wp_kses_post( $academia_member['quote'] ); ?>
        </blockquote>
        <figcaption class="quote-card__cite"><?php
			academia_picture(
				array(
					'slug'      => $academia_member['photo_slug'],
					'alt'       => $academia_member['alt'],
					'class'     => 'quote-card__avatar',
					'sizes'     => '64px',
					'width'     => 128,
					'height'    => 128,
					'widths'    => array( 96, 128 ),
					'src_width' => 128,
					'override'  => $academia_member['foto'] ?? null,
				)
			);
		?><span class="quote-card__who"><span class="quote-card__name"><?php echo esc_html( $academia_member['name'] ); ?></span><span class="quote-card__caption"><?php echo esc_html( $academia_member['caption'] ); ?></span></span></figcaption>
      </figure>
      <?php endforeach; ?>
    </div>
    <?php if ( academia_field( 'examples_link' ) ) : ?>
    <a class="link-arrow" href="<?php echo esc_url( academia_page_url( 'comunitate' ) ); ?>"><?php academia_text('examples_link'); ?> <?php academia_icon( 'arrow-long', 'icon link-arrow__icon' ); ?></a>
    <?php endif; ?>
  </div>
</section>
<?php endif; ?>

<?php if ( academia_section_on( 'steps' ) ) : ?>
<!-- 4. PROCESUL -->
<section class="section bg-dark torn-top" id="cum-lucram" aria-labelledby="steps-h">
  <div class="container">
    <div class="section__head">
      <p class="section-label"><?php academia_text('steps_label'); ?></p>
      <h2 id="steps-h"><?php academia_text('steps_title'); ?></h2>
    </div>
    <ol class="steps">
      <?php foreach ( academia_rows('steps') as $academia_i => $academia_step ) : ?>
      <li class="step"><span class="step__num" aria-hidden="true"><?php echo esc_html( $academia_i + 1 ); ?></span><h3 class="step__title"><?php echo esc_html( $academia_step['title'] ?? '' ); ?></h3><p class="step__text"><?php echo esc_html( $academia_step['text'] ?? '' ); ?></p></li>
      <?php endforeach; ?>
    </ol>
    <div class="cta-row">
      <a class="btn btn--primary btn--arrow" href="<?php echo esc_url( academia_page_url( 'contact', array( 'drum' => 'obiectiv' ) ) ); ?>"><span class="btn__label"><?php academia_text('steps_cta'); ?></span><?php academia_icon( 'arrow-long' ); ?></a>
    </div>
  </div>
</section>
<?php endif; ?>

<?php if ( academia_section_on( 'plans' ) ) : ?>
<!-- 5. PLANURI RELEVANTE -->
<section class="section bg-paper torn-top" id="planuri" aria-labelledby="plans-h">
  <div class="container">
    <div class="section__head">
      <p class="section-label"><?php academia_text('plans_label'); ?></p>
      <h2 id="plans-h"><?php academia_text('plans_title'); ?></h2>
    </div>
    <?php
		get_template_part(
			'template-parts/price-cards',
			null,
			array(
				'slugs' => (array) academia_field( 'plans_shown' ),
				'drum'  => 'obiectiv',
			)
		);
	?>
  </div>
</section>
<?php endif; ?>

<?php if ( academia_section_on( 'faq' ) ) : ?>
<!-- 6. FAQ -->
<section class="section bg-paper-alt torn-top" id="faq" aria-labelledby="faq-h">
  <div class="container">
    <div class="section__head">
      <p class="section-label"><?php academia_text('faq_label'); ?></p>
      <h2 id="faq-h"><?php academia_text('faq_title'); ?></h2>
    </div>
    <div class="faq" data-faq data-single>
      <?php foreach ( academia_rows('faq') as $academia_j => $academia_qa ) : ?>
      <details class="faq__item"<?php echo 0 === $academia_j ? ' open' : ''; ?>><summary class="faq__q"><?php echo esc_html( $academia_qa['question'] ?? '' ); ?></summary><div class="faq__a"><p><?php echo wp_kses( $academia_qa['answer'] ?? '', array(
        'span' => array( 'class' => array() ),
        'a'    => array(
          'href'   => array(),
          'rel'    => array(),
          'target' => array(),
          'class'  => array(),
        ),
      ) ); ?></p></div></details>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php if ( academia_field( 'plans_intro' ) ) : ?>
<!-- Recomandarea de plan, deasupra CTA-ului final -->
<section class="section bg-paper torn-top asphalt-plan-pointer" aria-label="Planuri de antrenament">
  <div class="container">
    <p><?php academia_text('plans_intro'); ?></p>
    <?php if ( academia_field( 'plans_link' ) ) : ?>
    <a class="link-arrow" href="<?php echo esc_url( academia_page_url( 'planuri-de-antrenament' ) ); ?>"><?php academia_text('plans_link'); ?> <?php academia_icon( 'arrow-long', 'icon link-arrow__icon' ); ?></a>
    <?php endif; ?>
  </div>
</section>
<?php endif; ?>

<?php if ( academia_section_on( 'final' ) ) : ?>
<!-- 7. CTA FINAL -->
<section class="cta-band bg-coal torn-top" aria-labelledby="final-h">
  <div class="container cta-band__inner">
    <div>
      <p class="section-label"><?php academia_text('final_label'); ?></p>
      <h2 id="final-h"><?php academia_text('final_title'); ?></h2>
    </div>
    <div class="cta-band__actions">
      <a class="btn btn--primary btn--arrow" href="<?php echo esc_url( academia_page_url( 'contact', array( 'drum' => 'obiectiv' ) ) ); ?>"><span class="btn__label"><?php academia_text('final_cta'); ?></span><?php academia_icon( 'arrow-long' ); ?></a>
    </div>
  </div>
</section>
<?php endif; ?>

<?php
get_footer();
