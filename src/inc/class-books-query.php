<?php
/**
 * Shared query for the block and the REST endpoint.
 *
 * @package BooksListBlock
 */

namespace BooksListBlock;

defined( 'ABSPATH' ) || exit;

/**
 * Reads the latest published books.
 */
class Books_Query {

	const MAX_ITEMS = 20;

	/**
	 * Latest books as plain arrays.
	 *
	 * @param int    $count   Number of books, 1 to MAX_ITEMS.
	 * @param int    $exclude Book ID to leave out (the book being viewed), or 0.
	 * @param string $genre   Genre slug to filter by, or '' for all genres.
	 * @return array<int, array<string, mixed>> See format().
	 */
	public static function latest( $count = 5, $exclude = 0, $genre = '' ) {
		$count = max( 1, min( self::MAX_ITEMS, (int) $count ) );
		$args  = array(
			'post_type'           => 'books',
			'post_status'         => 'publish',
			'posts_per_page'      => $count,
			'orderby'             => 'date',
			'order'               => 'DESC',
			'no_found_rows'       => true,
			'ignore_sticky_posts' => true,
			'has_password'        => false,
			'post__not_in'        => $exclude ? array( (int) $exclude ) : array(),
		);
		if ( '' !== $genre ) {
			// phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query -- one small taxonomy filter.
			$args['tax_query'] = array(
				array(
					'taxonomy' => 'book_genre',
					'field'    => 'slug',
					'terms'    => sanitize_title( $genre ),
				),
			);
		}

		$query = new \WP_Query( $args );
		// Load all cover attachments and genres in one query each instead of one per book.
		update_post_thumbnail_cache( $query );
		update_object_term_cache( wp_list_pluck( $query->posts, 'ID' ), 'books' );

		return array_map( array( __CLASS__, 'format' ), $query->posts );
	}

	/**
	 * One book as a plain array for templates and the REST API.
	 *
	 * @param \WP_Post $post Book post.
	 * @return array{id:int, title:string, author:string, year:int, excerpt:string, genres:array<int, array{name:string, slug:string, link:string}>, date:string, link:string, cover:string, cover_id:int}
	 */
	public static function format( $post ) {
		$author = get_post_meta( $post->ID, 'book_author', true );
		$year   = (int) get_post_meta( $post->ID, 'book_year', true );
		// Only a written excerpt: an excerpt generated from the content would repeat the page.
		$excerpt = has_excerpt( $post ) ? wp_trim_words( wp_strip_all_tags( $post->post_excerpt ), 32 ) : '';
		// Plain text: get_the_title() returns HTML entities (&#8217;), which would be escaped twice.
		$title = html_entity_decode( wp_strip_all_tags( get_the_title( $post ) ), ENT_QUOTES, 'UTF-8' );
		$terms = get_the_terms( $post, 'book_genre' );

		$genres = array();
		if ( is_array( $terms ) ) {
			foreach ( $terms as $term ) {
				$link     = get_term_link( $term );
				$genres[] = array(
					'name' => html_entity_decode( $term->name, ENT_QUOTES, 'UTF-8' ),
					'slug' => $term->slug,
					'link' => is_wp_error( $link ) ? '' : $link,
				);
			}
		}

		return array(
			'id'       => $post->ID,
			'title'    => '' !== trim( $title ) ? $title : __( '(Untitled)', 'books-list-block' ),
			'author'   => $author ? $author : __( 'Unknown author', 'books-list-block' ),
			'year'     => $year,
			'excerpt'  => html_entity_decode( $excerpt, ENT_QUOTES, 'UTF-8' ),
			'genres'   => $genres,
			'date'     => get_the_date( '', $post ),
			'link'     => get_permalink( $post ),
			'cover'    => (string) get_the_post_thumbnail_url( $post, 'medium' ),
			'cover_id' => (int) get_post_thumbnail_id( $post ),
		);
	}
}
