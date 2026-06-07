<?php
/**
 * ITNW Woodbine functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package ITNW_Woodbine
 */

if ( ! defined( '_S_VERSION' ) ) {
	// Replace the version number of the theme on each release.
	define( '_S_VERSION', '1.0.0' );
}

/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * Note that this function is hooked into the after_setup_theme hook, which
 * runs before the init hook. The init hook is too late for some features, such
 * as indicating support for post thumbnails.
 */
function itnw_woodbine_setup() {
	/*
		* Make theme available for translation.
		* Translations can be filed in the /languages/ directory.
		* If you're building a theme based on ITNW Woodbine, use a find and replace
		* to change 'itnw-woodbine' to the name of your theme in all the template files.
		*/
	load_theme_textdomain( 'itnw-woodbine', get_template_directory() . '/languages' );

	// Add default posts and comments RSS feed links to head.
	add_theme_support( 'automatic-feed-links' );

	/*
		* Let WordPress manage the document title.
		* By adding theme support, we declare that this theme does not use a
		* hard-coded <title> tag in the document head, and expect WordPress to
		* provide it for us.
		*/
	add_theme_support( 'title-tag' );

	/*
		* Enable support for Post Thumbnails on posts and pages.
		*
		* @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
		*/
	add_theme_support( 'post-thumbnails' );

	// This theme uses wp_nav_menu() in one location.
	register_nav_menus(
		array(
			'menu-1' => esc_html__( 'Primary', 'itnw-woodbine' ),
		)
	);

	/*
		* Switch default core markup for search form, comment form, and comments
		* to output valid HTML5.
		*/
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	// Set up the WordPress core custom background feature.
	add_theme_support(
		'custom-background',
		apply_filters(
			'itnw_woodbine_custom_background_args',
			array(
				'default-color' => 'ffffff',
				'default-image' => '',
			)
		)
	);

	// Add theme support for selective refresh for widgets.
	add_theme_support( 'customize-selective-refresh-widgets' );

	/**
	 * Add support for core custom logo.
	 *
	 * @link https://codex.wordpress.org/Theme_Logo
	 */
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 250,
			'width'       => 250,
			'flex-width'  => true,
			'flex-height' => true,
		)
	);
}
add_action( 'after_setup_theme', 'itnw_woodbine_setup' );

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function itnw_woodbine_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'itnw_woodbine_content_width', 640 );
}
add_action( 'after_setup_theme', 'itnw_woodbine_content_width', 0 );

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function itnw_woodbine_widgets_init() {
	register_sidebar(
		array(
			'name'          => esc_html__( 'Sidebar', 'itnw-woodbine' ),
			'id'            => 'sidebar-1',
			'description'   => esc_html__( 'Add widgets here.', 'itnw-woodbine' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'itnw_woodbine_widgets_init' );

/**
 * Enqueue scripts and styles.
 */
function itnw_woodbine_scripts() {
	wp_enqueue_style( 'itnw-woodbine-style', get_stylesheet_uri(), array(), _S_VERSION );
	wp_style_add_data( 'itnw-woodbine-style', 'rtl', 'replace' );

	wp_enqueue_script( 'itnw-woodbine-navigation', get_template_directory_uri() . '/js/navigation.js', array(), _S_VERSION, true );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
	wp_enqueue_script( 'itnw-dropdown', get_template_directory_uri() . '/js/itnw-dropdown.js', array(), _S_VERSION, true );
	wp_enqueue_script( 'itnw-nav-toggle', get_template_directory_uri() . '/js/itnw-nav-toggle.js', array(), _S_VERSION, true );
}
add_action( 'wp_enqueue_scripts', 'itnw_woodbine_scripts' );

/**
 * Implement the Custom Header feature.
 */

require get_template_directory() . '/inc/class-itnw-nav-walker.php';


require get_template_directory() . '/inc/custom-header.php';

/**
 * Custom template tags for this theme.
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * Functions which enhance the theme by hooking into WordPress.
 */
require get_template_directory() . '/inc/template-functions.php';

/**
 * Customizer additions.
 */
require get_template_directory() . '/inc/customizer.php';

/**
 * Load Jetpack compatibility file.
 */
if ( defined( 'JETPACK__VERSION' ) ) {
	require get_template_directory() . '/inc/jetpack.php';
}


/* =============================================================
 * ITNW WOODBINE — CUSTOM ADDITIONS
 * (everything below this line was added for the case-study page)
 * ============================================================= */

/**
 * Enqueue Google Fonts (Montserrat).
 *
 * Weights match the design tokens: 400, 500, 700, 800, 900.
 * display=swap prevents invisible text while the font loads
 * (better for performance / Core Web Vitals).
 */
function itnw_enqueue_fonts() {
	wp_enqueue_style(
		'itnw-google-fonts',
		'https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;700;800;900&display=swap',
		array(),
		null // Google Fonts URLs are versioned upstream; no ?ver needed.
	);
}
add_action( 'wp_enqueue_scripts', 'itnw_enqueue_fonts' );

/**
 * Cache-bust the main stylesheet using its file modified time.
 *
 * _s enqueues style.css with the hard-coded _S_VERSION. This filter
 * swaps that for filemtime() so the browser always loads the freshest
 * compiled CSS after each save/deploy — no manual version bumps.
 *
 * Targets the handle _s uses for the main stylesheet:
 * 'itnw-woodbine-style'.
 */
function itnw_version_stylesheet( $src, $handle ) {
	if ( 'itnw-woodbine-style' === $handle ) {
		$path = get_stylesheet_directory() . '/style.css';
		if ( file_exists( $path ) ) {
			$src = add_query_arg( 'ver', filemtime( $path ), $src );
		}
	}
	return $src;
}
add_filter( 'style_loader_src', 'itnw_version_stylesheet', 10, 2 );

/**
 * ACF: save and load field-group JSON inside the theme's /acf-json
 * folder. This makes the field group portable — ACF writes JSON
 * here and auto-loads it on any install, so activating the theme
 * brings the fields with it (no manual rebuild on deploy).
 *
 * Wrapped so the theme works fine even if ACF isn't active.
 */
function itnw_acf_json_save_point( $path ) {
	return get_stylesheet_directory() . '/acf-json';
}
add_filter( 'acf/settings/save_json', 'itnw_acf_json_save_point' );

function itnw_acf_json_load_point( $paths ) {
	$paths[] = get_stylesheet_directory() . '/acf-json';
	return $paths;
}
add_filter( 'acf/settings/load_json', 'itnw_acf_json_load_point' );