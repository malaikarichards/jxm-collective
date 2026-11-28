<?php
/**
 * Journal archive helpers.
 *
 * @package JXM
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Posts page URL, or the front page when latest posts are the homepage.
 *
 * @return string
 */
function jxm_journal_url() {
	$page_id = (int) get_option( 'page_for_posts' );

	if ( $page_id ) {
		$permalink = get_permalink( $page_id );
		if ( $permalink ) {
			return $permalink;
		}
	}

	return home_url( '/' );
}

/**
 * Article categories for the journal filter, in name order.
 *
 * @return WP_Term[]
 */
function jxm_journal_categories() {
	return get_categories(
		array(
			'hide_empty' => false,
			'orderby'    => 'name',
			'order'      => 'ASC',
			'exclude'    => array( (int) get_option( 'default_category' ) ),
		)
	);
}

/**
 * Primary category name for a post.
 *
 * @param int|null $post_id Post ID.
 * @return string
 */
function jxm_journal_category_name( $post_id = null ) {
	$categories = get_the_category( $post_id );

	if ( empty( $categories ) || 'uncategorized' === $categories[0]->slug ) {
		return '';
	}

	return $categories[0]->name;
}

/**
 * Estimated reading time from post content.
 *
 * @param int|null $post_id Post ID.
 * @return string
 */
function jxm_reading_time( $post_id = null ) {
	$post_id = $post_id ? (int) $post_id : (int) get_the_ID();
	$content = get_post_field( 'post_content', $post_id );
	$words   = str_word_count( wp_strip_all_tags( (string) $content ) );
	$minutes = max( 1, (int) ceil( $words / 200 ) );

	return sprintf(
		/* translators: %d: estimated minutes to read the article. */
		__( '%d min read', 'jxm' ),
		$minutes
	);
}

/**
 * Decorative journal icon downloaded from the design file.
 *
 * @param string $file   File name in assets/images.
 * @param string $width  Root SVG width.
 * @param string $height Root SVG height.
 * @param string $alt    Accessible name. Empty when the icon is decorative.
 */
function jxm_journal_icon( $file, $width, $height, $alt = '' ) {
	printf(
		'<img src="%1$s" alt="%2$s" width="%3$s" height="%4$s" decoding="async">',
		esc_url( jxm_asset( 'images/' . ltrim( $file, '/' ) ) ),
		esc_attr( $alt ),
		esc_attr( $width ),
		esc_attr( $height )
	);
}

/**
 * Remove the design categories the theme inserted when they have no posts.
 */
function jxm_journal_remove_seeded_categories() {
	if ( get_option( 'jxm_journal_seeded_categories_removed' ) ) {
		return;
	}

	$slugs = array(
		'market-trends',
		'buying-guides',
		'design-staging',
		'neighborhood-spotlights',
		'podcast-recaps',
	);

	foreach ( $slugs as $slug ) {
		$term = get_term_by( 'slug', $slug, 'category' );

		if ( $term instanceof WP_Term && 0 === (int) $term->count ) {
			wp_delete_term( (int) $term->term_id, 'category' );
		}
	}

	update_option( 'jxm_journal_seeded_categories_removed', 1 );
}
add_action( 'init', 'jxm_journal_remove_seeded_categories' );

/**
 * Create the journal posts page once, when Reading has no posts page.
 */
function jxm_journal_install() {
	if ( get_option( 'jxm_journal_installed' ) ) {
		return;
	}

	$posts_page_id = (int) get_option( 'page_for_posts' );

	if ( ! $posts_page_id ) {
		$existing = get_page_by_path( 'blog' );

		if ( $existing instanceof WP_Post ) {
			$posts_page_id = (int) $existing->ID;
		} else {
			$inserted = wp_insert_post(
				array(
					'post_title'  => 'Blog',
					'post_name'   => 'blog',
					'post_status' => 'publish',
					'post_type'   => 'page',
				),
				true
			);

			if ( ! is_wp_error( $inserted ) ) {
				$posts_page_id = (int) $inserted;
			}
		}

		if ( $posts_page_id ) {
			update_option( 'page_for_posts', $posts_page_id );
		}
	}

	update_option( 'jxm_journal_installed', 1 );
	flush_rewrite_rules( false );
}
add_action( 'init', 'jxm_journal_install' );

/**
 * Show one featured story plus six cards on the journal.
 *
 * @param WP_Query $query Main query.
 */
function jxm_journal_posts_per_page( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}

	if ( $query->is_home() || $query->is_category() || $query->is_tag() || $query->is_author() || $query->is_date() ) {
		$query->set( 'posts_per_page', 7 );
	}
}
add_action( 'pre_get_posts', 'jxm_journal_posts_per_page' );
