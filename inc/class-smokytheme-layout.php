<?php
/**
 * Layout resolution, body classes and the per-page settings meta box.
 *
 * @package SmokyTheme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Decides the sidebar layout of each request and stores per-page overrides.
 */
class SmokyTheme_Layout {

	const META_LAYOUT      = '_smokytheme_layout';
	const META_HIDE_TITLE  = '_smokytheme_hide_title';
	const META_TRANSPARENT = '_smokytheme_transparent_header';

	/**
	 * Hooks into WordPress.
	 */
	public function __construct() {
		add_filter( 'body_class', array( $this, 'body_class' ) );
		add_action( 'add_meta_boxes', array( $this, 'add_meta_box' ) );
		add_action( 'save_post', array( $this, 'save_meta_box' ) );
		add_action( 'init', array( $this, 'register_meta' ) );
	}

	/**
	 * Sidebar layout for the current request: right, left or none.
	 *
	 * @return string
	 */
	public static function get_layout() {
		if ( is_page_template( array( 'page-templates/full-width.php', 'page-templates/blank-canvas.php' ) ) || is_404() ) {
			return 'none';
		}

		$choices = array( 'right', 'left', 'none' );
		$layout  = '';

		if ( is_singular() ) {
			$override = get_post_meta( get_queried_object_id(), self::META_LAYOUT, true );

			if ( in_array( $override, $choices, true ) ) {
				$layout = $override;
			} else {
				$layout = SmokyTheme_Options::get( is_page() ? 'layout_page' : 'layout_post' );
			}
		} else {
			$layout = SmokyTheme_Options::get( 'layout_blog' );
		}

		if ( ! in_array( $layout, $choices, true ) || ! is_active_sidebar( 'sidebar-1' ) ) {
			return 'none';
		}

		return $layout;
	}

	/**
	 * Whether the page title is hidden visually for this post.
	 *
	 * @return bool
	 */
	public static function is_title_hidden() {
		return is_singular() && (bool) get_post_meta( get_queried_object_id(), self::META_HIDE_TITLE, true );
	}

	/**
	 * Whether the content of the current page has an h1 of its own.
	 *
	 * @return bool
	 */
	public static function content_has_h1() {
		if ( ! is_singular() ) {
			return false;
		}

		return false !== stripos( (string) get_post_field( 'post_content', get_queried_object_id() ), '<h1' );
	}

	/**
	 * Adds layout classes to the body.
	 *
	 * @param string[] $classes Body classes.
	 * @return string[]
	 */
	public function body_class( $classes ) {
		$classes[] = 'st-layout-' . self::get_layout();
		$classes[] = 'st-cols-' . min( 3, max( 1, (int) SmokyTheme_Options::get( 'blog_columns' ) ) );

		if ( 'stacked' === SmokyTheme_Options::get( 'header_layout' ) ) {
			$classes[] = 'st-header-stacked';
		}

		if ( 'side' === SmokyTheme_Options::get( 'header_layout' ) ) {
			$classes[] = 'st-header-side';
		}

		if ( SmokyTheme_Options::get( 'header_sticky' ) ) {
			$classes[] = 'st-sticky-header';
		}

		if ( self::is_title_hidden() ) {
			$classes[] = 'st-title-hidden';
		}

		if ( is_singular() && get_post_meta( get_queried_object_id(), self::META_TRANSPARENT, true ) ) {
			$classes[] = 'st-transparent-header';
		}

		return $classes;
	}

	/**
	 * Exposes the per-page settings to the REST API so the block editor and
	 * tools can read and write them.
	 */
	public function register_meta() {
		$args = array(
			'single'        => true,
			'show_in_rest'  => true,
			'auth_callback' => static function ( $allowed, $meta_key, $post_id ) {
				return current_user_can( 'edit_post', $post_id );
			},
		);

		foreach ( array( 'post', 'page' ) as $post_type ) {
			register_post_meta(
				$post_type,
				self::META_LAYOUT,
				array_merge(
					$args,
					array(
						'type'              => 'string',
						'sanitize_callback' => static function ( $value ) {
							return in_array( $value, array( 'right', 'left', 'none' ), true ) ? $value : '';
						},
					)
				)
			);

			foreach ( array( self::META_HIDE_TITLE, self::META_TRANSPARENT ) as $key ) {
				register_post_meta( $post_type, $key, array_merge( $args, array( 'type' => 'boolean' ) ) );
			}
		}
	}

	/**
	 * Registers the meta box for posts and pages.
	 */
	public function add_meta_box() {
		foreach ( array( 'post', 'page' ) as $post_type ) {
			add_meta_box(
				'smokytheme_settings',
				esc_html__( 'SmokyTheme settings', 'smokytheme' ),
				array( $this, 'render_meta_box' ),
				$post_type,
				'side'
			);
		}
	}

	/**
	 * Renders the meta box.
	 *
	 * @param WP_Post $post Current post.
	 */
	public function render_meta_box( $post ) {
		$layout      = get_post_meta( $post->ID, self::META_LAYOUT, true );
		$hide_title  = (bool) get_post_meta( $post->ID, self::META_HIDE_TITLE, true );
		$transparent = (bool) get_post_meta( $post->ID, self::META_TRANSPARENT, true );
		$choices     = array(
			''      => esc_html__( 'Default', 'smokytheme' ),
			'right' => esc_html__( 'Content and right sidebar', 'smokytheme' ),
			'left'  => esc_html__( 'Left sidebar and content', 'smokytheme' ),
			'none'  => esc_html__( 'Content only', 'smokytheme' ),
		);

		wp_nonce_field( 'smokytheme_save_settings', 'smokytheme_settings_nonce' );
		?>
		<p>
			<label for="smokytheme-layout"><strong><?php esc_html_e( 'Layout', 'smokytheme' ); ?></strong></label><br>
			<select id="smokytheme-layout" name="smokytheme_layout" class="widefat">
				<?php foreach ( $choices as $value => $label ) : ?>
					<option value="<?php echo esc_attr( $value ); ?>" <?php selected( $layout, $value ); ?>><?php echo esc_html( $label ); ?></option>
				<?php endforeach; ?>
			</select>
		</p>
		<p>
			<label>
				<input type="checkbox" name="smokytheme_hide_title" value="1" <?php checked( $hide_title ); ?>>
				<?php esc_html_e( 'Hide the title (screen readers still read it)', 'smokytheme' ); ?>
			</label>
		</p>
		<p>
			<label>
				<input type="checkbox" name="smokytheme_transparent_header" value="1" <?php checked( $transparent ); ?>>
				<?php esc_html_e( 'Transparent header over the content', 'smokytheme' ); ?>
			</label>
		</p>
		<?php
	}

	/**
	 * Saves the meta box.
	 *
	 * @param int $post_id Post ID.
	 */
	public function save_meta_box( $post_id ) {
		if ( ! isset( $_POST['smokytheme_settings_nonce'] ) ) {
			return;
		}

		if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['smokytheme_settings_nonce'] ) ), 'smokytheme_save_settings' ) ) {
			return;
		}

		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		$layout = isset( $_POST['smokytheme_layout'] ) ? sanitize_key( wp_unslash( $_POST['smokytheme_layout'] ) ) : '';

		if ( in_array( $layout, array( 'right', 'left', 'none' ), true ) ) {
			update_post_meta( $post_id, self::META_LAYOUT, $layout );
		} else {
			delete_post_meta( $post_id, self::META_LAYOUT );
		}

		foreach ( array(
			'smokytheme_hide_title'         => self::META_HIDE_TITLE,
			'smokytheme_transparent_header' => self::META_TRANSPARENT,
		) as $field => $meta_key ) {
			if ( ! empty( $_POST[ $field ] ) ) {
				update_post_meta( $post_id, $meta_key, 1 );
			} else {
				delete_post_meta( $post_id, $meta_key );
			}
		}
	}
}
