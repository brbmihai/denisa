import math, random, os
W,H=160,100
ACC='#C86A2B'
STYLE='''<style>
      svg { color: #1e241f; --accent: #9a5220; }
      @media (prefers-color-scheme: dark) {
        svg { color: #e9e2d5; --accent: #df8c4f; }
      }
      .accent { stroke: var(--accent); }
      .spot { fill: var(--accent); stroke: none; }
    </style>'''
def svg(body, title):
    body=body.replace(f'fill="{ACC}" stroke="none"','class="spot"').replace(f'stroke="{ACC}"','class="accent"')
    return (f'<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 {W} {H}" fill="none" stroke="currentColor" '
            f'stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">\n    <title>{title}</title>\n    {STYLE}\n    {body}\n</svg>\n')
def P(d, extra=''): return f'<path d="{d}" {extra}/>'
def A(d, extra=''): return f'<path d="{d}" stroke="{ACC}" {extra}/>'
def pts(ps): return ' '.join(f'{x:.1f} {y:.1f}' for x,y in ps)
def poly(ps, extra=''): return f'<path d="M{pts(ps)}" {extra}/>'.replace('M','M',1)

# ---------- ridges ----------
def ridge(seed, base=80, peak=22, n=9, x0=4, x1=156):
    # Peaks and saddles alternate on an even spacing with small jitter, so every
    # seed reads as a ridge line, not as noise.
    r=random.Random(seed); step=(x1-x0)/(n-1); out=[]
    span=base-peak
    for i in range(n):
        x=x0+i*step+(r.uniform(-step*.25,step*.25) if 0<i<n-1 else 0)
        if i in (0,n-1): y=base
        elif i%2: y=peak+r.uniform(0,span*.45)
        else: y=peak+span*r.uniform(.45,.7)
        out.append((x,y))
    hi=r.randrange(1,n-1,2); out[hi]=(out[hi][0],peak)
    return out
def ridgepath(ps): return 'M'+' L'.join(f'{x:.1f} {y:.1f}' for x,y in ps)
def top(ps): return min(ps,key=lambda p:p[1])
items=[]
def add(cat,name,body): items.append((cat,name,svg(body,name)))

r=ridge(3); add('Creste','Creastă simplă', P(ridgepath(r))+P('M4 80h152'))
r1=ridge(7,peak=30); r2=ridge(11,peak=18)
add('Creste','Două planuri', P(ridgepath(r1),'stroke-dasharray="2 3" opacity=".6"')+P(ridgepath(r2))+P('M4 80h152'))
r=ridge(5); t=top(r); add('Creste','Creastă cu soare', P(ridgepath(r))+P('M4 80h152')+f'<circle cx="{t[0]+28:.1f}" cy="{t[1]-4:.1f}" r="9" stroke="{ACC}"/>')
r=ridge(9,peak=20)
caps=''.join(P(f'M{x-6:.1f} {y+8:.1f} L{x-2:.1f} {y+5:.1f} L{x+1:.1f} {y+9:.1f} L{x+6:.1f} {y+7:.1f}') for x,y in r[1:-1] if y<45)
add('Creste','Vârfuri cu zăpadă', P(ridgepath(r))+caps+P('M4 80h152'))
r=ridge(21,peak=18); t=top(r)
zig=[(30,80)]; x,y=30,80
rr=random.Random(4)
for i in range(7):
    x+= (t[0]-30)/7; y-= (80-t[1]-6)/7; zig.append((x+rr.uniform(-6,6),y))
add('Creste','Potecă spre vârf', P(ridgepath(r))+A(ridgepath(zig),'stroke-dasharray="1 3.5"')+A(f'M{t[0]:.1f} {t[1]:.1f}V{t[1]-12:.1f}l7 3-7 3'))
r=ridge(13,peak=24)
cont=''.join(P(ridgepath([(x, y+(80-y)*k) for x,y in r]),f'opacity="{0.8-k:.2f}"') for k in (0.25,0.5,0.75))
add('Creste','Curbe de nivel', P(ridgepath(r))+cont)
add('Creste','Trei vârfuri (marcă)', P('M14 82 L58 20 L72 40 L84 28 L120 82 M58 20 L50 32 L57 36 L61 31 L68 38 M84 28 L78 37 L84 40 L88 36 L94 42 M8 82h144')+f'<circle cx="122" cy="26" r="8" stroke="{ACC}"/>')
r=ridge(17,base=60,peak=16)
refl=ridgepath([(x, 120-y) for x,y in r])
add('Creste','Reflexie în lac', P(ridgepath(r))+P('M4 60h152')+P(refl,'stroke-dasharray="3 4" opacity=".45"')+A('M40 72h20M90 78h30M60 86h18'))
r=ridge(23)
add('Creste','Schiță în dublu contur', P(ridgepath(r))+P(ridgepath([(x+1.5,y+2.5) for x,y in r]),'opacity=".45"')+P('M4 80h152'))
r=ridge(27,base=74,peak=26)
grid=''.join(P(f'M8 {y}h144','opacity=".25"') for y in (30,44,58))
add('Creste','Profil de elevație', grid+P(ridgepath(r))+P('M8 74h144M8 74V22')+A(ridgepath(r),'stroke-width="2.5" stroke-dasharray="0 4" opacity="0"')+A(f'M{top(r)[0]:.1f} {top(r)[1]:.1f}v-6'))
r=ridge(31,peak=30)
stars=''.join(P(f'M{x} {y}h.01','stroke-width="2.5"') for x,y in ((20,14),(46,22),(80,10),(118,18),(142,12)))
add('Creste','Creastă noaptea', P(ridgepath(r))+P('M4 80h152')+stars+A('M128 20a9 9 0 1 0 9 11 7 7 0 0 1-9-11z'))
r1=ridge(41,peak=34,base=84); r2=ridge(43,peak=26,base=84); r3=ridge(47,peak=14,base=84)
add('Creste','Trei planuri în ceață', P(ridgepath(r3),'opacity=".35"')+P(ridgepath(r2),'opacity=".6"')+P(ridgepath(r1))+P('M4 84h152'))

# ---------- shoes ----------
SOLE='M24 72 Q20 80 30 80 L126 80 Q144 80 147 69'
UPPER='M24 72 C21 60 22 48 28 41 L40 40 Q46 48 56 44 L70 33 Q77 29 83 34 L96 46 Q118 52 135 58 Q147 62 147 69'
MID='M23 69 Q70 66 104 69 T147 67'
LACES='M60 41l6 6M67 36l6 6M74 32l6 6'
TAB='M28 41 L25 34 L31 35'
STRIPE='M48 60 Q80 48 112 58'
shoe=P(SOLE)+P(UPPER)+P(MID)+P(LACES)+P(TAB)
add('Pantofi','Pantof de șosea', shoe+A(STRIPE))
lugs=''.join(P(f'M{x} 80l2 4 2-4') for x in range(32,128,9))
add('Pantofi','Pantof de trail', shoe+A(STRIPE)+lugs)
spikes=''.join(A(f'M{x} 80l1 5') for x in (96,106,116,126))
add('Pantofi','Pantof cu cuie (pistă)', P(UPPER)+P('M24 72 Q20 78 30 78 L126 78 Q144 78 147 69')+P(LACES)+P(TAB)+spikes+A(STRIPE))
add('Pantofi','Pantof în mișcare', f'<g transform="rotate(-8 85 60)">{shoe}{A(STRIPE)}</g>'+A('M4 50h14M2 60h12M6 70h10'))
add('Pantofi','Talpă groasă cu placă', P('M24 72 Q20 88 32 88 L126 88 Q146 88 148 70')+P(UPPER)+P(LACES)+P(TAB)+A('M30 80 Q80 76 110 79 T146 74'))
add('Pantofi','Pereche', f'<g transform="translate(-10 6) scale(.85)" opacity=".5">{shoe}</g><g transform="translate(22 10) scale(.85)">{shoe}{A(STRIPE)}</g>')
add('Pantofi','Talpă văzută de jos', P('M80 8 C100 8 106 26 104 44 C102 58 96 66 96 78 C96 92 64 92 64 78 C64 66 56 56 56 40 C56 22 62 8 80 8Z')+
    ''.join(P(f'M{66+i*2} {20+i*9}h{24-i%2*4}','opacity=".6"') for i in range(5))+A('M70 80h20M72 86h16'))
add('Pantofi','Șiret desfăcut', shoe+A('M80 38 q10 -14 18 -4 q-8 6 -18 4 q-4 12 6 18'))
add('Pantofi','Contur minimal', P('M20 74 C20 50 34 44 46 46 C60 48 70 30 84 34 C104 40 130 52 146 64 L146 74 Z')+A('M20 74h126'))
add('Pantofi','Pantof cu bandă reflectorizantă', shoe+A('M30 52 Q34 50 36 58','stroke-width="3"')+A(STRIPE,'stroke-dasharray="6 4"'))

# ---------- track ----------
def stadium(cx,cy,hw,r):
    return f'M{cx-hw} {cy-r} H{cx+hw} A{r} {r} 0 0 1 {cx+hw} {cy+r} H{cx-hw} A{r} {r} 0 0 1 {cx-hw} {cy-r}Z'
add('Pistă','Pistă văzută de sus', ''.join(P(stadium(80,50,40,14+i*6), 'opacity=".5"' if i in (1,2) else '') for i in range(5)))
add('Pistă','Pistă cu teren', ''.join(P(stadium(80,50,40,22+i*5)) for i in range(4))+A(stadium(80,50,40,16),'opacity=".5"')+A('M80 34v32'))
arcs=''.join(P(f'M10 {90-(20+i*10)} A{20+i*10} {20+i*10} 0 0 1 {10+20+i*10} 90') for i in range(7))
add('Pistă','Curbă cu culoare', arcs)
nums=''.join(f'<text x="{10+25+i*10}" y="98" text-anchor="middle" font-family="Inter,sans-serif" font-size="7" fill="{ACC}" stroke="none">{i+1}</text>' for i in range(6))
add('Pistă','Curbă numerotată', arcs+nums)
lanes=''.join(P(f'M{60-i*12} 96 Q{70-i*4} 40 {150} {30+i*6}') for i in range(6))
add('Pistă','Curbă în perspectivă', lanes)
add('Pistă','Start decalat', arcs+''.join(A(f'M{10+20+i*10-4} {90-(20+i*10)*math.sin(math.radians(25+i*6)):.1f}h0',f'stroke-width="0"') for i in range(6))+
    ''.join(A(f'M{10+(20+i*10)*math.sin(math.radians(20+i*7)):.1f} {90-(20+i*10)*math.cos(math.radians(20+i*7)):.1f} l{-4*math.cos(math.radians(20+i*7)):.1f} {-4*math.sin(math.radians(20+i*7)):.1f}', 'stroke-width="2"') for i in range(6)))
chk=''.join(f'<rect x="{120+(j%2)*0}" y="{14+j*6}" width="6" height="6" fill="{ACC if (j%2)==0 else "none"}" stroke="none"/>' for j in range(12))
add('Pistă','Linia de sosire', ''.join(P(f'M4 {14+i*12}h150') for i in range(7))+''.join(f'<rect x="{118+((j//1)%2)*6}" y="{14+j*6}" width="6" height="6" fill="{ACC}" stroke="none"/>' for j in range(12)))
add('Pistă','Ovală cu săgeată', P(stadium(80,50,40,26))+P(stadium(80,50,40,18),'stroke-dasharray="3 4"')+A('M70 76h20l-5-4M90 76l-5 4'))
add('Pistă','Pistă cu 400 m', P(stadium(80,50,40,28))+P(stadium(80,50,40,20))+f'<text x="80" y="54" text-anchor="middle" font-family="Inter,sans-serif" font-size="11" fill="{ACC}" stroke="none">400 m</text>')
add('Pistă','Culoar cu alergător', arcs+A('M74 38m-3 0a3 3 0 1 0 6 0a3 3 0 1 0 -6 0M73 41l-3 9 6 4M71 45l7 2M70 50l-6 5M76 54l1 7'))

# ---------- other ----------
add('Altele','Drum în perspectivă', P('M20 96 L72 40 M140 96 L88 40 M4 40h152')+A('M80 92v-8M80 76v-7M80 62v-5M80 52v-3M80 45v-2'))
add('Altele','Drum spre munte', P(ridgepath(ridge(51,base=44,peak=14)))+P('M30 96 L74 44 M130 96 L86 44')+A('M80 90v-8M80 74v-6M80 60v-4M80 51v-2'))
add('Altele','Drum șerpuit', P('M30 96 C40 70 120 74 110 54 C100 36 60 44 70 24')+P('M56 96 C66 74 138 76 124 52 C112 32 76 42 82 24')+A('M44 92 C56 72 130 76 118 54 C106 34 68 44 76 24','stroke-dasharray="4 5"'))
add('Altele','Bornă kilometrică', P('M64 92V36 Q64 22 80 22 Q96 22 96 36V92Z')+P('M56 92h48')+f'<text x="80" y="58" text-anchor="middle" font-family="Inter,sans-serif" font-size="18" font-weight="600" fill="{ACC}" stroke="none">10</text>'+P('M70 66h20'))
add('Altele','Cronometru', '<circle cx="80" cy="56" r="30"/>'+P('M74 20h12M80 20v6M104 32l5-5')+A('M80 56V36M80 56l12 8'))
add('Altele','Număr de concurs', P('M34 22h92v58H34z')+''.join(f'<circle cx="{x}" cy="{y}" r="2"/>' for x in (40,120) for y in (28,74))+f'<text x="80" y="62" text-anchor="middle" font-family="Inter,sans-serif" font-size="26" font-weight="600" fill="{ACC}" stroke="none">42</text>')
add('Altele','Medalie', P('M64 8 L76 44 M96 8 L84 44 M64 8h10l8 22M96 8h-10')+'<circle cx="80" cy="64" r="22"/>'+A('M80 50l4 9 9 1-7 6 2 9-8-5-8 5 2-9-7-6 9-1z'))
add('Altele','Arcadă de sosire', P('M24 92V36 Q24 20 40 20 H120 Q136 20 136 36 V92 M34 92V40 Q34 30 44 30 H116 Q126 30 126 40 V92')+f'<text x="80" y="27.5" text-anchor="middle" font-family="Inter,sans-serif" font-size="6" letter-spacing="1.5" fill="{ACC}" stroke="none">SOSIRE</text>'+P('M10 92h140'))
add('Altele','Puls', A('M4 56h36l6-14 8 32 8-48 8 44 6-14h80'))
SOLEP='M0 -12c5 0 7 5 6 10-1 4-3 6-3 10 0 5-7 5-7 0 0-4-2-6-2-10 0-5 1-10 6-10z'
add('Altele','Urme de pași', ''.join(f'<g transform="translate({22+i*24} {70-i*9+(i%2)*14}) rotate({62+i*3})">'+(A(SOLEP) if i==5 else P(SOLEP))+'</g>' for i in range(6)))
add('Altele','Bidon', P('M66 30h28v8l4 6v44q0 6-6 6H68q-6 0-6-6V44l4-6z M72 30v-8h16v8')+A('M66 56h28M66 66h28'))
add('Altele','Traseu pe hartă', P('M14 20 L56 12 L104 22 L146 14 V84 L104 92 L56 82 L14 90Z M56 12v70M104 22v70','opacity=".5"')+A('M30 74 C44 60 40 44 60 44 S80 66 96 56 S112 30 124 34','stroke-dasharray="1 4" stroke-width="2"')+P('M124 22a7 7 0 0 1 7 7c0 6-7 12-7 12s-7-6-7-12a7 7 0 0 1 7-7z')+'<circle cx="124" cy="29" r="2"/>')
add('Altele','Indicator de traseu', P('M80 92V14')+P('M80 24h44l8 7-8 7H80z')+P('M80 46H40l-8 7 8 7h40z')+f'<text x="104" y="34" text-anchor="middle" font-family="Inter,sans-serif" font-size="8" fill="{ACC}" stroke="none">21,1</text><text x="58" y="56" text-anchor="middle" font-family="Inter,sans-serif" font-size="8" fill="currentColor" stroke="none">5 km</text>')
add('Altele','Ceas GPS', P('M66 10h28l2 18M66 10l-2 18M64 72l2 18h28l2-18')+'<rect x="56" y="28" width="48" height="44" rx="12"/>'+A('M66 56l8-8 6 6 12-12')+P('M104 44h4'))
add('Altele','Distanțele', ''.join(f'<text x="{x}" y="{y}" font-family="Inter,sans-serif" font-size="{s}" font-weight="600" fill="{c}" stroke="none">{t}</text>' for x,y,s,t,c in ((10,40,20,'5','currentColor'),(40,40,20,'10','currentColor'),(84,40,20,'21,1',ACC),(10,78,26,'42,2','currentColor')))+P('M10 48h140M100 72h50','opacity=".5"'))
add('Altele','Con de antrenament', P('M80 18 L100 82 H60Z M50 82h60v6H50z')+A('M74 38h12M70 54h20M66 70h28'))
add('Altele','Alergător stilizat', A('M92 20m-6 0a6 6 0 1 0 12 0a6 6 0 1 0-12 0')+P('M88 30 L78 56 L92 70 L86 92 M78 56 L62 70 L48 66 M86 36 L104 44 L114 36 M86 36 L70 44 L62 56')+P('M20 92h120'))
add('Altele','Trofeu', P('M58 16h44v14q0 26-22 26T58 30z M58 22H44q0 18 16 20 M102 22h14q0 18-16 20 M80 56v16 M64 90h32l-4-18H68z')+A('M80 26l3 6 6 1-4 4 1 6-6-3-6 3 1-6-4-4 6-1z'))
assert len(items)==50, len(items)
slug=lambda s: s.lower().translate(str.maketrans('ăâîșțş ','aaistt-')).replace('(','').replace(')','')
OUT='svg/variante'
cats={'Creste':'creste','Pantofi':'pantofi','Pistă':'pista','Altele':'altele'}
cards=[]
for i,(cat,name,body) in enumerate(items,1):
    fn=f'{i:02d}-{slug(name)}.svg'
    open(f'{OUT}/{fn}','w').write(body)
    cards.append(f'''          <article class="art-card" data-cat="{cats[cat]}">
            <div class="art-card__preview surface"><img src="svg/variante/{fn}" alt="" loading="lazy"></div>
            <div class="art-card__info">
              <h3>{i:02d} · {name}</h3>
              <p>{cat}</p>
              <a href="svg/variante/{fn}" download aria-label="Descarcă SVG-ul {name}">Descarcă SVG <span aria-hidden="true">↓</span></a>
            </div>
          </article>''')
# Cardurile din index.html (#variante) au fost generate din `cards`; rulează din folderul prototipului.
print('ok', len(items))
