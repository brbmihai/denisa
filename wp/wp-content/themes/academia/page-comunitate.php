<?php
/**
 * Comunitate.
 *
 * Portat verbatim din site-nou/htdocs/comunitate.html. header.php și footer.php
 * deschid/închid deja <main id="main">; acest șablon conține doar secțiunile,
 * copii direcți ai lui <main> (cerință reveal.js) - cu o singură excepție
 * documentată: separatorul (`.c-sep`) e un `<div>`, nu un `<section>`, pentru
 * că a înlocuit tab-urile de filtrare prin decizia clientului (vezi comentariul
 * de mai jos) și nu are nevoie de animația de reveal.
 *
 * Cele 9 panouri de poveste (`.story`) stau ca frați DUPĂ `<section class="c-stories">`,
 * nu în interiorul ei - exact ca în static - pentru ca `position: fixed` din
 * comunitate.css să le scoată din flux fără să afecteze reveal.js, care nu le
 * vede pentru că nu sunt `section`.
 *
 * Cardurile `.member` păstrează `style="--x:…%;--y:…%"` inline: e singura
 * excepție documentată din WP-CONTRACT.md §7.6. Harta de traseu presupune
 * exact 9 carduri, de aceea repeaterul `members` e blocat la min/max 9.
 *
 * Citatele celor 9 membri sunt VERBATIM - sursa e
 * academia-de-alergare/comunitate-alergatori/*.txt (PAGE-CONTRACT.md §5).
 *
 * @package academia
 */

get_header();

$comunitate_members = academia_rows('members');
?>

<?php if ( academia_section_on( 'hero' ) ) : ?>
<!-- HERO -->
<section class="hero hero--comunitate bg-coal" aria-labelledby="hero-h">
  <?php
	academia_picture(
		array(
			'slug'      => 'hero-comunitate',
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
      <p class="hand hand--orange hero__eyebrow"><?php academia_rich('hero_eyebrow'); ?></p>
      <h1 id="hero-h"><?php academia_text('hero_title'); ?></h1>
      <p class="lead"><?php academia_text('hero_lead'); ?></p>
    </div>
    <div class="hero__action">
      <a class="btn btn--primary btn--arrow" href="<?php echo esc_url( academia_page_url( 'contact' ) ); ?>"><span class="btn__label"><?php academia_text('hero_cta_label'); ?></span><?php academia_icon( 'arrow-long' ); ?></a>
      <p class="hero__trust"><span><?php academia_text('hero_trust'); ?></span></p>
    </div>
  </div>
</section>
<?php endif; ?>

<?php if ( academia_section_on( 'sep' ) ) : ?>
<!-- SEPARATOR (replaces the filter tabs - no filtering, client decision) -->
<div class="c-sep bg-dark">
  <div class="c-sep__inner">
    <span class="c-sep__rule" aria-hidden="true"></span>
    <p class="section-label"><?php academia_text('sep_label'); ?></p>
    <span class="c-sep__rule" aria-hidden="true"></span>
  </div>
</div>
<?php endif; ?>

<?php if ( academia_section_on( 'stories' ) ) : ?>
<!-- MEMBER STORIES -->
<section class="c-stories bg-dark" aria-labelledby="stories-h">
  <h2 id="stories-h" class="visually-hidden"><?php academia_text('stories_heading'); ?></h2>
  <svg class="trail" viewBox="0 0 1440 2000" preserveAspectRatio="none" aria-hidden="true">
    <path class="trail__line" d="M262 372C300 400 360 395 420 345C450 330 480 330 520 345C600 380 700 430 800 470C850 490 880 540 840 580"/>
    <path class="trail__line" d="M960 520C1010 560 1100 580 1160 560C1230 540 1280 430 1230 360C1190 300 1150 270 1128 240"/>
    <path class="trail__line" d="M1240 590C1320 700 1300 840 1200 880C1100 920 1050 800 1000 860C940 930 960 1040 880 1030C760 1010 640 880 520 920C400 960 250 880 120 960C60 995 50 1020 70 1050"/>
    <path class="trail__line trail__line--accent" d="M330 440C380 520 470 560 440 700C410 820 560 900 520 1050"/>
    <path class="trail__line trail__line--accent" d="M120 1010C100 1100 40 1220 90 1320C140 1420 240 1480 300 1560C360 1640 400 1780 410 2000"/>
    <path class="trail__line trail__line--accent" d="M335 1130C420 1200 520 1150 600 1230C660 1290 700 1320 770 1350"/>
    <path class="trail__line trail__line--accent" d="M820 1370C900 1440 960 1500 1000 1620C1040 1740 1040 1850 1000 2000"/>
    <path class="trail__line" d="M1240 1470C1180 1400 1120 1320 1070 1250C1030 1190 1100 1100 1010 1050"/>
    <path class="trail__line trail__line--accent" d="M1160 1900C1180 1960 1200 1980 1240 2000"/>
    <g class="trail__dot"><circle cx="262" cy="372" r="7"/><circle cx="520" cy="345" r="7"/><circle cx="960" cy="520" r="7"/><circle cx="1240" cy="590" r="7"/><circle cx="1010" cy="1050" r="7"/><circle cx="70" cy="1050" r="7"/></g>
    <g class="trail__dot trail__dot--sm"><circle cx="640" cy="400" r="4"/><circle cx="820" cy="480" r="4"/><circle cx="440" cy="700" r="4"/><circle cx="1200" cy="880" r="4"/><circle cx="520" cy="920" r="4"/><circle cx="120" cy="1250" r="4"/><circle cx="600" cy="1230" r="4"/><circle cx="1000" cy="1620" r="4"/></g>
    <path class="trail__arrow" d="M1128 240l-10 22 10-5 10 5z"/>
    <g class="trail__doodle"><path d="M330 560l22-34 14 18 10-12 20 28zM352 526l-6 9 5 3 3-4"/><path d="M215 1560l26-40 16 22 12-14 24 32z"/><path d="M180 1350l8-8 6 8-6 12M196 1346l10-6M200 1362l12-4"/></g>
    <g class="trail__flag"><path d="M1352 760v34M1352 760l16 6-16 7"/><path d="M60 1210v30M60 1210l14 5-14 6"/><path d="M458 1160v30M458 1160l14 5-14 6"/><path d="M1112 1790v32M1112 1790l15 5-15 7"/></g>
  </svg>
  <ul class="c-stories__list">
    <?php
	$comunitate_i = 0;
	foreach ( $comunitate_members as $comunitate_m ) :
		$comunitate_i++;
		$comunitate_slug = $comunitate_m['slug'];
		?>
    <li id="membrul-<?php echo esc_attr( $comunitate_slug ); ?>" class="member member--<?php echo (int) $comunitate_i; ?>" style="--x:<?php echo esc_attr( $comunitate_m['x'] ); ?>%;--y:<?php echo esc_attr( $comunitate_m['y'] ); ?>%">
      <figure class="member__photo">
        <?php
			academia_picture(
				array(
					'slug'      => $comunitate_m['photo_slug'],
					'alt'       => $comunitate_m['alt'],
					'sizes'     => '(min-width: 64em) 16vw, (min-width: 40em) 168px, 112px',
					'width'     => 480,
					'height'    => 480,
					'widths'    => array( 200, 240, 320, 480 ),
					'src_width' => 480,
					'override'  => isset( $comunitate_m['foto'] ) ? $comunitate_m['foto'] : null,
				)
			);
			?>
      </figure>
      <div class="member__text">
        <h3 class="member__name"><?php echo esc_html( $comunitate_m['name'] ); ?></h3>
        <p><?php echo esc_html( $comunitate_m['caption'] ); ?></p>
        <a class="link-arrow link-arrow--accent member__cta" href="#cuvintele-<?php echo esc_attr( $comunitate_slug ); ?>" aria-haspopup="dialog" aria-label="<?php echo esc_attr( 'Citește povestea - ' . $comunitate_m['name'] ); ?>">Citește povestea <?php academia_icon( 'arrow-long', 'icon link-arrow__icon' ); ?></a>
      </div>
    </li>
    <?php endforeach; ?>
  </ul>
</section>

<!-- STORY POPUPS - one per athlete, opened by the CTA in the card above.
     Pure CSS (:target): without JS they open and close the same way. Quotes are VERBATIM. -->
<?php foreach ( $comunitate_members as $comunitate_m ) : ?>
<div class="story" id="cuvintele-<?php echo esc_attr( $comunitate_m['slug'] ); ?>" role="dialog" aria-modal="true" aria-label="<?php echo esc_attr( 'Povestea - ' . $comunitate_m['name'] ); ?>" tabindex="-1">
  <a class="story__backdrop" href="#membrul-<?php echo esc_attr( $comunitate_m['slug'] ); ?>" aria-label="Închide" tabindex="-1"></a>
  <div class="story__panel bg-paper">
    <a class="story__close" href="#membrul-<?php echo esc_attr( $comunitate_m['slug'] ); ?>" aria-label="Închide povestea"><svg class="icon" aria-hidden="true" viewBox="0 0 24 24"><path d="m5 5 14 14M19 5 5 19"/></svg></a>
    <figure class="quote-card">
      <blockquote class="quote-card__quote">
        <?php echo wp_kses_post( $comunitate_m['quote'] ); ?>
      </blockquote>
      <figcaption class="quote-card__cite">
        <?php
			academia_picture(
				array(
					'slug'      => $comunitate_m['photo_slug'],
					'alt'       => $comunitate_m['alt'],
					'class'     => 'quote-card__avatar',
					'sizes'     => '(min-width: 40em) 88px, 64px',
					'width'     => 128,
					'height'    => 128,
					'widths'    => array( 96, 128 ),
					'src_width' => 128,
					'override'  => isset( $comunitate_m['foto'] ) ? $comunitate_m['foto'] : null,
				)
			);
			?>
        <span class="quote-card__who">
          <span class="quote-card__name"><?php echo esc_html( $comunitate_m['name'] ); ?></span>
          <span class="quote-card__caption"><?php echo esc_html( $comunitate_m['caption'] ); ?></span>
        </span>
      </figcaption>
    </figure>
  </div>
</div>
<?php endforeach; ?>
<?php endif; ?>

<?php if ( academia_section_on( 'quote' ) ) : ?>
<!-- QUOTE -->
<section class="c-quote torn-top torn--b" aria-label="Citat din comunitate">
  <?php
	academia_picture(
		array(
			'slug'      => 'community-sketch-clean',
			'alt'       => '',
			'sizes'     => '(min-width: 64em) 320px, 70vw',
			'width'     => 335,
			'height'    => 195,
			'class'     => 'c-quote__sketch',
			'widths'    => array( 335 ),
			'src_width' => 335,
		)
	);
	?>
  <blockquote class="c-quote__text">
    <p><?php academia_rich('quote_text'); ?></p>
  </blockquote>
</section>
<?php endif; ?>

<?php if ( academia_section_on( 'cta' ) ) : ?>
<!-- CLOSING CTA -->
<section class="comunitate-cta bg-dark torn-top section--sm" aria-labelledby="final-h">
  <div class="container comunitate-cta__inner">
    <h2 id="final-h"><?php academia_text('final_title'); ?></h2>
    <div class="cta-row">
      <a class="btn btn--primary btn--arrow" href="<?php echo esc_url( academia_page_url( 'contact' ) ); ?>"><span class="btn__label"><?php academia_text('final_cta_label'); ?></span><?php academia_icon( 'arrow-long' ); ?></a>
      <?php if ( academia_field( 'final_plans_link' ) ) : ?>
      <a class="link-arrow link-arrow--light" href="<?php echo esc_url( academia_page_url( 'planuri-de-antrenament' ) ); ?>"><?php academia_text('final_plans_link'); ?> <?php academia_icon( 'arrow-long', 'icon link-arrow__icon' ); ?></a>
      <?php endif; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php
get_footer();
