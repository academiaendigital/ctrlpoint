<?php
/**
 * Recuperación y cambio de contraseñas.
 * - El enlace lleva un token aleatorio de 256 bits; en la base solo se guarda su SHA-256.
 * - Un solo uso, vence en MINUTOS_TOKEN, y cada token nuevo anula los anteriores.
 * - El enlace se arma con el dominio fijo (nunca con la cabecera Host).
 * - Al cambiar la clave sube usuarios.sesion_ver: se cierran las demás sesiones abiertas.
 * - La contraseña nunca se envía por correo.
 */
declare(strict_types=1);

const MINUTOS_TOKEN = 30;
const MAX_ENLACES_USUARIO_HORA = 3;
const MAX_SOLICITUDES_IP_HORA = 5;

function recuperacion_disponible(): bool
{
    static $ok = null;
    if ($ok === null) {
        try { q('SELECT 1 FROM clave_tokens LIMIT 1'); q('SELECT sesion_ver FROM usuarios LIMIT 1'); $ok = true; }
        catch (Throwable) { $ok = false; }
    }
    return $ok;
}

function url_panel(): string
{
    $u = (string) (CFG['url_panel'] ?? 'https://controlinnovation.com/panel/');
    return rtrim($u, '/') . '/';
}

function remitente(): string
{
    $r = (string) (CFG['correo_remitente'] ?? 'no-responder@controlinnovation.com');
    return filter_var($r, FILTER_VALIDATE_EMAIL) ? $r : 'no-responder@controlinnovation.com';
}

/** Correo de texto plano en UTF-8. Devuelve true si el servidor lo aceptó. */
function enviar_correo(string $para, string $asunto, string $texto): bool
{
    if (!filter_var($para, FILTER_VALIDATE_EMAIL) || preg_match('/[\r\n]/', $para . $asunto)) return false;
    $de = remitente();
    $cab = [
        'From' => mb_encode_mimeheader('CTRL+ Panel', 'UTF-8') . " <$de>",
        'Reply-To' => $de,
        'MIME-Version' => '1.0',
        'Content-Type' => 'text/plain; charset=UTF-8',
        'Content-Transfer-Encoding' => '8bit',
        'X-Auto-Response-Suppress' => 'All',
    ];
    // -f fija el remitente del sobre (Return-Path) en el dominio, para que SPF/DMARC cuadren
    return @mail($para, mb_encode_mimeheader($asunto, 'UTF-8'), str_replace("\n", "\r\n", $texto), $cab, '-f' . $de);
}

/** Crea un enlace nuevo y lo envía. Devuelve '' si salió bien o un mensaje de error. */
function enviar_enlace_recuperacion(array $u, string $origen): string
{
    $recientes = (int) q('SELECT COUNT(*) FROM clave_tokens WHERE usuario_id = ? AND creado > DATE_SUB(NOW(), INTERVAL 1 HOUR)', [$u['id']])->fetchColumn();
    if ($recientes >= MAX_ENLACES_USUARIO_HORA) return 'Ya se enviaron varios enlaces en la última hora. Espera un rato antes de pedir otro.';

    $token = bin2hex(random_bytes(32));
    q('UPDATE clave_tokens SET usado = NOW() WHERE usuario_id = ? AND usado IS NULL', [$u['id']]);
    q('INSERT INTO clave_tokens (usuario_id, token_hash, vence, ip) VALUES (?, ?, DATE_ADD(NOW(), INTERVAL ? MINUTE), ?)',
        [$u['id'], hash('sha256', $token), MINUTOS_TOKEN, ip()]);

    $enlace = url_panel() . 'restablecer.php?t=' . $token;
    $texto = "Hola, {$u['nombre']}:\n\n"
        . "Recibimos una solicitud para crear una nueva contraseña del panel de CTRL+.\n\n"
        . "Abre este enlace para elegirla (vence en " . MINUTOS_TOKEN . " minutos y sirve una sola vez):\n$enlace\n\n"
        . "Si no lo pediste tú, ignora este correo: tu contraseña actual sigue igual.\n\n"
        . "CTRL+ · controlinnovation.com\n";
    $ok = enviar_correo($u['correo'], 'Crea tu nueva contraseña · Panel CTRL+', $texto);
    bitacora(($ok ? 'Enlace de recuperación enviado' : 'Falló el envío del enlace de recuperación') . " a {$u['correo']} ($origen)");
    return $ok ? '' : 'El servidor no pudo enviar el correo. Revisa la cuenta de correo del dominio en cPanel.';
}

/** Usuario dueño de un token válido (no usado, no vencido, cuenta activa) o null. */
function usuario_de_token(string $token): ?array
{
    if (!preg_match('/^[a-f0-9]{64}$/', $token)) return null;
    $r = q('SELECT t.id AS token_id, u.id, u.nombre, u.correo FROM clave_tokens t JOIN usuarios u ON u.id = t.usuario_id
            WHERE t.token_hash = ? AND t.usado IS NULL AND t.vence > NOW() AND u.activo = 1', [hash('sha256', $token)])->fetch();
    return $r ?: null;
}

/** Guarda la nueva clave, desbloquea la cuenta y cierra las sesiones abiertas de ese usuario. */
function fijar_clave(int $uid, string $clave): void
{
    $sv = recuperacion_disponible() ? ', sesion_ver = sesion_ver + 1' : '';
    q("UPDATE usuarios SET clave_hash = ?, intentos = 0, bloqueado_hasta = NULL$sv WHERE id = ?", [password_hash($clave, PASSWORD_DEFAULT), $uid]);
    if (recuperacion_disponible()) q('UPDATE clave_tokens SET usado = NOW() WHERE usuario_id = ? AND usado IS NULL', [$uid]);
}

/** Valida una clave nueva. Devuelve '' o el error. */
function error_clave(string $nueva, mixed $repite): string
{
    if (mb_strlen($nueva) < CLAVE_MINIMA) return 'La contraseña debe tener al menos ' . CLAVE_MINIMA . ' caracteres.';
    if (mb_strlen($nueva) > 200) return 'La contraseña es demasiado larga.';
    if ($nueva !== $repite) return 'Las contraseñas no coinciden.';
    return '';
}
