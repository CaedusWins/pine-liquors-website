<?php
/**
 * Page not found.
 *
 * @package pine-liquors
 */

get_header();
?>
			<section class="page-shell not-found">
				<div class="container">
					<img src="<?php echo esc_url( pine_liquors_asset( 'icon.svg' ) ); ?>" alt="" width="56" height="56">
					<h1 class="page-shell__title"><?php esc_html_e( 'This page wandered off.', 'pine-liquors' ); ?></h1>
					<p><?php esc_html_e( 'We couldn’t find what you were looking for — but the store’s right where it’s always been, off Hwy 285.', 'pine-liquors' ); ?></p>
					<a class="btn btn--gold" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to the homepage', 'pine-liquors' ); ?></a>
				</div>
			</section>
<?php
get_footer();
