<?php
/**
 * Galería de fotos por producto.
 * Seguridad de la subida: solo JPG/PNG/WebP reales (se verifican los bytes, no la extensión),
 * máx. 8 MB y 40 megapíxeles, se vuelven a codificar con GD (descarta cualquier contenido oculto
 * y los metadatos EXIF/GPS), nombre aleatorio generado por el servidor y carpeta /fotos/ sin PHP.
 * Las fotos viven fuera de /panel/ para que las actualizaciones del panel no las borren.
 */
declare(strict_types=1);

const FOTO_MAX_BYTES = 8 * 1024 * 1024;
const FOTO_MAX_PIXELES = 40000000;
const FOTO_LADO = 1600;      // foto grande
const FOTO_MINI = 400;       // miniatura
const FOTOS_POR_PRODUCTO = 10;

function fotos_dir(): string
{
    return dirname(__DIR__, 2) . '/fotos';
}

function fotos_disponible(): bool
{
    static $ok = null;
    if ($ok === null) {
        try { q('SELECT 1 FROM producto_fotos LIMIT 1'); $ok = true; } catch (PDOException $e) { $ok = false; }
    }
    return $ok;
}

/** @return list<array{id:int, archivo:string, url:string, mini:string, orden:int}> */
function fotos_de(int $productoId): array
{
    if (!fotos_disponible()) return [];
    $r = [];
    foreach (q('SELECT id, archivo, orden FROM producto_fotos WHERE producto_id = ? ORDER BY orden, id', [$productoId])->fetchAll() as $f) {
        $r[] = ['id' => (int) $f['id'], 'archivo' => $f['archivo'], 'orden' => (int) $f['orden'],
                'url' => 'fotos/' . $f['archivo'], 'mini' => 'fotos/' . mini_de($f['archivo'])];
    }
    return $r;
}

/** Fotos de todos los productos, por id (una sola consulta). */
function fotos_todas(): array
{
    if (!fotos_disponible()) return [];
    $r = [];
    foreach (q('SELECT producto_id, archivo FROM producto_fotos ORDER BY producto_id, orden, id')->fetchAll() as $f) {
        $r[(int) $f['producto_id']][] = $f['archivo'];
    }
    return $r;
}

function mini_de(string $archivo): string
{
    return preg_replace('/\.(webp|jpg)$/', '-mini.$1', $archivo);
}

function asegurar_carpeta_fotos(): void
{
    $d = fotos_dir();
    if (!is_dir($d) && !mkdir($d, 0755, true)) throw new ErrorVenta('No se pudo crear la carpeta de fotos en el servidor.');
    // Sin listado ni ejecución de scripts; solo se sirven imágenes
    $ht = "Options -Indexes -ExecCGI\n"
        . "<FilesMatch \"(?i)\\.(php\\d*|phtml|phar|pht|pl|py|cgi|sh|shtml|html?|svg|js)$\">\n  Require all denied\n</FilesMatch>\n"
        . "<IfModule mod_headers.c>\n  Header set X-Content-Type-Options \"nosniff\"\n  Header set Content-Security-Policy \"default-src 'none'; img-src 'self'; sandbox\"\n  Header set Cache-Control \"public, max-age=2592000\"\n</IfModule>\n";
    if (!is_file("$d/.htaccess") || file_get_contents("$d/.htaccess") !== $ht) file_put_contents("$d/.htaccess", $ht);
    if (!is_file("$d/index.html")) file_put_contents("$d/index.html", '');
}

/** Redimensiona y guarda como WebP (o JPG si el servidor no tiene WebP). */
function guardar_imagen(GdImage $src, string $destino, int $lado): void
{
    $w = imagesx($src); $h = imagesy($src);
    $k = min(1, $lado / max($w, $h));
    $nw = max(1, (int) round($w * $k)); $nh = max(1, (int) round($h * $k));
    $dst = imagecreatetruecolor($nw, $nh);
    imagefill($dst, 0, 0, imagecolorallocate($dst, 255, 255, 255)); // fondo blanco para PNG transparentes
    imagecopyresampled($dst, $src, 0, 0, 0, 0, $nw, $nh, $w, $h);
    $ok = str_ends_with($destino, '.webp') ? imagewebp($dst, $destino, 82) : imagejpeg($dst, $destino, 85);
    imagedestroy($dst);
    if (!$ok) throw new ErrorVenta('No se pudo guardar la imagen.');
}

/**
 * Procesa los archivos de un <input type="file" name="fotos[]" multiple>.
 * @return array{0:int,1:list<string>} [subidas, errores]
 */
function subir_fotos(int $productoId, string $slug, array $files, int $uid): array
{
    if (!fotos_disponible()) throw new ErrorVenta('Falta importar db/migracion-2026-12-fotos.sql en phpMyAdmin.');
    if (!function_exists('imagecreatefromstring')) throw new ErrorVenta('El servidor no tiene la extensión GD de PHP (cPanel > Seleccionar versión de PHP > gd).');
    asegurar_carpeta_fotos();
    $ext = function_exists('imagewebp') ? 'webp' : 'jpg';
    $n = (int) q('SELECT COUNT(*) FROM producto_fotos WHERE producto_id = ?', [$productoId])->fetchColumn();
    $orden = (int) q('SELECT COALESCE(MAX(orden) + 1, 0) FROM producto_fotos WHERE producto_id = ?', [$productoId])->fetchColumn();
    $subidas = 0; $errores = [];
    $total = is_array($files['tmp_name'] ?? null) ? count($files['tmp_name']) : 0;
    for ($i = 0; $i < $total; $i++) {
        $nombre = mb_substr(basename((string) ($files['name'][$i] ?? 'archivo')), 0, 60);
        $err = (int) ($files['error'][$i] ?? UPLOAD_ERR_NO_FILE);
        if ($err === UPLOAD_ERR_NO_FILE) continue;
        if ($n >= FOTOS_POR_PRODUCTO) { $errores[] = 'Máximo ' . FOTOS_POR_PRODUCTO . ' fotos por producto.'; break; }
        $tmp = (string) ($files['tmp_name'][$i] ?? '');
        if ($err !== UPLOAD_ERR_OK || !is_uploaded_file($tmp)) { $errores[] = "$nombre: no se pudo subir (¿pesa más de 8 MB?)."; continue; }
        if (filesize($tmp) > FOTO_MAX_BYTES) { $errores[] = "$nombre: pesa más de 8 MB."; continue; }
        $info = @getimagesize($tmp);
        $tipo = $info[2] ?? 0;
        if (!in_array($tipo, [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP], true)) { $errores[] = "$nombre: solo se aceptan fotos JPG, PNG o WebP."; continue; }
        if ($info[0] * $info[1] > FOTO_MAX_PIXELES || $info[0] < 200 || $info[1] < 200) { $errores[] = "$nombre: tamaño no válido (mín. 200 px, máx. 40 MP)."; continue; }
        $img = @imagecreatefromstring((string) file_get_contents($tmp));
        if (!$img) { $errores[] = "$nombre: el archivo no es una imagen válida."; continue; }
        // Corrige la orientación de fotos de celular
        if ($tipo === IMAGETYPE_JPEG && function_exists('exif_read_data')) {
            $o = (int) (@exif_read_data($tmp)['Orientation'] ?? 1);
            if (in_array($o, [3, 6, 8], true)) $img = imagerotate($img, [3 => 180, 6 => -90, 8 => 90][$o], 0) ?: $img;
        }
        $base = substr(preg_replace('/[^a-z0-9-]/', '', $slug), 0, 50) . '-' . bin2hex(random_bytes(6));
        $archivo = "$base.$ext";
        try {
            guardar_imagen($img, fotos_dir() . "/$archivo", FOTO_LADO);
            guardar_imagen($img, fotos_dir() . '/' . mini_de($archivo), FOTO_MINI);
        } catch (ErrorVenta $ex) {
            @unlink(fotos_dir() . "/$archivo");
            $errores[] = "$nombre: " . $ex->getMessage();
            continue;
        } finally {
            imagedestroy($img);
        }
        q('INSERT INTO producto_fotos (producto_id, archivo, orden) VALUES (?, ?, ?)', [$productoId, $archivo, $orden++]);
        $n++; $subidas++;
    }
    if ($subidas) bitacora("Subió $subidas foto(s) al producto #$productoId", $uid);
    return [$subidas, $errores];
}

function foto_principal(int $productoId, int $fotoId, int $uid): void
{
    $f = q('SELECT id FROM producto_fotos WHERE id = ? AND producto_id = ?', [$fotoId, $productoId])->fetch();
    if (!$f) throw new ErrorVenta('Foto no encontrada.');
    // La elegida pasa a orden 0 y las demás conservan su orden relativo detrás
    $ids = q('SELECT id FROM producto_fotos WHERE producto_id = ? AND id <> ? ORDER BY orden, id', [$productoId, $fotoId])->fetchAll(PDO::FETCH_COLUMN);
    q('UPDATE producto_fotos SET orden = 0 WHERE id = ?', [$fotoId]);
    foreach ($ids as $i => $id) q('UPDATE producto_fotos SET orden = ? WHERE id = ?', [$i + 1, $id]);
    bitacora("Cambió la foto principal del producto #$productoId", $uid);
}

function borrar_foto(int $productoId, int $fotoId, int $uid): void
{
    $f = q('SELECT archivo FROM producto_fotos WHERE id = ? AND producto_id = ?', [$fotoId, $productoId])->fetch();
    if (!$f) throw new ErrorVenta('Foto no encontrada.');
    q('DELETE FROM producto_fotos WHERE id = ?', [$fotoId]);
    // basename + patrón estricto: imposible borrar algo fuera de /fotos/
    $a = basename($f['archivo']);
    if (preg_match('/^[a-z0-9-]+\.(webp|jpg)$/', $a)) {
        @unlink(fotos_dir() . "/$a");
        @unlink(fotos_dir() . '/' . mini_de($a));
    }
    bitacora("Eliminó una foto del producto #$productoId", $uid);
}
