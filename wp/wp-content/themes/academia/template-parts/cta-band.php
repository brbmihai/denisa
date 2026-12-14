<?php
/**
 * Banda finală de apel la acțiune, din câmpurile `{prefix}_*` ale paginii.
 *
 * Argumente (get_template_part):
 *   prefix     prefixul câmpurilor: {prefix}_label, _title, _lead, _hand (opționale)
 *   cta        numele câmpului cu textul butonului
 *   drum       parametrul ?drum= al linkului spre contact ('' = fără)
 *   bg         varianta de fundal (bg-coal / bg-dark)
 *   heading_id id-ul h2-ului
 *
 * @package academia
 */

$args = wp_parse_args(
	$args,
	array(
		'prefix'     => 'final',
		'cta'        => 'final_cta',
		'drum'       => '',
		'bg'         => 'bg-coal',
		'heading_id' => 'final-h',
	)
);

$academia_cta_prefix = $args['prefix'];
$academia_cta_url    = academia_page_url( 'contact', $args['drum'] ? array( 'drum' => $args['drum'] ) : array() );
?>
<section class="cta-band <?php echo esc_attr( $args['bg'] ); ?> torn-top" aria-labelledby="<?php echo esc_attr( $args['heading_id'] ); ?>">
  <div class="container cta-band__inner">
    <div>
      <?php if ( academia_field( $academia_cta_prefix . '_label' ) ) : ?>
      <p class="section-label"><?php academia_text( $academia_cta_prefix . '_label' ); ?></p>
      <?php endif; ?>
      <h2 id="<?php echo esc_attr( $args['heading_id'] ); ?>"><?php academia_text( $academia_cta_prefix . '_title' ); ?></h2>
      <?php if ( academia_field( $academia_cta_prefix . '_lead' ) ) : ?>
      <p class="lead"><?php academia_text( $academia_cta_prefix . '_lead' ); ?></p>
      <?php endif; ?>
    </div>
    <div class="cta-band__actions"><a class="btn btn--primary btn--arrow" href="<?php echo esc_url( $academia_cta_url ); ?>"><span class="btn__label"><?php academia_text( $args['cta'] ); ?></span><?php academia_icon( 'arrow-long' ); ?></a><?php if ( academia_field( $academia_cta_prefix . '_hand' ) ) : ?><span class="hand hand--orange" aria-hidden="true"><?php academia_text( $academia_cta_prefix . '_hand' ); ?></span><?php endif; ?></div>
  </div>
</section>
