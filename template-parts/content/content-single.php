<?php
/**
 * A single post.
 *
 * @package SmokyTheme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'entry entry--single' ); ?>>
	<?php do_action( 'smokytheme_before_entry' ); ?>

	<header class="entry-header">
		<?php if ( ! smokytheme_title_in_bar() ) : ?>
			<?php
			$smokytheme_tag = smokytheme_title_tag();
			the_title( '<' . $smokytheme_tag . ' class="' . esc_attr( smokytheme_title_class() ) . '">', '</' . $smokytheme_tag . '>' );
			?>
		<?php endif; ?>
		<?php smokytheme_entry_meta(); ?>
	</header>

	<?php if ( has_post_thumbnail() ) : ?>
		<div class="post-thumbnail">
			<?php the_post_thumbnail( 'large' ); ?>
		</div>
	<?php endif; ?>

	<div class="entry-content">
		<?php
		the_content();

		wp_link_pages(
			array(
				'before' => '<nav class="page-links" aria-label="' . esc_attr__( 'Page', 'smokytheme' ) . '">',
				'after'  => '</nav>',
			)
		);
		?>
	</div>

	<?php if ( 'post' === get_post_type() && has_tag() ) : ?>
		<footer class="entry-footer">
			<?php the_tags( '<div class="tags-links">', ', ', '</div>' ); ?>
		</footer>
	<?php endif; ?>

	<?php do_action( 'smokytheme_after_entry' ); ?>
</article>
