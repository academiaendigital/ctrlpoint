<?php
/** Crea una contraseña nueva desde el enlace del correo (token de un solo uso). */
declare(strict_types=1);
require __DIR__ . '/app/bootstrap.php';
verificar_post();

$token = is_string($_POST['t'] ?? null) ? $_POST['t'] : (is_string($_GET['t'] ?? null) ? $_GET['t'] : '');
$dueno = recuperacion_disponible() ? usuario_de_token($token) : null;
$error = '';

if ($dueno && ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $nueva = is_string($_POST['nueva'] ?? null) ? $_POST['nueva'] : '';
    $error = error_clave($nueva, $_POST['repite'] ?? null);
    if ($error === '') {
        fijar_clave((int) $dueno['id'], $nueva);
        bitacora('Creó una nueva contraseña con el enlace del correo', (int) $dueno['id']);
        $_SESSION = [];
        session_regenerate_id(true);
        flash('ok', 'Listo: ya puedes entrar con tu nueva contraseña.');
        ir('login.php');
    }
}

cabecera('Nueva contraseña');
?>
<form class="login" method="post" action="restablecer.php">
  <img src="assets/logo.svg" alt="CTRL+" width="140" height="46">
  <h1>Nueva contraseña</h1>
  <?php if (!$dueno): ?>
    <p class="flash bad" role="alert">Este enlace no es válido, ya se usó o venció (duran <?= MINUTOS_TOKEN ?> minutos).</p>
    <p class="olvido"><a href="recuperar.php">Pedir un enlace nuevo</a></p>
  <?php else: ?>
    <?php if ($error): ?><p class="flash bad" role="alert"><?= e($error) ?></p><?php endif; ?>
    <p class="hint">Cuenta: <strong><?= e($dueno['correo']) ?></strong></p>
    <?= csrf_field() ?><input type="hidden" name="t" value="<?= e($token) ?>">
    <input type="email" value="<?= e($dueno['correo']) ?>" autocomplete="username" hidden readonly>
    <label for="nueva">Nueva contraseña (mín. <?= CLAVE_MINIMA ?>)</label>
    <input id="nueva" name="nueva" type="password" required minlength="<?= CLAVE_MINIMA ?>" maxlength="200" autocomplete="new-password">
    <label for="repite">Repítela</label>
    <input id="repite" name="repite" type="password" required minlength="<?= CLAVE_MINIMA ?>" maxlength="200" autocomplete="new-password">
    <button class="btn" type="submit">Guardar contraseña</button>
    <p class="hint">Al guardarla se cierran las sesiones abiertas de esta cuenta.</p>
  <?php endif; ?>
</form>
<?php pie();
