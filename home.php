<?php
/* Template Name: Homepage */
/**
 * @package thetcube
 */
get_header();

if ( is_home() && ! is_front_page() ) :
	$posts_page_id = (int) get_option( 'page_for_posts' );
	$archive_title = $posts_page_id ? get_the_title( $posts_page_id ) : __( 'Blog Archive', 'thetcube' );
	?>
	<div class="tcube-page tcube-page--blog-archive">
		<section class="tcube-blog-hero" aria-labelledby="tcube-blog-archive-title">
			<div class="tcube-container tcube-blog-hero__inner">
				<p class="tcube-blog-hero__eyebrow"><?php esc_html_e( 'Insights', 'thetcube' ); ?></p>
				<h1 id="tcube-blog-archive-title" class="tcube-blog-hero__title"><?php echo esc_html( $archive_title ); ?></h1>
				<p class="tcube-blog-hero__summary"><?php esc_html_e( 'Practical perspectives on workplace learning, technology, capability building, and the people shaping modern teams.', 'thetcube' ); ?></p>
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
						<h2><?php esc_html_e( 'No posts yet', 'thetcube' ); ?></h2>
						<p><?php esc_html_e( 'Fresh TECH SANG insights will appear here soon.', 'thetcube' ); ?></p>
					</div>
				<?php endif; ?>
			</div>
		</section>
	</div>
	<?php
	get_footer();
	return;
endif;
?>
<div class="tcube-page tcube-page--home">
	<?php get_template_part( 'partials/home/hero' ); ?>
	<?php get_template_part( 'partials/home/audiences' ); ?>
	<?php get_template_part( 'partials/home/learning-pillars' ); ?>
</div>
<?php
get_footer();
