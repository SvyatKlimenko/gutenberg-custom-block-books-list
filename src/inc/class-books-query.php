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
	 * @param int $count Number of books, 1 to MAX_ITEMS.
	 * @param int $exclude Book ID to leave out (the book being viewed), or 0.
	 * @return array<int, array{id:int, title:string, author:string, year:int, excerpt:string, date:string, link:string, cover:string, cover_id:int}>
	 */
	public static function latest( $count = 5, $exclude = 0 ) {
		$count = max( 1, min( self::MAX_ITEMS, (int) $count ) );

		$query = new \WP_Query(
			array(
				'post_type'           => 'books',
				'post_status'         => 'publish',
				'posts_per_page'      => $count,
				'orderby'             => 'date',
				'order'               => 'DESC',
				'no_found_rows'       => true,
				'ignore_sticky_posts' => true,
				'has_password'        => false,
				'post__not_in'        => $exclude ? array( (int) $exclude ) : array(),
			)
		);

		$posts = $query->posts;
		// Load all cover attachments in one query instead of one per book.
		update_post_thumbnail_cache( $query );

		return array_map(
			function ( $post ) {
				$author = get_post_meta( $post->ID, 'book_author', true );
				$year   = (int) get_post_meta( $post->ID, 'book_year', true );
				// Only a written excerpt: an excerpt generated from the content would repeat the page.
				$excerpt = has_excerpt( $post ) ? wp_trim_words( wp_strip_all_tags( $post->post_excerpt ), 32 ) : '';
				// Plain text: get_the_title() returns HTML entities (&#8217;), which would be escaped twice.
				$title = html_entity_decode( wp_strip_all_tags( get_the_title( $post ) ), ENT_QUOTES, 'UTF-8' );

				return array(
					'id'       => $post->ID,
					'title'    => '' !== trim( $title ) ? $title : __( '(Untitled)', 'books-list-block' ),
					'author'   => $author ? $author : __( 'Unknown author', 'books-list-block' ),
					'year'     => $year,
					'excerpt'  => html_entity_decode( $excerpt, ENT_QUOTES, 'UTF-8' ),
					'date'     => get_the_date( '', $post ),
					'link'     => get_permalink( $post ),
					'cover'    => (string) get_the_post_thumbnail_url( $post, 'medium' ),
					'cover_id' => (int) get_post_thumbnail_id( $post ),
				);
			},
			$posts
		);
	}
}
