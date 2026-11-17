-- Pedidos simulados LucidDream. No procesa pagos ni entregas.
-- Seguro de ejecutar de nuevo: CREATE TABLE IF NOT EXISTS.
-- Requiere tablas usuarios y productos existentes.
USE lucid_dream;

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
