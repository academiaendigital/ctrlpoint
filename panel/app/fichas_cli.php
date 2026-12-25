<?php
/** Uso (lo llama build.py): php fichas_cli.php <carpeta del sitio> < productos.json */
declare(strict_types=1);
date_default_timezone_set('America/Caracas');
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
if (!function_exists('e')) {
    function e(null|string|int|float $s): string { return htmlspecialchars((string) $s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
}
if (!function_exists('q')) {
    function q(string $sql, array $params = []): never { throw new RuntimeException('Sin base de datos'); }
}
require __DIR__ . '/seo.php';
require __DIR__ . '/fichas.php';
$raiz = rtrim($argv[1] ?? '', '/');
if ($raiz === '' || !is_dir($raiz)) { fwrite(STDERR, "Carpeta no válida\n"); exit(1); }
$rows = json_decode(stream_get_contents(STDIN), true, 32, JSON_THROW_ON_ERROR);
$n = escribir_fichas($raiz, $rows);
escribir_sitemap($raiz, array_column($rows, 'slug'));
echo "fichas $n\n";
