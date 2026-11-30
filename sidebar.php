<?php
/**
 * The sidebar.
 *
 * @package SmokyTheme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( 'none' === SmokyTheme_Layout::get_layout() ) {
	return;
}
?>
<aside id="secondary" class="site-sidebar widget-area" aria-label="<?php esc_attr_e( 'Sidebar', 'smokytheme' ); ?>">
	<?php dynamic_sidebar( 'sidebar-1' ); ?>
</aside>
