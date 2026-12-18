<?php
/**
 * Site header: <head>, age gate, sticky header with the mobile menu.
 *
 * @package pine-liquors
 */

?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?><?php pine_liquors_body_data_attributes(); ?>>
<?php wp_body_open(); ?>

	<a class="skip-link" href="#main"><?php esc_html_e( 'Skip to content', 'pine-liquors' ); ?></a>

	<!-- Age verification gate (shown only when <html> has .age-pending) -->
	<div id="age-gate" class="age-gate" role="dialog" aria-modal="true" aria-labelledby="age-gate-title" aria-describedby="age-gate-desc">
		<div class="age-gate__box">
			<img class="age-gate__mark" src="<?php echo esc_url( pine_liquors_asset( 'icon.svg' ) ); ?>" alt="" width="56" height="56">
			<p class="age-gate__brand"><?php echo esc_html( strtoupper( pine_liquors_store( 'name' ) ) ); ?></p>
			<h2 id="age-gate-title" class="age-gate__title"><?php esc_html_e( 'Are you 21 or older?', 'pine-liquors' ); ?></h2>
			<p id="age-gate-desc" class="age-gate__sub"><?php esc_html_e( 'You must be of legal drinking age to enter this site.', 'pine-liquors' ); ?></p>
			<div class="age-gate__actions">
				<button id="age-yes" type="button" class="btn btn--gold"><?php esc_html_e( "Yes, I'm 21+", 'pine-liquors' ); ?></button>
				<button id="age-no" type="button" class="btn btn--ghost"><?php esc_html_e( 'No', 'pine-liquors' ); ?></button>
			</div>
			<p id="age-blocked" class="age-gate__blocked" role="alert" hidden>
				<?php esc_html_e( 'Sorry — you must be 21 or older to view this site.', 'pine-liquors' ); ?>
			</p>
		</div>
	</div>

	<div id="site" class="site">

		<header id="header" class="header">
			<div class="container header__inner">
				<a href="<?php echo esc_url( is_front_page() ? '#top' : home_url( '/' ) ); ?>" class="wordmark">PINE <span>LIQUORS &amp; SPIRITS</span></a>
				<nav id="site-nav" class="nav" aria-label="<?php esc_attr_e( 'Main', 'pine-liquors' ); ?>">
					<?php pine_liquors_nav_links(); ?>
				</nav>
				<a href="tel:<?php echo esc_attr( pine_liquors_phone_tel() ); ?>" class="btn btn--gold btn--sm header__call"><?php echo esc_html( str_replace( ' ', "\u{00A0}", __( 'Call Now', 'pine-liquors' ) ) ); ?></a>
				<button type="button" class="nav-toggle" aria-expanded="false" aria-controls="site-nav">
					<span class="visually-hidden"><?php esc_html_e( 'Menu', 'pine-liquors' ); ?></span>
					<span class="nav-toggle__bars" aria-hidden="true"><span class="nav-toggle__mid"></span></span>
				</button>
			</div>
		</header>

		<main id="main" tabindex="-1">
