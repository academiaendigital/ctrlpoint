#!/usr/bin/env python3
"""Genera la tienda CTRL+: sitio publicable (web/) y vista previa (build/preview.html)."""
import html, json, os, sys
from decimal import Decimal, ROUND_HALF_UP, ROUND_CEILING

# Uso: python3 src/tienda/build.py  (desde la raíz del repo)
ROOT = os.path.abspath(os.path.join(os.path.dirname(__file__), "..", ".."))
SITE = os.path.join(ROOT, "web")               # sitio publicable
OUT = os.path.join(ROOT, "build")              # vista previa (no se versiona)
os.makedirs(OUT, exist_ok=True)
os.makedirs(SITE, exist_ok=True)

STORE = "CTRL+"
CITY = "San Juan de los Morros"
HOURS = "Lunes a sábado, 8:00 a. m. a 6:00 p. m."
DOMAIN = "https://controlinnovation.com"  # dominio real (sin www), confirmado 2026-12-25
HOST = DOMAIN.split("://", 1)[1]
# HTTPS forzado + HSTS solo cuando el certificado SSL del hosting ya funciona.
# CTRL_SSL=0 genera un .htaccess sin forzar HTTPS (para subir antes de activar AutoSSL).
SSL = os.environ.get("CTRL_SSL", "1") != "0"
WA = "584127782492"
WA_TXT = "0412-778-2492"

# Datos legales: None = pendiente de confirmar con la dueña. Mientras falte alguno,
# las páginas legales muestran el hueco marcado y llevan noindex (no van al sitemap).
LEGAL = {
    "razon": "Rubén Torrealba",                                   # titular (sin RIF), confirmado 2026-12-25
    "plazo_dev": "las 24 horas siguientes a la recepción del producto",
    "garantia": "15 días desde la recepción del producto",
    "envio_dev": "El costo del envío de una devolución o de un producto en garantía corre por cuenta del cliente.",
    "solucion": "Si confirmamos el defecto de fábrica, te enviamos el mismo producto nuevo si hay existencia. Si no hay, te reintegramos el dinero. No hacemos reparaciones.",
}
LEGAL_LISTO = all(LEGAL.values())
LEGAL_FECHA = "25 de diciembre de 2026"
ANIO = __import__("datetime").date.today().year

CATS = [("iluminacion", "Iluminación"), ("tripodes", "Trípodes y soportes"),
        ("almacenamiento", "Almacenamiento"), ("tabletas", "Tabletas gráficas"),
        ("audio", "Audio"), ("teclados", "Teclados")]

P = [
 ("ulanzi-mt-78-tripode", "ULANZI MT-78 Trípode extensible de metal", "tripodes", 70, 2,
  ["1,85 m", "Rótula 360°", "Metal", "Clip 2 en 1"],
  "Trípode y selfie stick de metal de 72,83 in con cabeza de bola 360°, clip para teléfono 2 en 1 y doble zapata fría. Compatible con iPhone, Sony y Canon. Ligero para viajes y vlog.", True),
 ("kf-concept-sp25c", "K&F Concept SP25C Linterna RGB 25 W", "iluminacion", 90, 1,
  ["25 W", "RGB", "20 gobos", "4000 lux"],
  "Linterna de fotografía RGB con 20 gobos y 4 colores, proyector con zoom y batería de 9000 mAh. 4000 lux para retrato, video y creación de contenido. Color plata.", True),
 ("neewer-fl10", "NEEWER BASICS FL10 Linterna 10 W", "iluminacion", 70, 3,
  ["10 W", "Portátil"], "Linterna portátil de fotografía de 10 W.", True),
 ("neewer-tl96-rgb", "NEEWER BASICS TL96 RGB Varilla magnética", "iluminacion", 95, 1,
  ["RGB", "Magnética", "De mano"], "Varilla de luz RGB magnética de mano.", True),
 ("neewer-gc30c", "NEEWER BASICS GC30C 30 W RGB inflable", "iluminacion", 120, 1,
  ["30 W", "RGB", "Inflable"], "Luz de relleno LED RGB de mano, inflable, de 30 W.", True),
 ("neewer-sl30", "NEEWER SL30 Luz LED", "iluminacion", 40, 2,
  ["LED"], "Luz LED NEEWER SL30.", False),
 ("neewer-gc21b", "NEEWER BASICS GC21B 21 W bicolor inflable", "iluminacion", 80, 1,
  ["21 W", "Bicolor", "Inflable"], "Luz de relleno LED inflable portátil bicolor de 21 W.", False),
 ("neewer-gc10b", "NEEWER GC10B Luz 10 W", "iluminacion", 45, 1,
  ["10 W"], "Luz NEEWER GC10B de 10 W.", False),
 ("neewer-tl21c-rgb", "NEEWER TL21C RGB", "iluminacion", 110, 1,
  ["RGB"], "Luz NEEWER TL21C RGB.", False),
 ("neewer-rgb62", "NEEWER RGB62 magnética con app", "iluminacion", 85, 1,
  ["RGB", "Magnética", "Control por app"], "Luz RGB magnética NEEWER RGB62 con control desde app.", True),
 ("crucial-p310-1tb", "Crucial P310 SSD 1 TB M.2 2230", "almacenamiento", 275, 1,
  ["1 TB", "M.2 2230", "PCIe Gen4", "7100 MB/s"],
  "SSD NVMe PCIe Gen4 de hasta 7.100 MB/s. Ideal para Steam Deck, ASUS ROG Ally, MSI Claw, Mini PC y ultrabooks (CT1000P310SSD2).", True),
 ("ulanzi-ma55-carcasa-ssd", "ULANZI MA55 Carcasa magnética para SSD", "almacenamiento", 65, 1,
  ["USB-C 10 Gbps", "MagSafe", "2230/2242"],
  "Carcasa externa M.2 NVMe con MagSafe, USB 3.2 Gen 2 tipo C (10 Gbps). Compatible con SSD 2230/2242 y iPhone 16 y 17.", False),
 ("xp-pen-deco-01-v3", "XP-PEN Deco 01 V3 Tableta gráfica", "tabletas", 75, 1,
  ["XP-PEN", "Deco 01 V3"], "Tableta digitalizadora XP-PEN Deco 01 V3.", False),
 ("xp-pen-deco-pro-mw-2", "XP-PEN Deco Pro MW 2.ª gen Tableta gráfica", "tabletas", 150, 1,
  ["XP-PEN", "2.ª gen", "Deco Pro MW"], "Tableta digitalizadora XP-PEN Deco Pro MW de segunda generación (MTO962B).", True),
 # Lote nov-2026: costo = precio unitario + envío ($37,50) prorrateado según costo (8,81 %)
 ("combo-dji-mic-mini-2-cubierta", "Combo DJI Mic Mini 2 + cubierta magnética multicolor", "audio", Decimal("118.12"), 2,
  ["2 TX + 1 RX", "Estuche de carga", "Cubierta multicolor"],
  "Combo: micrófono inalámbrico DJI Mic Mini 2 (2 transmisores, 1 receptor y estuche de carga) más el kit de cubierta frontal magnética multicolor para cambiarle el color. Se vende solo en combo.", True),
 ("qkz-file-blanco", "Audífonos QKZ FiLe con cable (blanco)", "audio", Decimal("5.46"), 2,
  ["Con cable", "Micrófono", "HIFI"],
  "Audífonos originales QKZ FiLe con cable y micrófono, subwoofer HIFI y cancelación de ruido. Para juegos, deporte, música y monitoreo. Color blanco.", False),
 ("qkz-file-negro", "Audífonos QKZ FiLe con cable (negro)", "audio", Decimal("5.70"), 2,
  ["Con cable", "Micrófono", "HIFI"],
  "Audífonos originales QKZ FiLe con cable y micrófono, subwoofer HIFI y cancelación de ruido. Para juegos, deporte, música y monitoreo. Color negro.", False),
 ("qkz-file-purpura", "Audífonos QKZ FiLe con cable (púrpura)", "audio", Decimal("5.92"), 2,
  ["Con cable", "Micrófono", "HIFI"],
  "Audífonos originales QKZ FiLe con cable y micrófono, subwoofer HIFI y cancelación de ruido. Para juegos, deporte, música y monitoreo. Color púrpura.", False),
 ("ajazz-nk61", "Teclado mecánico AJAZZ NK61 60 % LED (negro)", "teclados", Decimal("46.36"), 1,
  ["60 %", "Mecánico", "LED"], "Teclado mecánico compacto AJAZZ NK61 al 60 % con iluminación LED. Color negro.", True),
 ("ajazz-ak820", "Teclado mecánico gaming AJAZZ AK820 75 % (negro)", "teclados", Decimal("33.38"), 1,
  ["75 %", "Mecánico", "Gaming"], "Teclado mecánico gaming AJAZZ AK820 en formato 75 %. Color negro.", False),
 ("ajazz-ak992", "Teclado mecánico retro AJAZZ AK992 100 % (gris)", "teclados", Decimal("56.53"), 2,
  ["100 %", "Mecánico", "Retro", "Con cable"], "Teclado mecánico retro AJAZZ AK992 de tamaño completo (100 %), con cable. Color gris.", True),
]

SEO = json.load(open(os.path.join(os.path.dirname(__file__), "seo_productos.json"), encoding="utf-8"))
FIX = {  # correcciones según la ficha del fabricante (2026-12-25)
    "ajazz-ak992": ("Teclado mecánico retro AJAZZ AK992 98 % (gris)", ["98 %", "Mecánico", "Retro", "Con cable"]),
    "ulanzi-mt-78-tripode": (None, ["Rótula 360°", "Control remoto", "2 zapatas frías", "Selfie stick"]),
}
P = [(sl, FIX.get(sl, (None,))[0] or n, c, co, st, (FIX[sl][1] if sl in FIX else sp), SEO[sl]["descripcion"], f)
     for (sl, n, c, co, st, sp, d, f) in P]
MARCA = {k: v["marca"] for k, v in SEO.items() if not k.startswith("_")}

ICONS = {
 "iluminacion": '<path d="M24 6v6M10 12l4 4M38 12l-4 4M6 26h6M36 26h6"/><path d="M16 30a8 8 0 1 1 16 0c0 3-2 4-2 7H18c0-3-2-4-2-7z"/><path d="M19 41h10"/>',
 "tripodes": '<rect x="17" y="6" width="14" height="9" rx="2"/><path d="M24 15v8M24 23 12 42M24 23l12 19M24 23v19"/>',
 "almacenamiento": '<rect x="6" y="16" width="36" height="16" rx="2"/><path d="M12 22h10v4H12zM28 21v6M32 21v6M36 21v6"/>',
 "audio": '<path d="M10 28v-4a14 14 0 0 1 28 0v4"/><rect x="6" y="28" width="8" height="12" rx="3"/><rect x="34" y="28" width="8" height="12" rx="3"/>',
 "teclados": '<rect x="4" y="14" width="40" height="20" rx="3"/><path d="M10 20h2M16 20h2M22 20h2M28 20h2M34 20h4M10 25h2M16 25h2M22 25h2M28 25h2M34 25h4M14 30h20"/>',
 "tabletas": '<rect x="5" y="11" width="32" height="24" rx="3"/><rect x="11" y="16" width="20" height="14" rx="1"/><path d="m42 8-9 22-2 4 4-2 9-22z"/>',
}
catname = dict(CATS)
e = html.escape
MARGIN = Decimal("0.30")  # precio de venta = costo del Excel + 30 %
def sale(cost):
    # redondeo hacia arriba al dólar entero (protege el margen)
    return (Decimal(cost) * (1 + MARGIN)).quantize(Decimal("1"), ROUND_CEILING)
def money(v):
    v = Decimal(v)
    return f"{int(v)}" if v == v.to_integral() else f"{v:.2f}".replace(".", ",")

BADGE_ICON = '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3 5 6v5c0 4.4 3 8.3 7 9.5 4-1.2 7-5.1 7-9.5V6z"/><path d="m9 12 2 2 4-4"/></svg>'

def badges(p):
    # Insignias basadas en datos reales del inventario (no se inventan atributos)
    out = [f'<span class="badge b-imp">{BADGE_ICON}Importado</span>']
    if p[7]: out.append('<span class="badge b-dest">Destacado</span>')
    if p[4] == 1: out.append('<span class="badge b-last">Última unidad</span>')
    return '<div class="badges">' + "".join(out) + "</div>"

IMG_DIR = os.path.join(os.path.dirname(os.path.abspath(__file__)), "..", "..", "web", "img")
def has_img(slug):
    return os.path.exists(os.path.join(IMG_DIR, slug + ".webp"))

def card(p, anchor=True, order=0, R=""):
    slug, name, cat, cost, stock, specs, desc, feat = p
    if has_img(slug):
        media = f'<img src="{R}img/{slug}.webp" alt="{e(name)}" width="800" height="800" loading="lazy" decoding="async">'
        thumb = f'<div class="thumb thumb-{cat} has-img">{badges(p)}{media}</div>'
    else:
        thumb = f'<div class="thumb thumb-{cat}" role="img" aria-label="{e(name)}">{badges(p)}<svg viewBox="0 0 48 48" aria-hidden="true">{ICONS[cat]}</svg><span class="ph">Foto pendiente</span></div>'
    price = money(sale(cost))
    chips = "".join(f"<li>{e(s)}</li>" for s in specs)
    return f'''<article class="card"{f' id="{slug}"' if anchor else ""} data-slug="{slug}" data-cat="{cat}" data-name="{e((name + " " + catname[cat] + " " + " ".join(specs)).lower())}" data-price="{sale(cost)}" data-stock="{stock}" data-feat="{1 if feat else 0}" data-order="{order}">
  {thumb}
  <div class="card-body">
    <p class="card-cat">{e(catname[cat])}</p>
    <h3><a href="{R}producto/{slug}/">{e(name)}</a></h3>
    <ul class="specs">{chips}</ul>
    <details><summary>Ver detalles</summary><p>{e(desc)}</p></details>
    <div class="card-foot">
      <div class="prices"><p class="price"><span>$</span>{price}</p><p class="price-alt" hidden></p></div>
      <p class="stock">{stock} {"disponible" if stock == 1 else "disponibles"}</p>
    </div>
    <button class="add" type="button" data-slug="{slug}">Agregar al carrito</button>
  </div>
</article>'''

featured = "\n".join(card(p, False) for p in P if p[7])
catalog = "\n".join(card(p, True, i, "../") for i, p in enumerate(P))
count = {k: sum(1 for p in P if p[2] == k) for k, _ in CATS}
cat_links = f'<li><button type="button" class="cat-link is-on" data-f="all" aria-pressed="true">Todas las categorías<span>{len(P)}</span></button></li>' + "".join(
    f'<li><button type="button" class="cat-link" data-f="{k}" aria-pressed="false">{e(v)}<span>{count[k]}</span></button></li>' for k, v in CATS)

# Estados y ciudades de Venezuela (ver "_fuente" en el archivo)
CIUDADES = json.load(open(os.path.join(os.path.dirname(__file__), "ve_ciudades.json"), encoding="utf-8"))["estados"]
CIUDADES_JS = json.dumps(CIUDADES, ensure_ascii=False, separators=(",", ":"))
PRODUCTS_JS = json.dumps({p[0]: {"n": p[1], "p": float(sale(p[3])), "s": p[4]} for p in P}, ensure_ascii=False)

IG_URL = "https://www.instagram.com/controlmasve/"
IG_ICON = '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3.5" y="3.5" width="17" height="17" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.2" cy="6.8" r=".9" class="dot"/></svg>'

STORE_LD = {"sameAs": [IG_URL], "@type": "Store", "@id": DOMAIN + "/#tienda", "name": STORE, "url": DOMAIN + "/", "logo": DOMAIN + "/logo.png", "image": DOMAIN + "/og.png", "telephone": "+58 412-778-2492",
     "address": {"@type": "PostalAddress", "addressLocality": CITY, "addressRegion": "Guárico", "addressCountry": "VE"},
     "openingHoursSpecification": [{"@type": "OpeningHoursSpecification", "dayOfWeek": ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday"], "opens": "08:00", "closes": "18:00"}],
     "priceRange": "$$", "currenciesAccepted": "USD, VES",
     "paymentAccepted": "Pago Móvil, transferencia bancaria, Binance", "areaServed": "VE"}
jsonld_home = json.dumps({"@context": "https://schema.org", "@graph": [STORE_LD]}, ensure_ascii=False)
jsonld_cat = json.dumps({
  "@context": "https://schema.org",
  "@graph": [
    {"@type": "BreadcrumbList", "itemListElement": [
      {"@type": "ListItem", "position": 1, "name": "Inicio", "item": DOMAIN + "/"},
      {"@type": "ListItem", "position": 2, "name": "Catálogo", "item": DOMAIN + "/catalogo/"}]},
    {"@type": "ItemList", "name": "Catálogo de productos", "numberOfItems": len(P), "itemListElement": [
      {"@type": "ListItem", "position": i + 1, "item": {
        "@type": "Product", "name": p[1], "description": p[6], "category": catname[p[2]],
        "url": f"{DOMAIN}/producto/{p[0]}/", "brand": {"@type": "Brand", "name": MARCA[p[0]]}, **({"image": f"{DOMAIN}/img/{p[0]}.webp"} if has_img(p[0]) else {}),
        "offers": {"@type": "Offer", "price": f"{sale(p[3]):.2f}", "priceCurrency": "USD",
                   "availability": "https://schema.org/InStock", "seller": {"@id": DOMAIN + "/#tienda"}}}} for i, p in enumerate(P)]}
  ]}, ensure_ascii=False)


CSS = open(os.path.join(os.path.dirname(__file__), "styles.css"), encoding="utf-8").read()
JS = open(os.path.join(os.path.dirname(__file__), "app.js"), encoding="utf-8").read().replace("__PRODUCTS__", PRODUCTS_JS).replace("__CIUDADES__", CIUDADES_JS).replace("__WA__", WA)
import hashlib
VER = hashlib.sha256((CSS + JS).encode()).hexdigest()[:8]

WA_ICON = '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm0 18.2a8.2 8.2 0 0 1-4.2-1.2l-.3-.2-3 .8.8-2.9-.2-.3A8.2 8.2 0 1 1 12 20.2zm4.5-6.1c-.2-.1-1.5-.7-1.7-.8s-.4-.1-.6.1-.7.8-.8 1-.3.2-.5.1a6.7 6.7 0 0 1-3.3-2.9c-.3-.4.3-.4.7-1.3a.5.5 0 0 0 0-.4l-.8-1.8c-.2-.5-.4-.4-.6-.4h-.5a1 1 0 0 0-.7.3 3 3 0 0 0-.9 2.2 5.2 5.2 0 0 0 1.1 2.7 11.8 11.8 0 0 0 4.5 4c1.7.7 2.3.8 3.2.6a2.7 2.7 0 0 0 1.8-1.3 2.2 2.2 0 0 0 .2-1.3c-.1-.1-.3-.2-.5-.3z"/></svg>'

LOGO_D = open(os.path.join(ROOT, "src", "brand", "logo-path.txt")).read().strip()
LOGO = f'<svg class="logo-svg" viewBox="0 0 644 327" aria-hidden="true" focusable="false"><path fill="currentColor" d="{LOGO_D}"/></svg>'

BENEFITS = '''<section class="benefits" aria-label="Beneficios"><div class="wrap ben-grid">
  <div><span class="ben-ico" aria-hidden="true"><svg viewBox="0 0 48 48"><path class="ln" d="M24 7c-9.4 0-17 6.8-17 15.2 0 4.6 2.3 8.7 5.9 11.5L11 41l8.1-4c1.6.4 3.2.6 4.9.6 9.4 0 17-6.8 17-15.4S33.4 7 24 7z"/><circle class="dot d1" cx="17" cy="22.5" r="2.4"/><circle class="dot d2" cx="24" cy="22.5" r="2.4"/><circle class="dot d3" cx="31" cy="22.5" r="2.4"/></svg></span><h2>Pedido por WhatsApp</h2><p>Sin registros ni formularios. Tu carrito llega como mensaje listo.</p></div>
  <div><span class="ben-ico" aria-hidden="true"><svg viewBox="0 0 48 48"><path class="ln" d="M5 42h38M5 6v36"/><rect class="bar b1" x="10" y="26" width="6" height="14" rx="1.5"/><rect class="bar b2" x="19" y="18" width="6" height="22" rx="1.5"/><rect class="bar b3" x="28" y="22" width="6" height="18" rx="1.5"/><rect class="bar b4" x="37" y="12" width="6" height="28" rx="1.5"/></svg></span><h2>Stock a la vista</h2><p>Cada producto muestra las unidades disponibles.</p></div>
  <div><span class="ben-ico" aria-hidden="true"><svg viewBox="0 0 48 48"><rect class="ln" x="5" y="11" width="38" height="26" rx="4"/><path class="ln" d="M5 18h38"/><rect class="chip" x="10" y="24" width="8" height="6" rx="1.5"/><path class="ln" d="M24 30h13"/><path class="swipe" d="M2 9v30"/></svg></span><h2>Pagos locales</h2><p>Pago Móvil, transferencia Banesco y Binance.</p></div>
  <div><span class="ben-ico" aria-hidden="true"><svg viewBox="0 0 48 48"><path class="ln" d="M18 33c0-4-5-6.5-5-13.5a11 11 0 0 1 22 0C35 26.5 30 29 30 33z"/><path class="ln" d="M19 38h10M21 42h6"/><path class="ray" d="M24 2v3M7 7l2 2M41 7l-2 2M2 20h3M43 20h3"/><path class="fil" d="M21 33v-7l3-3 3 3v7"/></svg></span><h2>Asesoría antes de comprar</h2><p>Te ayudamos a elegir la luz o el equipo adecuado.</p></div>
</div></section>'''

def promo(R):
    return f'''<div class="promo" id="promo" aria-label="Novedades"><div class="wrap promo-in">
  <p class="promo-item is-on"><span class="promo-tag">Nuevo</span><span>Equipo para creadores en {CITY}: luces, micrófonos DJI, teclados, SSD y más.</span><a class="promo-cta" href="{R}catalogo/">Ver catálogo</a></p>
  <p class="promo-item"><span class="promo-tag">Asesoría</span><span>¿No sabes qué luz elegir? Te asesoramos sin compromiso.</span><a class="promo-cta" href="https://wa.me/{WA}?text=Hola%2C%20quiero%20asesor%C3%ADa%20para%20elegir%20un%20equipo" target="_blank" rel="noopener">Pedir asesoría</a></p>
  <p class="promo-item"><span class="promo-tag">Stock</span><span>Unidades limitadas: varios productos tienen solo 1 disponible.</span><a class="promo-cta" href="{R}catalogo/?orden=stock">Ver disponibles</a></p>
  <p class="promo-item"><span class="promo-tag">Envíos</span><span>Delivery en {CITY} y envíos a toda Venezuela por Zoom, MRW y Tealca.</span><a class="promo-cta" href="https://wa.me/{WA}?text=Hola%2C%20quiero%20hacer%20un%20pedido" target="_blank" rel="noopener">Pedir por WhatsApp</a></p>
</div></div>'''

def header(R, here):
    cur = lambda k: ' aria-current="page"' if k == here else ""
    home = R or "./"
    return f'''<header class="top"><div class="wrap top-in">
  <a class="logo" href="{home}" aria-label="{STORE}, inicio">{LOGO}</a>
  <nav aria-label="Principal"><a href="{home}"{cur("inicio")}>Inicio</a><a href="{R}catalogo/"{cur("catalogo")}>Catálogo</a><a href="{R}#como-comprar">Cómo comprar</a><a href="{R}#contacto">Contacto</a></nav>
  <div class="cur" id="cur" role="group" aria-label="Moneda de los precios" hidden><button type="button" data-cur="usd" aria-pressed="true">$</button><button type="button" data-cur="bs" aria-pressed="false">Bs</button></div>
  <button class="cart-btn" type="button" id="open-cart" aria-label="Abrir carrito"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 4h2l2.4 11h11L21 7H6.2" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><circle cx="9" cy="19.5" r="1.5" fill="currentColor"/><circle cx="17" cy="19.5" r="1.5" fill="currentColor"/></svg><span class="count" id="cart-count">0</span></button>
  <button class="menu-btn" type="button" id="menu-btn" aria-expanded="false" aria-controls="mnav" aria-label="Abrir menú"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg></button>
</div>
<nav class="mnav" id="mnav" aria-label="Menú" hidden><div class="mnav-in">
  <a href="{home}"><span class="mi"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 11 12 4l8 7v8a1 1 0 0 1-1 1h-4v-6H9v6H5a1 1 0 0 1-1-1z"/></svg></span>Inicio</a>
  <a href="{R}catalogo/"><span class="mi"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="4" y="4" width="6.5" height="6.5" rx="1.5"/><rect x="13.5" y="4" width="6.5" height="6.5" rx="1.5"/><rect x="4" y="13.5" width="6.5" height="6.5" rx="1.5"/><rect x="13.5" y="13.5" width="6.5" height="6.5" rx="1.5"/></svg></span>Todo el catálogo</a>
  <p class="mnav-h">Categorías</p>
  {"".join(f'<a href="{R}catalogo/?cat={k}"><span class="mi"><svg viewBox="0 0 48 48" aria-hidden="true">{ICONS[k]}</svg></span>{e(v)}</a>' for k, v in CATS)}
  <p class="mnav-h">Ayuda</p>
  <a href="{R}#como-comprar"><span class="mi"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="8.5"/><path d="M9.6 9.4a2.5 2.5 0 1 1 3.4 2.3c-.6.3-1 .8-1 1.5v.6"/><circle cx="12" cy="16.8" r=".4"/></svg></span>Cómo comprar</a>
  <a href="{R}#contacto"><span class="mi"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21s-7-6.2-7-11.5a7 7 0 0 1 14 0C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></svg></span>Contacto y ubicación</a>
</div></nav></header>'''

def footer(R):
    home = R or "./"
    return f'''<footer class="foot"><div class="wrap foot-in">
  <div><a class="logo" href="{home}" aria-label="{STORE}, inicio">{LOGO}</a><p>Equipo para foto, video y creación de contenido.</p></div>
  <nav aria-label="Categorías"><p class="foot-h">Tienda</p><a href="{R}catalogo/">Todo el catálogo</a>{"".join(f'<a href="{R}catalogo/?cat={k}">{e(v)}</a>' for k, v in CATS)}</nav>
  <div><p class="foot-h">Contacto</p><p class="mono">{WA_TXT}</p><p>{CITY}, Guárico</p><p>{HOURS}</p><p>Precios en USD. Sujetos a confirmación de stock.</p><a class="ig" href="{IG_URL}" target="_blank" rel="noopener" aria-label="Instagram de CTRL+ (@controlmasve)">{IG_ICON}<span>@controlmasve</span></a></div>
  <nav aria-label="Información legal"><p class="foot-h">Legal</p><a href="{R}terminos/">Términos y condiciones</a><a href="{R}privacidad/">Política de privacidad</a><a href="{R}devoluciones/">Cambios, devoluciones y garantía</a></nav>
</div><div class="wrap copy">© <span data-anio>{ANIO}</span> {STORE}. Todos los derechos reservados.</div></footer>

<a class="wa-float" href="https://wa.me/{WA}" target="_blank" rel="noopener" aria-label="Escribir por WhatsApp">{WA_ICON}</a>

<nav class="tabbar" aria-label="Menú de la tienda">
  <a href="{home}" data-tab="inicio"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 11 12 4l8 7v8a1 1 0 0 1-1 1h-4v-6H9v6H5a1 1 0 0 1-1-1z"/></svg><span>Inicio</span></a>
  <a href="{R}catalogo/" data-tab="catalogo"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="4" y="4" width="6.5" height="6.5" rx="1.5"/><rect x="13.5" y="4" width="6.5" height="6.5" rx="1.5"/><rect x="4" y="13.5" width="6.5" height="6.5" rx="1.5"/><rect x="13.5" y="13.5" width="6.5" height="6.5" rx="1.5"/></svg><span>Catálogo</span></a>
  <button type="button" id="tab-cart" class="tab-cart" aria-label="Abrir carrito"><span class="tab-ico"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 4h2l2.4 11h11L21 7H6.2"/><circle cx="9" cy="19.5" r="1.4"/><circle cx="17" cy="19.5" r="1.4"/></svg><span class="count tab-count">0</span></span><span>Carrito</span></button>
  <a href="{R}#como-comprar" data-tab="como"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="8.5"/><path d="M9.6 9.4a2.5 2.5 0 1 1 3.4 2.3c-.6.3-1 .8-1 1.5v.6"/><circle cx="12" cy="16.8" r=".4"/></svg><span>Cómo comprar</span></a>
  <a href="https://wa.me/{WA}" target="_blank" rel="noopener" class="tab-wa">{WA_ICON}<span>WhatsApp</span></a>
</nav>'''

DRAWER = f'''<div class="scrim" id="scrim" hidden></div>
<aside class="drawer" id="drawer" aria-label="Tu carrito" aria-hidden="true">
  <div class="drawer-head"><h2>Tu carrito</h2><button type="button" class="x" id="close-cart" aria-label="Cerrar carrito">×</button></div>
  <ul class="lines" id="lines"></ul>
  <p class="empty" id="cart-empty">Tu carrito está vacío.</p>
  <div class="drawer-foot">
    <label for="c-name">Tu nombre (opcional)</label><input id="c-name" type="text" maxlength="60" autocomplete="name">
    <fieldset class="ship"><legend>Método de envío</legend>
      <label class="opt"><input type="radio" name="ship" value="retiro" checked><span>Retiro en tienda<small>San Juan de los Morros · lun a sáb 8am–6pm</small></span></label>
      <label class="opt"><input type="radio" name="ship" value="delivery"><span>Delivery en San Juan de los Morros<small>Te lo llevamos; coordinamos por WhatsApp</small></span></label>
      <label class="opt"><input type="radio" name="ship" value="nacional"><span>Envío nacional<small>A todo el país por Zoom, MRW o Tealca</small></span></label>
    </fieldset>
    <div class="ship-extra" id="ship-local" hidden>
      <label for="c-addr">Sector o dirección de entrega</label><input id="c-addr" type="text" maxlength="100" autocomplete="street-address" placeholder="Ej.: Urb. Los Samanes, calle 3">
      <p class="hint" id="addr-hint">Escribe el sector para finalizar el pedido.</p>
    </div>
    <div class="ship-extra" id="ship-extra" hidden>
      <p class="ship-h">Datos para la guía de envío</p>
      <label for="g-name">Nombre y apellido de quien recibe</label><input id="g-name" type="text" maxlength="80" autocomplete="name">
      <div class="two"><div><label for="g-ci">Cédula</label><input id="g-ci" type="text" maxlength="15" autocapitalize="characters" placeholder="V-12345678"></div>
      <div><label for="g-tel">Teléfono</label><input id="g-tel" type="tel" maxlength="20" autocomplete="tel" placeholder="0412-1234567"></div></div>
      <label for="g-mail">Correo electrónico</label><input id="g-mail" type="email" maxlength="120" autocomplete="email" placeholder="tucorreo@ejemplo.com">
      <div class="two"><div><label for="g-country">País</label><select id="g-country" autocomplete="country-name"><option>Venezuela</option></select></div>
      <div><label for="g-state">Estado</label><select id="g-state" autocomplete="address-level1"><option value="">Elige…</option>{"".join(f'<option>{e(x)}</option>' for x in CIUDADES)}</select></div></div>
      <label for="c-city">Ciudad</label><select id="c-city" autocomplete="address-level2" disabled><option value="">Elige primero el estado</option></select>
      <div id="city-otra-box" hidden><label for="c-city-otra">Escribe tu ciudad</label><input id="c-city-otra" type="text" maxlength="60" autocomplete="address-level2"></div>
      <label for="c-courier">Empresa de envío</label><select id="c-courier"><option>Zoom</option><option>MRW</option><option>Tealca</option></select>
      <label for="g-office">Sucursal de <span id="office-co">Zoom</span> donde quieres recibir</label><input id="g-office" type="text" maxlength="150" placeholder="Nombre o dirección de la oficina">
      <p class="hint">¿No sabes cuál? Búscala en el <a id="office-link" href="https://zoom.red/" target="_blank" rel="noopener">sitio oficial de Zoom ↗</a></p>
      <p class="hint" id="city-hint">Completa los datos de la guía para finalizar el pedido.</p>
    </div>
    <p class="total"><span>Total</span><strong id="total">$0</strong></p><small class="total-alt" id="total-alt" hidden></small>
    <a class="btn btn-wa btn-block" id="checkout" href="https://wa.me/{WA}" target="_blank" rel="noopener" aria-disabled="true">{WA_ICON}Finalizar por WhatsApp</a>
    <p class="note">Se abrirá WhatsApp con tu pedido. Los datos de pago se envían solo por ese chat.</p>
  </div>
</aside>'''

cat_tiles = "".join(f'''<a class="cat-tile" href="catalogo/?cat={k}"><svg viewBox="0 0 48 48" aria-hidden="true">{ICONS[k]}</svg><strong>{e(v)}</strong><span>{count[k]} {"producto" if count[k] == 1 else "productos"}</span></a>''' for k, v in CATS)

HOME = f'''<a class="skip" href="#destacados">Saltar a los productos</a>
{promo("")}
{header("", "inicio")}

<main id="inicio">
<section class="hero"><canvas class="hero-fx" id="hero-fx" aria-hidden="true"></canvas><div class="hero-floor" aria-hidden="true"></div><div class="scan" aria-hidden="true"></div><div class="wrap hero-in">
  <div class="hero-copy">
    <p class="eyebrow"><span class="prompt">&gt;</span> Importados · Foto y video · {CITY}<span class="caret" aria-hidden="true">_</span></p>
    <h1 class="glitch" data-text="Equipo para crear contenido, listo para entregar.">Equipo para crear contenido, <span class="neon">listo para entregar.</span></h1>
    <p class="lead">Luces NEEWER, micrófonos DJI, teclados AJAZZ, trípodes ULANZI, SSD y tabletas XP-PEN con stock disponible en {CITY}. Arma tu pedido y finalízalo por WhatsApp.</p>
    <div class="cta"><a class="btn btn-primary" href="catalogo/">Ver catálogo</a><a class="btn btn-ghost" href="https://wa.me/{WA}?text=Hola%2C%20quiero%20informaci%C3%B3n%20sobre%20sus%20productos" target="_blank" rel="noopener">{WA_ICON}Escríbenos</a></div>
  </div>
  <ul class="hero-stats" aria-label="Datos de la tienda">
    <li><strong data-count="{len(P)}">{len(P)}</strong><span>productos en catálogo</span></li>
    <li><strong data-count="{len(CATS)}">{len(CATS)}</strong><span>categorías</span></li>
    <li><strong data-count="3">3</strong><span>formas de pago</span></li>
  </ul>
</div></section>

{BENEFITS}

<section class="sec" id="destacados" aria-labelledby="h-dest"><div class="wrap">
  <div class="sec-head"><h2 id="h-dest">Los más buscados</h2><a href="catalogo/">Ver todo el catálogo</a></div>
  <div class="grid">{featured}</div>
</div></section>

<section class="sec sec-alt" id="categorias" aria-labelledby="h-cats"><div class="wrap">
  <div class="sec-head"><h2 id="h-cats">Explora por categoría</h2><a href="catalogo/">Ver los {len(P)} productos</a></div>
  <div class="cat-tiles">{cat_tiles}</div>
</div></section>

<section class="sec" id="como-comprar" aria-labelledby="h-how"><div class="wrap">
  <h2 id="h-how">Cómo comprar</h2>
  <ol class="steps">
    <li><strong>Agrega al carrito</strong><span>Elige productos y cantidades.</span></li>
    <li><strong>Envía tu pedido por WhatsApp</strong><span>El mensaje sale con el detalle y el total.</span></li>
    <li><strong>Paga y recibe</strong><span>Confirmamos stock, te enviamos los datos de pago y coordinamos la entrega.</span></li>
  </ol>
</div></section>

<section class="sec sec-contact" id="contacto" aria-labelledby="h-contact"><div class="wrap contact-in">
  <div><h2 id="h-contact">Contacto</h2>
    <p>WhatsApp: <strong class="mono">{WA_TXT}</strong></p>
    <p>Ubicación: <strong>{CITY}, Guárico</strong></p>
    <p>Horario: <strong>{HOURS}</strong></p>
    <p>Entregas: <strong>delivery en {CITY} y envíos nacionales (Zoom, MRW, Tealca)</strong></p>
  </div>
  <a class="btn btn-wa" href="https://wa.me/{WA}" target="_blank" rel="noopener">{WA_ICON}Hablar por WhatsApp</a>
</div></section>
</main>

{footer("")}

{DRAWER}'''

SEARCH_ICON = '<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/></svg>'
GRID_ICON = '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="4" y="4" width="6" height="6" rx="1.5"/><rect x="14" y="4" width="6" height="6" rx="1.5"/><rect x="4" y="14" width="6" height="6" rx="1.5"/><rect x="14" y="14" width="6" height="6" rx="1.5"/></svg>'

CATALOG = f'''<a class="skip" href="#catalog-grid">Saltar a los productos</a>
{promo("../")}
{header("../", "catalogo")}

<main id="inicio">
<section class="page-head"><div class="wrap">
  <nav class="crumbs" aria-label="Ruta"><a href="../">Inicio</a><span aria-hidden="true">/</span><span aria-current="page">Catálogo</span></nav>
  <h1>Catálogo de productos</h1>
  <label class="search-xl" for="q"><span class="sr">Buscar producto</span>{SEARCH_ICON}<input id="q" type="search" placeholder="Buscar por nombre, marca o categoría…" maxlength="60" autocomplete="off"></label>
</div></section>

<div class="wrap cat-layout">
  <aside class="cat-side" aria-labelledby="h-side">
    <button type="button" class="cat-toggle" id="cat-toggle" aria-expanded="false" aria-controls="cat-list">{GRID_ICON}<span>Categorías: <strong id="cat-current">Todas</strong></span></button>
    <h2 id="h-side">{GRID_ICON}Categorías</h2>
    <ul class="cat-list" id="cat-list">{cat_links}</ul>
  </aside>
  <section class="cat-main" aria-labelledby="h-results">
    <div class="toolbar">
      <p id="h-results" class="results" aria-live="polite"><strong id="n-results">{len(P)}</strong> <span id="t-results">resultados encontrados</span></p>
      <label class="sort" for="sort">Ordenar por:<select id="sort">
        <option value="relevancia">Relevancia</option>
        <option value="precio-asc">Precio: menor a mayor</option>
        <option value="precio-desc">Precio: mayor a menor</option>
        <option value="nombre">Nombre: A a Z</option>
        <option value="stock">Más unidades disponibles</option>
      </select></label>
    </div>
    <div class="grid" id="catalog-grid">{catalog}</div>
    <div class="empty-box" id="empty" hidden><p>No encontramos productos con esa búsqueda.</p><button type="button" class="btn btn-ghost" id="reset">Ver todo el catálogo</button></div>
  </section>
</div>
</main>

{footer("../")}

{DRAWER}'''

FONTS = '<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Orbitron:wght@600;800;900&family=Manrope:wght@400;600;700&family=JetBrains+Mono:wght@500&display=swap">'
DESC = f"Luces NEEWER, micrófonos DJI, teclados AJAZZ, SSD y tabletas XP-PEN en {CITY}, Guárico. Pide por WhatsApp; pago móvil y Binance."
TITLE = f"{STORE} | Equipo de foto y video en {CITY}"

# Versión desplegable (archivos separados, CSP estricta posible). R = ruta relativa a la raíz.
def page(path, R, title, desc, url, ld, body, robots="index, follow"):
    os.makedirs(os.path.dirname(path), exist_ok=True)
    open(path, "w", encoding="utf-8").write(f'''<!doctype html>
<html lang="es-VE">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>{e(title)}</title>
<meta name="description" content="{e(desc)}">
<link rel="canonical" href="{url}">
<meta name="robots" content="{robots}">
<meta name="theme-color" content="#7f55f5">
<meta property="og:type" content="website">
<meta property="og:locale" content="es_VE">
<meta property="og:site_name" content="{STORE}">
<meta property="og:title" content="{e(title)}">
<meta property="og:description" content="{e(desc)}">
<meta property="og:url" content="{url}">
<meta property="og:image" content="{DOMAIN}/og.png">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:image:alt" content="Logo de {STORE}">
<meta name="twitter:card" content="summary_large_image">
<link rel="icon" href="{R}favicon.svg" type="image/svg+xml">
<link rel="apple-touch-icon" href="{R}apple-touch-icon.png">
{FONTS}
<link rel="stylesheet" href="{R}styles.css?v={VER}">
<script type="application/ld+json">{ld}</script>
</head>
<body>
{body}
<script src="{R}app.js?v={VER}" defer></script>
</body>
</html>
''')

page(os.path.join(SITE, "index.html"), "", TITLE, DESC, DOMAIN + "/", jsonld_home, HOME)
CAT_TITLE = f"Catálogo de productos | {STORE} {CITY}"
CAT_DESC = f"Catálogo completo de {STORE}: {len(P)} productos de iluminación, audio, teclados, trípodes, almacenamiento y tabletas gráficas con precio y stock. Pedidos por WhatsApp, delivery en {CITY} y envíos nacionales."
page(os.path.join(SITE, "catalogo", "index.html"), "../", CAT_TITLE, CAT_DESC, DOMAIN + "/catalogo/", jsonld_cat, CATALOG)

# ---- Páginas legales ----
def pend(k, txt):
    v = LEGAL[k]
    return e(v) if v else f'<mark class="pend">[Pendiente: {txt}]</mark>'

def legal_page(slug, h1, desc, cuerpo):
    R = "../"
    body = f"""<a class="skip" href="#inicio">Saltar al contenido</a>
{promo(R)}
{header(R, "")}

<main id="inicio">
<section class="page-head"><div class="wrap">
  <nav class="crumbs" aria-label="Ruta"><a href="../">Inicio</a><span aria-hidden="true">/</span><span aria-current="page">{e(h1)}</span></nav>
  <h1>{e(h1)}</h1>
  <p class="legal-fecha">Última actualización: {LEGAL_FECHA}</p>
</div></section>
<article class="wrap legal">
{cuerpo}
</article>
</main>

{footer(R)}

{DRAWER}"""
    ld = json.dumps({"@context": "https://schema.org", "@type": "WebPage", "name": h1, "url": f"{DOMAIN}/{slug}/",
                     "isPartOf": {"@type": "WebSite", "name": STORE, "url": DOMAIN + "/"}}, ensure_ascii=False)
    page(os.path.join(SITE, slug, "index.html"), R, f"{h1} | {STORE}", desc, f"{DOMAIN}/{slug}/", ld, body,
         "index, follow" if LEGAL_LISTO else "noindex, follow")

TIT = pend('razon', 'nombre del titular')
WA_A = f'<a href="https://wa.me/{WA}" target="_blank" rel="noopener">WhatsApp {WA_TXT}</a>'

legal_page("terminos", "Términos y condiciones",
  f"Condiciones de compra en {STORE}: precios, pedidos por WhatsApp, pagos, retiro, delivery en {CITY} y envíos nacionales.",
f"""<p>Estos términos explican cómo funcionan las compras en {STORE} (controlinnovation.com). Al hacer un pedido aceptas estas condiciones.</p>
<h2>Quiénes somos</h2>
<p>{STORE} es una tienda de equipos para foto, video y creación de contenido ubicada en {CITY}, estado Guárico, Venezuela. Titular: {TIT}. Atención: {HOURS}, por {WA_A}.</p>
<h2>Precios</h2>
<ul><li>Los precios se publican en dólares estadounidenses (USD).</li>
<li>El monto en bolívares se calcula con la tasa oficial del Banco Central de Venezuela (BCV) vigente el día del pago. El valor en bolívares que ves en la página es referencial.</li>
<li>Precios y existencias pueden cambiar sin aviso. El precio válido es el que confirmamos por WhatsApp al aceptar tu pedido.</li></ul>
<h2>Cómo se hace un pedido</h2>
<ol><li>Agregas productos al carrito y lo envías por WhatsApp. Esto es una solicitud, todavía no es una compra.</li>
<li>Te confirmamos disponibilidad, precio total y forma de entrega.</li>
<li>El pedido queda firme cuando verificamos tu pago.</li></ol>
<h2>Pagos</h2>
<p>Aceptamos los métodos que te indiquemos al confirmar el pedido (por ejemplo, Pago Móvil o Binance). Los datos para pagar se envían solo por WhatsApp; nunca los publicamos en la página ni te pediremos claves o códigos de tu banco. Este sitio no procesa pagos ni guarda datos de tarjetas.</p>
<h2>Entregas</h2>
<ul><li><strong>Retiro o delivery</strong> en {CITY}, coordinado por WhatsApp.</li>
<li><strong>Envíos nacionales</strong> por Zoom, MRW o Tealca, después de verificar el pago. Te enviamos el número de guía para que hagas seguimiento. El costo y la modalidad del envío se informan al confirmar el pedido.</li>
<li>Revisa el paquete al recibirlo. Si llega dañado o abierto, déjalo registrado con la agencia y escríbenos el mismo día.</li></ul>
<h2>Cambios, devoluciones y garantía</h2>
<p>Se rigen por nuestra <a href="../devoluciones/">política de cambios, devoluciones y garantía</a>.</p>
<h2>Información de los productos</h2>
<p>Las descripciones y características provienen de la información publicada por cada fabricante. Las fotos son ilustrativas; colores y accesorios pueden variar levemente. Si tienes dudas antes de comprar, pregúntanos.</p>
<h2>Propiedad intelectual</h2>
<p>El nombre, el logo y el diseño de {STORE} nos pertenecen. Las marcas de los productos (NEEWER, ULANZI, DJI, AJAZZ, XP-PEN, Crucial, K&amp;F Concept, entre otras) son de sus respectivos dueños y se mencionan solo para identificar lo que vendemos.</p>
<h2>Ley aplicable</h2>
<p>Estos términos se rigen por las leyes de la República Bolivariana de Venezuela y no limitan los derechos que la ley te reconoce como consumidor.</p>
<h2>Cambios en estos términos</h2>
<p>Podemos actualizar esta página. La fecha de arriba indica la última versión; los pedidos ya confirmados se rigen por la versión vigente al momento de confirmarlos.</p>""")

legal_page("privacidad", "Política de privacidad",
  f"Qué datos personales recibe {STORE}, para qué los usa, con quién los comparte y cómo ejercer tus derechos.",
f"""<p>En {STORE} usamos tus datos solo para atender tu pedido. Aquí explicamos qué datos recibimos y qué hacemos con ellos.</p>
<h2>Responsable</h2>
<p>{TIT}, {CITY}, estado Guárico, Venezuela. Contacto: {WA_A}.</p>
<h2>Qué datos recibimos</h2>
<ul><li><strong>Lo que nos escribes por WhatsApp</strong>: nombre, teléfono, los productos que pides y los datos del comprobante de pago.</li>
<li><strong>Para envíos nacionales</strong>: nombre, cédula, teléfono, correo electrónico, estado, ciudad y la sucursal de la empresa de envíos donde quieres recibir, que se necesitan para la guía.</li></ul>
<p>Los datos que escribes en el carrito no se envían a nuestro servidor: la página los coloca en el mensaje de WhatsApp, y solo nos llegan si tú decides enviarlo. Esta página no tiene cuentas de usuario y no recibe datos de tarjetas.</p>
<h2>Dónde guardamos tus datos</h2>
<p>Cuando atendemos tu pedido, lo registramos en nuestro sistema interno de ventas: nombre, teléfono, cédula, correo, destino, productos y estado del pago. Ese sistema está alojado en nuestro proveedor de hosting y solo entran las personas que administran la tienda, con usuario y contraseña propios.</p>
<h2>Lo que se guarda en tu navegador</h2>
<p>El carrito y la moneda elegida ($ o Bs) se guardan solo en tu propio navegador (almacenamiento local) para que no se pierdan al cambiar de página. No los recibimos. No usamos cookies de publicidad ni herramientas de seguimiento.</p>
<p>Las tipografías de la página se cargan desde Google Fonts, por lo que tu navegador se conecta a servidores de Google al abrirla. La conversación de WhatsApp se rige además por las políticas de WhatsApp.</p>
<h2>Para qué usamos tus datos</h2>
<ul><li>Confirmar tu pedido, verificar el pago y entregarlo.</li>
<li>Generar la guía de envío y avisarte el número de seguimiento.</li>
<li>Escribirte al correo solo si hace falta para tu pedido (por ejemplo, si no logramos comunicarnos por WhatsApp).</li>
<li>Atender cambios, devoluciones y garantías.</li></ul>
<p>No vendemos ni alquilamos tus datos, y no te enviaremos publicidad si no la pides.</p>
<h2>Con quién los compartimos</h2>
<p>Solo con la empresa de envíos que elijas (Zoom, MRW o Tealca), con los datos necesarios para el despacho, o con una autoridad cuando la ley lo exija.</p>
<h2>Cuánto tiempo los guardamos</h2>
<p>El tiempo necesario para el pedido, su garantía y nuestras obligaciones contables y legales. Acceden a ellos únicamente las personas que administran la tienda, con usuario y contraseña propios.</p>
<h2>Tus derechos</h2>
<p>La Constitución de la República Bolivariana de Venezuela protege tu vida privada (artículo 60) y te permite conocer, actualizar, rectificar o pedir que se destruyan los datos que tengamos sobre ti (artículo 28). Para hacerlo, escríbenos por {WA_A}.</p>
<h2>Cambios en esta política</h2>
<p>Si cambia, actualizaremos esta página y su fecha.</p>""")

legal_page("devoluciones", "Cambios, devoluciones y garantía",
  f"Devoluciones solo por defecto de fábrica dentro de 24 horas y garantía de 15 días en {STORE}. Cómo hacer la solicitud.",
f"""<p>Revisamos cada equipo antes de entregarlo. Si llega con un defecto de fábrica, escríbenos y lo resolvemos.</p>
<h2>Devoluciones</h2>
<ul><li>Solo aceptamos devoluciones por <strong>defecto de fábrica</strong>.</li>
<li>Debes avisarnos dentro de {pend('plazo_dev', 'plazo')}.</li>
<li>No hacemos cambios ni devoluciones por gusto, por error al elegir el producto ni por cambio de opinión.</li></ul>
<h2>Garantía</h2>
<p>Los productos tienen garantía por defectos de fábrica durante {pend('garantia', 'tiempo de garantía')}.</p>
<h2>Qué no cubren la garantía ni las devoluciones</h2>
<ul><li>Golpes, caídas, rayas, roturas o rasgaduras.</li>
<li>Contacto con líquidos, humedad o arena.</li>
<li>Mal uso, conexión a un voltaje o cargador incorrecto, o reparaciones hechas por terceros.</li>
<li>Desgaste normal por el uso.</li></ul>
<h2>Condiciones</h2>
<ul><li>El producto debe venir completo, con su empaque original, manual y accesorios.</li>
<li>Indica tu número de pedido o el comprobante de compra.</li></ul>
<h2>Qué recibes</h2>
<p>{pend('solucion', 'qué recibe el cliente: cambio por el mismo producto, reparación o reembolso')}</p>
<h2>Costo del envío</h2>
<p>{pend('envio_dev', 'quién paga el envío')}</p>
<h2>Producto dañado en el envío</h2>
<p>Si el paquete llega golpeado o abierto, déjalo registrado con la agencia al recibirlo y escríbenos ese mismo día con fotos del paquete y del producto.</p>
<h2>Cómo hacer la solicitud</h2>
<p>La garantía la otorga {TIT}, titular de {STORE}, en {CITY}, estado Guárico. Se gestiona por WhatsApp y, si hace falta revisar el producto, nos lo envías o lo traes a {CITY}.</p>
<ol><li>Escríbenos por {WA_A} con tu nombre, el número de pedido y qué falla.</li>
<li>Envía fotos o un video corto donde se vea el defecto.</li>
<li>Revisamos el caso y te respondemos con los pasos a seguir.</li></ol>
<p>Esta garantía se ofrece conforme al artículo 8 de la Ley Orgánica de Precios Justos y no limita los derechos que te reconoce la legislación venezolana.</p>""")

LEGAL_SLUGS = ["terminos", "privacidad", "devoluciones"] if LEGAL_LISTO else []

# ---- Página 404 (se sirve desde cualquier ruta: enlaces absolutos) ----
NF_BODY = f"""{promo("/")}
{header("/", "")}

<main id="inicio" class="nf">
<div class="wrap nf-in">
  <p class="nf-term"><span class="prompt">&gt;</span> error_404: ruta no encontrada<span class="caret" aria-hidden="true">_</span></p>
  <p class="nf-code" data-t="404" aria-hidden="true">404</p>
  <h1>Ups, esta página se deshizo</h1>
  <p class="lead">El enlace está mal escrito o el producto ya no está disponible. Haz lo que haría cualquier creador:</p>
  <button type="button" class="nf-keys" id="nf-undo" aria-label="Deshacer: volver a la página anterior (Ctrl + Z)"><kbd class="key">Ctrl</kbd><span class="plus" aria-hidden="true">+</span><kbd class="key">Z</kbd></button>
  <p class="nf-hint">Toca las teclas o presiona <kbd>Ctrl</kbd> + <kbd>Z</kbd> para volver atrás.</p>
  <form class="nf-form" action="/catalogo/" method="get" role="search">
    <label class="search-xl" for="nf-q"><span class="sr">Buscar producto</span>{SEARCH_ICON}<input id="nf-q" name="q" type="search" placeholder="O busca por nombre, marca o categoría…" maxlength="60" autocomplete="off"></label>
    <button class="btn btn-primary" type="submit">Buscar</button>
  </form>
  <div class="nf-cats">{"".join(f'<a href="/catalogo/?cat={k}">{e(v)}</a>' for k, v in CATS)}</div>
  <p class="nf-links"><a class="btn btn-line" href="/">Ir al inicio</a> <a class="btn btn-wa" href="https://wa.me/{WA}?text=Hola%2C%20busco%20un%20producto" target="_blank" rel="noopener">Preguntar por WhatsApp</a></p>
</div>
</main>

{footer("/")}

{DRAWER}"""

# Ficha de producto en HTML estático: /producto/<slug>/index.html
# El panel la regenera (panel/app/fichas.php) cada vez que cambia algo; aquí se crea la primera versión.
_main = open(os.path.join(os.path.dirname(__file__), "producto.main.php"), encoding="utf-8").read()
_tmp = os.path.join(OUT, "producto.html")
page(_tmp, "/", "%%T%%", "%%D%%", "%%U%%", "%%LD%%",
     f'<a class="skip" href="#inicio">Saltar al producto</a>\n{promo("/")}\n{header("/", "catalogo")}\n%%MAIN%%\n{footer("/")}\n\n{DRAWER}')
_html = open(_tmp, encoding="utf-8").read()
_html = (_html.replace(f'<meta property="og:image" content="{DOMAIN}/og.png">', '<meta property="og:image" content="<?= e($img) ?>">')
              .replace('<meta property="og:image:width" content="1200">\n<meta property="og:image:height" content="630">\n', '')
              .replace(f'<meta property="og:image:alt" content="Logo de {STORE}">', '<meta property="og:image:alt" content="<?= e($p[\'nombre\']) ?>">\n<meta name="generator" content="ctrlp-ficha">')
              .replace('<meta property="og:type" content="website">', '<meta property="og:type" content="product">')
              .replace("%%T%%", "<?= e($titulo) ?>").replace("%%D%%", "<?= e($meta) ?>").replace("%%U%%", "<?= e($url) ?>")
              .replace("%%LD%%", "<?= $ldJson ?>").replace("%%MAIN%%", _main.rstrip()))
assert "%%" not in _html
PANEL_APP = os.path.join(ROOT, "panel", "app")
open(os.path.join(PANEL_APP, "ficha_plantilla.php"), "w", encoding="utf-8").write(
    "<?php /* Generado por src/tienda/build.py: no editar a mano. Variables: ver render_ficha() en fichas.php */ ?>\n" + _html)
open(os.path.join(PANEL_APP, "ve_ciudades.json"), "w", encoding="utf-8").write(CIUDADES_JS)
open(os.path.join(PANEL_APP, "ficha_base.json"), "w", encoding="utf-8").write(
    json.dumps({x[0]: {"c": x[2], "m": MARCA[x[0]], "s": x[5], "d": x[6]} for x in P}, ensure_ascii=False, indent=0))
# Primera versión estática de las 21 fichas (datos del catálogo; el panel las reemplaza al publicar)
import re, subprocess
SKU = dict((m[1], m[0]) for m in re.findall(r"\('(CP-\d+)', '([a-z0-9-]+)'", open(os.path.join(ROOT, "db", "seed_productos.sql"), encoding="utf-8").read()))
_rows = [{"sku": SKU.get(x[0], ""), "slug": x[0], "nombre": x[1], "categoria": catname[x[2]], "precio": float(sale(x[3])), "stock": x[4],
          "marca": MARCA[x[0]], "descripcion": x[6], "meta_descripcion": "",
          "fotos": [f"/img/{x[0]}.webp"] if has_img(x[0]) else []} for x in P]
subprocess.run(["php", os.path.join(PANEL_APP, "fichas_cli.php"), SITE], input=json.dumps(_rows, ensure_ascii=False).encode(), check=True)

# Textos SEO para la base del hosting: solo llena lo que esté vacío (no pisa lo editado en el panel)
def _sql(v):
    return "'" + v.replace("\\", "\\\\").replace("'", "''") + "'"
_upd = "\n".join(
    f"UPDATE productos SET descripcion = {_sql(SEO[x[0]]['descripcion'])} WHERE slug = {_sql(x[0])} AND (descripcion IS NULL OR descripcion = '');\n"
    f"UPDATE productos SET marca = {_sql(SEO[x[0]]['marca'])} WHERE slug = {_sql(x[0])} AND (marca IS NULL OR marca = '');" for x in P)
open(os.path.join(ROOT, "db", "migracion-2026-12-seo.sql"), "w", encoding="utf-8").write(f"""-- CTRL+ · Actualización 2 (dic-2026): descripción, marca y meta descripción por producto.
-- Importar UNA vez en phpMyAdmin (base del panel). Repetirla no daña nada:
-- solo agrega columnas que falten y llena textos vacíos; no pisa lo editado en el panel.
-- Textos: solo datos publicados por el fabricante (ver src/tienda/seo_productos.json).
SET NAMES utf8mb4;

SET @c := (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'productos' AND COLUMN_NAME = 'marca');
SET @s := IF(@c = 0, 'ALTER TABLE productos ADD COLUMN marca VARCHAR(60) NULL AFTER nombre', 'SELECT 1');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;

SET @c := (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'productos' AND COLUMN_NAME = 'descripcion');
SET @s := IF(@c = 0, 'ALTER TABLE productos ADD COLUMN descripcion TEXT NULL AFTER marca', 'SELECT 1');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;

SET @c := (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'productos' AND COLUMN_NAME = 'meta_descripcion');
SET @s := IF(@c = 0, 'ALTER TABLE productos ADD COLUMN meta_descripcion VARCHAR(170) NULL COMMENT ''Vacío = automática'' AFTER descripcion', 'SELECT 1');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;

-- Corrección de nombre según el fabricante (solo si sigue con el nombre anterior)
UPDATE productos SET nombre = 'Teclado mecánico retro AJAZZ AK992 98 % (gris)' WHERE slug = 'ajazz-ak992' AND nombre = 'Teclado mecánico retro AJAZZ AK992 100 % (gris)';

{_upd}
""")
open(os.path.join(SITE, "styles.css"), "w", encoding="utf-8").write(CSS)
open(os.path.join(SITE, "app.js"), "w", encoding="utf-8").write(JS)
# Favicon: logo blanco sobre cuadro morado; logo.svg suelto para otros usos
open(os.path.join(SITE, "favicon.svg"), "w").write(f'<svg xmlns="http://www.w3.org/2000/svg" viewBox="-40 -198 724 724"><rect x="-40" y="-198" width="724" height="724" rx="150" fill="#7f55f5"/><path fill="#fff" d="{LOGO_D}"/></svg>')
open(os.path.join(SITE, "logo.svg"), "w").write(f'<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 644 327"><title>{STORE}</title><path fill="#7f55f5" d="{LOGO_D}"/></svg>')
page(os.path.join(SITE, "404.html"), "/", f"Página no encontrada | {STORE}", "La página que buscas no existe.", DOMAIN + "/404.html", "{}", NF_BODY, "noindex")
open(os.path.join(SITE, "robots.txt"), "w").write(f"User-agent: *\nAllow: /\n\nSitemap: {DOMAIN}/sitemap.xml\n")
open(os.path.join(SITE, "sitemap.xml"), "w").write(f'<?xml version="1.0" encoding="UTF-8"?>\n<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">\n  <url><loc>{DOMAIN}/</loc><lastmod>2026-12-25</lastmod></url>\n  <url><loc>{DOMAIN}/catalogo/</loc><lastmod>2026-12-25</lastmod></url>\n' + "".join(f'  <url><loc>{DOMAIN}/{x}/</loc><lastmod>2026-12-25</lastmod></url>\n' for x in LEGAL_SLUGS) + "".join(f'  <url><loc>{DOMAIN}/producto/{x[0]}/</loc><lastmod>2026-12-25</lastmod></url>\n' for x in P) + '</urlset>\n')
# Cabeceras de seguridad (Cloudflare Pages y Netlify leen _headers)
open(os.path.join(SITE, "_headers"), "w").write("""/*
  Content-Security-Policy: default-src 'self'; script-src 'self'; style-src 'self' https://fonts.googleapis.com; font-src https://fonts.gstatic.com; img-src 'self' data:; connect-src 'self'; frame-ancestors 'none'; base-uri 'self'; form-action 'none'; object-src 'none'; upgrade-insecure-requests
  Strict-Transport-Security: max-age=31536000; includeSubDomains
  X-Content-Type-Options: nosniff
  X-Frame-Options: DENY
  Referrer-Policy: strict-origin-when-cross-origin
  Permissions-Policy: camera=(), microphone=(), geolocation=(), payment=()
""")

# Apache (HostGator y otros hostings compartidos con cPanel): HTTPS, cabeceras, caché y 404
if SSL:
    REDIRECTS = f"""  # www -> sin www y http -> https (dominio canónico {DOMAIN})
  RewriteCond %{{HTTP_HOST}} ^www\\. [NC,OR]
  RewriteCond %{{HTTPS}} !=on
  RewriteCond %{{HTTP:X-Forwarded-Proto}} !https
  RewriteRule ^ https://{HOST}%{{REQUEST_URI}} [L,R=301]
"""
    HSTS = '  Header always set Strict-Transport-Security "max-age=31536000"\n'
    UIR = "; upgrade-insecure-requests"
else:
    REDIRECTS = f"""  # Sin SSL todavía: solo www -> sin www, conservando http/https.
  # Cuando el candado funcione, sube la versión con SSL (fuerza HTTPS y HSTS).
  RewriteCond %{{HTTP_HOST}} ^www\\. [NC]
  RewriteRule ^ %{{REQUEST_SCHEME}}://{HOST}%{{REQUEST_URI}} [L,R=301]
"""
    HSTS = ""
    UIR = ""
open(os.path.join(SITE, ".htaccess"), "w").write("""Options -Indexes
ErrorDocument 404 /404.html
DirectoryIndex index.html

<IfModule mod_rewrite.c>
  RewriteEngine On
""" + REDIRECTS + """  # Bloquea archivos ocultos y de respaldo
  RewriteRule (^|/)\\.(?!well-known/) - [F]
  RewriteRule \\.(sql|bak|env|ini|log|py|md)$ - [F,NC]
</IfModule>

<IfModule mod_headers.c>
  Header always set Content-Security-Policy "default-src 'self'; script-src 'self'; style-src 'self' https://fonts.googleapis.com; font-src https://fonts.gstatic.com; img-src 'self' data:; connect-src 'self'; frame-ancestors 'none'; base-uri 'self'; form-action 'none'; object-src 'none'""" + UIR + """"
""" + HSTS + """  Header always set X-Content-Type-Options "nosniff"
  Header always set X-Frame-Options "DENY"
  Header always set Referrer-Policy "strict-origin-when-cross-origin"
  Header always set Permissions-Policy "camera=(), microphone=(), geolocation=(), payment=()"
  Header unset X-Powered-By
  <FilesMatch "\\.(css|js|svg|png|webp|woff2)$">
    Header set Cache-Control "public, max-age=604800"
  </FilesMatch>
  <FilesMatch "\\.(html|json|xml)$">
    Header set Cache-Control "no-cache"
  </FilesMatch>
</IfModule>

<IfModule mod_deflate.c>
  AddOutputFilterByType DEFLATE text/html text/css application/javascript image/svg+xml application/xml text/plain
</IfModule>
""")

# Vista previa para Artifact (todo en línea, sin <head>)
open(os.path.join(OUT, "preview.html"), "w", encoding="utf-8").write(f'''<title>Tienda CTRL+</title>
<meta name="claude:viewport-fit-sides" content="cover">
{FONTS}
<style>{CSS}</style>
{HOME}
<script>{JS}</script>
''')
print("ok", len(P))
