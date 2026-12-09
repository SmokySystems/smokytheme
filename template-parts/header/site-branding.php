<?php
/**
 * Logo, site title and tagline.
 *
 * @package SmokyTheme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$smokytheme_description = get_bloginfo( 'description', 'display' );
?>
<div class="site-branding">
	<?php if ( has_custom_logo() ) : ?>
		<?php the_custom_logo(); ?>
	<?php else : ?>
		<?php if ( is_front_page() && is_home() ) : ?>
			<h1 class="site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a></h1>
		<?php else : ?>
			<p class="site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a></p>
		<?php endif; ?>
		<?php if ( $smokytheme_description && SmokyTheme_Options::get( 'show_tagline' ) ) : ?>
			<p class="site-description"><?php echo esc_html( $smokytheme_description ); ?></p>
		<?php endif; ?>
	<?php endif; ?>
</div>
