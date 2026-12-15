<?php
/**
 * Front-end assets: one inline stylesheet, one tiny inline script.
 *
 * @package SmokyTheme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Prints the theme CSS inline (no render-blocking request) and only the
 * components the current page needs.
 */
class SmokyTheme_Assets {

	/**
	 * Hooks into WordPress.
	 */
	public function __construct() {
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue' ) );
	}

	/**
	 * CSS components for the current request, as slug => absolute file path.
	 *
	 * @return array<string, string>
	 */
	public static function components() {
		$dir  = get_template_directory() . '/assets/css/dist/';
		$list = array(
			'base'       => $dir . 'base.css',
			'layout'     => $dir . 'layout.css',
			'header'     => $dir . 'header.css',
			'navigation' => $dir . 'navigation.css',
			'content'    => $dir . 'content.css',
			'footer'     => $dir . 'footer.css',
		);

		if ( 'none' !== SmokyTheme_Layout::get_layout() ) {
			$list['sidebar'] = $dir . 'sidebar.css';
		}

		if ( is_singular() && ( comments_open() || get_comments_number() ) ) {
			$list['comments'] = $dir . 'comments.css';
		}

		/**
		 * Filters the CSS components printed inline on this request.
		 *
		 * @param array $list Absolute file paths keyed by component slug.
		 */
		return apply_filters( 'smokytheme_css_components', $list );
	}

	/**
	 * Registers the inline style and scripts.
	 */
	public function enqueue() {
		// A handle without a source prints only its inline CSS, so there is no extra request.
		wp_register_style( 'smokytheme', false, array(), SMOKYTHEME_VERSION );
		wp_enqueue_style( 'smokytheme' );
		wp_add_inline_style( 'smokytheme', $this->build_css() );

		// Marks the page as script-enabled before first paint, so the mobile menu never flashes.
		wp_register_script( 'smokytheme-js-flag', false, array(), SMOKYTHEME_VERSION, array( 'in_footer' => false ) );
		wp_enqueue_script( 'smokytheme-js-flag' );
		wp_add_inline_script( 'smokytheme-js-flag', "document.documentElement.classList.add('st-js');" );

		if ( 'classic' === SmokyTheme_Options::get( 'header_source' ) && has_nav_menu( 'primary' ) ) {
			$js = $this->read_file( get_template_directory() . '/assets/js/navigation.js' );

			wp_register_script( 'smokytheme-navigation', false, array(), SMOKYTHEME_VERSION, array( 'in_footer' => true ) );
			wp_enqueue_script( 'smokytheme-navigation' );
			wp_add_inline_script( 'smokytheme-navigation', $js );
		}

		if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
			wp_enqueue_script( 'comment-reply' );
		}
	}

	/**
	 * CSS for the size and color options. Only options that were changed print anything.
	 * :root raises the weight above the theme.json styles, which WordPress prints later.
	 *
	 * @return string
	 */
	private function option_css() {
		$css = '';
		$px  = static function ( $key ) {
			return max( 0, (int) SmokyTheme_Options::get( $key ) );
		};
		$hex = static function ( $key ) {
			$value = sanitize_hex_color( (string) SmokyTheme_Options::get( $key ) );

			return $value ? $value : '';
		};

		$bar = '';

		if ( $hex( 'title_bar_bg' ) ) {
			$bar .= 'background-color:' . $hex( 'title_bar_bg' ) . ';';
		}

		if ( $hex( 'title_bar_color' ) ) {
			$bar .= 'color:' . $hex( 'title_bar_color' ) . ';';
		}

		$bar_image = esc_url_raw( (string) SmokyTheme_Options::get( 'title_bar_image' ) );

		if ( $bar_image ) {
			$bar .= 'background-image:url(' . esc_url( $bar_image ) . ');';
		}

		if ( 48 !== $px( 'title_bar_padding' ) ) {
			$bar .= '--st-title-pad:' . $px( 'title_bar_padding' ) . 'px;';
		}

		if ( '' !== $bar ) {
			$css .= '.st-title-bar{' . $bar . '}';

			if ( $hex( 'title_bar_color' ) ) {
				$css .= '.st-title-bar a{color:inherit}';
			}
		}

		if ( $px( 'logo_width' ) ) {
			$css .= '.custom-logo{width:' . $px( 'logo_width' ) . 'px;height:auto;max-height:none}';
		}

		$header = '';

		foreach ( array( 'top', 'bottom' ) as $side ) {
			if ( 16 !== $px( 'header_padding_' . $side ) ) {
				$header .= 'padding-' . $side . ':' . $px( 'header_padding_' . $side ) . 'px;';
			}
		}

		foreach ( array( 'left', 'right' ) as $side ) {
			if ( $px( 'header_padding_' . $side ) ) {
				$header .= 'padding-' . $side . ':' . $px( 'header_padding_' . $side ) . 'px;';
			}
		}

		if ( '' !== $header ) {
			$css .= '.site-header__inner{' . $header . '}';
		}

		if ( $px( 'font_size_body' ) ) {
			$css .= ':root body{font-size:' . $px( 'font_size_body' ) . 'px}';
		}

		$mobile = '';

		foreach ( array( 1, 2, 3, 4, 5, 6 ) as $level ) {
			if ( $px( 'font_size_h' . $level ) ) {
				$css .= ':root h' . $level . '{font-size:' . $px( 'font_size_h' . $level ) . 'px}';
			}

			if ( $px( 'font_size_h' . $level . '_m' ) ) {
				$mobile .= ':root h' . $level . '{font-size:' . $px( 'font_size_h' . $level . '_m' ) . 'px}';
			}
		}

		if ( '' !== $mobile ) {
			$css .= '@media (max-width:767px){' . $mobile . '}';
		}

		$menu = '';

		if ( $px( 'font_size_menu' ) ) {
			$menu .= 'font-size:' . $px( 'font_size_menu' ) . 'px;';
		}

		if ( in_array( (string) SmokyTheme_Options::get( 'font_weight_menu' ), array( '400', '500', '600', '700' ), true ) ) {
			$menu .= 'font-weight:' . SmokyTheme_Options::get( 'font_weight_menu' ) . ';';
		}

		if ( $hex( 'color_menu' ) ) {
			$menu .= 'color:' . $hex( 'color_menu' ) . ';';
		}

		if ( '' !== $menu ) {
			$css .= '.main-navigation a{' . $menu . '}';
		}

		if ( $hex( 'color_menu_hover' ) ) {
			$css .= '.main-navigation a:hover{color:' . $hex( 'color_menu_hover' ) . '}';
		}

		$current = $hex( 'color_menu_current' ) ? $hex( 'color_menu_current' ) : $hex( 'color_menu_hover' );

		if ( $current ) {
			$css .= '.main-navigation .current-menu-item>a,.main-navigation .current-menu-ancestor>a{color:' . $current . '}';
		}

		if ( $px( 'menu_padding' ) ) {
			$css .= '.main-navigation a{padding-inline:' . $px( 'menu_padding' ) . 'px}';
		}

		if ( $hex( 'color_submenu_bg' ) ) {
			$css .= '.main-navigation .sub-menu{background:' . $hex( 'color_submenu_bg' ) . '}';
		}

		if ( $hex( 'color_header_bg' ) ) {
			$css .= '.site-header{background:' . $hex( 'color_header_bg' ) . '}';
		}

		$header_image = get_header_image();

		if ( $header_image ) {
			$css .= '.site-header{background-image:url(' . esc_url( $header_image ) . ');background-size:cover;background-position:center;background-repeat:no-repeat}';
		}

		if ( $hex( 'color_header_text' ) ) {
			$css .= '.site-header,.site-title a,.site-description{color:' . $hex( 'color_header_text' ) . '}';
		}

		$button = '';

		if ( $hex( 'color_button_bg' ) ) {
			$button .= 'background-color:' . $hex( 'color_button_bg' ) . ';';
		}

		if ( $hex( 'color_button_text' ) ) {
			$button .= 'color:' . $hex( 'color_button_text' ) . ';';
		}

		// Kept light (one class) so a button's own block styles still win.
		$buttons = ':root :is(.wp-element-button,.wp-block-button__link),:root input[type=submit],:root button[type=submit]:not(.menu-toggle)';
		$hovers  = ':root :is(.wp-element-button,.wp-block-button__link):hover,:root input[type=submit]:hover,:root button[type=submit]:not(.menu-toggle):hover';

		if ( '' !== $button ) {
			$css .= $buttons . '{' . $button . '}';
		}

		if ( $hex( 'color_button_hover' ) ) {
			$css .= $hovers . '{background-color:' . $hex( 'color_button_hover' ) . '}';
		}

		return $css;
	}

	/**
	 * Screen width in pixels where the menu switches to the mobile button.
	 *
	 * @return int
	 */
	public static function menu_breakpoint() {
		/**
		 * Filters the width where the menu switches to the mobile button.
		 *
		 * @param int $width Width in pixels. Default 768.
		 */
		return max( 320, min( 1600, (int) apply_filters( 'smokytheme_mobile_breakpoint', 768 ) ) );
	}

	/**
	 * Builds the combined stylesheet.
	 *
	 * @return string
	 */
	private function build_css() {
		$width = max( 600, (int) SmokyTheme_Options::get( 'container_width' ) );
		$css   = ':root{--st-container:' . $width . 'px;--st-wide:' . ( $width + 200 ) . 'px;--st-side-w:' . min( 420, max( 180, (int) SmokyTheme_Options::get( 'side_header_width' ) ) ) . 'px;--st-sidebar:' . min( 500, max( 200, (int) SmokyTheme_Options::get( 'sidebar_width' ) ) ) . 'px}';

		$breakpoint = self::menu_breakpoint();

		foreach ( self::components() as $slug => $path ) {
			$part = $this->read_file( $path );

			// The width where the menu switches between the mobile button and the full menu.
			if ( in_array( $slug, array( 'navigation', 'extras' ), true ) && 768 !== $breakpoint ) {
				$part = str_replace( array( '(min-width:768px)', '(max-width:767.98px)' ), array( '(min-width:' . $breakpoint . 'px)', '(max-width:' . ( $breakpoint - 0.02 ) . 'px)' ), $part );
			}

			$css .= $part;
		}

		if ( ! SmokyTheme_Options::get( 'link_underline' ) ) {
			// Beats the link style WordPress prints from theme.json, which comes later.
			$css .= 'body a:not(.wp-element-button){text-decoration:none}';
		}

		$css .= $this->option_css();

		/**
		 * Filters the combined inline theme CSS.
		 *
		 * @param string $css CSS.
		 */
		return apply_filters( 'smokytheme_inline_css', $css );
	}

	/**
	 * Reads a file that ships with the theme.
	 *
	 * @param string $path Absolute path.
	 * @return string File contents, or an empty string when unreadable.
	 */
	private function read_file( $path ) {
		if ( ! is_readable( $path ) ) {
			return '';
		}

		// Local theme file, not a remote URL.
		$contents = file_get_contents( $path ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents

		return false === $contents ? '' : $contents;
	}
}
