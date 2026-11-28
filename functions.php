<?php
/**
 * Blue Raven theme functions and definitions.
 *
 * @package BlueRaven
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'BLUERAVEN_VERSION', '1.0.5' );
define( 'BLUERAVEN_GITHUB_REPO', 'nuvied/wp_blueraven_website' );

/**
 * Sets up theme defaults and registers support for WordPress features.
 */
function blueraven_setup() {
	load_theme_textdomain( 'blueraven', get_template_directory() . '/languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/main.css' );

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
			'navigation-widgets',
		)
	);

	add_theme_support(
		'custom-logo',
		array(
			'height'      => 60,
			'width'       => 220,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	register_nav_menus(
		array(
			'primary' => esc_html__( 'Primary Navigation', 'blueraven' ),
			'footer'  => esc_html__( 'Footer Navigation', 'blueraven' ),
		)
	);
}
add_action( 'after_setup_theme', 'blueraven_setup' );

/**
 * Set the content width in pixels, based on the theme's design.
 */
function blueraven_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'blueraven_content_width', 760 );
}
add_action( 'after_setup_theme', 'blueraven_content_width', 0 );

/**
 * Register widget areas.
 */
function blueraven_widgets_init() {
	register_sidebar(
		array(
			'name'          => esc_html__( 'Primary Sidebar', 'blueraven' ),
			'id'            => 'sidebar-1',
			'description'   => esc_html__( 'Add widgets here to appear in your sidebar.', 'blueraven' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);

	register_sidebar(
		array(
			'name'          => esc_html__( 'Footer Widgets', 'blueraven' ),
			'id'            => 'footer-1',
			'description'   => esc_html__( 'Add widgets here to appear in the site footer.', 'blueraven' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h3 class="widget-title">',
			'after_title'   => '</h3>',
		)
	);
}
add_action( 'widgets_init', 'blueraven_widgets_init' );

/**
 * Enqueue scripts and styles.
 */
function blueraven_scripts() {
	wp_enqueue_style(
		'blueraven-fonts',
		'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Rajdhani:wght@600;700&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'blueraven-style',
		get_stylesheet_uri(),
		array( 'blueraven-fonts' ),
		BLUERAVEN_VERSION
	);

	wp_enqueue_style(
		'blueraven-main',
		get_template_directory_uri() . '/assets/css/main.css',
		array( 'blueraven-style' ),
		BLUERAVEN_VERSION
	);

	wp_enqueue_script(
		'blueraven-main',
		get_template_directory_uri() . '/assets/js/main.js',
		array(),
		BLUERAVEN_VERSION,
		true
	);

	wp_localize_script(
		'blueraven-main',
		'blueravenData',
		array(
			'assetsUrl'  => trailingslashit( get_template_directory_uri() ) . 'assets/images/',
			'termsUrl'   => home_url( '/terms/' ),
			'privacyUrl' => get_privacy_policy_url() ? get_privacy_policy_url() : home_url( '/privacy-policy/' ),
		)
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'blueraven_scripts' );

/**
 * Custom excerpt length.
 *
 * @param int $length Default excerpt length.
 * @return int
 */
function blueraven_excerpt_length( $length ) {
	return is_admin() ? $length : 26;
}
add_filter( 'excerpt_length', 'blueraven_excerpt_length' );

/**
 * Custom excerpt "more" string.
 *
 * @param string $more Default more string.
 * @return string
 */
function blueraven_excerpt_more( $more ) {
	return is_admin() ? $more : '&hellip;';
}
add_filter( 'excerpt_more', 'blueraven_excerpt_more' );

/**
 * Template tags.
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * GitHub Release auto-updater.
 */
require get_template_directory() . '/inc/class-github-updater.php';
new BlueRaven_GitHub_Updater( BLUERAVEN_GITHUB_REPO );

/**
 * Serve /app-ads.txt and handle ravengamestudio.com redirect.
 */
require get_template_directory() . '/inc/app-ads-and-redirects.php';
