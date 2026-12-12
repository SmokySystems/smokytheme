<?php
/**
 * The classic site header.
 *
 * @package SmokyTheme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<header id="masthead" class="site-header">
	<div class="site-header__inner st-container">
		<?php get_template_part( 'template-parts/header/site-branding' ); ?>
		<?php get_template_part( 'template-parts/header/navigation' ); ?>
		<?php get_template_part( 'template-parts/header/extras' ); ?>
	</div>
</header>
