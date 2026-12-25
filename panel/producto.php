<?php
declare(strict_types=1);
require __DIR__ . '/app/bootstrap.php';
$u = requiere_sesion();

$id = ent('id', $_GET);
$p = $id ? q('SELECT * FROM productos WHERE id = ?', [$id])->fetch() : null;
if ($id && !$p) { http_response_code(404); exit('Producto no encontrado.'); }

function slug(string $s): string
{
    $s = mb_strtolower($s);
    $s = strtr($s, ['á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u', 'ü' => 'u', 'ñ' => 'n', '&' => 'y']);
    return trim(substr(preg_replace('/[^a-z0-9]+/', '-', $s), 0, 80), '-');
}

function siguiente_sku(): string
{
    $max = (int) q("SELECT COALESCE(MAX(CAST(SUBSTRING(sku, 4) AS UNSIGNED)), 0) FROM productos WHERE sku REGEXP '^CP-[0-9]+$'")->fetchColumn();
    return sprintf('CP-%03d', $max + 1);
}

$errores = [];
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $accion = txt('accion', 20);

    if ($accion === 'guardar') {
        $datos = [
            'sku' => strtoupper(txt('sku', 20)),
            'nombre' => txt('nombre', 160),
            'slug' => slug(txt('slug', 80) ?: txt('nombre', 160)),
            'costo_usd' => dec('costo_usd'),
            'margen' => txt('margen') === '' ? null : dec('margen'),
            'stock_minimo' => max(0, ent('stock_minimo')),
            'activo' => isset($_POST['activo']) ? 1 : 0,
        ];
        // SEO (vacío = se genera solo); null si el campo queda vacío
        $seo = array_map(fn ($x) => $x === '' ? null : $x,
            [txt('marca', 60), txt('descripcion', DESC_MAX), txt('meta_descripcion', 170)]);
        $catId = ent('categoria_id');
        $catNueva = txt('categoria_nueva', 60);
        // SKU automático para productos nuevos: sigue la serie CP-### sin repetir
        if ($datos['sku'] === '' && !$p) $datos['sku'] = siguiente_sku();
        if (!preg_match('/^[A-Z0-9-]{2,20}$/', $datos['sku'])) $errores[] = 'SKU: solo letras, números y guiones (ej. CP-015).';
        if ($datos['nombre'] === '') $errores[] = 'El nombre es obligatorio.';
        if ($datos['costo_usd'] === null || $datos['costo_usd'] < 0) $errores[] = 'Costo en USD no válido.';
        if (txt('margen') !== '' && ($datos['margen'] === null || $datos['margen'] < 0 || $datos['margen'] > 500)) $errores[] = 'Margen entre 0 y 500 %, o vacío para usar el global.';
        if ($catNueva === '' && !q('SELECT 1 FROM categorias WHERE id = ?', [$catId])->fetchColumn()) $errores[] = 'Elige o escribe una categoría.';
        $dup = q('SELECT id FROM productos WHERE (sku = ? OR slug = ?) AND id <> ?', [$datos['sku'], $datos['slug'], $id])->fetchColumn();
        if ($dup) $errores[] = 'Ya existe otro producto con ese SKU o slug.';

        if (!$errores) {
            if ($catNueva !== '') {
                q('INSERT INTO categorias (nombre) VALUES (?) ON DUPLICATE KEY UPDATE id = LAST_INSERT_ID(id)', [$catNueva]);
                $catId = (int) db()->lastInsertId();
            }
            $datos['categoria_id'] = $catId;
            if ($p) {
                q('UPDATE productos SET sku=?, nombre=?, slug=?, costo_usd=?, margen=?, stock_minimo=?, activo=?, categoria_id=? WHERE id=?',
                    [...array_values($datos), $id]);
                if (seo_disponible()) q('UPDATE productos SET marca=?, descripcion=?, meta_descripcion=? WHERE id=?', [...$seo, $id]);
                $cambios = [];
                if ((float) $p['costo_usd'] !== (float) $datos['costo_usd']) $cambios[] = "costo {$p['costo_usd']}→{$datos['costo_usd']}";
                if ($p['margen'] !== ($datos['margen'] === null ? null : number_format($datos['margen'], 2, '.', ''))) $cambios[] = 'margen ' . ($p['margen'] ?? 'global') . '→' . ($datos['margen'] ?? 'global');
                bitacora("Editó producto {$datos['sku']}" . ($cambios ? ' (' . implode(', ', $cambios) . ')' : ''));
            } else {
                $stockInicial = max(0, ent('stock_inicial'));
                db()->beginTransaction();
                q('INSERT INTO productos (sku, nombre, slug, costo_usd, margen, stock_minimo, activo, categoria_id, stock) VALUES (?,?,?,?,?,?,?,?,?)',
                    [...array_values($datos), $stockInicial]);
                $id = (int) db()->lastInsertId();
                if (seo_disponible()) q('UPDATE productos SET marca=?, descripcion=?, meta_descripcion=? WHERE id=?', [...$seo, $id]);
                if ($stockInicial > 0) q("INSERT INTO movimientos_stock (producto_id, cantidad, motivo, nota, usuario_id) VALUES (?, ?, 'compra', 'Stock inicial', ?)", [$id, $stockInicial, $u['id']]);
                db()->commit();
                bitacora("Creó producto {$datos['sku']} (costo {$datos['costo_usd']})");
            }
            flash('ok', 'Producto guardado. Precio de venta: ' . usd(precio_venta($datos['costo_usd'], $datos['margen'] === null ? null : (string) $datos['margen'])));
            ir('producto.php?id=' . $id);
        }
    } elseif (in_array($accion, ['fotos', 'principal', 'borrafoto'], true) && $p) {
        try {
            if ($accion === 'fotos') {
                [$n, $errs] = subir_fotos($id, $p['slug'], is_array($_FILES['fotos'] ?? null) ? $_FILES['fotos'] : [], (int) $u['id']);
                $errores = $errs;
                if ($n) flash('ok', $n === 1 ? 'Foto subida.' : "$n fotos subidas.");
                if (!$errs) ir('producto.php?id=' . $id . '#fotos');
                if ($n === 0 && !$errs) $errores[] = 'Elige al menos una foto.';
            } elseif ($accion === 'principal') {
                foto_principal($id, ent('foto'), (int) $u['id']);
                flash('ok', 'Foto principal actualizada.');
                ir('producto.php?id=' . $id . '#fotos');
            } else {
                borrar_foto($id, ent('foto'), (int) $u['id']);
                flash('info', 'Foto eliminada.');
                ir('producto.php?id=' . $id . '#fotos');
            }
        } catch (ErrorVenta $ex) {
            $errores[] = $ex->getMessage();
        }
    } elseif ($accion === 'stock' && $p) {
        $cant = ent('cantidad');
        $motivo = uno_de(txt('motivo', 20), ['compra', 'ajuste', 'devolucion'], 'ajuste');
        $nota = txt('nota', 160);
        if ($cant === 0) {
            $errores[] = 'Indica una cantidad distinta de cero (negativa para restar).';
        } else {
            db()->beginTransaction();
            $ok = $cant > 0
                ? q('UPDATE productos SET stock = stock + ? WHERE id = ?', [$cant, $id])->rowCount()
                : q('UPDATE productos SET stock = stock - ? WHERE id = ? AND stock >= ?', [-$cant, $id, -$cant])->rowCount();
            if ($ok) {
                q('INSERT INTO movimientos_stock (producto_id, cantidad, motivo, nota, usuario_id) VALUES (?,?,?,?,?)', [$id, $cant, $motivo, $nota ?: null, $u['id']]);
                db()->commit();
                bitacora("Stock {$p['sku']}: " . ($cant > 0 ? '+' : '') . "$cant ($motivo)");
                flash('ok', 'Movimiento registrado.');
                ir('producto.php?id=' . $id);
            }
            db()->rollBack();
            $errores[] = 'No hay suficiente stock para restar esa cantidad.';
        }
    }
}

$categorias = q('SELECT id, nombre FROM categorias ORDER BY nombre')->fetchAll();
$movs = $p ? q('SELECT m.*, u.nombre AS usuario, v.codigo FROM movimientos_stock m LEFT JOIN usuarios u ON u.id = m.usuario_id LEFT JOIN ventas v ON v.id = m.venta_id WHERE m.producto_id = ? ORDER BY m.id DESC LIMIT 30', [$id])->fetchAll() : [];
$v = fn(string $k, $d = '') => e($_POST[$k] ?? $p[$k] ?? $d);
$tasa = tasa_vigente();

cabecera($p ? $p['nombre'] : 'Nuevo producto', $u, 'productos.php');
?>
<p><a href="productos.php">← Inventario</a></p>
<div class="titulo"><h1><?= $p ? e($p['nombre']) : 'Nuevo producto' ?></h1><?php if ($p): ?><div class="acciones"><a class="btn sec" href="vista_previa.php?id=<?= (int) $p['id'] ?>"><svg class="i" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="4" width="18" height="13" rx="2"/><path d="M8 21h8M12 17v4"/></svg> Vista previa en la web</a></div><?php endif; ?></div>
<?php foreach ($errores as $err): ?><p class="flash bad"><?= e($err) ?></p><?php endforeach; ?>

<form class="panel" method="post" action="producto.php<?= $p ? '?id=' . $id : '' ?>">
  <?= csrf_field() ?><input type="hidden" name="accion" value="guardar">
  <div class="row">
    <div><label for="sku">SKU</label><input id="sku" name="sku"<?= $p ? ' required' : '' ?> maxlength="20" value="<?= $v('sku') ?>" placeholder="<?= $p ? '' : 'Automático: ' . e(siguiente_sku()) ?>"></div>
    <div class="ancho2"><label for="nombre">Nombre</label><input id="nombre" name="nombre" required maxlength="160" value="<?= $v('nombre') ?>"></div>
  </div>
  <div class="row">
    <div><label for="categoria_id">Categoría</label><select id="categoria_id" name="categoria_id">
      <?php foreach ($categorias as $c): ?><option value="<?= (int) $c['id'] ?>"<?= (string) ($_POST['categoria_id'] ?? $p['categoria_id'] ?? '') === (string) $c['id'] ? ' selected' : '' ?>><?= e($c['nombre']) ?></option><?php endforeach; ?>
    </select></div>
    <div><label for="categoria_nueva">…o nueva categoría</label><input id="categoria_nueva" name="categoria_nueva" maxlength="60" value="<?= e($_POST['categoria_nueva'] ?? '') ?>"></div>
    <div><label for="slug">Slug (URL)</label><input id="slug" name="slug" maxlength="80" value="<?= $v('slug') ?>" placeholder="se genera del nombre"></div>
  </div>
  <div class="row" id="calc" data-margen="<?= e(ajuste('margen_ganancia', '30')) ?>" data-redondeo="<?= e(ajuste('redondeo_usd', '1')) ?>" data-tasa="<?= e($tasa['usd_bs'] ?? '') ?>" data-dif="<?= e(ajuste('diferencial_bs')) ?>">
    <div><label for="costo_usd">Costo USD</label><input id="costo_usd" name="costo_usd" required inputmode="decimal" value="<?= $v('costo_usd') ?>"></div>
    <div><label for="margen">Margen % (vacío = global <?= e(ajuste('margen_ganancia', '30')) ?> %)</label><input id="margen" name="margen" inputmode="decimal" value="<?= $v('margen') ?>"></div>
    <div><label for="stock_minimo">Stock mínimo</label><input id="stock_minimo" name="stock_minimo" type="number" min="0" value="<?= $v('stock_minimo', '1') ?>"></div>
    <?php if (!$p): ?><div><label for="stock_inicial">Stock inicial</label><input id="stock_inicial" name="stock_inicial" type="number" min="0" value="<?= e($_POST['stock_inicial'] ?? '0') ?>"></div><?php endif; ?>
  </div>
  <p class="precio">Precio de venta: <strong id="pv"><?= $p ? usd(precio_venta($p['costo_usd'], $p['margen'])) : '—' ?></strong> <span id="pvbs" class="hint"><?= $p && $tasa ? bs(a_bs(precio_venta($p['costo_usd'], $p['margen']), (float) $tasa['usd_bs'])) : '' ?></span></p>
  <?php if (seo_disponible()):
      $pvSeo = $p ? precio_venta($p['costo_usd'], $p['margen']) : null;
      $auto = meta_auto(['nombre' => $_POST['nombre'] ?? $p['nombre'] ?? '', 'descripcion' => $_POST['descripcion'] ?? $p['descripcion'] ?? ''], $pvSeo); ?>
  <fieldset class="seo">
    <legend>Ficha en la tienda y Google</legend>
    <div class="row">
      <div><label for="marca">Marca</label><input id="marca" name="marca" maxlength="60" value="<?= $v('marca') ?>" placeholder="Ej.: NEEWER"></div>
    </div>
    <label for="descripcion">Descripción del producto</label>
    <textarea id="descripcion" name="descripcion" rows="6" maxlength="<?= DESC_MAX ?>" placeholder="Qué es, para qué sirve y sus datos técnicos. Solo datos confirmados por el fabricante."><?= $v('descripcion') ?></textarea>
    <label for="meta_descripcion">Meta descripción (lo que muestra Google) <span class="hint"><span id="meta-n">0</span>/<?= META_MAX ?></span></label>
    <textarea id="meta_descripcion" name="meta_descripcion" rows="2" maxlength="170" placeholder="Vacío = automática: <?= e($auto) ?>"><?= $v('meta_descripcion') ?></textarea>
    <p class="hint">Si la dejas vacía se usa la automática. Ideal: 120 a <?= META_MAX ?> caracteres.<?php if ($p): ?> <a href="../producto/<?= e($p['slug']) ?>/" target="_blank" rel="noopener">Ver ficha en la tienda</a><?php endif; ?></p>
  </fieldset>
  <?php else: ?>
  <p class="flash bad">Para editar descripción y meta descripción, importa <code>migracion-2026-12-seo.sql</code> en phpMyAdmin.</p>
  <?php endif; ?>
  <div class="row">
    <div class="check"><label><input type="checkbox" name="activo" value="1"<?= ($p['activo'] ?? 1) ? ' checked' : '' ?>> Visible en la tienda</label></div>
    <div><button class="btn" type="submit">Guardar</button></div>
  </div>
</form>

<?php if ($p): $galeria = fotos_de($id); ?>
<section class="panel" id="fotos">
  <h2>Fotos · <?= count($galeria) ?> de <?= FOTOS_POR_PRODUCTO ?></h2>
  <?php if (!fotos_disponible()): ?>
    <p class="flash warn">Para activar las fotos, importa una vez <span class="mono">db/migracion-2026-12-fotos.sql</span> en phpMyAdmin.</p>
  <?php else: ?>
    <?php if (!$galeria): $f0 = foto_producto($p['slug']); ?>
      <p class="hint">Aún no hay fotos subidas<?= $f0 ? '; la tienda usa la foto que viene con el sitio' : '' ?>. La primera que subas será la principal (miniatura).</p>
      <?php if ($f0): ?><div class="galeria"><figure><img src="<?= e($f0) ?>" alt="" width="140" height="140"><figcaption>Foto del sitio</figcaption></figure></div><?php endif; ?>
    <?php else: ?>
      <div class="galeria">
      <?php foreach ($galeria as $i => $f): ?>
        <figure<?= $i === 0 ? ' class="principal"' : '' ?>>
          <a href="../<?= e($f['url']) ?>" target="_blank" rel="noopener"><img src="../<?= e($f['mini']) ?>" alt="Foto <?= $i + 1 ?> de <?= e($p['nombre']) ?>" width="140" height="140" loading="lazy"></a>
          <figcaption><?= $i === 0 ? '<span class="badge ok">Principal</span>' : '' ?>
            <?php if ($i > 0): ?><form method="post" action="producto.php?id=<?= $id ?>" class="inline"><?= csrf_field() ?><input type="hidden" name="accion" value="principal"><input type="hidden" name="foto" value="<?= $f['id'] ?>"><button class="btn sec chico" type="submit">Hacer principal</button></form><?php endif; ?>
            <form method="post" action="producto.php?id=<?= $id ?>" class="inline"><?= csrf_field() ?><input type="hidden" name="accion" value="borrafoto"><input type="hidden" name="foto" value="<?= $f['id'] ?>"><button class="btn sec chico" type="submit" aria-label="Eliminar foto <?= $i + 1 ?>">Eliminar</button></form>
          </figcaption>
        </figure>
      <?php endforeach; ?>
      </div>
    <?php endif; ?>
    <?php if (count($galeria) < FOTOS_POR_PRODUCTO): ?>
    <form method="post" action="producto.php?id=<?= $id ?>" enctype="multipart/form-data" class="row subir">
      <?= csrf_field() ?><input type="hidden" name="accion" value="fotos">
      <input type="hidden" name="MAX_FILE_SIZE" value="<?= FOTO_MAX_BYTES ?>">
      <div class="ancho2"><label for="fotos-in">Subir fotos (JPG, PNG o WebP · máx. 8 MB c/u · puedes elegir varias)</label>
        <input id="fotos-in" name="fotos[]" type="file" accept="image/jpeg,image/png,image/webp" multiple required></div>
      <div><button class="btn" type="submit">Subir</button></div>
    </form>
    <p class="hint">Consejo: fotos cuadradas, fondo claro, producto centrado. Se optimizan solas para que la tienda cargue rápido.</p>
    <?php endif; ?>
  <?php endif; ?>
</section>

<div class="grid2">
  <form class="panel" method="post" action="producto.php?id=<?= $id ?>">
    <h2>Movimiento de stock · actual: <?= (int) $p['stock'] ?></h2>
    <?= csrf_field() ?><input type="hidden" name="accion" value="stock">
    <div class="row">
      <div><label for="cantidad">Cantidad (+ entra, − sale)</label><input id="cantidad" name="cantidad" type="number" required></div>
      <div><label for="motivo">Motivo</label><select id="motivo" name="motivo"><?= opciones(['compra' => 'Compra / reposición', 'ajuste' => 'Ajuste (conteo, daño)', 'devolucion' => 'Devolución'], 'compra') ?></select></div>
    </div>
    <label for="nota">Nota</label><input id="nota" name="nota" maxlength="160">
    <p><button class="btn" type="submit">Registrar</button></p>
    <p class="hint">Las ventas descuentan stock solas al confirmar el pago.</p>
  </form>
  <div class="panel scroll">
    <h2>Historial</h2>
    <table><thead><tr><th>Fecha</th><th class="num">Cant.</th><th>Motivo</th><th>Detalle</th></tr></thead><tbody>
    <?php foreach ($movs as $m): ?>
      <tr><td><?= e(date('d/m/y H:i', strtotime($m['creado']))) ?></td><td class="num"><?= $m['cantidad'] > 0 ? '+' : '' ?><?= (int) $m['cantidad'] ?></td><td><?= e($m['motivo']) ?></td>
      <td><?= $m['codigo'] ? '<a href="venta.php?id=' . (int) $m['venta_id'] . '">' . e($m['codigo']) . '</a> ' : '' ?><?= e($m['nota']) ?> <span class="hint"><?= e($m['usuario']) ?></span></td></tr>
    <?php endforeach; ?>
    </tbody></table>
  </div>
</div>
<?php endif; ?>
<?php pie($u);
