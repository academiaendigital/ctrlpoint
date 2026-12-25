<?php
/**
 * Publicación estática de la tienda. HostGator filtra los .php públicos con un reto anti-bots
 * (HTTP 409 + cookie), así que la tienda y Google solo deben leer archivos estáticos:
 *   /datos/tienda.json            precios, stock, pausas, fotos y tasa (sin costos ni márgenes)
 *   /producto/<slug>/index.html   ficha SEO de cada producto visible
 *   /sitemap.xml                  inicio, catálogo y fichas
 * Se regeneran después de cada cambio en el panel y cuando se actualiza la tasa.
 */
declare(strict_types=1);

const TIENDA_DOMINIO = 'https://controlinnovation.com';
const TIENDA_WA = '584127782492';

function raiz_sitio(): string
{
    return dirname(__DIR__, 2);
}

function ficha_base(): array
{
    static $b = null;
    return $b ??= (json_decode((string) @file_get_contents(__DIR__ . '/ficha_base.json'), true) ?: []);
}

/** HTML de la ficha. $p: sku, slug, nombre, categoria, precio, stock, marca, descripcion, meta_descripcion, fotos[] */
function render_ficha(array $p): string
{
    $DOM = TIENDA_DOMINIO;
    $WA = TIENDA_WA;
    $slug = $p['slug'];
    $b = ficha_base()[$slug] ?? [];
    $precio = (float) $p['precio'];
    $stock = (int) $p['stock'];
    $marca = trim((string) ($p['marca'] ?? '')) ?: ($b['m'] ?? '');
    $desc = trim((string) ($p['descripcion'] ?? '')) ?: ($b['d'] ?? '');
    $meta = meta_de(['nombre' => $p['nombre'], 'descripcion' => $desc, 'meta_descripcion' => $p['meta_descripcion'] ?? ''], $precio);
    $url = $DOM . '/producto/' . $slug . '/';
    $titulo = $p['nombre'] . ' | CTRL+';
    $catKey = $b['c'] ?? '';
    $money = fn (float $n) => fmod($n, 1.0) == 0.0 ? (string) (int) $n : number_format($n, 2, ',', '');
    $fotos = $p['fotos'] ?? [];
    $img = $fotos ? $DOM . $fotos[0] : $DOM . '/og.png';

    $ld = ['@context' => 'https://schema.org', '@graph' => [
        ['@type' => 'BreadcrumbList', 'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Inicio', 'item' => $DOM . '/'],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Catálogo', 'item' => $DOM . '/catalogo/'],
            ['@type' => 'ListItem', 'position' => 3, 'name' => $p['nombre'], 'item' => $url]]],
        array_filter(['@type' => 'Product', 'name' => $p['nombre'], 'description' => $desc ?: $meta, 'sku' => $p['sku'] ?: null,
            'category' => $p['categoria'], 'url' => $url,
            'image' => array_map(fn ($f) => $DOM . $f, $fotos) ?: null,
            'brand' => $marca !== '' ? ['@type' => 'Brand', 'name' => $marca] : null,
            'offers' => ['@type' => 'Offer', 'price' => number_format($precio, 2, '.', ''), 'priceCurrency' => 'USD', 'url' => $url,
                'availability' => $stock > 0 ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
                'itemCondition' => 'https://schema.org/NewCondition', 'seller' => ['@id' => $DOM . '/#tienda']]]),
    ]];
    $ldJson = json_encode($ld, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP);

    ob_start();
    include __DIR__ . '/ficha_plantilla.php';
    return (string) ob_get_clean();
}

/** Escribe un archivo de forma atómica (los visitantes nunca ven uno a medias). */
function escribir_atomico(string $ruta, string $contenido): void
{
    $dir = dirname($ruta);
    if (!is_dir($dir) && !mkdir($dir, 0755, true) && !is_dir($dir)) throw new RuntimeException("No se pudo crear $dir");
    $tmp = $ruta . '.tmp' . bin2hex(random_bytes(3));
    if (file_put_contents($tmp, $contenido) === false || !rename($tmp, $ruta)) {
        @unlink($tmp);
        throw new RuntimeException("No se pudo escribir $ruta");
    }
}

/** Escribe las fichas de $productos y borra las que ya no estén (solo las generadas por aquí). */
function escribir_fichas(string $raiz, array $productos): int
{
    $vivos = [];
    foreach ($productos as $p) {
        escribir_atomico("$raiz/producto/{$p['slug']}/index.html", render_ficha($p));
        $vivos[$p['slug']] = true;
    }
    foreach (glob("$raiz/producto/*/index.html") ?: [] as $f) {
        $slug = basename(dirname($f));
        if (isset($vivos[$slug])) continue;
        if (str_contains((string) file_get_contents($f, false, null, 0, 4096), 'content="ctrlp-ficha"')) {
            @unlink($f);
            @rmdir(dirname($f));
        }
    }
    return count($vivos);
}

function escribir_sitemap(string $raiz, array $slugs): void
{
    $hoy = date('Y-m-d');
    $x = '<?xml version="1.0" encoding="UTF-8"?>' . "\n" . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
    // Páginas legales: solo cuando ya están completas (sin noindex)
    $legales = [];
    foreach (['terminos', 'privacidad', 'devoluciones'] as $l) {
        $f = "$raiz/$l/index.html";
        if (is_file($f) && !str_contains((string) file_get_contents($f), 'content="noindex'))
            $legales[] = "/$l/";
    }
    foreach (array_merge(['/', '/catalogo/'], $legales, array_map(fn ($s) => "/producto/$s/", $slugs)) as $u)
        $x .= '  <url><loc>' . htmlspecialchars(TIENDA_DOMINIO . $u, ENT_XML1) . "</loc><lastmod>$hoy</lastmod></url>\n";
    escribir_atomico("$raiz/sitemap.xml", $x . "</urlset>\n");
}

/** Datos públicos de la tienda (nunca costos, márgenes, ventas ni clientes). */
function datos_publicos(): array
{
    $tasa = tasa_vigente();
    $factorBs = $tasa ? (float) $tasa['usd_bs'] * (1 + (float) ajuste('diferencial_bs') / 100) : null;
    $fotos = fotos_todas();
    $productos = [];
    foreach (q('SELECT p.id, p.slug, p.nombre, p.costo_usd, p.margen, p.stock, p.activo, c.nombre AS cat
                FROM productos p JOIN categorias c ON c.id = p.categoria_id')->fetchAll() as $p) {
        if (!$p['activo']) { $productos[$p['slug']] = ['off' => 1]; continue; }
        $x = ['n' => $p['nombre'], 'c' => $p['cat'], 'p' => precio_venta($p['costo_usd'], $p['margen']), 's' => (int) $p['stock']];
        foreach ($fotos[(int) $p['id']] ?? [] as $a) $x['f'][] = ['/fotos/' . $a, '/fotos/' . mini_de($a)];
        $productos[$p['slug']] = $x;
    }
    return [
        'tasa' => $tasa ? ['bs' => round($factorBs, 4), 'fecha' => $tasa['fecha']] : null,
        'productos' => $productos,
        'generado' => date('c'),
    ];
}

/** Regenera todo lo público. Devuelve el número de fichas escritas. */
function publicar_tienda(): int
{
    $raiz = raiz_sitio();
    $datos = datos_publicos();
    escribir_atomico("$raiz/datos/tienda.json", json_encode($datos, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRESERVE_ZERO_FRACTION));
    if (!is_file("$raiz/datos/index.html")) @file_put_contents("$raiz/datos/index.html", '');

    $cols = seo_disponible() ? ', p.marca, p.descripcion, p.meta_descripcion' : '';
    $fotos = fotos_todas();
    $lista = [];
    foreach (q("SELECT p.id, p.sku, p.slug, p.nombre, p.costo_usd, p.margen, p.stock, c.nombre AS categoria$cols
                FROM productos p JOIN categorias c ON c.id = p.categoria_id WHERE p.activo = 1 ORDER BY p.id")->fetchAll() as $p) {
        if (!preg_match('/^[a-z0-9-]{1,80}$/', $p['slug'])) continue;
        $lista[] = preparar_ficha($p, $fotos, $raiz);
    }
    $n = escribir_fichas($raiz, $lista);
    escribir_sitemap($raiz, array_column($lista, 'slug'));
    return $n;
}

/** Completa precio y fotos de un producto para render_ficha(). */
function preparar_ficha(array $p, array $fotos, string $raiz): array
{
    $p['precio'] = precio_venta($p['costo_usd'], $p['margen']);
    $p['fotos'] = array_map(fn ($a) => '/fotos/' . $a, $fotos[(int) $p['id']] ?? []);
    if (!$p['fotos'] && is_file("$raiz/img/{$p['slug']}.webp")) $p['fotos'] = ["/img/{$p['slug']}.webp"];
    return $p;
}

/** Igual que publicar_tienda() pero sin interrumpir al usuario si algo falla (queda en el log). */
function publicar_seguro(): void
{
    try { publicar_tienda(); }
    catch (Throwable $t) { error_log('CTRL+ publicar: ' . $t->getMessage()); }
}
