<?php
/**
 * Subsolul site-ului.
 *
 * CTA-ul lipicios apare doar pe prima pagină. Bannerul de cookie-uri
 * este Pressidium Cookie Consent, pe tot site-ul. Butonul din subsol și iconița
 * fixă din stânga-jos îi redeschid setările. Iconița apare după ce vizitatorul a ales.
 * În dreapta-jos, același cerc duce înapoi sus, după ce pagina a fost derulată.
 * Comportamentul lor e în assets/js/main.js.
 *
 * @package academia
 */

?>
</main>

<?php if ( is_front_page() ) : ?>
<div class="sticky-cta" data-sticky-cta><a class="btn btn--primary btn--block" href="<?php echo esc_url( academia_page_url( 'contact' ) ); ?>"><span class="btn__label"><?php echo esc_html( academia_global_field( 'header_cta' ) ); ?></span></a></div>
<?php endif; ?>

<footer class="site-footer bg-coal">
  <div class="container site-footer__inner">
    <div class="site-footer__col">
      <?php academia_logo(); ?>
      <div class="site-footer__contact">
        <a href="mailto:<?php echo esc_attr( academia_global_field( 'email' ) ); ?>"><?php academia_icon( 'mail' ); ?><span><?php echo esc_html( academia_global_field( 'email' ) ); ?></span></a>
        <a href="tel:<?php echo esc_attr( academia_global_field( 'phone_href' ) ); ?>"><?php academia_icon( 'phone' ); ?><span><?php echo esc_html( academia_global_field( 'phone' ) ); ?></span></a>
      </div>
    </div>
    <?php academia_footer_nav( 'footer_programs' ); ?>
    <?php academia_footer_nav( 'footer_academia' ); ?>
    <div class="site-footer__col">
      <div class="site-footer__social-group">
        <?php $academia_social_title = academia_global_field( 'footer_personal_title' ); ?>
        <p class="site-footer__title label"><?php echo esc_html( $academia_social_title ); ?></p>
        <ul class="site-footer__social" aria-label="<?php echo esc_attr( 'Social media - ' . $academia_social_title ); ?>">
          <li><a href="<?php echo esc_url( academia_global_field( 'instagram' ) ); ?>" rel="noopener"><?php academia_icon( 'instagram' ); ?><span>Instagram</span></a></li>
          <li><a href="<?php echo esc_url( academia_global_field( 'facebook' ) ); ?>" rel="noopener"><?php academia_icon( 'facebook' ); ?><span>Facebook</span></a></li>
        </ul>
      </div>
      <div class="site-footer__social-group">
        <?php $academia_social_title = academia_global_field( 'footer_brand_title' ); ?>
        <p class="site-footer__title label"><?php echo esc_html( $academia_social_title ); ?></p>
        <ul class="site-footer__social" aria-label="<?php echo esc_attr( 'Social media - ' . $academia_social_title ); ?>">
          <li><a href="<?php echo esc_url( academia_global_field( 'academia_instagram' ) ); ?>" rel="noopener"><?php academia_icon( 'instagram' ); ?><span>Instagram</span></a></li>
          <li><a href="<?php echo esc_url( academia_global_field( 'academia_facebook' ) ); ?>" rel="noopener"><?php academia_icon( 'facebook' ); ?><span>Facebook</span></a></li>
        </ul>
      </div>
      <?php if ( is_front_page() ) : ?>
      <a class="site-footer__sal site-footer__sal--compact" href="https://reclamatiisal.anpc.ro" rel="noopener" target="_blank">
        <img src="<?php echo esc_url( ACADEMIA_URI . '/assets/img/anpc-logo.png' ); ?>" alt="<?php echo esc_attr( academia_global_field( 'footer_sal_alt' ) ); ?>" width="100" height="72">
      </a>
      <?php endif; ?>
    </div>
  </div>
  <div class="container">
    <div class="site-footer__bottom">
    <p>&copy; <?php echo esc_html( wp_date( 'Y' ) . ' ' . academia_global_field( 'footer_copyright' ) ); ?></p>
    <ul class="site-footer__legal" aria-label="<?php echo esc_attr( academia_menu_name( 'footer_legal' ) ); ?>">
      <?php academia_footer_nav( 'footer_legal', '<li>%s</li>' ); ?>
      <li><button type="button" data-pressidium-settings>Setări cookie</button></li>
    </ul>
    </div>
  </div>
</footer>
<button type="button" data-pressidium-settings data-cookie-reopen hidden aria-label="<?php esc_attr_e( 'Setări cookie', 'academia' ); ?>">
  <svg viewBox="0 0 24 24" width="28" height="28" aria-hidden="true" focusable="false">
    <path fill="currentColor" d="M21.6 11.1a1 1 0 00-.9-.5h-.3a2.5 2.5 0 01-2.4-3.1 1 1 0 00-.4-1 1 1 0 00-1-.1 2.5 2.5 0 01-3.1-2.4V3.4a1 1 0 00-.5-.9A10 10 0 1021.6 11.1z"/>
    <circle cx="7.5" cy="12.5" r="1.5"/>
    <circle cx="11" cy="16.5" r="1"/>
    <circle cx="12" cy="9" r="1.5"/>
    <circle cx="16" cy="13" r="1"/>
  </svg>
</button>
<button type="button" data-back-top hidden aria-label="<?php esc_attr_e( 'Înapoi sus', 'academia' ); ?>">
  <svg viewBox="0 0 24 24" width="28" height="28" aria-hidden="true" focusable="false">
    <path d="m6 14 6-6 6 6" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
  </svg>
</button>
<?php wp_footer(); ?>
</body>
</html>
