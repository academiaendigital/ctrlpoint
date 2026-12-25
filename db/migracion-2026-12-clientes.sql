-- CTRL+ · Actualización dic-2026: cédula, correo, estado y sucursal del cliente en las ventas.
-- Importar UNA vez en phpMyAdmin (base rubend18_...). No borra datos.
ALTER TABLE ventas
  ADD COLUMN cliente_cedula VARCHAR(15)  NULL AFTER telefono,
  ADD COLUMN cliente_correo VARCHAR(120) NULL AFTER cliente_cedula,
  ADD COLUMN envio_estado   VARCHAR(30)  NULL AFTER envio_tipo,
  ADD COLUMN envio_sucursal VARCHAR(150) NULL COMMENT 'Oficina de Zoom/MRW/Tealca donde retira' AFTER envio_empresa;
