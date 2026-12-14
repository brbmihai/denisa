<?php
/**
 * Prima pagină (Acasă).
 *
 * Secțiunile sunt copii DIRECȚI ai <main> (deschis de header.php, închis de
 * footer.php) - reveal.js cere exact asta. Fiecare bloc e portat verbatim din
 * site-nou/htdocs/index.html, cu textul/imaginile înlocuite prin câmpurile din
 * inc/fields/home.php. Fallback-urile de mai jos sunt textul exact din static.
 *
 * @package academia
 */

get_header();

$hero_photo      = academia_field('hero_photo');
$goal_photo      = academia_field('goal_photo');
$community_photo = academia_field('community_photo');

$path_targets = array(
	'alergare-pentru-incepatori' => 'alergare-pentru-incepatori',
	'alergare-pe-asfalt'         => 'alergare-pe-asfalt',
	'planuri-de-antrenament'     => 'planuri-de-antrenament',
	'trail-si-ultra'             => 'trail-si-ultra',
);

?>

<?php if ( academia_section_on( 'hero' ) ) : ?>
<!-- 1. HERO - banner unic, același template pe toate paginile cu fotografie -->
<section class="hero hero--home bg-coal" aria-labelledby="hero-h">
	<?php
	academia_picture(
		array(
			'slug'      => 'hero-home',
			'alt'       => academia_field('hero_alt'),
			'class'     => 'hero__bg',
			'sizes'     => '100vw',
			'width'     => 1280,
			'height'    => 720,
			'widths'    => array( 800, 1280 ),
			'src_width' => 1280,
			'lcp'       => true,
			'override'  => $hero_photo,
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
      <a class="btn btn--primary btn--arrow" href="<?php echo esc_url( academia_page_url( 'contact' ) ); ?>"><span class="btn__label"><?php academia_text('hero_cta'); ?></span><?php academia_icon( 'arrow-long' ); ?></a>
      <p class="hero__trust"><span><?php academia_text('hero_trust'); ?></span></p>
    </div>
  </div>
</section>
<?php endif; ?>

<?php if ( academia_section_on( 'numbers' ) ) : ?>
<!-- 2. CIFRE / DOVEZI RAPIDE -->
<section class="home-numbers bg-paper-alt torn-top section--sm" aria-labelledby="numbers-h">
  <div class="container container--narrow">
    <p class="section-label" id="numbers-h"><?php academia_text('numbers_label'); ?></p>
    <div class="stats stats--center">
		<?php
		foreach ( academia_rows('stats') as $stat ) :
			?>
      <div class="stat"><span class="stat__value"><?php echo wp_kses_post( $stat['value'] ); ?></span><span class="stat__label"><?php echo esc_html( $stat['label'] ); ?></span></div>
		<?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php if ( academia_section_on( 'goal' ) ) : ?>
<!-- 3. OBIECTIVUL TĂU (text & imagine) -->
<section class="home-goal bg-paper section--sm" id="academia" aria-labelledby="goal-h">
  <div class="container home-goal__grid">
    <div class="home-goal__copy">
      <div class="section__head">
        <p class="section-label"><?php academia_text('goal_label'); ?></p>
        <h2 id="goal-h"><?php academia_text('goal_title'); ?></h2>
		<?php if ( '' !== (string) academia_field( 'goal_intro' ) ) : ?>
        <p><?php academia_text( 'goal_intro' ); ?></p>
		<?php endif; ?>
      </div>
      <ul class="home-goal__list">
		<?php
		foreach ( academia_rows('goal_items') as $goal_item ) :
			?>
        <li class="home-goal__item"><span><strong><?php echo esc_html( $goal_item['title'] ); ?></strong><?php echo esc_html( $goal_item['text'] ); ?></span></li>
		<?php endforeach; ?>
      </ul>
      <p class="hand hand--orange home-goal__hand"><?php academia_text('goal_hand'); ?></p>
    </div>
    <figure class="home-goal__media">
		<?php
		academia_picture(
			array(
				'slug'      => 'atmosfera-munte-acasa',
				'alt'       => academia_field('goal_alt'),
				'sizes'     => '(min-width: 64em) 520px, 87vw',
				'width'     => 1040,
				'height'    => 585,
				'widths'    => array( 720, 1040 ),
				'src_width' => 720,
				'override'  => $goal_photo,
			)
		);
		?>
    </figure>
  </div>
</section>
<?php endif; ?>

<?php if ( academia_section_on( 'paths' ) ) : ?>
<!-- 4. ALEGE-ȚI DRUMUL -->
<section class="home-paths bg-paper-alt torn-top section" id="drumuri" aria-labelledby="paths-h">
  <div class="container">
    <div class="section__head">
      <p class="section-label"><?php academia_text('paths_label'); ?></p>
      <h2 id="paths-h"><?php academia_text('paths_title'); ?></h2>
    </div>
    <div class="paths">
		<?php
		foreach ( academia_rows('paths') as $path ) :
			$path_slug = isset( $path_targets[ $path['target'] ] ) ? $path_targets[ $path['target'] ] : 'planuri-de-antrenament';
			?>
      <article class="path-card"><h3><?php echo esc_html( $path['title'] ); ?></h3><p><?php echo esc_html( $path['text'] ); ?></p><a class="path-card__cta" href="<?php echo esc_url( academia_page_url( $path_slug ) ); ?>"><?php echo esc_html( $path['cta_label'] ); ?> <?php academia_icon( 'arrow-long' ); ?></a></article>
		<?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php if ( academia_section_on( 'coach' ) ) : ?>
<!-- 5. ANTRENOAREA (card repetabil: se pot adăuga alți antrenori în .coach-grid) -->
<section class="home-coach bg-coal torn-top torn-bottom torn--b section" id="antrenori" aria-labelledby="coach-h">
  <div class="container">
    <div class="section__head">
      <p class="section-label"><?php academia_text('coach_label'); ?></p>
      <h2 id="coach-h"><?php academia_text('coach_title'); ?></h2>
    </div>
    <div class="coach-grid">
		<?php
		foreach ( academia_rows('coaches') as $coach ) :
			$coach_photo_override = isset( $coach['photo'] ) ? $coach['photo'] : '';
			$coach_link_target    = isset( $coach['link_target'] ) && 'despre-denisa' === $coach['link_target'] ? 'despre-denisa' : 'despre-denisa';
			?>
      <article class="coach-card">
        <figure class="coach-card__photo">
			<?php
			academia_picture(
				array(
					'slug'      => 'denisa-portret-acasa',
					'alt'       => $coach['photo_alt'],
					'sizes'     => '(min-width: 48em) 360px, 240px',
					'width'     => 720,
					'height'    => 720,
					'widths'    => array( 360, 440, 720 ),
					'src_width' => 440,
					'override'  => $coach_photo_override,
				)
			);
			?>
        </figure>
        <div class="coach-card__body">
          <h3 class="coach-card__name"><?php echo esc_html( $coach['name'] ); ?></h3>
          <p class="coach-card__line"><?php echo esc_html( $coach['line'] ); ?></p>
          <p><?php echo esc_html( $coach['bio'] ); ?></p>
          <ul class="coach-card__creds">
			<?php foreach ( (array) $coach['credentials'] as $credential ) : ?>
            <li><span><?php echo esc_html( $credential['text'] ); ?></span></li>
			<?php endforeach; ?>
          </ul>
          <a class="link-arrow link-arrow--light" href="<?php echo esc_url( academia_page_url( $coach_link_target ) ); ?>"><?php echo esc_html( $coach['link_label'] ); ?> <?php academia_icon( 'arrow-long', 'icon link-arrow__icon' ); ?></a>
        </div>
      </article>
		<?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php if ( academia_section_on( 'steps' ) ) : ?>
<!-- 6. CUM FUNCȚIONEAZĂ -->
<section class="home-steps bg-paper section" id="cum-functioneaza" aria-labelledby="steps-h">
  <div class="container">
    <div class="section__head">
      <p class="section-label"><?php academia_text('steps_label'); ?></p>
      <h2 id="steps-h"><?php academia_text('steps_title'); ?></h2>
		<?php if ( '' !== (string) academia_field( 'steps_intro' ) ) : ?>
      <p><?php academia_text( 'steps_intro' ); ?></p>
		<?php endif; ?>
    </div>
    <ol class="steps">
		<?php
		$step_i = 0;
		foreach ( academia_rows('steps') as $step ) :
			++$step_i;
			?>
      <li class="step"><span class="step__num" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $step_i ) ); ?></span><h3 class="step__title"><?php echo esc_html( $step['title'] ); ?></h3><p class="step__text"><?php echo esc_html( $step['text'] ); ?></p></li>
		<?php endforeach; ?>
    </ol>
    <div class="cta-row home-cta-row">
      <a class="btn btn--primary btn--arrow" href="<?php echo esc_url( academia_page_url( 'contact' ) ); ?>"><span class="btn__label"><?php academia_text('steps_cta'); ?></span><?php academia_icon( 'arrow-long' ); ?></a>
      <span class="small muted"><?php academia_text('steps_note'); ?></span>
    </div>
  </div>
</section>
<?php endif; ?>

<?php if ( academia_section_on( 'offer' ) ) : ?>
<!-- 7. CE PRIMEȘTI + PLAN EXEMPLU -->
<section class="home-offer bg-paper-alt torn-top section" id="ce-primesti" aria-labelledby="offer-h">
  <div class="container home-offer__grid">
    <div class="offer">
      <span class="tape" aria-hidden="true"></span>
      <p class="section-label"><?php academia_text('offer_label'); ?></p>
      <h2 class="offer__title" id="offer-h"><?php academia_text('offer_title'); ?></h2>
      <ul class="offer__list">
		<?php
		foreach ( academia_rows('offer_items') as $offer_item ) :
			?>
        <li class="offer__item"><span><?php echo esc_html( $offer_item['title'] ); ?><small><?php echo esc_html( $offer_item['text'] ); ?></small></span></li>
		<?php endforeach; ?>
      </ul>
      <a class="btn btn--primary btn--arrow" href="<?php echo esc_url( academia_page_url( 'contact' ) ); ?>"><span class="btn__label"><?php academia_text('offer_cta'); ?></span><?php academia_icon( 'arrow-long' ); ?></a>
    </div>
    <div class="plan-sheet" role="group" aria-labelledby="plan-h">
      <span class="plan-sheet__coil" aria-hidden="true"></span>
      <p class="plan-sheet__badge"><?php academia_text('plan_badge'); ?></p>
      <h3 class="plan-sheet__title" id="plan-h"><?php academia_text('plan_title'); ?></h3>
      <p class="plan-sheet__meta"><?php academia_text('plan_meta'); ?></p>
      <ol class="plan-sheet__list"><?php
		foreach ( academia_rows('plan_rows') as $plan_row ) :
			$row_class = ! empty( $plan_row['is_rest'] ) ? ' is-rest' : '';
			?><li class="plan-sheet__row<?php echo esc_attr( $row_class ); ?>"><span class="plan-sheet__day"><?php echo esc_html( $plan_row['day'] ); ?></span><span class="plan-sheet__what"><?php echo esc_html( $plan_row['activity'] ); ?></span><span class="plan-sheet__dur"><?php echo esc_html( $plan_row['duration'] ); ?></span></li><?php
		endforeach;
		?></ol>
      <p class="plan-sheet__note"><?php academia_rich('plan_note'); ?></p>
    </div>
  </div>
</section>
<?php endif; ?>

<?php if ( academia_section_on( 'stories' ) ) : ?>
<!-- 8. POVEȘTILE ALERGĂTORILOR -->
<section class="home-stories bg-dark torn-top section" aria-labelledby="stories-h">
  <div class="container">
    <div class="section__head">
      <?php if ( academia_field( 'stories_label' ) ) : ?>
      <p class="section-label"><?php academia_text('stories_label'); ?></p>
      <?php endif; ?>
      <h2 id="stories-h"><?php academia_text('stories_title'); ?></h2>
      <?php if ( academia_field( 'stories_intro' ) ) : ?>
      <p><?php academia_text('stories_intro'); ?></p>
      <?php endif; ?>
    </div>
    <div class="story-grid story-grid--home">
		<?php
		// Citate VERBATIM - nu modifica (sursă: comunitate-alergatori/*.txt).
		foreach ( academia_rows('stories') as $story ) :
			$member = academia_community_member( $story['name'] );
			?>
        <article class="story-card">
          <div class="story-card__body">
            <blockquote class="story-card__quote"><p><?php echo esc_html( $story['quote'] ); ?></p></blockquote>
            <p class="story-card__meta">
              <?php
				if ( $member ) {
					academia_picture(
						array(
							'slug'      => $member['photo_slug'],
							'alt'       => '',
							'class'     => 'quote-card__avatar',
							'sizes'     => '48px',
							'width'     => 96,
							'height'    => 96,
							'widths'    => array( 96, 128 ),
							'src_width' => 96,
							'override'  => isset( $member['foto'] ) ? $member['foto'] : null,
						)
					);
				}
				?>
              <strong><?php echo esc_html( $story['name'] ); ?></strong>
            </p>
          </div>
        </article>
		<?php endforeach; ?>
    </div>
    <div class="cta-row home-cta-row">
      <a class="btn btn--primary btn--arrow" href="<?php echo esc_url( academia_page_url( 'contact' ) ); ?>"><span class="btn__label"><?php academia_text('stories_cta'); ?></span><?php academia_icon( 'arrow-long' ); ?></a>
      <a class="link-arrow link-arrow--light" href="<?php echo esc_url( academia_page_url( 'comunitate' ) ); ?>"><?php academia_text('stories_link_label'); ?> <?php academia_icon( 'arrow-long', 'icon link-arrow__icon' ); ?></a>
    </div>
  </div>
</section>
<?php endif; ?>

<?php if ( academia_section_on( 'community' ) ) : ?>
<!-- 9. COMUNITATEA -->
<section class="home-community bg-paper section" aria-labelledby="community-h">
  <div class="container">
    <div class="home-community__top">
      <div class="section__head">
        <p class="section-label"><?php academia_text('community_label'); ?></p>
        <h2 id="community-h"><?php academia_text('community_title'); ?></h2>
        <p><?php academia_rich('community_text'); ?></p>
      </div>
      <figure class="home-community__banner">
		<?php
		academia_picture(
			array(
				'slug'      => 'comunitate-banda-acasa',
				'alt'       => academia_field('community_alt'),
				'sizes'     => '(min-width: 48em) 640px, 87vw',
				'width'     => 1376,
				'height'    => 774,
				'widths'    => array( 640, 688, 1376 ),
				'src_width' => 640,
				'override'  => $community_photo,
			)
		);
		?>
      </figure>
    </div>
    <div class="cta-row home-cta-row">
      <a class="link-arrow link-arrow--accent" href="<?php echo esc_url( academia_page_url( 'comunitate' ) ); ?>"><?php academia_text('community_link_label'); ?> <?php academia_icon( 'arrow-long', 'icon link-arrow__icon' ); ?></a>
    </div>
  </div>
</section>
<?php endif; ?>

<?php if ( academia_section_on( 'price' ) ) : ?>
<!-- 10. PREȚ ȘI GARANȚIE -->
<section class="home-price bg-forest torn-top torn-bottom torn--c section" id="preturi" aria-labelledby="price-h">
  <div class="container home-price__grid">
    <div class="section__head">
      <?php if ( academia_field( 'price_label' ) ) : ?>
      <p class="section-label"><?php academia_text('price_label'); ?></p>
      <?php endif; ?>
      <h2 id="price-h"><?php academia_text('price_title'); ?></h2>
      <?php if ( academia_field( 'price_intro' ) ) : ?>
      <p><?php academia_text('price_intro'); ?></p>
      <?php endif; ?>
    </div>
    <div class="price-band">
      <p class="price-band__amount"><?php if ( academia_field( 'price_lead' ) ) : ?><span class="price-band__unit"><?php academia_text( 'price_lead' ); ?></span> <?php endif; ?><?php academia_text('price_amount'); ?> <span class="price-band__unit"><?php academia_text('price_unit'); ?></span></p>
			<?php if ( academia_field( 'price_from' ) ) : ?>
      <p class="small price-band__note"><?php academia_text( 'price_from' ); ?></p>
			<?php endif; ?>
      <ul class="price-band__list">
		<?php
		foreach ( academia_rows('price_items') as $price_item ) :
			?>
        <li><?php echo esc_html( $price_item['text'] ); ?></li>
		<?php endforeach; ?>
      </ul>
      <div class="price-band__actions">
        <a class="btn btn--primary btn--arrow" href="<?php echo esc_url( academia_page_url( 'planuri-de-antrenament' ) ); ?>"><span class="btn__label"><?php academia_text( 'price_cta' ); ?></span><?php academia_icon( 'arrow-long' ); ?></a>
        <a class="link-arrow link-arrow--accent" href="<?php echo esc_url( academia_page_url( 'contact' ) ); ?>"><?php academia_text( 'price_more_label' ); ?> <?php academia_icon( 'arrow-long', 'icon link-arrow__icon' ); ?></a>
      </div>
    </div>
  </div>
</section>
<?php endif; ?>

<?php if ( academia_section_on( 'faq' ) ) : ?>
<!-- 11. FAQ -->
<section class="home-faq bg-paper-alt torn-top section" id="faq" aria-labelledby="faq-h">
  <div class="container home-faq__grid">
    <div class="section__head">
      <?php if ( academia_field( 'faq_label' ) ) : ?>
      <p class="section-label"><?php academia_text('faq_label'); ?></p>
      <?php endif; ?>
      <h2 id="faq-h"><?php academia_text('faq_title'); ?></h2>
    </div>
    <div class="faq" data-faq data-single>
		<?php
		$faq_i = 0;
		foreach ( academia_rows('faq') as $faq_row ) :
			++$faq_i;
			// Legătura spre pagina de planuri, scrisă în text ca în static, e rezolvată real la randare.
			$faq_answer = str_replace(
				'planuri-de-antrenament.html',
				esc_url( academia_page_url( 'planuri-de-antrenament' ) ),
				$faq_row['answer']
			);
			?>
      <details class="faq__item"<?php echo 1 === $faq_i ? ' open' : ''; ?>><summary class="faq__q"><?php echo esc_html( $faq_row['question'] ); ?></summary><div class="faq__a"><p><?php echo wp_kses(
				$faq_answer,
				array(
					'a' => array(
						'href'   => array(),
						'rel'    => array(),
						'target' => array(),
						'class'  => array(),
					),
				)
			); ?></p></div></details>
		<?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php if ( academia_section_on( 'final' ) ) : ?>
<!-- 12. CTA FINAL -->
<section class="cta-band bg-dark torn-top" aria-labelledby="final-h">
  <div class="container cta-band__inner">
    <div>
      <?php if ( academia_field( 'final_label' ) ) : ?>
      <p class="section-label"><?php academia_text('final_label'); ?></p>
      <?php endif; ?>
      <h2 id="final-h"><?php academia_text('final_title'); ?></h2>
      <p class="lead"><?php academia_text('final_lead'); ?></p>
    </div>
    <div class="cta-band__actions"><a class="btn btn--primary btn--arrow" href="<?php echo esc_url( academia_page_url( 'contact' ) ); ?>"><span class="btn__label"><?php academia_text('final_cta'); ?></span><?php academia_icon( 'arrow-long' ); ?></a><?php if ( academia_field( 'final_hand' ) ) : ?><span class="hand hand--orange" aria-hidden="true"><?php academia_text('final_hand'); ?></span><?php endif; ?></div>
  </div>
</section>
<?php endif; ?>

<?php get_footer(); ?>
