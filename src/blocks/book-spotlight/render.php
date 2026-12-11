<?php
/**
 * Server-side render of the Book Spotlight block.
 *
 * @var array $attributes Block attributes.
 *
 * @package BooksListBlock
 */

defined( 'ABSPATH' ) || exit;

$books_list_block_spot_id   = isset( $attributes['bookId'] ) ? (int) $attributes['bookId'] : 0;
$books_list_block_spot_post = $books_list_block_spot_id ? get_post( $books_list_block_spot_id ) : null;
if ( ! $books_list_block_spot_post || 'books' !== $books_list_block_spot_post->post_type || 'publish' !== $books_list_block_spot_post->post_status || post_password_required( $books_list_block_spot_post ) ) {
	$books_list_block_spot_latest = get_posts(
		array(
			'post_type'      => 'books',
			'posts_per_page' => 1,
			'has_password'   => false,
		)
	);
	$books_list_block_spot_post   = $books_list_block_spot_latest ? $books_list_block_spot_latest[0] : null;
}
if ( ! $books_list_block_spot_post ) {
	return;
}

$books_list_block_spot       = BooksListBlock\Books_Query::format( $books_list_block_spot_post );
$books_list_block_spot_quote = isset( $attributes['quote'] ) ? trim( (string) $attributes['quote'] ) : '';
$books_list_block_spot_link  = ! empty( $attributes['linkText'] ) ? $attributes['linkText'] : __( 'Read about the book', 'books-list-block' );
$books_list_block_spot_label = isset( $attributes['eyebrow'] ) ? $attributes['eyebrow'] : '';
$books_list_block_spot_text  = has_excerpt( $books_list_block_spot_post ) ? wp_strip_all_tags( $books_list_block_spot_post->post_excerpt ) : '';
?>
<section <?php echo get_block_wrapper_attributes( array( 'class' => 'book-spotlight' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped by core. ?>>
	<div class="book-spotlight__cover">
		<?php if ( $books_list_block_spot['cover_id'] ) : ?>
			<?php
			echo wp_get_attachment_image(
				$books_list_block_spot['cover_id'],
				'large',
				false,
				array(
					'class'         => 'book-spotlight__image',
					'alt'           => '',
					'sizes'         => '(max-width: 720px) 70vw, 360px',
					'fetchpriority' => 'high',
				)
			);
			?>
		<?php else : ?>
			<span class="book-spotlight__image book-spotlight__image--placeholder" aria-hidden="true"><?php echo esc_html( mb_substr( $books_list_block_spot['title'], 0, 1 ) ); ?></span>
		<?php endif; ?>
	</div>
	<div class="book-spotlight__body">
		<?php if ( $books_list_block_spot_label ) : ?>
			<p class="book-spotlight__eyebrow"><?php echo esc_html( $books_list_block_spot_label ); ?></p>
		<?php endif; ?>
		<h2 class="book-spotlight__title"><a href="<?php echo esc_url( $books_list_block_spot['link'] ); ?>"><?php echo esc_html( $books_list_block_spot['title'] ); ?></a></h2>
		<p class="book-spotlight__meta">
			<?php
			/* translators: %s: book author */
			echo esc_html( sprintf( __( 'by %s', 'books-list-block' ), $books_list_block_spot['author'] ) );
			if ( $books_list_block_spot['year'] ) {
				echo ' · ' . esc_html( (string) $books_list_block_spot['year'] );
			}
			?>
		</p>
		<?php if ( $books_list_block_spot['genres'] ) : ?>
			<ul class="book-spotlight__genres" role="list">
				<?php foreach ( $books_list_block_spot['genres'] as $books_list_block_spot_genre ) : ?>
					<li><a href="<?php echo esc_url( $books_list_block_spot_genre['link'] ); ?>"><?php echo esc_html( $books_list_block_spot_genre['name'] ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
		<?php if ( $books_list_block_spot_quote ) : ?>
			<blockquote class="book-spotlight__quote"><p><?php echo esc_html( $books_list_block_spot_quote ); ?></p></blockquote>
		<?php endif; ?>
		<?php if ( $books_list_block_spot_text ) : ?>
			<p class="book-spotlight__text"><?php echo esc_html( html_entity_decode( $books_list_block_spot_text, ENT_QUOTES, 'UTF-8' ) ); ?></p>
		<?php endif; ?>
		<a class="book-spotlight__link" href="<?php echo esc_url( $books_list_block_spot['link'] ); ?>"><?php echo esc_html( $books_list_block_spot_link ); ?><span aria-hidden="true"> →</span></a>
	</div>
</section>
