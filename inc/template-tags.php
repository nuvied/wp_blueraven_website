<?php
/**
 * Custom template tags for Blue Raven.
 *
 * @package BlueRaven
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'blueraven_posted_on' ) ) {
	/**
	 * Prints HTML with meta information for the current post-date/time.
	 */
	function blueraven_posted_on() {
		$time_string = '<time class="entry-date published updated" datetime="%1$s">%2$s</time>';

		if ( get_the_time( 'U' ) !== get_the_modified_time( 'U' ) ) {
			$time_string = '<time class="entry-date published" datetime="%1$s">%2$s</time><time class="updated screen-reader-text" datetime="%3$s">%4$s</time>';
		}

		$time_string = sprintf(
			$time_string,
			esc_attr( get_the_date( DATE_W3C ) ),
			esc_html( get_the_date() ),
			esc_attr( get_the_modified_date( DATE_W3C ) ),
			esc_html( get_the_modified_date() )
		);

		echo '<span class="posted-on"><a href="' . esc_url( get_permalink() ) . '" rel="bookmark">' . $time_string . '</a></span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
}

if ( ! function_exists( 'blueraven_posted_by' ) ) {
	/**
	 * Prints HTML with meta information for the current author.
	 */
	function blueraven_posted_by() {
		$author_link = sprintf(
			'<a class="url fn n" href="%1$s">%2$s</a>',
			esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ),
			esc_html( get_the_author() )
		);

		/* translators: %s: post author link. */
		echo '<span class="byline">' . sprintf( esc_html__( 'by %s', 'blueraven' ), $author_link ) . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
}

if ( ! function_exists( 'blueraven_entry_footer' ) ) {
	/**
	 * Prints HTML with meta information for categories and tags.
	 */
	function blueraven_entry_footer() {
		if ( 'post' !== get_post_type() ) {
			return;
		}

		$categories_list = get_the_category_list( ', ' );
		if ( $categories_list ) {
			echo '<span class="cat-links">' . wp_kses_post( $categories_list ) . '</span>';
		}

		$tags_list = get_the_tag_list( '', ', ' );
		if ( $tags_list ) {
			/* translators: %s: list of tags. */
			echo '<span class="tags-links">' . sprintf( esc_html__( 'Tagged: %s', 'blueraven' ), wp_kses_post( $tags_list ) ) . '</span>';
		}
	}
}
