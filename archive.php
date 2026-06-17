<?php
/**
 * Blog archive template.
 *
 * @package thetcube
 */

get_header();

$archive_title       = get_the_archive_title();
$archive_description = get_the_archive_description();
?>
<div class="tcube-page tcube-page--blog-archive">
	<section class="tcube-blog-hero" aria-labelledby="tcube-blog-archive-title">
		<div class="tcube-container tcube-blog-hero__inner">
			<p class="tcube-blog-hero__eyebrow"><?php esc_html_e( 'Blog Archive', 'thetcube' ); ?></p>
			<h1 id="tcube-blog-archive-title" class="tcube-blog-hero__title"><?php echo wp_kses_post( $archive_title ); ?></h1>
			<?php if ( ! empty( $archive_description ) ) : ?>
				<div class="tcube-blog-hero__summary"><?php echo wp_kses_post( $archive_description ); ?></div>
			<?php else : ?>
				<p class="tcube-blog-hero__summary"><?php esc_html_e( 'Explore TECH SANG articles, ideas, and field notes for better learning experiences at work.', 'thetcube' ); ?></p>
			<?php endif; ?>
		</div>
	</section>

	<section class="tcube-blog-listing" aria-label="<?php esc_attr_e( 'Blog posts', 'thetcube' ); ?>">
		<div class="tcube-container">
			<?php if ( have_posts() ) : ?>
				<div class="tcube-blog-grid">
					<?php
					while ( have_posts() ) :
						the_post();
						get_template_part( 'partials/blog/post', 'card' );
					endwhile;
					?>
				</div>

				<nav class="tcube-blog-pagination" aria-label="<?php esc_attr_e( 'Blog pagination', 'thetcube' ); ?>">
					<?php
					echo wp_kses_post(
						paginate_links(
							array(
								'prev_text' => __( 'Previous', 'thetcube' ),
								'next_text' => __( 'Next', 'thetcube' ),
							)
						)
					);
					?>
				</nav>
			<?php else : ?>
				<div class="tcube-blog-empty">
					<h2><?php esc_html_e( 'No posts found', 'thetcube' ); ?></h2>
					<p><?php esc_html_e( 'There are no articles in this archive yet.', 'thetcube' ); ?></p>
				</div>
			<?php endif; ?>
		</div>
	</section>
</div>
<?php
get_footer();
