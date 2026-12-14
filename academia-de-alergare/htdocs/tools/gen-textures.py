#!/usr/bin/env python3
"""Generates the texture/mask data-URIs used in css/tokens.css (section 'TEXTURES').
Run:  python3 tools/gen-textures.py   -> prints CSS custom properties to paste/replace in tokens.css.
(tokens.css already contains the generated output; this is kept for regenerating.)"""
import math, random
from urllib.parse import quote
def uri(svg): return 'url("data:image/svg+xml,'+quote(svg,safe=" /:=,.'-")+'")'
def ring(cx,cy,r,seed,amp):
    ph=[random.Random(seed+i).random()*6.28 for i in range(3)]
    pts=[]
    for i in range(72):
        a=i/72*6.2832
        rr=r*(1+amp*(math.sin(2*a+ph[0])*.5+math.sin(3*a+ph[1])*.3+math.sin(5*a+ph[2])*.2))
        pts.append(f"{cx+rr*1.25*math.cos(a):.1f} {cy+rr*math.sin(a):.1f}")
    return "M"+" L".join(pts)+"Z"
def topo(stroke,extra=None):
    paths=[]
    for k,(cx,cy,r0) in enumerate([(170,180,14),(430,130,10),(360,430,16),(110,470,9)]):
        for j in range(1,8):
            paths.append(ring(cx,cy,r0+j*13,k*17+j,0.10))
    s=f"<svg xmlns='http://www.w3.org/2000/svg' width='600' height='600' viewBox='0 0 600 600' fill='none' stroke='{stroke}' stroke-width='1' stroke-linejoin='round'>"+''.join(f"<path d='{p}'/>" for p in paths)+"</svg>"
    return s
grain=lambda rgb,a:f"<svg xmlns='http://www.w3.org/2000/svg' width='260' height='260'><filter id='n'><feTurbulence type='fractalNoise' baseFrequency='.8' numOctaves='2' stitchTiles='stitch'/><feColorMatrix values='0 0 0 0 {rgb[0]} 0 0 0 0 {rgb[1]} 0 0 0 0 {rgb[2]} 1.4 0 0 0 -.45'/></filter><rect width='100%' height='100%' filter='url(%23n)' opacity='{a}'/></svg>".replace('%23','#')
def torn_h(seed,amp):
    r=random.Random(seed); W=1440; pts=[]; x=0
    while x<=W:
        pts.append((x, amp*.35+ r.random()*amp*.65 if r.random()>.2 else r.random()*amp*.4)); x+=r.choice([6,9,14,20,28])
    pts.append((W,pts[-1][1]))
    # smooth low-frequency wave
    pts=[(x,y+ (amp*.3)*math.sin(x/130+seed)) for x,y in pts]
    d="M0 40 "+" ".join(f"L{x} {max(0,min(38,y)):.1f}" for x,y in pts)+" L1440 40Z"
    return f"<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1440 40' preserveAspectRatio='none'><path d='{d}' fill='#000'/></svg>"
def torn_v(seed):
    r=random.Random(seed); H=1000; pts=[]; y=0
    while y<=H:
        pts.append((1000-r.random()*14-4*math.sin(y/70), y)); y+=r.choice([8,14,22,30])
    d="M0 0 L"+" L".join(f"{x:.1f} {y}" for x,y in pts)+" L1000 1000 L0 1000Z"
    return f"<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1000 1000' preserveAspectRatio='none'><path d='{d}' fill='#000'/></svg>"
print("  --tex-paper-grain:",uri(grain((.25,.2,.12),.55)),";")
print("  --tex-dark-grain:",uri(grain((.9,.85,.75),.35)),";")
print("  --tex-topo-light:",uri(topo("rgba(13,13,11,.09)")),";")
print("  --tex-topo-dark:",uri(topo("rgba(200,106,43,.22)")),";")
print("  --mask-torn-a:",uri(torn_h(3,26)),";")
print("  --mask-torn-b:",uri(torn_h(11,20)),";")
print("  --mask-torn-c:",uri(torn_h(23,30)),";")
print("  --mask-torn-right:",uri(torn_v(5)),";")
