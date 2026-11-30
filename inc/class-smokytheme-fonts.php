<?php
/**
 * Google Fonts, hosted on the site itself.
 *
 * @package SmokyTheme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Lets the site owner pick a Google Font in the Customizer. When the choice
 * is published, the server (not the visitor's browser) downloads the font
 * files once into the uploads folder and serves them from there. Visitors
 * never contact Google, and every script of the font is kept, split with
 * unicode-range so a browser fetches only what a page needs.
 */
class SmokyTheme_Fonts {

	const SYSTEM_SANS  = 'system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, "Noto Sans", sans-serif';
	const SYSTEM_SERIF = 'Georgia, "Times New Roman", "Noto Serif", serif';
	const SYSTEM_MONO  = 'ui-monospace, SFMono-Regular, Menlo, Consolas, "Liberation Mono", monospace';

	const MANIFEST = 'smokytheme_fonts_manifest';
	const STATUS   = 'smokytheme_fonts_status';
	const DIR      = 'smokytheme-fonts';

	/**
	 * Hooks into WordPress.
	 */
	public function __construct() {
		add_filter( 'smokytheme_inline_css', array( $this, 'add_css' ) );
		add_action( 'wp_head', array( $this, 'print_preload' ), 3 );
		add_filter( 'block_editor_settings_all', array( $this, 'editor_settings' ) );
		add_filter( 'wp_theme_json_data_theme', array( $this, 'filter_theme_json' ) );
		add_action( 'customize_save_after', array( $this, 'sync' ) );
		add_action( 'admin_init', array( $this, 'maybe_retry' ) );
	}

	/**
	 * The list of fonts offered in the Customizer.
	 *
	 * @return array<string, array> Family => array( category code, weights ).
	 */
	public static function catalog() {
		static $catalog = null;

		if ( null === $catalog ) {
			$catalog = wp_json_file_decode( get_template_directory() . '/inc/google-fonts.json', array( 'associative' => true ) );
			$catalog = is_array( $catalog ) ? $catalog : array();
		}

		return $catalog;
	}

	/**
	 * Category labels, keyed by the code used in the catalog.
	 *
	 * @return array<string, string>
	 */
	public static function categories() {
		return array(
			's' => __( 'Sans serif', 'smokytheme' ),
			'f' => __( 'Serif', 'smokytheme' ),
			'm' => __( 'Monospace', 'smokytheme' ),
			'd' => __( 'Display', 'smokytheme' ),
			'h' => __( 'Handwriting', 'smokytheme' ),
		);
	}

	/**
	 * Sanitizes a font choice: "system" or a family from the catalog.
	 *
	 * @param string $value Submitted value.
	 * @return string
	 */
	public static function sanitize( $value ) {
		$value = (string) $value;

		return ( 'system' !== $value && isset( self::catalog()[ $value ] ) ) ? $value : 'system';
	}

	/**
	 * CSS font-family stack for a chosen family.
	 *
	 * @param string $family Family name or "system".
	 * @return string
	 */
	public static function stack( $family ) {
		$manifest = self::manifest();

		if ( ! isset( $manifest[ $family ] ) ) {
			return self::SYSTEM_SANS;
		}

		$fallbacks = array(
			'f' => self::SYSTEM_SERIF,
			'm' => self::SYSTEM_MONO,
		);
		$category  = $manifest[ $family ]['category'];

		return '"' . $family . '", ' . ( isset( $fallbacks[ $category ] ) ? $fallbacks[ $category ] : self::SYSTEM_SANS );
	}

	/**
	 * The downloaded fonts, keyed by family.
	 *
	 * @return array<string, array>
	 */
	private static function manifest() {
		$manifest = get_option( self::MANIFEST, array() );

		return is_array( $manifest ) ? $manifest : array();
	}

	/**
	 * Families the site currently uses that are available locally.
	 *
	 * @return string[]
	 */
	public static function used() {
		$manifest = self::manifest();
		$used     = array();

		foreach ( array( 'font_body', 'font_headings' ) as $key ) {
			$family = (string) SmokyTheme_Options::get( $key );

			if ( isset( $manifest[ $family ] ) ) {
				$used[ $family ] = $family;
			}
		}

		return array_values( $used );
	}

	/**
	 * URL of a downloaded file.
	 *
	 * @param string $dir  Font folder.
	 * @param string $file File name.
	 * @return string
	 */
	private static function url( $dir, $file ) {
		$uploads = wp_get_upload_dir();

		return set_url_scheme( $uploads['baseurl'] ) . '/' . self::DIR . '/' . $dir . '/' . $file;
	}

	/**
	 * The @font-face rules for the used fonts.
	 *
	 * @return string
	 */
	public static function font_face_css() {
		$manifest = self::manifest();
		$css      = '';

		foreach ( self::used() as $family ) {
			foreach ( $manifest[ $family ]['faces'] as $face ) {
				$css .= sprintf(
					'@font-face{font-family:"%1$s";font-style:normal;font-weight:%2$s;font-display:swap;src:url(%3$s) format("woff2");unicode-range:%4$s}',
					$family,
					$face['weight'],
					esc_url( self::url( $manifest[ $family ]['dir'], $face['file'] ) ),
					$face['range']
				);
			}
		}

		return $css;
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
		$manifest = self::manifest();

		foreach ( self::used() as $family ) {
			foreach ( $manifest[ $family ]['faces'] as $face ) {
				if ( 'latin' === $face['subset'] ) {
					printf(
						'<link rel="preload" as="font" type="font/woff2" href="%s" crossorigin>' . "\n",
						esc_url( self::url( $manifest[ $family ]['dir'], $face['file'] ) )
					);
					break;
				}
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
	 * Puts the chosen stacks into theme.json styles.
	 *
	 * @param WP_Theme_JSON_Data $theme_json Theme data.
	 * @return WP_Theme_JSON_Data
	 */
	public function filter_theme_json( $theme_json ) {
		$manifest = self::manifest();
		$body     = (string) SmokyTheme_Options::get( 'font_body' );
		$head     = (string) SmokyTheme_Options::get( 'font_headings' );
		$update   = array(
			'version' => 3,
			'styles'  => array(),
		);

		if ( isset( $manifest[ $body ] ) ) {
			$update['styles']['typography']['fontFamily'] = self::stack( $body );
		}

		if ( isset( $manifest[ $head ] ) ) {
			$update['styles']['elements']['heading']['typography']['fontFamily'] = self::stack( $head );
		}

		$families = array();

		foreach ( array_unique( array( $body, $head ) ) as $family ) {
			if ( isset( $manifest[ $family ] ) ) {
				$families[] = array(
					'slug'       => sanitize_title( $family ),
					'name'       => $family,
					'fontFamily' => self::stack( $family ),
				);
			}
		}

		if ( ! empty( $families ) ) {
			$data = $theme_json->get_data();
			$base = isset( $data['settings']['typography']['fontFamilies'] ) ? $data['settings']['typography']['fontFamilies'] : array();
			$base = isset( $base['theme'] ) ? $base['theme'] : $base;

			$update['settings']['typography']['fontFamilies'] = array_merge( $base, $families );
		}

		if ( empty( $update['styles'] ) ) {
			unset( $update['styles'] );
		}

		return $theme_json->update_with( $update );
	}

	/**
	 * Downloads the chosen fonts that are not on the site yet.
	 */
	public function sync() {
		$manifest = self::manifest();
		$errors   = array();

		foreach ( array( 'font_body', 'font_headings' ) as $key ) {
			$family = (string) SmokyTheme_Options::get( $key );

			if ( 'system' === $family || isset( $manifest[ $family ] ) || ! isset( self::catalog()[ $family ] ) ) {
				continue;
			}

			$result = $this->download( $family );

			if ( is_wp_error( $result ) ) {
				$errors[ $family ] = $result->get_error_message();
			} else {
				$manifest[ $family ] = $result;
			}
		}

		update_option( self::MANIFEST, $manifest );
		update_option( self::STATUS, array( 'errors' => $errors ), false );
		WP_Theme_JSON_Resolver::clean_cached_data();
	}

	/**
	 * Tries again, at most once an hour, when a chosen font failed to download.
	 */
	public function maybe_retry() {
		$status = get_option( self::STATUS, array() );

		if ( empty( $status['errors'] ) || get_transient( 'smokytheme_fonts_retry' ) ) {
			return;
		}

		set_transient( 'smokytheme_fonts_retry', 1, HOUR_IN_SECONDS );
		$this->sync();
	}

	/**
	 * Messages about fonts that could not be downloaded.
	 *
	 * @return array<string, string> Family => message.
	 */
	public static function errors() {
		$status = get_option( self::STATUS, array() );

		return ! empty( $status['errors'] ) && is_array( $status['errors'] ) ? $status['errors'] : array();
	}

	/**
	 * Downloads one family: asks Google for its CSS, then saves every woff2 file.
	 *
	 * @param string $family Family name from the catalog.
	 * @return array|WP_Error Manifest entry or an error.
	 */
	private function download( $family ) {
		$catalog = self::catalog();
		$wanted  = array_values( array_intersect( array( 400, 500, 600, 700 ), $catalog[ $family ][1] ) );

		if ( empty( $wanted ) ) {
			$wanted = array( (int) $catalog[ $family ][1][0] );
		}

		$url      = 'https://fonts.googleapis.com/css2?family=' . rawurlencode( $family ) . ':wght@' . implode( ';', $wanted ) . '&display=swap';
		$response = wp_remote_get(
			$url,
			array(
				'timeout'    => 20,
				// A current browser agent makes Google answer with woff2 files split by script.
				'user-agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0 Safari/537.36',
			)
		);

		if ( is_wp_error( $response ) ) {
			return $response;
		}

		if ( 200 !== (int) wp_remote_retrieve_response_code( $response ) ) {
			return new WP_Error( 'smokytheme_font_css', __( 'Google Fonts did not return this font.', 'smokytheme' ) );
		}

		$blocks = $this->parse_css( wp_remote_retrieve_body( $response ) );

		if ( empty( $blocks ) ) {
			return new WP_Error( 'smokytheme_font_parse', __( 'The font data could not be read.', 'smokytheme' ) );
		}

		$uploads = wp_get_upload_dir();
		$slug    = sanitize_title( $family );
		$folder  = trailingslashit( $uploads['basedir'] ) . self::DIR . '/' . $slug;

		if ( ! wp_mkdir_p( $folder ) ) {
			return new WP_Error( 'smokytheme_font_dir', __( 'The uploads folder is not writable.', 'smokytheme' ) );
		}

		$faces = array();
		$saved = array();

		foreach ( $blocks as $block ) {
			$name = $block['subset'] . '-' . md5( $block['url'] ) . '.woff2';

			if ( ! isset( $saved[ $block['url'] ] ) ) {
				$file = wp_remote_get(
					$block['url'],
					array(
						'timeout'  => 30,
						'stream'   => true,
						'filename' => $folder . '/' . $name,
					)
				);

				if ( is_wp_error( $file ) || 200 !== (int) wp_remote_retrieve_response_code( $file ) ) {
					return new WP_Error( 'smokytheme_font_file', __( 'A font file could not be downloaded.', 'smokytheme' ) );
				}

				$saved[ $block['url'] ] = $name;
			}

			$faces[] = array(
				'subset' => $block['subset'],
				'weight' => $block['weight'],
				'file'   => $name,
				'range'  => $block['range'],
			);
		}

		return array(
			'dir'      => $slug,
			'category' => $catalog[ $family ][0],
			'faces'    => $faces,
		);
	}

	/**
	 * Reads Google's @font-face blocks. Blocks that point to the same file (a
	 * variable font served for several weights) are merged into one weight range.
	 *
	 * @param string $css CSS returned by Google Fonts.
	 * @return array[] Entries with subset, weight, url and range.
	 */
	private function parse_css( $css ) {
		$out = array();

		if ( ! preg_match_all( '#/\*\s*([a-z0-9-]+)\s*\*/\s*@font-face\s*\{([^}]*)\}#i', $css, $matches, PREG_SET_ORDER ) ) {
			return $out;
		}

		foreach ( $matches as $match ) {
			$body = $match[2];

			if ( ! preg_match( '#url\((https://fonts\.gstatic\.com/[^)]+\.woff2)\)#', $body, $url )
				|| ! preg_match( '#unicode-range:\s*([^;]+);#', $body, $range )
				|| ! preg_match( '#font-weight:\s*(\d+)#', $body, $weight )
				|| preg_match( '#font-style:\s*italic#', $body ) ) {
				continue;
			}

			$key = $url[1];

			if ( isset( $out[ $key ] ) ) {
				$out[ $key ]['max'] = max( $out[ $key ]['max'], (int) $weight[1] );
				$out[ $key ]['min'] = min( $out[ $key ]['min'], (int) $weight[1] );
				continue;
			}

			$out[ $key ] = array(
				'subset' => sanitize_key( $match[1] ),
				'url'    => $key,
				'range'  => trim( $range[1] ),
				'min'    => (int) $weight[1],
				'max'    => (int) $weight[1],
			);
		}

		foreach ( $out as $key => $entry ) {
			$out[ $key ]['weight'] = $entry['min'] === $entry['max'] ? (string) $entry['min'] : $entry['min'] . ' ' . $entry['max'];
		}

		return array_values( $out );
	}
}
