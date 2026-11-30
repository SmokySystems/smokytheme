<?php
/**
 * Shown when there is nothing to list.
 *
 * @package SmokyTheme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<section class="no-results not-found">
	<header class="page-header">
		<h1 class="page-title"><?php esc_html_e( 'Nothing found', 'smokytheme' ); ?></h1>
	</header>

	<?php if ( is_search() ) : ?>
		<p><?php esc_html_e( 'Nothing matched your search. Try different keywords.', 'smokytheme' ); ?></p>
	<?php else : ?>
		<p><?php esc_html_e( 'There is nothing here yet.', 'smokytheme' ); ?></p>
	<?php endif; ?>

	<?php get_search_form(); ?>
</section>
