<?php
/**
 * Blog archive card partial.
 *
 * @package thetcube
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'tcube-blog-card' ); ?>>
	<a class="tcube-blog-card__media" href="<?php the_permalink(); ?>" aria-label="<?php the_title_attribute(); ?>">
		<?php if ( has_post_thumbnail() ) : ?>
			<?php the_post_thumbnail( 'medium_large' ); ?>
		<?php else : ?>
			<span class="tcube-blog-card__placeholder" aria-hidden="true">
				<span><?php esc_html_e( 'TECH SANG', 'thetcube' ); ?></span>
			</span>
		<?php endif; ?>
	</a>

	<div class="tcube-blog-card__body">
		<div class="tcube-blog-meta">
			<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
			<?php if ( has_category() ) : ?>
				<span aria-hidden="true">/</span>
				<span><?php echo wp_kses_post( get_the_category_list( ', ' ) ); ?></span>
			<?php endif; ?>
		</div>

		<h2 class="tcube-blog-card__title">
			<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
		</h2>

		<div class="tcube-blog-card__excerpt">
			<?php the_excerpt(); ?>
		</div>

		<a class="tcube-blog-card__link" href="<?php the_permalink(); ?>">
			<?php esc_html_e( 'Read article', 'thetcube' ); ?>
		</a>
	</div>
</article>
