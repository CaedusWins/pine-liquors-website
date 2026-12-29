<?php
/**
 * Site footer and the phone-only quick-action bar.
 *
 * @package pine-liquors
 */

$pine_tel = pine_liquors_phone_tel();
?>
		</main>

		<footer id="contact" class="footer">
			<div class="container footer__inner">
				<div>
					<p class="wordmark wordmark--footer">PINE <span>LIQUORS &amp; SPIRITS</span></p>
					<p><?php echo esc_html( pine_liquors_address_line() ); ?></p>
					<p><a href="tel:<?php echo esc_attr( $pine_tel ); ?>"><?php echo pine_liquors_phone_html(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?></a></p>
					<p><?php echo esc_html( sprintf( /* translators: %s: opening hours */ __( 'Open daily · %s', 'pine-liquors' ), pine_liquors_hours_range( false ) ) ); ?></p>
				</div>
				<div class="footer__responsible">
					<p><?php esc_html_e( 'Please drink responsibly. Must be 21+ to purchase.', 'pine-liquors' ); ?></p>
					<p class="footer__copyright">&copy; <?php echo esc_html( wp_date( 'Y' ) . ' ' . pine_liquors_store( 'name' ) ); ?>. <?php esc_html_e( 'All rights reserved.', 'pine-liquors' ); ?></p>
				</div>
			</div>
		</footer>

		<!-- Phone-only quick actions, pinned to the bottom of the screen -->
		<nav class="action-bar" aria-label="<?php esc_attr_e( 'Quick actions', 'pine-liquors' ); ?>">
			<a href="tel:<?php echo esc_attr( $pine_tel ); ?>" class="action-bar__item">
				<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6.6 10.8a15.2 15.2 0 0 0 6.6 6.6l2.2-2.2a1 1 0 0 1 1-.25 11.4 11.4 0 0 0 3.6.57 1 1 0 0 1 1 1V20a1 1 0 0 1-1 1A17 17 0 0 1 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.45.57 3.6a1 1 0 0 1-.25 1z"/></svg>
				<?php esc_html_e( 'Call', 'pine-liquors' ); ?>
			</a>
			<a href="<?php echo esc_url( pine_liquors_directions_url() ); ?>" target="_blank" rel="noopener" class="action-bar__item action-bar__item--primary">
				<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2a7 7 0 0 0-7 7c0 5.25 7 13 7 13s7-7.75 7-13a7 7 0 0 0-7-7zm0 9.5A2.5 2.5 0 1 1 12 6.5a2.5 2.5 0 0 1 0 5z"/></svg>
				<?php esc_html_e( 'Directions', 'pine-liquors' ); ?>
			</a>
			<a href="<?php echo esc_url( pine_liquors_section_url( 'location' ) ); ?>" class="action-bar__item store-status" data-status>
				<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20zm0 18a8 8 0 1 1 0-16 8 8 0 0 1 0 16zm.5-13H11v6l5.2 3.2.8-1.3-4.5-2.7z"/></svg>
				<span data-status-short><?php esc_html_e( 'Hours', 'pine-liquors' ); ?></span>
			</a>
		</nav>

	</div>

<?php wp_footer(); ?>
</body>
</html>
