<?php
/** "¿Olvidaste tu contraseña?": envía un enlace de un solo uso al correo de la cuenta. */
declare(strict_types=1);
require __DIR__ . '/app/bootstrap.php';

if (usuario()) ir('index.php');
verificar_post();

$listo = false;
$error = '';
if (!recuperacion_disponible()) {
    $error = 'La recuperación por correo aún no está activada. Pide a una persona admin que cambie tu contraseña.';
} elseif (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $correo = mb_strtolower(txt('correo', 120));
    $porIp = (int) q("SELECT COUNT(*) FROM bitacora WHERE ip = ? AND accion = 'Solicitud de recuperación' AND creado > DATE_SUB(NOW(), INTERVAL 1 HOUR)", [ip()])->fetchColumn();
    if ($porIp >= MAX_SOLICITUDES_IP_HORA) {
        $error = 'Demasiadas solicitudes desde esta conexión. Inténtalo de nuevo en una hora.';
    } else {
        bitacora('Solicitud de recuperación', null);
        $u = filter_var($correo, FILTER_VALIDATE_EMAIL) ? q('SELECT id, nombre, correo FROM usuarios WHERE correo = ? AND activo = 1', [$correo])->fetch() : null;
        if ($u) enviar_enlace_recuperacion($u, 'desde el login');
        usleep(random_int(300000, 600000));
        // Mismo mensaje exista o no la cuenta (no revela qué correos están registrados)
        $listo = true;
    }
}

cabecera('Recuperar contraseña');
?>
<form class="login" method="post" action="recuperar.php">
  <img src="assets/logo.svg" alt="CTRL+" width="140" height="46">
  <h1>Recuperar contraseña</h1>
  <?php if ($error): ?><p class="flash bad" role="alert"><?= e($error) ?></p><?php endif; ?>
  <?php if ($listo): ?>
    <p class="flash ok" role="status">Si ese correo tiene una cuenta activa, en unos minutos recibirás un enlace para crear una nueva contraseña. Vence en <?= MINUTOS_TOKEN ?> minutos. Revisa también la carpeta de spam.</p>
  <?php elseif (recuperacion_disponible()): ?>
    <p class="hint">Escribe el correo de tu cuenta y te enviaremos un enlace para crear una nueva contraseña.</p>
    <?= csrf_field() ?>
    <label for="correo">Correo</label>
    <input id="correo" name="correo" type="email" required maxlength="120" autocomplete="username">
    <button class="btn" type="submit">Enviar enlace</button>
  <?php endif; ?>
  <p class="olvido"><a href="login.php">← Volver a entrar</a></p>
</form>
<?php pie();
