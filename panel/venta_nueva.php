<?php
declare(strict_types=1);
require __DIR__ . '/app/bootstrap.php';
$u = requiere_sesion('ventas');

const MAX_FILAS = 30;
$errores = [];
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $d = [
        'cliente' => txt('cliente', 80),
        'telefono' => preg_replace('/[^0-9+ -]/', '', txt('telefono', 20)),
        'cedula' => cedula_limpia(txt('cedula', 20)),
        'correo' => mb_strtolower(txt('correo', 120)),
        'envio_tipo' => uno_de(txt('envio_tipo', 10), ['retiro', 'delivery', 'nacional'], 'retiro'),
        'envio_estado' => uno_de(txt('envio_estado', 30), ESTADOS_VE, ''),
        'envio_ciudad' => txt('envio_ciudad', 60),
        'envio_direccion' => txt('envio_direccion', 100),
        'envio_empresa' => uno_de(txt('envio_empresa', 10), EMPRESAS_ENVIO, 'Zoom'),
        'envio_sucursal' => txt('envio_sucursal', 150),
        'nota' => txt('nota', 255),
    ];
    $metodo = uno_de(txt('metodo', 20), METODOS_PAGO, 'Pago Móvil');
    if (vendedor_disponible()) {
        $vp = txt('vendido_por', 12);
        $vend = vendedores();
        if ($vp === 'online') { $d['canal'] = 'online'; $d['vendedor_id'] = null; }
        elseif (preg_match('/^u(\d+)$/', $vp, $m) && isset($vend[(int) $m[1]])) { $d['canal'] = 'vendedor'; $d['vendedor_id'] = (int) $m[1]; }
        else $errores[] = 'Indica quién hizo la venta.';
    }
    if ($d['cliente'] === '') $errores[] = 'El nombre del cliente es obligatorio.';
    if (txt('cedula', 20) !== '' && $d['cedula'] === '') $errores[] = 'La cédula no parece válida (ej.: V-12345678).';
    if ($d['correo'] !== '' && !filter_var($d['correo'], FILTER_VALIDATE_EMAIL)) $errores[] = 'El correo no es válido.';
    if ($d['envio_tipo'] === 'nacional' && ($d['envio_estado'] === '' || $d['envio_ciudad'] === '')) $errores[] = 'Para envío nacional indica estado y ciudad.';
    if ($d['envio_tipo'] === 'delivery' && $d['envio_direccion'] === '') $errores[] = 'Para delivery indica el sector o dirección.';

    $items = [];
    $prod = is_array($_POST['producto'] ?? null) ? array_slice($_POST['producto'], 0, MAX_FILAS) : [];
    $cant = is_array($_POST['cantidad'] ?? null) ? array_slice($_POST['cantidad'], 0, MAX_FILAS) : [];
    foreach ($prod as $i => $pv) {
        $pid = (int) (is_string($pv) ? $pv : 0);
        $c = (int) (is_string($cant[$i] ?? null) ? $cant[$i] : 0);
        if ($pid > 0 && $c > 0 && $c <= 999) $items[$pid] = ($items[$pid] ?? 0) + $c;
    }
    $lista = [];
    foreach ($items as $pid => $c) $lista[] = [$pid, $c];

    if (!$errores) {
        try {
            $vid = crear_venta($d, $lista, $metodo, (int) $u['id']);
            flash('ok', 'Venta creada. Cuando el cliente pague, registra la referencia.');
            ir('venta.php?id=' . $vid);
        } catch (ErrorVenta $ex) {
            $errores[] = $ex->getMessage();
        }
    }
}

$productos = q('SELECT id, sku, nombre, costo_usd, margen, stock FROM productos WHERE activo = 1 AND stock > 0 ORDER BY nombre')->fetchAll();
$val = fn(string $k, string $def = '') => e(is_string($_POST[$k] ?? null) ? $_POST[$k] : $def);
$postProd = is_array($_POST['producto'] ?? null) ? array_values(array_slice($_POST['producto'], 0, MAX_FILAS)) : [];
$postCant = is_array($_POST['cantidad'] ?? null) ? array_values(array_slice($_POST['cantidad'], 0, MAX_FILAS)) : [];
$filas = max(1, count($postProd));
$extra = ventas_cliente_disponible();

cabecera('Nueva venta', $u, 'ventas.php');
?>
<p><a href="ventas.php">← Ventas</a></p>
<h1>Nueva venta</h1>
<?php foreach ($errores as $err): ?><p class="flash bad"><?= e($err) ?></p><?php endforeach; ?>
<?php if (!$extra): ?><p class="flash warn">Para guardar cédula, correo, estado y sucursal, importa <strong>migracion-2026-12-clientes.sql</strong> en phpMyAdmin.</p><?php endif; ?>
<form method="post" action="venta_nueva.php" class="pila">
  <?= csrf_field() ?>
  <div class="panel">
    <h2>Cliente</h2>
    <div class="row">
      <div><label for="cliente">Nombre y apellido</label><input id="cliente" name="cliente" required maxlength="80" autocomplete="off" value="<?= $val('cliente') ?>"></div>
      <div><label for="cedula">Cédula</label><input id="cedula" name="cedula" maxlength="15" placeholder="V-12345678" autocapitalize="characters" value="<?= $val('cedula') ?>"<?= $extra ? '' : ' disabled' ?>></div>
      <div><label for="telefono">Teléfono / WhatsApp</label><input id="telefono" name="telefono" maxlength="20" inputmode="tel" value="<?= $val('telefono') ?>"></div>
      <div><label for="correo">Correo electrónico</label><input id="correo" name="correo" type="email" maxlength="120" value="<?= $val('correo') ?>"<?= $extra ? '' : ' disabled' ?>></div>
      <?php if (vendedor_disponible()): $selVp = is_string($_POST['vendido_por'] ?? null) ? $_POST['vendido_por'] : 'u' . (int) $u['id']; ?>
      <div><label for="vendido_por">Vendido por</label><select id="vendido_por" name="vendido_por" required>
        <?php foreach (vendedores() as $vid => $vn): ?><option value="u<?= (int) $vid ?>"<?= $selVp === 'u' . $vid ? ' selected' : '' ?>><?= e($vn) ?></option><?php endforeach; ?>
        <option value="online"<?= $selVp === 'online' ? ' selected' : '' ?>>Online (WhatsApp)</option>
      </select></div>
      <?php endif; ?>
      <div><label for="metodo">Método de pago</label><select id="metodo" name="metodo"><?= opciones(METODOS_PAGO, $_POST['metodo'] ?? 'Pago Móvil') ?></select></div>
    </div>
  </div>
  <div class="panel">
    <h2>Productos</h2>
    <p class="hint">Precio calculado al momento (costo + margen, redondeado). Solo aparecen productos con stock.</p>
    <div id="items">
    <?php for ($i = 0; $i < $filas; $i++): ?>
      <div class="row item">
        <div class="ancho2"><select name="producto[]" aria-label="Producto"><option value="0">Elige un producto…</option>
          <?php foreach ($productos as $p): ?><option value="<?= (int) $p['id'] ?>"<?= (string) ($postProd[$i] ?? '') === (string) $p['id'] ? ' selected' : '' ?>><?= e($p['nombre']) ?> · <?= usd(precio_venta($p['costo_usd'], $p['margen'])) ?> · stock <?= (int) $p['stock'] ?></option><?php endforeach; ?>
        </select></div>
        <div class="chico"><input name="cantidad[]" type="number" min="1" max="999" value="<?= e(is_string($postCant[$i] ?? null) ? $postCant[$i] : '1') ?>" aria-label="Cantidad"></div>
        <div class="chico quitar"><button class="btn sec ico" type="button" data-quitar title="Quitar producto" aria-label="Quitar producto"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18"/></svg></button></div>
      </div>
    <?php endfor; ?>
    </div>
    <p><button class="btn sec" type="button" id="agregar-item" data-max="<?= MAX_FILAS ?>">+ Agregar otro producto</button></p>
  </div>
  <div class="panel">
    <h2>Entrega</h2>
    <div class="row">
      <div><label for="envio_tipo">Tipo</label><select id="envio_tipo" name="envio_tipo"><?= opciones(['retiro' => 'Retiro en tienda', 'delivery' => 'Delivery en San Juan de los Morros', 'nacional' => 'Envío nacional'], $_POST['envio_tipo'] ?? 'retiro') ?></select></div>
      <div data-envio="delivery"><label for="envio_direccion">Sector / dirección</label><input id="envio_direccion" name="envio_direccion" maxlength="100" value="<?= $val('envio_direccion') ?>"></div>
    </div>
    <div class="row" data-envio="nacional">
      <div><label for="envio_empresa">Empresa</label><select id="envio_empresa" name="envio_empresa"><?= opciones(EMPRESAS_ENVIO, $_POST['envio_empresa'] ?? 'Zoom') ?></select></div>
      <div><label for="envio_estado">Estado</label><select id="envio_estado" name="envio_estado"<?= $extra ? '' : ' disabled' ?>><option value="">Elige…</option><?= opciones(ESTADOS_VE, $_POST['envio_estado'] ?? '') ?></select></div>
      <div><label for="envio_ciudad">Ciudad</label><input id="envio_ciudad" name="envio_ciudad" maxlength="60" list="ciudades-ve" autocomplete="off" value="<?= $val('envio_ciudad') ?>" data-estado="envio_estado" data-ciudades="<?= e(json_encode(ciudades_ve(), JSON_UNESCAPED_UNICODE)) ?>"><datalist id="ciudades-ve"></datalist></div>
      <div class="ancho2"><label for="envio_sucursal">Sucursal donde retira</label><input id="envio_sucursal" name="envio_sucursal" maxlength="150" placeholder="Nombre o dirección de la oficina" value="<?= $val('envio_sucursal') ?>"<?= $extra ? '' : ' disabled' ?>></div>
    </div>
    <label for="nota">Nota interna</label><input id="nota" name="nota" maxlength="255" value="<?= $val('nota') ?>">
  </div>
  <p><button class="btn" type="submit">Crear venta</button></p>
</form>
<?php pie($u);
