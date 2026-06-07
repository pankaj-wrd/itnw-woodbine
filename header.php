<?php
/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything
 * up until <div id="content">.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package ITNW_Woodbine
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div id="page" class="site">

	<?php
	/*
	 * Skip link — lets keyboard / screen-reader users jump straight to the
	 * main content, bypassing the nav.
	 */
	?>
	<a class="skip-link screen-reader-text" href="#primary">
		<?php esc_html_e( 'Skip to content', 'itnw-woodbine' ); ?>
	</a>

	<header id="masthead" class="site-header">
		<div class="site-header__inner">

			<?php
			/*
			 * SITE BRANDING / LOGO
			 * Direct SVG reference for pixel-perfect control of the chevron
			 * and pipe. The <img> alt carries the brand name for screen
			 * readers; aria-label on the link reinforces it.
			 */
			?>
			<div class="site-branding">
				<a class="site-branding__link"
				   href="<?php echo esc_url( home_url( '/' ) ); ?>"
				   rel="home"
				   aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?> — home">
					<img class="site-branding__logo"
					     src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/logo.svg' ); ?>"
					     alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>"
					     width="520" height="44" />
				</a>
			</div><!-- .site-branding -->

			<?php
			/*
			 * PRIMARY NAVIGATION
			 * Editable in Appearance > Menus (assign a menu to the "Primary"
			 * location). The custom ITNW_Nav_Walker renders an item that has
			 * children as an accessible <button> dropdown, and an item with
			 * the CSS class "cta" as the red CONTACT button. Keyboard /
			 * screen-reader behaviour is handled by itnw-dropdown.js and
			 * itnw-nav-toggle.js.
			 */
			?>
			<nav id="site-navigation"
			     class="main-navigation"
			     aria-label="<?php esc_attr_e( 'Primary', 'itnw-woodbine' ); ?>">

				<button class="menu-toggle"
				        aria-controls="primary-menu"
				        aria-expanded="false">
					<span class="menu-toggle__bar" aria-hidden="true"></span>
					<span class="screen-reader-text"><?php esc_html_e( 'Menu', 'itnw-woodbine' ); ?></span>
				</button>

				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'menu-1',
						'container'      => false,
						'menu_id'        => 'primary-menu',
						'menu_class'     => 'nav-menu',
						'depth'          => 2,
						'walker'         => new ITNW_Nav_Walker(),
						'fallback_cb'    => false,
					)
				);
				?>

			</nav><!-- #site-navigation -->

		</div><!-- .site-header__inner -->
	</header><!-- #masthead -->