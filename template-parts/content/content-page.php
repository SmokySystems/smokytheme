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
			<?php the_title( '<h1 class="' . esc_attr( smokytheme_title_class() ) . '">', '</h1>' ); ?>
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
