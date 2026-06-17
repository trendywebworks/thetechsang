<?php
/**
 * Single post template.
 *
 * @package thetcube
 */

get_header();
?>
<?php
while ( have_posts() ) :
	the_post();
	?>
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'tcube-page tcube-page--blog-single' ); ?>>
		<header class="tcube-single-hero">
			<div class="tcube-container tcube-single-hero__inner">
				<div class="tcube-single-hero__content">
					<div class="tcube-blog-meta">
						<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
						<?php if ( has_category() ) : ?>
							<span aria-hidden="true">/</span>
							<span><?php echo wp_kses_post( get_the_category_list( ', ' ) ); ?></span>
						<?php endif; ?>
					</div>

					<h1 class="tcube-single-hero__title"><?php the_title(); ?></h1>

					<?php if ( has_excerpt() ) : ?>
						<p class="tcube-single-hero__excerpt"><?php echo esc_html( get_the_excerpt() ); ?></p>
					<?php endif; ?>
				</div>

				<?php if ( has_post_thumbnail() ) : ?>
					<figure class="tcube-single-hero__media">
						<?php the_post_thumbnail( 'large' ); ?>
					</figure>
				<?php endif; ?>
			</div>
		</header>

		<div class="tcube-blog-single-body">
			<div class="tcube-container tcube-blog-single-body__inner">
				<div class="tcube-blog-single__byline">
					<span><?php esc_html_e( 'Written by', 'thetcube' ); ?></span>
					<strong><?php the_author(); ?></strong>
				</div>

				<div class="tcube-blog-content">
					<?php
					the_content();

					wp_link_pages(
						array(
							'before' => '<nav class="tcube-blog-page-links" aria-label="' . esc_attr__( 'Post pages', 'thetcube' ) . '">',
							'after'  => '</nav>',
						)
					);
					?>
				</div>

				<?php if ( has_tag() ) : ?>
					<footer class="tcube-blog-tags">
						<span><?php esc_html_e( 'Topics', 'thetcube' ); ?></span>
						<?php the_tags( '<div class="tcube-blog-tags__list">', '', '</div>' ); ?>
					</footer>
				<?php endif; ?>

				<nav class="tcube-post-nav" aria-label="<?php esc_attr_e( 'Post navigation', 'thetcube' ); ?>">
					<div class="tcube-post-nav__item tcube-post-nav__item--prev">
						<?php previous_post_link( '%link', '<span>' . esc_html__( 'Previous', 'thetcube' ) . '</span><strong>%title</strong>' ); ?>
					</div>
					<div class="tcube-post-nav__item tcube-post-nav__item--next">
						<?php next_post_link( '%link', '<span>' . esc_html__( 'Next', 'thetcube' ) . '</span><strong>%title</strong>' ); ?>
					</div>
				</nav>
			</div>
		</div>
	</article>
	<?php
endwhile;

get_footer();
