<?php
/**
 * The classic site footer.
 *
 * @package SmokyTheme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$smokytheme_columns = smokytheme_footer_columns();
?>
<footer id="colophon" class="site-footer">
	<?php if ( ! empty( $smokytheme_columns ) ) : ?>
		<div class="site-footer__widgets st-container" style="--st-footer-cols:<?php echo (int) count( $smokytheme_columns ); ?>">
			<?php foreach ( $smokytheme_columns as $smokytheme_column ) : ?>
				<div class="footer-column widget-area">
					<?php dynamic_sidebar( $smokytheme_column ); ?>
				</div>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>

	<div class="site-footer__bottom st-container">
		<div class="site-info"><?php echo smokytheme_footer_copyright(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped inside the function. ?></div>

		<?php if ( SmokyTheme_Options::get( 'footer_social' ) ) : ?>
			<?php SmokyTheme_Features::social_links( 'st-social--footer' ); ?>
		<?php endif; ?>

		<?php if ( has_nav_menu( 'footer' ) ) : ?>
			<nav class="footer-navigation" aria-label="<?php esc_attr_e( 'Footer menu', 'smokytheme' ); ?>">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'footer',
						'menu_class'     => 'menu',
						'container'      => false,
						'depth'          => 1,
						'fallback_cb'    => false,
					)
				);
				?>
			</nav>
		<?php endif; ?>
	</div>
</footer>
