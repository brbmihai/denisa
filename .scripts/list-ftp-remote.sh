#!/usr/bin/env bash

set -Eeuo pipefail

SCRIPT_DIR="$(cd -- "$(dirname -- "${BASH_SOURCE[0]}")" && pwd)"
REPO_ROOT="$(cd -- "${SCRIPT_DIR}/.." && pwd)"
DOTENV_FILE="${REPO_ROOT}/.docs/.env"

usage() {
  cat <<'EOF'
Usage: .scripts/list-ftp-remote.sh

Lists the remote FTP directory configured in FTP_REMOTE_PATH (FTPS).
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

set -a
# shellcheck disable=SC1090
source "${DOTENV_FILE}"
set +a

for var_name in FTP_HOST FTP_USER FTP_PASS; do
  if [[ -z "${!var_name:-}" ]]; then
    printf 'Error: %s is empty in .docs/.env\n' "${var_name}" >&2
    exit 1
  fi
done

REMOTE_PATH="${FTP_REMOTE_PATH:-/}"
CURL_OPTS=(--ftp-ssl-reqd --ftp-ssl-control --user "${FTP_USER}:${FTP_PASS}")
case "${FTP_SSL_VERIFY:-0}" in
  0|false|False|FALSE|no|No|NO) CURL_OPTS+=(-k) ;;
esac

printf 'Listing ftp://%s%s\n' "${FTP_HOST}" "${REMOTE_PATH}"
curl -fsS "${CURL_OPTS[@]}" "ftp://${FTP_HOST}${REMOTE_PATH}/" -l
