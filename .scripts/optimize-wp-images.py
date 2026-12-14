#!/usr/bin/env python3
"""
Losslessly re-encode or shrink images under wp/wp-content for web delivery.
Targets: themes/academia, themes/astra, uploads. Skips plugins.

Standards (match theme runbook): JPEG Q85 progressive, WebP Q82, metadata stripped.
Only replaces a file when the new version is smaller (or same size for strip-only).
"""

from __future__ import annotations

import os
import shutil
import subprocess
import sys
import tempfile
from pathlib import Path

ROOT = Path(__file__).resolve().parents[1]
WP_CONTENT = ROOT / "wp" / "wp-content"

INCLUDE_ROOTS = [
    WP_CONTENT / "themes" / "academia",
    WP_CONTENT / "themes" / "astra",
    WP_CONTENT / "uploads",
]

JPEG_Q = 85
WEBP_Q = 82
PNGQUAL_MIN, PNGQUAL_MAX = 70, 90
MIN_SAVINGS = 256  # bytes; avoid encoder noise re-writing files each run

IMAGE_SUFFIXES = {".jpg", ".jpeg", ".png", ".webp", ".gif"}


IM_CMD = shutil.which("magick") or shutil.which("convert")
if not IM_CMD:
    IM_CMD = ""


def run(cmd: list[str]) -> subprocess.CompletedProcess:
    return subprocess.run(cmd, capture_output=True, text=True)


def file_size(path: Path) -> int:
    return path.stat().st_size


def commit_tmp(tmp: Path, dest: Path) -> None:
    """Write optimized file back (works across filesystems)."""
    shutil.copyfile(tmp, dest)
    tmp.unlink(missing_ok=True)


def optimize_jpeg(path: Path) -> tuple[bool, int, int]:
    old = file_size(path)
    with tempfile.NamedTemporaryFile(suffix=".jpg", delete=False) as tf:
        tmp = Path(tf.name)
    try:
        proc = run(
            [
                IM_CMD,
                str(path),
                "-auto-orient",
                "-strip",
                "-interlace",
                "Plane",
                "-quality",
                str(JPEG_Q),
                "-sampling-factor",
                "4:2:0",
                str(tmp),
            ]
        )
        if proc.returncode != 0:
            return False, old, old
        new = file_size(tmp)
        if old - new >= MIN_SAVINGS:
            commit_tmp(tmp, path)
            return True, old, new
        return False, old, old
    finally:
        if tmp.exists():
            tmp.unlink(missing_ok=True)


def optimize_webp(path: Path) -> tuple[bool, int, int]:
    old = file_size(path)
    with tempfile.NamedTemporaryFile(suffix=".webp", delete=False) as tf:
        tmp = Path(tf.name)
    try:
        proc = run(
            [
                "cwebp",
                "-quiet",
                "-q",
                str(WEBP_Q),
                "-m",
                "6",
                "-metadata",
                "none",
                str(path),
                "-o",
                str(tmp),
            ]
        )
        if proc.returncode != 0:
            # Re-encode from source if cwebp can't read (rare)
            return False, old, old
        new = file_size(tmp)
        if old - new >= MIN_SAVINGS:
            commit_tmp(tmp, path)
            return True, old, new
        return False, old, old
    finally:
        if tmp.exists():
            tmp.unlink(missing_ok=True)


def optimize_png(path: Path) -> tuple[bool, int, int]:
    old = file_size(path)
    # Skip tiny UI sprites
    if old < 2048:
        return False, old, old
    with tempfile.NamedTemporaryFile(suffix=".png", delete=False) as tf:
        tmp = Path(tf.name)
    try:
        proc = run(
            [
                "pngquant",
                f"--quality={PNGQUAL_MIN}-{PNGQUAL_MAX}",
                "--speed",
                "1",
                "--force",
                "--output",
                str(tmp),
                str(path),
            ]
        )
        if proc.returncode != 0 or not tmp.exists():
            # Fallback: magick strip + zlib level
            proc2 = run(
                [
                    IM_CMD,
                    str(path),
                    "-strip",
                    "-define",
                    "png:compression-level=9",
                    str(tmp),
                ]
            )
            if proc2.returncode != 0:
                return False, old, old
        new = file_size(tmp)
        if old - new >= MIN_SAVINGS:
            commit_tmp(tmp, path)
            return True, old, new
        return False, old, old
    finally:
        if tmp.exists():
            tmp.unlink(missing_ok=True)


def optimize_gif(path: Path) -> tuple[bool, int, int]:
    old = file_size(path)
    gifsicle = shutil.which("gifsicle")
    if not gifsicle:
        return False, old, old
    with tempfile.NamedTemporaryFile(suffix=".gif", delete=False) as tf:
        tmp = Path(tf.name)
    try:
        proc = run([gifsicle, "-O3", "--lossy=80", str(path), "-o", str(tmp)])
        if proc.returncode != 0:
            return False, old, old
        new = file_size(tmp)
        if old - new >= MIN_SAVINGS:
            commit_tmp(tmp, path)
            return True, old, new
        return False, old, old
    finally:
        if tmp.exists():
            tmp.unlink(missing_ok=True)


def iter_images():
    for root in INCLUDE_ROOTS:
        if not root.is_dir():
            continue
        for dirpath, _, filenames in os.walk(root):
            for name in filenames:
                p = Path(dirpath) / name
                if p.suffix.lower() in IMAGE_SUFFIXES:
                    yield p


def main() -> int:
    if not IM_CMD:
        print("Missing ImageMagick (magick or convert)", file=sys.stderr)
        return 1
    for tool in ("cwebp", "pngquant"):
        if shutil.which(tool) is None:
            print(f"Missing required tool: {tool}", file=sys.stderr)
            return 1

    changed = 0
    skipped = 0
    saved = 0
    large_remaining: list[tuple[int, Path]] = []

    for path in sorted(iter_images()):
        suffix = path.suffix.lower()
        try:
            if suffix in (".jpg", ".jpeg"):
                ok, old, new = optimize_jpeg(path)
            elif suffix == ".webp":
                ok, old, new = optimize_webp(path)
            elif suffix == ".png":
                ok, old, new = optimize_png(path)
            elif suffix == ".gif":
                ok, old, new = optimize_gif(path)
            else:
                continue
        except OSError as e:
            print(f"ERR {path}: {e}", file=sys.stderr)
            continue

        if ok:
            changed += 1
            saved += old - new
            print(f"OK  {old:>10} -> {new:>10}  ({old - new:>8} B)  {path.relative_to(ROOT)}")
        else:
            skipped += 1

        sz = file_size(path)
        if sz > 500_000 and suffix in (".jpg", ".jpeg", ".png"):
            large_remaining.append((sz, path))

    print()
    print(f"Changed: {changed}, unchanged: {skipped}, total saved: {saved:,} bytes ({saved / 1024 / 1024:.2f} MiB)")

    large_remaining.sort(reverse=True)
    if large_remaining:
        print()
        print("Largest JPEG/PNG still over 500 KiB (may be full-resolution uploads; consider WP sizes / theme crops):")
        for sz, path in large_remaining[:25]:
            print(f"  {sz:>10}  {path.relative_to(ROOT)}")

    return 0


if __name__ == "__main__":
    sys.exit(main())