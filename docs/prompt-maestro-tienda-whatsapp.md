---
name: tienda-whatsapp-panel-php
description: Crea una tienda virtual estática con pedidos por WhatsApp y un panel PHP+MySQL de inventario, precios y ventas para hosting compartido (cPanel).
---

# Prompt maestro: tienda virtual con pedidos por WhatsApp + panel PHP/MySQL

Úsalo para replicar una tienda como CTRL+ (controlinnovation.com) para otro negocio. Rellena los datos entre `{{ }}` antes de empezar; si falta alguno, **pregunta, no inventes**.

## 0. Datos que debes pedir primero

- Nombre de la marca, logo (PNG/SVG), colores y tipografía, estilo visual.
- Ciudad, horario, número de WhatsApp de pedidos, Instagram/redes.
- Dominio y hosting (cPanel compartido: ruta real de la raíz del dominio, versión de PHP, ¿SSL activo?).
- Inventario (Excel con costo, stock, categoría), fotos de productos, margen de ganancia y regla de redondeo.
- Moneda: precio base en USD y conversión a moneda local con tasa oficial (ej. BCV) y diferencial opcional.
- Entregas: retiro, delivery local (zonas), envío nacional (empresas de encomienda).
- Medios de pago aceptados (solo para texto; **nunca** publicar cuentas, teléfonos de pago ni documentos de identidad).
- Condiciones legales: titular, RIF/NIT, garantía, devoluciones, quién paga el envío de devolución.
- Usuarios del panel y sus roles.

## 1. Arquitectura obligatoria

- **Tienda pública 100 % estática** (HTML/CSS/JS), generada por un script (Python) a una carpeta `web/`. Muchos hostings compartidos filtran `.php` públicos con retos antibots (409 + cookie), lo que rompe a Google y al `fetch` de la tienda.
- **Panel privado PHP 8.1+ y MySQL** en `/panel/`, con `noindex`.
- El panel **publica estáticos** después de cada cambio y por cron diario: `/datos/tienda.json` (precio, stock, pausas, fotos, tasa; **sin costos ni márgenes**), `/producto/<slug>/index.html` y `/sitemap.xml`.
- Carrito → mensaje de WhatsApp con productos, cantidades, totales en ambas monedas y datos de entrega (`https://wa.me/<número>?text=`).

## 2. Tienda pública

- Inicio, `/catalogo/` (barra lateral de categorías, contador, ordenar, insignias Nuevo/Últimas unidades/Agotado), ficha por producto con galería.
- Botón de moneda (USD / local).
- Carrito con: nombre, documento, correo; retiro / delivery local (sector obligatorio) / envío nacional (estado → ciudad con listas de una fuente abierta citada; empresa de envío; sucursal escrita a mano + enlace a la web oficial de la empresa; no inventar listas de sucursales).
- Páginas legales `/terminos/`, `/privacidad/`, `/devoluciones/` (`noindex` mientras falte un dato), pie con año automático y redes, 404 propia.
- Diseño móvil primero: cabecera compacta, menú ☰ con iconos, aspecto de app. Accesible (contraste, `alt`, foco visible).

## 3. Panel

- **Inicio**: ventas y ganancia del mes, inventario a costo, tasa vigente, pagos por confirmar, envíos sin guía, stock bajo.
- **Inventario**: costo, margen global o propio, precio en ambas monedas, stock y mínimo, movimientos con historial, pausar, fotos subidas (carpeta `/fotos/` que nunca se borra), vista previa en la web, SKU automático, marca, descripción y meta descripción.
- **Precios y tasa**: margen global, redondeo hacia arriba (1/5/10), diferencial, tasa oficial automática (con respaldo manual), botón "Publicar tienda ahora".
- **Ventas**: pago Pendiente → Recibido (referencia) → Confirmado (descuenta stock y fija la tasa) / Rechazado; Preparado → Despachado → Entregado; cancelar devuelve stock; "Vendido por" (usuario u Online), filtros y totales.
- **Guías**: solo envío nacional con pago confirmado; código interno `XX-G-####` y rótulo 10×15 cm con QR (solo códigos internos). No se despacha sin guía.
- **Usuarios**: roles admin/ventas/despacho; solo admin confirma pagos y cancela; recuperar contraseña por correo (enlace de un uso, 30 min); bitácora de todo.
- Fórmulas: `precio = ceil_to(costo × (1 + margen/100), redondeo)`; `local = precio × tasa × (1 + diferencial/100)`. Cada venta guarda precio, costo y tasa del momento.
- Tablas: `ajustes, tasas, usuarios, clave_tokens, categorias, productos, producto_fotos, movimientos_stock, ventas, venta_items, pagos, guias, bitacora`.

## 4. Seguridad (no negociable)

- bcrypt, mínimo 10 caracteres, bloqueo tras 5 fallos.
- Sesión `HttpOnly`, `Secure`, `SameSite=Strict`, ID regenerado, expiración por inactividad.
- CSRF en todos los formularios, verificación de origen, logout por POST.
- PDO con consultas preparadas sin emulación; escape de toda salida.
- CSP estricta sin JS en línea, `X-Frame-Options: DENY`, `.htaccess` que bloquea `app/`.
- Transacciones con bloqueo de filas en stock.
- Configuración con credenciales **fuera de la raíz web**; `instalar.php` de un solo uso con clave, borrado al terminar.
- HTTPS forzado + HSTS solo cuando el SSL ya funciona (generar variante sin SSL si aún no).
- Nunca publicar datos bancarios ni personales; no pedir contraseñas por chat.

## 5. SEO

Dominio canónico (sin/con www, uno solo), sitemap y robots, JSON-LD `Store`/`LocalBusiness` (con `sameAs`), `Product`/`Offer`, `BreadcrumbList`, Open Graph con imagen 1200×630, WebP con `alt`, títulos y metas únicos. Textos de producto **solo con datos verificados en la web del fabricante**; si no hay fuente, no inventar especificaciones y avisar.

## 6. Entrega y actualizaciones

- Primera instalación: zip para extraer en la raíz real del dominio + `INSTRUCCIONES.txt` paso a paso para cPanel (PHP, SSL/AutoSSL, crear BD y usuario con permisos mínimos, importar `schema.sql` y `seed`, config fuera de la raíz, `instalar.php`, borrarlo).
- Cada actualización: zip **acumulativo** solo con archivos cambiados (nunca `instalar.php` ni la config), migración SQL aparte si hace falta (importar antes del zip), instrucciones cortas, recordar borrar el zip y pulsar "Publicar tienda ahora". Capturas de cómo se ve.
- Código en un repositorio Git con ramas y PR; vista previa opcional en Vercel.

## 7. Forma de trabajar

- Explicaciones breves y precisas; información verificada; si falta un dato, preguntar.
- Probar en navegador (escritorio y 320/375/414 px) antes de entregar.
- Guardar decisiones del negocio en la memoria del proyecto.
