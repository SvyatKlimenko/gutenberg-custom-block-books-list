<?php
/**
 * A book's own page: author and year above the text, and a block template for block themes.
 *
 * @package BooksListBlock
 */

defined( 'ABSPATH' ) || exit;

/**
 * Adds "by Author · Year" above the content of a single book, in any theme.
 *
 * @param string $content Post content.
 * @return string
 */
function books_list_block_single_meta( $content ) {
	if ( ! is_singular( 'books' ) || ! in_the_loop() || ! is_main_query() ) {
		return $content;
	}

	$post_id = get_the_ID();
	$author  = get_post_meta( $post_id, 'book_author', true );
	$year    = (int) get_post_meta( $post_id, 'book_year', true );
	if ( ! $author && ! $year ) {
		return $content;
	}

	$parts = array();
	if ( $author ) {
		/* translators: %s: book author */
		$parts[] = sprintf( __( 'by %s', 'books-list-block' ), $author );
	}
	if ( $year ) {
		/* translators: %d: year the book was first published */
		$parts[] = sprintf( __( 'first published %d', 'books-list-block' ), $year );
	}

	return '<p class="book-meta">' . esc_html( implode( ' · ', $parts ) ) . '</p>' . $content;
}
add_filter( 'the_content', 'books_list_block_single_meta', 5 );

/**
 * Block themes: a single-book template with the cover beside the text and more books below.
 * Classic themes keep their own single template; the filter above still adds the details.
 */
function books_list_block_register_template() {
	if ( ! function_exists( 'register_block_template' ) ) {
		return;
	}

	ob_start();
	include BOOKS_LIST_BLOCK_DIR . 'templates/single-books.html';
	$content = (string) ob_get_clean();

	register_block_template(
		'books-list-block//single-books',
		array(
			'title'       => __( 'Single book', 'books-list-block' ),
			'description' => __( 'A book with its cover, author and description, followed by more books.', 'books-list-block' ),
			'post_types'  => array( 'books' ),
			'content'     => $content,
		)
	);
}
add_action( 'init', 'books_list_block_register_template' );

/**
 * Front-end styles for the book page.
 */
function books_list_block_single_styles() {
	if ( ! is_singular( 'books' ) ) {
		return;
	}
	wp_register_style( 'books-list-block-single', false, array(), '1.2.1' );
	wp_enqueue_style( 'books-list-block-single' );
	wp_add_inline_style(
		'books-list-block-single',
		'.book-meta{margin:0 0 1.5rem;font-style:italic;color:#6b6457}' .
		'.book-page__cover img{border-radius:4px 8px 8px 4px;box-shadow:0 18px 30px -18px rgba(29,27,22,.7)}' .
		// Stacked columns (tablets and phones): keep the cover book-sized instead of full width.
		'@media (max-width:781px){.book-page__cover{max-width:300px}}'
	);
}
add_action( 'wp_enqueue_scripts', 'books_list_block_single_styles' );
