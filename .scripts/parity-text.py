#!/usr/bin/env python3
"""Diff de text și de structură între o pagină WordPress și fișierul static sursă.

Compară doar <main>: headerul și subsolul sunt generate și verificate separat.
Normalizează ce E de așteptat să difere (URL-uri absolute vs. relative, ?ver=,
spații albe) și raportează tot restul.

    .scripts/parity-text.py <url-wp> <fișier-static.html>
    .scripts/parity-text.py / site-nou/htdocs/index.html
"""
import html
import re
import subprocess
import sys
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent
WP = "https://wp.denisadragomir.ro"

# Fișier static -> slug-ul paginii WordPress.
SLUGS = {
    "index.html": "",
    "planuri-de-antrenament.html": "planuri-de-antrenament",
    "alergare-pentru-incepatori.html": "alergare-pentru-incepatori",
    "trail-si-ultra.html": "trail-si-ultra",
    "comunitate.html": "comunitate",
    "despre-denisa.html": "despre-denisa",
    "contact.html": "contact",
    "multumim.html": "multumim",
    "404.html": "",
}


def fetch(url):
    out = subprocess.run(
        ["curl", "-skL", url], capture_output=True, text=True, check=True
    )
    return out.stdout


def main_block(doc):
    m = re.search(r"<main[^>]*>(.*)</main>", doc, re.S)
    if not m:
        raise SystemExit("ERROR: nu am găsit <main> în document")
    return m.group(1)


def normalise_links(doc):
    """Aduce legăturile WordPress la forma relativă din static."""
    doc = doc.replace(WP + "/", "")
    doc = re.sub(r"\?ver=[0-9.]+", "", doc)
    doc = re.sub(r"wp-content/themes/academia/assets/", "assets/", doc)
    # /contact/ -> contact.html, ca în static
    for static_file, slug in SLUGS.items():
        if slug:
            doc = re.sub(r'(["\'])' + slug + r"/", r"\1" + static_file, doc)
    # Prima pagină: href="" și href="?..." devin index.html, ca în static.
    # Ancorele interne (href="#ceva") NU se ating — staticul le are identic, iar
    # un prefix aici producea diferențe false.
    doc = re.sub(r'href=""', 'href="index.html"', doc)
    doc = re.sub(r'href="(\?[^"]*)"', r'href="index.html\1"', doc)
    return doc


def texts(block):
    """Textul vizibil, rând cu rând, fără markup."""
    block = re.sub(r"<(script|style|svg)\b.*?</\1>", " ", block, flags=re.S | re.I)
    block = re.sub(r"<[^>]+>", "\n", block)
    out = []
    for line in block.split("\n"):
        line = html.unescape(line).strip()
        line = re.sub(r"\s+", " ", line)
        if line:
            out.append(line)
    return out


def structure(block):
    """Scheletul: tag + clasă + atributele care contează pentru JS."""
    # Golim interiorul SVG-urilor (sute de puncte de path), dar PĂSTRĂM tag-ul
    # de deschidere cu atributele lui: o clasă pierdută pe o iconiță
    # (`link-arrow__icon`) schimbă dimensiunea randată și trebuie să se vadă.
    block = re.sub(r"(<svg\b[^>]*>).*?</svg>", r"\1</svg>", block, flags=re.S | re.I)
    keep = ("id", "class", "href", "aria-current", "aria-expanded", "aria-labelledby",
            "data-icon", "viewbox",
            "data-form", "data-faq", "data-single", "data-group", "data-cookie",
            "data-sticky-cta", "data-success", "data-filter", "data-cat", "name",
            "type", "value", "required", "hidden", "style")
    out = []
    for tag, attrs in re.findall(r"<([a-zA-Z][a-zA-Z0-9]*)\b([^>]*)>", block):
        bits = []
        for name, value in re.findall(r'([a-zA-Z-]+)(?:="([^"]*)")?', attrs):
            if name.lower() in keep:
                bits.append(f"{name}={value}" if value else name)
        out.append(f"<{tag.lower()} " + " ".join(sorted(bits)) + ">")
    return out


def diff(label, a, b, a_name, b_name):
    import difflib

    delta = [
        line
        for line in difflib.unified_diff(a, b, a_name, b_name, lineterm="", n=1)
        if not line.startswith(("---", "+++", "@@"))
    ]
    if not delta:
        print(f"  {label}: identic ({len(a)} elemente)")
        return 0
    print(f"  {label}: {len(delta)} diferențe")
    for line in delta[:60]:
        print("    " + line[:200])
    if len(delta) > 60:
        print(f"    … și încă {len(delta) - 60}")
    return len(delta)


if __name__ == "__main__":
    if len(sys.argv) != 3:
        raise SystemExit(__doc__)

    url, static_path = sys.argv[1], Path(sys.argv[2])
    if not static_path.is_absolute():
        static_path = ROOT / static_path

    wp_doc = main_block(normalise_links(fetch(WP + "/" + url.lstrip("/"))))
    st_doc = main_block(static_path.read_text(encoding="utf-8"))

    print(f"{url}  vs  {static_path.name}")
    total = diff("text     ", texts(st_doc), texts(wp_doc), "static", "wp")
    total += diff("structură", structure(st_doc), structure(wp_doc), "static", "wp")
    print("  REZULTAT:", "PARITATE" if total == 0 else f"{total} diferențe")
    sys.exit(0 if total == 0 else 1)
