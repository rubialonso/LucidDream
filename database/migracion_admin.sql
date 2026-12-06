-- Rol de administrador para LucidDream.
-- Seguro de ejecutar de nuevo: ADD COLUMN IF NOT EXISTS (MariaDB 10.0.2+).
-- Haz una copia de seguridad antes de aplicar la migración.
USE lucid_dream;

ALTER TABLE usuarios
  ADD COLUMN IF NOT EXISTS rol ENUM('cliente','admin') NOT NULL DEFAULT 'cliente' AFTER email;

-- Todas las cuentas quedan como 'cliente'. Para nombrar un administrador,
-- ejecuta manualmente (cambia el nombre de usuario):
--
--   UPDATE lucid_dream.usuarios SET rol = 'admin' WHERE user = 'tu_usuario';
--
-- Para quitar el rol:
--
--   UPDATE lucid_dream.usuarios SET rol = 'cliente' WHERE user = 'tu_usuario';
