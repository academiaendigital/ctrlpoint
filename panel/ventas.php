<?php
declare(strict_types=1);
require __DIR__ . '/app/bootstrap.php';
$u = requiere_sesion();

$estados = ['Nuevo', 'Esperando pago', 'Pago verificado', 'Preparado', 'Despachado', 'Entregado', 'Cancelado'];
$estado = is_string($_GET['estado'] ?? null) && in_array($_GET['estado'], $estados, true) ? $_GET['estado'] : '';
$busca = is_string($_GET['q'] ?? null) ? mb_substr(trim($_GET['q']), 0, 60) : '';
$conVend = vendedor_disponible();
$vend = $conVend ? vendedores() : [];
$fv = is_string($_GET['vendedor'] ?? null) ? $_GET['vendedor'] : '';
if (!in_array($fv, ['', 'online', 'sin'], true) && !(preg_match('/^u(\d+)$/', $fv, $m) && isset($vend[(int) $m[1]]))) $fv = '';

$sql = "SELECT v.*, (SELECT p.estado FROM pagos p WHERE p.venta_id = v.id ORDER BY p.id DESC LIMIT 1) AS pago_estado,
               (SELECT g.numero FROM guias g WHERE g.venta_id = v.id LIMIT 1) AS guia" .
       ($conVend ? ", uv.nombre AS vendedor_nombre FROM ventas v LEFT JOIN usuarios uv ON uv.id = v.vendedor_id" : " FROM ventas v") . " WHERE 1=1";
$par = [];
if ($conVend && $fv === 'online') $sql .= " AND v.canal = 'online'";
elseif ($conVend && $fv === 'sin') $sql .= ' AND v.canal IS NULL';
elseif ($conVend && $fv !== '') { $sql .= " AND v.canal = 'vendedor' AND v.vendedor_id = ?"; $par[] = (int) substr($fv, 1); }
if ($estado !== '') { $sql .= ' AND v.estado = ?'; $par[] = $estado; }
if ($busca !== '') { $sql .= ' AND (v.codigo LIKE ? OR v.cliente LIKE ? OR v.telefono LIKE ?)'; $like = '%' . addcslashes($busca, '%_\\') . '%'; array_push($par, $like, $like, $like); }
$sql .= ' ORDER BY v.id DESC LIMIT 200';
$ventas = q($sql, $par)->fetchAll();

// Total por vendedor (sin ventas canceladas), con los mismos filtros de búsqueda y estado
$totales = [];
if ($conVend) {
    $ts = "SELECT v.canal, v.vendedor_id, uv.nombre AS vendedor_nombre, COUNT(*) n, SUM(v.total_usd) t
           FROM ventas v LEFT JOIN usuarios uv ON uv.id = v.vendedor_id WHERE v.estado <> 'Cancelado'";
    $tp = [];
    if ($estado !== '') { $ts .= ' AND v.estado = ?'; $tp[] = $estado; }
    if ($busca !== '') { $ts .= ' AND (v.codigo LIKE ? OR v.cliente LIKE ? OR v.telefono LIKE ?)'; array_push($tp, $like, $like, $like); }
    $ts .= ' GROUP BY v.canal, v.vendedor_id, uv.nombre ORDER BY t DESC';
    $totales = q($ts, $tp)->fetchAll();
}

cabecera('Ventas', $u, 'ventas.php');
?>
<div class="titulo">
  <h1>Ventas</h1>
  <div class="acciones"><a class="btn" href="venta_nueva.php">+ Nueva venta</a></div>
</div>
<form class="panel row" method="get" action="ventas.php">
  <div><label for="q">Buscar</label><input id="q" name="q" value="<?= e($busca) ?>" placeholder="Código, cliente o teléfono"></div>
  <div><label for="estado">Estado</label><select id="estado" name="estado"><option value="">Todos</option><?= opciones($estados, $estado) ?></select></div>
  <?php if ($conVend): ?>
  <div><label for="vendedor">Vendido por</label><select id="vendedor" name="vendedor"><option value="">Todos</option>
    <?php foreach ($vend as $vid => $vn): ?><option value="u<?= (int) $vid ?>"<?= $fv === 'u' . $vid ? ' selected' : '' ?>><?= e($vn) ?></option><?php endforeach; ?>
    <option value="online"<?= $fv === 'online' ? ' selected' : '' ?>>Online (WhatsApp)</option>
    <option value="sin"<?= $fv === 'sin' ? ' selected' : '' ?>>Sin registrar</option>
  </select></div>
  <?php endif; ?>
  <div><button class="btn sec" type="submit">Filtrar</button></div>
</form>
<?php if ($totales): ?>
<div class="vend-tot">
  <?php foreach ($totales as $t): ?>
    <div class="vt<?= $t['canal'] === 'online' ? ' on' : ($t['canal'] === null ? ' sin' : '') ?>"><span><?= e(vendido_por($t)) ?></span><strong><?= usd($t['t']) ?></strong><small><?= (int) $t['n'] ?> venta<?= (int) $t['n'] === 1 ? '' : 's' ?></small></div>
  <?php endforeach; ?>
</div>
<p class="hint">Totales sin ventas canceladas<?= $estado !== '' || $busca !== '' ? ', con el filtro aplicado' : '' ?>.</p>
<?php endif; ?>
<div class="panel scroll">
  <table>
    <thead><tr><th>Código</th><th>Fecha</th><th>Cliente</th><?= $conVend ? '<th>Vendido por</th>' : '' ?><th class="num">Total</th><th>Pago</th><th>Estado</th><th>Envío</th></tr></thead>
    <tbody>
    <?php foreach ($ventas as $v): ?>
      <tr>
        <td class="mono"><a href="venta.php?id=<?= (int) $v['id'] ?>"><?= e($v['codigo']) ?></a></td>
        <td><?= e(date('d/m/y', strtotime($v['creado']))) ?></td>
        <td><?= e($v['cliente']) ?></td>
        <?php if ($conVend): ?><td><?= $v['canal'] === null ? '<span class="hint">Sin registrar</span>' : e(vendido_por($v)) ?></td><?php endif; ?>
        <td class="num"><?= usd($v['total_usd']) ?></td>
        <td><?= $v['pago_estado'] ? insignia($v['pago_estado']) : '—' ?></td>
        <td><?= insignia($v['estado']) ?></td>
        <td><?= e(['retiro' => 'Retiro', 'delivery' => 'Delivery', 'nacional' => 'Nacional'][$v['envio_tipo']]) ?>
          <?= $v['envio_tipo'] === 'nacional' ? '· ' . e($v['envio_empresa']) . ' · ' . e($v['envio_ciudad']) . ($v['guia'] ? ' <span class="badge ok">' . e($v['guia']) . '</span>' : '') : '' ?></td>
      </tr>
    <?php endforeach; ?>
    <?php if (!$ventas): ?><tr><td colspan="<?= $conVend ? 8 : 7 ?>" class="hint">No hay ventas con ese filtro.</td></tr><?php endif; ?>
    </tbody>
  </table>
</div>
<?php pie($u);
