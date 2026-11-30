<?php
/**
 * The 404 template.
 *
 * @package SmokyTheme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<div class="site-content st-container">
	<main id="primary" class="site-main">
		<section class="error-404 not-found">
			<header class="page-header">
				<h1 class="page-title"><?php esc_html_e( 'Page not found', 'smokytheme' ); ?></h1>
			</header>

			<p><?php esc_html_e( 'Nothing was found at this address. Try a search instead.', 'smokytheme' ); ?></p>

			<?php get_search_form(); ?>
		</section>
	</main>
</div>

<?php
get_footer();
