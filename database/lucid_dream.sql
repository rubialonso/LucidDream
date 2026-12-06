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
  rol ENUM('cliente','admin') NOT NULL DEFAULT 'cliente',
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

-- Pedidos simulados y correos de confirmación.
CREATE TABLE IF NOT EXISTS pedidos (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  usuario_id INT UNSIGNED NOT NULL,
  clave_solicitud CHAR(36) NOT NULL,
  email VARCHAR(254) NOT NULL,
  total DECIMAL(10,2) NOT NULL,
  estado_correo ENUM('pendiente','enviado','fallido') NOT NULL DEFAULT 'pendiente',
  fecha DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_pedidos_clave_solicitud (clave_solicitud),
  KEY idx_pedidos_usuario_fecha (usuario_id, fecha),
  CONSTRAINT fk_pedidos_usuario
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT chk_pedidos_total CHECK (total >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS pedido_detalles (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  pedido_id BIGINT UNSIGNED NOT NULL,
  id_producto INT UNSIGNED NOT NULL,
  album VARCHAR(255) NOT NULL,
  artista VARCHAR(255) NOT NULL,
  cantidad INT UNSIGNED NOT NULL,
  precio_unitario DECIMAL(10,2) NOT NULL,
  subtotal DECIMAL(10,2) NOT NULL,
  PRIMARY KEY (id),
  KEY idx_pedido_detalles_pedido (pedido_id),
  CONSTRAINT fk_pedido_detalles_pedido
    FOREIGN KEY (pedido_id) REFERENCES pedidos(id)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_pedido_detalles_producto
    FOREIGN KEY (id_producto) REFERENCES productos(id)
    ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT chk_pedido_detalles_cantidad CHECK (cantidad > 0),
  CONSTRAINT chk_pedido_detalles_precio CHECK (precio_unitario >= 0),
  CONSTRAINT chk_pedido_detalles_subtotal CHECK (subtotal >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
