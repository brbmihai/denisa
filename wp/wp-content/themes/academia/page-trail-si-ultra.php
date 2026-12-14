<?php
/**
 * Trail și ultra.
 *
 * Portat verbatim din site-nou/htdocs/trail-si-ultra.html. header.php și
 * footer.php deschid/închid deja <main id="main">; acest șablon conține doar
 * secțiunile, copii direcți ai lui <main> (cerință reveal.js).
 *
 * @package academia
 */

get_header();
?>

<?php if ( academia_section_on( 'hero' ) ) : ?>
<!-- 1. HERO -->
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
<!-- 2. OBIECTIVUL TĂU -->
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
<!-- 3. CE CERE CU ADEVĂRAT ALERGAREA MONTANĂ -->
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
					'widths'    => array( 400, 480, 600, 640, 800 ),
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
					'widths'    => array( 400, 480, 600, 640, 800 ),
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
<!-- 4. CUM FUNCȚIONEAZĂ PREGĂTIREA -->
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
<!-- 5. O POVESTE REALĂ -->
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
    <figcaption class="quote-card__cite"><?php
		academia_picture(
			array(
				'slug'      => 'comunitate-laurentiu',
				'alt'       => academia_field('story_avatar_alt'),
				'sizes'     => '72px',
				'width'     => 128,
				'height'    => 128,
				'class'     => 'quote-card__avatar',
				'widths'    => array( 96, 128 ),
				'src_width' => 128,
				'override'  => academia_field('story_avatar_img'),
			)
		);
	?><span class="quote-card__who"><span class="quote-card__name"><?php academia_text('story_name'); ?></span><span class="quote-card__caption"><?php academia_text('story_caption'); ?></span></span></figcaption>
    </figure>
  </div>
</section>
<?php endif; ?>

<?php if ( academia_section_on( 'faq' ) ) : ?>
<!-- 6. FAQ -->
<section class="trail-faq bg-paper-alt torn-top section" id="faq" aria-labelledby="faq-h">
  <div class="container">
    <div class="section__head">
      <p class="section-label"><?php academia_text('faq_label'); ?></p>
      <h2 id="faq-h"><?php academia_text('faq_title'); ?></h2>
    </div>
    <div class="faq" data-faq data-single>
      <?php
		foreach ( academia_rows('faq') as $i => $item
		) :
		?>
      <details class="faq__item"<?php echo 0 === $i ? ' open' : ''; ?>><summary class="faq__q"><?php echo esc_html( $item['question'] ); ?></summary><div class="faq__a"><p><?php echo wp_kses( $item['answer'], array( 'span' => array( 'class' => array() ) ) ); ?></p></div></details>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php if ( academia_section_on( 'final' ) ) : ?>
<!-- 7. CTA FINAL -->
<section class="cta-band bg-dark torn-top" aria-labelledby="final-h">
  <div class="container cta-band__inner">
    <div>
      <p class="section-label"><?php academia_text('final_label'); ?></p>
      <h2 id="final-h"><?php academia_text('final_title'); ?></h2>
    </div>
    <div class="cta-band__actions">
      <a class="btn btn--primary btn--arrow" href="<?php echo esc_url( academia_page_url( 'contact', array( 'drum' => 'trail' ) ) ); ?>"><span class="btn__label"><?php academia_text('final_cta'); ?></span><?php academia_icon( 'arrow-long' ); ?></a>
    </div>
  </div>
</section>
<?php endif; ?>

<?php
get_footer();
