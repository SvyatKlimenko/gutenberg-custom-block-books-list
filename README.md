# Books List Block

A WordPress plugin with a dynamic Gutenberg block that lists the latest books and their authors. It adds a "Books" post type, an author field, a public REST endpoint and a block with a live editor preview.

## Features

- **Books post type** with an "Author" field (meta box in the classic screen, registered meta for the REST API)
- **Books List block**, rendered on the server, so the list is always current and readable without JavaScript
- **Editor preview** loaded through `apiFetch` from the plugin's endpoint; sidebar settings for the number of books (1–20), covers, descriptions and the date
- **Two styles:** a numbered list and a shelf of covers
- **Book pages** with the cover, author and year (block template for block themes)
- **REST endpoint** `GET /wp-json/books-list-block/v1/books?per_page=5` with argument validation
- Rewrite rules flushed on activation, so book links work right away

## Tech stack

WordPress 6.7+ · PHP 7.4+ · Block API v3 (`block.json`, `render.php`) · React with `@wordpress/*` packages · `@wordpress/scripts` (webpack, ESLint, Stylelint) · WordPress Coding Standards (PHPCS) · Docker Compose

## What I built

The whole plugin: post type, meta field, REST controller, the block (editor component, server render, styles) and the Docker demo. The block was scaffolded with `@wordpress/create-block` and then rewritten.

## Run locally

Requirements: Docker with Compose.

```bash
cp .env.example .env      # set passwords and the admin login
./scripts/setup.sh        # starts WordPress, activates the plugin, creates a demo page with the block
```

Open http://localhost:8080 (the home page shows the block). Admin: http://localhost:8080/wp-admin with `WP_ADMIN_USER` / `WP_ADMIN_PASSWORD` from `.env`. The plugin folder is mounted into the container, so changes in `build/` show up after a reload. Start over with `docker compose down -v`.

To use it in another site, copy the folder to `wp-content/plugins/` or build a zip with `npm run plugin-zip`.

## Development

```bash
npm install
npm run start        # watch and rebuild build/
npm run build        # production build (build/ is committed so the plugin works without Node)
npm run lint:js
composer install && composer lint   # PHPCS with WordPress Coding Standards
```

## Project structure

```
books-list-block.php            plugin bootstrap, activation hook
src/inc/custom-post-types.php   "books" post type
src/inc/custom-fields.php       author meta: registration, meta box, nonce-checked save
src/inc/class-books-query.php   shared query used by the block and the endpoint
src/inc/class-api.php           REST route books-list-block/v1/books
src/inc/single-book.php         book page: author/year line, single-book block template
src/inc/admin.php               list columns, dashboard widget, editor panel script
src/blocks/book-spotlight/      Book Spotlight block
src/editor/book-details.js      "Book details" sidebar panel
demo/theme/paper-shelf/         demo theme (not part of the plugin)
templates/single-books.html     the block template
demo/                           demo books, covers and pages for scripts/setup.sh
src/blocks/books-list/          block.json, edit.js, render.php, styles
build/                          compiled block
docker-compose.yml, scripts/    local demo
```

## Redesign (December 2026)

- A literary look: serif titles, numbered rows, a deep green accent and a warm paper background.
- Book covers: the `books` post type now supports featured images. Books without one get a colored placeholder spine with the first letter of the title.
- New "Show covers" toggle next to "Number of books" and "Show date". The editor preview matches the front end.
- Rows read "by Author" and "Added <date>" (the date the book was published on the site).
- `scripts/setup.sh` adds six public-domain classics when the site has no books, so a fresh demo is not empty. The plugin itself no longer adds sample books on activation.

### QA pass (December 2026)

- Covers use `wp_get_attachment_image()` with `srcset` and `sizes="64px"`, and all covers load in one query.
- Titles are decoded before escaping, so "Pride &amp; Prejudice" no longer shows as `&amp;amp;`; empty titles read "(Untitled)".
- The list keeps its list role in Safari (`role="list"`), password-protected books are skipped, and rewrite rules are flushed on activation and in `setup.sh`.
- Version 1.1.0 with a changelog in `readme.txt`.

### Design pass (December 2026)

- **Demo theme "Paper Shelf"** (`demo/theme/paper-shelf`, a child of Twenty Twenty-Five used only by the Docker demo): Fraunces and Inter (SIL OFL, bundled), a paper-and-green palette, sticky header, a designed front page (book spotlight, numbers, recent books, genre cards, quote band, the whole shelf, "how it is built") and genre pages.
- **Book Spotlight block:** one book, large, with a tilted cover, genres, quote and description. The editor shows the real server output.
- **Genres:** `book_genre` taxonomy with admin column, filter in the Books List block and REST parameter `genre`; on a genre page the block lists that genre automatically.
- **Admin:** cover, author and sortable year columns; a "Book details" panel in the block editor sidebar; a "Library at a glance" dashboard widget with counts, recent books and books that miss a cover or author.

### Finishing pass (December 2026)

- **Shelf style:** a second block style shows the books as a grid of covers. The demo home page uses the block twice: "Recently added" as a list with descriptions and "The whole shelf" as a shelf.
- **More book data:** a "First published" year field and short descriptions from the excerpt ("Show descriptions" toggle), shown in the editor preview and on the site.
- **Book pages:** in block themes the plugin registers a "Single book" template (cover beside the text, "More books" shelf below that leaves the current book out). In any theme the author and year appear above the text.
- **Demo content:** eight classics with cover illustrations made for this demo with Nano Banana 3 (Gemini), short summaries written for the demo, staggered "added" dates, a site title ("Paper Shelf") and a short footer instead of the theme's sample links. The demo data lives in `demo/` and is used only by `scripts/setup.sh`.

## What was improved (December 2026)

- **Security:** the block output is escaped (`esc_html`, `esc_url`); the front end no longer builds HTML with `innerHTML` from API data; the author field is saved only with a valid nonce and the `edit_post` capability, and is sanitized; the REST endpoint validates `per_page`.
- **Structure:** the block is rendered on the server instead of loading the list with a button click; the editor uses `apiFetch`, so it works on sites installed in a sub-folder; the query is shared between the block and the endpoint; plugin, block and text domain have proper names, author and descriptions instead of the scaffold defaults.
- **Tooling:** Docker demo with one setup command, WordPress Coding Standards, ESLint/Stylelint and CI that also checks that `build/` is up to date.
