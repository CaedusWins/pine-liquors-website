<?php
/**
 * Customizer: Appearance → Customize → Store details.
 *
 * Lets the store owner change hours, phone, address, ratings, the two
 * featured reviews and the category blurbs without touching code.
 *
 * @package pine-liquors
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Sanitize a 24-hour "HH:MM" time; invalid input falls back to the old value.
 *
 * @param string               $value   Input.
 * @param WP_Customize_Setting $setting Setting.
 * @return string
 */
function pine_liquors_sanitize_time( $value, $setting ) {
	$value = trim( (string) $value );
	if ( preg_match( '/^([01]?\d|2[0-3]):([0-5]\d)$/', $value, $m ) ) {
		return sprintf( '%02d:%s', (int) $m[1], $m[2] );
	}
	return $setting->default;
}

/**
 * Sanitize the closed-dates list: keeps real MM-DD / YYYY-MM-DD dates, drops
 * anything else, and returns them comma-separated.
 *
 * @param string $value Input, separated by commas, spaces or new lines.
 * @return string
 */
function pine_liquors_sanitize_dates( $value ) {
	$dates = array();
	foreach ( preg_split( '/[\s,]+/', (string) $value, -1, PREG_SPLIT_NO_EMPTY ) as $date ) {
		// 2000 was a leap year, so a yearly 02-29 is accepted.
		if ( preg_match( '/^(?:(\d{4})-)?(\d{2})-(\d{2})$/', $date, $m )
			&& checkdate( (int) $m[2], (int) $m[3], '' === $m[1] ? 2000 : max( 1, (int) $m[1] ) ) ) {
			$dates[] = $date;
		}
	}
	return implode( ', ', array_unique( $dates ) );
}

/**
 * Sanitize a rating between 0 and 5 with one decimal.
 *
 * @param string $value Input.
 * @return string
 */
function pine_liquors_sanitize_rating( $value ) {
	return number_format( max( 0, min( 5, (float) $value ) ), 1, '.', '' );
}

/**
 * Sanitize a whole number of stars (1–5).
 *
 * @param string $value Input.
 * @return string
 */
function pine_liquors_sanitize_stars( $value ) {
	return (string) max( 1, min( 5, absint( $value ) ) );
}

/**
 * Register the Store details panel.
 *
 * @param WP_Customize_Manager $wp_customize Customizer.
 */
function pine_liquors_customize_register( $wp_customize ) {
	$defaults = pine_liquors_store_defaults();

	$wp_customize->add_panel(
		'pine_store',
		array(
			'title'       => __( 'Store details', 'pine-liquors' ),
			'description' => __( 'Hours, contact details, reviews and category text shown across the site.', 'pine-liquors' ),
			'priority'    => 30,
		)
	);

	$sections = array(
		'pine_store_contact'  => __( 'Hours & contact', 'pine-liquors' ),
		'pine_store_reviews'  => __( 'Rating & reviews', 'pine-liquors' ),
		'pine_store_homepage' => __( 'Homepage text', 'pine-liquors' ),
	);
	foreach ( $sections as $id => $title ) {
		$wp_customize->add_section( $id, array( 'title' => $title, 'panel' => 'pine_store' ) );
	}

	// key => [section, label, control type, sanitize callback, description].
	$fields = array(
		'hours_open'       => array( 'pine_store_contact', __( 'Opens at (24-hour, e.g. 11:00)', 'pine-liquors' ), 'text', 'pine_liquors_sanitize_time', __( 'Same hours every day. Used for the live “Open now / Closed” status, in Colorado time.', 'pine-liquors' ) ),
		'hours_close'      => array( 'pine_store_contact', __( 'Closes at (24-hour, e.g. 19:30)', 'pine-liquors' ), 'text', 'pine_liquors_sanitize_time', '' ),
		'closed_dates'     => array( 'pine_store_contact', __( 'Closed all day on', 'pine-liquors' ), 'textarea', 'pine_liquors_sanitize_dates', __( 'Holidays, separated by commas. 12-25 repeats every year; 2027-01-02 is that one day. The live status shows “Closed today”.', 'pine-liquors' ) ),
		'phone'            => array( 'pine_store_contact', __( 'Phone number', 'pine-liquors' ), 'text', 'sanitize_text_field', '' ),
		'street'           => array( 'pine_store_contact', __( 'Street address', 'pine-liquors' ), 'text', 'sanitize_text_field', '' ),
		'city'             => array( 'pine_store_contact', __( 'City', 'pine-liquors' ), 'text', 'sanitize_text_field', '' ),
		'region'           => array( 'pine_store_contact', __( 'State', 'pine-liquors' ), 'text', 'sanitize_text_field', '' ),
		'postal'           => array( 'pine_store_contact', __( 'ZIP code', 'pine-liquors' ), 'text', 'sanitize_text_field', '' ),
		'rating'           => array( 'pine_store_reviews', __( 'Google rating (0–5)', 'pine-liquors' ), 'text', 'pine_liquors_sanitize_rating', '' ),
		'review_count'     => array( 'pine_store_reviews', __( 'Number of Google reviews', 'pine-liquors' ), 'number', 'absint', '' ),
		'reviews_url'      => array( 'pine_store_reviews', __( 'Link to the Google reviews', 'pine-liquors' ), 'url', 'esc_url_raw', __( 'Paste the store’s Google Business Profile or reviews link.', 'pine-liquors' ) ),
		'review1_text'     => array( 'pine_store_reviews', __( 'Review 1 — quote', 'pine-liquors' ), 'textarea', 'sanitize_textarea_field', '' ),
		'review1_author'   => array( 'pine_store_reviews', __( 'Review 1 — name', 'pine-liquors' ), 'text', 'sanitize_text_field', '' ),
		'review1_stars'    => array( 'pine_store_reviews', __( 'Review 1 — stars (1–5)', 'pine-liquors' ), 'number', 'pine_liquors_sanitize_stars', '' ),
		'review2_text'     => array( 'pine_store_reviews', __( 'Review 2 — quote', 'pine-liquors' ), 'textarea', 'sanitize_textarea_field', '' ),
		'review2_author'   => array( 'pine_store_reviews', __( 'Review 2 — name', 'pine-liquors' ), 'text', 'sanitize_text_field', '' ),
		'review2_stars'    => array( 'pine_store_reviews', __( 'Review 2 — stars (1–5)', 'pine-liquors' ), 'number', 'pine_liquors_sanitize_stars', '' ),
		'hero_sub'         => array( 'pine_store_homepage', __( 'Line under the main headline', 'pine-liquors' ), 'textarea', 'sanitize_textarea_field', '' ),
		'cat_wine'         => array( 'pine_store_homepage', __( 'Wine — description', 'pine-liquors' ), 'textarea', 'sanitize_textarea_field', '' ),
		'cat_spirits'      => array( 'pine_store_homepage', __( 'Spirits — description', 'pine-liquors' ), 'textarea', 'sanitize_textarea_field', '' ),
		'cat_beer'         => array( 'pine_store_homepage', __( 'Beer — description', 'pine-liquors' ), 'textarea', 'sanitize_textarea_field', '' ),
		'cat_mixers'       => array( 'pine_store_homepage', __( 'Mixers & More — description', 'pine-liquors' ), 'textarea', 'sanitize_textarea_field', '' ),
		'meta_description' => array( 'pine_store_homepage', __( 'Search-result description', 'pine-liquors' ), 'textarea', 'sanitize_textarea_field', __( 'Shown by Google under the site name. About 150 characters.', 'pine-liquors' ) ),
	);

	foreach ( $fields as $key => $f ) {
		list( $section, $label, $type, $sanitize, $description ) = $f;
		$wp_customize->add_setting(
			'pine_' . $key,
			array(
				'default'           => $defaults[ $key ],
				'sanitize_callback' => $sanitize,
				'transport'         => 'refresh',
			)
		);
		$control = array(
			'section'     => $section,
			'label'       => $label,
			'type'        => $type,
			'description' => $description,
		);
		if ( 'number' === $type ) {
			$control['input_attrs'] = ( 'review_count' === $key ) ? array( 'min' => 0 ) : array( 'min' => 1, 'max' => 5 );
		}
		$wp_customize->add_control( 'pine_' . $key, $control );
	}
}
add_action( 'customize_register', 'pine_liquors_customize_register' );
