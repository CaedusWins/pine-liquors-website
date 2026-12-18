<?php
/**
 * The homepage — the one-page store site. Markup mirrors
 * prototype/index.html; store facts come from pine_liquors_store().
 *
 * @package pine-liquors
 */

get_header();

$pine_tel        = pine_liquors_phone_tel();
$pine_phone_html = pine_liquors_phone_html(); // Escaped in the helper.
$pine_rating     = pine_liquors_store( 'rating' );
$pine_count      = pine_liquors_store( 'review_count' );
$pine_stars      = pine_liquors_stars( $pine_rating );
/* translators: %s: rating, e.g. 4.1 */
$pine_rating_label = sprintf( __( 'Rated %s out of 5 stars', 'pine-liquors' ), $pine_rating );
/* translators: %s: number of reviews */
$pine_count_label = sprintf( _n( '%s Google review', '%s Google reviews', (int) $pine_count, 'pine-liquors' ), number_format_i18n( (int) $pine_count ) );
/* translators: %s: opening hours, e.g. 11 AM – 7:30 PM */
$pine_open_daily = sprintf( __( 'Open daily · %s', 'pine-liquors' ), pine_liquors_hours_range() );

$pine_categories = array(
	'wine'    => array( __( 'Wine', 'pine-liquors' ), '🍷', 'card card--feature' ),
	'spirits' => array( __( 'Spirits', 'pine-liquors' ), '🥃', 'card' ),
	'beer'    => array( __( 'Beer', 'pine-liquors' ), '🍺', 'card' ),
	'mixers'  => array( __( 'Mixers & More', 'pine-liquors' ), '🧊', 'card' ),
);
?>

			<section id="top" class="hero">
				<div class="hero__photo" aria-hidden="true"></div>
				<div class="hero__glow" aria-hidden="true"></div>
				<p class="hero__wordmark-bg" aria-hidden="true">PINE</p>
				<div class="hero__spotlight" aria-hidden="true"></div>
				<div class="container hero__grid">
					<div class="hero__content">
						<p class="eyebrow reveal"><?php echo esc_html( pine_liquors_store( 'city' ) . ', Colorado' ); ?></p>
						<h1 class="hero__title reveal">
							<span class="line"><span><?php esc_html_e( 'Your neighborhood', 'pine-liquors' ); ?></span></span>
							<span class="line"><span><?php esc_html_e( 'liquor store,', 'pine-liquors' ); ?> <em><?php esc_html_e( 'done right.', 'pine-liquors' ); ?></em></span></span>
						</h1>
						<p class="hero__sub reveal"><?php echo esc_html( pine_liquors_store( 'hero_sub' ) ); ?></p>
						<div class="hero__actions reveal">
							<a href="#location" class="btn btn--gold"><?php esc_html_e( 'Get Directions', 'pine-liquors' ); ?></a>
							<a href="#shop" class="link-arrow"><?php esc_html_e( 'Shop by category →', 'pine-liquors' ); ?></a>
						</div>
					</div>
					<div class="hero__card reveal">
						<div class="hero__card-rating">
							<span class="hero__card-number" data-count-to="<?php echo esc_attr( $pine_rating ); ?>"><?php echo esc_html( $pine_rating ); ?></span>
							<span class="hero__card-stars">
								<span role="img" aria-label="<?php echo esc_attr( $pine_rating_label ); ?>"><?php echo esc_html( $pine_stars ); ?></span>
								<span class="hero__card-count"><?php echo esc_html( $pine_count_label ); ?></span>
							</span>
						</div>
						<div class="hero__card-divider"></div>
						<dl class="hero__card-facts">
							<div>
								<dt><?php esc_html_e( 'Today', 'pine-liquors' ); ?></dt>
								<dd class="store-status" data-status><span class="status-dot" aria-hidden="true"></span><span data-status-text><?php echo esc_html( $pine_open_daily ); ?></span></dd>
							</div>
							<div>
								<dt><?php esc_html_e( 'Address', 'pine-liquors' ); ?></dt>
								<dd><?php echo esc_html( pine_liquors_address_line() ); ?></dd>
							</div>
							<div>
								<dt><?php esc_html_e( 'Phone', 'pine-liquors' ); ?></dt>
								<dd><a href="tel:<?php echo esc_attr( $pine_tel ); ?>"><?php echo $pine_phone_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a></dd>
							</div>
						</dl>
						<a href="<?php echo esc_url( pine_liquors_directions_url() ); ?>" target="_blank" rel="noopener" class="btn btn--outline btn--block"><?php esc_html_e( 'Get Directions →', 'pine-liquors' ); ?></a>
					</div>
				</div>
			</section>

			<section id="shop" class="section">
				<div class="container">
					<p class="eyebrow reveal"><?php esc_html_e( 'What we carry', 'pine-liquors' ); ?></p>
					<h2 class="reveal"><?php esc_html_e( 'Shop by category', 'pine-liquors' ); ?></h2>
					<div class="bento reveal">
						<?php foreach ( $pine_categories as $pine_key => $pine_cat ) : ?>
							<article class="<?php echo esc_attr( $pine_cat[2] ); ?>">
								<div class="card__image card__image--<?php echo esc_attr( $pine_key ); ?>">
									<span class="card__icon" aria-hidden="true"><?php echo esc_html( $pine_cat[1] ); ?></span>
								</div>
								<div class="card__body">
									<h3><?php echo esc_html( $pine_cat[0] ); ?></h3>
									<p><?php echo esc_html( pine_liquors_store( 'cat_' . $pine_key ) ); ?></p>
								</div>
							</article>
						<?php endforeach; ?>
					</div>
					<p class="shop__cta reveal"><?php esc_html_e( 'Looking for something specific? Call us at', 'pine-liquors' ); ?> <a href="tel:<?php echo esc_attr( $pine_tel ); ?>"><?php echo $pine_phone_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a> <?php esc_html_e( '— we’re happy to check the shelf for you.', 'pine-liquors' ); ?></p>
				</div>
			</section>

			<section id="selection" class="section selection">
				<div class="container">
					<p class="eyebrow reveal"><?php esc_html_e( 'More than you’d expect', 'pine-liquors' ); ?></p>
					<h2 class="reveal"><?php esc_html_e( 'A serious selection', 'pine-liquors' ); ?></h2>
					<p class="selection__lead reveal"><?php esc_html_e( 'Hundreds of labels across whiskey, vodka, gin, wine and imports — packed into a mountain-town store right off Hwy 285.', 'pine-liquors' ); ?></p>
					<div class="selection__grid reveal">
						<figure class="selection__item">
							<?php pine_liquors_picture( 'whiskey-wall-jim-beam', __( 'Shelves of bourbon and whiskey at Pine Liquors & Spirits', 'pine-liquors' ), 1920, 1440, '(max-width: 960px) 400px, 540px' ); ?>
							<figcaption><?php esc_html_e( 'Whiskey & bourbon', 'pine-liquors' ); ?></figcaption>
						</figure>
						<figure class="selection__item">
							<?php pine_liquors_picture( 'vodka-gondola', __( 'A fully stocked vodka display at Pine Liquors & Spirits', 'pine-liquors' ), 1920, 1440, '(max-width: 960px) 400px, 540px' ); ?>
							<figcaption><?php esc_html_e( 'Vodka', 'pine-liquors' ); ?></figcaption>
						</figure>
						<figure class="selection__item">
							<?php pine_liquors_picture( 'gin-shelf', __( 'Gin selection including small-batch and imported labels', 'pine-liquors' ), 1440, 1920, '(max-width: 960px) 50vw, 280px', array( 600, 900, 1440 ) ); ?>
							<figcaption><?php esc_html_e( 'Gin', 'pine-liquors' ); ?></figcaption>
						</figure>
						<figure class="selection__item">
							<?php pine_liquors_picture( 'sake-soju-aisle', __( 'Imported sake and soju on the shelves at Pine Liquors & Spirits', 'pine-liquors' ), 1920, 1440, '(max-width: 960px) 400px, 540px' ); ?>
							<figcaption><?php esc_html_e( 'Sake & soju', 'pine-liquors' ); ?></figcaption>
						</figure>
					</div>
				</div>
			</section>

			<section class="ambiance" aria-label="<?php esc_attr_e( 'Inside the store', 'pine-liquors' ); ?>">
				<div class="container">
					<div class="ambiance__text reveal">
						<p class="eyebrow"><?php esc_html_e( 'Come on in', 'pine-liquors' ); ?></p>
						<h2><?php esc_html_e( 'A real mountain-town liquor store.', 'pine-liquors' ); ?></h2>
						<p><?php esc_html_e( 'Wood beams, a hand-painted Western mural, and a wall of whiskey — right off Hwy 285 in Pine.', 'pine-liquors' ); ?></p>
					</div>
				</div>
			</section>

			<section id="location" class="section section--alt">
				<div class="container">
					<p class="eyebrow reveal"><?php esc_html_e( 'Visit us', 'pine-liquors' ); ?></p>
					<h2 class="reveal"><?php esc_html_e( 'Hours & Location', 'pine-liquors' ); ?></h2>
					<div class="location reveal">
						<div class="location__details">
							<h3><?php esc_html_e( 'Hours', 'pine-liquors' ); ?></h3>
							<table class="hours">
								<tbody>
									<tr><th scope="row"><?php esc_html_e( 'Monday – Sunday', 'pine-liquors' ); ?></th><td><?php echo esc_html( pine_liquors_hours_range( false ) ); ?></td></tr>
								</tbody>
							</table>
							<p class="store-status store-status--inline" data-status><span class="status-dot" aria-hidden="true"></span><span data-status-text><?php echo esc_html( $pine_open_daily ); ?></span></p>

							<h3><?php esc_html_e( 'Address', 'pine-liquors' ); ?></h3>
							<address><?php echo esc_html( pine_liquors_store( 'street' ) ); ?><br><?php echo esc_html( sprintf( '%s, %s %s', pine_liquors_store( 'city' ), pine_liquors_store( 'region' ), pine_liquors_store( 'postal' ) ) ); ?></address>

							<h3><?php esc_html_e( 'Phone', 'pine-liquors' ); ?></h3>
							<p><a href="tel:<?php echo esc_attr( $pine_tel ); ?>"><?php echo $pine_phone_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a></p>

							<div class="location__actions">
								<a href="<?php echo esc_url( pine_liquors_directions_url() ); ?>" target="_blank" rel="noopener" class="btn btn--gold"><?php esc_html_e( 'Get Directions', 'pine-liquors' ); ?></a>
								<a href="tel:<?php echo esc_attr( $pine_tel ); ?>" class="btn btn--outline"><?php echo esc_html( str_replace( ' ', "\u{00A0}", __( 'Call the store', 'pine-liquors' ) ) ); ?></a>
							</div>
						</div>
						<div class="location__map">
							<span class="location__badge store-status" data-status><span class="status-dot" aria-hidden="true"></span><span data-status-short><?php esc_html_e( 'Open daily', 'pine-liquors' ); ?></span></span>
							<iframe
								class="location__map-frame"
								title="<?php echo esc_attr( sprintf( /* translators: %s: address */ __( 'Map showing the store at %s', 'pine-liquors' ), pine_liquors_address_line() ) ); ?>"
								src="<?php echo esc_url( pine_liquors_map_embed_url() ); ?>"
								loading="lazy"
								referrerpolicy="no-referrer-when-downgrade">
							</iframe>
						</div>
						<figure class="location__storefront">
							<?php pine_liquors_picture( 'storefront-wide', __( 'The storefront of Pine Liquors & Spirits — red siding and a neon OPEN sign under a covered walkway', 'pine-liquors' ), 1920, 1440, '(max-width: 1160px) calc(100vw - 48px), 1112px' ); ?>
							<figcaption><?php esc_html_e( 'Look for the red siding and the neon', 'pine-liquors' ); ?> <strong>OPEN</strong> <?php esc_html_e( 'sign, right off Hwy 285.', 'pine-liquors' ); ?></figcaption>
						</figure>
					</div>
				</div>
			</section>

			<section id="reviews" class="section reviews">
				<p class="reviews__watermark" aria-hidden="true">&ldquo;</p>
				<div class="container">
					<div class="reviews__layout reveal">
						<div class="reviews__summary">
							<p class="eyebrow"><?php esc_html_e( 'What people say', 'pine-liquors' ); ?></p>
							<h2><?php esc_html_e( 'Reviews', 'pine-liquors' ); ?></h2>
							<p class="reviews__big-number" data-count-to="<?php echo esc_attr( $pine_rating ); ?>"><?php echo esc_html( $pine_rating ); ?></p>
							<p class="reviews__stars" role="img" aria-label="<?php echo esc_attr( $pine_rating_label ); ?>"><?php echo esc_html( $pine_stars ); ?></p>
							<p class="reviews__count"><?php echo esc_html( $pine_count_label ); ?></p>
							<a href="<?php echo esc_url( pine_liquors_store( 'reviews_url' ) ); ?>" target="_blank" rel="noopener" class="link-more"><?php esc_html_e( 'Read more on Google →', 'pine-liquors' ); ?></a>
						</div>
						<div class="reviews__list">
							<?php
							foreach ( array( 1, 2 ) as $pine_n ) :
								$pine_text = pine_liquors_store( "review{$pine_n}_text" );
								if ( '' === $pine_text ) {
									continue;
								}
								$pine_review_stars = (int) pine_liquors_store( "review{$pine_n}_stars" );
								?>
								<blockquote class="review-card">
									<p class="review-card__stars" role="img" aria-label="<?php echo esc_attr( sprintf( /* translators: %d: stars */ __( '%d out of 5 stars', 'pine-liquors' ), $pine_review_stars ) ); ?>"><?php echo esc_html( pine_liquors_stars( $pine_review_stars ) ); ?></p>
									<p class="review-card__quote"><?php echo esc_html( $pine_text ); ?></p>
									<p class="review-card__author">— <?php echo esc_html( pine_liquors_store( "review{$pine_n}_author" ) ); ?></p>
								</blockquote>
							<?php endforeach; ?>
						</div>
					</div>
				</div>
			</section>

<?php
get_footer();
