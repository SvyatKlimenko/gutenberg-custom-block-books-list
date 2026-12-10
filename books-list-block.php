<?php
/**
 * Plugin Name:       Books List Block
 * Description:       A dynamic Gutenberg block that lists the latest books from a custom post type, with a REST endpoint and an author meta field.
 * Version:           1.0.0
 * Requires at least: 6.7
 * Requires PHP:      7.4
 * Author:            Sviatoslav Klymenko
 * Author URI:        https://sviatdev.com
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       books-list-block
 *
 * @package BooksListBlock
 */

defined( 'ABSPATH' ) || exit;

define( 'BOOKS_LIST_BLOCK_DIR', plugin_dir_path( __FILE__ ) );

require_once BOOKS_LIST_BLOCK_DIR . 'src/inc/custom-post-types.php';
require_once BOOKS_LIST_BLOCK_DIR . 'src/inc/custom-fields.php';
require_once BOOKS_LIST_BLOCK_DIR . 'src/inc/class-books-query.php';
require_once BOOKS_LIST_BLOCK_DIR . 'src/inc/class-api.php';

add_action(
	'plugins_loaded',
	function () {
		new BooksListBlock\API();
	}
);

/**
 * Register the block from the compiled metadata in build/.
 */
add_action(
	'init',
	function () {
		register_block_type( BOOKS_LIST_BLOCK_DIR . 'build/blocks/books-list' );
	}
);

/**
 * Add three sample books the first time the plugin is activated.
 */
register_activation_hook(
	__FILE__,
	function () {
		if ( get_option( 'books_list_block_seeded' ) ) {
			return;
		}

		$books = array(
			array(
				'title'  => 'The Pragmatic Programmer',
				'author' => 'Andrew Hunt, David Thomas',
			),
			array(
				'title'  => 'Refactoring',
				'author' => 'Martin Fowler',
			),
			array(
				'title'  => 'Clean Architecture',
				'author' => 'Robert C. Martin',
			),
		);

		foreach ( $books as $book ) {
			$post_id = wp_insert_post(
				array(
					'post_type'   => 'books',
					'post_title'  => $book['title'],
					'post_status' => 'publish',
				)
			);

			if ( $post_id && ! is_wp_error( $post_id ) ) {
				update_post_meta( $post_id, 'book_author', $book['author'] );
			}
		}

		update_option( 'books_list_block_seeded', true );
	}
);
