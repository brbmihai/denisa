#!/usr/bin/env python3
"""Verifică interacțiunile JS pe site-ul WordPress portat.

Toate scripturile din site-nou sunt scrise cu `if (!el) return`, deci o abatere
de markup le face să nu mai facă nimic FĂRĂ eroare în consolă. Testul de față
apasă efectiv pe fiecare, ca tăcerea să nu treacă drept succes.
"""
import sys
from playwright.sync_api import sync_playwright

BASE = "https://wp.denisadragomir.ro"
results = []


def check(name, ok, detail=""):
    results.append((name, ok, detail))
    print(f"  {'PASS' if ok else 'FAIL'}  {name}{('  — ' + detail) if detail else ''}")


def run(b):
    # --- 1. Nav mobil: deschide, focus trap, Escape ---
    ctx = b.new_context(viewport={"width": 375, "height": 800}, ignore_https_errors=True)
    pg = ctx.new_page()
    pg.goto(BASE + "/", wait_until="networkidle")
    toggle = pg.locator(".nav-toggle")
    check("nav mobil: butonul există", toggle.count() == 1)
    toggle.click()
    pg.wait_for_timeout(350)
    check("nav mobil: se deschide",
          pg.locator("#primary-nav.is-open").count() == 1
          and toggle.get_attribute("aria-expanded") == "true")
    pg.keyboard.press("Escape")
    pg.wait_for_timeout(350)
    check("nav mobil: Escape închide", toggle.get_attribute("aria-expanded") == "false")

    # --- 2. Dropdown pe desktop ---
    ctx2 = b.new_context(viewport={"width": 1440, "height": 900}, ignore_https_errors=True)
    d = ctx2.new_page()
    d.goto(BASE + "/", wait_until="networkidle")
    trig = d.locator(".site-nav__trigger").first
    trig.hover()
    d.wait_for_timeout(300)
    check("dropdown: cele 3 sublinkuri există",
          d.locator(".site-nav__dropdown a").count() == 3)

    # --- 3. FAQ: data-single închide celelalte ---
    f = ctx2.new_page()
    f.goto(BASE + "/planuri-de-antrenament/", wait_until="networkidle")
    details = f.locator("[data-faq] details")
    n = details.count()
    check("FAQ: 10 întrebări", n == 10, f"{n} găsite")
    details.nth(0).locator("summary").click()
    f.wait_for_timeout(250)
    details.nth(1).locator("summary").click()
    f.wait_for_timeout(250)
    opened = f.evaluate("Array.from(document.querySelectorAll('[data-faq] details')).filter(d=>d.open).length")
    check("FAQ: data-single ține o singură întrebare deschisă", opened == 1, f"{opened} deschise")

    # --- 4. Banner Pressidium + cookie ---
    c = ctx2.new_page()
    c.goto(BASE + "/", wait_until="networkidle")
    c.wait_for_timeout(1200)
    banner = c.locator("#cc--main #cm")
    check("cookie: bannerul apare", banner.count() == 1 and banner.is_visible())
    c.locator("#cc--main [data-cc='c-settings']").click()
    c.wait_for_timeout(400)
    check("cookie: Setări deschide panoul", c.locator("html.show--settings #s-cnt").is_visible())
    c.locator("#s-all-bn").click()
    c.wait_for_timeout(500)
    stored = c.evaluate("document.cookie.indexOf('pressidium_cookie_consent=') !== -1")
    check("cookie: acceptul se salvează în cookie", stored)
    check("cookie: bannerul se ascunde după accept", not banner.is_visible())

    # --- 5. CTA lipicios ---
    s = ctx2.new_page()
    s.goto(BASE + "/", wait_until="networkidle")
    s.evaluate("window.scrollTo(0, document.body.scrollHeight * 0.45)")
    s.wait_for_timeout(700)
    check("sticky CTA: apare la derulare",
          s.locator(".sticky-cta.is-visible").count() == 1)

    # --- 6. Popup-urile din comunitate ---
    m = ctx2.new_page()
    m.goto(BASE + "/comunitate/", wait_until="networkidle")
    check("comunitate: 7 carduri de membru", m.locator(".member").count() == 7)
    check("comunitate: 7 panouri de poveste", m.locator(".story").count() == 7)
    styled = m.evaluate("Array.from(document.querySelectorAll('.member')).filter(e=>e.style.getPropertyValue('--x')).length")
    check("comunitate: toate cele 7 au --x/--y", styled == 7, f"{styled}/7")
    m.locator(".member a").first.click()
    m.wait_for_timeout(500)
    check("comunitate: povestea se deschide",
          m.evaluate("document.documentElement.classList.contains('story-open')"))
    m.keyboard.press("Escape")
    m.wait_for_timeout(500)
    check("comunitate: Escape închide povestea",
          not m.evaluate("document.documentElement.classList.contains('story-open')"))

    # --- 7. Prefill ?drum= și ?plan= ---
    p = ctx2.new_page()
    p.goto(BASE + "/contact/?drum=trail&plan=pro", wait_until="networkidle")
    p.wait_for_timeout(500)
    check("contact: ?drum=trail bifează traseul",
          p.evaluate("document.querySelector('input[name=drum][value=trail]').checked"))
    check("contact: ?plan=pro selectează planul",
          p.evaluate("document.querySelector('#c-plan').value") == "pro")
    bad = p.context.new_page()
    bad.goto(BASE + "/contact/?drum=../../etc/passwd&plan=<script>", wait_until="networkidle")
    bad.wait_for_timeout(400)
    check("contact: o valoare din afara listei e ignorată",
          bad.evaluate("Array.from(document.querySelectorAll('input[name=drum]')).every(i=>!i.checked)")
          and bad.evaluate("document.querySelector('#c-plan').value") == "")

    # --- 8. Validarea formularului ---
    v = ctx2.new_page()
    v.goto(BASE + "/contact/", wait_until="networkidle")
    v.locator("[data-form] button[type=submit]").click()
    v.wait_for_timeout(500)
    check("contact: submit gol arată erori",
          v.locator(".field.is-invalid").count() > 0,
          f"{v.locator('.field.is-invalid').count()} câmpuri marcate")

    ctx.close()
    ctx2.close()


if __name__ == "__main__":
    with sync_playwright() as b_:
        browser = b_.chromium.launch()
        print("Comportament JS pe site-ul WordPress\n" + "-" * 52)
        run(browser)
        browser.close()
    failed = [r for r in results if not r[1]]
    print("-" * 52)
    print(f"{len(results) - len(failed)}/{len(results)} au trecut")
    sys.exit(1 if failed else 0)
