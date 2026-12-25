<?php
/**
 * Tasa BCV automática.
 * Fuente principal: www.bcv.org.ve (tasas oficiales USD y EUR con su "fecha valor").
 * Respaldo: ve.dolarapi.com (API pública que replica la tasa oficial del BCV).
 * Se consulta como máximo una vez por hora y solo si falta la tasa del día; si las dos
 * fuentes fallan se mantiene la última tasa guardada y se puede cargar a mano.
 */
declare(strict_types=1);

const BCV_URL = 'https://www.bcv.org.ve/';
const BCV_RESPALDO_USD = 'https://ve.dolarapi.com/v1/dolares/oficial';
const BCV_RESPALDO_EUR = 'https://ve.dolarapi.com/v1/euros/oficial';
const BCV_MINUTOS_ENTRE_INTENTOS = 60;

function http_get(string $url, int $timeout = 4): ?string
{
    if (function_exists('curl_init')) {
        $c = curl_init($url);
        curl_setopt_array($c, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_MAXREDIRS => 3,
            CURLOPT_CONNECTTIMEOUT => $timeout,
            CURLOPT_TIMEOUT => $timeout + 4,
            CURLOPT_SSL_VERIFYPEER => true,   // nunca se desactiva la verificación TLS
            CURLOPT_SSL_VERIFYHOST => 2,
            CURLOPT_PROTOCOLS => CURLPROTO_HTTPS,
            CURLOPT_USERAGENT => 'Mozilla/5.0 (compatible; panel-tienda/1.0)',
        ]);
        $r = curl_exec($c);
        $ok = $r !== false && curl_getinfo($c, CURLINFO_HTTP_CODE) === 200;
        curl_close($c);
        return $ok ? (string) $r : null;
    }
    $ctx = stream_context_create(['http' => ['timeout' => $timeout, 'header' => "User-Agent: Mozilla/5.0\r\n"], 'ssl' => ['verify_peer' => true, 'verify_peer_name' => true]]);
    $r = @file_get_contents($url, false, $ctx);
    return $r === false ? null : $r;
}

/** "245,67130000" o "1.245,67" → 245.6713 */
function numero_ve(string $s): ?float
{
    $s = trim(str_replace(["\xc2\xa0", ' '], '', $s));
    if (!preg_match('/^\d{1,3}(\.\d{3})*(,\d+)?$|^\d+(,\d+)?$/', $s)) return null;
    return (float) str_replace(',', '.', str_replace('.', '', $s));
}

/** Lee USD, EUR y fecha valor de la portada del BCV. */
function parsear_bcv(string $html): ?array
{
    $leer = function (string $id) use ($html): ?float {
        if (!preg_match('~id="' . $id . '".*?<strong>\s*([\d.,]+)\s*</strong>~si', $html, $m)) return null;
        return numero_ve($m[1]);
    };
    $usd = $leer('dolar');
    $eur = $leer('euro');
    if (!$usd) return null;
    $fecha = preg_match('~date-display-single[^>]*content="(\d{4}-\d{2}-\d{2})~', $html, $m) ? $m[1] : date('Y-m-d');
    return ['usd_bs' => $usd, 'eur_bs' => $eur ?: 0.0, 'fecha' => $fecha, 'fuente' => 'BCV'];
}

function parsear_dolarapi(?string $jsonUsd, ?string $jsonEur): ?array
{
    $u = $jsonUsd ? json_decode($jsonUsd, true) : null;
    $usd = is_array($u) ? (float) ($u['promedio'] ?? $u['venta'] ?? 0) : 0;
    if ($usd <= 0) return null;
    $e = $jsonEur ? json_decode($jsonEur, true) : null;
    $eur = is_array($e) ? (float) ($e['promedio'] ?? $e['venta'] ?? 0) : 0;
    $f = is_string($u['fechaActualizacion'] ?? null) ? substr($u['fechaActualizacion'], 0, 10) : date('Y-m-d');
    return ['usd_bs' => $usd, 'eur_bs' => $eur, 'fecha' => preg_match('/^\d{4}-\d{2}-\d{2}$/', $f) ? $f : date('Y-m-d'), 'fuente' => 'BCV (vía dolarapi)'];
}

/** Rechaza valores absurdos (página cambiada, error de lectura). */
function tasa_razonable(array $t): bool
{
    if ($t['usd_bs'] < 1 || $t['usd_bs'] > 1000000) return false;
    $prev = q('SELECT usd_bs FROM tasas ORDER BY fecha DESC LIMIT 1')->fetchColumn();
    return !$prev || abs($t['usd_bs'] / (float) $prev - 1) < 0.5;
}

/**
 * Descarga y guarda la tasa. $forzar = true ignora el límite de un intento por hora.
 * Devuelve la tasa guardada o null si no se pudo.
 */
function actualizar_tasa_bcv(bool $forzar = false): ?array
{
    q("INSERT IGNORE INTO ajustes (clave, valor, descripcion) VALUES ('bcv_ultimo_intento', '2000-01-01 00:00:00', 'Último intento de leer la tasa BCV'), ('bcv_fuente', '', 'Origen de la última tasa automática')");
    if (!$forzar) {
        // Ya hay tasa de hoy (o fecha valor futura): nada que hacer
        if (q('SELECT 1 FROM tasas WHERE fecha >= CURDATE()')->fetchColumn()) return null;
        // Bloqueo simple: solo una petición por hora gana el intento
        $gano = q("UPDATE ajustes SET valor = DATE_FORMAT(NOW(), '%Y-%m-%d %H:%i:%s')
                   WHERE clave = 'bcv_ultimo_intento' AND valor < DATE_FORMAT(NOW() - INTERVAL ? MINUTE, '%Y-%m-%d %H:%i:%s')", [BCV_MINUTOS_ENTRE_INTENTOS])->rowCount();
        if (!$gano) return null;
    } else {
        q("UPDATE ajustes SET valor = DATE_FORMAT(NOW(), '%Y-%m-%d %H:%i:%s') WHERE clave = 'bcv_ultimo_intento'");
    }

    $t = null;
    $html = http_get(BCV_URL);
    if ($html !== null) $t = parsear_bcv($html);
    if (!$t || !tasa_razonable($t)) {
        $t = parsear_dolarapi(http_get(BCV_RESPALDO_USD), http_get(BCV_RESPALDO_EUR));
        if ($t && !tasa_razonable($t)) $t = null;
    }
    if (!$t) {
        error_log('CTRL+ panel: no se pudo leer la tasa BCV automáticamente');
        return null;
    }
    if ($t['eur_bs'] <= 0) {
        $t['eur_bs'] = (float) (q('SELECT eur_bs FROM tasas ORDER BY fecha DESC LIMIT 1')->fetchColumn() ?: 0);
    }
    q('INSERT INTO tasas (fecha, usd_bs, eur_bs) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE usd_bs = VALUES(usd_bs), eur_bs = IF(VALUES(eur_bs) > 0, VALUES(eur_bs), eur_bs)',
        [$t['fecha'], $t['usd_bs'], $t['eur_bs']]);
    q("UPDATE ajustes SET valor = ? WHERE clave = 'bcv_fuente'", [$t['fuente'] . ' · ' . date('d/m/Y H:i')]);
    publicar_seguro();   // la tienda lee la tasa de /datos/tienda.json
    return $t;
}
