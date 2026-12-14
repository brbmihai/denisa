<?php
/**
 * Pagina: Contact.
 *
 * @package academia
 */

get_header();

$academia_plan = isset( $_GET['plan'] ) ? sanitize_key( wp_unslash( $_GET['plan'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$academia_drum = isset( $_GET['drum'] ) ? sanitize_key( wp_unslash( $_GET['drum'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$academia_turnstile_key = academia_turnstile_site_key();
$academia_error = isset( $_GET['eroare'] ) ? academia_discussion_message( sanitize_key( wp_unslash( $_GET['eroare'] ) ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
?>

<?php if ( academia_section_on( 'hero' ) ) : ?>
<!-- 1. BUN VENIT -->
<section class="contact-hero bg-coal" aria-labelledby="contact-h1">
  <div class="container contact-hero__inner">
    <?php
		$academia_contact_hero_label = academia_field('contact_hero_label');
	if ( '' !== $academia_contact_hero_label ) :
		?>
    <p class="section-label"><?php echo esc_html( $academia_contact_hero_label ); ?></p>
    <?php endif; ?>
    <h1 id="contact-h1"><?php academia_text('contact_hero_title'); ?></h1>
    <p class="lead"><?php academia_text('contact_hero_lead'); ?></p>
  </div>
</section>
<?php endif; ?>

<?php if ( academia_section_on( 'form' ) ) : ?>
<!-- 2. FORMULAR + DATE DE CONTACT REALE -->
<section class="contact-section section bg-paper torn-top" aria-labelledby="contact-form-h">
  <div class="container contact-grid">
    <div class="form-wrap">
      <form class="form form--card" data-form="discussion" data-async-submit data-prefill="off" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" aria-labelledby="contact-form-h">
        <input type="hidden" name="action" value="<?php echo esc_attr( ACADEMIA_DISCUSSION_ACTION ); ?>">
        <?php wp_nonce_field( ACADEMIA_DISCUSSION_ACTION, '_wpnonce', false ); ?>
        <input type="hidden" name="ts" value="<?php echo esc_attr( time() ); ?>">
        <input type="hidden" name="request_id" value="<?php echo esc_attr( wp_generate_uuid4() ); ?>">
        <h2 class="form__title" id="contact-form-h"><?php academia_text('contact_form_title'); ?></h2>
        <fieldset class="field" data-group data-required aria-describedby="drum-help" data-msg-required="<?php echo esc_attr( academia_field('contact_msg_required') ); ?>">
          <legend class="field__legend"><?php academia_text('contact_drum_legend'); ?> <span class="req" aria-hidden="true">*</span></legend>
          <p class="field__help" id="drum-help"><?php academia_text('contact_drum_help'); ?></p>
          <div class="radio-cards">
            <label class="radio-card"><input type="radio" name="drum" value="incepator" required<?php checked( $academia_drum, 'incepator' ); ?>><span class="radio-card__body"><span class="radio-card__title"><?php academia_text('contact_drum1_title'); ?></span></span></label>
            <label class="radio-card"><input type="radio" name="drum" value="obiectiv" required<?php checked( $academia_drum, 'obiectiv' ); ?>><span class="radio-card__body"><span class="radio-card__title"><?php academia_text('contact_drum2_title'); ?></span></span></label>
            <label class="radio-card"><input type="radio" name="drum" value="trail" required<?php checked( $academia_drum, 'trail' ); ?>><span class="radio-card__body"><span class="radio-card__title"><?php academia_text('contact_drum3_title'); ?></span></span></label>
          </div>
          <p class="field__error" id="drum-err" hidden></p>
        </fieldset>
        <div class="form__section">
          <h3 class="form__section-title"><?php academia_text('contact_section_title'); ?></h3>
          <div class="form__grid">
            <div class="field">
              <label class="field__label" for="c-name"><?php academia_text('contact_name_label'); ?> <span class="req" aria-hidden="true">*</span></label>
              <input class="input" id="c-name" name="name" type="text" placeholder="<?php echo esc_attr( academia_field('contact_name_placeholder') ); ?>" required autocomplete="name" data-msg-required="<?php echo esc_attr( academia_field('contact_msg_required') ); ?>">
              <p class="field__error" id="c-name-err" hidden></p>
            </div>
            <div class="field">
              <label class="field__label" for="c-email"><?php academia_text('contact_email_label'); ?> <span class="req" aria-hidden="true">*</span></label>
              <input class="input" id="c-email" name="email" type="email" placeholder="<?php echo esc_attr( academia_field('contact_email_placeholder') ); ?>" required autocomplete="email" data-msg-required="<?php echo esc_attr( academia_field('contact_msg_required') ); ?>">
              <p class="field__error" id="c-email-err" hidden></p>
            </div>
            <div class="field form__full">
              <label class="field__label" for="c-goal"><?php academia_text('contact_goal_label'); ?> <span class="req" aria-hidden="true">*</span></label>
              <textarea class="textarea input" id="c-goal" name="goal" rows="3" required placeholder="<?php echo esc_attr( academia_field('contact_goal_placeholder') ); ?>" aria-describedby="c-goal-help" data-msg-required="<?php echo esc_attr( academia_field('contact_msg_required') ); ?>"></textarea>
              <p class="field__help" id="c-goal-help"><?php academia_text('contact_goal_help'); ?></p>
              <p class="field__error" id="c-goal-err" hidden></p>
            </div>
            <div class="field">
              <label class="field__label" for="c-phone"><?php academia_text('contact_phone_label'); ?> <span class="req" aria-hidden="true">*</span></label>
              <input class="input" id="c-phone" name="phone" type="tel" placeholder="<?php echo esc_attr( academia_field('contact_phone_placeholder') ); ?>" required autocomplete="tel"<?php if ( academia_field( 'contact_phone_help' ) ) : ?> aria-describedby="c-phone-help"<?php endif; ?> data-msg-required="<?php echo esc_attr( academia_field('contact_msg_required') ); ?>">
              <?php if ( academia_field( 'contact_phone_help' ) ) : ?>
                <p class="field__help" id="c-phone-help"><?php academia_text('contact_phone_help'); ?></p>
              <?php endif; ?>
              <p class="field__error" id="c-phone-err" hidden></p>
            </div>
            <div class="field">
              <label class="field__label" for="c-plan"><?php academia_text('contact_plan_label'); ?> <span class="opt">(opțional)</span></label>
              <span class="select">
                <select class="input" id="c-plan" name="plan"<?php if ( academia_field( 'contact_plan_help' ) ) : ?> aria-describedby="c-plan-help"<?php endif; ?>>
                  <option value=""><?php esc_html_e( 'Încă nu am ales', 'academia' ); ?></option>
                  <option value="basic"<?php selected( $academia_plan, 'basic' ); ?>><?php academia_text('contact_plan_basic'); ?></option>
                  <option value="advanced"<?php selected( $academia_plan, 'advanced' ); ?>><?php academia_text('contact_plan_advanced'); ?></option>
                  <option value="pro"<?php selected( $academia_plan, 'pro' ); ?>><?php academia_text('contact_plan_pro'); ?></option>
                </select>
                <?php academia_icon( 'chevron-down' ); ?>
              </span>
              <?php if ( academia_field( 'contact_plan_help' ) ) : ?>
                <p class="field__help" id="c-plan-help"><?php academia_text('contact_plan_help'); ?></p>
              <?php endif; ?>
            </div>
          </div>
        </div>
        <div class="field field--consent">
          <label class="choice choice--consent" for="consent"><input type="checkbox" id="consent" name="consent" value="da" required data-msg-required="<?php esc_attr_e( 'Bifează că ai citit politica de confidențialitate.', 'academia' ); ?>"><span><?php academia_text('contact_consent_text'); ?> <a href="<?php echo esc_url( academia_page_url( 'politica-de-confidentialitate' ) ); ?>">politica de confidențialitate</a> <span class="req" aria-hidden="true">*</span></span></label>
          <p class="field__error" id="consent-err" hidden></p>
        </div>
        <?php if ( $academia_turnstile_key ) : ?>
          <div class="field" data-academia-turnstile>
            <div data-turnstile-widget data-sitekey="<?php echo esc_attr( $academia_turnstile_key ); ?>"></div>
            <p class="field__help" data-turnstile-status role="status" tabindex="-1" hidden></p>
            <button type="button" class="btn btn--secondary" data-turnstile-retry hidden><?php esc_html_e( 'Reîncearcă verificarea', 'academia' ); ?></button>
            <noscript><p class="field__help"><?php esc_html_e( 'Activează JavaScript pentru verificarea anti-spam sau folosește datele de contact de pe pagină.', 'academia' ); ?></p></noscript>
          </div>
        <?php endif; ?>
        <div class="form__actions">
          <button class="btn btn--primary btn--arrow" type="submit"><span class="btn__label"><?php academia_text('contact_submit_label'); ?></span><?php academia_icon( 'arrow-long' ); ?></button>
          <p class="form__note"><?php academia_text('contact_form_note'); ?></p>
        </div>
        <p class="form__status<?php echo $academia_error ? ' is-error' : ''; ?>" role="status" aria-live="polite" tabindex="-1"><?php echo esc_html( $academia_error ); ?></p>
      </form>
      <div class="form-success" data-success hidden tabindex="-1" role="status">
        <h3><?php academia_text('contact_success_title'); ?></h3>
        <p><?php academia_text('contact_success_text'); ?></p>
      </div>
    </div>
    <aside class="contact-info" aria-labelledby="contact-info-h">
      <h2 class="contact-info__title" id="contact-info-h"><?php academia_text('contact_info_title'); ?></h2>
      <ul class="contact-info__list">
        <li><a href="<?php echo esc_attr( 'mailto:' . academia_global_field( 'email' ) ); ?>"><svg class="icon" aria-hidden="true" data-icon="i-mail" viewBox="0 0 24 24"><rect x="3.500" y="5.500" width="17" height="13" rx="2"/><path d="m4 7 8 6 8-6"/></svg><span><?php echo esc_html( academia_global_field( 'email' ) ); ?></span></a></li>
        <li><a href="<?php echo esc_attr( 'tel:' . academia_phone_tel_href() ); ?>"><?php academia_icon( 'phone' ); ?><span><?php echo esc_html( academia_phone_display() ); ?></span></a></li>
        <li><a href="<?php echo esc_url( 'https://wa.me/' . ltrim( academia_phone_tel_href(), '+' ) ); ?>" rel="noopener"><svg class="icon" aria-hidden="true" data-icon="i-chat" viewBox="0 0 24 24"><path d="M20.5 11.5a7.5 7.5 0 0 1-10.9 6.7L4.5 19.5l1.3-5.1A7.5 7.5 0 1 1 20.5 11.5z"/></svg><span>WhatsApp: <?php echo esc_html( academia_phone_display() ); ?></span></a></li>
      </ul>
      <div class="contact-info__social">
        <a href="<?php echo esc_url( academia_global_field( 'instagram' ) ); ?>" aria-label="Instagram" rel="noopener"><?php academia_icon( 'instagram' ); ?></a>
        <a href="<?php echo esc_url( academia_global_field( 'facebook' ) ); ?>" aria-label="Facebook" rel="noopener"><?php academia_icon( 'facebook' ); ?></a>
      </div>
      <!-- FOTO (opțională, foto-mapping.md - contact-portret-cald) -->
      <figure class="contact-info__photo">
        <?php
		academia_picture(
			array(
				'slug'      => 'contact-portret-cald',
				'alt'       => academia_field('aside_photo_alt'),
				'sizes'     => '(min-width: 40em) 360px, 320px',
				'width'     => 640,
				'height'    => 800,
				'widths'    => array( 360, 560, 640 ),
				'src_width' => 640,
				'override'  => academia_field('aside_photo'),
			)
		);
		?>
      </figure>
    </aside>
  </div>
</section>
<?php endif; ?>

<?php if ( academia_section_on( 'next' ) ) : ?>
<!-- 3. CE URMEAZĂ DUPĂ CE TRIMIȚI -->
<section class="section bg-paper-alt torn-top" aria-labelledby="next-h">
  <div class="container">
    <div class="section__head">
      <p class="section-label"><?php academia_text('contact_next_label'); ?></p>
      <h2 id="next-h"><?php academia_text('contact_next_title'); ?></h2>
    </div>
    <ol class="steps">
      <?php
		$academia_steps = academia_rows('contact_steps');
		foreach ( $academia_steps as $academia_i => $academia_step ) :
			?>
      <li class="step"><span class="step__num" aria-hidden="true"><?php echo esc_html( $academia_i + 1 ); ?></span><h3 class="step__title"><?php echo esc_html( $academia_step['title'] ); ?></h3><?php if ( '' !== (string) $academia_step['text'] ) : ?><p class="step__text"><?php echo esc_html( $academia_step['text'] ); ?></p><?php endif; ?></li>
      <?php endforeach; ?>
    </ol>
  </div>
</section>
<?php endif; ?>

<?php
get_footer();
