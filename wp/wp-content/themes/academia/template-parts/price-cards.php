<?php
/**
 * Cardurile de plan, citite din repeater-ul `plans` al paginii „Planuri de
 * antrenament" - prețurile și beneficiile se țin într-un singur loc.
 *
 * Argumente (get_template_part, al treilea parametru):
 * - `slugs` array  doar planurile cu aceste slug-uri, în ordinea din Planuri;
 *                  gol = toate
 * - `drum`  string drumul presetat în formularul de contact
 * - `single` bool  un singur card, centrat
 *
 * @package academia
 */

$academia_plans_page = get_page_by_path( 'planuri-de-antrenament' );
$academia_plans_id   = $academia_plans_page ? $academia_plans_page->ID : null;
$academia_slugs      = array_filter( (array) ( $args['slugs'] ?? array() ) );
$academia_drum       = $args['drum'] ?? 'obiectiv';
$academia_single     = ! empty( $args['single'] );
$academia_shared     = academia_rows( 'benefits', $academia_plans_id );
$academia_shared_label = trim( (string) academia_field( 'included_label', $academia_plans_id ) );

$academia_lei = static function ( $amount ) {
	$number = (int) preg_replace( '/\D+/', '', (string) $amount );
	return $number ? number_format( $number, 0, ',', '.' ) : '';
};
?>
<div class="pricing<?php echo $academia_single ? ' pricing--single' : ''; ?>">
  <?php foreach ( academia_rows( 'plans', $academia_plans_id ) as $academia_plan ) :
    $academia_plan_name     = $academia_plan['plan_name'] ?? '';
    $academia_plan_slug     = $academia_plan['plan_slug'] ?? '';
    $academia_plan_featured = ! empty( $academia_plan['plan_featured'] );

    if ( $academia_slugs && ! in_array( $academia_plan_slug, $academia_slugs, true ) ) {
      continue;
    }

    $academia_plan_url = str_replace(
      '&#038;',
      '&amp;',
      esc_url(
        academia_page_url(
          'contact',
          array(
            'drum' => $academia_drum,
            'plan' => $academia_plan_slug,
          )
        )
      )
    );
    ?>
  <article class="price-card<?php echo $academia_plan_featured ? ' price-card--featured' : ''; ?>">
    <?php if ( $academia_plan_featured && ! empty( $academia_plan['plan_badge'] ) ) : ?>
    <span class="price-card__badge"><?php echo esc_html( $academia_plan['plan_badge'] ); ?></span>
    <?php endif; ?>
    <h3 class="price-card__name"><?php echo esc_html( $academia_plan_name ); ?></h3>
    <p class="price-card__for"><?php echo esc_html( $academia_plan['plan_for'] ?? '' ); ?></p>
    <?php
    $academia_twelve = (int) preg_replace( '/\D+/', '', (string) ( $academia_plan['plan_amount'] ?? '' ) );
    $academia_six    = (int) preg_replace( '/\D+/', '', (string) ( $academia_plan['plan_price_6'] ?? '' ) );
    $academia_month  = (int) preg_replace( '/\D+/', '', (string) ( $academia_plan['plan_price_month'] ?? '' ) );
    $academia_note   = trim( (string) ( $academia_plan['plan_note'] ?? '' ) );
    if ( $academia_twelve ) {
      $academia_note = trim( $academia_note . ( $academia_note ? ' · ' : '' ) . $academia_lei( $academia_twelve * 12 ) . ' lei total' );
    }
    ?>
    <p class="price-card__price"><span class="price-card__amount"><?php echo esc_html( $academia_lei( $academia_twelve ) ); ?></span><span class="price-card__unit"><?php echo esc_html( $academia_plan['plan_unit'] ?? '' ); ?></span></p>
    <?php if ( $academia_note ) : ?>
    <p class="price-card__note"><?php echo esc_html( $academia_note ); ?></p>
    <?php endif; ?>
    <dl class="price-card__alts">
      <div><dt><?php academia_text( 'pricing_6_label', $academia_plans_id ); ?></dt><dd><?php echo esc_html( $academia_lei( $academia_six ) . ' lei/lună · ' . $academia_lei( $academia_six * 6 ) . ' lei total' ); ?></dd></div>
      <div><dt><?php academia_text( 'pricing_month_label', $academia_plans_id ); ?></dt><dd><?php echo esc_html( $academia_lei( $academia_month ) . ' lei' ); ?></dd></div>
    </dl>
    <div class="price-card__includes">
      <ul class="price-card__list">
        <?php foreach ( (array) ( $academia_plan['plan_features'] ?? array() ) as $academia_feature ) : ?>
        <li><?php echo esc_html( $academia_feature['feature_text'] ?? '' ); ?></li>
        <?php endforeach; ?>
      </ul>
      <?php if ( $academia_shared ) : ?>
      <div class="price-card__shared">
        <?php if ( '' !== $academia_shared_label ) : ?>
        <p><?php echo esc_html( $academia_shared_label ); ?></p>
        <?php endif; ?>
        <ul>
          <?php foreach ( $academia_shared as $academia_shared_item ) : ?>
          <li><?php echo esc_html( $academia_shared_item['benefit_title'] ?? '' ); ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
      <?php endif; ?>
    </div>
    <a class="btn btn--primary" href="<?php echo $academia_plan_url; ?>" aria-label="<?php echo esc_attr( sprintf( 'Programează o discuție despre planul %s', $academia_plan_name ) ); ?>"><span class="btn__label"><?php echo esc_html( $academia_plan['plan_cta_label'] ?? 'Programează o discuție' ); ?></span></a>
    <?php if ( ! empty( $academia_plan['plan_pref_note'] ) ) : ?>
    <p class="price-card__pref"><?php echo esc_html( $academia_plan['plan_pref_note'] ); ?></p>
    <?php endif; ?>
  </article>
  <?php endforeach; ?>
</div>
<?php
$academia_pricing_note = trim( (string) academia_field( 'pricing_note_2', $academia_plans_id ) );
if ( '' !== $academia_pricing_note ) :
	?>
<p class="pricing__note"><?php echo esc_html( $academia_pricing_note ); ?></p>
	<?php
endif;
