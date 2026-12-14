<?php
/**
 * Headerul site-ului.
 *
 * Nu folosește nicio acțiune Astra (`astra_header`, `astra_content_before`…),
 * deci markup-ul Astra nu se randează deloc. `reveal.js` cere ca secțiunile să
 * fie copii DIRECȚI ai <main> - orice wrapper introdus aici le-ar rupe.
 *
 * @package academia
 */

?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main"><?php esc_html_e( 'Sari la conținut', 'academia' ); ?></a>

<header class="site-header<?php echo academia_header_is_light() ? ' site-header--light' : ''; ?>">
  <div class="site-header__inner">
    <?php academia_logo(); ?>
    <button class="nav-toggle" aria-expanded="false" aria-controls="primary-nav" aria-label="<?php esc_attr_e( 'Meniu', 'academia' ); ?>"><?php academia_icon( 'menu' ); ?></button>
    <nav class="site-nav" id="primary-nav" aria-label="<?php esc_attr_e( 'Principal', 'academia' ); ?>">
      <?php
		wp_nav_menu(
			array(
				'theme_location' => 'primary',
				'container'      => false,
				'menu_class'     => 'site-nav__list',
				'depth'          => 2,
				'walker'         => new Academia_Nav_Walker(),
				'fallback_cb'    => false,
				'items_wrap'     => '<ul class="site-nav__list">%3$s</ul>',
			)
		);
		?>
      <a class="btn btn--outline-light site-header__cta" href="<?php echo esc_url( academia_page_url( 'contact' ) ); ?>"><?php echo esc_html( academia_global_field( 'header_cta' ) ); ?></a>
    </nav>
  </div>
</header>

<main id="main">
