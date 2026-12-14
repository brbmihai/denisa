<?php
/**
 * Planuri de antrenament.
 *
 * Textele vin din câmpurile din inc/fields/planuri.php. header.php deschide
 * <main id="main">, footer.php îl închide; secțiunile sunt copii direcți ai
 * lui <main>, cum cere reveal.js.
 *
 * @package academia
 */

get_header();

?>

<?php if ( academia_section_on( 'hero' ) ) : ?>
<?php /* 1. HERO */ ?>
<section class="plans-hero bg-coal" aria-labelledby="hero-h">
  <div class="container plans-hero__inner">
    <h1 id="hero-h"><?php academia_text('hero_title'); ?></h1>
    <p class="lead"><?php academia_text('hero_lead'); ?></p>
  </div>
</section>
<?php endif; ?>

<?php if ( academia_section_on( 'pricing' ) ) : ?>
<?php /* 2. CARDURILE DE PLAN */ ?>
<section class="plans-pricing bg-paper torn-top section" id="planuri"<?php echo academia_field( 'pricing_title' ) ? ' aria-labelledby="pricing-h"' : ''; ?>>
  <div class="container">
    <?php if ( academia_field( 'pricing_label' ) || academia_field( 'pricing_title' ) ) : ?>
    <div class="section__head">
      <?php if ( academia_field( 'pricing_label' ) ) : ?>
      <p class="section-label"><?php academia_text('pricing_label'); ?></p>
      <?php endif; ?>
      <?php if ( academia_field( 'pricing_title' ) ) : ?>
      <h2 id="pricing-h"><?php academia_text('pricing_title'); ?></h2>
      <?php endif; ?>
    </div>
    <?php endif; ?>
    <?php if ( academia_field( 'pricing_note_1' ) ) : ?>
    <p class="plans-common__note"><?php academia_rich('pricing_note_1'); ?></p>
    <?php endif; ?>

    <?php get_template_part( 'template-parts/price-cards' ); ?>
  </div>
</section>
<?php endif; ?>

<?php if ( academia_section_on( 'included' ) ) : ?>
<?php /* 3. CE PRIMEȘTI ÎN FIECARE PLAN */ ?>
<section class="bg-paper-alt torn-top section" id="ce-include" aria-labelledby="included-h">
  <div class="container">
    <div class="section__head">
      <p class="section-label"><?php academia_text('included_label'); ?></p>
      <h2 id="included-h"><?php academia_text('included_title'); ?></h2>
      <?php if ( academia_field( 'included_intro' ) ) : ?>
      <p><?php academia_text('included_intro'); ?></p>
      <?php endif; ?>
    </div>
    <div class="benefits">
      <?php foreach ( academia_rows('benefits') as $academia_benefit ) : ?>
      <div class="benefit"><h3><?php echo esc_html( $academia_benefit['benefit_title'] ?? '' ); ?></h3></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php if ( academia_section_on( 'story' ) ) : ?>
<?php /* 3b. O POVESTE REALĂ */ ?>
<section class="section bg-paper torn-top" aria-labelledby="story-h">
  <div class="container container--narrow">
    <div class="section__head">
      <p class="section-label"><?php academia_text('story_label'); ?></p>
      <h2 id="story-h"><?php academia_text('story_title'); ?></h2>
    </div>
    <figure class="quote-card quote-card--featured">
      <blockquote class="quote-card__quote">
        <p><?php academia_text('story_quote'); ?></p>
      </blockquote>
      <?php get_template_part( 'template-parts/quote-cite', null, array( 'slug' => 'comunitate-andrada' ) ); ?>
    </figure>
  </div>
</section>
<?php endif; ?>

<?php if ( academia_section_on( 'steps' ) ) : ?>
<?php /* 4. CUM LUCRĂM ÎMPREUNĂ */ ?>
<section class="section bg-dark torn-top" id="cum-lucram" aria-labelledby="steps-h">
  <div class="container">
    <div class="section__head">
      <p class="section-label"><?php academia_text('steps_label'); ?></p>
      <h2 id="steps-h"><?php academia_text('steps_title'); ?></h2>
    </div>
    <ol class="steps">
      <?php foreach ( academia_rows('steps') as $academia_i => $academia_step ) : ?>
      <li class="step"><span class="step__num" aria-hidden="true"><?php echo esc_html( $academia_i + 1 ); ?></span><h3 class="step__title"><?php echo esc_html( $academia_step['step_title'] ?? '' ); ?></h3><p class="step__text"><?php echo esc_html( $academia_step['step_text'] ?? '' ); ?></p></li>
      <?php endforeach; ?>
    </ol>
    <div class="cta-row">
      <a class="btn btn--primary btn--arrow" href="<?php echo esc_url( academia_page_url( 'contact' ) ); ?>"><span class="btn__label"><?php academia_text('steps_cta_label'); ?></span><?php academia_icon( 'arrow-long' ); ?></a>
    </div>
  </div>
</section>
<?php endif; ?>

<?php if ( academia_section_on( 'garantie' ) ) : ?>
<?php /* 5. GARANȚIE */ ?>
<section class="section--sm bg-paper torn-top" id="garantie" aria-labelledby="garantie-h">
  <div class="container">
    <div class="section__head">
      <p class="section-label"><?php academia_text('garantie_label'); ?></p>
      <h2 id="garantie-h"><?php academia_text('garantie_title'); ?></h2>
    </div>
    <p class="pricing__guarantee"><span><?php academia_text('garantie_text'); ?></span></p>
  </div>
</section>
<?php endif; ?>

<?php if ( academia_section_on( 'faq' ) ) : ?>
<?php /* 6. FAQ */ ?>
<?php
get_template_part(
	'template-parts/faq',
	null,
	array(
		'question' => 'faq_question',
		'answer'   => 'faq_answer',
	)
);
?>
<?php endif; ?>

<?php if ( academia_section_on( 'final' ) ) : ?>
<?php /* 7. CTA FINAL */ ?>
<?php get_template_part( 'template-parts/cta-band', null, array( 'cta' => 'final_cta_label' ) ); ?>
<?php endif; ?>

<?php
get_footer();
