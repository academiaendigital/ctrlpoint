-- CTRL+ · Actualización 14: quién hizo cada venta.
-- Importar UNA vez en phpMyAdmin (base rubend18_ctrlplus). No borra datos.
-- Ventas anteriores quedan "Sin registrar" (canal NULL): no se atribuyen a nadie.
ALTER TABLE ventas
  ADD COLUMN canal ENUM('vendedor','online') NULL COMMENT 'Quién hizo la venta: un vendedor o online (WhatsApp)' AFTER creado_por,
  ADD COLUMN vendedor_id INT UNSIGNED NULL COMMENT 'Usuario que vendió (si canal = vendedor)' AFTER canal,
  ADD KEY ix_ventas_vendedor (canal, vendedor_id),
  ADD CONSTRAINT fk_ventas_vendedor FOREIGN KEY (vendedor_id) REFERENCES usuarios (id);
