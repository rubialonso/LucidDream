-- Reconstrucción del esquema de LucidDream a partir del código PHP de main.
-- No es un respaldo de la base de datos original.
-- No incluye registros de usuarios, productos ni ventas.
-- Revisar las advertencias de seguridad en database/README.md.

CREATE DATABASE IF NOT EXISTS lucid_dream
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE lucid_dream;

CREATE TABLE IF NOT EXISTS usuarios (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user` VARCHAR(100) NOT NULL,
  email VARCHAR(254) NULL DEFAULT NULL,
  `password` VARCHAR(255) NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_usuarios_user (`user`),
  UNIQUE KEY uq_usuarios_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS productos (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  album VARCHAR(255) NOT NULL,
  artista VARCHAR(255) NOT NULL,
  precio DECIMAL(10,2) NULL DEFAULT NULL,
  imagen VARCHAR(500) NULL DEFAULT NULL,
  PRIMARY KEY (id),
  CONSTRAINT chk_productos_precio CHECK (precio IS NULL OR precio >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS ventas (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  id_producto INT UNSIGNED NOT NULL,
  cantidad INT UNSIGNED NOT NULL,
  precio_unitario DECIMAL(10,2) NOT NULL,
  fecha DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_ventas_producto (id_producto),
  KEY idx_ventas_fecha (fecha),
  CONSTRAINT fk_ventas_producto
    FOREIGN KEY (id_producto) REFERENCES productos(id)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT chk_ventas_cantidad CHECK (cantidad > 0),
  CONSTRAINT chk_ventas_precio CHECK (precio_unitario >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
