# CTRL+ · Documentación de la tienda virtual y el panel

Estado al 26-dic-2026. Sitio en producción: https://controlinnovation.com (SSL válido).

## 1. Qué es

Tienda virtual de tecnología (iluminación, trípodes, almacenamiento, tabletas gráficas, audio, teclados) en San Juan de los Morros, Venezuela. El cliente arma un carrito en la web y el pedido sale por **WhatsApp** (0412-778-2492). No hay pasarela de pago: el cobro se confirma a mano en el panel.

Dos piezas:

| Pieza | Tecnología | Dónde |
|---|---|---|
| Tienda pública | HTML/CSS/JS **estático** (generado con Python) | raíz del dominio |
| Panel privado | **PHP 8.1+ y MySQL** | `/panel/` (noindex, solo con sesión) |

## 2. Arquitectura

```
Panel PHP (privado) ──publica──▶ archivos estáticos ──lee──▶ Tienda (navegador) ──▶ WhatsApp
   MySQL                          /datos/tienda.json
                                  /producto/<slug>/index.html
                                  /sitemap.xml
```

**Por qué estáticos:** HostGator compartido responde a los `.php` públicos con un reto antibots (HTTP 409 + cookie). Google y la tienda no pueden leer PHP, así que el panel **escribe archivos estáticos** tras cada cambio (guardar producto, cambiar tasa, cron diario). `tienda.json` nunca lleva costos ni márgenes.

## 3. Repositorio (`academiaendigital/ctrlpoint`)

| Carpeta | Contenido |
|---|---|
| `src/tienda/build.py` | Generador de la tienda → `web/` (inicio, `/catalogo/`, fichas, legales, 404, sitemap, robots, `.htaccess`) |
| `src/tienda/app.js`, `styles.css` | Carrito, filtros, $/Bs, envío |
| `src/tienda/seo_productos.json` | Textos SEO por producto (solo datos de páginas del fabricante) |
| `src/tienda/ve_ciudades.json` | Estados y ciudades de Venezuela (Venezuela-JSON, CC BY 4.0) |
| `src/brand/` | Logo CTRL+ (PNG y trazado SVG) |
| `db/schema.sql`, `seed_productos.sql`, `migracion-*.sql` | Base de datos y migraciones |
| `panel/` | Panel PHP (`app/` bloqueado desde la web) |
| `web/` | Sitio estático publicable |

Ramas: `main` (tienda, despliega vista previa en Vercel) y `claude/project-thread-7fbw56` (panel, PR #3 sin fusionar).

## 4. Tienda pública

- **Inicio** y **/catalogo/**: barra lateral de categorías, contador, ordenar, insignias (nuevo, últimas unidades, agotado).
- **Ficha por producto** `/producto/<slug>/` con JSON-LD `Product`/`Offer`, Open Graph, canónica y galería.
- **Precios en $ y Bs** (botón de cambio); Bs = USD × tasa BCV.
- **Carrito → WhatsApp**, con tres formas de entrega:
  - Retiro en tienda.
  - Delivery en San Juan de los Morros (sector obligatorio).
  - Envío nacional: estado → ciudad (listas), empresa Zoom/MRW/Tealca y sucursal escrita a mano con enlace a la web oficial de la empresa (no hay lista oficial de sucursales: no se inventan).
  - Pide nombre, cédula y correo.
- **Páginas legales**: `/terminos/`, `/privacidad/`, `/devoluciones/`. Pie con año automático e Instagram (@controlmasve). 404 creativa (Ctrl+Z).
- **Celular**: cabecera compacta, menú ☰ con iconos, aspecto tipo app.
- Marca: violeta `#7f55f5` (texto pequeño `#6a3fe0`, brillos `#9878ff`), verde de acción `#77dd77`, fondo blanco, fuente Orbitron, estilo tech gamer.

## 5. Panel (`/panel/`)

| Sección | Funciones |
|---|---|
| Inicio | Ventas y ganancia del mes, inventario a costo, tasa vigente, pagos por confirmar, envíos sin guía, stock bajo |
| Inventario | Vista tipo cebra, miniaturas, costo, margen global o propio, precio $ y Bs, stock y mínimo, pausar, fotos y galería, vista previa en la web, SKU automático `CP-###` |
| Precios y tasa | Margen global (30 %), redondeo arriba ($1/$5/$10), diferencial, **tasa BCV automática**, "Publicar tienda ahora" |
| Ventas | Pedido → pago Pendiente → Recibido → Confirmado (descuenta stock, fija tasa) o Rechazado; Preparado → Despachado → Entregado; cancelar devuelve stock; cédula y correo del cliente; **"Vendido por"** (usuario u Online/WhatsApp), filtro y totales por vendedor |
| Guías | Envío nacional con pago confirmado: guía `CP-G-####` y rótulo 10×15 cm con QR; n.º de rastreo oficial |
| Usuarios | Roles admin/ventas/despacho, recuperar contraseña por correo (enlace 30 min, un uso), cambiar la de otro con confirmación, bitácora |

Solo un admin confirma o rechaza pagos y cancela ventas.

**Precio** = costo × (1 + margen/100), redondeado hacia arriba al dólar. **Bs** = precio × tasa BCV × (1 + diferencial/100). Cada venta guarda precio, costo y tasa del momento.

### Tablas MySQL
`ajustes, tasas, usuarios, clave_tokens, categorias, productos, producto_fotos, movimientos_stock, ventas, venta_items, pagos, guias, bitacora`.

## 6. Seguridad

- Contraseñas bcrypt (mín. 10), bloqueo 15 min tras 5 fallos.
- Cookie de sesión `HttpOnly`, `Secure`, `SameSite=Strict`; ID regenerado; cierre a los 30 min.
- CSRF en todo formulario, verificación de origen, logout por POST.
- PDO con consultas preparadas; escape de toda salida.
- CSP estricta sin JS en línea, `X-Frame-Options: DENY` (excepción controlada para la vista previa), `noindex` en el panel.
- Stock con transacciones y bloqueo de filas.
- Configuración **fuera de la raíz web**: `/home1/<cuenta>/ctrlplus-config.php`. `instalar.php` de un solo uso, borrado tras instalar.
- HTTPS forzado + HSTS en `.htaccess`.
- **Nunca** se publican datos bancarios, Pago Móvil, Binance ni cédulas del dueño en la web ni en el repo.

## 7. SEO

Canónica sin `www`, sitemap automático, robots, JSON-LD (`Store`/`LocalBusiness` con `sameAs` a Instagram, `Product`, `BreadcrumbList`), meta descripción automática o manual, Open Graph con `og.png`, imágenes WebP con `alt`, páginas legales `noindex` mientras falte algún dato.

## 8. Hosting y despliegue

- HostGator compartido (cPanel). Raíz del dominio: `/home1/rubend18/controlinnovation.com` (no `public_html`).
- Fotos subidas en `/fotos/` (no borrar al actualizar).
- **Actualizaciones**: zip acumulativo `panel/actualizacion-N/sitio-actualizacion-N.zip` + `INSTRUCCIONES.txt` (+ SQL si aplica):
  1. Si trae SQL: phpMyAdmin → base → Importar (antes del zip).
  2. Administrador de archivos → raíz → subir zip → Extraer (sobrescribir) → **borrar el zip**.
  3. Panel → Precios y tasa → "Publicar tienda ahora". Ctrl+F5.
- Nunca incluir `instalar.php` ni el archivo de configuración en un zip de actualización. No pedir contraseñas por chat.
- Cron opcional diario: `php /home1/rubend18/controlinnovation.com/panel/app/cron_tasa.php`.
- Correo remitente: `no-responder@controlinnovation.com` (requiere SPF y DKIM válidos).

## 9. Reglas de negocio

- Venta = costo del Excel + 30 %, redondeo arriba al dólar. Fletes de lote se prorratean por costo antes del margen.
- Horario: lunes a sábado, 8 a. m. a 6 p. m.
- Garantía: 15 días por defecto de fábrica desde la recepción. Devolución: avisar en 24 h, solo defecto de fábrica (no golpes, caídas, rasgaduras, mal uso). Cliente paga el envío de devolución. Sin reparaciones: se envía otro si hay stock o se reintegra el dinero. Titular: Rubén Torrealba (sin RIF).

## 10. Historial de actualizaciones

| N.º | Contenido | SQL |
|---|---|---|
| 1 | Tasa BCV automática, $/Bs, pausar, fotos/galería, tema del panel | fotos |
| 2 | Fichas estáticas, guías, SKU automático, marca/descripción/meta | seo |
| 3 | Colores del panel | — |
| 4 | Pie, páginas legales, 404 | — |
| 5-8 | Celular (carrito, catálogo, menú, cabecera), guía en carrito | — |
| 9-10 | Instagram en pie, menú con iconos | — |
| 11 | Inventario cebra, vista previa | — |
| 12 | Recuperar y cambiar contraseñas por correo | claves |
| 13 | Cédula/correo, estado→ciudad, sucursal | clientes |
| 14 | "Vendido por", filtro y totales por vendedor | vendedor |

## 11. Pendientes

- Confirmar NEEWER SL30 (¿varilla RGB 12"?).
- ¿Modo oscuro también en la tienda?
- Fotos de los 7 productos nuevos (audio y teclados).
- Correo de PayPal.
- Crear `no-responder@` y validar SPF/DKIM.
- Fusionar PR #3 a `main`.
