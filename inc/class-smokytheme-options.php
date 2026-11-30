<?php
/**
 * Theme options: defaults and getters.
 *
 * @package SmokyTheme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Reads theme options (stored as theme mods) with their defaults.
 */
class SmokyTheme_Options {

	/**
	 * Default values for every option.
	 *
	 * @return array<string, mixed>
	 */
	public static function defaults() {
		static $defaults = null;

		if ( null === $defaults ) {
			/**
			 * Filters the default theme option values.
			 *
			 * @param array $defaults Option defaults keyed by option name.
			 */
			$defaults = apply_filters(
				'smokytheme_option_defaults',
				array(
					'container_width'  => 1200,
					'layout_blog'      => 'right',
					'layout_post'      => 'right',
					'layout_page'      => 'none',
					'blog_columns'     => 1,
					'excerpt_length'   => 30,
					'show_date'        => true,
					'show_author'      => true,
					'show_categories'  => true,
					'header_layout'    => 'inline',
					'header_source'    => 'classic',
					'footer_source'    => 'classic',
					'footer_columns'   => 3,
					'font_body'        => 'system',
					'font_headings'    => 'system',
					'footer_copyright' => '&copy; {year} {site_title}',
				)
			);
		}

		return $defaults;
	}

	/**
	 * Gets one option value.
	 *
	 * @param string $key Option name without the smokytheme_ prefix.
	 * @return mixed
	 */
	public static function get( $key ) {
		$defaults = self::defaults();
		$default  = isset( $defaults[ $key ] ) ? $defaults[ $key ] : null;

		return get_theme_mod( 'smokytheme_' . $key, $default );
	}

	/**
	 * Default colour palette, read from theme.json so there is one source of truth.
	 *
	 * @return array<string, string> Hex colours keyed by palette slug.
	 */
	public static function palette() {
		static $palette = null;

		if ( null === $palette ) {
			$palette = array();
			$data    = wp_json_file_decode( get_template_directory() . '/theme.json', array( 'associative' => true ) );

			if ( isset( $data['settings']['color']['palette'] ) && is_array( $data['settings']['color']['palette'] ) ) {
				foreach ( $data['settings']['color']['palette'] as $color ) {
					$palette[ $color['slug'] ] = $color['color'];
				}
			}
		}

		return $palette;
	}
}
