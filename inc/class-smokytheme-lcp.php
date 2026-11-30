<?php
/**
 * Largest Contentful Paint helper.
 *
 * @package SmokyTheme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Finds a CSS background image in the first block of the current page and
 * preloads it with high priority. Browsers cannot discover those images from
 * the HTML, so this is the usual reason a hero section scores badly on mobile.
 * Regular <img> tags are already handled by WordPress core.
 */
class SmokyTheme_LCP {

	/**
	 * Hooks into WordPress.
	 */
	public function __construct() {
		add_action( 'wp_head', array( $this, 'print_preload' ), 2 );
	}

	/**
	 * Prints the preload link.
	 */
	public function print_preload() {
		$url = $this->find_image_url();

		/**
		 * Filters the image URL preloaded as the likely LCP element.
		 *
		 * @param string $url Image URL, or an empty string for none.
		 */
		$url = apply_filters( 'smokytheme_lcp_image_url', $url );

		if ( empty( $url ) ) {
			return;
		}

		printf( '<link rel="preload" as="image" href="%s" fetchpriority="high">' . "\n", esc_url( $url ) );
	}

	/**
	 * Looks for a background image in the first block of the queried post.
	 *
	 * @return string
	 */
	private function find_image_url() {
		if ( ! is_singular() ) {
			return '';
		}

		$post = get_queried_object();

		if ( ! $post instanceof WP_Post || '' === trim( $post->post_content ) ) {
			return '';
		}

		foreach ( parse_blocks( $post->post_content ) as $block ) {
			if ( empty( $block['blockName'] ) ) {
				continue;
			}

			// Only the first real block can be above the fold in practice.
			return $this->image_from_block( $block, $post );
		}

		return '';
	}

	/**
	 * Reads a background image from a block, following the first child chain.
	 *
	 * @param array   $block Parsed block.
	 * @param WP_Post $post  Current post.
	 * @return string
	 */
	private function image_from_block( array $block, WP_Post $post ) {
		$attrs = isset( $block['attrs'] ) && is_array( $block['attrs'] ) ? $block['attrs'] : array();

		if ( isset( $attrs['style']['background']['backgroundImage']['url'] ) ) {
			return (string) $attrs['style']['background']['backgroundImage']['url'];
		}

		// A Cover block only paints its image as a CSS background in these two cases.
		if ( 'core/cover' === $block['blockName'] && ! empty( $attrs['url'] ) && ( ! empty( $attrs['hasParallax'] ) || ! empty( $attrs['isRepeated'] ) ) ) {
			return (string) $attrs['url'];
		}

		if ( 'core/cover' === $block['blockName'] && ! empty( $attrs['useFeaturedImage'] ) && ( ! empty( $attrs['hasParallax'] ) || ! empty( $attrs['isRepeated'] ) ) ) {
			$featured = get_the_post_thumbnail_url( $post, 'full' );

			return $featured ? $featured : '';
		}

		if ( ! empty( $block['innerBlocks'] ) ) {
			foreach ( $block['innerBlocks'] as $inner ) {
				if ( ! empty( $inner['blockName'] ) ) {
					return $this->image_from_block( $inner, $post );
				}
			}
		}

		return '';
	}
}
