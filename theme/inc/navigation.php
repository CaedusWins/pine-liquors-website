<?php
/**
 * Main menu: a WordPress menu if one is assigned to "Main menu", otherwise
 * the homepage section links (which work from inner pages too).
 *
 * @package pine-liquors
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Default section links used when no menu is assigned.
 *
 * @return array<string,string> id => label
 */
function pine_liquors_default_sections() {
	return array(
		'shop'      => __( 'Shop', 'pine-liquors' ),
		'selection' => __( 'Selection', 'pine-liquors' ),
		'location'  => __( 'Location', 'pine-liquors' ),
		'reviews'   => __( 'Reviews', 'pine-liquors' ),
		'contact'   => __( 'Contact', 'pine-liquors' ),
	);
}

/**
 * Print the <a> links inside <nav id="site-nav">.
 */
function pine_liquors_nav_links() {
	if ( has_nav_menu( 'primary' ) ) {
		$items = wp_get_nav_menu_items( get_nav_menu_locations()['primary'] );
		foreach ( (array) $items as $item ) {
			if ( (int) $item->menu_item_parent ) {
				continue; // The design has a single level of links.
			}
			printf( '<a href="%s">%s</a>', esc_url( $item->url ), esc_html( $item->title ) );
		}
		return;
	}
	foreach ( pine_liquors_default_sections() as $id => $label ) {
		printf( '<a href="%s">%s</a>', esc_url( pine_liquors_section_url( $id ) ), esc_html( $label ) );
	}
}
