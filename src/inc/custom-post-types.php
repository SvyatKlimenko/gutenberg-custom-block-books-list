<?php
/**
 * "books" post type.
 *
 * @package BooksListBlock
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register the "books" post type.
 */
function books_list_block_register_post_type() {
		register_post_type(
			'books',
			array(
				'labels'       => array(
					'name'           => _x( 'Books', 'Post type general name', 'books-list-block' ),
					'singular_name'  => _x( 'Book', 'Post type singular name', 'books-list-block' ),
					'menu_name'      => _x( 'Books', 'Admin Menu text', 'books-list-block' ),
					'name_admin_bar' => _x( 'Book', 'Add New on Toolbar', 'books-list-block' ),
					'add_new'        => __( 'Add New', 'books-list-block' ),
					'add_new_item'   => __( 'Add New Book', 'books-list-block' ),
					'new_item'       => __( 'New Book', 'books-list-block' ),
					'edit_item'      => __( 'Edit Book', 'books-list-block' ),
					'view_item'      => __( 'View Book', 'books-list-block' ),
					'all_items'      => __( 'All Books', 'books-list-block' ),
					'search_items'   => __( 'Search Books', 'books-list-block' ),
				),
				'public'       => true,
				'show_in_rest' => true,
				'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail', 'custom-fields' ),
				'menu_icon'    => 'dashicons-book',
			)
		);
}
add_action( 'init', 'books_list_block_register_post_type' );

/**
 * Register the "Genre" taxonomy for books.
 */
function books_list_block_register_genre() {
	register_taxonomy(
		'book_genre',
		'books',
		array(
			'labels'            => array(
				'name'          => _x( 'Genres', 'taxonomy general name', 'books-list-block' ),
				'singular_name' => _x( 'Genre', 'taxonomy singular name', 'books-list-block' ),
				'search_items'  => __( 'Search Genres', 'books-list-block' ),
				'all_items'     => __( 'All Genres', 'books-list-block' ),
				'edit_item'     => __( 'Edit Genre', 'books-list-block' ),
				'add_new_item'  => __( 'Add New Genre', 'books-list-block' ),
				'menu_name'     => __( 'Genres', 'books-list-block' ),
			),
			'public'            => true,
			'hierarchical'      => true,
			'show_in_rest'      => true,
			'show_admin_column' => true,
			'rewrite'           => array( 'slug' => 'genre' ),
		)
	);
}
add_action( 'init', 'books_list_block_register_genre' );
