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
		add_action( 'customize_register', array( $this, 'order_header_image' ), 20 );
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
		$this->register_layout( $wp_customize );
		$this->register_header( $wp_customize );
		$this->register_social( $wp_customize );
		$this->register_title_bar( $wp_customize );
		$this->register_blog( $wp_customize );
		$this->register_footer( $wp_customize );
		$this->register_colors( $wp_customize );
		$this->register_typography( $wp_customize );
		$this->register_branding( $wp_customize );
	}

	/**
	 * Moves the header image control into the Header section, so it is not a section of its own.
	 *
	 * @param WP_Customize_Manager $wp_customize Customizer manager.
	 */
	public function order_header_image( $wp_customize ) {
		$control = $wp_customize->get_control( 'header_image' );

		if ( $control ) {
			$control->section  = 'smokytheme_header';
			$control->priority = 300;
		}

		$wp_customize->remove_section( 'header_image' );
	}

	/**
	 * Logo size and tagline, added to the core Site Identity section.
	 *
	 * @param WP_Customize_Manager $wp_customize Customizer manager.
	 */
	private function register_branding( $wp_customize ) {
		$this->add_number( $wp_customize, 'logo_width', 'title_tagline', __( 'Logo width (px, 0 = automatic)', 'smokytheme' ), 0, 600, 1 );
		$this->add_checkbox( $wp_customize, 'show_site_title', 'title_tagline', __( 'Show the site title next to the logo', 'smokytheme' ) );
		$this->add_checkbox( $wp_customize, 'show_tagline', 'title_tagline', __( 'Show the tagline under the site title', 'smokytheme' ) );
	}

	/**
	 * Typography section: font sizes in pixels. 0 keeps the theme's size.
	 *
	 * @param WP_Customize_Manager $wp_customize Customizer manager.
	 */
	private function register_typography( $wp_customize ) {
		$wp_customize->add_section(
			'smokytheme_typography',
			array(
				'priority'    => 42,
				'title'       => esc_html__( 'Typography', 'smokytheme' ),
				'description' => esc_html__( 'Font sizes in pixels. Leave 0 to keep the theme size.', 'smokytheme' ),
			)
		);

		$this->add_number( $wp_customize, 'font_size_body', 'smokytheme_typography', __( 'Text', 'smokytheme' ), 0, 40, 1 );

		foreach ( array( 1, 2, 3, 4, 5, 6 ) as $level ) {
			/* translators: %d: heading level, 1 to 6. */
			$this->add_number( $wp_customize, 'font_size_h' . $level, 'smokytheme_typography', sprintf( __( 'Heading %d', 'smokytheme' ), $level ), 0, 120, 1 );
		}

		foreach ( array( 1, 2, 3, 4, 5, 6 ) as $level ) {
			/* translators: %d: heading level, 1 to 6. */
			$this->add_number( $wp_customize, 'font_size_h' . $level . '_m', 'smokytheme_typography', sprintf( __( 'Heading %d on mobile', 'smokytheme' ), $level ), 0, 120, 1 );
		}

		$this->add_number( $wp_customize, 'font_size_menu', 'smokytheme_typography', __( 'Menu', 'smokytheme' ), 0, 40, 1 );
		$this->add_select(
			$wp_customize,
			'font_weight_menu',
			'smokytheme_typography',
			__( 'Menu weight', 'smokytheme' ),
			array(
				''    => esc_html__( 'Theme default', 'smokytheme' ),
				'400' => esc_html__( 'Normal', 'smokytheme' ),
				'500' => esc_html__( 'Medium', 'smokytheme' ),
				'600' => esc_html__( 'Semi-bold', 'smokytheme' ),
				'700' => esc_html__( 'Bold', 'smokytheme' ),
			)
		);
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
				'priority' => 22,
				'title'    => esc_html__( 'Layout', 'smokytheme' ),
			)
		);

		$this->add_select(
			$wp_customize,
			'site_layout',
			'smokytheme_layout',
			__( 'Site layout', 'smokytheme' ),
			array(
				'wide'  => esc_html__( 'Wide (full-width header and footer)', 'smokytheme' ),
				'boxed' => esc_html__( 'Boxed (the whole site in a centered box)', 'smokytheme' ),
				'full'  => esc_html__( 'Full width (no side margins)', 'smokytheme' ),
			)
		);
		$this->add_number( $wp_customize, 'container_width', 'smokytheme_layout', __( 'Container width (px)', 'smokytheme' ), 600, 1920, 10 );
		$this->add_number( $wp_customize, 'sidebar_width', 'smokytheme_layout', __( 'Sidebar width (px)', 'smokytheme' ), 200, 500, 10 );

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
	 * Header section.
	 *
	 * @param WP_Customize_Manager $wp_customize Customizer manager.
	 */
	private function register_header( $wp_customize ) {
		$wp_customize->add_section(
			'smokytheme_header',
			array(
				'priority' => 24,
				'title'    => esc_html__( 'Header', 'smokytheme' ),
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
				'side'    => esc_html__( 'Vertical header on the left (wide screens)', 'smokytheme' ),
			)
		);
		$this->add_number( $wp_customize, 'side_header_width', 'smokytheme_header', __( 'Vertical header width (px)', 'smokytheme' ), 180, 420, 10 );

		$this->add_checkbox( $wp_customize, 'header_sticky', 'smokytheme_header', __( 'Keep the header visible while scrolling (sticky header)', 'smokytheme' ) );
		$this->add_number( $wp_customize, 'header_padding_top', 'smokytheme_header', __( 'Space above the header content (px)', 'smokytheme' ), 0, 120, 1 );
		$this->add_number( $wp_customize, 'header_padding_bottom', 'smokytheme_header', __( 'Space below the header content (px)', 'smokytheme' ), 0, 120, 1 );
		$this->add_number( $wp_customize, 'header_padding_left', 'smokytheme_header', __( 'Space left of the header content (px, 0 = automatic)', 'smokytheme' ), 0, 120, 1 );
		$this->add_number( $wp_customize, 'header_padding_right', 'smokytheme_header', __( 'Space right of the header content (px, 0 = automatic)', 'smokytheme' ), 0, 120, 1 );
		$this->add_number( $wp_customize, 'menu_padding', 'smokytheme_header', __( 'Space left and right of each menu link (px, 0 = automatic)', 'smokytheme' ), 0, 60, 1 );

		$this->add_checkbox( $wp_customize, 'header_search', 'smokytheme_header', __( 'Show a search icon in the header', 'smokytheme' ) );
		$this->add_checkbox( $wp_customize, 'header_social', 'smokytheme_header', __( 'Show the social links in the header', 'smokytheme' ) );
		$this->add_text( $wp_customize, 'header_button_text', 'smokytheme_header', __( 'Header button text (empty = no button)', 'smokytheme' ), 'sanitize_text_field' );
		$this->add_text( $wp_customize, 'header_button_url', 'smokytheme_header', __( 'Header button link', 'smokytheme' ), 'esc_url_raw', 'url' );
		$this->add_checkbox( $wp_customize, 'header_button_new_tab', 'smokytheme_header', __( 'Open the header button in a new tab', 'smokytheme' ) );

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
				'priority' => 44,
				'title'    => esc_html__( 'Blog', 'smokytheme' ),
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
		$this->add_checkbox( $wp_customize, 'author_box', 'smokytheme_blog', __( 'Show an author box under single posts', 'smokytheme' ) );
		$this->add_checkbox( $wp_customize, 'share_buttons', 'smokytheme_blog', __( 'Show share buttons under single posts', 'smokytheme' ) );
		$this->add_checkbox( $wp_customize, 'post_navigation', 'smokytheme_blog', __( 'Show previous and next post links', 'smokytheme' ) );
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
				'priority' => 46,
				'title'    => esc_html__( 'Footer', 'smokytheme' ),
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

		$this->add_checkbox( $wp_customize, 'footer_social', 'smokytheme_footer', __( 'Show the social links in the footer', 'smokytheme' ) );
		$this->add_checkbox( $wp_customize, 'scroll_top', 'smokytheme_footer', __( 'Show a back-to-top button', 'smokytheme' ) );
		$this->add_select(
			$wp_customize,
			'scroll_top_side',
			'smokytheme_footer',
			__( 'Back-to-top button position', 'smokytheme' ),
			array(
				'right' => esc_html__( 'Bottom right', 'smokytheme' ),
				'left'  => esc_html__( 'Bottom left', 'smokytheme' ),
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
	 * Social links section.
	 *
	 * @param WP_Customize_Manager $wp_customize Customizer manager.
	 */
	private function register_social( $wp_customize ) {
		$wp_customize->add_section(
			'smokytheme_social',
			array(
				'priority'    => 26,
				'title'       => esc_html__( 'Social links', 'smokytheme' ),
				'description' => esc_html__( 'Fill in the profiles you use. Switch them on in the Header and Footer sections.', 'smokytheme' ),
			)
		);

		foreach ( SmokyTheme_Features::networks() as $key => $label ) {
			if ( 'email' === $key ) {
				$this->add_text( $wp_customize, 'social_email', 'smokytheme_social', $label, 'sanitize_email', 'email' );
			} else {
				$this->add_text( $wp_customize, 'social_' . $key, 'smokytheme_social', $label, 'esc_url_raw', 'url' );
			}
		}
	}

	/**
	 * Page title bar section.
	 *
	 * @param WP_Customize_Manager $wp_customize Customizer manager.
	 */
	private function register_title_bar( $wp_customize ) {
		$wp_customize->add_section(
			'smokytheme_title_bar',
			array(
				'priority' => 27,
				'title'    => esc_html__( 'Page title bar', 'smokytheme' ),
			)
		);

		$this->add_checkbox( $wp_customize, 'title_bar', 'smokytheme_title_bar', __( 'Show a title bar under the header', 'smokytheme' ) );
		$this->add_checkbox( $wp_customize, 'title_bar_breadcrumbs', 'smokytheme_title_bar', __( 'Show breadcrumbs in the title bar', 'smokytheme' ) );
		$this->add_select(
			$wp_customize,
			'title_bar_align',
			'smokytheme_title_bar',
			__( 'Text alignment', 'smokytheme' ),
			array(
				'left'   => esc_html__( 'Left', 'smokytheme' ),
				'center' => esc_html__( 'Center', 'smokytheme' ),
				'right'  => esc_html__( 'Right', 'smokytheme' ),
			)
		);
		$this->add_number( $wp_customize, 'title_bar_padding', 'smokytheme_title_bar', __( 'Space above and below (px)', 'smokytheme' ), 0, 300, 1 );

		foreach ( array(
			'title_bar_bg'    => __( 'Background color', 'smokytheme' ),
			'title_bar_color' => __( 'Text color', 'smokytheme' ),
		) as $key => $label ) {
			$wp_customize->add_setting(
				'smokytheme_' . $key,
				array(
					'default'           => '',
					'sanitize_callback' => 'sanitize_hex_color',
				)
			);
			$wp_customize->add_control(
				new WP_Customize_Color_Control(
					$wp_customize,
					'smokytheme_' . $key,
					array(
						'label'   => esc_html( $label ),
						'section' => 'smokytheme_title_bar',
					)
				)
			);
		}

		$wp_customize->add_setting(
			'smokytheme_title_bar_image',
			array(
				'default'           => '',
				'sanitize_callback' => 'esc_url_raw',
			)
		);
		$wp_customize->add_control(
			new WP_Customize_Image_Control(
				$wp_customize,
				'smokytheme_title_bar_image',
				array(
					'label'   => esc_html__( 'Background image', 'smokytheme' ),
					'section' => 'smokytheme_title_bar',
				)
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

		$this->add_checkbox( $wp_customize, 'link_underline', 'colors', __( 'Underline links in text', 'smokytheme' ) );

		$extra = array(
			'color_header_bg'    => __( 'Header background', 'smokytheme' ),
			'color_header_text'  => __( 'Header text and site title', 'smokytheme' ),
			'color_menu'         => __( 'Menu links', 'smokytheme' ),
			'color_menu_hover'   => __( 'Menu links on hover', 'smokytheme' ),
			'color_menu_current' => __( 'Menu link of the current page', 'smokytheme' ),
			'color_submenu_bg'   => __( 'Submenu background', 'smokytheme' ),
			'color_button_bg'    => __( 'Button background', 'smokytheme' ),
			'color_button_text'  => __( 'Button text', 'smokytheme' ),
			'color_button_hover' => __( 'Button background on hover', 'smokytheme' ),
		);

		foreach ( $extra as $key => $label ) {
			$wp_customize->add_setting(
				'smokytheme_' . $key,
				array(
					'default'           => '',
					'sanitize_callback' => 'sanitize_hex_color',
				)
			);
			$wp_customize->add_control(
				new WP_Customize_Color_Control(
					$wp_customize,
					'smokytheme_' . $key,
					array(
						'label'       => esc_html( $label ),
						'description' => esc_html__( 'Empty uses the colors above.', 'smokytheme' ),
						'section'     => 'colors',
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

	/**
	 * Adds a text setting and control.
	 *
	 * @param WP_Customize_Manager $wp_customize Customizer manager.
	 * @param string               $key          Option name.
	 * @param string               $section      Section ID.
	 * @param string               $label        Control label.
	 * @param callable             $sanitize     Sanitize callback.
	 * @param string               $type         Input type.
	 */
	private function add_text( $wp_customize, $key, $section, $label, $sanitize, $type = 'text' ) {
		$wp_customize->add_setting(
			'smokytheme_' . $key,
			array(
				'default'           => '',
				'sanitize_callback' => $sanitize,
			)
		);
		$wp_customize->add_control(
			'smokytheme_' . $key,
			array(
				'label'   => esc_html( $label ),
				'section' => $section,
				'type'    => $type,
			)
		);
	}
}
