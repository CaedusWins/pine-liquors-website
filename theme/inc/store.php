<?php
/**
 * Store details: defaults, the getter, and formatting helpers.
 *
 * Every business fact the templates print comes through
 * pine_liquors_store(), backed by theme mods set in the Customizer
 * (Appearance → Customize → Store details). Defaults are the confirmed
 * Google Business Profile details, so a fresh install is already correct.
 *
 * @package pine-liquors
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Default values for every store setting.
 *
 * @return array<string,string>
 */
function pine_liquors_store_defaults() {
	return array(
		'name'             => 'Pine Liquors & Spirits',
		'phone'            => '(303) 838-4278',
		'street'           => '67348 US Hwy 285',
		'city'             => 'Pine',
		'region'           => 'CO',
		'postal'           => '80470',
		'hours_open'       => '11:00',
		'hours_close'      => '19:30',
		'closed_dates'     => '12-25, 01-01',
		'rating'           => '4.1',
		'review_count'     => '27',
		'reviews_url'      => 'https://www.google.com/maps?cid=9533997674279434704',
		'review1_text'     => 'Great customer service and extremely friendly staff!',
		'review1_author'   => 'M.',
		'review1_stars'    => '5',
		'review2_text'     => 'Good selection, and has mostly everything you need from a liquor aspect.',
		'review2_author'   => 'Google review',
		'review2_stars'    => '3',
		'hero_sub'         => 'Wine, spirits, beer & more — friendly service, right off Hwy 285.',
		'cat_wine'         => 'Reds, whites & rosés for every occasion — including local favorites from Aspen Peak Cellars.',
		'cat_spirits'      => 'Whiskey, vodka, tequila, gin & more — featuring Hennessy, Grey Goose, Jameson & Elijah Craig.',
		'cat_beer'         => 'Local Colorado craft & national favorites — Colorado Native, New Belgium Voodoo Ranger & Coors Banquet.',
		'cat_mixers'       => 'Mixers, ice, and everything to round out your order.',
		'meta_description' => 'Wine, spirits, beer & mixers on US Hwy 285 in Pine, CO. Open daily 11 AM – 7:30 PM. Friendly service, a serious selection. Call (303) 838-4278.',
	);
}

/**
 * Get one store setting (Customizer value, else the default).
 *
 * @param string $key Setting key from pine_liquors_store_defaults().
 * @return string
 */
function pine_liquors_store( $key ) {
	$defaults = pine_liquors_store_defaults();
	$default  = isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';
	$value    = get_theme_mod( 'pine_' . $key, $default );
	if ( 'closed_dates' === $key ) {
		return (string) $value; // Blank is a real choice here: no closures.
	}
	return ( '' === trim( (string) $value ) ) ? $default : (string) $value;
}

/**
 * Phone number in tel: form, e.g. "+13038384278" (assumes a US number).
 *
 * @return string
 */
function pine_liquors_phone_tel() {
	$digits = preg_replace( '/\D+/', '', pine_liquors_store( 'phone' ) );
	if ( 10 === strlen( $digits ) ) {
		$digits = '1' . $digits;
	}
	return '+' . $digits;
}

/**
 * Phone number escaped for display, kept on one line.
 *
 * @return string Safe HTML.
 */
function pine_liquors_phone_html() {
	return str_replace( array( ' ', '-' ), array( '&nbsp;', '&#8209;' ), esc_html( pine_liquors_store( 'phone' ) ) );
}

/**
 * "67348 US Hwy 285, Pine, CO 80470".
 *
 * @return string
 */
function pine_liquors_address_line() {
	return sprintf(
		'%s, %s, %s %s',
		pine_liquors_store( 'street' ),
		pine_liquors_store( 'city' ),
		pine_liquors_store( 'region' ),
		pine_liquors_store( 'postal' )
	);
}

/**
 * What to ask Google Maps for: the name as well as the address, because
 * another business shares the building and the address alone finds that one.
 *
 * @return string URL-encoded.
 */
function pine_liquors_maps_query() {
	return rawurlencode( pine_liquors_store( 'name' ) . ' ' . pine_liquors_address_line() );
}

/**
 * Google Maps driving-directions link to the store.
 *
 * @return string
 */
function pine_liquors_directions_url() {
	return 'https://www.google.com/maps/dir/?api=1&destination=' . pine_liquors_maps_query();
}

/**
 * Google Maps embed URL for the store.
 *
 * @return string
 */
function pine_liquors_map_embed_url() {
	return 'https://www.google.com/maps?q=' . pine_liquors_maps_query() . '&output=embed';
}

/**
 * Format "19:30" as "7:30 PM" ($short) or "7:30 PM" / "11:00 AM" (long).
 *
 * @param string $hhmm  24-hour time.
 * @param bool   $short Drop ":00" ("11 AM").
 * @return string
 */
function pine_liquors_format_time( $hhmm, $short = true ) {
	if ( ! preg_match( '/^(\d{1,2}):(\d{2})$/', $hhmm, $m ) ) {
		return $hhmm;
	}
	$h      = (int) $m[1] % 24;
	$min    = (int) $m[2];
	$suffix = $h < 12 ? 'AM' : 'PM';
	$h12    = $h % 12 ? $h % 12 : 12;
	if ( $short && 0 === $min ) {
		return $h12 . ' ' . $suffix;
	}
	return sprintf( '%d:%02d %s', $h12, $min, $suffix );
}

/**
 * "11 AM – 7:30 PM" (short) or "11:00 AM – 7:30 PM" (long).
 *
 * @param bool $short Short form.
 * @return string
 */
function pine_liquors_hours_range( $short = true ) {
	return pine_liquors_format_time( pine_liquors_store( 'hours_open' ), $short )
		. ' – '
		. pine_liquors_format_time( pine_liquors_store( 'hours_close' ), $short );
}

/**
 * Star glyphs for a rating, e.g. 4.1 → "★★★★☆".
 *
 * @param float|string $rating 0–5.
 * @return string
 */
function pine_liquors_stars( $rating ) {
	$full = max( 0, min( 5, (int) round( (float) $rating ) ) );
	return str_repeat( '★', $full ) . str_repeat( '☆', 5 - $full );
}

/**
 * URL to a file in the theme's assets/ folder.
 *
 * @param string $file Path inside assets/.
 * @return string
 */
function pine_liquors_asset( $file ) {
	return get_theme_file_uri( 'assets/' . ltrim( $file, '/' ) );
}

/**
 * Print a <picture> for one of the theme photos: WebP size variants from
 * assets/web/ with the JPG in assets/ as the fallback.
 *
 * @param string    $name        Base file name, e.g. "gin-shelf".
 * @param string    $alt         Alt text.
 * @param int       $width       Intrinsic width of the JPG.
 * @param int       $height      Intrinsic height of the JPG.
 * @param string    $sizes       The sizes attribute.
 * @param int[]     $descriptors Real pixel widths of the 800/1200/1920 files
 *                               (smaller for portrait photos).
 */
function pine_liquors_picture( $name, $alt, $width, $height, $sizes, $descriptors = array( 800, 1200, 1920 ) ) {
	$srcset = array();
	foreach ( array( 800, 1200, 1920 ) as $i => $variant ) {
		$srcset[] = esc_url( pine_liquors_asset( "web/{$name}-{$variant}.webp" ) ) . ' ' . (int) $descriptors[ $i ] . 'w';
	}
	printf(
		'<picture><source type="image/webp" sizes="%1$s" srcset="%2$s"><img src="%3$s" alt="%4$s" loading="lazy" decoding="async" width="%5$d" height="%6$d"></picture>',
		esc_attr( $sizes ),
		esc_attr( implode( ', ', $srcset ) ),
		esc_url( pine_liquors_asset( $name . '.jpg' ) ),
		esc_attr( $alt ),
		(int) $width,
		(int) $height
	);
}

/**
 * Link to a section of the homepage: "#shop" on the front page, otherwise
 * "https://site/#shop", so the menu works from inner pages too.
 *
 * @param string $id Section id without "#".
 * @return string
 */
function pine_liquors_section_url( $id ) {
	return ( is_front_page() ? '' : home_url( '/' ) ) . '#' . $id;
}
