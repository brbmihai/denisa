#!/usr/bin/env bash

set -Eeuo pipefail

SCRIPT_DIR="$(cd -- "$(dirname -- "${BASH_SOURCE[0]}")" && pwd)"
REPO_ROOT="$(cd -- "${SCRIPT_DIR}/.." && pwd)"
DOTENV_FILE="${REPO_ROOT}/.docs/.env"
ENV_EXTRA="${REPO_ROOT}/.docs/live-import.env"
OLD_ROOT="${REPO_ROOT}/old"

FROM_GIT=0
FILES=()

usage() {
  cat <<'EOF'
Usage: .scripts/deploy-old-changes.sh [options] [file ...]

Upload listed files (or git-changed files under old/) to live via FTPS.
Paths are relative to the repo root or to old/.

Options:
  --from-git    Upload tracked/untracked changes under old/ from git
  -h, --help    Show this help

Examples:
  .scripts/deploy-old-changes.sh old/wp-content/themes/mytheme/style.css
  .scripts/deploy-old-changes.sh --from-git
EOF
}

while [[ $# -gt 0 ]]; do
  case "$1" in
    --from-git)
      FROM_GIT=1
      shift
      ;;
    -h|--help)
      usage
      exit 0
      ;;
    --)
      shift
      while [[ $# -gt 0 ]]; do
        FILES+=("$1")
        shift
      done
      break
      ;;
    -*)
      printf 'Error: unknown option %s\n' "$1" >&2
      usage >&2
      exit 1
      ;;
    *)
      FILES+=("$1")
      shift
      ;;
  esac
done

if [[ ! -f "${DOTENV_FILE}" ]]; then
  printf 'Error: missing %s\n' "${DOTENV_FILE}" >&2
  exit 1
fi

set -a
# shellcheck disable=SC1090
source "${DOTENV_FILE}"
if [[ -f "${ENV_EXTRA}" ]]; then
  # shellcheck disable=SC1090
  source "${ENV_EXTRA}"
fi
set +a

for var_name in FTP_HOST FTP_USER FTP_PASS; do
  if [[ -z "${!var_name:-}" ]]; then
    printf 'Error: %s is empty in .docs/.env\n' "${var_name}" >&2
    exit 1
  fi
done

REMOTE_ROOT="${FTP_DOCROOT:-}"
REMOTE_ROOT="${REMOTE_ROOT#/}"
REMOTE_ROOT="${REMOTE_ROOT%/}"

FTP_CURL_OPTS=(--ftp-ssl --user "${FTP_USER}:${FTP_PASS}")
case "${FTP_SSL_VERIFY:-0}" in
  0|false|False|FALSE|no|No|NO) FTP_CURL_OPTS+=(-k) ;;
esac

if [[ "${FROM_GIT}" -eq 1 ]]; then
  while IFS= read -r line; do
    [[ -n "${line}" ]] && FILES+=("${line}")
  done < <(
    cd "${REPO_ROOT}" && {
      git diff --name-only --diff-filter=ACMRTUXB HEAD -- old/ 2>/dev/null || true
      git diff --name-only --cached --diff-filter=ACMRTUXB -- old/ 2>/dev/null || true
      git ls-files --others --exclude-standard -- old/ 2>/dev/null || true
    } | sort -u
  )
fi

if [[ "${#FILES[@]}" -eq 0 ]]; then
  printf 'Error: no files to upload. Use --from-git or list paths.\n' >&2
  exit 1
fi

declare -a UPLOAD_PATHS=()
for file in "${FILES[@]}"; do
  local_path="${file}"
  if [[ "${local_path}" != old/* ]]; then
    if [[ -f "${OLD_ROOT}/${local_path}" ]]; then
      local_path="old/${local_path}"
    fi
  fi

  if [[ "${local_path}" != old/* ]]; then
    printf 'Error: file must be under old/: %s\n' "${file}" >&2
    exit 1
  fi

  if [[ ! -f "${REPO_ROOT}/${local_path}" ]]; then
    printf 'Error: file not found: %s\n' "${local_path}" >&2
    exit 1
  fi

  UPLOAD_PATHS+=("${local_path}")
done

mapfile -t UPLOAD_PATHS < <(printf '%s\n' "${UPLOAD_PATHS[@]}" | sort -u)

for relative in "${UPLOAD_PATHS[@]}"; do
  local_file="${REPO_ROOT}/${relative}"
  remote_relative="${relative#old/}"
  if [[ -n "${REMOTE_ROOT}" ]]; then
    remote_url="ftp://${FTP_HOST}/${REMOTE_ROOT}/${remote_relative}"
  else
    remote_url="ftp://${FTP_HOST}/${remote_relative}"
  fi
  printf 'Upload %s (%s bytes)...\n' "${remote_relative}" "$(wc -c < "${local_file}" | tr -d ' ')"
  curl -fsS "${FTP_CURL_OPTS[@]}" -T "${local_file}" "${remote_url}"
done

printf 'Uploaded %s file(s).\n' "${#UPLOAD_PATHS[@]}"
