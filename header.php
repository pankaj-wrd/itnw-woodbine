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
	 * main content, bypassing the nav. _s ships this; we keep it because
	 * accessibility is a core requirement of the brief.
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
			 * and pipe. Links to home. The <img> alt carries the brand name
			 * for screen readers; aria-label on the link reinforces it.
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
			 * <nav> is a landmark; aria-label distinguishes it from any other
			 * nav on the page. The hamburger button is for mobile and exposes
			 * its state with aria-expanded (toggled by _s's navigation.js).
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

				<ul id="primary-menu" class="nav-menu">

					<li class="menu-item">
						<a href="<?php echo esc_url( home_url( '/work/' ) ); ?>">
							<?php esc_html_e( 'Work', 'itnw-woodbine' ); ?>
						</a>
					</li>

					<?php
					/*
					 * CAPABILITIES dropdown.
					 * The toggle is a real <button> (not a link) because it
					 * performs an action (open/close), not navigation. ARIA:
					 *  - aria-haspopup="true"  : tells AT a submenu exists
					 *  - aria-expanded         : reflects open/closed state
					 *  - aria-controls         : points to the submenu id
					 * Keyboard behaviour (Enter/Space toggle, Esc close,
					 * click-outside close) is handled in itnw-dropdown.js.
					 */
					?>
					<li class="menu-item menu-item--has-dropdown">
						<button type="button"
						        class="dropdown-toggle"
						        aria-haspopup="true"
						        aria-expanded="false"
						        aria-controls="capabilities-submenu">
							<?php esc_html_e( 'Capabilities', 'itnw-woodbine' ); ?>
							<span class="dropdown-toggle__icon" aria-hidden="true"></span>
						</button>

						<ul id="capabilities-submenu" class="sub-menu" hidden>
							<li class="menu-item">
								<a href="#"><?php esc_html_e( 'Service A', 'itnw-woodbine' ); ?></a>
							</li>
							<li class="menu-item">
								<a href="#"><?php esc_html_e( 'Service B', 'itnw-woodbine' ); ?></a>
							</li>
							<li class="menu-item">
								<a href="#"><?php esc_html_e( 'Service C', 'itnw-woodbine' ); ?></a>
							</li>
						</ul>
					</li>

					<li class="menu-item">
						<a href="<?php echo esc_url( home_url( '/insights/' ) ); ?>">
							<?php esc_html_e( 'Insights', 'itnw-woodbine' ); ?>
						</a>
					</li>

					<li class="menu-item menu-item--cta">
						<a class="btn btn--primary"
						   href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">
							<?php esc_html_e( 'Contact', 'itnw-woodbine' ); ?>
						</a>
					</li>

				</ul><!-- #primary-menu -->
			</nav><!-- #site-navigation -->

		</div><!-- .site-header__inner -->
	</header><!-- #masthead -->