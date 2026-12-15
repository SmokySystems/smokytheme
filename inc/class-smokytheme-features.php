<?php
/**
 * Optional front-end features: back-to-top button, social links, header search and button,
 * page title bar, site layout, author box and post navigation. Each one prints nothing until it is switched on.
 *
 * @package SmokyTheme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Renders the optional features.
 */
class SmokyTheme_Features {

	/**
	 * Hooks into WordPress.
	 */
	public function __construct() {
		add_filter( 'body_class', array( $this, 'body_class' ) );
		add_filter( 'smokytheme_css_components', array( $this, 'css_components' ) );
		add_action( 'smokytheme_after_header', array( $this, 'title_bar' ) );
		add_action( 'smokytheme_after_entry', array( $this, 'after_entry' ), 20 );
		add_action( 'wp_footer', array( $this, 'scroll_top' ) );
	}

	/**
	 * Social networks: key => label. The key is also the option suffix.
	 *
	 * @return array<string, string>
	 */
	public static function networks() {
		return array(
			'facebook'  => 'Facebook',
			'x'         => 'X',
			'instagram' => 'Instagram',
			'linkedin'  => 'LinkedIn',
			'youtube'   => 'YouTube',
			'pinterest' => 'Pinterest',
			'tiktok'    => 'TikTok',
			'whatsapp'  => 'WhatsApp',
			'telegram'  => 'Telegram',
			'github'    => 'GitHub',
			'email'     => __( 'Email', 'smokytheme' ),
		);
	}

	/**
	 * Inner markup of a simple line icon.
	 *
	 * @param string $name Icon name.
	 * @return string SVG shapes, safe markup written in this file.
	 */
	private static function icon_shapes( $name ) {
		$icons = array(
			'facebook'  => '<path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/>',
			'x'         => '<path d="M4 4l16 16M20 4L4 20"/>',
			'instagram' => '<rect x="2" y="2" width="20" height="20" rx="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><path d="M17.5 6.5h.01"/>',
			'linkedin'  => '<path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-4 0v7h-4v-7a6 6 0 0 1 6-6z"/><rect x="2" y="9" width="4" height="12"/><circle cx="4" cy="4" r="2"/>',
			'youtube'   => '<path d="M22.54 6.42a2.78 2.78 0 0 0-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 0 0-1.94 2A29 29 0 0 0 1 11.75a29 29 0 0 0 .46 5.33A2.78 2.78 0 0 0 3.4 19c1.72.46 8.6.46 8.6.46s6.88 0 8.6-.46a2.78 2.78 0 0 0 1.94-2 29 29 0 0 0 .46-5.25 29 29 0 0 0-.46-5.33z"/><path d="M9.75 15.02l5.75-3.27-5.75-3.27z"/>',
			'pinterest' => '<circle cx="12" cy="12" r="10"/><path d="M10 21l2-9M9 12.5c0-2 1.5-3.5 3.5-3.5s3 1.2 3 3-1.3 3.5-3 3.5c-.8 0-1.5-.3-2-.9"/>',
			'tiktok'    => '<path d="M9 18V5l12-2v13"/><circle cx="6" cy="18" r="3"/><circle cx="18" cy="16" r="3"/>',
			'whatsapp'  => '<path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/>',
			'telegram'  => '<path d="M22 2L11 13M22 2l-7 20-4-9-9-4 20-7z"/>',
			'github'    => '<path d="M9 19c-5 1.5-5-2.5-7-3m14 6v-3.87a3.37 3.37 0 0 0-.94-2.61c3.14-.35 6.44-1.54 6.44-7A5.44 5.44 0 0 0 20 4.77 5.07 5.07 0 0 0 19.91 1S18.73.65 16 2.48a13.38 13.38 0 0 0-7 0C6.27.65 5.09 1 5.09 1A5.07 5.07 0 0 0 5 4.77a5.44 5.44 0 0 0-1.5 3.78c0 5.42 3.3 6.61 6.44 7A3.37 3.37 0 0 0 9 18.13V22"/>',
			'email'     => '<path d="M4 4h16a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2z"/><path d="M22 6l-10 7L2 6"/>',
			'search'    => '<circle cx="11" cy="11" r="7"/><path d="M21 21l-4.3-4.3"/>',
			'up'        => '<path d="M12 19V5M5 12l7-7 7 7"/>',
		);

		return isset( $icons[ $name ] ) ? $icons[ $name ] : '';
	}

	/**
	 * A complete SVG icon.
	 *
	 * @param string $name Icon name.
	 * @return string
	 */
	public static function icon( $name ) {
		return '<svg class="st-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . self::icon_shapes( $name ) . '</svg>';
	}

	/**
	 * Whether at least one social link is set.
	 *
	 * @return bool
	 */
	public static function has_social() {
		foreach ( array_keys( self::networks() ) as $key ) {
			if ( '' !== (string) SmokyTheme_Options::get( 'social_' . $key ) ) {
				return true;
			}
		}

		return false;
	}

	/**
	 * Prints the social links that are filled in.
	 *
	 * @param string $extra_class Extra CSS class.
	 */
	public static function social_links( $extra_class = '' ) {
		$items = '';

		foreach ( self::networks() as $key => $label ) {
			$value = trim( (string) SmokyTheme_Options::get( 'social_' . $key ) );

			if ( '' === $value ) {
				continue;
			}

			if ( 'email' === $key ) {
				$url = is_email( $value ) ? 'mailto:' . antispambot( $value ) : '';
			} else {
				$url = esc_url( $value );
			}

			if ( '' === $url ) {
				continue;
			}

			$items .= '<li><a href="' . $url . '" aria-label="' . esc_attr( $label ) . '"' . ( 'email' === $key ? '' : ' rel="noopener" target="_blank"' ) . '>' . self::icon( $key ) . '</a></li>';
		}

		if ( '' === $items ) {
			return;
		}

		echo '<ul class="st-social ' . esc_attr( $extra_class ) . '">' . $items . '</ul>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Built from escaped parts and fixed icon markup.
	}

	/**
	 * Whether any optional feature needs its CSS on this request.
	 *
	 * @return bool
	 */
	private function needs_css() {
		return SmokyTheme_Options::get( 'scroll_top' )
			|| SmokyTheme_Options::get( 'header_search' )
			|| '' !== (string) SmokyTheme_Options::get( 'header_button_text' )
			|| ( ( SmokyTheme_Options::get( 'header_social' ) || SmokyTheme_Options::get( 'footer_social' ) ) && self::has_social() )
			|| $this->title_bar_active()
			|| SmokyTheme_Options::get( 'author_box' )
			|| SmokyTheme_Options::get( 'post_navigation' )
			|| 'wide' !== SmokyTheme_Options::get( 'site_layout' )
			|| 'side' === SmokyTheme_Options::get( 'header_layout' )
			|| SmokyTheme_Options::get( 'share_buttons' );
	}

	/**
	 * Adds the stylesheet of the optional features when one is switched on.
	 *
	 * @param array $components CSS files keyed by component.
	 * @return array
	 */
	public function css_components( $components ) {
		if ( $this->needs_css() ) {
			$components['extras'] = get_template_directory() . '/assets/css/dist/extras.css';
		}

		return $components;
	}

	/**
	 * Body classes for the site layout and the title bar.
	 *
	 * @param string[] $classes Body classes.
	 * @return string[]
	 */
	public function body_class( $classes ) {
		$layout = SmokyTheme_Options::get( 'site_layout' );

		if ( in_array( $layout, array( 'boxed', 'full' ), true ) ) {
			$classes[] = 'st-site-' . $layout;
		}

		if ( $this->title_bar_active() ) {
			$classes[] = 'st-has-title-bar';
		}

		return $classes;
	}

	/**
	 * The back-to-top button and the few lines that show it.
	 */
	public function scroll_top() {
		if ( ! SmokyTheme_Options::get( 'scroll_top' ) ) {
			return;
		}

		$side = 'left' === SmokyTheme_Options::get( 'scroll_top_side' ) ? 'left' : 'right';

		echo '<a href="#page" id="st-scroll-top" class="st-scroll-top st-scroll-top--' . esc_attr( $side ) . '" aria-label="' . esc_attr__( 'Back to top', 'smokytheme' ) . '" hidden>' . self::icon( 'up' ) . '</a>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Fixed icon markup.
		?>
<script>
(function(){var b=document.getElementById('st-scroll-top');if(!b){return}function t(){b.hidden=window.pageYOffset<400}window.addEventListener('scroll',t,{passive:true});t()})();
</script>
		<?php
	}

	/**
	 * Whether the page title bar replaces the title inside the content on this request.
	 *
	 * @return bool
	 */
	public function title_bar_active() {
		return self::title_in_bar();
	}

	/**
	 * Whether this request shows its title in the title bar.
	 *
	 * @return bool
	 */
	public static function title_in_bar() {
		static $cache = array();

		$key = (string) get_queried_object_id() . '|' . (int) is_singular() . '|' . (int) is_archive() . '|' . (int) is_search() . '|' . (int) is_home();

		if ( isset( $cache[ $key ] ) ) {
			return $cache[ $key ];
		}

		$active = (bool) SmokyTheme_Options::get( 'title_bar' )
			&& ! is_404()
			&& ! is_front_page()
			&& ( is_singular() || is_archive() || is_search() || ( is_home() && ! is_front_page() ) )
			&& ! SmokyTheme_Layout::is_title_hidden()
			&& ! is_page_template( 'blank-canvas.php' );

		$cache[ $key ] = $active;

		return $active;
	}

	/**
	 * The title of the current request, as plain safe text.
	 *
	 * @return string
	 */
	private function bar_title() {
		if ( is_singular() ) {
			return get_the_title( get_queried_object_id() );
		}

		if ( is_search() ) {
			/* translators: %s: search query. */
			return sprintf( __( 'Search results for: %s', 'smokytheme' ), get_search_query() );
		}

		if ( is_archive() ) {
			return wp_strip_all_tags( get_the_archive_title() );
		}

		return single_post_title( '', false );
	}

	/**
	 * Prints the title bar after the header.
	 */
	public function title_bar() {
		if ( ! $this->title_bar_active() ) {
			return;
		}

		$align = SmokyTheme_Options::get( 'title_bar_align' );
		$align = in_array( $align, array( 'left', 'center', 'right' ), true ) ? $align : 'left';
		?>
		<div class="st-title-bar st-title-bar--<?php echo esc_attr( $align ); ?>">
			<div class="st-title-bar__inner st-container">
				<?php if ( SmokyTheme_Options::get( 'title_bar_breadcrumbs' ) ) : ?>
					<?php echo wp_kses_post( smokytheme_breadcrumbs() ); ?>
				<?php endif; ?>
				<h1 class="st-title-bar__title"><?php echo esc_html( $this->bar_title() ); ?></h1>
			</div>
		</div>
		<?php
	}

	/**
	 * Author box and previous/next links under a single post.
	 */
	public function after_entry() {
		if ( ! is_singular( 'post' ) || ! in_the_loop() ) {
			return;
		}

		if ( SmokyTheme_Options::get( 'author_box' ) ) {
			$author_id = (int) get_the_author_meta( 'ID' );
			$bio       = get_the_author_meta( 'description', $author_id );
			?>
			<aside class="st-author-box">
				<?php echo get_avatar( $author_id, 72, '', '', array( 'class' => 'st-author-box__avatar' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Core function output. ?>
				<div class="st-author-box__text">
					<p class="st-author-box__name"><a href="<?php echo esc_url( get_author_posts_url( $author_id ) ); ?>"><?php echo esc_html( get_the_author_meta( 'display_name', $author_id ) ); ?></a></p>
					<?php if ( $bio ) : ?>
						<p class="st-author-box__bio"><?php echo esc_html( $bio ); ?></p>
					<?php endif; ?>
				</div>
			</aside>
			<?php
		}

		if ( SmokyTheme_Options::get( 'share_buttons' ) ) {
			$this->share_buttons();
		}

		if ( SmokyTheme_Options::get( 'post_navigation' ) ) {
			the_post_navigation(
				array(
					'prev_text' => '<span class="nav-subtitle">' . esc_html__( 'Previous', 'smokytheme' ) . '</span> <span class="nav-title">%title</span>',
					'next_text' => '<span class="nav-subtitle">' . esc_html__( 'Next', 'smokytheme' ) . '</span> <span class="nav-title">%title</span>',
				)
			);
		}
	}

	/**
	 * Share links. They are plain links to each network's share page: no scripts, no tracking.
	 */
	private function share_buttons() {
		$url   = rawurlencode( get_permalink() );
		$title = rawurlencode( wp_strip_all_tags( get_the_title() ) );
		$links = array(
			'facebook' => array( 'Facebook', 'https://www.facebook.com/sharer/sharer.php?u=' . $url ),
			'x'        => array( 'X', 'https://twitter.com/intent/tweet?url=' . $url . '&text=' . $title ),
			'linkedin' => array( 'LinkedIn', 'https://www.linkedin.com/sharing/share-offsite/?url=' . $url ),
			'whatsapp' => array( 'WhatsApp', 'https://wa.me/?text=' . $title . '%20' . $url ),
			'telegram' => array( 'Telegram', 'https://t.me/share/url?url=' . $url . '&text=' . $title ),
			'email'    => array( __( 'Email', 'smokytheme' ), 'mailto:?subject=' . $title . '&body=' . $url ),
		);
		?>
		<div class="st-share">
			<span class="st-share__label"><?php esc_html_e( 'Share:', 'smokytheme' ); ?></span>
			<?php foreach ( $links as $key => $link ) : ?>
				<a href="<?php echo esc_url( $link[1], array( 'https', 'mailto' ) ); ?>" aria-label="<?php echo esc_attr( $link[0] ); ?>"<?php echo 'email' === $key ? '' : ' target="_blank" rel="noopener"'; ?>><?php echo self::icon( $key ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Fixed icon markup. ?></a>
			<?php endforeach; ?>
		</div>
		<?php
	}
}
