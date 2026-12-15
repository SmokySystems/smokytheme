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
					'container_width'       => 1200,
					'layout_blog'           => 'right',
					'layout_post'           => 'right',
					'layout_page'           => 'none',
					'blog_columns'          => 1,
					'excerpt_length'        => 30,
					'show_date'             => true,
					'show_author'           => true,
					'show_categories'       => true,
					'header_layout'         => 'inline',
					'side_header_width'     => 260,
					'header_sticky'         => false,
					'link_underline'        => true,
					'logo_width'            => 0,
					'show_tagline'          => true,
					'header_padding_top'    => 16,
					'header_padding_bottom' => 16,
					'font_size_body'        => 0,
					'font_size_h1'          => 0,
					'font_size_h2'          => 0,
					'font_size_h3'          => 0,
					'font_size_h4'          => 0,
					'font_size_h5'          => 0,
					'font_size_h6'          => 0,
					'font_size_h1_m'        => 0,
					'font_size_h2_m'        => 0,
					'font_size_h3_m'        => 0,
					'font_size_h4_m'        => 0,
					'font_size_h5_m'        => 0,
					'font_size_h6_m'        => 0,
					'font_size_menu'        => 0,
					'font_weight_menu'      => '',
					'menu_padding'          => 0,
					'header_padding_left'   => 0,
					'header_padding_right'  => 0,
					'show_site_title'       => false,
					'color_header_bg'       => '',
					'color_header_text'     => '',
					'color_menu'            => '',
					'color_menu_hover'      => '',
					'color_menu_current'    => '',
					'color_submenu_bg'      => '',
					'color_button_bg'       => '',
					'color_button_text'     => '',
					'color_button_hover'    => '',
					'header_source'         => 'classic',
					'footer_source'         => 'classic',
					'footer_columns'        => 3,
					'footer_copyright'      => '&copy; {year} {site_title}',
					'scroll_top'            => false,
					'scroll_top_side'       => 'right',
					'site_layout'           => 'wide',
					'sidebar_width'         => 300,
					'header_search'         => false,
					'header_button_text'    => '',
					'header_button_url'     => '',
					'header_button_new_tab' => false,
					'header_social'         => false,
					'footer_social'         => false,
					'title_bar'             => false,
					'title_bar_bg'          => '',
					'title_bar_color'       => '',
					'title_bar_image'       => '',
					'title_bar_align'       => 'left',
					'title_bar_padding'     => 48,
					'title_bar_breadcrumbs' => true,
					'author_box'            => false,
					'post_navigation'       => false,
					'share_buttons'         => false,
					'social_facebook'       => '',
					'social_x'              => '',
					'social_instagram'      => '',
					'social_linkedin'       => '',
					'social_youtube'        => '',
					'social_pinterest'      => '',
					'social_tiktok'         => '',
					'social_whatsapp'       => '',
					'social_telegram'       => '',
					'social_github'         => '',
					'social_email'          => '',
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
