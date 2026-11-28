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
 * Article categories for the journal filter, in the design order when slugs match.
 *
 * @return WP_Term[]
 */
function jxm_journal_categories() {
	$terms = get_categories(
		array(
			'hide_empty' => false,
		)
	);

	$preferred = array(
		'market-trends'            => 0,
		'buying-guides'            => 1,
		'design-staging'           => 2,
		'neighborhood-spotlights'  => 3,
		'podcast-recaps'           => 4,
	);

	$terms = array_values(
		array_filter(
			$terms,
			static function ( $term ) {
				return 'uncategorized' !== $term->slug;
			}
		)
	);

	usort(
		$terms,
		static function ( $a, $b ) use ( $preferred ) {
			$a_index = $preferred[ $a->slug ] ?? 100;
			$b_index = $preferred[ $b->slug ] ?? 100;

			if ( $a_index === $b_index ) {
				return strcasecmp( $a->name, $b->name );
			}

			return $a_index <=> $b_index;
		}
	);

	return $terms;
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
 * Create the journal posts page and the categories from the design, once.
 */
function jxm_journal_install() {
	if ( get_option( 'jxm_journal_installed' ) ) {
		return;
	}

	$category_names = array(
		'Market Trends',
		'Buying Guides',
		'Design & Staging',
		'Neighborhood Spotlights',
		'Podcast Recaps',
	);

	foreach ( $category_names as $name ) {
		if ( ! term_exists( $name, 'category' ) ) {
			wp_insert_term( $name, 'category' );
		}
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
