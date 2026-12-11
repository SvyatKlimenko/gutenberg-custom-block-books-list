<?php
/**
 * Paper Shelf demo theme.
 *
 * @package PaperShelf
 */

defined( 'ABSPATH' ) || exit;

/**
 * Small front-end extras that theme.json cannot express.
 */
function paper_shelf_styles() {
	wp_enqueue_style( 'paper-shelf', get_stylesheet_directory_uri() . '/assets/theme.css', array(), wp_get_theme()->get( 'Version' ) );
}
add_action( 'wp_enqueue_scripts', 'paper_shelf_styles' );

/**
 * Buttons marked "ps-home-link" point at the site's home, so they keep working
 * when the demo lives in a sub-folder (for example /books/).
 */
function paper_shelf_home_link( $block_content, $block ) {
	if ( false === strpos( $block['attrs']['className'] ?? '', 'ps-home-link' ) ) {
		return $block_content;
	}
	return str_replace( 'href="/"', 'href="' . esc_url( home_url( '/' ) ) . '"', $block_content );
}
add_filter( 'render_block_core/button', 'paper_shelf_home_link', 10, 2 );
