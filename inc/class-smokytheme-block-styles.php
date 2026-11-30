<?php
/**
 * Extra block styles for core blocks.
 *
 * @package SmokyTheme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registers a few style variations. Each one ships its own small stylesheet,
 * which WordPress prints only on pages that contain the block.
 */
class SmokyTheme_Block_Styles {

	/**
	 * Hooks into WordPress.
	 */
	public function __construct() {
		add_action( 'init', array( $this, 'register' ) );
	}

	/**
	 * Registers the styles and their CSS.
	 */
	public function register() {
		$styles = array(
			'core/button' => array(
				'file'   => 'button-soft',
				'styles' => array( 'soft' => __( 'Soft', 'smokytheme' ) ),
			),
			'core/group'  => array(
				'file'   => 'group-card',
				'styles' => array(
					'card'  => __( 'Card', 'smokytheme' ),
					'boxed' => __( 'Boxed', 'smokytheme' ),
				),
			),
			'core/image'  => array(
				'file'   => 'image-rounded',
				'styles' => array( 'soft-corners' => __( 'Soft corners', 'smokytheme' ) ),
			),
		);

		foreach ( $styles as $block => $config ) {
			foreach ( $config['styles'] as $name => $label ) {
				register_block_style(
					$block,
					array(
						'name'  => $name,
						'label' => $label,
					)
				);
			}

			wp_enqueue_block_style(
				$block,
				array(
					'handle' => 'smokytheme-' . $config['file'],
					'src'    => get_template_directory_uri() . '/assets/css/dist/blocks/' . $config['file'] . '.css',
					'path'   => get_template_directory() . '/assets/css/dist/blocks/' . $config['file'] . '.css',
					'ver'    => SMOKYTHEME_VERSION,
				)
			);
		}
	}
}
