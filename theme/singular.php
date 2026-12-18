<?php
/**
 * A single page or post (anything the owner adds beyond the homepage,
 * e.g. an "About" page or a holiday-hours announcement).
 *
 * @package pine-liquors
 */

get_header();

while ( have_posts() ) :
	the_post();
	?>
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'page-shell' ); ?>>
				<div class="container">
					<h1 class="page-shell__title"><?php the_title(); ?></h1>
					<?php if ( is_singular( 'post' ) ) : ?>
						<p class="page-shell__meta"><?php echo esc_html( get_the_date() ); ?></p>
					<?php endif; ?>
					<?php if ( has_post_thumbnail() ) : ?>
						<div class="entry-content"><?php the_post_thumbnail( 'large' ); ?></div>
					<?php endif; ?>
					<div class="entry-content">
						<?php
						the_content();
						wp_link_pages();
						?>
					</div>
				</div>
			</article>
	<?php
endwhile;

get_footer();
