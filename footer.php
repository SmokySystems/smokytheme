<?php
/**
 * The footer: site footer and closing tags.
 *
 * @package SmokyTheme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
	<?php do_action( 'smokytheme_before_footer' ); ?>

	<?php
	if ( 'block' === SmokyTheme_Options::get( 'footer_source' ) && function_exists( 'block_template_part' ) ) {
		block_template_part( 'footer' );
	} else {
		get_template_part( 'template-parts/footer/footer' );
	}
	?>

	<?php do_action( 'smokytheme_after_footer' ); ?>
</div><!-- #page -->

<?php wp_footer(); ?>
</body>
</html>
