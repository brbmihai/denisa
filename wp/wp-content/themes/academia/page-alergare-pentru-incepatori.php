<?php
/**
 * Alergare pentru începători.
 *
 * Textele vin din câmpurile din inc/fields/incepatori.php. header.php deschide
 * <main id="main">, footer.php îl închide; secțiunile sunt copii direcți ai
 * lui <main>, cum cere reveal.js.
 *
 * Tariful vechi BEGINNERS (250 lei) rămâne în afara site-ului. FAQ-ul poate
 * spune că planurile pornesc de la 350 lei/lună și leagă pagina de planuri.
 *
 * @package academia
 */

get_header();
?>

  <?php if ( academia_section_on( 'hero' ) ) : ?>
  <?php /* HERO */ ?>
  <section class="hero hero--incepatori bg-coal" aria-labelledby="hero-h">
    <?php
    academia_picture( array(
        'slug'      => 'hero-incepatori',
        'alt'       => academia_field('hero_alt'),
        'class'     => 'hero__bg',
        'sizes'     => '100vw',
        'width'     => 1280,
        'height'    => 720,
        'widths'    => array( 800, 1280 ),
        'src_width' => 1280,
        'lcp'       => true,
        'override'  => academia_field('hero_photo'),
    ) );
    ?>
    <div class="hero__shade"></div>
    <div class="hero__inner container">
      <div class="hero__copy">
        <p class="hand hand--orange hero__eyebrow"><?php academia_text('hero_eyebrow'); ?></p>
        <h1 id="hero-h"><?php academia_text('hero_title'); ?></h1>
        <p class="lead"><?php academia_rich('hero_lead'); ?></p>
      </div>
      <div class="hero__action">
        <a class="btn btn--primary btn--arrow" href="<?php echo esc_url( academia_page_url( 'contact', array( 'drum' => 'incepator' ) ) ); ?>"><span class="btn__label"><?php academia_text('hero_cta_label'); ?></span><?php academia_icon( 'arrow-long' ); ?></a>
        <p class="hero__trust"><span><?php academia_text('hero_trust'); ?></span></p>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <?php if ( academia_section_on( 'fears' ) ) : ?>
  <?php /* FRICILE TALE SUNT NORMALE */ ?>
  <section class="section bg-paper torn-top" aria-labelledby="fears-title">
    <div class="container">
      <div class="section__head">
        <?php if ( academia_field( 'fears_label' ) ) : ?>
        <p class="section-label"><?php academia_text('fears_label'); ?></p>
        <?php endif; ?>
        <h2 id="fears-title"><?php academia_text('fears_title'); ?></h2>
      </div>
      <ul class="fear-list">
        <?php
        foreach ( academia_rows('fears') as $fear ) :
        ?>
        <li class="fear">
          <p class="fear__quote"><?php echo esc_html( $fear['quote'] ); ?></p>
          <p class="fear__answer"><?php echo esc_html( $fear['answer'] ); ?></p>
        </li>
        <?php endforeach; ?>
      </ul>
    </div>
  </section>
  <?php endif; ?>

  <?php if ( academia_section_on( 'goals' ) ) : ?>
  <?php /* OBIECTIVE POSIBILE */ ?>
  <section class="section bg-paper-alt" aria-labelledby="goals-title">
    <div class="container split">
      <figure class="split__media">
        <?php
        academia_picture( array(
            'slug'      => 'incepatori-suport-incurajare',
            'alt'       => academia_field('goals_alt'),
            'sizes'     => '(min-width: 48em) 420px, 87vw',
            'width'     => 800,
            'height'    => 1000,
            'widths'    => array( 420, 640, 800 ),
            'src_width' => 640,
            'override'  => academia_field('goals_photo'),
        ) );
        ?>
      </figure>
      <div class="goal-intro">
        <div class="section__head">
          <p class="section-label"><?php academia_text('goals_label'); ?></p>
          <h2 id="goals-title"><?php academia_text('goals_title'); ?></h2>
        </div>
        <ul class="offer__list">
          <?php
          foreach ( academia_rows('goals') as $goal ) :
          ?>
          <li class="offer__item"><?php echo esc_html( $goal['item'] ?? '' ); ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <?php if ( academia_section_on( 'steps' ) ) : ?>
  <?php /* PRIMII PAȘI */ ?>
  <section class="section bg-forest torn-top" aria-labelledby="steps-title">
    <div class="container container--narrow">
      <div class="section__head center">
        <p class="section-label"><?php academia_text('steps_label'); ?></p>
        <h2 id="steps-title"><?php academia_text('steps_title'); ?></h2>
      </div>
      <ol class="steps">
        <?php
        $academia_step_num = 0;
        foreach ( academia_rows('steps') as $step ) :
            $academia_step_num++;
        ?>
        <li class="step">
          <span class="step__num" aria-hidden="true"><?php echo (int) $academia_step_num; ?></span>
          <h3 class="step__title"><?php echo esc_html( $step['title'] ); ?></h3>
          <p class="step__text"><?php echo esc_html( $step['text'] ); ?></p>
        </li>
        <?php endforeach; ?>
      </ol>
      <div class="cta-row center">
        <a class="btn btn--primary btn--arrow" href="<?php echo esc_url( academia_page_url( 'contact', array( 'drum' => 'incepator' ) ) ); ?>"><?php academia_text('steps_cta_label'); ?> <?php academia_icon( 'arrow-long' ); ?></a>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <?php if ( academia_section_on( 'change' ) ) : ?>
  <?php /* CE SE SCHIMBĂ */ ?>
  <section class="section bg-paper" aria-labelledby="change-title">
    <div class="container split split--media-right">
      <figure class="split__media">
        <?php
        academia_picture( array(
            'slug'      => 'incepatori-suport-grup',
            'alt'       => academia_field('change_alt'),
            'sizes'     => '(min-width: 48em) 420px, 87vw',
            'width'     => 800,
            'height'    => 1000,
            'widths'    => array( 420, 640, 800 ),
            'src_width' => 640,
            'override'  => academia_field('change_photo'),
        ) );
        ?>
      </figure>
      <div class="split__body">
        <div class="section__head">
          <p class="section-label"><?php academia_text('change_label'); ?></p>
          <h2 id="change-title"><?php academia_text('change_title'); ?></h2>
        </div>
        <p><?php academia_rich('change_text'); ?></p>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <?php if ( academia_section_on( 'story' ) ) : ?>
  <?php /* O POVESTE REALĂ */ ?>
  <section class="section section--lg bg-coal torn-top story-band" aria-labelledby="story-title">
    <div class="container container--narrow">
      <div class="section__head">
        <p class="section-label"><?php academia_text('story_label'); ?></p>
        <h2 id="story-title"><?php academia_text('story_title'); ?></h2>
      </div>
      <figure class="quote-card quote-card--featured">
        <blockquote class="quote-card__quote">
          <p><?php echo wp_kses_post( academia_field('story_p1') ); ?></p>
          <p><?php echo wp_kses_post( academia_field('story_p2') ); ?></p>
          <p><?php echo wp_kses_post( academia_field('story_p3') ); ?></p>
        </blockquote>
        <?php get_template_part( 'template-parts/quote-cite', null, array( 'slug' => 'comunitate-adina' ) ); ?>
      </figure>
    </div>
  </section>
  <?php endif; ?>

  <?php if ( academia_section_on( 'faq' ) ) : ?>
  <?php /* FAQ */ ?>
  <?php
	get_template_part(
		'template-parts/faq',
		null,
		array(
			'section_class' => 'section bg-paper',
			'section_id'    => '',
			'heading_id'    => 'faq-title',
			'single'        => false,
		)
	);
	?>
  <?php endif; ?>

  <?php if ( academia_section_on( 'cta' ) ) : ?>
  <?php /* CTA FINAL */ ?>
  <?php
	get_template_part(
		'template-parts/cta-band',
		null,
		array(
			'prefix'     => 'cta',
			'cta'        => 'cta_button_label',
			'drum'       => 'incepator',
			'heading_id' => 'cta-final-title',
		)
	);
	?>
  <?php endif; ?>

<?php
get_footer();
