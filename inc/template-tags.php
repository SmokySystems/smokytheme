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
