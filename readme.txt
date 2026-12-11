=== Books List Block ===
Contributors:      svyatklimenko
Tags:              block, books, gutenberg
Requires at least: 6.7
Tested up to:      6.9
Requires PHP:      7.4
Stable tag:        1.3.0
License:           GPL-2.0-or-later
License URI:       https://www.gnu.org/licenses/gpl-2.0.html

A dynamic Gutenberg block that lists the latest books with their authors.

== Description ==

Adds a "Books" post type with an author field and a "Books List" block. The block is rendered on the server, so the list is always current. In the editor it shows a live preview loaded from the plugin's REST endpoint, and the sidebar lets you set the number of books and toggle the date and the covers. Books without a featured image get a colored placeholder spine.

REST endpoint: `GET /wp-json/books-list-block/v1/books?per_page=5` (public, read-only, 1 to 20 items).

== Installation ==

1. Upload the plugin folder to `/wp-content/plugins/` or install the zip from `npm run plugin-zip`.
2. Activate it, then add books under Books > Add New (title, author, optional featured image as the cover).
3. Add the "Books List" block to any page.

== Changelog ==

= 1.3.0 =
* New Book Spotlight block: one book, large, with cover, genres, description and an optional quote; live preview in the editor.
* Genres: a "book_genre" taxonomy, a genre filter in the Books List block, and genre pages that list their own books.
* Editor: "Book details" sidebar panel for author and year (the meta box stays for the classic editor).
* Admin: cover, author and year columns (sortable) in the Books list and a "Library at a glance" dashboard widget.
* REST: optional "genre" parameter.

= 1.2.0 =
* New "Shelf" block style: covers in a grid with the title and author below.
* "Show descriptions" setting: shows the book's excerpt under the author.
* "First published" year field for books, shown next to the author.
* Book pages: "by Author · first published Year" above the text in any theme, and a single-book template with the cover beside the text and more books below in block themes.
* On a book's own page the block leaves that book out of the list.

= 1.1.0 =
* Covers from the featured image (responsive image with srcset), or a placeholder spine.
* Titles with quotes or ampersands are no longer escaped twice; empty titles show "(Untitled)".
* Rewrite rules are flushed on activation, so book links work right away.
* Sample books are no longer created on activation (the Docker demo adds its own).
* Password-protected books are left out of the list.

= 1.0.0 =
* Server-rendered list with escaping, nonce-protected author field, REST endpoint with argument validation, editor preview through apiFetch.
