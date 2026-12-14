#!/usr/bin/env python3
"""
Resize and compress WordPress upload *masters* (originals), not only -scaled derivatives.

- Files from _wp_attached_file and original_image in _wp_attachment_metadata.
- JPEG: auto-orient, strip, long edge capped at 2560px (WP big_image), Q85 progressive.
- Regenerates attachment subsizes when the primary _wp_attached_file changes.

Scope: wp/wp-content/uploads/ only.
"""

from __future__ import annotations

import os
import re
import shutil
import subprocess
import sys
import tempfile
from pathlib import Path

ROOT = Path(__file__).resolve().parents[1]
UPLOADS = ROOT / "wp" / "wp-content" / "uploads"
WPN = ROOT / ".scripts" / "wpn"
MAX_LONG_EDGE = 2560
JPEG_Q = 85
MIN_SAVINGS = 256

IM_CMD = shutil.which("magick") or shutil.which("convert")


def run(cmd: list[str], **kwargs) -> subprocess.CompletedProcess:
    return subprocess.run(cmd, capture_output=True, text=True, **kwargs)


def identify_long_edge(path: Path) -> int:
    proc = run(["identify", "-format", "%w %h", str(path)])
    if proc.returncode != 0:
        return 0
    w, h = map(int, proc.stdout.split())
    return max(w, h)


def optimize_master(path: Path) -> tuple[bool, int, int, bool]:
    """Returns changed, old_size, new_size, was_resized."""
    if not path.is_file() or path.suffix.lower() not in (".jpg", ".jpeg"):
        return False, 0, 0, False

    old = path.stat().st_size
    long_edge = identify_long_edge(path)
    resized = long_edge > MAX_LONG_EDGE

    with tempfile.NamedTemporaryFile(
        suffix=path.suffix.lower(), delete=False, dir=path.parent
    ) as tf:
        tmp = Path(tf.name)

    cmd = [IM_CMD, str(path), "-auto-orient", "-strip"]
    if resized:
        cmd += ["-filter", "Lanczos", "-resize", f"{MAX_LONG_EDGE}x{MAX_LONG_EDGE}>"]
    cmd += [
        "-interlace",
        "Plane",
        "-quality",
        str(JPEG_Q),
        "-sampling-factor",
        "4:2:0",
        str(tmp),
    ]
    proc = run(cmd)
    try:
        if proc.returncode != 0:
            return False, old, old, False
        new = tmp.stat().st_size
        if resized or old - new >= MIN_SAVINGS:
            shutil.copyfile(tmp, path)
            return True, old, new, resized
        return False, old, old, False
    finally:
        tmp.unlink(missing_ok=True)


def collect_masters() -> tuple[dict[str, set[int]], set[str]]:
    """path relative to uploads/ -> attachment post IDs using it as _wp_attached_file."""
    attached: dict[str, set[int]] = {}
    paths: set[str] = set()

    proc = run(
        [str(WPN), "db", "query", "SELECT post_id, meta_value FROM wpa_postmeta WHERE meta_key='_wp_attached_file'", "--skip-column-names"]
    )
    for line in proc.stdout.splitlines():
        line = line.strip()
        if not line:
            continue
        post_id_s, rel = line.split("\t", 1)
        rel = rel.strip()
        paths.add(rel)
        attached.setdefault(rel, set()).add(int(post_id_s))

    meta_proc = run(
        [
            str(WPN),
            "db",
            "query",
            "SELECT post_id, meta_value FROM wpa_postmeta WHERE meta_key='_wp_attachment_metadata'",
            "--skip-column-names",
        ]
    )
    for line in meta_proc.stdout.splitlines():
        line = line.strip()
        if "\t" not in line:
            continue
        _, blob = line.split("\t", 1)
        main = re.search(r's:4:"file";s:\d+:"([^"]+)"', blob)
        orig = re.search(r's:14:"original_image";s:\d+:"([^"]+)"', blob)
        if main and orig:
            parent = str(Path(main.group(1)).parent)
            paths.add(f"{parent}/{orig.group(1)}")

    # Primary files only (not WxH derivatives)
    masters = set()
    for rel in paths:
        name = Path(rel).name
        if re.search(r"-\d+x\d+\.", name):
            continue
        masters.add(rel)

    return attached, masters


def main() -> int:
    if not IM_CMD:
        print("Need ImageMagick (convert/magick)", file=sys.stderr)
        return 1
    if not UPLOADS.is_dir():
        print(f"Missing {UPLOADS}", file=sys.stderr)
        return 1

    attached, masters = collect_masters()
    regenerate_ids: set[int] = set()
    changed = 0
    saved = 0

    for rel in sorted(masters):
        path = UPLOADS / rel
        if not path.is_file():
            continue
        ok, old, new, resized = optimize_master(path)
        if not ok:
            continue
        changed += 1
        saved += old - new
        tag = "resize+encode" if resized else "encode"
        print(f"OK  {old:>10} -> {new:>10}  ({old - new:>8} B) [{tag}]  uploads/{rel}")
        if rel in attached:
            regenerate_ids.update(attached[rel])

    print()
    print(f"Masters changed: {changed}, saved: {saved:,} bytes ({saved / 1024 / 1024:.2f} MiB)")

    if regenerate_ids:
        ids = ",".join(str(i) for i in sorted(regenerate_ids))
        print(f"Regenerating subsizes for attachments: {ids}")
        proc = run([str(WPN), "media", "regenerate", ids, "--yes"])
        if proc.returncode != 0:
            print(proc.stderr or proc.stdout, file=sys.stderr)
            return proc.returncode
        print(proc.stdout.strip())

    return 0


if __name__ == "__main__":
    sys.exit(main())