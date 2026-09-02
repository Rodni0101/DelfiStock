-- DelfiPOS: esquema mínimo para autenticación y Google OAuth.
-- Importe este archivo con un usuario que pueda crear tablas en DB_NAME.

CREATE TABLE IF NOT EXISTS sucursales (
    id_sucursal INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    estado ENUM('Activo', 'Inactivo') NOT NULL DEFAULT 'Activo',
    creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS roles (
    id_rol TINYINT UNSIGNED PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO roles (id_rol, nombre) VALUES
    (1, 'Administrador'),
    (2, 'Operador'),
    (3, 'Repartidor')
ON DUPLICATE KEY UPDATE nombre = VALUES(nombre);

INSERT INTO sucursales (id_sucursal, nombre, estado)
VALUES (1, 'Principal', 'Activo')
ON DUPLICATE KEY UPDATE nombre = VALUES(nombre), estado = VALUES(estado);

CREATE TABLE IF NOT EXISTS usuarios (
    id_usuario INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    apellido VARCHAR(100) NOT NULL DEFAULT '',
    correo VARCHAR(190) NOT NULL,
    contraseña VARCHAR(255) NULL,
    google_sub VARCHAR(255) NULL,
    estado ENUM('Activo', 'Inactivo') NOT NULL DEFAULT 'Activo',
    id_rol TINYINT UNSIGNED NOT NULL DEFAULT 2,
    id_sucursal INT UNSIGNED NOT NULL DEFAULT 1,
    creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    actualizado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY usuarios_correo_unico (correo),
    UNIQUE KEY usuarios_google_sub_unico (google_sub),
    KEY usuarios_sucursal_indice (id_sucursal),
    CONSTRAINT usuarios_rol_fk FOREIGN KEY (id_rol) REFERENCES roles (id_rol),
    CONSTRAINT usuarios_sucursal_fk FOREIGN KEY (id_sucursal) REFERENCES sucursales (id_sucursal)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS categorias (
    id_categoria INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    descripcion VARCHAR(255) NOT NULL DEFAULT '',
    estado ENUM('Activo', 'Inactivo') NOT NULL DEFAULT 'Activo',
    creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    actualizado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY categorias_nombre_unico (nombre)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO categorias (nombre, descripcion) VALUES
    ('Bebidas', 'Gaseosas, agua y jugos'),
    ('Panadería', 'Pan, arepas y productos horneados'),
    ('Lácteos', 'Leche, quesos y derivados'),
    ('Granos', 'Arroz, fríjol y cereales'),
    ('Aseo', 'Productos para limpieza del hogar'),
    ('Snacks', 'Galletas, dulces y pasabocas');

CREATE TABLE IF NOT EXISTS productos (
    id_producto INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    codigo VARCHAR(60) NOT NULL,
    nombre VARCHAR(150) NOT NULL,
    descripcion VARCHAR(255) NOT NULL DEFAULT '',
    id_categoria INT UNSIGNED NULL,
    imagen VARCHAR(255) NOT NULL DEFAULT '',
    precio_compra DECIMAL(12,2) NOT NULL DEFAULT 0,
    precio_venta DECIMAL(12,2) NOT NULL,
    stock_minimo INT UNSIGNED NOT NULL DEFAULT 0,
    estado ENUM('Activo', 'Inactivo') NOT NULL DEFAULT 'Activo',
    creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    actualizado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY productos_codigo_unico (codigo),
    KEY productos_categoria_indice (id_categoria),
    CONSTRAINT productos_categoria_fk FOREIGN KEY (id_categoria) REFERENCES categorias (id_categoria) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS inventario (
    id_inventario INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_producto INT UNSIGNED NOT NULL,
    id_sucursal INT UNSIGNED NOT NULL,
    stock INT UNSIGNED NOT NULL DEFAULT 0,
    actualizado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY inventario_producto_sucursal_unico (id_producto, id_sucursal),
    CONSTRAINT inventario_producto_fk FOREIGN KEY (id_producto) REFERENCES productos (id_producto),
    CONSTRAINT inventario_sucursal_fk FOREIGN KEY (id_sucursal) REFERENCES sucursales (id_sucursal)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS movimientos_inventario (
    id_movimiento BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_producto INT UNSIGNED NOT NULL,
    id_sucursal INT UNSIGNED NOT NULL,
    tipo ENUM('ENTRADA', 'SALIDA', 'VENTA', 'AJUSTE', 'DEVOLUCION') NOT NULL,
    cantidad INT UNSIGNED NOT NULL,
    stock_anterior INT UNSIGNED NOT NULL,
    stock_nuevo INT UNSIGNED NOT NULL,
    motivo VARCHAR(255) NOT NULL,
    id_usuario INT UNSIGNED NOT NULL,
    creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    KEY movimientos_producto_fecha (id_producto, creado_en),
    KEY movimientos_usuario_indice (id_usuario),
    CONSTRAINT movimientos_producto_fk FOREIGN KEY (id_producto) REFERENCES productos (id_producto),
    CONSTRAINT movimientos_sucursal_fk FOREIGN KEY (id_sucursal) REFERENCES sucursales (id_sucursal),
    CONSTRAINT movimientos_usuario_fk FOREIGN KEY (id_usuario) REFERENCES usuarios (id_usuario)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS ventas (
    id_venta BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT UNSIGNED NOT NULL,
    id_sucursal INT UNSIGNED NOT NULL,
    total DECIMAL(12,2) NOT NULL,
    metodo_pago ENUM('EFECTIVO', 'TARJETA', 'TRANSFERENCIA', 'OTRO') NOT NULL DEFAULT 'EFECTIVO',
    estado ENUM('COMPLETADA', 'ANULADA') NOT NULL DEFAULT 'COMPLETADA',
    creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    KEY ventas_fecha_indice (creado_en),
    CONSTRAINT ventas_usuario_fk FOREIGN KEY (id_usuario) REFERENCES usuarios (id_usuario),
    CONSTRAINT ventas_sucursal_fk FOREIGN KEY (id_sucursal) REFERENCES sucursales (id_sucursal)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS detalle_ventas (
    id_detalle BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_venta BIGINT UNSIGNED NOT NULL,
    id_producto INT UNSIGNED NOT NULL,
    cantidad INT UNSIGNED NOT NULL,
    precio_unitario DECIMAL(12,2) NOT NULL,
    subtotal DECIMAL(12,2) NOT NULL,
    CONSTRAINT detalle_venta_fk FOREIGN KEY (id_venta) REFERENCES ventas (id_venta) ON DELETE CASCADE,
    CONSTRAINT detalle_producto_fk FOREIGN KEY (id_producto) REFERENCES productos (id_producto)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS pedidos (
    id_pedido BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT UNSIGNED NOT NULL,
    nombre_entrega VARCHAR(150) NOT NULL,
    telefono_entrega VARCHAR(40) NOT NULL DEFAULT '',
    direccion_entrega VARCHAR(255) NOT NULL,
    subtotal DECIMAL(12,2) NOT NULL,
    total DECIMAL(12,2) NOT NULL,
    estado ENUM('PENDIENTE','CONFIRMADO','PREPARANDO','ENVIADO','ENTREGADO','CANCELADO') NOT NULL DEFAULT 'PENDIENTE',
    creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    actualizado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    KEY pedidos_usuario_fecha (id_usuario, creado_en),
    KEY pedidos_estado_fecha (estado, creado_en),
    CONSTRAINT pedidos_usuario_fk FOREIGN KEY (id_usuario) REFERENCES usuarios (id_usuario)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS detalle_pedidos (
    id_detalle BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_pedido BIGINT UNSIGNED NOT NULL,
    id_producto INT UNSIGNED NOT NULL,
    nombre_producto VARCHAR(150) NOT NULL,
    cantidad INT UNSIGNED NOT NULL,
    precio_unitario DECIMAL(12,2) NOT NULL,
    subtotal DECIMAL(12,2) NOT NULL,
    CONSTRAINT detalle_pedido_fk FOREIGN KEY (id_pedido) REFERENCES pedidos (id_pedido) ON DELETE CASCADE,
    CONSTRAINT detalle_pedido_producto_fk FOREIGN KEY (id_producto) REFERENCES productos (id_producto)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS contactos (
    id_contacto INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    tipo ENUM('CLIENTE','PROVEEDOR','REPARTIDOR') NOT NULL,
    nombre VARCHAR(150) NOT NULL,
    telefono VARCHAR(40) NOT NULL DEFAULT '',
    correo VARCHAR(190) NOT NULL DEFAULT '',
    estado ENUM('Activo','Inactivo') NOT NULL DEFAULT 'Activo',
    creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    KEY contactos_tipo_indice (tipo),
    UNIQUE KEY contactos_correo_unico (correo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS operaciones (
    id_operacion BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    tipo ENUM('PEDIDO','COMPRA','GASTO') NOT NULL,
    descripcion VARCHAR(255) NOT NULL,
    monto DECIMAL(12,2) NOT NULL DEFAULT 0,
    estado ENUM('PENDIENTE','COMPLETADA','CANCELADA') NOT NULL DEFAULT 'PENDIENTE',
    id_usuario INT UNSIGNED NOT NULL,
    creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    KEY operaciones_tipo_fecha (tipo, creado_en),
    CONSTRAINT operaciones_usuario_fk FOREIGN KEY (id_usuario) REFERENCES usuarios (id_usuario)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
