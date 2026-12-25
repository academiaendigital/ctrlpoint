<?php
/**
 * Ficha pública de producto: /producto/<slug>/ (regla en .htaccess).
 * Generado por src/tienda/build.py. Lee la base del panel sin sesión; nunca muestra costos ni márgenes.
 */
declare(strict_types=1);
define('SIN_SESION', true);
require __DIR__ . '/panel/app/bootstrap.php';

$BASE = json_decode(<<<'JSON'
{"ulanzi-mt-78-tripode": {"c": "tripodes", "m": "ULANZI", "s": ["Rótula 360°", "Control remoto", "2 zapatas frías", "Selfie stick"], "d": "Trípode ULANZI MT-78 de liberación rápida con rótula de bola (giro de 360° e inclinación de 180°), dos zapatas frías para luz o micrófono, soporte para teléfono y placa de liberación rápida de 1/4\". Incluye control remoto inalámbrico desmontable (más de 10 m de alcance) y se convierte en empuñadura, extensión o selfie stick. Base de aleación de aluminio."}, "kf-concept-sp25c": {"c": "iluminacion", "m": "K&F Concept", "s": ["25 W", "RGB", "20 gobos", "4000 lux"], "d": "Linterna de fotografía K&F Concept SP25C (KF34.063) de 25 W con 4 modos de color (blanco, amarillo, azul y rojo), CRI 96+ y hasta 4000 lux a 0,5 m. Zoom de haz de 10° a 60° y 20 gobos magnéticos para proyectar formas. Batería de 9000 mAh: hasta 70 min a 25 W o 180 min a 10 W; carga USB-C PD de 30 W. Pesa 700 g."}, "neewer-fl10": {"c": "iluminacion", "m": "NEEWER", "s": ["10 W", "Portátil"], "d": "Linterna de fotografía portátil NEEWER BASICS FL10 de 10 W con CRI 95+ y hasta 1620 lux a 0,5 m. Batería de 7500 mAh con hasta 180 min a máxima potencia y carga por USB-C. Incluye snoot de silicona, 20 filtros gobo, bolsa de terciopelo y cable USB-C. Mide 155 × 53,5 mm y pesa 416 g."}, "neewer-tl96-rgb": {"c": "iluminacion", "m": "NEEWER", "s": ["RGB", "Magnética", "De mano"], "d": "Varilla de luz RGB magnética NEEWER BASICS TL96RGB de 6 W con 96 LED, CRI 97+, temperatura de 2500 a 8500 K y color RGB de 0 a 360°. Hasta 800 lux a 0,5 m. Batería de 2500 mAh con unas 2 h al 100 % y carga USB-C. Pesa 134 g."}, "neewer-gc30c": {"c": "iluminacion", "m": "NEEWER", "s": ["30 W", "RGB", "Inflable"], "d": "Luz de relleno LED RGB inflable de mano NEEWER BASICS GC30C de 30 W y 90 cm. CRI 95, temperatura de 2700 a 6500 K, hasta 3000 lux a 0,5 m y 17 efectos de escena. Batería de 5000 mAh con 70 min al 100 %. Pesa 377 g e incluye base magnética, cable USB-C, inflador y bolsa."}, "neewer-sl30": {"c": "iluminacion", "m": "NEEWER", "s": ["LED"], "d": "Luz LED NEEWER SL30 para foto y video. Escríbenos por WhatsApp para confirmar especificaciones y disponibilidad."}, "neewer-gc21b": {"c": "iluminacion", "m": "NEEWER", "s": ["21 W", "Bicolor", "Inflable"], "d": "Luz de relleno LED bicolor inflable de mano NEEWER BASICS GC21B de 21 W, 90 cm inflada y 320 LED. CRI 95, temperatura de 2700 a 6500 K y hasta 1300 lux a 0,5 m. Batería de 2500 mAh con 50 min al 100 % y carga USB-C. Pesa 260 g e incluye base magnética, cable USB-C y bolsa."}, "neewer-gc10b": {"c": "iluminacion", "m": "NEEWER", "s": ["10 W"], "d": "Luz de relleno LED inflable de mano NEEWER BASICS GC10B, bicolor, de 10 W. Ligera y fácil de transportar para retrato, video y creación de contenido."}, "neewer-tl21c-rgb": {"c": "iluminacion", "m": "NEEWER", "s": ["RGB"], "d": "Varilla de luz RGB magnética NEEWER TL21C de 10 W con control desde app, 195 LED, CRI 95+, temperatura de 2500 a 8500 K y 17 efectos de escena. Hasta 730 lux a 0,5 m. Batería de 2550 mAh con 140 min al 100 % y carga rápida USB-C PD. Roscas de 1/4\" en ambos extremos; pesa 270 g."}, "neewer-rgb62": {"c": "iluminacion", "m": "NEEWER", "s": ["RGB", "Magnética", "Control por app"], "d": "Luz de video RGB magnética NEEWER RGB62 de 6 W con control por app vía Bluetooth, 61 LED, CRI 97+, temperatura de 2500 a 8500 K y color RGB de 0 a 360°. Hasta 800 lux a 0,5 m. Batería de 2000 mAh con 2,6 h al 100 %. Rosca de 1/4\" y zapata fría; pesa 110 g e incluye difusor."}, "crucial-p310-1tb": {"c": "almacenamiento", "m": "Crucial", "s": ["1 TB", "M.2 2230", "PCIe Gen4", "7100 MB/s"], "d": "SSD Crucial P310 de 1 TB (CT1000P310SSD2) en formato M.2 2230, PCIe 4.0 NVMe, con lectura secuencial de hasta 7100 MB/s y escritura de hasta 6000 MB/s. Formato pequeño usado en consolas portátiles como Steam Deck y ASUS ROG Ally y en algunas laptops. Garantía de fábrica de 5 años o hasta el TBW máximo."}, "ulanzi-ma55-carcasa-ssd": {"c": "almacenamiento", "m": "ULANZI", "s": ["USB-C 10 Gbps", "MagSafe", "2230/2242"], "d": "Carcasa magnética ULANZI MA55 (M097) para SSD M.2 NVMe 2230 y 2242 de hasta 2 TB, con transferencia de hasta 10 Gbps (USB 3.2 Gen 2). Cuerpo de aluminio con ventilador integrado, entrada de carga USB-C PD de hasta 100 W y tres puertos USB-C. Compatible con Windows, macOS, Linux, iOS e iPadOS. SSD no incluido."}, "xp-pen-deco-01-v3": {"c": "tabletas", "m": "XP-PEN", "s": ["XP-PEN", "Deco 01 V3"], "d": "Tableta gráfica XP-PEN Deco 01 V3 con área activa de 10 × 6,25 pulgadas, 16 384 niveles de presión, inclinación de 60° y resolución de 5080 LPI. Lápiz sin batería, 8 teclas de acceso rápido y conexión USB. Compatible con Windows, macOS, Android, ChromeOS y Linux."}, "xp-pen-deco-pro-mw-2": {"c": "tabletas", "m": "XP-PEN", "s": ["XP-PEN", "2.ª gen", "Deco Pro MW"], "d": "Tableta gráfica XP-PEN Deco Pro MW de 2.ª generación (MT0962B) con área de trabajo de 9 × 6 pulgadas, 16K niveles de presión, inclinación de 60° y 5080 LPI. Conexión Bluetooth 5.0 o por cable USB-C, batería de más de 10 h y lápiz X3 Pro. El control remoto inalámbrico se vende por separado."}, "combo-dji-mic-mini-2-cubierta": {"c": "audio", "m": "DJI", "s": ["2 TX + 1 RX", "Estuche de carga", "Cubierta multicolor"], "d": "Combo: micrófono inalámbrico DJI Mic Mini 2 (2 transmisores, 1 receptor y estuche de carga) más el kit de cubierta frontal magnética multicolor para cambiarle el color. Se vende solo en combo."}, "qkz-file-blanco": {"c": "audio", "m": "QKZ", "s": ["Con cable", "Micrófono", "HIFI"], "d": "Audífonos QKZ FiLe con cable y micrófono, para música, juegos y llamadas. Color blanco."}, "qkz-file-negro": {"c": "audio", "m": "QKZ", "s": ["Con cable", "Micrófono", "HIFI"], "d": "Audífonos QKZ FiLe con cable y micrófono, para música, juegos y llamadas. Color negro."}, "qkz-file-purpura": {"c": "audio", "m": "QKZ", "s": ["Con cable", "Micrófono", "HIFI"], "d": "Audífonos QKZ FiLe con cable y micrófono, para música, juegos y llamadas. Color púrpura."}, "ajazz-nk61": {"c": "teclados", "m": "AJAZZ", "s": ["60 %", "Mecánico", "LED"], "d": "Teclado mecánico compacto AJAZZ NK61 al 60 % con iluminación LED. Color negro."}, "ajazz-ak820": {"c": "teclados", "m": "AJAZZ", "s": ["75 %", "Mecánico", "Gaming"], "d": "Teclado mecánico gaming AJAZZ AK820 en formato 75 %. Color negro."}, "ajazz-ak992": {"c": "teclados", "m": "AJAZZ", "s": ["98 %", "Mecánico", "Retro", "Con cable"], "d": "Teclado mecánico retro AJAZZ AK992 con distribución al 98 % (99 teclas y perilla), montaje gasket, interruptores intercambiables en caliente (hot-swap) y N-key rollover. Conexión por cable USB-C de 1,6 m y retroiluminación de un color. Compatible con Windows y macOS. Color gris."}}
JSON, true);
$DOM = 'https://controlinnovation.com';
$WA = '584127782492';

$slug = is_string($_GET['s'] ?? null) ? $_GET['s'] : '';
$p = null;
if (preg_match('/^[a-z0-9-]{1,80}$/', $slug)) {
    $cols = seo_disponible() ? ', p.marca, p.descripcion, p.meta_descripcion' : '';
    $p = q("SELECT p.id, p.sku, p.slug, p.nombre, p.costo_usd, p.margen, p.stock, c.nombre AS categoria$cols
            FROM productos p JOIN categorias c ON c.id = p.categoria_id WHERE p.slug = ? AND p.activo = 1", [$slug])->fetch() ?: null;
}
if (!$p) {
    http_response_code(404);
    header('Cache-Control: no-cache');
    readfile(__DIR__ . '/404.html');
    exit;
}

$b = $BASE[$slug] ?? [];
$precio = precio_venta($p['costo_usd'], $p['margen']);
$stock = (int) $p['stock'];
$marca = trim((string) ($p['marca'] ?? '')) ?: ($b['m'] ?? '');
$desc = trim((string) ($p['descripcion'] ?? '')) ?: ($b['d'] ?? '');
$meta = meta_de(['nombre' => $p['nombre'], 'descripcion' => $desc, 'meta_descripcion' => $p['meta_descripcion'] ?? ''], $precio);
$url = $DOM . '/producto/' . $slug . '/';
$titulo = $p['nombre'] . ' | CTRL+';
$catKey = $b['c'] ?? '';
$money = fn (float $n) => fmod($n, 1.0) == 0.0 ? (string) (int) $n : number_format($n, 2, ',', '');

// Fotos: las subidas en el panel; si no hay, la de la tienda
$fotos = [];
foreach (fotos_de((int) $p['id']) as $f) $fotos[] = '/fotos/' . $f['archivo'];
if (!$fotos && is_file(__DIR__ . '/img/' . $slug . '.webp')) $fotos[] = '/img/' . $slug . '.webp';
$img = $fotos ? $DOM . $fotos[0] : $DOM . '/og.png';

$ld = ['@context' => 'https://schema.org', '@graph' => [
    ['@type' => 'BreadcrumbList', 'itemListElement' => [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Inicio', 'item' => $DOM . '/'],
        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Catálogo', 'item' => $DOM . '/catalogo/'],
        ['@type' => 'ListItem', 'position' => 3, 'name' => $p['nombre'], 'item' => $url]]],
    array_filter(['@type' => 'Product', 'name' => $p['nombre'], 'description' => $desc ?: $meta, 'sku' => $p['sku'],
        'category' => $p['categoria'], 'url' => $url,
        'image' => array_map(fn ($f) => $DOM . $f, $fotos) ?: null,
        'brand' => $marca !== '' ? ['@type' => 'Brand', 'name' => $marca] : null,
        'offers' => ['@type' => 'Offer', 'price' => number_format($precio, 2, '.', ''), 'priceCurrency' => 'USD', 'url' => $url,
            'availability' => $stock > 0 ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
            'itemCondition' => 'https://schema.org/NewCondition', 'seller' => ['@id' => $DOM . '/#tienda']]]),
]];
$ldJson = json_encode($ld, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP);

// Cabeceras de la tienda (el panel manda noindex y una CSP más estricta: aquí no aplican)
foreach (['X-Robots-Tag', 'Content-Security-Policy', 'Referrer-Policy', 'Cache-Control'] as $h) header_remove($h);
header("Content-Security-Policy: default-src 'self'; script-src 'self'; style-src 'self' https://fonts.googleapis.com; font-src https://fonts.gstatic.com; img-src 'self' data:; connect-src 'self'; frame-ancestors 'none'; base-uri 'self'; form-action 'none'; object-src 'none'");
header('Referrer-Policy: strict-origin-when-cross-origin');
header('Cache-Control: public, max-age=300');
header('Content-Type: text/html; charset=utf-8');
?>
<!doctype html>
<html lang="es-VE">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title><?= e($titulo) ?></title>
<meta name="description" content="<?= e($meta) ?>">
<link rel="canonical" href="<?= e($url) ?>">
<meta name="robots" content="index, follow">
<meta name="theme-color" content="#7f55f5">
<meta property="og:type" content="product">
<meta property="og:locale" content="es_VE">
<meta property="og:site_name" content="CTRL+">
<meta property="og:title" content="<?= e($titulo) ?>">
<meta property="og:description" content="<?= e($meta) ?>">
<meta property="og:url" content="<?= e($url) ?>">
<meta property="og:image" content="<?= e($img) ?>">
<meta property="og:image:alt" content="<?= e($p['nombre']) ?>">
<meta name="twitter:card" content="summary_large_image">
<link rel="icon" href="/favicon.svg" type="image/svg+xml">
<link rel="apple-touch-icon" href="/apple-touch-icon.png">
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Orbitron:wght@600;800;900&family=Manrope:wght@400;600;700&family=JetBrains+Mono:wght@500&display=swap">
<link rel="stylesheet" href="/styles.css?v=02819d15">
<script type="application/ld+json"><?= $ldJson ?></script>
</head>
<body>
<a class="skip" href="#inicio">Saltar al producto</a>
<div class="promo" id="promo" aria-label="Novedades"><div class="wrap promo-in">
  <p class="promo-item is-on"><span class="promo-tag">Nuevo</span><span>Equipo para creadores en San Juan de los Morros: luces, micrófonos DJI, teclados, SSD y más.</span><a class="promo-cta" href="/catalogo/">Ver catálogo</a></p>
  <p class="promo-item"><span class="promo-tag">Asesoría</span><span>¿No sabes qué luz elegir? Te asesoramos sin compromiso.</span><a class="promo-cta" href="https://wa.me/584127782492?text=Hola%2C%20quiero%20asesor%C3%ADa%20para%20elegir%20un%20equipo" target="_blank" rel="noopener">Pedir asesoría</a></p>
  <p class="promo-item"><span class="promo-tag">Stock</span><span>Unidades limitadas: varios productos tienen solo 1 disponible.</span><a class="promo-cta" href="/catalogo/?orden=stock">Ver disponibles</a></p>
  <p class="promo-item"><span class="promo-tag">Envíos</span><span>Delivery en San Juan de los Morros y envíos a toda Venezuela por Zoom, MRW y Tealca.</span><a class="promo-cta" href="https://wa.me/584127782492?text=Hola%2C%20quiero%20hacer%20un%20pedido" target="_blank" rel="noopener">Pedir por WhatsApp</a></p>
</div></div>
<header class="top"><div class="wrap top-in">
  <a class="logo" href="/" aria-label="CTRL+, inicio"><svg class="logo-svg" viewBox="0 0 644 327" aria-hidden="true" focusable="false"><path fill="currentColor" d="M350.6 324.5C342.8 321.7 328.5 309.7 325.1 303C322.1 297.3 321.9 293.4 323 269.1C324.1 244.5 323.6 237.8 320.2 231.1C317.7 226.3 312.7 223 307.9 223C305.7 223 303.9 223.1 303.8 223.2C303.7 223.4 303.4 241.8 303.1 264.2L302.5 304.8L300.1 307.4C298.4 309.2 296.6 310 294.4 310C292.7 310 286.1 310.9 279.9 312C266.4 314.3 258.2 314.5 253.5 312.6C247.6 310.1 247.5 309.5 248.7 249.2C249.3 218.1 249.4 186.7 249 174.5C248.5 162.9 248.1 134.4 248.1 111C248.1 87.6 247.5 59.3 246.8 48.2C245.8 30.6 245.8 27.5 247.1 25.2C249.1 21.5 253.8 19.1 261.2 17.9C264.6 17.4 272.2 15.4 278 13.6C296.3 7.7 318.9 3.2 338 1.6C362.5 -0.5 369.2 1.1 373.8 10L376.1 14.5L375.7 62C375.4 88.1 374.5 123 373.5 139.5C371.4 178.3 371.2 178.8 350.9 195.1C346 199.1 342 202.7 342 203C342 203.8 349.4 207.1 355.5 209C362.6 211.2 374.9 218.1 377.9 221.6C382.5 226.8 384 233.4 384 248.1C384 255.1 384.4 262 385 263.4C386.9 268.4 390.8 269.3 408 268.7C416.5 268.4 429.8 267.3 437.5 266.1C470.5 261.4 486.9 260 489.6 261.8C492 263.4 493.2 267.6 493.7 276.3C494.3 287.1 493 295.5 489.4 302.8C485.8 310.2 483.7 311.1 465.6 312.1C442.5 313.5 412.4 317.5 395 321.6C386.8 323.6 367.3 326 360 325.9C357 325.9 352.8 325.3 350.6 324.5ZM37.5 322.5C25.4 320 15.7 317.2 13.1 315.2C6.1 310.2 4.1 298.7 4 264.5C4 253.5 3.1 229.2 2 210.5C-0.9 160.6 -0.5 139 3.6 126.7C6.9 116.9 19.6 107.5 37.5 101.6C48.1 98.2 64.9 94.9 75 94.3C87.5 93.6 95 95.3 100.4 100C106.3 105.3 107.1 108.9 108.1 134.3C108.6 146.8 109.5 159.9 110.1 163.3C113.9 185 112.2 187.9 93.4 191.5C82.5 193.6 76.8 193.4 73.8 191C71.4 189.2 71.3 188.4 70.8 176.7C70 159.7 68.8 158 59.4 160C50.4 161.9 46.3 163.9 45 166.9C42.5 173 44.4 263.1 47.2 268.4C48.1 270 49 270.2 54.8 269.7C58.5 269.3 63.4 268 65.9 266.8C71.7 263.9 72.1 262.3 71.7 239.4C71.6 226.8 71.8 221.9 72.8 220.8C74.4 218.8 98.3 215.5 104 216.5C106.2 216.9 109 218 110.2 219C112.5 220.8 112.5 221.2 113.3 255.7C113.7 274.8 114.2 292.5 114.3 294.9C114.4 298.8 114 299.6 110.7 302.5C105.1 307.4 89.9 314.4 75 319C59.4 323.8 49 324.8 37.5 322.5ZM144 315.8C142.6 315.1 140.6 312.7 139.5 310.5C137.5 306.6 137.5 304.4 137.4 196.5C137.3 96.1 137.2 86 135.6 80.5C133.5 73 130.8 70 126.2 70C124.4 70 114.2 71.1 103.7 72.5C46.7 79.7 11.4 80.1 5.9 73.3C3.7 70.7 4 39.3 6.3 31.6C8.8 23.6 11.2 21.5 19.3 20.1C29.2 18.4 56.7 15.4 90 12.4C120 9.7 146.1 9.1 204.7 9.8C224.7 10 224.9 10 227.9 12.6C231.7 15.8 232.6 19.2 234 35.8C235.3 50.7 234.3 60.5 231 67.1C227.7 73.6 220.9 76.6 207.7 77.5C195.6 78.4 195.3 78.5 193.8 82.7C192.1 87.5 192.1 181.3 193.8 253C195.1 308.7 195.6 305.4 185.9 310.3C176.8 314.9 149.3 318.6 144 315.8ZM409.6 247.5C404.4 245.7 400.5 241.7 399 236.7C397.4 231.4 396.5 25.5 398.1 20.4C399.5 15.8 402.4 13.8 414.1 9.2C431.1 2.5 438.4 3.4 442.1 12.5C443.9 17.1 444.2 39.1 443.2 104C442.5 154.5 442.6 163.9 443.8 165.9C445.2 168.2 445.5 168.3 454.5 167.7C462.9 167.2 464.5 166.8 472.7 162.6C488.8 154.4 492.5 156.5 494.9 174.7C497.1 190.9 498 207.5 496.9 211.6C495.2 218.1 482.5 229.6 470.9 235.2C448 246.4 421.4 251.7 409.6 247.5ZM564.3 226C562.5 224.9 560.8 223 560.5 221.8C560 219.7 557 197.5 557 195.8C557 195.4 556.3 194.4 555.4 193.6C553.3 191.4 537.4 191.4 526 193.6C515.3 195.6 512.7 194.8 510 188.7C507.7 183.5 505.6 167.3 506.4 161.5C507.8 152.6 513.8 149.7 537.8 146.6C552.3 144.7 552 145.2 552 125.4C552 102.5 553.7 100 569.7 100C588.8 100 593.1 105.1 591.1 125.3C590 137.1 590.7 140.1 595 142.2C599.2 144.3 603.4 144.4 619.8 142.8C631.2 141.7 632.3 141.7 635.6 143.5C637.5 144.5 640 146.9 641.2 148.8C643 151.8 643.2 153.1 642.6 160.8C641.8 170.8 638.8 180.9 635.8 183.6C634 185.3 632 185.5 618.6 185.5C600.5 185.6 600.6 185.6 598.6 187.6C597.3 188.9 597 191.9 597 204.3C597 221.3 596.4 223.6 591 226.2C585.8 228.9 568.7 228.7 564.3 226ZM312.7 162.5C315.5 161.2 318.4 159.2 319.1 157.9C319.9 156.2 320.4 145.8 320.7 121.5C321.3 81.9 321.9 84.3 311.6 85.3C303 86.1 298.6 88.1 297.2 91.6C296.5 93.4 296 107.2 295.7 128.8C295.2 168 295 166.7 302.9 165.5C305.4 165.2 309.8 163.8 312.7 162.5Z"/></svg></a>
  <nav aria-label="Principal"><a href="/">Inicio</a><a href="/catalogo/" aria-current="page">Catálogo</a><a href="/#como-comprar">Cómo comprar</a><a href="/#contacto">Contacto</a></nav>
  <div class="cur" id="cur" role="group" aria-label="Moneda de los precios" hidden><button type="button" data-cur="usd" aria-pressed="true">$</button><button type="button" data-cur="bs" aria-pressed="false">Bs</button></div>
  <button class="cart-btn" type="button" id="open-cart" aria-label="Abrir carrito"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 4h2l2.4 11h11L21 7H6.2" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><circle cx="9" cy="19.5" r="1.5" fill="currentColor"/><circle cx="17" cy="19.5" r="1.5" fill="currentColor"/></svg><span class="count" id="cart-count">0</span></button>
</div></header>
<main id="inicio"><div class="wrap ficha-wrap">
  <nav class="crumbs" aria-label="Ruta"><a href="/">Inicio</a><span aria-hidden="true">/</span><a href="/catalogo/">Catálogo</a><span aria-hidden="true">/</span><?php if ($catKey): ?><a href="/catalogo/?cat=<?= e($catKey) ?>"><?= e($p['categoria']) ?></a><?php else: ?><span><?= e($p['categoria']) ?></span><?php endif; ?><span aria-hidden="true">/</span><span aria-current="page"><?= e($p['nombre']) ?></span></nav>
  <article class="card ficha" id="<?= e($slug) ?>" data-slug="<?= e($slug) ?>" data-cat="<?= e($catKey) ?>" data-name="<?= e(mb_strtolower($p['nombre'])) ?>" data-price="<?= e((string) $precio) ?>" data-stock="<?= $stock ?>" data-feat="0" data-order="0">
    <?php if ($fotos): ?>
    <div class="thumb thumb-<?= e($catKey) ?> has-img"><img src="<?= e($fotos[0]) ?>" alt="<?= e($p['nombre']) ?>" width="800" height="800" decoding="async" fetchpriority="high"></div>
    <?php else: ?>
    <div class="thumb thumb-<?= e($catKey) ?>" role="img" aria-label="<?= e($p['nombre']) ?>"><span class="ph">Foto pendiente</span></div>
    <?php endif; ?>
    <div class="card-body">
      <p class="card-cat"><?= e($p['categoria']) ?><?= $marca !== '' ? ' · ' . e($marca) : '' ?></p>
      <h1><?= e($p['nombre']) ?></h1>
      <?php if (!empty($b['s'])): ?><ul class="specs"><?php foreach ($b['s'] as $s): ?><li><?= e($s) ?></li><?php endforeach; ?></ul><?php endif; ?>
      <?php if ($desc !== ''): ?><div class="ficha-desc"><?php foreach (preg_split('/\R{2,}/u', $desc) as $par): ?><p><?= nl2br(e($par)) ?></p><?php endforeach; ?></div><?php endif; ?>
      <div class="card-foot">
        <div class="prices"><p class="price"><span>$</span><?= $money($precio) ?></p><p class="price-alt" hidden></p></div>
        <p class="stock"><?= $stock > 0 ? $stock . ($stock === 1 ? ' disponible' : ' disponibles') : 'Agotado' ?></p>
      </div>
      <button class="add" type="button" data-slug="<?= e($slug) ?>"<?= $stock > 0 ? '' : ' disabled' ?>><?= $stock > 0 ? 'Agregar al carrito' : 'Agotado' ?></button>
      <a class="btn btn-wa btn-block" href="https://wa.me/<?= $WA ?>?text=<?= rawurlencode('Hola, quiero información sobre: ' . $p['nombre']) ?>" target="_blank" rel="noopener">Preguntar por WhatsApp</a>
      <p class="ficha-nota">SKU <?= e($p['sku']) ?> · Precio en USD; en bolívares a tasa BCV. Delivery en San Juan de los Morros y envíos a toda Venezuela.</p>
    </div>
  </article>
</div></main>
<footer class="foot"><div class="wrap foot-in">
  <div><a class="logo" href="/" aria-label="CTRL+, inicio"><svg class="logo-svg" viewBox="0 0 644 327" aria-hidden="true" focusable="false"><path fill="currentColor" d="M350.6 324.5C342.8 321.7 328.5 309.7 325.1 303C322.1 297.3 321.9 293.4 323 269.1C324.1 244.5 323.6 237.8 320.2 231.1C317.7 226.3 312.7 223 307.9 223C305.7 223 303.9 223.1 303.8 223.2C303.7 223.4 303.4 241.8 303.1 264.2L302.5 304.8L300.1 307.4C298.4 309.2 296.6 310 294.4 310C292.7 310 286.1 310.9 279.9 312C266.4 314.3 258.2 314.5 253.5 312.6C247.6 310.1 247.5 309.5 248.7 249.2C249.3 218.1 249.4 186.7 249 174.5C248.5 162.9 248.1 134.4 248.1 111C248.1 87.6 247.5 59.3 246.8 48.2C245.8 30.6 245.8 27.5 247.1 25.2C249.1 21.5 253.8 19.1 261.2 17.9C264.6 17.4 272.2 15.4 278 13.6C296.3 7.7 318.9 3.2 338 1.6C362.5 -0.5 369.2 1.1 373.8 10L376.1 14.5L375.7 62C375.4 88.1 374.5 123 373.5 139.5C371.4 178.3 371.2 178.8 350.9 195.1C346 199.1 342 202.7 342 203C342 203.8 349.4 207.1 355.5 209C362.6 211.2 374.9 218.1 377.9 221.6C382.5 226.8 384 233.4 384 248.1C384 255.1 384.4 262 385 263.4C386.9 268.4 390.8 269.3 408 268.7C416.5 268.4 429.8 267.3 437.5 266.1C470.5 261.4 486.9 260 489.6 261.8C492 263.4 493.2 267.6 493.7 276.3C494.3 287.1 493 295.5 489.4 302.8C485.8 310.2 483.7 311.1 465.6 312.1C442.5 313.5 412.4 317.5 395 321.6C386.8 323.6 367.3 326 360 325.9C357 325.9 352.8 325.3 350.6 324.5ZM37.5 322.5C25.4 320 15.7 317.2 13.1 315.2C6.1 310.2 4.1 298.7 4 264.5C4 253.5 3.1 229.2 2 210.5C-0.9 160.6 -0.5 139 3.6 126.7C6.9 116.9 19.6 107.5 37.5 101.6C48.1 98.2 64.9 94.9 75 94.3C87.5 93.6 95 95.3 100.4 100C106.3 105.3 107.1 108.9 108.1 134.3C108.6 146.8 109.5 159.9 110.1 163.3C113.9 185 112.2 187.9 93.4 191.5C82.5 193.6 76.8 193.4 73.8 191C71.4 189.2 71.3 188.4 70.8 176.7C70 159.7 68.8 158 59.4 160C50.4 161.9 46.3 163.9 45 166.9C42.5 173 44.4 263.1 47.2 268.4C48.1 270 49 270.2 54.8 269.7C58.5 269.3 63.4 268 65.9 266.8C71.7 263.9 72.1 262.3 71.7 239.4C71.6 226.8 71.8 221.9 72.8 220.8C74.4 218.8 98.3 215.5 104 216.5C106.2 216.9 109 218 110.2 219C112.5 220.8 112.5 221.2 113.3 255.7C113.7 274.8 114.2 292.5 114.3 294.9C114.4 298.8 114 299.6 110.7 302.5C105.1 307.4 89.9 314.4 75 319C59.4 323.8 49 324.8 37.5 322.5ZM144 315.8C142.6 315.1 140.6 312.7 139.5 310.5C137.5 306.6 137.5 304.4 137.4 196.5C137.3 96.1 137.2 86 135.6 80.5C133.5 73 130.8 70 126.2 70C124.4 70 114.2 71.1 103.7 72.5C46.7 79.7 11.4 80.1 5.9 73.3C3.7 70.7 4 39.3 6.3 31.6C8.8 23.6 11.2 21.5 19.3 20.1C29.2 18.4 56.7 15.4 90 12.4C120 9.7 146.1 9.1 204.7 9.8C224.7 10 224.9 10 227.9 12.6C231.7 15.8 232.6 19.2 234 35.8C235.3 50.7 234.3 60.5 231 67.1C227.7 73.6 220.9 76.6 207.7 77.5C195.6 78.4 195.3 78.5 193.8 82.7C192.1 87.5 192.1 181.3 193.8 253C195.1 308.7 195.6 305.4 185.9 310.3C176.8 314.9 149.3 318.6 144 315.8ZM409.6 247.5C404.4 245.7 400.5 241.7 399 236.7C397.4 231.4 396.5 25.5 398.1 20.4C399.5 15.8 402.4 13.8 414.1 9.2C431.1 2.5 438.4 3.4 442.1 12.5C443.9 17.1 444.2 39.1 443.2 104C442.5 154.5 442.6 163.9 443.8 165.9C445.2 168.2 445.5 168.3 454.5 167.7C462.9 167.2 464.5 166.8 472.7 162.6C488.8 154.4 492.5 156.5 494.9 174.7C497.1 190.9 498 207.5 496.9 211.6C495.2 218.1 482.5 229.6 470.9 235.2C448 246.4 421.4 251.7 409.6 247.5ZM564.3 226C562.5 224.9 560.8 223 560.5 221.8C560 219.7 557 197.5 557 195.8C557 195.4 556.3 194.4 555.4 193.6C553.3 191.4 537.4 191.4 526 193.6C515.3 195.6 512.7 194.8 510 188.7C507.7 183.5 505.6 167.3 506.4 161.5C507.8 152.6 513.8 149.7 537.8 146.6C552.3 144.7 552 145.2 552 125.4C552 102.5 553.7 100 569.7 100C588.8 100 593.1 105.1 591.1 125.3C590 137.1 590.7 140.1 595 142.2C599.2 144.3 603.4 144.4 619.8 142.8C631.2 141.7 632.3 141.7 635.6 143.5C637.5 144.5 640 146.9 641.2 148.8C643 151.8 643.2 153.1 642.6 160.8C641.8 170.8 638.8 180.9 635.8 183.6C634 185.3 632 185.5 618.6 185.5C600.5 185.6 600.6 185.6 598.6 187.6C597.3 188.9 597 191.9 597 204.3C597 221.3 596.4 223.6 591 226.2C585.8 228.9 568.7 228.7 564.3 226ZM312.7 162.5C315.5 161.2 318.4 159.2 319.1 157.9C319.9 156.2 320.4 145.8 320.7 121.5C321.3 81.9 321.9 84.3 311.6 85.3C303 86.1 298.6 88.1 297.2 91.6C296.5 93.4 296 107.2 295.7 128.8C295.2 168 295 166.7 302.9 165.5C305.4 165.2 309.8 163.8 312.7 162.5Z"/></svg></a><p>Equipo para foto, video y creación de contenido.</p></div>
  <nav aria-label="Categorías"><p class="foot-h">Tienda</p><a href="/catalogo/">Todo el catálogo</a><a href="/catalogo/?cat=iluminacion">Iluminación</a><a href="/catalogo/?cat=tripodes">Trípodes y soportes</a><a href="/catalogo/?cat=almacenamiento">Almacenamiento</a><a href="/catalogo/?cat=tabletas">Tabletas gráficas</a><a href="/catalogo/?cat=audio">Audio</a><a href="/catalogo/?cat=teclados">Teclados</a></nav>
  <div><p class="foot-h">Contacto</p><p class="mono">0412-778-2492</p><p>San Juan de los Morros, Guárico</p><p>Lunes a sábado, 8:00 a. m. a 6:00 p. m.</p><p>Precios en USD. Sujetos a confirmación de stock.</p></div>
</div><div class="wrap copy">© 2026 CTRL+</div></footer>

<a class="wa-float" href="https://wa.me/584127782492" target="_blank" rel="noopener" aria-label="Escribir por WhatsApp"><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm0 18.2a8.2 8.2 0 0 1-4.2-1.2l-.3-.2-3 .8.8-2.9-.2-.3A8.2 8.2 0 1 1 12 20.2zm4.5-6.1c-.2-.1-1.5-.7-1.7-.8s-.4-.1-.6.1-.7.8-.8 1-.3.2-.5.1a6.7 6.7 0 0 1-3.3-2.9c-.3-.4.3-.4.7-1.3a.5.5 0 0 0 0-.4l-.8-1.8c-.2-.5-.4-.4-.6-.4h-.5a1 1 0 0 0-.7.3 3 3 0 0 0-.9 2.2 5.2 5.2 0 0 0 1.1 2.7 11.8 11.8 0 0 0 4.5 4c1.7.7 2.3.8 3.2.6a2.7 2.7 0 0 0 1.8-1.3 2.2 2.2 0 0 0 .2-1.3c-.1-.1-.3-.2-.5-.3z"/></svg></a>

<div class="scrim" id="scrim" hidden></div>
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
      <label for="c-city">Ciudad de destino</label><input id="c-city" type="text" maxlength="60" autocomplete="address-level2" placeholder="Ej.: Valencia, Carabobo">
      <label for="c-courier">Empresa de envío</label><select id="c-courier"><option>Zoom</option><option>MRW</option><option>Tealca</option><option value="">Me da igual</option></select>
      <p class="hint" id="city-hint">Escribe la ciudad para finalizar el pedido.</p>
    </div>
    <p class="total"><span>Total</span><strong id="total">$0</strong></p><small class="total-alt" id="total-alt" hidden></small>
    <a class="btn btn-wa btn-block" id="checkout" href="https://wa.me/584127782492" target="_blank" rel="noopener" aria-disabled="true"><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm0 18.2a8.2 8.2 0 0 1-4.2-1.2l-.3-.2-3 .8.8-2.9-.2-.3A8.2 8.2 0 1 1 12 20.2zm4.5-6.1c-.2-.1-1.5-.7-1.7-.8s-.4-.1-.6.1-.7.8-.8 1-.3.2-.5.1a6.7 6.7 0 0 1-3.3-2.9c-.3-.4.3-.4.7-1.3a.5.5 0 0 0 0-.4l-.8-1.8c-.2-.5-.4-.4-.6-.4h-.5a1 1 0 0 0-.7.3 3 3 0 0 0-.9 2.2 5.2 5.2 0 0 0 1.1 2.7 11.8 11.8 0 0 0 4.5 4c1.7.7 2.3.8 3.2.6a2.7 2.7 0 0 0 1.8-1.3 2.2 2.2 0 0 0 .2-1.3c-.1-.1-.3-.2-.5-.3z"/></svg>Finalizar por WhatsApp</a>
    <p class="note">Se abrirá WhatsApp con tu pedido. Los datos de pago se envían solo por ese chat.</p>
  </div>
</aside>
<script src="/app.js?v=02819d15" defer></script>
</body>
</html>

