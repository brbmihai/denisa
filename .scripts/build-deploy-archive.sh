#!/usr/bin/env bash

set -Eeuo pipefail

SCRIPT_DIR="$(cd -- "$(dirname -- "${BASH_SOURCE[0]}")" && pwd)"
REPO_ROOT="$(cd -- "${SCRIPT_DIR}/.." && pwd)"
DOTENV_FILE="${REPO_ROOT}/.docs/.env"
OLD_ROOT="${REPO_ROOT}/old"
OUTPUT_DIR="${REPO_ROOT}/.docs/deploy"
STAMP="$(date +%Y%m%d-%H%M%S)"
BUNDLE_DIR="${OUTPUT_DIR}/${STAMP}"
WP_CLI="${REPO_ROOT}/wp/wp"

FILES_ARCHIVE="${BUNDLE_DIR}/denisadragomir-files.tar.gz"
DB_ARCHIVE="${BUNDLE_DIR}/denisadragomir-database.sql.gz"
README_FILE="${BUNDLE_DIR}/README-DEPLOY.txt"
WP_CONFIG_LIVE="${BUNDLE_DIR}/wp-config.production.php"

usage() {
  cat <<'EOF'
Usage: .scripts/build-deploy-archive.sh

Creates a deploy bundle under .docs/deploy/<timestamp>/:
  - denisadragomir-files.tar.gz   (WordPress tree from old/, extract at FTP root)
  - denisadragomir-database.sql.gz (MySQL dump, URLs adjusted for live)
  - wp-config.production.php      (rename to wp-config.php on server)
  - README-DEPLOY.txt
EOF
}

if [[ "${1:-}" == "-h" || "${1:-}" == "--help" ]]; then
  usage
  exit 0
fi

if [[ ! -f "${DOTENV_FILE}" ]]; then
  printf 'Error: missing %s\n' "${DOTENV_FILE}" >&2
  exit 1
fi

if [[ ! -x "${WP_CLI}" ]]; then
  printf 'Error: WP-CLI not found at %s\n' "${WP_CLI}" >&2
  exit 1
fi

set -a
# shellcheck disable=SC1090
source "${DOTENV_FILE}"
set +a

for var_name in LOCAL_DB_NAME LOCAL_DB_USER LOCAL_DB_PASS LIVE_DB_HOST LIVE_DB_NAME LIVE_DB_USER LIVE_DB_PASS WP_HOME WP_SITEURL; do
  if [[ -z "${!var_name:-}" ]]; then
    printf 'Error: %s is empty in .docs/.env\n' "${var_name}" >&2
    exit 1
  fi
done

LOCAL_DB_HOST="${LOCAL_DB_HOST:-localhost}"
LIVE_DB_PORT="${LIVE_DB_PORT:-3306}"
OLD_URL="${OLD_URL:-https://old.denisadragomir.ro}"
OLD_URL_HTTP="http://old.denisadragomir.ro"

mkdir -p "${BUNDLE_DIR}"

printf 'Building file archive...\n'
tar -C "${OLD_ROOT}" -czf "${FILES_ARCHIVE}" \
  --exclude='./wp-content/wpvividbackups' \
  --exclude='./wp-content/updraft' \
  --exclude='./wp-content/cache' \
  --exclude='./wp-content/debug.log' \
  --exclude='.DS_Store' \
  .

printf 'Preparing database export (temporary URL changes, then revert)...\n'
cd "${OLD_ROOT}"

replace_urls() {
  "${WP_CLI}" search-replace "${OLD_URL}" "${WP_HOME}" --all-tables --skip-columns=guid 2>/dev/null || true
  "${WP_CLI}" search-replace "${OLD_URL_HTTP}" "${WP_HOME}" --all-tables --skip-columns=guid 2>/dev/null || true
  "${WP_CLI}" option update home "${WP_HOME}" 2>/dev/null || true
  "${WP_CLI}" option update siteurl "${WP_SITEURL}" 2>/dev/null || true
}

revert_urls() {
  "${WP_CLI}" search-replace "${WP_HOME}" "${OLD_URL}" --all-tables --skip-columns=guid 2>/dev/null || true
  "${WP_CLI}" search-replace "${WP_HOME}" "${OLD_URL_HTTP}" --all-tables --skip-columns=guid 2>/dev/null || true
  "${WP_CLI}" option update home "${OLD_URL}" 2>/dev/null || true
  "${WP_CLI}" option update siteurl "${OLD_URL}" 2>/dev/null || true
}

replace_urls
mysqldump -h "${LOCAL_DB_HOST}" -u "${LOCAL_DB_USER}" -p"${LOCAL_DB_PASS}" \
  --single-transaction --quick --routines --triggers \
  "${LOCAL_DB_NAME}" | gzip -9 > "${DB_ARCHIVE}"
revert_urls

printf 'Writing production wp-config snippet...\n'
LIVE_DB_HOST_PORT="${LIVE_DB_HOST}"
if [[ -n "${LIVE_DB_PORT}" ]]; then
  LIVE_DB_HOST_PORT="${LIVE_DB_HOST}:${LIVE_DB_PORT}"
fi

awk -v db_name="${LIVE_DB_NAME}" \
  -v db_user="${LIVE_DB_USER}" \
  -v db_pass="${LIVE_DB_PASS}" \
  -v db_host="${LIVE_DB_HOST_PORT}" \
  -v wp_home="${WP_HOME}" \
  -v wp_siteurl="${WP_SITEURL}" '
  /^define\( .DB_NAME./ { print "define( '\''DB_NAME'\'', '\''" db_name "'\'' );"; next }
  /^define\( .DB_USER./ { print "define( '\''DB_USER'\'', '\''" db_user "'\'' );"; next }
  /^define\( .DB_PASSWORD./ { print "define( '\''DB_PASSWORD'\'', '\''" db_pass "'\'' );"; next }
  /^define\( .DB_HOST./ { print "define( '\''DB_HOST'\'', '\''" db_host "'\'' );"; next }
  /^define\( .WP_HOME./ { print "define( '\''WP_HOME'\'', '\''" wp_home "'\'' );"; next }
  /^define\( .WP_SITEURL./ { print "define( '\''WP_SITEURL'\'', '\''" wp_siteurl "'\'' );"; next }
  { print }
' "${OLD_ROOT}/wp-config.php" > "${WP_CONFIG_LIVE}"

cat > "${README_FILE}" <<EOF
Denisa Dragomir — deploy bundle (${STAMP})
============================================

Files: denisadragomir-files.tar.gz
Database: denisadragomir-database.sql.gz
Live wp-config template: wp-config.production.php

1) Hosting: empty the FTP document root (or use a fresh folder), then upload
   denisadragomir-files.tar.gz and extract so wp-config.php, wp-admin/, etc.
   sit directly in the site root (not inside an extra "old/" folder).

2) Replace wp-config.php with wp-config.production.php (rename to wp-config.php).
   Or merge the DB_* and WP_HOME / WP_SITEURL lines into your existing file.

3) phpMyAdmin (or MySQL): create/use database ${LIVE_DB_NAME}, import
   denisadragomir-database.sql.gz (Import → choose file → Go).

4) Visit ${WP_HOME} and log in to wp-admin. Permalinks: Settings → Permalinks → Save.

5) If images or links still point at old URLs, run Better Search Replace once
   (plugin) or WP-CLI search-replace on the server.

Local source: ${OLD_ROOT}
Table prefix: see wp-config (wpa5_)
EOF

ln -sfn "${STAMP}" "${OUTPUT_DIR}/latest"
printf '\nBundle ready:\n  %s\n' "${BUNDLE_DIR}"
ls -lh "${BUNDLE_DIR}"
