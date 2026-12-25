<?php
declare(strict_types=1);
require __DIR__ . '/app/bootstrap.php';
$u = requiere_sesion();

// Envíos nacionales con pago confirmado que aún no tienen guía (la guía se crea desde la venta)
$pendientes = q("SELECT v.id, v.codigo, v.cliente, v.envio_ciudad, v.envio_empresa, v.estado, v.creado
                 FROM ventas v LEFT JOIN guias g ON g.venta_id = v.id
                 WHERE v.envio_tipo = 'nacional' AND v.estado IN ('Pago verificado', 'Preparado') AND g.id IS NULL
                 ORDER BY v.id")->fetchAll();
// Nacionales que todavía esperan pago: se muestran para que se sepa por qué no se puede generar
$sinPago = (int) q("SELECT COUNT(*) FROM ventas WHERE envio_tipo = 'nacional' AND estado IN ('Nuevo', 'Esperando pago')")->fetchColumn();

$buscar = trim((string) ($_GET['q'] ?? ''));
$where = '';
$params = [];
if ($buscar !== '') {
    $where = 'WHERE g.numero LIKE ? OR v.codigo LIKE ? OR g.dest_nombre LIKE ? OR g.dest_ciudad LIKE ? OR g.rastreo_empresa LIKE ?';
    $like = '%' . mb_substr($buscar, 0, 40) . '%';
    $params = array_fill(0, 5, $like);
}
$guias = q("SELECT g.id, g.numero, g.empresa, g.dest_nombre, g.dest_ciudad, g.dest_estado, g.rastreo_empresa, g.modalidad_pago, g.creado,
                   v.id AS venta_id, v.codigo, v.estado
            FROM guias g JOIN ventas v ON v.id = g.venta_id $where ORDER BY g.id DESC LIMIT 200", $params)->fetchAll();

cabecera('Guías de envío', $u, 'guias.php');
?>
<h1>Guías de envío</h1>
<p class="hint">Las guías son para envíos nacionales (Zoom, MRW o Tealca) y solo se generan con el pago confirmado. El rótulo trae un QR con el número de guía y del pedido, sin datos personales.</p>

<section class="panel">
  <h2>Por generar <span class="badge"><?= count($pendientes) ?></span></h2>
  <?php if (!$pendientes): ?>
    <p>No hay envíos nacionales con pago confirmado esperando guía.<?= $sinPago ? " Hay $sinPago envío(s) nacional(es) esperando el pago." : '' ?></p>
  <?php else: ?>
  <table>
    <thead><tr><th>Pedido</th><th>Cliente</th><th>Destino</th><th>Empresa</th><th>Estado</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($pendientes as $v): ?>
      <tr>
        <td class="mono"><?= e($v['codigo']) ?></td>
        <td><?= e($v['cliente']) ?></td>
        <td><?= e($v['envio_ciudad'] ?? '—') ?></td>
        <td><?= e($v['envio_empresa'] ?? 'Por elegir') ?></td>
        <td><?= e($v['estado']) ?></td>
        <td><a class="btn chico" href="venta.php?id=<?= (int) $v['id'] ?>#guia">Generar guía</a></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
  <?php endif; ?>
</section>

<section class="panel">
  <h2>Guías generadas</h2>
  <form method="get" class="row">
    <div class="ancho2"><label for="q">Buscar</label><input id="q" name="q" value="<?= e($buscar) ?>" placeholder="N.º de guía, pedido, destinatario, ciudad o rastreo"></div>
    <div><button class="btn sec" type="submit">Buscar</button></div>
  </form>
  <?php if (!$guias): ?>
    <p><?= $buscar !== '' ? 'Sin resultados.' : 'Todavía no hay guías.' ?></p>
  <?php else: ?>
  <table>
    <thead><tr><th>Guía</th><th>Pedido</th><th>Destinatario</th><th>Destino</th><th>Empresa</th><th>Rastreo</th><th>Fecha</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($guias as $g): ?>
      <tr>
        <td class="mono"><strong><?= e($g['numero']) ?></strong></td>
        <td class="mono"><a href="venta.php?id=<?= (int) $g['venta_id'] ?>"><?= e($g['codigo']) ?></a></td>
        <td><?= e($g['dest_nombre']) ?></td>
        <td><?= e($g['dest_ciudad']) ?>, <?= e($g['dest_estado']) ?></td>
        <td><?= e($g['empresa']) ?><br><small class="hint"><?= e($g['modalidad_pago']) ?></small></td>
        <td class="mono"><?= $g['rastreo_empresa'] ? e($g['rastreo_empresa']) : '<a href="venta.php?id=' . (int) $g['venta_id'] . '#guia">Agregar</a>' ?></td>
        <td><?= e(date('d/m/Y', strtotime($g['creado']))) ?></td>
        <td><a class="btn sec chico" href="guia.php?id=<?= (int) $g['id'] ?>" target="_blank" rel="noopener">Imprimir</a></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
  <?php endif; ?>
</section>
<?php pie($u);
