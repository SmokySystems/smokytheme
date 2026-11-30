<?php
/**
 * Customizer settings.
 *
 * @package SmokyTheme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registers the Customizer panel, sections, settings and controls.
 */
class SmokyTheme_Customizer {

	/**
	 * Hooks into WordPress.
	 */
	public function __construct() {
		add_action( 'customize_register', array( $this, 'register' ) );
		add_action( 'customize_save_after', array( $this, 'flush_global_styles' ) );
	}

	/**
	 * Clears the cached theme.json output after a Customizer save.
	 */
	public function flush_global_styles() {
		if ( class_exists( 'WP_Theme_JSON_Resolver' ) ) {
			WP_Theme_JSON_Resolver::clean_cached_data();
		}
	}

	/**
	 * Registers everything.
	 *
	 * @param WP_Customize_Manager $wp_customize Customizer manager.
	 */
	public function register( $wp_customize ) {
		$wp_customize->add_panel(
			'smokytheme',
			array(
				'title'    => esc_html__( 'SmokyTheme', 'smokytheme' ),
				'priority' => 30,
			)
		);

		$this->register_layout( $wp_customize );
		$this->register_typography( $wp_customize );
		$this->register_header( $wp_customize );
		$this->register_blog( $wp_customize );
		$this->register_footer( $wp_customize );
		$this->register_colors( $wp_customize );
	}

	/**
	 * Layout section.
	 *
	 * @param WP_Customize_Manager $wp_customize Customizer manager.
	 */
	private function register_layout( $wp_customize ) {
		$wp_customize->add_section(
			'smokytheme_layout',
			array(
				'title' => esc_html__( 'Layout', 'smokytheme' ),
				'panel' => 'smokytheme',
			)
		);

		$this->add_number( $wp_customize, 'container_width', 'smokytheme_layout', __( 'Container width (px)', 'smokytheme' ), 600, 1920, 10 );

		$sidebar_choices = array(
			'right' => esc_html__( 'Content and right sidebar', 'smokytheme' ),
			'left'  => esc_html__( 'Left sidebar and content', 'smokytheme' ),
			'none'  => esc_html__( 'Content only', 'smokytheme' ),
		);

		$this->add_select( $wp_customize, 'layout_blog', 'smokytheme_layout', __( 'Blog, archives and search', 'smokytheme' ), $sidebar_choices );
		$this->add_select( $wp_customize, 'layout_post', 'smokytheme_layout', __( 'Single posts', 'smokytheme' ), $sidebar_choices );
		$this->add_select( $wp_customize, 'layout_page', 'smokytheme_layout', __( 'Pages', 'smokytheme' ), $sidebar_choices );
	}

	/**
	 * Typography section.
	 *
	 * @param WP_Customize_Manager $wp_customize Customizer manager.
	 */
	private function register_typography( $wp_customize ) {
		require_once get_template_directory() . '/inc/class-smokytheme-font-control.php';

		$description = esc_html__( 'Pick any Google Font. When you publish, your site downloads the font once and serves it itself, so visitors never contact Google.', 'smokytheme' );

		foreach ( SmokyTheme_Fonts::errors() as $family => $message ) {
			/* translators: 1: font name, 2: error message. */
			$description .= ' ' . sprintf( esc_html__( '%1$s could not be downloaded: %2$s', 'smokytheme' ), esc_html( $family ), esc_html( $message ) );
		}

		$wp_customize->add_section(
			'smokytheme_typography',
			array(
				'title'       => esc_html__( 'Typography', 'smokytheme' ),
				'description' => $description,
				'panel'       => 'smokytheme',
			)
		);

		$labels   = array(
			'font_body'     => __( 'Body font', 'smokytheme' ),
			'font_headings' => __( 'Heading font', 'smokytheme' ),
		);
		$defaults = SmokyTheme_Options::defaults();

		foreach ( $labels as $key => $label ) {
			$wp_customize->add_setting(
				'smokytheme_' . $key,
				array(
					'default'           => $defaults[ $key ],
					'sanitize_callback' => array( 'SmokyTheme_Fonts', 'sanitize' ),
				)
			);
			$wp_customize->add_control(
				new SmokyTheme_Font_Control(
					$wp_customize,
					'smokytheme_' . $key,
					array(
						'label'   => $label,
						'section' => 'smokytheme_typography',
					)
				)
			);
		}
	}

	/**
	 * Header section.
	 *
	 * @param WP_Customize_Manager $wp_customize Customizer manager.
	 */
	private function register_header( $wp_customize ) {
		$wp_customize->add_section(
			'smokytheme_header',
			array(
				'title' => esc_html__( 'Header', 'smokytheme' ),
				'panel' => 'smokytheme',
			)
		);

		$this->add_select(
			$wp_customize,
			'header_layout',
			'smokytheme_header',
			__( 'Header layout', 'smokytheme' ),
			array(
				'inline'  => esc_html__( 'Logo left, menu right', 'smokytheme' ),
				'stacked' => esc_html__( 'Logo centered, menu below', 'smokytheme' ),
			)
		);

		$source_choices = array(
			'classic' => esc_html__( 'Customizer layout (fastest)', 'smokytheme' ),
			'block'   => esc_html__( 'Block template part (edit with blocks)', 'smokytheme' ),
		);

		$this->add_select( $wp_customize, 'header_source', 'smokytheme_header', __( 'Build the header with', 'smokytheme' ), $source_choices );
		$this->add_select( $wp_customize, 'footer_source', 'smokytheme_header', __( 'Build the footer with', 'smokytheme' ), $source_choices );
	}

	/**
	 * Blog section.
	 *
	 * @param WP_Customize_Manager $wp_customize Customizer manager.
	 */
	private function register_blog( $wp_customize ) {
		$wp_customize->add_section(
			'smokytheme_blog',
			array(
				'title' => esc_html__( 'Blog', 'smokytheme' ),
				'panel' => 'smokytheme',
			)
		);

		$this->add_select(
			$wp_customize,
			'blog_columns',
			'smokytheme_blog',
			__( 'Columns in post lists', 'smokytheme' ),
			array(
				'1' => esc_html__( '1 column', 'smokytheme' ),
				'2' => esc_html__( '2 columns', 'smokytheme' ),
				'3' => esc_html__( '3 columns', 'smokytheme' ),
			)
		);

		$this->add_number( $wp_customize, 'excerpt_length', 'smokytheme_blog', __( 'Excerpt length (words)', 'smokytheme' ), 10, 100, 1 );
		$this->add_checkbox( $wp_customize, 'show_date', 'smokytheme_blog', __( 'Show the date', 'smokytheme' ) );
		$this->add_checkbox( $wp_customize, 'show_author', 'smokytheme_blog', __( 'Show the author', 'smokytheme' ) );
		$this->add_checkbox( $wp_customize, 'show_categories', 'smokytheme_blog', __( 'Show the categories', 'smokytheme' ) );
	}

	/**
	 * Footer section.
	 *
	 * @param WP_Customize_Manager $wp_customize Customizer manager.
	 */
	private function register_footer( $wp_customize ) {
		$wp_customize->add_section(
			'smokytheme_footer',
			array(
				'title' => esc_html__( 'Footer', 'smokytheme' ),
				'panel' => 'smokytheme',
			)
		);

		$this->add_select(
			$wp_customize,
			'footer_columns',
			'smokytheme_footer',
			__( 'Footer widget columns', 'smokytheme' ),
			array(
				'0' => esc_html__( 'No widget columns', 'smokytheme' ),
				'1' => '1',
				'2' => '2',
				'3' => '3',
				'4' => '4',
				'5' => '5',
			)
		);

		$defaults = SmokyTheme_Options::defaults();

		$wp_customize->add_setting(
			'smokytheme_footer_copyright',
			array(
				'default'           => $defaults['footer_copyright'],
				'sanitize_callback' => 'wp_kses_post',
			)
		);
		$wp_customize->add_control(
			'smokytheme_footer_copyright',
			array(
				'label'       => esc_html__( 'Copyright text', 'smokytheme' ),
				'description' => esc_html__( 'Use {year} and {site_title} as placeholders.', 'smokytheme' ),
				'section'     => 'smokytheme_footer',
				'type'        => 'textarea',
			)
		);
	}

	/**
	 * Colours, added to the core Colors section.
	 *
	 * @param WP_Customize_Manager $wp_customize Customizer manager.
	 */
	private function register_colors( $wp_customize ) {
		$labels = array(
			'base'           => esc_html__( 'Background', 'smokytheme' ),
			'base-alt'       => esc_html__( 'Alternative background', 'smokytheme' ),
			'contrast'       => esc_html__( 'Text', 'smokytheme' ),
			'contrast-muted' => esc_html__( 'Muted text', 'smokytheme' ),
			'accent'         => esc_html__( 'Links and buttons', 'smokytheme' ),
			'accent-hover'   => esc_html__( 'Links and buttons on hover', 'smokytheme' ),
			'border'         => esc_html__( 'Borders', 'smokytheme' ),
		);

		foreach ( SmokyTheme_Options::palette() as $slug => $default ) {
			$id = 'smokytheme_color_' . $slug;

			$wp_customize->add_setting(
				$id,
				array(
					'default'           => $default,
					'sanitize_callback' => 'sanitize_hex_color',
				)
			);
			$wp_customize->add_control(
				new WP_Customize_Color_Control(
					$wp_customize,
					$id,
					array(
						'label'   => isset( $labels[ $slug ] ) ? $labels[ $slug ] : $slug,
						'section' => 'colors',
					)
				)
			);
		}
	}

	/**
	 * Adds a select setting and control.
	 *
	 * @param WP_Customize_Manager  $wp_customize Customizer manager.
	 * @param string                $key          Option name.
	 * @param string                $section      Section ID.
	 * @param string                $label        Control label.
	 * @param array<string, string> $choices      Choices keyed by value.
	 */
	private function add_select( $wp_customize, $key, $section, $label, array $choices ) {
		$defaults = SmokyTheme_Options::defaults();

		$wp_customize->add_setting(
			'smokytheme_' . $key,
			array(
				'default'           => (string) $defaults[ $key ],
				'sanitize_callback' => static function ( $value, $setting ) use ( $choices ) {
					return array_key_exists( $value, $choices ) ? (string) $value : $setting->default;
				},
			)
		);
		$wp_customize->add_control(
			'smokytheme_' . $key,
			array(
				'label'   => esc_html( $label ),
				'section' => $section,
				'type'    => 'select',
				'choices' => $choices,
			)
		);
	}

	/**
	 * Adds a number setting and control.
	 *
	 * @param WP_Customize_Manager $wp_customize Customizer manager.
	 * @param string               $key          Option name.
	 * @param string               $section      Section ID.
	 * @param string               $label        Control label.
	 * @param int                  $min          Minimum.
	 * @param int                  $max          Maximum.
	 * @param int                  $step         Step.
	 */
	private function add_number( $wp_customize, $key, $section, $label, $min, $max, $step ) {
		$defaults = SmokyTheme_Options::defaults();

		$wp_customize->add_setting(
			'smokytheme_' . $key,
			array(
				'default'           => (int) $defaults[ $key ],
				'sanitize_callback' => static function ( $value ) use ( $min, $max ) {
					return min( $max, max( $min, absint( $value ) ) );
				},
			)
		);
		$wp_customize->add_control(
			'smokytheme_' . $key,
			array(
				'label'       => esc_html( $label ),
				'section'     => $section,
				'type'        => 'number',
				'input_attrs' => array(
					'min'  => $min,
					'max'  => $max,
					'step' => $step,
				),
			)
		);
	}

	/**
	 * Adds a checkbox setting and control.
	 *
	 * @param WP_Customize_Manager $wp_customize Customizer manager.
	 * @param string               $key          Option name.
	 * @param string               $section      Section ID.
	 * @param string               $label        Control label.
	 */
	private function add_checkbox( $wp_customize, $key, $section, $label ) {
		$defaults = SmokyTheme_Options::defaults();

		$wp_customize->add_setting(
			'smokytheme_' . $key,
			array(
				'default'           => (bool) $defaults[ $key ],
				'sanitize_callback' => 'rest_sanitize_boolean',
			)
		);
		$wp_customize->add_control(
			'smokytheme_' . $key,
			array(
				'label'   => esc_html( $label ),
				'section' => $section,
				'type'    => 'checkbox',
			)
		);
	}
}
