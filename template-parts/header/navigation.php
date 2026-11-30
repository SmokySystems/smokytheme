<?php
/**
 * Primary navigation with the mobile menu button.
 *
 * @package SmokyTheme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! has_nav_menu( 'primary' ) ) {
	return;
}
?>
<nav id="st-primary-nav" class="main-navigation" aria-label="<?php esc_attr_e( 'Primary menu', 'smokytheme' ); ?>">
	<button id="st-nav-toggle" class="menu-toggle" type="button" aria-expanded="false" aria-controls="st-primary-menu">
		<span class="menu-toggle__icon" aria-hidden="true"></span>
		<span class="screen-reader-text"><?php esc_html_e( 'Menu', 'smokytheme' ); ?></span>
	</button>
	<?php
	wp_nav_menu(
		array(
			'theme_location' => 'primary',
			'menu_id'        => 'st-primary-menu',
			'menu_class'     => 'menu',
			'container'      => false,
			'fallback_cb'    => false,
		)
	);
	?>
</nav>
