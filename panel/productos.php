<?php
declare(strict_types=1);
require __DIR__ . '/app/bootstrap.php';
$u = requiere_sesion();

// Pausar / reactivar un producto en la tienda (sin borrar nada)
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && txt('accion', 10) === 'pausa') {
    $id = ent('id');
    $p = q('SELECT sku, activo FROM productos WHERE id = ?', [$id])->fetch();
    if ($p) {
        q('UPDATE productos SET activo = 1 - activo WHERE id = ?', [$id]);
        bitacora(($p['activo'] ? 'Pausó' : 'Reactivó') . " en la tienda {$p['sku']}");
        flash('ok', $p['activo'] ? "{$p['sku']} pausado: ya no se muestra en la tienda." : "{$p['sku']} activo de nuevo en la tienda.");
    }
    $volver = is_string($_POST['volver'] ?? null) && preg_match('~^[A-Za-z0-9_=&%+.-]*$~', $_POST['volver']) ? $_POST['volver'] : '';
    ir('productos.php' . ($volver !== '' ? '?' . $volver : ''));
}

$busca = is_string($_GET['q'] ?? null) ? mb_substr(trim($_GET['q']), 0, 60) : '';
$cat = ent('cat', $_GET);
$estado = uno_de(is_string($_GET['estado'] ?? null) ? $_GET['estado'] : '', ['', 'activos', 'pausados'], '');

$sql = 'SELECT p.*, c.nombre AS categoria FROM productos p JOIN categorias c ON c.id = p.categoria_id WHERE 1=1';
$par = [];
if ($estado === 'activos') $sql .= ' AND p.activo = 1';
if ($estado === 'pausados') $sql .= ' AND p.activo = 0';
if ($cat > 0) { $sql .= ' AND p.categoria_id = ?'; $par[] = $cat; }
if ($busca !== '') { $sql .= ' AND (p.nombre LIKE ? OR p.sku LIKE ?)'; $like = '%' . addcslashes($busca, '%_\\') . '%'; $par[] = $like; $par[] = $like; }
$sql .= ' ORDER BY c.nombre, p.nombre';
$productos = q($sql, $par)->fetchAll();
$categorias = q('SELECT id, nombre FROM categorias ORDER BY nombre')->fetchAll();
$tasa = tasa_vigente();
$volver = http_build_query(array_filter(['q' => $busca, 'cat' => $cat ?: '', 'estado' => $estado]));

// Catálogo público para la tienda: SIN costos ni márgenes
if (($_GET['exportar'] ?? '') === 'csv') {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="catalogo-ctrlplus-' . date('Ymd') . '.csv"');
    $out = fopen('php://output', 'w');
    fwrite($out, "\xEF\xBB\xBF");
    fputcsv($out, ['sku', 'slug', 'nombre', 'categoria', 'precio_usd', 'precio_bs', 'stock'], ';');
    foreach ($productos as $p) {
        if (!$p['activo']) continue;
        $pv = precio_venta($p['costo_usd'], $p['margen']);
        fputcsv($out, [$p['sku'], $p['slug'], $p['nombre'], $p['categoria'], number_format($pv, 2, '.', ''), $tasa ? number_format(a_bs($pv, (float) $tasa['usd_bs']), 2, '.', '') : '', $p['stock']], ';');
    }
    exit;
}

$fotos = fotos_todas();
$activos = count(array_filter($productos, fn($p) => $p['activo']));
cabecera('Inventario', $u, 'productos.php');
?>
<div class="titulo">
  <h1>Inventario</h1>
  <div class="acciones">
    <a class="btn sec" href="productos.php?exportar=csv">Exportar catálogo (sin costos)</a>
    <a class="btn" href="producto.php">+ Nuevo producto</a>
  </div>
</div>
<?php if (!$tasa): ?><p class="flash warn">Aún no hay tasa BCV: el panel la busca sola cada hora. También puedes <a href="ajustes.php">cargarla o actualizarla aquí</a>.</p><?php endif; ?>
<form class="panel row" method="get" action="productos.php">
  <div><label for="q">Buscar</label><input id="q" name="q" value="<?= e($busca) ?>" placeholder="Nombre o SKU"></div>
  <div><label for="cat">Categoría</label><select id="cat" name="cat"><option value="0">Todas</option>
    <?php foreach ($categorias as $c): ?><option value="<?= (int) $c['id'] ?>"<?= $cat === (int) $c['id'] ? ' selected' : '' ?>><?= e($c['nombre']) ?></option><?php endforeach; ?></select></div>
  <div><label for="estado">En la tienda</label><select id="estado" name="estado"><?= opciones(['' => 'Todos', 'activos' => 'Visibles', 'pausados' => 'Pausados'], $estado) ?></select></div>
  <div><button class="btn sec" type="submit">Filtrar</button></div>
</form>
<p class="hint"><?= count($productos) ?> productos · <?= $activos ?> visibles en la tienda<?= $tasa ? ' · Tasa BCV ' . e(number_format((float) $tasa['usd_bs'], 2, ',', '.')) . ' Bs/USD (' . e(date('d/m', strtotime($tasa['fecha']))) . ')' : '' ?></p>
<p class="leyenda"><span class="l-bajo">Stock bajo</span><span class="l-agotado">Agotado</span><span class="l-pausado">Pausado</span></p>
<div class="panel scroll">
  <table class="inv">
    <thead><tr><th class="foto"><span class="sr">Foto</span></th><th>Producto</th><th class="num">Costo</th><th class="num">Margen</th><th class="num">Precio $</th><th class="num">Precio Bs</th><th class="num">Stock</th><th>Tienda</th><th><span class="sr">Acciones</span></th></tr></thead>
    <tbody>
    <?php foreach ($productos as $p):
        $pv = precio_venta($p['costo_usd'], $p['margen']);
        $foto = foto_producto($p['slug'], $fotos[(int) $p['id']][0] ?? null); ?>
      <?php $cls = ['fila'];
        if (!$p['activo']) $cls[] = 'apagado';
        if ((int) $p['stock'] === 0) $cls[] = 'agotado'; elseif ($p['stock'] <= $p['stock_minimo']) $cls[] = 'bajo'; ?>
      <tr class="<?= implode(' ', $cls) ?>">
        <td class="foto" data-l="Foto"><?php if ($foto): ?><img src="<?= e($foto) ?>" alt="" width="48" height="48" loading="lazy" decoding="async"><?php else: ?><span class="sinfoto" title="Sin foto">—</span><?php endif; ?></td>
        <td class="prod"><a href="producto.php?id=<?= (int) $p['id'] ?>"><?= e($p['nombre']) ?></a><br><span class="hint mono"><?= e($p['sku']) ?></span> <span class="hint">· <?= e($p['categoria']) ?></span></td>
        <td class="num" data-l="Costo"><?= usd($p['costo_usd']) ?></td>
        <td class="num" data-l="Margen"><?= e(rtrim(rtrim(number_format(margen_de($p['margen']), 2, ',', ''), '0'), ',')) ?> %<?= $p['margen'] === null ? '' : ' <span class="badge info" title="Margen propio">propio</span>' ?></td>
        <td class="num pv" data-l="Precio $"><strong><?= usd($pv) ?></strong></td>
        <td class="num" data-l="Precio Bs"><?= $tasa ? bs(a_bs($pv, (float) $tasa['usd_bs'])) : '—' ?></td>
        <td class="num" data-l="Stock"><?= $p['stock'] <= $p['stock_minimo'] ? '<span class="badge ' . ($p['stock'] == 0 ? 'bad' : 'warn') . '">' . (int) $p['stock'] . '</span>' : (int) $p['stock'] ?></td>
        <td class="vis" data-l="Tienda"><?php if ($p['activo']): ?><span class="ojo on" title="Visible en la tienda"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg><span class="sr">Visible</span></span><?php else: ?><span class="ojo" title="Pausado: no se ve en la tienda"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.6-7 10-7c2.2 0 4 .8 5.5 1.9M22 12s-3.6 7-10 7c-2.2 0-4-.8-5.5-1.9"/><path d="M3 3l18 18"/></svg><span class="sr">Pausado</span></span><?php endif; ?></td>
        <td class="acc">
          <a class="btn sec ico" href="vista_previa.php?id=<?= (int) $p['id'] ?>" title="Vista previa en la web" aria-label="Vista previa de <?= e($p['nombre']) ?>"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="4" width="18" height="13" rx="2"/><path d="M8 21h8M12 17v4"/></svg></a>
          <a class="btn sec ico" href="producto.php?id=<?= (int) $p['id'] ?>" title="Editar" aria-label="Editar <?= e($p['nombre']) ?>"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 20h4L19 9l-4-4L4 16z"/><path d="m13.5 6.5 4 4"/></svg></a>
          <form method="post" action="productos.php" class="inline"><?= csrf_field() ?><input type="hidden" name="accion" value="pausa"><input type="hidden" name="id" value="<?= (int) $p['id'] ?>"><input type="hidden" name="volver" value="<?= e($volver) ?>">
            <button class="btn ico <?= $p['activo'] ? 'sec' : '' ?>" type="submit" title="<?= $p['activo'] ? 'Pausar (ocultar de la tienda)' : 'Activar (mostrar en la tienda)' ?>" aria-label="<?= ($p['activo'] ? 'Pausar ' : 'Activar ') . e($p['nombre']) ?>"><?php if ($p['activo']): ?><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 5v14M15 5v14"/></svg><?php else: ?><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 5v14l12-7z"/></svg><?php endif; ?></button></form>
        </td>
      </tr>
    <?php endforeach; ?>
    <?php if (!$productos): ?><tr><td colspan="9" class="hint">No hay productos con ese filtro.</td></tr><?php endif; ?>
    </tbody>
  </table>
</div>
<?php pie($u);
