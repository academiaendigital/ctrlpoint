(function () {
  "use strict";
  var PRODUCTS = {"ulanzi-mt-78-tripode": {"n": "ULANZI MT-78 Trípode extensible de metal", "p": 91.0, "s": 2}, "kf-concept-sp25c": {"n": "K&F Concept SP25C Linterna RGB 25 W", "p": 117.0, "s": 1}, "neewer-fl10": {"n": "NEEWER BASICS FL10 Linterna 10 W", "p": 91.0, "s": 3}, "neewer-tl96-rgb": {"n": "NEEWER BASICS TL96 RGB Varilla magnética", "p": 124.0, "s": 1}, "neewer-gc30c": {"n": "NEEWER BASICS GC30C 30 W RGB inflable", "p": 156.0, "s": 1}, "neewer-sl30": {"n": "NEEWER SL30 Luz LED", "p": 52.0, "s": 2}, "neewer-gc21b": {"n": "NEEWER BASICS GC21B 21 W bicolor inflable", "p": 104.0, "s": 1}, "neewer-gc10b": {"n": "NEEWER GC10B Luz 10 W", "p": 59.0, "s": 1}, "neewer-tl21c-rgb": {"n": "NEEWER TL21C RGB", "p": 143.0, "s": 1}, "neewer-rgb62": {"n": "NEEWER RGB62 magnética con app", "p": 111.0, "s": 1}, "crucial-p310-1tb": {"n": "Crucial P310 SSD 1 TB M.2 2230", "p": 358.0, "s": 1}, "ulanzi-ma55-carcasa-ssd": {"n": "ULANZI MA55 Carcasa magnética para SSD", "p": 85.0, "s": 1}, "xp-pen-deco-01-v3": {"n": "XP-PEN Deco 01 V3 Tableta gráfica", "p": 98.0, "s": 1}, "xp-pen-deco-pro-mw-2": {"n": "XP-PEN Deco Pro MW 2.ª gen Tableta gráfica", "p": 195.0, "s": 1}, "combo-dji-mic-mini-2-cubierta": {"n": "Combo DJI Mic Mini 2 + cubierta magnética multicolor", "p": 154.0, "s": 2}, "qkz-file-blanco": {"n": "Audífonos QKZ FiLe con cable (blanco)", "p": 8.0, "s": 2}, "qkz-file-negro": {"n": "Audífonos QKZ FiLe con cable (negro)", "p": 8.0, "s": 2}, "qkz-file-purpura": {"n": "Audífonos QKZ FiLe con cable (púrpura)", "p": 8.0, "s": 2}, "ajazz-nk61": {"n": "Teclado mecánico AJAZZ NK61 60 % LED (negro)", "p": 61.0, "s": 1}, "ajazz-ak820": {"n": "Teclado mecánico gaming AJAZZ AK820 75 % (negro)", "p": 44.0, "s": 1}, "ajazz-ak992": {"n": "Teclado mecánico retro AJAZZ AK992 98 % (gris)", "p": 74.0, "s": 2}};
  var WA = "584127782492";
  var KEY = "ctrlpoint-cart";
  var cart = {};

  // 404: Ctrl + Z para volver atrás
  var undo = document.getElementById("nf-undo");
  if (undo) {
    var back = function () { if (history.length > 1 && document.referrer) history.back(); else location.href = "/"; };
    undo.addEventListener("click", back);
    document.addEventListener("keydown", function (ev) {
      var t = ev.target && ev.target.tagName;
      if ((ev.ctrlKey || ev.metaKey) && (ev.key === "z" || ev.key === "Z") && t !== "INPUT" && t !== "TEXTAREA") {
        ev.preventDefault(); undo.classList.add("is-down"); setTimeout(back, 180);
      }
    });
  }

  // Año del pie siempre al día, aunque la página se haya generado antes
  Array.prototype.forEach.call(document.querySelectorAll("[data-anio]"), function (n) { n.textContent = String(new Date().getFullYear()); });

  try {
    var saved = JSON.parse(localStorage.getItem(KEY) || "{}");
    // Solo se aceptan productos del catálogo y cantidades válidas
    Object.keys(saved).forEach(function (k) {
      var q = parseInt(saved[k], 10);
      if (PRODUCTS[k] && q > 0) cart[k] = Math.min(q, PRODUCTS[k].s);
    });
  } catch (e) {}

  var $ = function (id) { return document.getElementById(id); };
  var applyCatalog = null, addCard = null, setPhotos = function () {};
  var drawer = $("drawer"), scrim = $("scrim"), lines = $("lines");

  function money(v) { v = Math.round(v * 100) / 100; return v % 1 === 0 ? String(v) : v.toFixed(2).replace(".", ","); }
  // Moneda: $ (base) o Bs a tasa BCV publicada por el panel. Sin tasa, todo queda en $.
  var RATE = null, RATE_DATE = "", CUR = "usd";
  try { if (localStorage.getItem("ctrlp-moneda") === "bs") CUR = "bs"; } catch (e) {}
  var BSF = window.Intl ? new Intl.NumberFormat("es-VE", { minimumFractionDigits: 2, maximumFractionDigits: 2 }) : null;
  function bs(v) { var n = Math.round(v * RATE * 100) / 100; return "Bs " + (BSF ? BSF.format(n) : n.toFixed(2).replace(".", ",")); }
  function usd(v) { return "$" + money(v); }
  function fmt(v) { return CUR === "bs" && RATE ? bs(v) : usd(v); }
  function alt(v) { return RATE ? (CUR === "bs" ? usd(v) : bs(v)) : ""; }
  // Vista previa desde el panel: no toca el carrito real ni aplica pausas/precios publicados a la ficha
  var PREVIEW = document.documentElement.hasAttribute("data-preview");
  function save() { if (PREVIEW) return; try { localStorage.setItem(KEY, JSON.stringify(cart)); } catch (e) {} }
  function clean(s, max) { return String(s || "").replace(/[\u0000-\u001f<>]/g, "").trim().slice(0, max); }

  var opener = null;
  function openCart(ev) {
    opener = ev && ev.currentTarget ? ev.currentTarget : null;
    drawer.classList.add("open"); drawer.setAttribute("aria-hidden", "false");
    scrim.hidden = false; $("close-cart").focus();
  }
  function closeCart() {
    drawer.classList.remove("open"); drawer.setAttribute("aria-hidden", "true");
    scrim.hidden = true; (opener && opener.offsetParent ? opener : $("open-cart")).focus();
  }

  function message() {
    var out = ["Hola, quiero hacer este pedido:"], total = 0;
    Object.keys(cart).forEach(function (k) {
      var p = PRODUCTS[k], sub = Math.round(p.p * cart[k] * 100) / 100;
      total = Math.round((total + sub) * 100) / 100;
      out.push("• " + cart[k] + " x " + p.n + " — $" + money(sub));
    });
    out.push("Total: $" + money(total) + (RATE ? " (" + bs(total) + " a tasa BCV" + (RATE_DATE ? " del " + RATE_DATE : "") + ")" : ""));
    var name = clean($("c-name").value, 60), s = ship();
    if (name) out.push("Nombre: " + name);
    if (s.mode === "nacional") {
      out.push("Envío: nacional por " + (s.courier || "por indicar"));
      out.push("— Datos para la guía —");
      out.push("Recibe: " + (s.gname || "por indicar"));
      out.push("Cédula: " + (s.ci || "por indicar"));
      out.push("Teléfono: " + (s.tel || "por indicar"));
      out.push("Destino: " + (s.city || "por indicar") + ", " + (s.state || "por indicar"));
      out.push("Oficina o dirección: " + (s.office || "por indicar"));
    } else if (s.mode === "delivery") {
      out.push("Envío: delivery en San Juan de los Morros");
      out.push("Dirección: " + (s.addr || "por indicar"));
    } else out.push("Envío: retiro en tienda (San Juan de los Morros)");
    var ok = s.mode === "nacional" ? !!(s.gname && s.ci && s.tel && s.state && s.city && s.office) : s.mode === "delivery" ? !!s.addr : true;
    return { text: out.join("\n"), total: total, ok: ok };
  }

  function ship() {
    var r = document.querySelector('input[name="ship"]:checked');
    var ci = clean($("g-ci").value, 15).toUpperCase().replace(/[^VEJGP0-9-]/g, "");
    var tel = clean($("g-tel").value, 20).replace(/[^0-9+ -]/g, "");
    return { mode: r ? r.value : "retiro", city: clean($("c-city").value, 60), courier: clean($("c-courier").value, 20), addr: clean($("c-addr").value, 100),
      gname: clean($("g-name").value, 80), ci: /\d{6,}/.test(ci) ? ci : "", tel: tel.replace(/\D/g, "").length >= 10 ? tel : "",
      state: clean($("g-state").value, 30), office: clean($("g-office").value, 150) };
  }

  function render() {
    var keys = Object.keys(cart), count = 0;
    lines.textContent = "";
    keys.forEach(function (k) {
      var p = PRODUCTS[k], q = cart[k];
      count += q;
      var li = document.createElement("li"); li.className = "line";
      var n = document.createElement("span"); n.className = "line-name"; n.textContent = p.n;
      var pr = document.createElement("span"); pr.className = "line-price"; pr.textContent = fmt(p.p * q);
      var qty = document.createElement("span"); qty.className = "qty";
      var minus = document.createElement("button"); minus.type = "button"; minus.textContent = "−";
      minus.setAttribute("aria-label", "Quitar una unidad de " + p.n);
      minus.onclick = function () { setQty(k, q - 1); };
      var o = document.createElement("output"); o.textContent = q;
      var plus = document.createElement("button"); plus.type = "button"; plus.textContent = "+";
      plus.setAttribute("aria-label", "Agregar una unidad de " + p.n);
      plus.disabled = q >= p.s;
      plus.onclick = function () { setQty(k, q + 1); };
      qty.append(minus, o, plus);
      var rm = document.createElement("button"); rm.type = "button"; rm.className = "rm"; rm.textContent = "Quitar";
      rm.onclick = function () { setQty(k, 0); };
      li.append(n, pr, qty, rm);
      lines.appendChild(li);
    });
    var cc = $("cart-count");
    if (String(count) !== cc.textContent) { cc.classList.remove("bump"); void cc.offsetWidth; cc.classList.add("bump"); }
    cc.textContent = count;
    Array.prototype.forEach.call(document.querySelectorAll(".tab-count"), function (t) { t.textContent = count; t.hidden = !count; });
    $("cart-empty").hidden = keys.length > 0;
    updateLink();
  }

  function updateLink() {
    var m = message(), a = $("checkout"), has = Object.keys(cart).length > 0;
    $("total").textContent = fmt(m.total);
    var ta = $("total-alt"); if (ta) { ta.textContent = alt(m.total); ta.hidden = !RATE || !has; }
    a.href = "https://wa.me/" + WA + "?text=" + encodeURIComponent(m.text);
    var mode = ship().mode;
    $("ship-extra").hidden = mode !== "nacional";
    $("ship-local").hidden = mode !== "delivery";
    $("city-hint").hidden = m.ok;
    $("addr-hint").hidden = m.ok;
    a.setAttribute("aria-disabled", has && m.ok ? "false" : "true");
  }

  function setQty(k, q) {
    if (!PRODUCTS[k]) return;
    q = Math.max(0, Math.min(q, PRODUCTS[k].s));
    if (q === 0) delete cart[k]; else cart[k] = q;
    save(); render();
  }

  document.addEventListener("click", function (ev) {
    var b = ev.target.closest(".add");
    if (b) {
      var k = b.getAttribute("data-slug");
      setQty(k, (cart[k] || 0) + 1);
      b.classList.add("done"); b.textContent = "Agregado ✓";
      setTimeout(function () { b.classList.remove("done"); b.textContent = "Agregar al carrito"; }, 1200);
      openCart();
    }
  });
  $("open-cart").onclick = openCart;
  if ($("tab-cart")) $("tab-cart").onclick = openCart;
  // Menú hamburguesa (celular)
  var mb = $("menu-btn"), mn = $("mnav");
  if (mb && mn) {
    var setMenu = function (open) { mn.hidden = !open; document.body.classList.toggle("menu-open", open); mb.setAttribute("aria-expanded", open ? "true" : "false"); mb.setAttribute("aria-label", open ? "Cerrar menú" : "Abrir menú"); };
    mb.addEventListener("click", function () { setMenu(mn.hidden); });
    mn.addEventListener("click", function (ev) { if (ev.target.closest("a")) setMenu(false); });
    document.addEventListener("keydown", function (ev) { if (ev.key === "Escape" && !mn.hidden) { setMenu(false); mb.focus(); } });
    document.addEventListener("click", function (ev) { if (!mn.hidden && !mn.contains(ev.target) && !mb.contains(ev.target)) setMenu(false); });
  }
  // Menú inferior: marca la sección actual
  (function () {
    var path = location.pathname, tab = /\/catalogo\//.test(path) || /\/producto\//.test(path) ? "catalogo" : (path === "/" || /\/index\.html$/.test(path) ? "inicio" : "");
    var a = tab && document.querySelector('.tabbar [data-tab="' + tab + '"]');
    if (a) a.setAttribute("aria-current", "page");
  })();
  $("close-cart").onclick = closeCart;
  scrim.onclick = closeCart;
  document.addEventListener("keydown", function (e) { if (e.key === "Escape" && drawer.classList.contains("open")) closeCart(); });
  $("c-name").addEventListener("input", updateLink);
  $("c-city").addEventListener("input", updateLink);
  ["g-name", "g-ci", "g-tel", "g-office"].forEach(function (id) { $(id).addEventListener("input", updateLink); });
  $("g-state").addEventListener("change", updateLink);
  // El nombre del pedido sirve como destinatario si aún no se escribió
  $("c-name").addEventListener("change", function () { if (!$("g-name").value) { $("g-name").value = $("c-name").value; updateLink(); } });
  $("c-addr").addEventListener("input", updateLink);
  $("c-courier").addEventListener("change", updateLink);
  document.querySelectorAll('input[name="ship"]').forEach(function (r) { r.addEventListener("change", updateLink); });

  // Página de catálogo: categorías, búsqueda, orden y contador (estado en la URL para compartir)
  var grid = $("catalog-grid");
  if (grid) {
    var cards = Array.prototype.slice.call(grid.querySelectorAll(".card"));
    var links = Array.prototype.slice.call(document.querySelectorAll(".cat-link"));
    var cats = links.map(function (l) { return l.getAttribute("data-f"); });
    var sortSel = $("sort"), qIn = $("q"), side = document.querySelector(".cat-side"), toggle = $("cat-toggle");
    var ORDERS = ["relevancia", "precio-asc", "precio-desc", "nombre", "stock"];
    var params = new URLSearchParams(location.search);
    var current = cats.indexOf(params.get("cat")) !== -1 ? params.get("cat") : "all";
    qIn.value = clean(params.get("q"), 60);
    sortSel.value = ORDERS.indexOf(params.get("orden")) !== -1 ? params.get("orden") : "relevancia";
    var num = function (c, k) { return parseFloat(c.getAttribute("data-" + k)); };
    var CMP = {
      "relevancia": function (a, b) { return num(b, "feat") - num(a, "feat") || num(a, "order") - num(b, "order"); },
      "precio-asc": function (a, b) { return num(a, "price") - num(b, "price"); },
      "precio-desc": function (a, b) { return num(b, "price") - num(a, "price"); },
      "nombre": function (a, b) { return a.querySelector("h3").textContent.localeCompare(b.querySelector("h3").textContent, "es"); },
      "stock": function (a, b) { return num(b, "stock") - num(a, "stock") || num(a, "price") - num(b, "price"); }
    };
    var apply = function () {
      var q = clean(qIn.value, 60).toLowerCase(), shown = 0;
      links.forEach(function (l) {
        var on = l.getAttribute("data-f") === current;
        l.classList.toggle("is-on", on); l.setAttribute("aria-pressed", on ? "true" : "false");
        if (on) $("cat-current").textContent = l.firstChild.textContent;
      });
      cards.slice().sort(CMP[sortSel.value]).forEach(function (c) {
        var ok = c.getAttribute("data-off") !== "1" && (current === "all" || c.getAttribute("data-cat") === current) && c.getAttribute("data-name").indexOf(q) !== -1;
        c.hidden = !ok; if (ok) shown++;
        grid.appendChild(c);
      });
      $("n-results").textContent = shown;
      $("t-results").textContent = shown === 1 ? "resultado encontrado" : "resultados encontrados";
      $("empty").hidden = shown > 0;
      var u = new URLSearchParams();
      if (current !== "all") u.set("cat", current);
      if (q) u.set("q", q);
      if (sortSel.value !== "relevancia") u.set("orden", sortSel.value);
      try { history.replaceState(null, "", location.pathname + (u.toString() ? "?" + u : "") + location.hash); } catch (e) {}
    };
    var setOpen = function (o) { side.classList.toggle("open", o); toggle.setAttribute("aria-expanded", o ? "true" : "false"); };
    links.forEach(function (l) { l.onclick = function () { current = l.getAttribute("data-f"); setOpen(false); apply(); }; });
    toggle.onclick = function () { setOpen(!side.classList.contains("open")); };
    qIn.addEventListener("input", apply);
    sortSel.addEventListener("change", apply);
    $("reset").onclick = function () { current = "all"; qIn.value = ""; apply(); qIn.focus(); };
    apply();
    applyCatalog = apply;
    // Tarjeta para productos creados en el panel después de generar la tienda
    addCard = function (k, x) {
      var mk = function (tag, cls, txt) { var n = document.createElement(tag); if (cls) n.className = cls; if (txt != null) n.textContent = txt; return n; };
      var name = String(x.n).slice(0, 160), catName = String(x.c || "").slice(0, 60), catKey = "";
      links.forEach(function (l) { if (l.firstChild && l.firstChild.textContent === catName) catKey = l.getAttribute("data-f"); });
      var c = mk("article", "card");
      c.setAttribute("data-slug", k); c.setAttribute("data-cat", catKey); c.setAttribute("data-name", (name + " " + catName).toLowerCase());
      c.setAttribute("data-price", +x.p || 0); c.setAttribute("data-stock", +x.s || 0); c.setAttribute("data-feat", "0"); c.setAttribute("data-order", "999");
      var th = mk("div", "thumb" + (catKey ? " thumb-" + catKey : ""));
      th.appendChild(mk("span", "ph", "Foto pendiente")); c.appendChild(th);
      var body = mk("div", "card-body");
      body.appendChild(mk("p", "card-cat", catName));
      var h = mk("h3"), a = mk("a", "", name); a.href = "/producto/" + k + "/"; h.appendChild(a); body.appendChild(h);
      var foot = mk("div", "card-foot"), pr = mk("div", "prices"), p1 = mk("p", "price");
      p1.appendChild(mk("span", "", "$")); p1.appendChild(document.createTextNode(String(+x.p || 0)));
      var p2 = mk("p", "price-alt"); p2.hidden = true; pr.appendChild(p1); pr.appendChild(p2); foot.appendChild(pr);
      foot.appendChild(mk("p", "stock", "")); body.appendChild(foot);
      var add = mk("button", "add", "Agregar al carrito"); add.type = "button"; add.setAttribute("data-slug", k); body.appendChild(add);
      c.appendChild(body); grid.appendChild(c); cards.push(c);
    };
  }

  // Precios en la moneda elegida
  function paintPrices() {
    document.querySelectorAll(".card").forEach(function (c) {
      var v = parseFloat(c.getAttribute("data-price")), pr = c.querySelector(".price"), pa = c.querySelector(".price-alt");
      if (!pr || isNaN(v)) return;
      pr.textContent = "";
      if (CUR === "bs" && RATE) pr.textContent = bs(v);
      else { var sp = document.createElement("span"); sp.textContent = "$"; pr.append(sp, money(v)); }
      if (pa) { pa.textContent = alt(v); pa.hidden = !RATE; }
    });
    var cur = $("cur");
    if (cur) cur.querySelectorAll("button").forEach(function (b) { b.setAttribute("aria-pressed", b.getAttribute("data-cur") === CUR ? "true" : "false"); });
    render();
  }
  var curBox = $("cur");
  if (curBox) curBox.addEventListener("click", function (ev) {
    var b = ev.target.closest("button[data-cur]"); if (!b) return;
    CUR = b.getAttribute("data-cur");
    try { localStorage.setItem("ctrlp-moneda", CUR); } catch (e) {}
    paintPrices();
  });

  // Datos en vivo del panel: precio, stock, productos pausados y tasa BCV (sin costos ni márgenes).
  // Si el panel no responde, la tienda sigue funcionando con los precios publicados.
  if (window.fetch) fetch("/datos/tienda.json", { cache: "no-cache", credentials: "omit" })
    .then(function (r) { if (!r.ok) throw 0; return r.json(); })
    .then(function (d) { if (d && typeof d === "object") applyLive(d); })
    .catch(function () {});

  function applyLive(d) {
    var live = !PREVIEW && d.productos && typeof d.productos === "object" ? d.productos : {};
    if (d.tasa && d.tasa.bs > 0) {
      RATE = +d.tasa.bs;
      var f = String(d.tasa.fecha || "").split("-"); RATE_DATE = f.length === 3 ? f[2] + "/" + f[1] : "";
      if (curBox) curBox.hidden = false;
    }
    if (addCard) Object.keys(live).forEach(function (k) {
      var x = live[k];
      if (/^[a-z0-9-]{1,80}$/.test(k) && x && !x.off && typeof x.n === "string" && x.p > 0 && !document.querySelector('.card[data-slug="' + k + '"]')) addCard(k, x);
    });
    document.querySelectorAll(".card").forEach(function (c) {
      var k = c.getAttribute("data-slug"), x = live[k];
      if (!x) return;
      if (x.off) { c.setAttribute("data-off", "1"); c.hidden = true; return; }
      if (x.p > 0) c.setAttribute("data-price", x.p);
      if (typeof x.s === "number") {
        c.setAttribute("data-stock", x.s);
        var st = c.querySelector(".stock"); if (st) st.textContent = x.s > 0 ? x.s + (x.s === 1 ? " disponible" : " disponibles") : "Agotado";
        var add = c.querySelector(".add"); c.classList.toggle("agotado", x.s <= 0);
        if (add) { add.disabled = x.s <= 0; if (x.s <= 0) add.textContent = "Agotado"; }
      }
      if (Array.isArray(x.f) && x.f.length) setPhotos(c, x.f);
    });
    // Productos creados en el panel después de generar la tienda (p. ej. su ficha)
    Object.keys(live).forEach(function (k) {
      var x = live[k];
      if (!PRODUCTS[k] && x && !x.off && typeof x.n === "string" && x.p > 0) PRODUCTS[k] = { n: x.n.slice(0, 160), p: +x.p, s: +x.s || 0 };
    });
    Object.keys(PRODUCTS).forEach(function (k) {
      var x = live[k]; if (!x) return;
      if (x.off) { delete PRODUCTS[k]; delete cart[k]; return; }
      if (x.p > 0) PRODUCTS[k].p = +x.p;
      if (typeof x.s === "number") { PRODUCTS[k].s = x.s; if (cart[k] > x.s) { if (x.s > 0) cart[k] = x.s; else delete cart[k]; } }
    });
    save();
    if (applyCatalog) applyCatalog();
    paintPrices();
  }

  // Galería de fotos subidas desde el panel (la primera es la principal)
  var gal = null, galList = [], galI = 0, galName = "";
  function galShow(i) {
    galI = (i + galList.length) % galList.length;
    var big = gal.querySelector(".gal-img");
    big.src = galList[galI][0]; big.alt = galName + " · foto " + (galI + 1) + " de " + galList.length;
    gal.querySelector(".gal-n").textContent = (galI + 1) + " / " + galList.length;
    gal.querySelectorAll(".gal-thumbs button").forEach(function (b, j) { b.setAttribute("aria-current", j === galI ? "true" : "false"); });
  }
  function galOpen(list, name, i) {
    if (!gal) {
      gal = document.createElement("dialog"); gal.className = "gal"; gal.setAttribute("aria-label", "Fotos del producto");
      gal.innerHTML = '<button type="button" class="gal-x" aria-label="Cerrar">×</button><figure><img class="gal-img" alt=""><figcaption><span class="gal-name"></span> <span class="gal-n"></span></figcaption></figure>' +
        '<button type="button" class="gal-prev" aria-label="Foto anterior">‹</button><button type="button" class="gal-next" aria-label="Foto siguiente">›</button><div class="gal-thumbs"></div>';
      document.body.appendChild(gal);
      gal.querySelector(".gal-x").onclick = function () { gal.close(); };
      gal.querySelector(".gal-prev").onclick = function () { galShow(galI - 1); };
      gal.querySelector(".gal-next").onclick = function () { galShow(galI + 1); };
      gal.addEventListener("click", function (e) { if (e.target === gal) gal.close(); });
      gal.addEventListener("keydown", function (e) { if (e.key === "ArrowLeft") galShow(galI - 1); if (e.key === "ArrowRight") galShow(galI + 1); });
    }
    galList = list; galName = name;
    gal.querySelector(".gal-name").textContent = name;
    var multi = list.length > 1, tb = gal.querySelector(".gal-thumbs");
    gal.querySelector(".gal-prev").hidden = gal.querySelector(".gal-next").hidden = !multi;
    tb.textContent = ""; tb.hidden = !multi;
    list.forEach(function (f, j) {
      var b = document.createElement("button"); b.type = "button"; b.setAttribute("aria-label", "Ver foto " + (j + 1));
      var im = document.createElement("img"); im.src = f[1]; im.alt = ""; im.width = 64; im.height = 64; im.loading = "lazy";
      b.appendChild(im); b.onclick = function () { galShow(j); }; tb.appendChild(b);
    });
    galShow(i || 0);
    if (gal.showModal) gal.showModal(); else gal.setAttribute("open", "");
  }
  setPhotos = function (c, list) {
    list = list.filter(function (f) { return Array.isArray(f) && /^\/fotos\/[a-z0-9-]+\.(webp|jpg)$/.test(f[0]) && /^\/fotos\/[a-z0-9-]+\.(webp|jpg)$/.test(f[1]); });
    if (!list.length) return;
    var th = c.querySelector(".thumb"), name = c.querySelector("h3") ? c.querySelector("h3").textContent : "";
    if (!th) return;
    var img = th.querySelector("img");
    if (!img) {
      th.querySelectorAll("svg, .ph").forEach(function (n) { n.remove(); });
      th.removeAttribute("role"); th.removeAttribute("aria-label"); th.classList.add("has-img");
      img = document.createElement("img"); img.width = 800; img.height = 800; img.loading = "lazy"; img.decoding = "async";
      th.appendChild(img);
    }
    img.src = list[0][0]; img.alt = name;
    var b = th.querySelector(".gal-open");
    if (!b) { b = document.createElement("button"); b.type = "button"; b.className = "gal-open"; th.appendChild(b); }
    b.textContent = list.length > 1 ? "📷 " + list.length + " fotos" : "Ampliar";
    b.setAttribute("aria-label", "Ver " + (list.length > 1 ? "las " + list.length + " fotos" : "la foto") + " de " + name);
    b.onclick = function () { galOpen(list, name, 0); };
  };

  // Efectos tech: partículas en la portada, contador y foco del mouse en tarjetas
  var calm = window.matchMedia && matchMedia("(prefers-reduced-motion: reduce)").matches;
  var cv = $("hero-fx");
  if (cv && cv.getContext && !calm) {
    var ctx = cv.getContext("2d"), pts = [], W = 0, H = 0, dpr = Math.min(window.devicePixelRatio || 1, 2);
    var size = function () {
      W = cv.offsetWidth; H = cv.offsetHeight; cv.width = W * dpr; cv.height = H * dpr; ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
      var n = Math.round(Math.min(70, W * H / 14000)); pts = [];
      for (var i = 0; i < n; i++) pts.push({ x: Math.random() * W, y: Math.random() * H, vx: (Math.random() - .5) * .4, vy: (Math.random() - .5) * .4, g: Math.random() < .35 });
    };
    size(); window.addEventListener("resize", size);
    var visible = true;
    if ("IntersectionObserver" in window) new IntersectionObserver(function (en) { visible = en[0].isIntersecting; }).observe(cv);
    (function tick() {
      if (visible) {
        ctx.clearRect(0, 0, W, H);
        for (var i = 0; i < pts.length; i++) {
          var a = pts[i]; a.x += a.vx; a.y += a.vy;
          if (a.x < 0 || a.x > W) a.vx *= -1; if (a.y < 0 || a.y > H) a.vy *= -1;
          for (var j = i + 1; j < pts.length; j++) {
            var b = pts[j], dx = a.x - b.x, dy = a.y - b.y, d = dx * dx + dy * dy;
            if (d < 13000) { ctx.strokeStyle = "rgba(152,120,255," + (0.35 * (1 - d / 13000)) + ")"; ctx.beginPath(); ctx.moveTo(a.x, a.y); ctx.lineTo(b.x, b.y); ctx.stroke(); }
          }
          ctx.fillStyle = a.g ? "#77dd77" : "#9878ff"; ctx.beginPath(); ctx.arc(a.x, a.y, a.g ? 1.8 : 1.4, 0, 6.3); ctx.fill();
        }
      }
      requestAnimationFrame(tick);
    })();
  }
  if (!calm) document.querySelectorAll("[data-count]").forEach(function (el) {
    var end = parseInt(el.getAttribute("data-count"), 10), t0 = null;
    (function step(t) { if (!t0) t0 = t; var k = Math.min(1, (t - t0) / 1200); el.textContent = Math.round(end * (1 - Math.pow(1 - k, 3))); if (k < 1) requestAnimationFrame(step); })(performance.now());
  });
  document.querySelectorAll(".card").forEach(function (c) {
    c.addEventListener("pointermove", function (e) {
      var r = c.getBoundingClientRect();
      c.style.setProperty("--mx", (e.clientX - r.left) + "px"); c.style.setProperty("--my", (e.clientY - r.top) + "px");
    });
  });

  // Cinta superior: rota los mensajes del embudo (atención, interés, deseo, acción)
  var promo = $("promo");
  if (promo && !calm) {
    var items = promo.querySelectorAll(".promo-item"), pi = 0, paused = false;
    promo.addEventListener("mouseenter", function () { paused = true; });
    promo.addEventListener("mouseleave", function () { paused = false; });
    promo.addEventListener("focusin", function () { paused = true; });
    promo.addEventListener("focusout", function () { paused = false; });
    setInterval(function () {
      if (paused || items.length < 2) return;
      var cur = items[pi]; cur.classList.remove("is-on"); cur.classList.add("is-out");
      setTimeout(function () { cur.classList.remove("is-out"); }, 450);
      pi = (pi + 1) % items.length; items[pi].classList.add("is-on");
    }, 4500);
  }

  render();
})();
