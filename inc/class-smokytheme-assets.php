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
	 * Builds the combined stylesheet.
	 *
	 * @return string
	 */
	private function build_css() {
		$width = max( 600, (int) SmokyTheme_Options::get( 'container_width' ) );
		$css   = ':root{--st-container:' . $width . 'px;--st-wide:' . ( $width + 200 ) . 'px}';

		foreach ( self::components() as $path ) {
			$css .= $this->read_file( $path );
		}

		if ( ! SmokyTheme_Options::get( 'link_underline' ) ) {
			// Beats the link style WordPress prints from theme.json, which comes later.
			$css .= 'body a:not(.wp-element-button){text-decoration:none}';
		}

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
