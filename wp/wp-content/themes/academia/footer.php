<?php
/**
 * Subsolul site-ului.
 *
 * CTA-ul lipicios apare doar pe prima pagină (ca în static). Bannerul de cookie-uri
 * este Pressidium Cookie Consent, pe tot site-ul. Butonul din subsol și iconița
 * fixă din stânga-jos îi redeschid setările. Iconița apare după ce vizitatorul a ales.
 * În dreapta-jos, același cerc duce înapoi sus, după ce pagina a fost derulată.
 *
 * @package academia
 */

?>
</main>

<?php if ( is_front_page() ) : ?>
<div class="sticky-cta" data-sticky-cta><a class="btn btn--primary btn--block" href="<?php echo esc_url( academia_page_url( 'contact' ) ); ?>"><span class="btn__label"><?php echo esc_html( academia_global_field( 'header_cta' ) ); ?></span></a></div>
<?php endif; ?>

<?php
$academia_footer_current = ( is_404() || is_search() ) ? 0 : get_queried_object_id();
$academia_footer_link    = static function ( $slug, $label ) use ( $academia_footer_current ) {
	$page = get_page_by_path( $slug );
	printf(
		'<a href="%s"%s>%s</a>',
		esc_url( academia_page_url( $slug ) ),
		$page && (int) $page->ID === (int) $academia_footer_current ? ' aria-current="page"' : '',
		esc_html( $label )
	);
};
?>
<footer class="site-footer bg-coal">
  <div class="container site-footer__inner">
    <div class="site-footer__col">
      <?php academia_logo(); ?>
      <div class="site-footer__contact">
        <a href="mailto:<?php echo esc_attr( academia_global_field( 'email' ) ); ?>"><?php academia_icon( 'mail' ); ?><span><?php echo esc_html( academia_global_field( 'email' ) ); ?></span></a>
        <a href="tel:<?php echo esc_attr( academia_phone_tel_href() ); ?>"><?php academia_icon( 'phone' ); ?><span><?php echo esc_html( academia_phone_display() ); ?></span></a>
      </div>
    </div>
    <nav class="site-footer__nav" aria-label="<?php esc_attr_e( 'Programe', 'academia' ); ?>">
      <?php
		$academia_footer_link( 'planuri-de-antrenament', 'Planuri de antrenament' );
		$academia_footer_link( 'alergare-pentru-incepatori', 'Alergare pentru începători' );
		$academia_footer_link( 'alergare-pe-asfalt', 'Alergare pe asfalt' );
		$academia_footer_link( 'trail-si-ultra', 'Trail și ultra' );
		?>
    </nav>
    <nav class="site-footer__nav" aria-label="<?php esc_attr_e( 'Academia', 'academia' ); ?>">
      <?php
		$academia_footer_link( 'comunitate', 'Comunitate' );
		$academia_footer_link( 'despre-denisa', 'Despre Denisa' );
		$academia_footer_link( 'sponsori', 'Sponsori' );
		$academia_footer_link( 'contact', 'Contact' );
		$academia_footer_link( 'blog', 'Jurnal' );
		?>
    </nav>
    <div class="site-footer__col">
      <div class="site-footer__social-group">
        <p class="site-footer__title label"><?php esc_html_e( 'Denisa Dragomir', 'academia' ); ?></p>
        <ul class="site-footer__social" aria-label="<?php esc_attr_e( 'Social media - Denisa Dragomir', 'academia' ); ?>">
          <li><a href="<?php echo esc_url( academia_global_field( 'instagram' ) ); ?>" rel="noopener"><?php academia_icon( 'instagram' ); ?><span>Instagram</span></a></li>
          <li><a href="<?php echo esc_url( academia_global_field( 'facebook' ) ); ?>" rel="noopener"><?php academia_icon( 'facebook' ); ?><span>Facebook</span></a></li>
        </ul>
      </div>
      <div class="site-footer__social-group">
        <p class="site-footer__title label"><?php esc_html_e( 'Academia de alergare', 'academia' ); ?></p>
        <ul class="site-footer__social" aria-label="<?php esc_attr_e( 'Social media - Academia de alergare', 'academia' ); ?>">
          <li><a href="<?php echo esc_url( academia_global_field( 'academia_instagram' ) ); ?>" rel="noopener"><?php academia_icon( 'instagram' ); ?><span>Instagram</span></a></li>
          <li><a href="<?php echo esc_url( academia_global_field( 'academia_facebook' ) ); ?>" rel="noopener"><?php academia_icon( 'facebook' ); ?><span>Facebook</span></a></li>
        </ul>
      </div>
      <?php if ( is_front_page() ) : ?>
      <a class="site-footer__sal site-footer__sal--compact" href="https://reclamatiisal.anpc.ro" rel="noopener" target="_blank">
        <img src="<?php echo esc_url( ACADEMIA_URI . '/assets/img/anpc-logo.png' ); ?>" alt="<?php esc_attr_e( 'ANPC - Soluționarea alternativă a litigiilor', 'academia' ); ?>" width="100" height="72">
      </a>
      <?php endif; ?>
    </div>
  </div>
  <div class="container">
    <div class="site-footer__bottom">
    <p>&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> Academia de alergare - by Denisa Dragomir.</p>
    <ul class="site-footer__legal" aria-label="<?php esc_attr_e( 'Informații legale', 'academia' ); ?>">
      <li><?php $academia_footer_link( 'politica-de-confidentialitate', 'Politica de confidențialitate' ); ?></li>
      <li><?php $academia_footer_link( 'termeni-si-conditii', 'Termeni și condiții' ); ?></li>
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
<script>
(function () {
  var reopen = document.querySelector('[data-cookie-reopen]');

  function choiceSaved() {
    return document.cookie.indexOf('pressidium_cookie_consent=') !== -1;
  }

  function bannerOpen() {
    var box = document.querySelector('#cm');
    if (!box) {
      return false;
    }
    var style = window.getComputedStyle(box);
    return style.visibility !== 'hidden' && style.display !== 'none' && parseFloat(style.opacity) > 0.05;
  }

  function syncReopen() {
    if (!reopen) {
      return;
    }
    reopen.hidden = !choiceSaved() || bannerOpen();
  }

  document.addEventListener('click', function (event) {
    var button = event.target.closest('[data-pressidium-settings], [data-cc="c-settings"]');
    if (!button || !window.pressidiumCookieConsent || typeof window.pressidiumCookieConsent.showSettings !== 'function') {
      return;
    }
    event.preventDefault();
    window.pressidiumCookieConsent.showSettings(0);
  });

  function revealWhenReady(tries) {
    syncReopen();
    if (reopen && reopen.hidden && choiceSaved() && tries > 0) {
      window.setTimeout(function () { revealWhenReady(tries - 1); }, 150);
    }
  }

  window.addEventListener('pressidium-cookie-consent-accepted', function () {
    revealWhenReady(8);
  });
  window.addEventListener('pressidium-cookie-consent-changed', syncReopen);
  window.addEventListener('load', syncReopen);
  syncReopen();
})();
(function () {
  var top = document.querySelector('[data-back-top]');
  if (!top) {
    return;
  }
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  function sync() {
    top.hidden = (window.pageYOffset || document.documentElement.scrollTop) < 320;
  }
  top.addEventListener('click', function () {
    window.scrollTo({ top: 0, behavior: reduce ? 'auto' : 'smooth' });
  });
  window.addEventListener('scroll', sync, { passive: true });
  sync();
})();
</script>
<?php wp_footer(); ?>
</body>
</html>
