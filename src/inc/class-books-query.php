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
	 * @return array<int, array{id:int, title:string, author:string, date:string, link:string, cover:string}>
	 */
	public static function latest( $count = 5 ) {
		$count = max( 1, min( self::MAX_ITEMS, (int) $count ) );

		$posts = get_posts(
			array(
				'post_type'      => 'books',
				'post_status'    => 'publish',
				'posts_per_page' => $count,
				'orderby'        => 'date',
				'order'          => 'DESC',
				'no_found_rows'  => true,
			)
		);

		return array_map(
			function ( $post ) {
				$author = get_post_meta( $post->ID, 'book_author', true );

				return array(
					'id'     => $post->ID,
					'title'  => get_the_title( $post ),
					'author' => $author ? $author : __( 'Unknown author', 'books-list-block' ),
					'date'   => get_the_date( '', $post ),
					'link'   => get_permalink( $post ),
					'cover'  => (string) get_the_post_thumbnail_url( $post, 'medium' ),
				);
			},
			$posts
		);
	}
}
