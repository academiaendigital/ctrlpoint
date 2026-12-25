<?php
/** Vista previa de la ficha de un producto tal como se ve en la tienda (también si está pausado). */
declare(strict_types=1);
define('VISTA_PREVIA', ($_GET['raw'] ?? '') === '1');
require __DIR__ . '/app/bootstrap.php';
$u = requiere_sesion();

$id = ent('id', $_GET);
$cols = seo_disponible() ? ', p.marca, p.descripcion, p.meta_descripcion' : '';
$p = q("SELECT p.id, p.sku, p.slug, p.nombre, p.costo_usd, p.margen, p.stock, p.activo, c.nombre AS categoria$cols
        FROM productos p JOIN categorias c ON c.id = p.categoria_id WHERE p.id = ?", [$id])->fetch();
if (!$p) { flash('bad', 'Ese producto no existe.'); ir('productos.php'); }

if (VISTA_PREVIA) {
    $html = render_ficha(preparar_ficha($p, fotos_todas(), raiz_sitio()));
    $aviso = $p['activo'] ? 'Vista previa · así se ve en la tienda' : 'Vista previa · PAUSADO: los clientes no lo ven';
    $html = preg_replace('~<html lang="es-VE">~', '<html lang="es-VE" data-preview="1">', $html, 1);
    $html = str_replace('content="index, follow"', 'content="noindex, nofollow"', $html);
    $html = preg_replace('~<body>~', '<body><div class="preview-bar' . ($p['activo'] ? '' : ' off') . '" role="status">' . e($aviso) . '</div>', $html, 1);
    echo $html;
    exit;
}

$modo = ($_GET['modo'] ?? '') === 'cel' ? 'cel' : 'pc';
cabecera('Vista previa · ' . $p['nombre'], $u, 'productos.php');
?>
<p><a href="productos.php">← Inventario</a></p>
<div class="titulo">
  <h1>Vista previa</h1>
  <div class="acciones">
    <nav class="seg" aria-label="Tamaño de pantalla">
      <a href="vista_previa.php?id=<?= (int) $p['id'] ?>"<?= $modo === 'pc' ? ' aria-current="page"' : '' ?>><svg class="i" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="4" width="18" height="13" rx="2"/><path d="M8 21h8M12 17v4"/></svg> Computadora</a>
      <a href="vista_previa.php?id=<?= (int) $p['id'] ?>&amp;modo=cel"<?= $modo === 'cel' ? ' aria-current="page"' : '' ?>><svg class="i" viewBox="0 0 24 24" aria-hidden="true"><rect x="7" y="2.5" width="10" height="19" rx="2.5"/><path d="M11 18.5h2"/></svg> Celular</a>
    </nav>
    <a class="btn sec" href="producto.php?id=<?= (int) $p['id'] ?>">Editar</a>
    <?php if ($p['activo']): ?><a class="btn sec" href="/producto/<?= e($p['slug']) ?>/" target="_blank" rel="noopener">Abrir en la tienda ↗</a><?php endif; ?>
  </div>
</div>
<p class="hint"><strong><?= e($p['nombre']) ?></strong> · <?= e($p['sku']) ?> · <?= $p['activo'] ? 'Visible en la tienda' : '<span class="badge warn">Pausado</span> Solo tú lo ves aquí: no está publicado.' ?></p>
<div class="previa <?= $modo ?>">
  <iframe src="vista_previa.php?id=<?= (int) $p['id'] ?>&amp;raw=1" title="Vista previa de <?= e($p['nombre']) ?> en la tienda" loading="eager"></iframe>
</div>
<?php pie($u);
