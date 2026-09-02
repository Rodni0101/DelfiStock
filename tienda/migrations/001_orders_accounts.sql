-- Ejecutar sobre una instalación existente que ya tenga schema.sql antiguo.
USE DelfiStock;

ALTER TABLE usuarios
    ADD COLUMN rol VARCHAR(30) NOT NULL DEFAULT 'cliente',
    ADD COLUMN estado ENUM('activo','bloqueado') NOT NULL DEFAULT 'activo';

CREATE TABLE IF NOT EXISTS direcciones (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT UNSIGNED NOT NULL,
    alias VARCHAR(80) NOT NULL DEFAULT 'Principal',
    direccion VARCHAR(255) NOT NULL,
    ciudad VARCHAR(120) NOT NULL,
    telefono VARCHAR(30) NOT NULL,
    es_principal TINYINT(1) NOT NULL DEFAULT 0,
    creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    KEY idx_direcciones_usuario (usuario_id),
    CONSTRAINT fk_direcciones_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS pedidos (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    numero VARCHAR(24) NOT NULL UNIQUE,
    usuario_id INT UNSIGNED NOT NULL,
    estado ENUM('pendiente','confirmado','preparando','enviado','entregado','cancelado') NOT NULL DEFAULT 'pendiente',
    metodo_pago ENUM('contra_entrega','transferencia') NOT NULL,
    subtotal DECIMAL(12,2) NOT NULL,
    envio DECIMAL(12,2) NOT NULL DEFAULT 0,
    total DECIMAL(12,2) NOT NULL,
    direccion VARCHAR(255) NOT NULL,
    ciudad VARCHAR(120) NOT NULL,
    telefono VARCHAR(30) NOT NULL,
    creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    actualizado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    KEY idx_pedidos_usuario_estado (usuario_id,estado),
    KEY idx_pedidos_estado_fecha (estado,creado_en),
    CONSTRAINT fk_pedidos_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS pedido_items (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    pedido_id BIGINT UNSIGNED NOT NULL,
    producto_id INT UNSIGNED NOT NULL,
    nombre_producto VARCHAR(180) NOT NULL,
    sku VARCHAR(80) NOT NULL,
    precio_unitario DECIMAL(12,2) NOT NULL,
    cantidad INT UNSIGNED NOT NULL,
    total DECIMAL(12,2) NOT NULL,
    CONSTRAINT fk_pedido_items_pedido FOREIGN KEY (pedido_id) REFERENCES pedidos(id) ON DELETE CASCADE,
    CONSTRAINT fk_pedido_items_producto FOREIGN KEY (producto_id) REFERENCES productos(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS movimientos_inventario (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    producto_id INT UNSIGNED NOT NULL,
    usuario_id INT UNSIGNED NULL,
    tipo ENUM('entrada','salida','ajuste','devolucion','venta','compra') NOT NULL,
    cantidad INT NOT NULL,
    motivo VARCHAR(255) NOT NULL,
    creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    KEY idx_movimientos_producto_fecha (producto_id,creado_en),
    CONSTRAINT fk_movimientos_producto FOREIGN KEY (producto_id) REFERENCES productos(id),
    CONSTRAINT fk_movimientos_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS ventas (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT UNSIGNED NOT NULL,
    total DECIMAL(12,2) NOT NULL,
    metodo_pago ENUM('efectivo','tarjeta','transferencia','otro') NOT NULL DEFAULT 'efectivo',
    estado ENUM('completada','anulada') NOT NULL DEFAULT 'completada',
    creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    KEY idx_ventas_fecha (creado_en),
    CONSTRAINT fk_ventas_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS venta_items (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    venta_id BIGINT UNSIGNED NOT NULL,
    producto_id INT UNSIGNED NOT NULL,
    nombre_producto VARCHAR(180) NOT NULL,
    precio_unitario DECIMAL(12,2) NOT NULL,
    cantidad INT UNSIGNED NOT NULL,
    total DECIMAL(12,2) NOT NULL,
    CONSTRAINT fk_venta_items_venta FOREIGN KEY (venta_id) REFERENCES ventas(id) ON DELETE CASCADE,
    CONSTRAINT fk_venta_items_producto FOREIGN KEY (producto_id) REFERENCES productos(id)
) ENGINE=InnoDB;
