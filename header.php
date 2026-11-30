<?php
/**
 * The header: document head, skip link and site header.
 *
 * @package SmokyTheme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div id="page" class="site">
	<a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'smokytheme' ); ?></a>

	<?php do_action( 'smokytheme_before_header' ); ?>

	<?php
	if ( 'block' === SmokyTheme_Options::get( 'header_source' ) && function_exists( 'block_template_part' ) ) {
		block_template_part( 'header' );
	} else {
		get_template_part( 'template-parts/header/header' );
	}
	?>

	<?php do_action( 'smokytheme_after_header' ); ?>
