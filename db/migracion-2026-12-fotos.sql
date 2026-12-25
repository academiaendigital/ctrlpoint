-- CTRL+ · Actualización dic-2026: galería de fotos por producto.
-- Importar UNA vez en phpMyAdmin (base del panel > Importar). No borra ni cambia datos existentes.
SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS producto_fotos (
  id           INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  producto_id  INT UNSIGNED NOT NULL,
  archivo      VARCHAR(80)  NOT NULL COMMENT 'Nombre generado por el servidor, dentro de /fotos/',
  orden        SMALLINT UNSIGNED NOT NULL DEFAULT 0 COMMENT '0 = foto principal (miniatura)',
  creado       TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_fotos_archivo (archivo),
  KEY ix_fotos_producto (producto_id, orden),
  CONSTRAINT fk_fotos_producto FOREIGN KEY (producto_id) REFERENCES productos (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO ajustes (clave, valor, descripcion) VALUES
  ('bcv_ultimo_intento', '2000-01-01 00:00:00', 'Último intento de leer la tasa BCV'),
  ('bcv_fuente', '', 'Origen de la última tasa automática');
