<?php
/**
 * A post in a list: thumbnail, title, meta, excerpt.
 *
 * @package SmokyTheme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'entry' ); ?>>
	<?php if ( has_post_thumbnail() ) : ?>
		<a class="post-thumbnail" href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
			<?php the_post_thumbnail( 'large' ); ?>
		</a>
	<?php endif; ?>

	<header class="entry-header">
		<?php the_title( '<h2 class="entry-title"><a href="' . esc_url( get_permalink() ) . '" rel="bookmark">', '</a></h2>' ); ?>
		<?php smokytheme_entry_meta(); ?>
	</header>

	<div class="entry-summary">
		<?php the_excerpt(); ?>
		<p>
			<a class="read-more" href="<?php the_permalink(); ?>">
				<?php
				echo wp_kses_post(
					sprintf(
						/* translators: %s: post title, read by screen readers only. */
						__( 'Continue reading<span class="screen-reader-text"> &#8220;%s&#8221;</span>', 'smokytheme' ),
						esc_html( get_the_title() )
					)
				);
				?>
			</a>
		</p>
	</div>
</article>
