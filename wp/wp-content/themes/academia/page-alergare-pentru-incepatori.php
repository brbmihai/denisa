<?php
/**
 * Alergare pentru începători.
 *
 * Șablon static, cu text editabil prin câmpurile din inc/fields/incepatori.php.
 * Fiecare helper are fallback-ul exact din site-nou/htdocs/alergare-pentru-incepatori.html,
 * ca pagina să randeze identic cu baza de date golită sau cu SCF dezactivat.
 *
 * Tariful vechi BEGINNERS (250 lei) rămâne în afara site-ului. FAQ-ul poate
 * spune că planurile pornesc de la 350 lei/lună și leagă pagina de planuri.
 *
 * get_header() a deschis deja <main id="main">; get_footer() îl închide.
 *
 * @package academia
 */

get_header();
?>

  <?php if ( academia_section_on( 'hero' ) ) : ?>
  <!-- HERO -->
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
  <!-- FRICILE TALE SUNT NORMALE -->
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
  <!-- OBIECTIVE POSIBILE -->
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
            'widths'    => array( 420, 440, 628, 640, 680, 800 ),
            'src_width' => 628,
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
  <!-- PRIMII PAȘI -->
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
  <!-- CE SE SCHIMBĂ -->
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
            'widths'    => array( 420, 440, 628, 640, 680, 800 ),
            'src_width' => 628,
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
  <!-- O POVESTE REALĂ -->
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
        <figcaption class="quote-card__cite"><?php
        academia_picture( array(
            'slug'      => 'comunitate-adina',
            'alt'       => academia_field('story_avatar_alt'),
            'sizes'     => '72px',
            'width'     => 128,
            'height'    => 128,
            'class'     => 'quote-card__avatar',
            'widths'    => array( 96, 128 ),
            'src_width' => 128,
            'override'  => academia_field('story_avatar_img'),
        ) );
        ?><span class="quote-card__who"><span class="quote-card__name"><?php academia_text('story_name'); ?></span><span class="quote-card__caption"><?php academia_text('story_caption'); ?></span></span></figcaption>
      </figure>
    </div>
  </section>
  <?php endif; ?>

  <?php if ( academia_section_on( 'faq' ) ) : ?>
  <!-- FAQ -->
  <section class="section bg-paper" aria-labelledby="faq-title">
    <div class="container">
      <div class="section__head">
        <p class="section-label"><?php academia_text('faq_label'); ?></p>
        <h2 id="faq-title"><?php academia_text('faq_title'); ?></h2>
      </div>
      <div class="faq" data-faq>
        <?php
        foreach ( academia_rows('faq') as $academia_faq_item ) :
            $academia_faq_answer = str_replace(
                'planuri-de-antrenament.html',
                esc_url( academia_page_url( 'planuri-de-antrenament' ) ),
                $academia_faq_item['answer']
            );
        ?>
        <details class="faq__item">
          <summary class="faq__q"><?php echo esc_html( $academia_faq_item['question'] ); ?></summary>
          <div class="faq__a"><p><?php echo wp_kses( $academia_faq_answer, array( 'span' => array( 'class' => array() ), 'strong' => array(), 'em' => array(), 'br' => array(), 'a' => array( 'href' => array(), 'rel' => array(), 'target' => array() ) ) ); ?></p></div>
        </details>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <?php if ( academia_section_on( 'cta' ) ) : ?>
  <!-- CTA FINAL -->
  <section class="cta-band bg-coal torn-top" aria-labelledby="cta-final-title">
    <div class="container cta-band__inner">
      <div>
        <p class="section-label"><?php academia_text('cta_label'); ?></p>
        <h2 id="cta-final-title"><?php academia_text('cta_title'); ?></h2>
      </div>
      <div class="cta-band__actions">
        <a class="btn btn--primary btn--arrow" href="<?php echo esc_url( academia_page_url( 'contact', array( 'drum' => 'incepator' ) ) ); ?>"><?php academia_text('cta_button_label'); ?> <?php academia_icon( 'arrow-long' ); ?></a>
      </div>
    </div>
  </section>
  <?php endif; ?>

<?php
get_footer();
