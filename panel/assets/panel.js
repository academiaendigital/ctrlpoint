// Panel CTRL+ · scripts sin dependencias (CSP: solo 'self', sin JS en línea)
(function () {
  'use strict';

  // Vista previa del precio de venta en la ficha de producto (la regla real se aplica en el servidor)
  var calc = document.getElementById('calc');
  if (calc) {
    var costo = document.getElementById('costo_usd');
    var margen = document.getElementById('margen');
    var pv = document.getElementById('pv');
    var pvbs = document.getElementById('pvbs');
    var num = function (v) { return parseFloat(String(v).replace(',', '.')); };
    var fmt = function (n, pre) { return pre + n.toLocaleString('es-VE', { minimumFractionDigits: 2, maximumFractionDigits: 2 }); };
    var actualizar = function () {
      var c = num(costo.value);
      if (isNaN(c)) { pv.textContent = '—'; pvbs.textContent = ''; return; }
      var m = margen.value.trim() === '' ? num(calc.dataset.margen) : num(margen.value);
      var r = num(calc.dataset.redondeo) || 1;
      var bruto = Math.round(c * (1 + m / 100) * 100) / 100;
      var precio = Math.round(Math.ceil(Math.round(bruto / r * 1e6) / 1e6) * r * 100) / 100;
      pv.textContent = fmt(precio, '$');
      var t = num(calc.dataset.tasa);
      pvbs.textContent = isNaN(t) ? '' : fmt(Math.round(precio * t * (1 + (num(calc.dataset.dif) || 0) / 100) * 100) / 100, 'Bs ');
    };
    costo.addEventListener('input', actualizar);
    margen.addEventListener('input', actualizar);
  }

  // Rótulo de guía: QR y botón de imprimir
  var qr = document.querySelector('[data-qr]');
  if (qr && typeof qrcode === 'function') {
    var q = qrcode(0, 'M');
    q.addData(qr.getAttribute('data-qr'));
    q.make();
    var svg = new DOMParser().parseFromString(q.createSvgTag({ cellSize: 4, margin: 0, scalable: true }), 'image/svg+xml').documentElement;
    qr.appendChild(document.importNode(svg, true));
  }
  var imprimir = document.getElementById('imprimir');
  if (imprimir) imprimir.addEventListener('click', function () { window.print(); });
})();

// Modo claro / oscuro
(function () {
  'use strict';
  var b = document.getElementById('tema');
  if (!b) return;
  b.addEventListener('click', function () {
    var t = document.documentElement.getAttribute('data-tema') === 'claro' ? 'oscuro' : 'claro';
    document.documentElement.setAttribute('data-tema', t);
    try { localStorage.setItem('ctrlp-tema', t); } catch (e) {}
  });
})();

// Contador de la meta descripción
(function () {
  var m = document.getElementById('meta_descripcion'), n = document.getElementById('meta-n');
  if (!m || !n) return;
  var f = function () { n.textContent = m.value.length; n.parentNode.classList.toggle('largo', m.value.length > 155); };
  m.addEventListener('input', f); f();
})();

// Nueva venta: filas de productos dinámicas y campos de entrega según el tipo
(function () {
  'use strict';
  var box = document.getElementById('items'), add = document.getElementById('agregar-item');
  if (box && add) {
    var max = parseInt(add.getAttribute('data-max'), 10) || 30;
    var sync = function () {
      var rows = box.querySelectorAll('.item');
      rows.forEach(function (r) { var b = r.querySelector('[data-quitar]'); if (b) b.hidden = rows.length < 2; });
      add.disabled = rows.length >= max;
    };
    add.addEventListener('click', function () {
      var src = box.querySelector('.item'); if (!src) return;
      var row = src.cloneNode(true);
      row.querySelector('select').value = '0';
      row.querySelector('input').value = '1';
      box.appendChild(row); sync();
      row.querySelector('select').focus();
    });
    box.addEventListener('click', function (ev) {
      var b = ev.target.closest('[data-quitar]'); if (!b) return;
      var rows = box.querySelectorAll('.item');
      if (rows.length > 1) { b.closest('.item').remove(); sync(); }
    });
    sync();
  }
  var tipo = document.getElementById('envio_tipo');
  if (tipo) {
    var vis = function () {
      document.querySelectorAll('[data-envio]').forEach(function (el) { el.hidden = el.getAttribute('data-envio') !== tipo.value; });
    };
    tipo.addEventListener('change', vis); vis();
  }
  // Ciudades sugeridas según el estado (se puede escribir otra)
  document.querySelectorAll('input[data-ciudades]').forEach(function (inp) {
    var data = {}; try { data = JSON.parse(inp.getAttribute('data-ciudades')) || {}; } catch (e) {}
    var est = document.getElementById(inp.getAttribute('data-estado'));
    var dl = document.getElementById(inp.getAttribute('list'));
    if (!est || !dl) return;
    var fill = function () {
      dl.textContent = '';
      (data[est.value] || []).forEach(function (c) { var o = document.createElement('option'); o.value = c; dl.appendChild(o); });
    };
    est.addEventListener('change', fill); fill();
  });
})();
