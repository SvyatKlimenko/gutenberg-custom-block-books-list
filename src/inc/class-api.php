<?php
/**
 * REST endpoint: GET /wp-json/books-list-block/v1/books?per_page=5
 *
 * @package BooksListBlock
 */

namespace BooksListBlock;

defined( 'ABSPATH' ) || exit;

/**
 * Public, read-only list of the latest books.
 */
class API {

	/**
	 * Hook the route registration.
	 */
	public function __construct() {
		add_action( 'rest_api_init', array( $this, 'register_routes' ) );
	}

	/**
	 * Register the books route.
	 */
	public function register_routes() {
		register_rest_route(
			'books-list-block/v1',
			'/books',
			array(
				'methods'             => \WP_REST_Server::READABLE,
				'callback'            => array( $this, 'get_books' ),
				// Books are public posts, so anyone may read this list.
				'permission_callback' => '__return_true',
				'args'                => array(
					'per_page' => array(
						'type'    => 'integer',
						'default' => 5,
						'minimum' => 1,
						'maximum' => Books_Query::MAX_ITEMS,
					),
					'genre'    => array(
						'type'              => 'string',
						'default'           => '',
						'sanitize_callback' => 'sanitize_title',
					),
				),
			)
		);
	}

	/**
	 * Return the latest books.
	 *
	 * @param \WP_REST_Request $request Request.
	 * @return \WP_REST_Response
	 */
	public function get_books( \WP_REST_Request $request ) {
		return rest_ensure_response( Books_Query::latest( $request->get_param( 'per_page' ), 0, (string) $request->get_param( 'genre' ) ) );
	}
}
