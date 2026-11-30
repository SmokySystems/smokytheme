<?php
/**
 * Bundled fonts: @font-face output, preload and the theme.json stacks.
 *
 * @package SmokyTheme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Serves the fonts that ship inside the theme. Every file is local, split by
 * script with unicode-range, so a browser only downloads the scripts a page
 * actually uses. Nothing is requested from another site.
 */
class SmokyTheme_Fonts {

	const SYSTEM_SANS  = 'system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, "Noto Sans", sans-serif';
	const SYSTEM_SERIF = 'Georgia, "Times New Roman", "Noto Serif", serif';

	/**
	 * Hooks into WordPress.
	 */
	public function __construct() {
		add_filter( 'smokytheme_inline_css', array( $this, 'add_css' ) );
		add_action( 'wp_head', array( $this, 'print_preload' ), 3 );
		add_filter( 'block_editor_settings_all', array( $this, 'editor_settings' ) );
		add_filter( 'wp_theme_json_data_theme', array( $this, 'filter_theme_json' ) );
	}

	/**
	 * All bundled fonts, keyed by slug.
	 *
	 * @return array<string, array>
	 */
	public static function all() {
		static $fonts = null;

		if ( null === $fonts ) {
			$fonts = wp_json_file_decode( get_template_directory() . '/inc/fonts-data.json', array( 'associative' => true ) );
			$fonts = is_array( $fonts ) ? $fonts : array();
		}

		return $fonts;
	}

	/**
	 * Font choices for the Customizer, slug => label.
	 *
	 * @return array<string, string>
	 */
	public static function choices() {
		$choices = array( 'system' => __( 'System font (fastest)', 'smokytheme' ) );

		foreach ( self::all() as $slug => $font ) {
			$choices[ $slug ] = $font['name'];
		}

		return $choices;
	}

	/**
	 * CSS font-family stack for a font slug.
	 *
	 * @param string $slug   Font slug or "system".
	 * @param string $system Stack to use when the slug is "system" or unknown.
	 * @return string
	 */
	public static function stack( $slug, $system = self::SYSTEM_SANS ) {
		$fonts = self::all();

		if ( ! isset( $fonts[ $slug ] ) ) {
			return $system;
		}

		$fallback = 'serif' === $fonts[ $slug ]['type'] ? self::SYSTEM_SERIF : self::SYSTEM_SANS;

		return '"' . $fonts[ $slug ]['name'] . '", ' . $fallback;
	}

	/**
	 * Slugs of the bundled fonts the site currently uses.
	 *
	 * @return string[]
	 */
	public static function used() {
		$fonts = self::all();
		$used  = array();

		foreach ( array( 'font_body', 'font_headings' ) as $key ) {
			$slug = (string) SmokyTheme_Options::get( $key );

			if ( isset( $fonts[ $slug ] ) ) {
				$used[ $slug ] = $slug;
			}
		}

		return array_values( $used );
	}

	/**
	 * Builds the @font-face rules for the used fonts.
	 *
	 * @return string
	 */
	public static function font_face_css() {
		$fonts = self::all();
		$css   = '';

		foreach ( self::used() as $slug ) {
			foreach ( $fonts[ $slug ]['faces'] as $face ) {
				$css .= sprintf(
					'@font-face{font-family:"%1$s";font-style:normal;font-weight:%2$s;font-display:swap;src:url(%3$s) format("woff2");unicode-range:%4$s}',
					$fonts[ $slug ]['name'],
					$face['weight'],
					esc_url( self::url( $face['file'] ) ),
					$face['range']
				);
			}
		}

		return $css;
	}

	/**
	 * Absolute URL of a font file. The CSS is printed inline in the page, so a
	 * relative URL would resolve against the page and not the theme.
	 *
	 * @param string $file Path inside assets/fonts.
	 * @return string
	 */
	private static function url( $file ) {
		return get_template_directory_uri() . '/assets/fonts/' . $file;
	}

	/**
	 * Appends the @font-face rules to the inline theme CSS.
	 *
	 * @param string $css Theme CSS.
	 * @return string
	 */
	public function add_css( $css ) {
		return $css . self::font_face_css();
	}

	/**
	 * Preloads the Latin file of each used font so text paints in the right face.
	 */
	public function print_preload() {
		$fonts = self::all();

		foreach ( self::used() as $slug ) {
			foreach ( $fonts[ $slug ]['faces'] as $face ) {
				if ( 'latin' !== $face['subset'] ) {
					continue;
				}

				// Static families have one file per weight: only the regular one is critical.
				if ( ! $fonts[ $slug ]['variable'] && '400' !== $face['weight'] ) {
					continue;
				}

				printf(
					'<link rel="preload" as="font" type="font/woff2" href="%s" crossorigin>' . "\n",
					esc_url( self::url( $face['file'] ) )
				);
			}
		}
	}

	/**
	 * Makes the editor canvas use the same fonts.
	 *
	 * @param array $settings Editor settings.
	 * @return array
	 */
	public function editor_settings( $settings ) {
		$css = self::font_face_css();

		if ( '' !== $css ) {
			$settings['styles'][] = array( 'css' => $css );
		}

		return $settings;
	}

	/**
	 * Puts the chosen stacks into theme.json styles and lists the fonts as presets.
	 *
	 * @param WP_Theme_JSON_Data $theme_json Theme data.
	 * @return WP_Theme_JSON_Data
	 */
	public function filter_theme_json( $theme_json ) {
		$fonts = self::all();
		$body  = (string) SmokyTheme_Options::get( 'font_body' );
		$head  = (string) SmokyTheme_Options::get( 'font_headings' );

		$update = array(
			'version' => 3,
			'styles'  => array(),
		);

		if ( isset( $fonts[ $body ] ) ) {
			$update['styles']['typography']['fontFamily'] = self::stack( $body );
		}

		if ( isset( $fonts[ $head ] ) ) {
			$update['styles']['elements']['heading']['typography']['fontFamily'] = self::stack( $head );
		}

		$families = array();

		foreach ( array_unique( array( $body, $head ) ) as $slug ) {
			if ( isset( $fonts[ $slug ] ) ) {
				$families[] = array(
					'slug'       => $slug,
					'name'       => $fonts[ $slug ]['name'],
					'fontFamily' => self::stack( $slug ),
				);
			}
		}

		if ( ! empty( $families ) ) {
			$data = $theme_json->get_data();
			$base = isset( $data['settings']['typography']['fontFamilies'] ) ? $data['settings']['typography']['fontFamilies'] : array();

			if ( isset( $base['theme'] ) ) {
				$base = $base['theme'];
			}

			$update['settings']['typography']['fontFamilies'] = array_merge( $base, $families );
		}

		if ( empty( $update['styles'] ) ) {
			unset( $update['styles'] );
		}

		return $theme_json->update_with( $update );
	}
}
