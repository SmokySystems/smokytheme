<?php
/**
 * Optional header items: search, social links and a button.
 *
 * @package SmokyTheme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$smokytheme_search = (bool) SmokyTheme_Options::get( 'header_search' );
$smokytheme_social = SmokyTheme_Options::get( 'header_social' ) && SmokyTheme_Features::has_social();
$smokytheme_text   = trim( (string) SmokyTheme_Options::get( 'header_button_text' ) );
$smokytheme_url    = trim( (string) SmokyTheme_Options::get( 'header_button_url' ) );
$smokytheme_button = '' !== $smokytheme_text && '' !== $smokytheme_url;

if ( ! $smokytheme_search && ! $smokytheme_social && ! $smokytheme_button && ! has_action( 'smokytheme_header_extras' ) ) {
	return;
}
?>
<div class="header-extras">
	<?php
	/**
	 * Fires first inside the extra header items, so add-ons can print their own.
	 */
	do_action( 'smokytheme_header_extras' );
	?>
	<?php if ( $smokytheme_social ) : ?>
		<?php SmokyTheme_Features::social_links( 'st-social--header' ); ?>
	<?php endif; ?>

	<?php if ( $smokytheme_search ) : ?>
		<details class="header-search">
			<summary aria-label="<?php esc_attr_e( 'Search', 'smokytheme' ); ?>">
				<?php echo SmokyTheme_Features::icon( 'search' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Fixed icon markup. ?>
			</summary>
			<div class="header-search__form">
				<?php get_search_form(); ?>
			</div>
		</details>
	<?php endif; ?>

	<?php if ( $smokytheme_button ) : ?>
		<a class="header-button wp-element-button" href="<?php echo esc_url( $smokytheme_url ); ?>"<?php echo SmokyTheme_Options::get( 'header_button_new_tab' ) ? ' target="_blank" rel="noopener"' : ''; ?>><?php echo esc_html( $smokytheme_text ); ?></a>
	<?php endif; ?>
</div>
