-- Ejecutar UNA SOLA VEZ en instalaciones anteriores de LucidDream.
-- No borra usuarios existentes: email es NULL para cuentas antiguas.
-- Haz una copia de seguridad antes de aplicar la migración.
USE lucid_dream;

ALTER TABLE usuarios
  ADD COLUMN email VARCHAR(254) NULL DEFAULT NULL AFTER `user`,
  ADD UNIQUE KEY uq_usuarios_email (email);

-- Las cuentas antiguas podrán completar su email desde Mi cuenta.
-- No ejecutar este script si la columna ya existe.
