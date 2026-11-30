<?php
/**
 * Single posts and custom post types.
 *
 * @package SmokyTheme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<div class="site-content st-container">
	<?php do_action( 'smokytheme_before_content' ); ?>

	<main id="primary" class="site-main">
		<?php
		while ( have_posts() ) {
			the_post();

			get_template_part( 'template-parts/content/content', 'single' );

			the_post_navigation(
				array(
					'prev_text' => '<span class="nav-subtitle">' . esc_html__( 'Previous', 'smokytheme' ) . '</span> <span class="nav-title">%title</span>',
					'next_text' => '<span class="nav-subtitle">' . esc_html__( 'Next', 'smokytheme' ) . '</span> <span class="nav-title">%title</span>',
				)
			);

			if ( comments_open() || get_comments_number() ) {
				comments_template();
			}
		}
		?>
	</main>

	<?php get_sidebar(); ?>

	<?php do_action( 'smokytheme_after_content' ); ?>
</div>

<?php
get_footer();
