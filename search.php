<?php
/**
 * Search results.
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
		<?php if ( ! smokytheme_title_in_bar() ) : ?>
		<header class="page-header">
			<h1 class="page-title">
				<?php
				printf(
					/* translators: %s: search query. */
					esc_html__( 'Search results for: %s', 'smokytheme' ),
					'<span>' . esc_html( get_search_query() ) . '</span>'
				);
				?>
			</h1>
		</header>
		<?php endif; ?>

		<?php if ( have_posts() ) : ?>
			<?php do_action( 'smokytheme_before_posts' ); ?>

			<div class="posts">
				<?php
				while ( have_posts() ) {
					the_post();
					get_template_part( 'template-parts/content/content', 'search' );
				}
				?>
			</div>

			<?php the_posts_pagination(); ?>

		<?php else : ?>
			<?php get_template_part( 'template-parts/content/content', 'none' ); ?>
		<?php endif; ?>
	</main>

	<?php get_sidebar(); ?>

	<?php do_action( 'smokytheme_after_content' ); ?>
</div>

<?php
get_footer();
