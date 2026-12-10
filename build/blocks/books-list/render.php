<?php
/**
 * Server-side render of the Books List block.
 *
 * @var array $attributes Block attributes.
 *
 * @package BooksListBlock
 */

defined( 'ABSPATH' ) || exit;

$books_list_block_heading   = isset( $attributes['heading'] ) ? $attributes['heading'] : '';
$books_list_block_count     = isset( $attributes['count'] ) ? (int) $attributes['count'] : 5;
$books_list_block_show_date = ! isset( $attributes['showDate'] ) || $attributes['showDate'];
$books_list_block_items     = BooksListBlock\Books_Query::latest( $books_list_block_count );
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'books-list' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped by core. ?>>
	<?php if ( $books_list_block_heading ) : ?>
		<h2 class="books-list__title"><?php echo wp_kses_post( $books_list_block_heading ); ?></h2>
	<?php endif; ?>

	<?php if ( empty( $books_list_block_items ) ) : ?>
		<p class="books-list__empty"><?php esc_html_e( 'No books yet.', 'books-list-block' ); ?></p>
	<?php else : ?>
		<ul class="books-list__items">
			<?php foreach ( $books_list_block_items as $books_list_block_book ) : ?>
				<li class="books-list__item">
					<a class="books-list__book" href="<?php echo esc_url( $books_list_block_book['link'] ); ?>"><?php echo esc_html( $books_list_block_book['title'] ); ?></a>
					<span class="books-list__author"><?php echo esc_html( $books_list_block_book['author'] ); ?></span>
					<?php if ( $books_list_block_show_date ) : ?>
						<time class="books-list__date"><?php echo esc_html( $books_list_block_book['date'] ); ?></time>
					<?php endif; ?>
				</li>
			<?php endforeach; ?>
		</ul>
	<?php endif; ?>
</div>
