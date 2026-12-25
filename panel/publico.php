<?php
/**
 * Datos públicos para la tienda: precio de venta, stock, productos pausados y tasa BCV.
 * Nunca incluye costos, márgenes, ventas ni datos de clientes. Solo lectura, sin sesión.
 */
declare(strict_types=1);
define('SIN_SESION', true);
require __DIR__ . '/app/bootstrap.php';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') {
    http_response_code(405);
    header('Allow: GET');
    exit;
}

$tasa = tasa_vigente();
$factorBs = $tasa ? (float) $tasa['usd_bs'] * (1 + (float) ajuste('diferencial_bs') / 100) : null;

$productos = [];
$fotos = fotos_todas();
foreach (q('SELECT id, slug, nombre, costo_usd, margen, stock, activo FROM productos')->fetchAll() as $p) {
    if (!$p['activo']) { $productos[$p['slug']] = ['off' => 1]; continue; }
    $x = ['n' => $p['nombre'], 'p' => precio_venta($p['costo_usd'], $p['margen']), 's' => (int) $p['stock']];
    // Galería: [foto grande, miniatura] por foto; la primera es la principal
    foreach ($fotos[(int) $p['id']] ?? [] as $a) $x['f'][] = ['/fotos/' . $a, '/fotos/' . mini_de($a)];
    $productos[$p['slug']] = $x;
}

$datos = [
    'tasa' => $tasa ? ['bs' => round($factorBs, 4), 'fecha' => $tasa['fecha']] : null,
    'productos' => $productos,
];

header_remove('Cache-Control');
header('Cache-Control: public, max-age=120');
header('Content-Type: application/json; charset=utf-8');
echo json_encode($datos, JSON_UNESCAPED_UNICODE | JSON_PRESERVE_ZERO_FRACTION);

// Si falta la tasa de hoy, se intenta leer del BCV después de responder (sin hacer esperar al visitante)
if (function_exists('fastcgi_finish_request')) fastcgi_finish_request();
elseif (function_exists('litespeed_finish_request')) litespeed_finish_request();
else exit;
try { actualizar_tasa_bcv(); } catch (Throwable $t) { error_log('CTRL+ tasa: ' . $t->getMessage()); }
