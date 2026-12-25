<?php
/**
 * Ficha pública de producto: /producto/<slug>/ (regla en .htaccess).
 * Generado por src/tienda/build.py. Lee la base del panel sin sesión; nunca muestra costos ni márgenes.
 */
declare(strict_types=1);
define('SIN_SESION', true);
require __DIR__ . '/panel/app/bootstrap.php';

$BASE = json_decode(<<<'JSON'
%%BASE%%
JSON, true);
$DOM = 'https://controlinnovation.com';
$WA = '%%WA%%';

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
%%PAGE%%
