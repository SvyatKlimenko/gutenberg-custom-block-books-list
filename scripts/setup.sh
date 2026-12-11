#!/usr/bin/env bash
# Start WordPress, install it, activate the plugin and create a demo page. Safe to re-run.
set -euo pipefail
export MSYS_NO_PATHCONV=1  # Git Bash on Windows: keep container paths as-is
cd "$(dirname "$0")/.."
[ -f .env ] || { echo "Create .env from .env.example first"; exit 1; }
set -a; . ./.env; set +a

docker compose up -d
# </dev/null: docker compose run would otherwise read the heredoc below and end the loop early.
wp() { docker compose run --rm -T cli wp "$@" </dev/null; }

echo "Waiting for WordPress files..."
for _ in $(seq 1 60); do
  docker compose exec -T wordpress test -f /var/www/html/wp-config.php && break
  sleep 2
done

if ! wp core is-installed 2>/dev/null; then
  wp core install --url="$WP_URL" --title="Books List Block demo" \
    --admin_user="$WP_ADMIN_USER" --admin_password="$WP_ADMIN_PASSWORD" \
    --admin_email="$WP_ADMIN_EMAIL" --skip-email
fi
wp option update home "$WP_URL" >/dev/null
wp option update siteurl "$WP_URL" >/dev/null
wp rewrite structure '/%postname%/' >/dev/null
wp plugin activate books-list-block
# Demo theme (child of Twenty Twenty-Five, mounted from demo/theme). Installs the parent if it is missing.
wp theme is-installed twentytwentyfive || wp theme install twentytwentyfive >/dev/null
wp theme activate paper-shelf >/dev/null
wp rewrite flush >/dev/null

# Genres (custom taxonomy), created once.
grep -v '^#' demo/genres.tsv | while IFS=$'\t' read -r name slug description; do
  if ! wp term get book_genre "$slug" --by=slug --field=term_id >/dev/null 2>&1; then
    wp term create book_genre "$name" --slug="$slug" --description="$description" >/dev/null
  fi
done

if ! wp option get books_demo_ready >/dev/null 2>&1; then
  wp option update blogname "Paper Shelf" >/dev/null
  wp option update blogdescription "A small library built with the Books List block" >/dev/null
  # Remove the default "Hello world!" post and "Sample Page".
  wp post delete 1 2 --force >/dev/null 2>&1 || true
fi

if [ -z "$(wp post list --post_type=page --name=books --field=ID)" ]; then
  wp post create --post_type=page --post_status=publish --post_title="A small shelf of classics" --post_name=books \
    --post_content="$(cat demo/home.html)" >/dev/null
  wp option update show_on_front page >/dev/null
  wp option update page_on_front "$(wp post list --post_type=page --name=books --field=ID)" >/dev/null
fi

# Demo books (public-domain classics, covers made for this demo), only when there are none yet.
if [ -z "$(wp post list --post_type=books --field=ID)" ]; then
  plugin=/var/www/html/wp-content/plugins/books-list-block
  grep -v '^#' demo/books.tsv | while IFS=$'\t' read -r slug title author year days genres excerpt; do
    date=$(date -u -d "-${days} days" '+%Y-%m-%d 09:30:00' 2>/dev/null || date -u -v-"${days}"d '+%Y-%m-%d 09:30:00')
    id=$(wp post create --post_type=books --post_status=publish --post_title="$title" --post_name="$slug" \
      --post_excerpt="$excerpt" --post_date="$date" --post_content="$(sed -n "/^## $slug\$/,/^## /{/^## /d;p}" demo/content.md)" --porcelain)
    wp post meta update "$id" book_author "$author" >/dev/null
    wp post meta update "$id" book_year "$year" >/dev/null
    IFS=',' read -ra genre_names <<< "$genres"
    for genre in "${genre_names[@]}"; do
      wp post term add "$id" book_genre "$(wp term list book_genre --name="$genre" --field=slug)" >/dev/null
    done
    if [ -f "demo/covers/$slug.jpg" ]; then
      wp media import "$plugin/demo/covers/$slug.jpg" --post_id="$id" --featured_image \
        --title="$title cover" --alt="Cover illustration for $title" >/dev/null
    fi
  done
fi

if ! wp option get books_demo_ready >/dev/null 2>&1; then
  # Dashboard opens on the library widget, not the WordPress welcome panel.
  wp user meta update "$WP_ADMIN_USER" show_welcome_panel 0 >/dev/null 2>&1 || true
  wp option add books_demo_ready 1 >/dev/null
fi

echo "Done: $WP_URL  (admin: $WP_URL/wp-admin, user $WP_ADMIN_USER)"
