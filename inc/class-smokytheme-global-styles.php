<?php
/**
 * Applies Customizer choices to theme.json so the editor and the front end match.
 *
 * @package SmokyTheme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Overrides theme.json colours and content width with the Customizer values.
 */
class SmokyTheme_Global_Styles {

	/**
	 * Hooks into WordPress.
	 */
	public function __construct() {
		add_filter( 'wp_theme_json_data_theme', array( $this, 'filter_theme_json' ) );
	}

	/**
	 * Filters the theme.json data.
	 *
	 * @param WP_Theme_JSON_Data $theme_json Theme data.
	 * @return WP_Theme_JSON_Data
	 */
	public function filter_theme_json( $theme_json ) {
		$data   = $theme_json->get_data();
		$width  = max( 600, (int) SmokyTheme_Options::get( 'container_width' ) );
		$update = array(
			'version'  => isset( $data['version'] ) ? $data['version'] : 3,
			'settings' => array(
				'layout' => array(
					'contentSize' => $width . 'px',
					'wideSize'    => ( $width + 200 ) . 'px',
				),
			),
		);

		// Depending on the WordPress version the palette is a flat list or keyed by origin.
		$palette = isset( $data['settings']['color']['palette'] ) ? $data['settings']['color']['palette'] : array();
		$keyed   = isset( $palette['theme'] ) && is_array( $palette['theme'] );
		$list    = $keyed ? $palette['theme'] : $palette;

		if ( ! empty( $list ) ) {
			foreach ( $list as $index => $color ) {
				if ( ! is_array( $color ) || empty( $color['slug'] ) ) {
					continue;
				}

				$custom = sanitize_hex_color( (string) get_theme_mod( 'smokytheme_color_' . $color['slug'], '' ) );

				if ( $custom ) {
					$list[ $index ]['color'] = $custom;
				}
			}

			$update['settings']['color'] = array( 'palette' => $keyed ? array( 'theme' => $list ) : $list );
		}

		return $theme_json->update_with( $update );
	}
}
