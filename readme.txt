=== Books List Block ===
Contributors:      svyatklimenko
Tags:              block, books, gutenberg
Requires at least: 6.7
Tested up to:      6.9
Requires PHP:      7.4
Stable tag:        1.0.0
License:           GPL-2.0-or-later
License URI:       https://www.gnu.org/licenses/gpl-2.0.html

A dynamic Gutenberg block that lists the latest books with their authors.

== Description ==

Adds a "Books" post type with an author field and a "Books List" block. The block is rendered on the server, so the list is always current. In the editor it shows a live preview loaded from the plugin's REST endpoint, and the sidebar lets you set the number of books and toggle the date.

REST endpoint: `GET /wp-json/books-list-block/v1/books?per_page=5` (public, read-only, 1 to 20 items).

== Installation ==

1. Upload the plugin folder to `/wp-content/plugins/` or install the zip from `npm run plugin-zip`.
2. Activate it. Three sample books are added on first activation.
3. Add the "Books List" block to any page.

== Changelog ==

= 1.0.0 =
* Server-rendered list with escaping, nonce-protected author field, REST endpoint with argument validation, editor preview through apiFetch.
