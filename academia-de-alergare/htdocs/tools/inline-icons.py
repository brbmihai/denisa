#!/usr/bin/env python3
"""Inline sprite icons into pages (external <use> fails over file:// in Chrome).
Author:   <svg class="icon" aria-hidden="true"><use href="assets/icons.svg#i-heart"/></svg>
Run:      python3 tools/inline-icons.py index.html about.html ...   (from the site/ folder; idempotent)
Result:   <svg class="icon" data-icon="i-heart" viewBox="0 0 24 24" aria-hidden="true">...paths...</svg>
Re-run after editing icons.svg: inlined icons (data-icon) are refreshed too."""
import re, sys, pathlib
root = pathlib.Path(__file__).resolve().parent.parent
sprite = (root/'assets/icons.svg').read_text()
syms = {m.group(1): (m.group(2), m.group(3)) for m in re.finditer(r'<symbol id="([^"]+)" viewBox="([^"]+)">(.*?)</symbol>', sprite, re.S)}
pat_use = re.compile(r'<svg([^>]*?)>\s*<use href="[^"#]*#(i-[\w-]+)"\s*/>\s*</svg>')
pat_inl = re.compile(r'<svg([^>]*?) data-icon="(i-[\w-]+)" viewBox="[^"]+">.*?</svg>', re.S)
def build(attrs, name):
    vb, body = syms[name]
    attrs = re.sub(r'\s*data-icon="[^"]*"|\s*viewBox="[^"]*"', '', attrs)
    return f'<svg{attrs} data-icon="{name}" viewBox="{vb}">{body}</svg>'
for f in sys.argv[1:]:
    p = pathlib.Path(f); t = p.read_text()
    t = pat_inl.sub(lambda m: build(m.group(1), m.group(2)), t)
    t = pat_use.sub(lambda m: build(m.group(1), m.group(2)), t)
    p.write_text(t); print('inlined', f)
