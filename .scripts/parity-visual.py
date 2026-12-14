#!/usr/bin/env python3
"""Pixel-diff între site-ul WordPress și staticul de referință.

Face screenshot full-page la ambele versiuni, la patru lățimi, și le compară cu
ImageMagick. Raportează procentul de pixeli diferiți și scrie o imagine de diff
pentru fiecare pereche care depășește pragul.

    .scripts/parity-visual.py                 # toate paginile, toate lățimile
    .scripts/parity-visual.py comunitate      # o singură pagină
    .scripts/parity-visual.py --widths 375    # o singură lățime

Cere: playwright (`pip install playwright && playwright install chromium`) sau
un Chromium/Chrome în PATH. Dacă niciunul nu e disponibil, iese cu un mesaj
clar, nu cu un traceback.
"""
import argparse
import re
import shutil
import subprocess
import sys
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent
OUT = ROOT / ".docs" / "parity"
WP = "https://wp.denisadragomir.ro"
STATIC = "http://127.0.0.1:8099"
WIDTHS = (375, 768, 1024, 1440)

# nume raport -> (calea WP, fișierul static)
PAGES = [
    ("acasa", "/", "index.html"),
    ("planuri", "/planuri-de-antrenament/", "planuri-de-antrenament.html"),
    ("incepatori", "/alergare-pentru-incepatori/", "alergare-pentru-incepatori.html"),
    ("trail", "/trail-si-ultra/", "trail-si-ultra.html"),
    ("comunitate", "/comunitate/", "comunitate.html"),
    ("despre", "/despre-denisa/", "despre-denisa.html"),
    ("contact", "/contact/", "contact.html"),
    ("multumim", "/multumim/", "multumim.html"),
    ("404", "/pagina-care-nu-exista/", "404.html"),
]

# Peste acest procent de pixeli diferiți considerăm că e o abatere reală și nu
# zgomot de randare a fonturilor.
THRESHOLD = 0.35


def shot(url, width, path):
    """Screenshot full-page. Întoarce True la succes."""
    try:
        from playwright.sync_api import sync_playwright
    except ImportError:
        return shot_headless_chrome(url, width, path)

    with sync_playwright() as p:
        browser = p.chromium.launch(args=["--ignore-certificate-errors"])
        # `reduced_motion` oprește tot sistemul de reveal: reveal.css își ține
        # starea ascunsă sub @media (prefers-reduced-motion: no-preference).
        # Fără asta, o secțiune poate fi deja animată într-o versiune și încă
        # ascunsă în cealaltă, în funcție de cât de repede s-a încărcat pagina —
        # și raportează o diferență care nu există. Animațiile sunt verificate
        # separat, în browser, nu prin pixel-diff.
        page = browser.new_page(
            viewport={"width": width, "height": 900},
            device_scale_factor=1,
            ignore_https_errors=True,
            reduced_motion="reduce",
        )
        # Bannerul de cookie-uri e `position: fixed`. Într-o captură full-page
        # Chromium îl pictează relativ la viewportul extins, deci aterizează la
        # un y care depinde de înălțimea totală a paginii — iar cele două
        # versiuni diferă cu câțiva pixeli. Rezultatul e un decalaj care
        # desincronizează tot restul imaginii și raportează ~50% diferență pe o
        # pagină altfel identică. Îi dăm consimțământul înainte de randare.
        page.add_init_script(
            "try { document.cookie = 'pressidium_cookie_consent=' + encodeURIComponent(JSON.stringify({"
            "categories:['necessary','analytics','targeting'],"
            "level:['necessary','analytics','targeting'],"
            "revision:1,data:null,rfc_cookie:false,"
            "consent_date:'2026-01-01T00:00:00.000Z',"
            "consent_uuid:'00000000-0000-4000-8000-000000000001',"
            "last_consent_update:'2026-01-01T00:00:00.000Z'"
            "})) + ';path=/;max-age=31536000'; } catch (e) {}"
        )
        page.goto(url, wait_until="networkidle", timeout=60000)
        # Elementele `position: fixed` (bannerul de cookie-uri, CTA-ul lipicios)
        # nu se pot compara într-o captură full-page: Chromium le pictează
        # relativ la viewportul extins, deci aterizează la un y care depinde de
        # înălțimea totală a documentului — iar o diferență de câțiva pixeli
        # între versiuni le mută și raportează zone false. Le ascundem în AMBELE
        # versiuni; comportamentul lor e verificat separat, de parity-behaviour.py.
        page.add_style_tag(content=".cookie, .sticky-cta, #cc--main { display: none !important; }")
        # reveal.js animează la intrarea în viewport; derulăm tot, apoi revenim,
        # ca secțiunile să fie în starea finală în ambele versiuni.
        page.evaluate(
            "async () => {"
            "  const step = window.innerHeight;"
            "  for (let y = 0; y < document.body.scrollHeight; y += step) {"
            "    window.scrollTo(0, y);"
            "    await new Promise(r => setTimeout(r, 120));"
            "  }"
            "  window.scrollTo(0, 0);"
            "  await new Promise(r => setTimeout(r, 400));"
            "}"
        )
        page.screenshot(path=str(path), full_page=True, animations="disabled")
        browser.close()
    return True


def shot_headless_chrome(url, width, path):
    binary = next(
        (
            b
            for b in ("chromium", "chromium-browser", "google-chrome", "chrome")
            if shutil.which(b)
        ),
        None,
    )
    if not binary:
        return False

    subprocess.run(
        [
            binary,
            "--headless=new",
            "--disable-gpu",
            "--hide-scrollbars",
            "--ignore-certificate-errors",
            f"--window-size={width},3000",
            f"--screenshot={path}",
            "--virtual-time-budget=6000",
            url,
        ],
        capture_output=True,
        timeout=120,
    )
    return path.exists()


def compare(a, b, diff_path):
    """Procentul de pixeli diferiți, după ce aducem imaginile la aceeași înălțime."""
    sizes = []
    for img in (a, b):
        out = subprocess.run(
            ["identify", "-format", "%w %h", str(img)],
            capture_output=True, text=True, check=True,
        ).stdout.split()
        sizes.append((int(out[0]), int(out[1])))

    (wa, ha), (wb, hb) = sizes
    height_delta = abs(ha - hb)

    # extindem cea mai scurtă până la înălțimea celeilalte, ca `compare` să poată
    # rula; diferența de înălțime e raportată separat, e un semnal în sine.
    target = max(ha, hb)
    norm = []
    for img, (w, h) in zip((a, b), sizes):
        dst = img.with_suffix(".norm.png")
        subprocess.run(
            ["convert", str(img), "-background", "magenta", "-extent",
             f"{max(wa, wb)}x{target}", str(dst)],
            check=True,
        )
        norm.append(dst)

    res = subprocess.run(
        ["compare", "-metric", "AE", "-fuzz", "2%", str(norm[0]), str(norm[1]),
         str(diff_path)],
        capture_output=True, text=True,
    )
    raw = (res.stderr or "0").split()[0]
    changed = float(re.sub(r"[^0-9.e+-]", "", raw) or 0)
    total = max(wa, wb) * target

    for n in norm:
        n.unlink(missing_ok=True)

    return changed / total * 100, height_delta


if __name__ == "__main__":
    ap = argparse.ArgumentParser()
    ap.add_argument("pages", nargs="*", help="numele raportului, ex. comunitate")
    ap.add_argument("--widths", type=int, nargs="*", default=list(WIDTHS))
    args = ap.parse_args()

    selected = [p for p in PAGES if not args.pages or p[0] in args.pages]
    if not selected:
        raise SystemExit(f"pagini valide: {', '.join(p[0] for p in PAGES)}")

    OUT.mkdir(parents=True, exist_ok=True)
    failures = []

    print(f"{'pagină':<14} {'lățime':>7} {'diferit':>9} {'Δînălțime':>10}")
    print("-" * 46)

    for name, wp_path, static_file in selected:
        for width in args.widths:
            wp_img = OUT / f"{name}-{width}-wp.png"
            st_img = OUT / f"{name}-{width}-static.png"
            diff_img = OUT / f"{name}-{width}-diff.png"

            if not shot(WP + wp_path, width, wp_img):
                raise SystemExit(
                    "Nu am niciun browser headless. Instalează playwright "
                    "(`pip install playwright && playwright install chromium`) "
                    "sau chromium."
                )
            shot(f"{STATIC}/{static_file}", width, st_img)

            pct, dh = compare(st_img, wp_img, diff_img)
            flag = "" if pct <= THRESHOLD and dh <= 4 else "  <-- DE VERIFICAT"
            print(f"{name:<14} {width:>7} {pct:>8.3f}% {dh:>9}px{flag}")

            if flag:
                failures.append((name, width, pct, dh))
            else:
                diff_img.unlink(missing_ok=True)

    print("-" * 46)
    if failures:
        print(f"{len(failures)} perechi peste prag. Imaginile de diff: {OUT}")
        sys.exit(1)
    print(f"Toate perechile sub {THRESHOLD}%. Capturi: {OUT}")
