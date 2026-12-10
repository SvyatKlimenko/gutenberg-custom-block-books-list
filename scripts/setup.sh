#!/usr/bin/env bash
# Start WordPress, install it, activate the plugin and create a demo page. Safe to re-run.
set -euo pipefail
export MSYS_NO_PATHCONV=1  # Git Bash on Windows: keep container paths as-is
cd "$(dirname "$0")/.."
[ -f .env ] || { echo "Create .env from .env.example first"; exit 1; }
set -a; . ./.env; set +a

docker compose up -d
wp() { docker compose run --rm -T cli wp "$@"; }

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

if [ -z "$(wp post list --post_type=page --name=books --field=ID)" ]; then
  wp post create --post_type=page --post_status=publish --post_title="Books" --post_name=books \
    --post_content='<!-- wp:custom-block/books-list {"heading":"Latest books","count":5} /-->' >/dev/null
  wp option update show_on_front page >/dev/null
  wp option update page_on_front "$(wp post list --post_type=page --name=books --field=ID)" >/dev/null
fi

echo "Done: $WP_URL  (admin: $WP_URL/wp-admin, user $WP_ADMIN_USER)"
