<?php
/**
 * Plugin Name:       Books List Block
 * Description:       A dynamic Gutenberg block that lists the latest books from a custom post type, with a REST endpoint and an author meta field.
 * Version:           1.3.0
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
require_once BOOKS_LIST_BLOCK_DIR . 'src/inc/single-book.php';
require_once BOOKS_LIST_BLOCK_DIR . 'src/inc/admin.php';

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
		register_block_type( BOOKS_LIST_BLOCK_DIR . 'build/blocks/book-spotlight' );
	}
);

/**
 * Register the post type right away on activation and flush the rewrite rules,
 * so /books/<slug>/ links work without visiting the Permalinks screen.
 * Demo books are not created here: scripts/setup.sh adds them for the Docker demo.
 */
register_activation_hook(
	__FILE__,
	function () {
		books_list_block_register_post_type();
		books_list_block_register_genre();
		flush_rewrite_rules();
	}
);

register_deactivation_hook( __FILE__, 'flush_rewrite_rules' );
