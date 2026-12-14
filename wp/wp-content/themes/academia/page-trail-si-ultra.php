<?php
/**
 * Trail și ultra.
 *
 * Textele vin din câmpurile din inc/fields/trail.php. header.php deschide
 * <main id="main">, footer.php îl închide; secțiunile sunt copii direcți ai
 * lui <main>, cum cere reveal.js.
 *
 * @package academia
 */

get_header();
?>

<?php if ( academia_section_on( 'hero' ) ) : ?>
<?php /* 1. HERO */ ?>
<section class="hero hero--trail bg-coal" aria-labelledby="hero-h">
  <?php
	academia_picture(
		array(
			'slug'      => 'hero-trail',
			'class'     => 'hero__bg',
			'alt'       => academia_field('hero_alt'),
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
      <p class="lead"><?php academia_text('hero_lead'); ?></p>
    </div>
    <div class="hero__action">
      <a class="btn btn--primary btn--arrow" href="<?php echo esc_url( academia_page_url( 'contact', array( 'drum' => 'trail' ) ) ); ?>"><span class="btn__label"><?php academia_text('hero_cta'); ?></span><?php academia_icon( 'arrow-long' ); ?></a>
      <p class="hero__trust"><span><?php academia_text('hero_trust'); ?></span></p>
    </div>
  </div>
</section>
<?php endif; ?>

<?php if ( academia_section_on( 'goals' ) ) : ?>
<?php /* 2. OBIECTIVUL TĂU */ ?>
<section class="trail-goals bg-paper-alt torn-top section--sm" aria-labelledby="goals-h">
  <div class="container">
    <div class="section__head">
      <h2 id="goals-h"><?php academia_text('goals_title'); ?></h2>
    </div>
    <ul class="trail-goals__list">
      <?php
		foreach ( academia_rows('goals') as $goal
		) :
		?>
      <li class="trail-goals__item"><p><?php echo esc_html( $goal['text'] ); ?></p></li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>
<?php endif; ?>

<?php if ( academia_section_on( 'demands' ) ) : ?>
<?php /* 3. CE CERE CU ADEVĂRAT ALERGAREA MONTANĂ */ ?>
<section class="trail-demands bg-paper torn-top section" aria-labelledby="demands-h">
  <div class="container">
    <div class="section__head">
      <p class="section-label"><?php academia_text('demands_label'); ?></p>
      <h2 id="demands-h"><?php academia_text('demands_title'); ?></h2>
      <p><?php academia_text('demands_intro'); ?></p>
    </div>
    <div class="trail-demands__grid">
      <div class="photo-pair trail-demands__photos">
        <figure class="polaroid">
          <?php
			academia_picture(
				array(
					'slug'      => 'trail-suport-urcare',
					'alt'       => academia_field('demands_photo_1_alt'),
					'sizes'     => '(min-width: 64em) 400px, (min-width: 40em) 42vw, 80vw',
					'width'     => 800,
					'height'    => 600,
					'widths'    => array( 400, 640, 800 ),
					'src_width' => 640,
					'override'  => academia_field('demands_photo_1'),
				)
			);
			?>
        </figure>
        <figure class="polaroid">
          <?php
			academia_picture(
				array(
					'slug'      => 'trail-suport-coborare',
					'alt'       => academia_field('demands_photo_2_alt'),
					'sizes'     => '(min-width: 64em) 400px, (min-width: 40em) 42vw, 80vw',
					'width'     => 800,
					'height'    => 600,
					'widths'    => array( 400, 640, 800 ),
					'src_width' => 640,
					'override'  => academia_field('demands_photo_2'),
				)
			);
			?>
        </figure>
      </div>
      <ul class="benefits trail-demands__list">
        <?php
			foreach ( academia_rows('demands') as $benefit
			) :
			?>
        <li class="benefit"><h3><?php echo esc_html( $benefit['title'] ); ?></h3><p><?php echo esc_html( $benefit['text'] ); ?></p></li>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>
</section>
<?php endif; ?>

<?php if ( academia_section_on( 'steps' ) ) : ?>
<?php /* 4. CUM FUNCȚIONEAZĂ PREGĂTIREA */ ?>
<section class="trail-steps bg-paper-alt torn-top section" id="programs" aria-labelledby="steps-h">
  <div class="container">
    <div class="section__head">
      <h2 id="steps-h"><?php academia_text('steps_title'); ?></h2>
    </div>
    <ol class="steps">
      <?php
		foreach ( academia_rows('steps') as $i => $step
		) :
		?>
      <li class="step"><span class="step__num" aria-hidden="true"><?php echo esc_html( $i + 1 ); ?></span><h3 class="step__title"><?php echo esc_html( $step['title'] ); ?></h3><p class="step__text"><?php echo esc_html( $step['text'] ); ?></p></li>
      <?php endforeach; ?>
    </ol>
    <div class="cta-row">
      <a class="btn btn--primary btn--arrow" href="<?php echo esc_url( academia_page_url( 'contact', array( 'drum' => 'trail' ) ) ); ?>"><span class="btn__label"><?php academia_text('steps_cta'); ?></span><?php academia_icon( 'arrow-long' ); ?></a>
      <?php if ( academia_field( 'steps_cta_note' ) ) : ?>
      <span class="small muted"><?php academia_text('steps_cta_note'); ?></span>
      <?php endif; ?>
    </div>
    <div class="inline-cta trail-plan-pointer">
      <p><?php academia_text('plan_pointer_text'); ?></p>
      <a class="link-arrow link-arrow--light" href="<?php echo esc_url( academia_page_url( 'planuri-de-antrenament' ) ); ?>"><?php academia_text('plan_pointer_link'); ?> <?php academia_icon( 'arrow-long', 'icon link-arrow__icon' ); ?></a>
    </div>
  </div>
</section>
<?php endif; ?>

<?php if ( academia_section_on( 'story' ) ) : ?>
<?php /* 5. O POVESTE REALĂ */ ?>
<section class="trail-story-section bg-dark torn-top section" aria-labelledby="story-h">
  <div class="container">
    <div class="section__head">
      <h2 id="story-h"><?php academia_text('story_title'); ?></h2>
    </div>
    <figure class="quote-card quote-card--featured trail-story">
      <blockquote class="quote-card__quote">
        <?php
			foreach ( academia_rows('story_quote') as $paragraph
			) :
			?>
        <p><?php echo esc_html( $paragraph['text'] ); ?></p>
        <?php endforeach; ?>
      </blockquote>
    <?php get_template_part( 'template-parts/quote-cite', null, array( 'slug' => 'comunitate-laurentiu' ) ); ?>
    </figure>
  </div>
</section>
<?php endif; ?>

<?php if ( academia_section_on( 'faq' ) ) : ?>
<?php /* 6. FAQ */ ?>
<?php get_template_part( 'template-parts/faq', null, array( 'section_class' => 'trail-faq bg-paper-alt torn-top section' ) ); ?>
<?php endif; ?>

<?php if ( academia_section_on( 'final' ) ) : ?>
<?php /* 7. CTA FINAL */ ?>
<?php
get_template_part(
	'template-parts/cta-band',
	null,
	array(
		'drum' => 'trail',
		'bg'   => 'bg-dark',
	)
);
?>
<?php endif; ?>

<?php
get_footer();
