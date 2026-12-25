-- CTRL+ · Actualización dic-2026: recuperar y cambiar contraseñas.
-- Importar UNA vez en phpMyAdmin (base rubend18_...). No borra datos.
ALTER TABLE usuarios
  ADD COLUMN sesion_ver INT UNSIGNED NOT NULL DEFAULT 0 COMMENT 'Sube al cambiar la clave: cierra las demás sesiones';

CREATE TABLE IF NOT EXISTS clave_tokens (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  usuario_id  INT UNSIGNED NOT NULL,
  token_hash  CHAR(64)     NOT NULL COMMENT 'SHA-256 del token; el token real solo viaja en el correo',
  vence       DATETIME     NOT NULL,
  usado       DATETIME     NULL,
  ip          VARCHAR(45)  NOT NULL DEFAULT '',
  creado      TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_clave_tokens_hash (token_hash),
  KEY ix_clave_tokens_usuario (usuario_id, creado),
  CONSTRAINT fk_clave_tokens_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
