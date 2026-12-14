#!/usr/bin/env python3

from __future__ import annotations

import argparse
import os
import posixpath
import sys
import time
from ftplib import FTP_TLS, error_perm
from pathlib import Path

REPO_ROOT = Path(__file__).resolve().parents[1]
LOCAL_ROOT = REPO_ROOT / "old"

EXCLUDE_DIR_NAMES = {
    ".git",
    ".idea",
    ".vscode",
    "node_modules",
    "wpvividbackups",
    "updraft",
    "cache",
    "wflogs",
}

EXCLUDE_FILE_NAMES = {
    ".DS_Store",
    "debug.log",
    "error_log",
}

SKIP_PREFIXES = (
    "wp-content/updraft/",
    "wp-content/wpvividbackups/",
    "wp-content/cache/",
    "wp-content/debug.log",
)


def load_env_file(path: Path) -> dict[str, str]:
    values: dict[str, str] = {}
    if not path.is_file():
        return values

    for raw_line in path.read_text().splitlines():
        line = raw_line.strip()
        if not line or line.startswith("#") or "=" not in line:
            continue
        key, value = line.split("=", 1)
        value = value.strip()
        if (value.startswith("'") and value.endswith("'")) or (
            value.startswith('"') and value.endswith('"')
        ):
            value = value[1:-1]
        values[key] = value
    return values


def merge_env() -> dict[str, str]:
    env = load_env_file(REPO_ROOT / ".docs/live-import.env")
    env.update(load_env_file(REPO_ROOT / ".docs/.env"))
    return env


def should_skip(relative_path: str) -> bool:
    parts = Path(relative_path).parts
    if parts and parts[0] in EXCLUDE_DIR_NAMES:
        return True

    for index in range(len(parts)):
        subpath = "/".join(parts[: index + 1])
        if subpath in EXCLUDE_DIR_NAMES:
            return True

    if parts and parts[-1] in EXCLUDE_FILE_NAMES:
        return True

    normalized = relative_path.replace("\\", "/")
    return any(normalized.startswith(prefix) for prefix in SKIP_PREFIXES)


def iter_local_files() -> list[Path]:
    files: list[Path] = []
    for path in LOCAL_ROOT.rglob("*"):
        if not path.is_file():
            continue
        relative = path.relative_to(LOCAL_ROOT).as_posix()
        if should_skip(relative):
            continue
        files.append(path)
    files.sort()
    return files


class FtpsDeployer:
    def __init__(self, host: str, user: str, password: str, remote_root: str) -> None:
        self.host = host
        self.user = user
        self.password = password
        self.remote_root = remote_root.strip("/")
        self.ftp = FTP_TLS()
        self.created_dirs: set[str] = set()
        self.uploaded = 0
        self.failed = 0

    def connect(self) -> None:
        self.ftp.connect(self.host, 21, timeout=60)
        self.ftp.login(self.user, self.password)
        self.ftp.prot_p()

    def close(self) -> None:
        try:
            self.ftp.quit()
        except Exception:
            self.ftp.close()

    def remote_path(self, relative: str) -> str:
        relative = relative.replace("\\", "/").lstrip("/")
        if self.remote_root:
            return posixpath.join(self.remote_root, relative)
        return relative

    def ensure_remote_dir(self, remote_dir: str) -> None:
        remote_dir = remote_dir.strip("/")
        if not remote_dir or remote_dir in self.created_dirs:
            return

        parts = remote_dir.split("/")
        current = ""
        for part in parts:
            current = f"{current}/{part}" if current else part
            if current in self.created_dirs:
                continue
            try:
                self.ftp.mkd(current)
            except error_perm:
                pass
            self.created_dirs.add(current)

    def upload_file(self, local_path: Path, relative: str, retries: int = 3) -> None:
        remote_file = self.remote_path(relative)
        remote_dir = posixpath.dirname(remote_file)
        if remote_dir:
            self.ensure_remote_dir(remote_dir)

        for attempt in range(1, retries + 1):
            try:
                with local_path.open("rb") as handle:
                    self.ftp.storbinary(f"STOR {remote_file}", handle, blocksize=8192)
                self.uploaded += 1
                return
            except Exception as exc:
                if attempt == retries:
                    self.failed += 1
                    print(f"FAIL {relative}: {exc}", file=sys.stderr)
                    return
                time.sleep(1.5 * attempt)


def main() -> int:
    parser = argparse.ArgumentParser(description="Deploy local old/ to live via FTPS")
    parser.add_argument("--dry-run", action="store_true")
    parser.add_argument("--limit", type=int, default=0, help="Upload only N files")
    args = parser.parse_args()

    env = merge_env()
    required = ["FTP_HOST", "FTP_USER", "FTP_PASS"]
    missing = [name for name in required if not env.get(name)]
    if missing:
        print(f"Missing env values: {', '.join(missing)}", file=sys.stderr)
        return 1

    remote_root = env.get("FTP_DOCROOT", "").strip("/")
    files = iter_local_files()
    print(f"Local root: {LOCAL_ROOT}", flush=True)
    print(f"Remote root: {remote_root}", flush=True)
    print(f"Files to upload: {len(files)}", flush=True)

    if args.dry_run:
        for path in files[:30]:
            print(path.relative_to(LOCAL_ROOT).as_posix())
        if len(files) > 30:
            print(f"... and {len(files) - 30} more")
        return 0

    deployer = FtpsDeployer(
        env["FTP_HOST"],
        env["FTP_USER"],
        env["FTP_PASS"],
        remote_root,
    )
    deployer.connect()

    try:
        for index, local_path in enumerate(files, start=1):
            if args.limit and index > args.limit:
                break
            relative = local_path.relative_to(LOCAL_ROOT).as_posix()
            if index % 100 == 0 or index == 1:
                print(f"[{index}/{len(files)}] {relative}", flush=True)
            deployer.upload_file(local_path, relative)
    finally:
        deployer.close()

    print(
        f"Done. uploaded={deployer.uploaded} failed={deployer.failed}",
        file=sys.stderr if deployer.failed else sys.stdout,
    )
    return 1 if deployer.failed else 0


if __name__ == "__main__":
    raise SystemExit(main())
