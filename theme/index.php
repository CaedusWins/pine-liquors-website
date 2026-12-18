<?php
/**
 * Fallback listing: blog/news archive, search results, categories.
 *
 * @package pine-liquors
 */

get_header();
?>
			<section class="page-shell">
				<div class="container">
					<h1 class="page-shell__title">
						<?php
						if ( is_search() ) {
							/* translators: %s: search terms */
							printf( esc_html__( 'Results for “%s”', 'pine-liquors' ), esc_html( get_search_query() ) );
						} elseif ( is_archive() ) {
							echo esc_html( wp_strip_all_tags( get_the_archive_title() ) );
						} else {
							esc_html_e( 'News', 'pine-liquors' );
						}
						?>
					</h1>

					<?php if ( have_posts() ) : ?>
						<ul class="post-list">
							<?php
							while ( have_posts() ) :
								the_post();
								?>
								<li class="post-list__item">
									<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
									<p><?php echo esc_html( get_the_date() ); ?> — <?php echo esc_html( wp_trim_words( get_the_excerpt(), 30 ) ); ?></p>
								</li>
							<?php endwhile; ?>
						</ul>
						<div class="pagination">
							<?php
							previous_posts_link( __( '← Newer', 'pine-liquors' ) );
							next_posts_link( __( 'Older →', 'pine-liquors' ) );
							?>
						</div>
					<?php else : ?>
						<p class="entry-content"><?php esc_html_e( 'Nothing here yet.', 'pine-liquors' ); ?></p>
					<?php endif; ?>
				</div>
			</section>
<?php
get_footer();
