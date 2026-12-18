<?php
/**
 * Template tags used by the theme templates.
 *
 * @package SmokyTheme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'smokytheme_entry_meta' ) ) {
	/**
	 * Prints the date, author and categories of the current post.
	 */
	function smokytheme_entry_meta() {
		if ( 'post' !== get_post_type() ) {
			return;
		}

		$items = array();

		if ( SmokyTheme_Options::get( 'show_date' ) ) {
			$items[] = sprintf(
				'<span class="posted-on"><time class="entry-date published" datetime="%1$s">%2$s</time></span>',
				esc_attr( get_the_date( DATE_W3C ) ),
				esc_html( get_the_date() )
			);
		}

		if ( SmokyTheme_Options::get( 'show_author' ) ) {
			$items[] = sprintf(
				'<span class="byline">%1$s <a class="url fn n" href="%2$s">%3$s</a></span>',
				esc_html_x( 'By', 'post author', 'smokytheme' ),
				esc_url( get_author_posts_url( (int) get_the_author_meta( 'ID' ) ) ),
				esc_html( get_the_author() )
			);
		}

		if ( SmokyTheme_Options::get( 'show_categories' ) && has_category() ) {
			$items[] = '<span class="cat-links">' . get_the_category_list( ', ' ) . '</span>';
		}

		/**
		 * Filters the meta items (each one is a safe HTML string) printed under a post title.
		 *
		 * @param string[] $items Meta items.
		 */
		$items = apply_filters( 'smokytheme_entry_meta_items', $items );

		if ( empty( $items ) ) {
			return;
		}

		echo '<div class="entry-meta">' . wp_kses_post( implode( '', $items ) ) . '</div>';
	}
}

if ( ! function_exists( 'smokytheme_title_tag' ) ) {
	/**
	 * HTML tag for the main entry title.
	 *
	 * A page has one h1. When the page hides its title and its content brings its own h1, the hidden
	 * title is not a heading; when there is no other h1 it stays one, so screen readers still get it.
	 *
	 * @return string h1 or p.
	 */
	function smokytheme_title_tag() {
		$tag = ( SmokyTheme_Layout::is_title_hidden() && SmokyTheme_Layout::content_has_h1() ) ? 'p' : 'h1';

		/**
		 * Filters the tag of the main entry title.
		 *
		 * @param string $tag h1 or p.
		 */
		$tag = apply_filters( 'smokytheme_title_tag', $tag );

		return 'p' === $tag ? 'p' : 'h1';
	}
}

if ( ! function_exists( 'smokytheme_title_class' ) ) {
	/**
	 * CSS class for the main entry title: visually hidden when the page asks for it.
	 *
	 * @return string
	 */
	function smokytheme_title_class() {
		return SmokyTheme_Layout::is_title_hidden() ? 'entry-title screen-reader-text' : 'entry-title';
	}
}

if ( ! function_exists( 'smokytheme_footer_copyright' ) ) {
	/**
	 * Copyright text with its placeholders replaced.
	 *
	 * @return string Safe HTML.
	 */
	function smokytheme_footer_copyright() {
		$text = (string) SmokyTheme_Options::get( 'footer_copyright' );
		$text = str_replace(
			array( '{year}', '{site_title}' ),
			array( gmdate( 'Y' ), esc_html( get_bloginfo( 'name' ) ) ),
			$text
		);

		return wp_kses_post( $text );
	}
}

if ( ! function_exists( 'smokytheme_footer_columns' ) ) {
	/**
	 * Footer widget areas that are both inside the column count and in use.
	 *
	 * @return string[] Sidebar IDs.
	 */
	function smokytheme_footer_columns() {
		$count  = min( 5, max( 0, (int) SmokyTheme_Options::get( 'footer_columns' ) ) );
		$active = array();

		for ( $i = 1; $i <= $count; $i++ ) {
			if ( is_active_sidebar( 'footer-' . $i ) ) {
				$active[] = 'footer-' . $i;
			}
		}

		return $active;
	}
}

if ( ! function_exists( 'smokytheme_title_in_bar' ) ) {
	/**
	 * Whether the main title of this request is printed in the page title bar instead of in the content.
	 *
	 * @return bool
	 */
	function smokytheme_title_in_bar() {
		return SmokyTheme_Features::title_in_bar();
	}
}

if ( ! function_exists( 'smokytheme_breadcrumbs' ) ) {
	/**
	 * A simple breadcrumb trail for the current request.
	 *
	 * @return string Safe HTML. Empty when there is nothing to show.
	 */
	function smokytheme_breadcrumbs() {
		if ( is_front_page() ) {
			return '';
		}

		$trail = array( array( __( 'Home', 'smokytheme' ), home_url( '/' ) ) );

		if ( is_singular() ) {
			$post = get_queried_object();

			if ( $post instanceof WP_Post ) {
				if ( 'post' === $post->post_type ) {
					$blog = (int) get_option( 'page_for_posts' );

					if ( $blog ) {
						$trail[] = array( get_the_title( $blog ), get_permalink( $blog ) );
					}

					$cats = get_the_category( $post->ID );

					if ( ! empty( $cats ) ) {
						$trail[] = array( $cats[0]->name, get_category_link( $cats[0]->term_id ) );
					}
				} else {
					foreach ( array_reverse( get_post_ancestors( $post ) ) as $ancestor ) {
						$trail[] = array( get_the_title( $ancestor ), get_permalink( $ancestor ) );
					}
				}

				$trail[] = array( get_the_title( $post ), '' );
			}
		} elseif ( is_search() ) {
			/* translators: %s: search query. */
			$trail[] = array( sprintf( __( 'Search results for: %s', 'smokytheme' ), get_search_query() ), '' );
		} elseif ( is_archive() ) {
			$trail[] = array( wp_strip_all_tags( get_the_archive_title() ), '' );
		} elseif ( is_home() ) {
			$trail[] = array( single_post_title( '', false ), '' );
		}

		if ( count( $trail ) < 2 ) {
			return '';
		}

		$items = '';
		$last  = count( $trail ) - 1;

		foreach ( $trail as $i => $crumb ) {
			if ( $i === $last || '' === $crumb[1] ) {
				$items .= '<li aria-current="page">' . esc_html( $crumb[0] ) . '</li>';
			} else {
				$items .= '<li><a href="' . esc_url( $crumb[1] ) . '">' . esc_html( $crumb[0] ) . '</a></li>';
			}
		}

		$html = '<nav class="st-breadcrumbs" aria-label="' . esc_attr__( 'Breadcrumb', 'smokytheme' ) . '"><ol>' . $items . '</ol></nav>';

		/**
		 * Filters the breadcrumb markup of the page title bar.
		 *
		 * @param string $html Safe HTML.
		 */
		return apply_filters( 'smokytheme_breadcrumbs_html', $html );
	}
}
