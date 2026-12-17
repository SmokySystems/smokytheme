<?php
/**
 * Archives: categories, tags, authors, dates and custom post types.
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
		<?php if ( have_posts() ) : ?>

			<header class="page-header">
				<?php
				if ( ! smokytheme_title_in_bar() ) {
					the_archive_title( '<h1 class="page-title">', '</h1>' );
				}
				the_archive_description( '<div class="archive-description">', '</div>' );
				?>
			</header>

			<?php do_action( 'smokytheme_before_posts' ); ?>

			<div class="posts">
				<?php
				while ( have_posts() ) {
					the_post();
					get_template_part( 'template-parts/content/content', get_post_type() );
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
