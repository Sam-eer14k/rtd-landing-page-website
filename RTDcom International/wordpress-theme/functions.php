<?php
/**
 * RTDcom International theme functions.
 *
 * @package rtdcom
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'rtdcom_setup' ) ) {
	/**
	 * Basic theme support.
	 */
	function rtdcom_setup() {
		add_theme_support( 'title-tag' );
		add_theme_support( 'custom-logo' );
		add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
		register_nav_menus(
			array(
				'primary' => __( 'Primary Menu', 'rtdcom' ),
			)
		);
	}
}
add_action( 'after_setup_theme', 'rtdcom_setup' );

/**
 * Enqueue styles, fonts and scripts.
 */
function rtdcom_assets() {
	// Google Fonts.
	wp_enqueue_style(
		'rtdcom-fonts',
		'https://fonts.googleapis.com/css2?family=Sora:wght@500;600;700;800&family=Inter:wght@400;500;600;700&display=swap',
		array(),
		null
	);

	// Font Awesome icons.
	wp_enqueue_style(
		'rtdcom-fontawesome',
		'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css',
		array(),
		'6.5.1'
	);

	// Main theme stylesheet (style.css in theme root).
	wp_enqueue_style(
		'rtdcom-style',
		get_stylesheet_uri(),
		array(),
		wp_get_theme()->get( 'Version' )
	);

	// Interactions.
	wp_enqueue_script(
		'rtdcom-main',
		get_template_directory_uri() . '/assets/main.js',
		array(),
		wp_get_theme()->get( 'Version' ),
		true
	);
}
add_action( 'wp_enqueue_scripts', 'rtdcom_assets' );

/**
 * Output the site favicon from the bundled PNG when no Site Icon is set.
 */
function rtdcom_favicon() {
	if ( has_site_icon() ) {
		return;
	}
	echo '<link rel="icon" type="image/png" href="' . esc_url( get_template_directory_uri() . '/assets/favicon.png' ) . '">' . "\n";
}
add_action( 'wp_head', 'rtdcom_favicon' );
