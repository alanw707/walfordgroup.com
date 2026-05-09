#!/usr/bin/env bash
set -euo pipefail

# Bootstrap the local Docker WordPress install from a fresh clone.
# Override these via environment variables if needed.
export DOCKER_CONFIG="${DOCKER_CONFIG:-/tmp/docker-no-creds}"
WORDPRESS_PORT="${WORDPRESS_PORT:-8091}"
WP_URL="${WP_URL:-http://localhost:${WORDPRESS_PORT}}"
WP_TITLE="${WP_TITLE:-Walford Group}"
WP_ADMIN_USER="${WP_ADMIN_USER:-admin}"
WP_ADMIN_PASSWORD="${WP_ADMIN_PASSWORD:-WalfordLocal!2026}"
WP_ADMIN_EMAIL="${WP_ADMIN_EMAIL:-admin@example.test}"

run_wp() {
  docker compose --profile tools run --rm wpcli wp "$@" --allow-root --path=/var/www/html
}

page_ids_by_slug() {
  local slug="$1"
  run_wp post list --post_type=page --post_status=any --fields=ID,post_name --format=csv \
    | awk -F, -v slug="${slug}" 'NR > 1 && $2 == slug { print $1 }'
}

upsert_page() {
  local slug="$1"
  local title="$2"
  local status="$3"
  local content_file="$4"
  local id

  id="$(page_ids_by_slug "${slug}" | head -n1 || true)"

  if [[ -z "${id}" ]]; then
    run_wp post create \
      --post_type=page \
      --post_title="${title}" \
      --post_name="${slug}" \
      --post_status="${status}" \
      --post_content="$(cat "${content_file}")" \
      --porcelain >/dev/null
  else
    run_wp post update "${id}" \
      --post_title="${title}" \
      --post_name="${slug}" \
      --post_status="${status}" \
      --post_content="$(cat "${content_file}")" >/dev/null
  fi
}

echo "Starting Docker services..."
docker compose up -d db wordpress >/dev/null

if ! run_wp core is-installed >/dev/null 2>&1; then
  echo "Installing WordPress at ${WP_URL}..."
  run_wp core install \
    --url="${WP_URL}" \
    --title="${WP_TITLE}" \
    --admin_user="${WP_ADMIN_USER}" \
    --admin_password="${WP_ADMIN_PASSWORD}" \
    --admin_email="${WP_ADMIN_EMAIL}" \
    --skip-email >/dev/null
fi

echo "Configuring theme and pages..."
if ! run_wp theme is-active walfordgroup >/dev/null 2>&1; then
  run_wp theme activate walfordgroup >/dev/null
fi
run_wp option update blogname "Walford Group" >/dev/null
run_wp option update blogdescription "Premium VIP, corporate, and private event hosting." >/dev/null
run_wp option update permalink_structure '/%postname%/' >/dev/null

workdir="$(mktemp -d)"
trap 'rm -rf "${workdir}"' EXIT

cat > "${workdir}/home.html" <<'EOF'
EOF

cat > "${workdir}/services.html" <<'EOF'
<!-- wp:pattern {"slug":"walfordgroup/services"} /-->
<!-- wp:pattern {"slug":"walfordgroup/dayclub-pool"} /-->
<!-- wp:pattern {"slug":"walfordgroup/process"} /-->
EOF

cat > "${workdir}/about.html" <<'EOF'
<!-- wp:paragraph {"className":"wg-lede"} --><p class="wg-lede">Walford Group is a premium VIP, entertainment, and corporate event hosting brand focused on access, atmosphere, and seamless guest care.</p><!-- /wp:paragraph -->
<!-- wp:paragraph --><p>The brand serves clients who want the details handled and the experience elevated — from nightlife hosting and client entertainment to private celebrations and bespoke venue moments.</p><!-- /wp:paragraph -->
<!-- wp:pattern {"slug":"walfordgroup/process"} /-->
EOF

cat > "${workdir}/empty.html" <<'EOF'
EOF

upsert_page home Home publish "${workdir}/home.html"
upsert_page services Services publish "${workdir}/services.html"
upsert_page about About publish "${workdir}/about.html"
upsert_page contact Contact publish "${workdir}/empty.html"

# MVP keeps Home / Services / About / Contact. Remove old route pages if they exist.
for slug in sample-page gallery private-events vip-hosting corporate-events dayclub-pool-parties privacy-policy privacy-policy-2; do
  ids="$(page_ids_by_slug "${slug}" || true)"
  for id in ${ids}; do
    run_wp post delete "${id}" --force >/dev/null
  done
done

home_id="$(page_ids_by_slug home | head -n1)"
run_wp option update show_on_front page >/dev/null
run_wp option update page_on_front "${home_id}" >/dev/null
run_wp rewrite flush >/dev/null

echo "Done."
echo "Site:  ${WP_URL}"
echo "Admin: ${WP_URL}/wp-admin"
echo "Login: ${WP_ADMIN_USER} / ${WP_ADMIN_PASSWORD}"
