<?php
/**
 * Igual que /datos/tienda.json (que es lo que lee la tienda). Se deja por compatibilidad.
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
header_remove('Cache-Control');
header('Cache-Control: public, max-age=120');
header('Content-Type: application/json; charset=utf-8');
echo json_encode(datos_publicos(), JSON_UNESCAPED_UNICODE | JSON_PRESERVE_ZERO_FRACTION);
