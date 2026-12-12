<?php
/**
 * Theme setup: supports, menus, widget areas.
 *
 * @package SmokyTheme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registers theme supports, navigation menus and widget areas.
 */
class SmokyTheme_Setup {

	/**
	 * Hooks into WordPress.
	 */
	public function __construct() {
		add_action( 'after_setup_theme', array( $this, 'setup' ) );
		add_action( 'widgets_init', array( $this, 'register_sidebars' ) );
		add_action( 'init', array( $this, 'register_pattern_category' ) );
		add_filter( 'should_load_separate_core_block_assets', '__return_true' );
		add_filter( 'excerpt_length', array( $this, 'excerpt_length' ) );
		add_filter( 'excerpt_more', array( $this, 'excerpt_more' ) );
	}

	/**
	 * Theme supports and menus.
	 */
	public function setup() {
		load_theme_textdomain( 'smokytheme', get_template_directory() . '/languages' );

		add_theme_support( 'title-tag' );
		add_theme_support( 'automatic-feed-links' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'align-wide' );
		add_theme_support( 'editor-styles' );
		add_theme_support( 'wp-block-styles' );
		add_theme_support(
			'custom-background',
			array(
				'default-color' => 'ffffff',
			)
		);
		add_theme_support(
			'custom-header',
			array(
				'width'       => 1920,
				'height'      => 300,
				'flex-width'  => true,
				'flex-height' => true,
				'header-text' => false,
			)
		);
		add_editor_style( 'assets/css/editor.css' );
		add_theme_support( 'block-template-parts' );
		add_theme_support( 'customize-selective-refresh-widgets' );
		add_theme_support(
			'html5',
			array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'script', 'style' )
		);
		add_theme_support(
			'custom-logo',
			array(
				'height'               => 120,
				'width'                => 360,
				'flex-height'          => true,
				'flex-width'           => true,
				'unlink-homepage-logo' => true,
			)
		);

		register_nav_menus(
			array(
				'primary' => esc_html__( 'Primary menu', 'smokytheme' ),
				'footer'  => esc_html__( 'Footer menu', 'smokytheme' ),
			)
		);

		$GLOBALS['content_width'] = (int) SmokyTheme_Options::get( 'container_width' ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
	}

	/**
	 * Registers the sidebar and the five footer widget areas.
	 */
	public function register_sidebars() {
		$args = array(
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		);

		register_sidebar(
			array_merge(
				$args,
				array(
					'name'        => esc_html__( 'Sidebar', 'smokytheme' ),
					'id'          => 'sidebar-1',
					'description' => esc_html__( 'Widgets shown next to your content.', 'smokytheme' ),
				)
			)
		);

		for ( $i = 1; $i <= 5; $i++ ) {
			register_sidebar(
				array_merge(
					$args,
					array(
						/* translators: %d: footer column number. */
						'name'        => sprintf( esc_html__( 'Footer column %d', 'smokytheme' ), $i ),
						'id'          => 'footer-' . $i,
						'description' => esc_html__( 'Shown in the footer. The number of columns is set in the Customizer.', 'smokytheme' ),
					)
				)
			);
		}
	}

	/**
	 * Excerpt length from the Customizer.
	 *
	 * @return int
	 */
	public function excerpt_length() {
		return max( 10, (int) SmokyTheme_Options::get( 'excerpt_length' ) );
	}

	/**
	 * Excerpt ending.
	 *
	 * @return string
	 */
	public function excerpt_more() {
		return '&hellip;';
	}

	/**
	 * Registers the pattern category used by the bundled patterns.
	 */
	public function register_pattern_category() {
		register_block_pattern_category(
			'smokytheme',
			array( 'label' => __( 'SmokyTheme', 'smokytheme' ) )
		);
	}
}
