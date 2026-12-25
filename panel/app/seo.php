<?php
/**
 * SEO de productos: descripción y meta descripción (editables en el panel).
 * Si la meta descripción está vacía, se genera con los datos del producto.
 */
declare(strict_types=1);

const META_MAX = 155;      // largo recomendado para el fragmento de Google
const DESC_MAX = 3000;

function seo_disponible(): bool
{
    static $ok = null;
    if ($ok === null) {
        try { q('SELECT descripcion, meta_descripcion FROM productos LIMIT 0'); $ok = true; }
        catch (Throwable) { $ok = false; }
    }
    return $ok;
}

/** Recorta en el último espacio sin pasar de $max caracteres. */
function recortar(string $s, int $max): string
{
    $s = trim(preg_replace('/\s+/u', ' ', $s));
    if (mb_strlen($s) <= $max) return $s;
    $corte = mb_substr($s, 0, $max - 1);
    $esp = mb_strrpos($corte, ' ');
    return rtrim(mb_substr($corte, 0, $esp ?: $max - 1), " ,.;:-") . '…';
}

/** Meta descripción automática: primera frase de la descripción (o el nombre), precio y envíos. */
function meta_auto(array $p, ?float $precio = null): string
{
    $desc = trim((string) ($p['descripcion'] ?? ''));
    $frase = $desc !== '' ? preg_split('/(?<=[.!?])\s+/u', $desc)[0] : trim((string) ($p['nombre'] ?? '')) . ' en CTRL+, San Juan de los Morros.';
    $cola = ($precio !== null ? ' $' . rtrim(rtrim(number_format($precio, 2, ',', '.'), '0'), ',') . '.' : '')
          . ' Envíos a toda Venezuela.';
    return recortar($frase, META_MAX - mb_strlen($cola)) . $cola;
}

function meta_de(array $p, ?float $precio = null): string
{
    $m = trim((string) ($p['meta_descripcion'] ?? ''));
    return $m !== '' ? recortar($m, 170) : meta_auto($p, $precio);
}
