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
