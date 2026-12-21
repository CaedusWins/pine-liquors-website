<?php
/**
 * Pine Liquors & Spirits theme bootstrap.
 *
 * @package pine-liquors
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'PINE_LIQUORS_VERSION', '1.1.1' );

require get_template_directory() . '/inc/store.php';
require get_template_directory() . '/inc/customizer.php';
require get_template_directory() . '/inc/head.php';
require get_template_directory() . '/inc/navigation.php';

/**
 * Theme supports and menus.
 */
function pine_liquors_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'align-wide' );

	register_nav_menus(
		array(
			'primary' => __( 'Main menu', 'pine-liquors' ),
		)
	);
}
add_action( 'after_setup_theme', 'pine_liquors_setup' );

/**
 * Version a theme file by its modification time so browsers pick up changes.
 *
 * @param string $relative Path inside the theme.
 * @return string
 */
function pine_liquors_asset_version( $relative ) {
	$path = get_theme_file_path( $relative );
	return file_exists( $path ) ? (string) filemtime( $path ) : PINE_LIQUORS_VERSION;
}

/**
 * Styles and scripts.
 */
function pine_liquors_enqueue() {
	wp_enqueue_style(
		'pine-liquors-fonts',
		'https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,400;0,9..144,500;0,9..144,600;1,9..144,400;1,9..144,500&display=swap',
		array(),
		null
	);
	wp_enqueue_style( 'pine-liquors-site', get_theme_file_uri( 'site.css' ), array(), pine_liquors_asset_version( 'site.css' ) );
	wp_enqueue_style( 'pine-liquors-wp', get_stylesheet_uri(), array( 'pine-liquors-site' ), pine_liquors_asset_version( 'style.css' ) );

	wp_enqueue_script(
		'pine-liquors-site',
		get_theme_file_uri( 'site.js' ),
		array(),
		pine_liquors_asset_version( 'site.js' ),
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
}
add_action( 'wp_enqueue_scripts', 'pine_liquors_enqueue' );

/**
 * Keep the front end lean: no emoji polyfill (the theme uses native emoji).
 */
function pine_liquors_trim_head() {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
}
add_action( 'init', 'pine_liquors_trim_head' );

/**
 * Homepage <title>: "Pine Liquors & Spirits — Liquor Store in Pine, Colorado"
 * instead of WordPress's "Site Title – Tagline".
 *
 * @param string $title Title (empty unless something already set it).
 * @return string
 */
function pine_liquors_front_page_title( $title ) {
	if ( is_front_page() && '' === $title ) {
		/* translators: 1: store name, 2: city */
		return sprintf( __( '%1$s — Liquor Store in %2$s, Colorado', 'pine-liquors' ), pine_liquors_store( 'name' ), pine_liquors_store( 'city' ) );
	}
	return $title;
}
add_filter( 'pre_get_document_title', 'pine_liquors_front_page_title' );

/**
 * Body attributes the front-end script reads (store hours, 24-hour HH:MM, and closed dates).
 */
function pine_liquors_body_data_attributes() {
	printf(
		' data-hours-open="%s" data-hours-close="%s" data-closed-dates="%s"',
		esc_attr( pine_liquors_store( 'hours_open' ) ),
		esc_attr( pine_liquors_store( 'hours_close' ) ),
		esc_attr( pine_liquors_store( 'closed_dates' ) )
	);
}
