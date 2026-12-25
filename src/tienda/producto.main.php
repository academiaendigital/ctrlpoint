<main id="inicio"><div class="wrap ficha-wrap">
  <nav class="crumbs" aria-label="Ruta"><a href="/">Inicio</a><span aria-hidden="true">/</span><a href="/catalogo/">Catálogo</a><span aria-hidden="true">/</span><?php if ($catKey): ?><a href="/catalogo/?cat=<?= e($catKey) ?>"><?= e($p['categoria']) ?></a><?php else: ?><span><?= e($p['categoria']) ?></span><?php endif; ?><span aria-hidden="true">/</span><span aria-current="page"><?= e($p['nombre']) ?></span></nav>
  <article class="card ficha" id="<?= e($slug) ?>" data-slug="<?= e($slug) ?>" data-cat="<?= e($catKey) ?>" data-name="<?= e(mb_strtolower($p['nombre'])) ?>" data-price="<?= e((string) $precio) ?>" data-stock="<?= $stock ?>" data-feat="0" data-order="0">
    <?php if ($fotos): ?>
    <div class="thumb thumb-<?= e($catKey) ?> has-img"><img src="<?= e($fotos[0]) ?>" alt="<?= e($p['nombre']) ?>" width="800" height="800" decoding="async" fetchpriority="high"></div>
    <?php else: ?>
    <div class="thumb thumb-<?= e($catKey) ?>" role="img" aria-label="<?= e($p['nombre']) ?>"><span class="ph">Foto pendiente</span></div>
    <?php endif; ?>
    <div class="card-body">
      <p class="card-cat"><?= e($p['categoria']) ?><?= $marca !== '' ? ' · ' . e($marca) : '' ?></p>
      <h1><?= e($p['nombre']) ?></h1>
      <?php if (!empty($b['s'])): ?><ul class="specs"><?php foreach ($b['s'] as $s): ?><li><?= e($s) ?></li><?php endforeach; ?></ul><?php endif; ?>
      <?php if ($desc !== ''): ?><div class="ficha-desc"><?php foreach (preg_split('/\R{2,}/u', $desc) as $par): ?><p><?= nl2br(e($par)) ?></p><?php endforeach; ?></div><?php endif; ?>
      <div class="card-foot">
        <div class="prices"><p class="price"><span>$</span><?= $money($precio) ?></p><p class="price-alt" hidden></p></div>
        <p class="stock"><?= $stock > 0 ? $stock . ($stock === 1 ? ' disponible' : ' disponibles') : 'Agotado' ?></p>
      </div>
      <button class="add" type="button" data-slug="<?= e($slug) ?>"<?= $stock > 0 ? '' : ' disabled' ?>><?= $stock > 0 ? 'Agregar al carrito' : 'Agotado' ?></button>
      <a class="btn btn-wa btn-block" href="https://wa.me/<?= $WA ?>?text=<?= rawurlencode('Hola, quiero información sobre: ' . $p['nombre']) ?>" target="_blank" rel="noopener">Preguntar por WhatsApp</a>
      <p class="ficha-nota">SKU <?= e($p['sku']) ?> · Precio en USD; en bolívares a tasa BCV. Delivery en San Juan de los Morros y envíos a toda Venezuela.</p>
    </div>
  </article>
</div></main>
