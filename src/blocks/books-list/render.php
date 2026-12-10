<?php
/**
 * Server-side render of the Books List block.
 *
 * @var array $attributes Block attributes.
 *
 * @package BooksListBlock
 */

defined( 'ABSPATH' ) || exit;

$books_list_block_heading    = isset( $attributes['heading'] ) ? $attributes['heading'] : '';
$books_list_block_count      = isset( $attributes['count'] ) ? (int) $attributes['count'] : 5;
$books_list_block_show_date  = ! isset( $attributes['showDate'] ) || $attributes['showDate'];
$books_list_block_show_cover = ! isset( $attributes['showCover'] ) || $attributes['showCover'];
$books_list_block_items      = BooksListBlock\Books_Query::latest( $books_list_block_count );
$books_list_block_classes    = 'books-list' . ( $books_list_block_show_cover ? ' has-covers' : '' );
?>
<section <?php echo get_block_wrapper_attributes( array( 'class' => $books_list_block_classes ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped by core. ?>>
	<?php if ( $books_list_block_heading ) : ?>
		<h2 class="books-list__title"><?php echo wp_kses_post( $books_list_block_heading ); ?></h2>
	<?php endif; ?>

	<?php if ( empty( $books_list_block_items ) ) : ?>
		<p class="books-list__empty"><?php esc_html_e( 'No books yet.', 'books-list-block' ); ?></p>
	<?php else : ?>
		<ol class="books-list__items" role="list">
			<?php foreach ( $books_list_block_items as $books_list_block_book ) : ?>
				<li class="books-list__item">
					<?php if ( $books_list_block_show_cover ) : ?>
						<?php if ( $books_list_block_book['cover_id'] ) : ?>
							<?php
							echo wp_get_attachment_image(
								$books_list_block_book['cover_id'],
								'medium',
								false,
								array(
									'class'   => 'books-list__cover',
									'alt'     => '',
									'loading' => 'lazy',
									'sizes'   => '64px',
								)
							);
							?>
						<?php else : ?>
							<span class="books-list__cover books-list__cover--placeholder" style="--book-hue: <?php echo esc_attr( (string) ( ( $books_list_block_book['id'] * 47 ) % 360 ) ); ?>" aria-hidden="true">
								<span><?php echo esc_html( mb_substr( $books_list_block_book['title'], 0, 1 ) ); ?></span>
							</span>
						<?php endif; ?>
					<?php endif; ?>
					<div class="books-list__body">
						<a class="books-list__book" href="<?php echo esc_url( $books_list_block_book['link'] ); ?>"><?php echo esc_html( $books_list_block_book['title'] ); ?></a>
						<span class="books-list__author">
							<?php
							/* translators: %s: book author */
							echo esc_html( sprintf( __( 'by %s', 'books-list-block' ), $books_list_block_book['author'] ) );
							?>
						</span>
						<?php if ( $books_list_block_show_date ) : ?>
							<span class="books-list__date">
								<?php
								/* translators: %s: date the book was added */
								echo esc_html( sprintf( __( 'Added %s', 'books-list-block' ), $books_list_block_book['date'] ) );
								?>
							</span>
						<?php endif; ?>
					</div>
				</li>
			<?php endforeach; ?>
		</ol>
	<?php endif; ?>
</section>
