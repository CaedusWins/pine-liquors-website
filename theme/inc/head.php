<?php
/**
 * Everything printed into <head>: age-gate pre-paint script, meta
 * description, social share tags, icons, hero preload and the
 * LiquorStore structured data.
 *
 * @package pine-liquors
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Runs before first paint: flags JS, shows the age gate unless this
 * visitor confirmed 21+ within the last 30 days, and handles the gate's
 * buttons itself so the gate never depends on site.js loading. Must stay
 * identical to the inline script in prototype/index.html.
 */
function pine_liquors_head_prepaint() {
	?>
<script>
(function () {
  // KEEP IN SYNC: prototype/index.html <head> and theme/inc/head.php.
  // Runs before first paint. Owns the whole age gate, so it works even if
  // script.js never loads (blocked, flaky connection, bad deploy).
  var root = document.documentElement;
  var KEY = 'pl-age-ok';
  root.classList.add('js');
  var ok = false;
  try { ok = Date.now() - Number(localStorage.getItem(KEY)) < 2592000000; } catch (e) { /* storage blocked */ }
  if (!ok) root.classList.add('age-pending');

  document.addEventListener('click', function (e) {
    var btn = e.target.closest ? e.target.closest('#age-yes, #age-no') : null;
    if (!btn) return;
    if (btn.id === 'age-yes') {
      try { localStorage.setItem(KEY, String(Date.now())); } catch (err) { /* storage blocked */ }
      root.classList.remove('age-pending');
      var site = document.getElementById('site');
      if (site) site.inert = false;
      var main = document.getElementById('main');
      if (main) main.focus({ preventScroll: true });
      document.dispatchEvent(new Event('pl:age-ok'));
    } else {
      btn.parentNode.hidden = true;
      document.getElementById('age-blocked').hidden = false;
    }
  });

  document.addEventListener('DOMContentLoaded', function () {
    if (!root.classList.contains('age-pending')) return;
    var site = document.getElementById('site');
    if (site) site.inert = true;
    var yes = document.getElementById('age-yes');
    if (yes) yes.focus();
  });

  // If script.js never ran, fall back to the no-JS layout (nothing hidden
  // waiting for an animation, menu links shown inline).
  window.addEventListener('load', function () {
    if (!window.plSiteLoaded) root.classList.remove('js');
  });
})();
</script>
	<?php
}
add_action( 'wp_head', 'pine_liquors_head_prepaint', 1 );

/**
 * True when an SEO plugin is handling descriptions / social tags.
 *
 * @return bool
 */
function pine_liquors_seo_plugin_active() {
	return defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' ) || class_exists( 'The_SEO_Framework\Load' );
}

/**
 * Meta description, theme colour, social share tags and icons.
 */
function pine_liquors_head_meta() {
	echo '<meta name="theme-color" content="#100d0c">' . "\n";
	echo '<meta name="format-detection" content="telephone=no">' . "\n";

	// Theme icons, unless the owner set a Site Icon in the Customizer.
	if ( ! has_site_icon() ) {
		printf( '<link rel="icon" href="%s" type="image/svg+xml">' . "\n", esc_url( pine_liquors_asset( 'icon.svg' ) ) );
		printf( '<link rel="icon" href="%s" type="image/png" sizes="192x192">' . "\n", esc_url( pine_liquors_asset( 'icon-192.png' ) ) );
		printf( '<link rel="apple-touch-icon" href="%s">' . "\n", esc_url( pine_liquors_asset( 'icon-180.png' ) ) );
	}

	if ( is_front_page() ) {
		printf( '<link rel="preload" as="image" type="image/webp" href="%s" media="(max-width: 800px)">' . "\n", esc_url( pine_liquors_asset( 'web/spirits-aisle-wide-800.webp' ) ) );
		printf( '<link rel="preload" as="image" type="image/webp" href="%s" media="(min-width: 801px)">' . "\n", esc_url( pine_liquors_asset( 'web/spirits-aisle-wide-1920.webp' ) ) );
	}

	if ( pine_liquors_seo_plugin_active() ) {
		return;
	}

	$name        = pine_liquors_store( 'name' );
	$description = is_front_page() ? pine_liquors_store( 'meta_description' ) : '';
	if ( is_singular() && ! is_front_page() && has_excerpt() ) {
		$description = get_the_excerpt();
	}
	$title = is_front_page() ? $name . ' — ' . pine_liquors_store( 'city' ) . ', Colorado' : wp_get_document_title();
	$url   = is_singular() ? get_permalink() : home_url( '/' );

	if ( $description ) {
		printf( '<meta name="description" content="%s">' . "\n", esc_attr( $description ) );
	}
	if ( is_front_page() ) {
		printf( '<link rel="canonical" href="%s">' . "\n", esc_url( home_url( '/' ) ) );
	}
	$og = array(
		'og:type'      => 'website',
		'og:site_name' => $name,
		'og:title'     => $title,
		'og:url'       => $url,
		'og:image'     => pine_liquors_asset( 'og-image.jpg' ),
	);
	if ( $description ) {
		$og['og:description'] = $description;
	}
	foreach ( $og as $property => $content ) {
		$escaped = ( 'og:url' === $property || 'og:image' === $property ) ? esc_url( $content ) : esc_attr( $content );
		printf( '<meta property="%s" content="%s">' . "\n", esc_attr( $property ), $escaped ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above.
	}
	echo '<meta property="og:image:width" content="1200">' . "\n";
	echo '<meta property="og:image:height" content="630">' . "\n";
	echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
}
add_action( 'wp_head', 'pine_liquors_head_meta', 2 );

/**
 * LiquorStore structured data (homepage only). No aggregateRating on
 * purpose: marking up Google's reviews on your own site is against
 * Google's structured-data guidelines.
 */
function pine_liquors_structured_data() {
	if ( ! is_front_page() ) {
		return;
	}
	$data = array(
		'@context'                  => 'https://schema.org',
		'@type'                     => 'LiquorStore',
		'name'                      => pine_liquors_store( 'name' ),
		'url'                       => home_url( '/' ),
		'image'                     => pine_liquors_asset( 'og-image.jpg' ),
		'telephone'                 => pine_liquors_phone_tel(),
		'address'                   => array(
			'@type'           => 'PostalAddress',
			'streetAddress'   => pine_liquors_store( 'street' ),
			'addressLocality' => pine_liquors_store( 'city' ),
			'addressRegion'   => pine_liquors_store( 'region' ),
			'postalCode'      => pine_liquors_store( 'postal' ),
			'addressCountry'  => 'US',
		),
		'hasMap'                    => 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode( pine_liquors_store( 'name' ) . ' ' . pine_liquors_address_line() ),
		'openingHoursSpecification' => array(
			array(
				'@type'     => 'OpeningHoursSpecification',
				'dayOfWeek' => array( 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday' ),
				'opens'     => pine_liquors_store( 'hours_open' ),
				'closes'    => pine_liquors_store( 'hours_close' ),
			),
		),
	);
	echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
}
add_action( 'wp_head', 'pine_liquors_structured_data', 3 );
