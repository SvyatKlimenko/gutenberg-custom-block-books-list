<?php
/**
 * "Author" field for books: registered meta plus a classic meta box.
 *
 * @package BooksListBlock
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'init',
	function () {
		register_post_meta(
			'books',
			'book_author',
			array(
				'type'              => 'string',
				'single'            => true,
				'show_in_rest'      => true,
				'sanitize_callback' => 'sanitize_text_field',
				'auth_callback'     => function ( $allowed, $meta_key, $post_id ) {
					return current_user_can( 'edit_post', $post_id );
				},
			)
		);
	}
);

add_action( 'add_meta_boxes_books', 'books_list_block_add_meta_box' );

/**
 * Add the "Book details" meta box.
 */
function books_list_block_add_meta_box() {
	add_meta_box(
		'book_details',
		__( 'Book details', 'books-list-block' ),
		'books_list_block_render_meta_box',
		'books',
		'normal',
		'default'
	);
}

/**
 * Render the meta box.
 *
 * @param WP_Post $post Current book.
 */
function books_list_block_render_meta_box( $post ) {
	$author = get_post_meta( $post->ID, 'book_author', true );
	wp_nonce_field( 'books_list_block_save', 'books_list_block_nonce' );
	?>
	<label for="book_author"><?php esc_html_e( 'Author', 'books-list-block' ); ?></label>
	<input type="text" id="book_author" name="book_author" value="<?php echo esc_attr( $author ); ?>" class="widefat">
	<?php
}

add_action( 'save_post_books', 'books_list_block_save_meta' );

/**
 * Save the author field: nonce, autosave and capability checks, then sanitize.
 *
 * @param int $post_id Book ID.
 */
function books_list_block_save_meta( $post_id ) {
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	$nonce = isset( $_POST['books_list_block_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['books_list_block_nonce'] ) ) : '';
	if ( ! wp_verify_nonce( $nonce, 'books_list_block_save' ) ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	if ( isset( $_POST['book_author'] ) ) {
		update_post_meta( $post_id, 'book_author', sanitize_text_field( wp_unslash( $_POST['book_author'] ) ) );
	}
}
