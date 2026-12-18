<?php
/**
 * A page.
 *
 * @package SmokyTheme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'entry entry--page' ); ?>>
	<?php do_action( 'smokytheme_before_entry' ); ?>

	<header class="entry-header">
		<?php if ( ! smokytheme_title_in_bar() ) : ?>
			<?php
			$smokytheme_tag = smokytheme_title_tag();
			the_title( '<' . $smokytheme_tag . ' class="' . esc_attr( smokytheme_title_class() ) . '">', '</' . $smokytheme_tag . '>' );
			?>
		<?php endif; ?>
	</header>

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

	<?php do_action( 'smokytheme_after_entry' ); ?>
</article>
