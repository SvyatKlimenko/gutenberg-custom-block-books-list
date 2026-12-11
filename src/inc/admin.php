<?php
/**
 * Admin screens: list columns, the editor's "Book details" panel and a dashboard widget.
 *
 * @package BooksListBlock
 */

defined( 'ABSPATH' ) || exit;

/**
 * Books list: cover, author and year columns.
 *
 * @param array<string, string> $columns Default columns.
 * @return array<string, string>
 */
function books_list_block_columns( $columns ) {
	$ordered = array();
	foreach ( $columns as $key => $label ) {
		if ( 'title' === $key ) {
			$ordered['book_cover'] = '<span class="screen-reader-text">' . esc_html__( 'Cover', 'books-list-block' ) . '</span>';
		}
		$ordered[ $key ] = $label;
		if ( 'title' === $key ) {
			$ordered['book_author'] = __( 'Author', 'books-list-block' );
			$ordered['book_year']   = __( 'First published', 'books-list-block' );
		}
	}
	return $ordered;
}
add_filter( 'manage_books_posts_columns', 'books_list_block_columns' );

/**
 * Prints one custom column cell.
 *
 * @param string $column  Column key.
 * @param int    $post_id Book ID.
 */
function books_list_block_column_content( $column, $post_id ) {
	switch ( $column ) {
		case 'book_cover':
			if ( has_post_thumbnail( $post_id ) ) {
				echo get_the_post_thumbnail( $post_id, array( 40, 60 ), array( 'class' => 'books-admin-cover' ) );
			} else {
				echo '<span class="books-admin-cover books-admin-cover--empty" title="' . esc_attr__( 'No cover yet', 'books-list-block' ) . '"></span>';
			}
			break;
		case 'book_author':
			$author = get_post_meta( $post_id, 'book_author', true );
			echo $author ? esc_html( $author ) : '<span aria-hidden="true">—</span><span class="screen-reader-text">' . esc_html__( 'No author', 'books-list-block' ) . '</span>';
			break;
		case 'book_year':
			$year = (int) get_post_meta( $post_id, 'book_year', true );
			echo $year ? esc_html( (string) $year ) : '<span aria-hidden="true">—</span>';
			break;
	}
}
add_action( 'manage_books_posts_custom_column', 'books_list_block_column_content', 10, 2 );

/**
 * Author and year columns can be sorted.
 *
 * @param array<string, string> $columns Sortable columns.
 * @return array<string, string>
 */
function books_list_block_sortable_columns( $columns ) {
	$columns['book_author'] = 'book_author';
	$columns['book_year']   = 'book_year';
	return $columns;
}
add_filter( 'manage_edit-books_sortable_columns', 'books_list_block_sortable_columns' );

/**
 * Sorts the admin list by the chosen meta column.
 *
 * @param WP_Query $query Admin list query.
 */
function books_list_block_sort_by_meta( $query ) {
	if ( ! is_admin() || ! $query->is_main_query() || 'books' !== $query->get( 'post_type' ) ) {
		return;
	}
	$orderby = $query->get( 'orderby' );
	if ( 'book_year' === $orderby ) {
		$query->set( 'meta_key', 'book_year' ); // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- admin sorting only.
		$query->set( 'orderby', 'meta_value_num' );
	} elseif ( 'book_author' === $orderby ) {
		$query->set( 'meta_key', 'book_author' ); // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- admin sorting only.
		$query->set( 'orderby', 'meta_value' );
	}
}
add_action( 'pre_get_posts', 'books_list_block_sort_by_meta' );

/**
 * Small admin styles for the list and the dashboard widget.
 */
function books_list_block_admin_styles() {
	$screen = get_current_screen();
	if ( ! $screen || ! in_array( $screen->id, array( 'edit-books', 'dashboard' ), true ) ) {
		return;
	}
	wp_register_style( 'books-list-block-admin', false, array(), '1.3.0' );
	wp_enqueue_style( 'books-list-block-admin' );
	wp_add_inline_style(
		'books-list-block-admin',
		'.column-book_cover{width:52px}.books-admin-cover{display:block;width:40px;height:60px;object-fit:cover;border-radius:2px 4px 4px 2px;box-shadow:0 2px 6px rgba(0,0,0,.18)}' .
		'.books-admin-cover--empty{background:repeating-linear-gradient(135deg,#f0f0f1 0 6px,#e2e4e7 6px 12px)}.column-book_year{width:120px}' .
		'.books-glance{display:grid;grid-template-columns:repeat(3,1fr);gap:8px;margin:0 0 12px}.books-glance div{padding:10px 12px;border:1px solid #dcdcde;border-radius:6px;background:#f6f7f7}' .
		'.books-glance strong{display:block;font-size:22px;line-height:1.2}.books-glance span{color:#50575e}' .
		'.books-recent{margin:0}.books-recent li{display:flex;gap:10px;align-items:center;margin:0 0 8px}.books-recent img{width:28px;height:42px;object-fit:cover;border-radius:2px}' .
		'.books-recent small{display:block;color:#646970}.books-todo{margin:12px 0 0;padding:10px 12px;border-left:4px solid #dba617;background:#fcf9e8}'
	);
}
add_action( 'admin_enqueue_scripts', 'books_list_block_admin_styles' );

/**
 * Dashboard widget: a quick look at the library and what still needs work.
 */
function books_list_block_dashboard_widget() {
	if ( ! current_user_can( 'edit_posts' ) ) {
		return;
	}
	wp_add_dashboard_widget( 'books_list_block_library', __( 'Library at a glance', 'books-list-block' ), 'books_list_block_render_dashboard_widget' );

	// Show it first in the left column (users can still drag it elsewhere).
	global $wp_meta_boxes;
	$normal = $wp_meta_boxes['dashboard']['normal']['core'] ?? array();
	if ( isset( $normal['books_list_block_library'] ) ) {
		$widget = array( 'books_list_block_library' => $normal['books_list_block_library'] );
		unset( $normal['books_list_block_library'] );
		$wp_meta_boxes['dashboard']['normal']['core'] = array_merge( $widget, $normal ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- documented way to order dashboard widgets.
	}
}
add_action( 'wp_dashboard_setup', 'books_list_block_dashboard_widget' );

/**
 * Renders the dashboard widget.
 */
function books_list_block_render_dashboard_widget() {
	$counts = wp_count_posts( 'books' );
	$genres = (int) wp_count_terms( array( 'taxonomy' => 'book_genre' ) );
	$todo   = get_posts(
		array(
			'post_type'      => 'books',
			'post_status'    => array( 'publish', 'draft' ),
			'posts_per_page' => 5,
			'fields'         => 'ids',
			// phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- small admin-only query.
			'meta_query'     => array(
				'relation' => 'OR',
				array(
					'key'     => '_thumbnail_id',
					'compare' => 'NOT EXISTS',
				),
				array(
					'key'     => 'book_author',
					'compare' => 'NOT EXISTS',
				),
			),
		)
	);
	$recent = BooksListBlock\Books_Query::latest( 3 );
	?>
	<div class="books-glance">
		<div><strong><?php echo esc_html( number_format_i18n( (int) $counts->publish ) ); ?></strong><span><?php esc_html_e( 'published', 'books-list-block' ); ?></span></div>
		<div><strong><?php echo esc_html( number_format_i18n( (int) $counts->draft ) ); ?></strong><span><?php esc_html_e( 'drafts', 'books-list-block' ); ?></span></div>
		<div><strong><?php echo esc_html( number_format_i18n( $genres ) ); ?></strong><span><?php esc_html_e( 'genres', 'books-list-block' ); ?></span></div>
	</div>
	<?php if ( $recent ) : ?>
		<h3><?php esc_html_e( 'Recently added', 'books-list-block' ); ?></h3>
		<ul class="books-recent">
			<?php foreach ( $recent as $book ) : ?>
				<li>
					<?php echo $book['cover_id'] ? wp_get_attachment_image( $book['cover_id'], array( 28, 42 ) ) : ''; ?>
					<span><a href="<?php echo esc_url( (string) get_edit_post_link( $book['id'] ) ); ?>"><?php echo esc_html( $book['title'] ); ?></a><small><?php echo esc_html( $book['author'] . ' · ' . $book['date'] ); ?></small></span>
				</li>
			<?php endforeach; ?>
		</ul>
	<?php endif; ?>
	<?php if ( $todo ) : ?>
		<div class="books-todo">
			<strong><?php esc_html_e( 'Needs attention:', 'books-list-block' ); ?></strong>
			<?php
			$links = array_map(
				function ( $id ) {
					return '<a href="' . esc_url( (string) get_edit_post_link( $id ) ) . '">' . esc_html( get_the_title( $id ) ) . '</a>';
				},
				$todo
			);
			echo wp_kses_post( implode( ', ', $links ) );
			?>
			<?php esc_html_e( '(missing cover or author)', 'books-list-block' ); ?>
		</div>
	<?php endif; ?>
	<p><a class="button button-primary" href="<?php echo esc_url( admin_url( 'post-new.php?post_type=books' ) ); ?>"><?php esc_html_e( 'Add a book', 'books-list-block' ); ?></a> <a class="button" href="<?php echo esc_url( admin_url( 'edit.php?post_type=books' ) ); ?>"><?php esc_html_e( 'All books', 'books-list-block' ); ?></a></p>
	<?php
}

/**
 * Block editor: "Book details" panel for author and year.
 */
function books_list_block_editor_assets() {
	$screen = get_current_screen();
	if ( ! $screen || 'books' !== $screen->post_type ) {
		return;
	}
	$asset_file = BOOKS_LIST_BLOCK_DIR . 'build/editor/book-details.asset.php';
	if ( ! file_exists( $asset_file ) ) {
		return;
	}
	$asset = require $asset_file;
	wp_enqueue_script(
		'books-list-block-details',
		plugins_url( 'build/editor/book-details.js', BOOKS_LIST_BLOCK_DIR . 'books-list-block.php' ),
		$asset['dependencies'],
		$asset['version'],
		true
	);
	wp_set_script_translations( 'books-list-block-details', 'books-list-block' );
}
add_action( 'enqueue_block_editor_assets', 'books_list_block_editor_assets' );
