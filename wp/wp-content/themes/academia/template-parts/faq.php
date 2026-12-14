<?php
/**
 * Secțiunea de întrebări frecvente: repeaterul `faq` al paginii curente.
 *
 * Argumente (get_template_part):
 *   section_class   clasele secțiunii
 *   section_id      id-ul secțiunii ('' = fără), ținta linkurilor #faq
 *   container_class clase în plus pe .container
 *   heading_id      id-ul h2-ului (aria-labelledby)
 *   single          true = un singur răspuns deschis, primul deschis la încărcare
 *   question/answer numele subcâmpurilor din repeater
 *
 * @package academia
 */

$args = wp_parse_args(
	$args,
	array(
		'section_class'   => 'section bg-paper-alt torn-top',
		'section_id'      => 'faq',
		'container_class' => '',
		'heading_id'      => 'faq-h',
		'single'          => true,
		'question'        => 'question',
		'answer'          => 'answer',
	)
);

$academia_faq_tags = array(
	'span'   => array( 'class' => array() ),
	'strong' => array(),
	'em'     => array(),
	'br'     => array(),
	'a'      => array(
		'href'   => array(),
		'rel'    => array(),
		'target' => array(),
		'class'  => array(),
	),
);
?>
<section class="<?php echo esc_attr( $args['section_class'] ); ?>"<?php echo $args['section_id'] ? ' id="' . esc_attr( $args['section_id'] ) . '"' : ''; ?> aria-labelledby="<?php echo esc_attr( $args['heading_id'] ); ?>">
  <div class="container<?php echo $args['container_class'] ? ' ' . esc_attr( $args['container_class'] ) : ''; ?>">
    <div class="section__head">
      <?php if ( academia_field( 'faq_label' ) ) : ?>
      <p class="section-label"><?php academia_text( 'faq_label' ); ?></p>
      <?php endif; ?>
      <h2 id="<?php echo esc_attr( $args['heading_id'] ); ?>"><?php academia_text( 'faq_title' ); ?></h2>
    </div>
    <div class="faq" data-faq<?php echo $args['single'] ? ' data-single' : ''; ?>>
      <?php foreach ( academia_rows( 'faq' ) as $academia_faq_i => $academia_faq_row ) : ?>
      <details class="faq__item"<?php echo $args['single'] && 0 === $academia_faq_i ? ' open' : ''; ?>><summary class="faq__q"><?php echo esc_html( $academia_faq_row[ $args['question'] ] ?? '' ); ?></summary><div class="faq__a"><p><?php echo wp_kses( $academia_faq_row[ $args['answer'] ] ?? '', $academia_faq_tags ); ?></p></div></details>
      <?php endforeach; ?>
    </div>
  </div>
</section>
